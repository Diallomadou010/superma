<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\LigneVente;
use App\Models\Produit;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'categoriesCount' => Categorie::count(),
            'produitsCount' => Produit::count(),
            'clientsCount' => Client::count(),
            'fournisseursCount' => Fournisseur::count(),
            'ventesCount' => \App\Models\Vente::count(),
            'lignesVenteCount' => LigneVente::count(),
            'mouvementsStockCount' => \App\Models\MouvementStock::count(),
        ]);
    }
}
