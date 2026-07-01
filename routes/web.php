<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TicketController;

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

    // CATEGORIES, CLIENTS, FOURNISSEURS : gestion réservée aux administrateurs
    Route::middleware(\App\Http\Middleware\EnsureUserIsAdmin::class)->group(function () {
        Route::resource('categories', CategorieController::class);
        Route::resource('clients', ClientController::class);
        Route::post('/clients/{client}/remboursement', [ClientController::class, 'remboursement'])
            ->name('clients.remboursement');
        Route::resource('fournisseurs', FournisseurController::class);

        // 👨‍💼 UTILISATEURS (accès réservé aux administrateurs)
        Route::resource('users', UserController::class)->except(['show']);
        // Changer le rôle d'un utilisateur
        Route::post('/users/{user}/role', [UserController::class, 'updateRole'])
            ->name('users.update.role');
    });

    /*
    |--------------------------------------------------------------------------
    | ⚡ TOGGLE PRODUIT ACTIF
    |--------------------------------------------------------------------------
    */
    Route::patch('/produits/{produit}/toggle-actif', [ProductController::class, 'toggleActif'])
        ->middleware(\App\Http\Middleware\EnsureUserIsAdmin::class)
        ->name('produits.toggle-actif');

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
    Route::delete('/ventes/{vente}', [VenteController::class, 'destroy'])->name('ventes.destroy');

    // Impression de ticket
    Route::get('/pos/ticket/{vente}', [TicketController::class, 'show'])
        ->name('pos.ticket');
    Route::get('/pos/receipt/{vente}', [TicketController::class, 'show'])
        ->name('pos.receipt');

});

/*
|--------------------------------------------------------------------------
| AUTH BREEZE
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
