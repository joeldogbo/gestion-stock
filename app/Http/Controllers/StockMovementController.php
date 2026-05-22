<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['equipment.category', 'user'])->latest();

        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }
        if ($equipmentId = $request->get('equipment_id')) {
            $query->where('equipment_id', $equipmentId);
        }
        if ($from = $request->get('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->get('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $movements = $query->paginate(20)->withQueryString();
        $products  = Equipment::active()->orderBy('name')->get();

        // Stats du mois
        $statsMonth = [
            'in'  => StockMovement::whereMonth('created_at', now()->month)->where('type', 'in')->sum('quantity'),
            'out' => StockMovement::whereMonth('created_at', now()->month)->where('type', 'out')->sum('quantity'),
            'total' => StockMovement::whereMonth('created_at', now()->month)->count(),
        ];
        $statsMonth['net'] = $statsMonth['in'] - $statsMonth['out'];

        return view('movements.index', compact('movements', 'products', 'statsMonth'));
    }

    public function create(Request $request)
    {
        $products = Equipment::with('category')->active()->orderBy('name')->get();
        $product  = $request->equipment_id ? Equipment::find($request->equipment_id) : null;
        $type     = $request->type ?? 'in';
        return view('movements.create', compact('products', 'product', 'type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipment_id'  => 'required|exists:equipements,id',
            'type'          => 'required|in:in,out,adjustment',
            'quantity'      => 'required|integer|min:1',
            'reason'        => 'required|string|max:255',
            'reference_doc' => 'nullable|string|max:100',
            'unit_price'    => 'nullable|numeric|min:0',
        ]);

        $product = Equipment::findOrFail($validated['equipment_id']);

        // Validation stock suffisant pour sortie
        if ($validated['type'] === 'out' && $product->current_stock < $validated['quantity']) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => "Stock insuffisant. Stock actuel : {$product->current_stock} {$product->unit}."]);
        }

        DB::transaction(function () use ($validated, $product) {
            $stockBefore = $product->current_stock;

            if ($validated['type'] === 'in') {
                $product->current_stock += $validated['quantity'];
            } elseif ($validated['type'] === 'out') {
                $product->current_stock -= $validated['quantity'];
            } else {
                // Ajustement : quantity est le nouveau stock total
                $product->current_stock = $validated['quantity'];
            }

            $product->save();

            StockMovement::create([
                'equipment_id'  => $product->id,
                'user_id'       => auth()->id(),
                'type'          => $validated['type'],
                'quantity'      => $validated['quantity'],
                'stock_before'  => $stockBefore,
                'stock_after'   => $product->current_stock,
                'reason'        => $validated['reason'],
                'reference_doc' => $validated['reference_doc'] ?? null,
                'unit_price'    => $validated['unit_price'] ?? $product->purchase_price,
            ]);
        });

        $label = match($validated['type']) {
            'in' => 'Entrée',
            'out' => 'Sortie',
            default => 'Ajustement',
        };

        return redirect()->route('movements.index')
            ->with('success', "{$label} de {$validated['quantity']} {$product->unit} enregistrée pour « {$product->name} ».");
    }

    public function show(StockMovement $movement)
    {
        $movement->load(['equipment.category', 'user']);
        return view('movements.show', compact('movement'));
    }
}
