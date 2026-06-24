<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| ROUTES PROTÉGÉES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // 👤 PROFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | 📦 MODULE SUPÉRETTE
    |--------------------------------------------------------------------------
    */


    // PRODUITS
    Route::resource('produits', ProductController::class);

     // CATEGORIES
    Route::resource('categories', CategorieController::class);


    // CLIENTS
    Route::resource('clients', ClientController::class);


    // REMBOURSEMENT
    Route::post('/clients/{client}/remboursement', [ClientController::class, 'remboursement'])
    ->name('clients.remboursement');

    // FOURNISSEURS
    Route::resource('fournisseurs', FournisseurController::class);

    // 👨‍💼 UTILISATEURS
    Route::resource('users', UserController::class)->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | 🧾 POS (CAISSE MODERNE)
    |--------------------------------------------------------------------------
    */

    // Ouvrir caisse
    Route::get('/pos', [VenteController::class, 'pos'])->name('pos');

    // Validation vente (panier)
    Route::post('/pos/checkout', [VenteController::class, 'checkout'])->name('pos.checkout');

    // 📊 Historique ventes (lecture seule)
    Route::get('/ventes', [VenteController::class, 'index'])->name('ventes.index');

});

/*
|--------------------------------------------------------------------------
| ⚡ TOGGLE PRODUIT ACTIF
|--------------------------------------------------------------------------
*/
Route::patch('/produits/{produit}/toggle-actif', [ProductController::class, 'toggleActif'])
    ->name('produits.toggle-actif');

/*
|--------------------------------------------------------------------------
| AUTH BREEZE
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
