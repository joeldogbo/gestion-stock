<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Routes publiques — Authentification
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Routes protégées — Utilisateurs connectés
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role'])->group(function () {

    // Tableau de bord
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Produits
    Route::get('/products/export-excel', [ProductController::class, 'exportExcel'])->name('products.export.excel');
    Route::get('/products/export-pdf',   [ProductController::class, 'exportPdf'])->name('products.export.pdf');
    Route::resource('products', ProductController::class);

    // Mouvements de stock
    Route::resource('movements', StockMovementController::class)->only(['index', 'create', 'store', 'show']);

    // Catégories
    Route::resource('categories', CategoryController::class);

    // Fournisseurs
    Route::resource('suppliers', SupplierController::class);

    // Rapports
    Route::get('/reports',                   [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-stock',      [ReportController::class, 'exportCsv'])->name('reports.export.stock');
    Route::get('/reports/export-movements',  [ReportController::class, 'exportMovementsCsv'])->name('reports.export.movements');

    // Gestion des utilisateurs (admin uniquement)
    Route::resource('users', UserController::class)->middleware('role:admin');

    // Notifications / Journal d'activité
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unreadCount');
});
