<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\StockMovement;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_products'   => Equipment::active()->count(),
            'low_stock_count'  => Equipment::active()->lowStock()->count(),
            'total_stock_value'=> Equipment::active()->get()->sum('total_value'),
            'movements_today'  => StockMovement::whereDate('created_at', today())->count(),
            'movements_in_today'  => StockMovement::whereDate('created_at', today())->where('type', 'in')->sum('quantity'),
            'movements_out_today' => StockMovement::whereDate('created_at', today())->where('type', 'out')->sum('quantity'),
            'total_categories' => Category::count(),
            'total_suppliers'  => Supplier::where('is_active', true)->count(),
        ];

        // Produits en alerte
        $lowStockProducts = Equipment::with(['category'])
            ->active()
            ->lowStock()
            ->orderBy('current_stock')
            ->take(8)
            ->get();

        // Derniers mouvements
        $recentMovements = StockMovement::with(['equipment', 'user'])
            ->latest()
            ->take(8)
            ->get();

        // Répartition par catégorie (pour graphique donut)
        $categoryStats = Category::withCount('equipements')
            ->with(['equipements' => fn($q) => $q->active()])
            ->get()
            ->map(fn($cat) => [
                'name'  => $cat->name,
                'icon'  => $cat->icon,
                'count' => $cat->equipements_count,
                'value' => $cat->equipements->sum('total_value'),
            ]);

        // Activité des 7 derniers jours
        $weekActivity = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'label' => $date->isoFormat('ddd'),
                'date'  => $date->toDateString(),
                'in'    => StockMovement::whereDate('created_at', $date)->where('type', 'in')->sum('quantity'),
                'out'   => StockMovement::whereDate('created_at', $date)->where('type', 'out')->sum('quantity'),
                'total' => StockMovement::whereDate('created_at', $date)->count(),
            ];
        });

        return view('dashboard.index', compact(
            'stats', 'lowStockProducts', 'recentMovements', 'categoryStats', 'weekActivity'
        ));
    }
}
