<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with(['category', 'supplier'])->active();

        if ($search = $request->get('search')) {
            $query->search($search);
        }
        if ($cat = $request->get('category_id')) {
            $query->where('category_id', $cat);
        }
        if ($request->get('stock_filter') === 'low') {
            $query->lowStock();
        } elseif ($request->get('stock_filter') === 'ok') {
            $query->whereColumn('current_stock', '>', 'alert_threshold');
        }

        $sortBy  = $request->get('sort', 'name');
        $sortDir = $request->get('dir', 'asc');
        $allowedSorts = ['name', 'reference', 'current_stock', 'purchase_price', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        }

        $products   = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $totalValue = Equipment::active()->get()->sum('total_value');
        $lowCount   = Equipment::active()->lowStock()->count();

        return view('products.index', compact('products', 'categories', 'totalValue', 'lowCount'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $suppliers  = Supplier::where('is_active', true)->orderBy('name')->get();
        $nextRef    = Equipment::generateReference();
        return view('products.create', compact('categories', 'suppliers', 'nextRef'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference'       => 'required|string|max:50|unique:equipements,reference',
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'required|exists:categories,id',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'purchase_price'  => 'required|numeric|min:0',
            'sale_price'      => 'nullable|numeric|min:0',
            'current_stock'   => 'required|integer|min:0',
            'alert_threshold' => 'required|integer|min:0',
            'unit'            => 'required|string|max:50',
            'serial_number'   => 'nullable|string|max:100',
            'mac_address'     => 'nullable|string|max:50',
            'image'           => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }

        unset($validated['image']);
        $product = Equipment::create($validated);

        // Si stock initial > 0, créer un mouvement d'entrée
        if ($product->current_stock > 0) {
            $product->movements()->create([
                'user_id'      => auth()->id(),
                'type'         => 'in',
                'quantity'     => $product->current_stock,
                'stock_before' => 0,
                'stock_after'  => $product->current_stock,
                'reason'       => 'Stock initial à la création du produit',
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', "Équipement « {$product->name} » créé avec succès.");
    }

    public function show(Equipment $product)
    {
        $product->load(['category', 'supplier', 'movements.user']);
        $movements = $product->movements()->with('user')->latest()->paginate(10);
        return view('products.show', compact('product', 'movements'));
    }

    public function edit(Equipment $product)
    {
        $categories = Category::orderBy('name')->get();
        $suppliers  = Supplier::where('is_active', true)->orderBy('name')->get();
        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Equipment $product)
    {
        $validated = $request->validate([
            'reference'       => "required|string|max:50|unique:equipements,reference,{$product->id}",
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'required|exists:categories,id',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'purchase_price'  => 'required|numeric|min:0',
            'sale_price'      => 'nullable|numeric|min:0',
            'alert_threshold' => 'required|integer|min:0',
            'unit'            => 'required|string|max:50',
            'serial_number'   => 'nullable|string|max:100',
            'mac_address'     => 'nullable|string|max:50',
            'image'           => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image_path) Storage::disk('public')->delete($product->image_path);
            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }
        unset($validated['image']);

        $product->update($validated);

        return redirect()->route('products.show', $product)
            ->with('success', "Produit « {$product->name} » mis à jour.");
    }

    public function destroy(Equipment $product)
    {
        if ($product->movements()->exists()) {
            return back()->with('error', 'Impossible de supprimer un produit avec des mouvements enregistrés.');
        }
        if ($product->image_path) Storage::disk('public')->delete($product->image_path);
        $name = $product->name;
        $product->delete();
        return redirect()->route('products.index')->with('success', "Produit « {$name} » supprimé.");
    }

    public function exportExcel()
    {
        $products = Equipment::with(['category', 'supplier'])->active()->get();
        // Génération CSV simple (sans dépendance Excel pour la démo)
        $csv = "Référence;Nom;Catégorie;Fournisseur;Prix Achat;Prix Vente;Stock;Seuil;Valeur Stock;Statut\n";
        foreach ($products as $p) {
            $csv .= implode(';', [
                $p->reference, $p->name, $p->category->name ?? '',
                $p->supplier->name ?? '', $p->purchase_price, $p->sale_price ?? '',
                $p->current_stock, $p->alert_threshold,
                $p->total_value, $p->stock_status_label,
            ]) . "\n";
        }
        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="cidata-stock-' . date('Y-m-d') . '.csv"',
        ]);
    }

    public function exportPdf()
    {
        $products = Equipment::with(['category', 'supplier'])->active()->orderBy('category_id')->get();
        $totalValue = $products->sum('total_value');
        $lowCount   = $products->filter(fn($p) => $p->is_low_stock)->count();
        $pdf = Pdf::loadView('products.pdf', compact('products', 'totalValue', 'lowCount'))
                  ->setPaper('a4', 'landscape');
        return $pdf->download('inventaire-cidata-' . date('Y-m-d') . '.pdf');
    }
}
