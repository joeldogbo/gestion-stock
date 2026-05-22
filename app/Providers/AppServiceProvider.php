<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

use App\Models\Equipment;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;
use App\Models\StockMovement;
use App\Models\ActivityLog;

use App\Observers\EquipmentObserver;
use App\Observers\CategoryObserver;
use App\Observers\SupplierObserver;
use App\Observers\UserObserver;
use App\Observers\StockMovementObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // ── Observers CRUD ──────────────────────────────────────
        Equipment::observe(EquipmentObserver::class);
        Category::observe(CategoryObserver::class);
        Supplier::observe(SupplierObserver::class);
        User::observe(UserObserver::class);
        StockMovement::observe(StockMovementObserver::class);

        // ── View Composer : badge notifications dans le layout ──
        View::composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $count = ActivityLog::visibleTo(auth()->user())->unread()->count();
                $recent = ActivityLog::with('user')
                    ->visibleTo(auth()->user())
                    ->latest()
                    ->take(5)
                    ->get();
                $view->with([
                    'notifCount'  => $count,
                    'notifRecent' => $recent,
                ]);
            } else {
                $view->with(['notifCount' => 0, 'notifRecent' => collect()]);
            }
        });
    }
}
