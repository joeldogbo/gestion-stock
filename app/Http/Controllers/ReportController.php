<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\StockMovement;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Valeur totale du stock
        $totalValue = Equipment::active()->get()->sum('total_value');

        // Top 10 produits les plus mouvementés
        $topProducts = Equipment::withCount('movements')
            ->with('category')
            ->active()
            ->orderByDesc('movements_count')
            ->take(10)
            ->get();

        // Valeur par catégorie
        $valueByCategory = Category::with(['equipements' => fn($q) => $q->active()])
            ->get()
            ->map(fn($cat) => [
                'name'  => $cat->name,
                'icon'  => $cat->icon,
                'color' => $cat->color,
                'count' => $cat->equipements->count(),
                'value' => $cat->equipements->sum('total_value'),
            ])
            ->filter(fn($c) => $c['count'] > 0)
            ->sortByDesc('value')
            ->values();

        // Mouvements par mois (12 derniers mois)
        $monthlyMovements = collect(range(11, 0))->map(function ($monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            return [
                'label' => $date->isoFormat('MMM YY'),
                'in'    => StockMovement::whereYear('created_at', $date->year)
                               ->whereMonth('created_at', $date->month)
                               ->where('type', 'in')->sum('quantity'),
                'out'   => StockMovement::whereYear('created_at', $date->year)
                               ->whereMonth('created_at', $date->month)
                               ->where('type', 'out')->sum('quantity'),
            ];
        });

        // Produits en rupture ou stock bas
        $alertProducts = Equipment::with('category')
            ->active()
            ->lowStock()
            ->orderBy('current_stock')
            ->get();

        // Rapport complet produits
        $allProducts = Equipment::with(['category', 'supplier'])
            ->active()
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        return view('reports.index', compact(
            'totalValue', 'topProducts', 'valueByCategory',
            'monthlyMovements', 'alertProducts', 'allProducts'
        ));
    }

    public function exportCsv()
    {
        $products = Equipment::with(['category', 'supplier'])->active()->orderBy('name')->get();
        $csv  = "\xEF\xBB\xBF"; // BOM UTF-8
        $csv .= "Référence;Nom;Catégorie;Fournisseur;Prix Achat (FCFA);Prix Vente (FCFA);Stock;Seuil;Valeur Stock (FCFA);Statut\n";
        foreach ($products as $p) {
            $csv .= implode(';', [
                $p->reference, $p->name,
                $p->category->name ?? '—',
                $p->supplier->name ?? '—',
                $p->purchase_price, $p->sale_price ?? '',
                $p->current_stock, $p->alert_threshold,
                $p->total_value, $p->stock_status_label,
            ]) . "\n";
        }
        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="rapport-stock-' . date('Y-m-d') . '.csv"',
        ]);
    }

    public function exportMovementsCsv(Request $request)
    {
        $query = StockMovement::with(['equipment', 'user'])->latest();
        if ($from = $request->date_from) $query->whereDate('created_at', '>=', $from);
        if ($to   = $request->date_to)   $query->whereDate('created_at', '<=', $to);

        $movements = $query->get();
        $csv  = "\xEF\xBB\xBF";
        $csv .= "Date;Produit;Référence;Type;Quantité;Stock Avant;Stock Après;Motif;Opérateur;Document\n";
        foreach ($movements as $m) {
            $csv .= implode(';', [
                $m->created_at->format('d/m/Y H:i'),
                $m->equipment->name ?? '—',
                $m->equipment->reference ?? '—',
                $m->type_label,
                $m->quantity,
                $m->stock_before,
                $m->stock_after,
                $m->reason,
                $m->user->name ?? '—',
                $m->reference_doc ?? '',
            ]) . "\n";
        }
        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="mouvements-' . date('Y-m-d') . '.csv"',
        ]);
    }
}
