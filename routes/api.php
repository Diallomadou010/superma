<?php

use App\Http\Controllers\Api\CategorieController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\FournisseurController;
use App\Http\Controllers\Api\LigneVenteController;
use App\Http\Controllers\Api\MouvementStockController;
use App\Http\Controllers\Api\ProduitController;
use App\Http\Controllers\Api\VenteController;
use Illuminate\Support\Facades\Route;

Route::apiResources([
    'categories' => CategorieController::class,
    'fournisseurs' => FournisseurController::class,
    'produits' => ProduitController::class,
    'clients' => ClientController::class,
    'ventes' => VenteController::class,
    'lignes-ventes' => LigneVenteController::class,
    'mouvements-stock' => MouvementStockController::class,
]);
