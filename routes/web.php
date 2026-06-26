<?php

use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FournisseurController;
use App\Http\Controllers\Admin\LigneVenteController;
use App\Http\Controllers\Admin\MouvementStockController;
use App\Http\Controllers\Admin\ProduitController;
use App\Http\Controllers\Admin\VenteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategorieController::class);
    Route::resource('produits', ProduitController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('fournisseurs', FournisseurController::class);
    Route::get('ventes/caisse', [VenteController::class, 'caisse'])->name('ventes.caisse');
    Route::post('ventes/caisse', [VenteController::class, 'store'])->name('ventes.caisse.store');
    Route::resource('ventes', VenteController::class);
    Route::get('ventes/{vente}/ticket', [VenteController::class, 'ticket'])->name('ventes.ticket');
    Route::resource('mouvements-stock', MouvementStockController::class);
    Route::resource('lignes-ventes', LigneVenteController::class);
});
