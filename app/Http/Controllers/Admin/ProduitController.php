<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Fournisseur;
use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        return view('admin.produits.index', [
            'produits' => Produit::with(['categorie', 'fournisseur'])->orderBy('nom')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.produits.form', [
            'produit' => new Produit(),
            'categories' => Categorie::orderBy('nom')->get(),
            'fournisseurs' => Fournisseur::orderBy('nom')->get(),
            'action' => route('admin.produits.store'),
            'method' => 'POST',
            'title' => 'Nouveau produit',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reference' => 'required|string|max:50',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'prix_achat' => 'required|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'stock_minimum' => 'nullable|integer|min:0',
            'actif' => 'sometimes|boolean',
            'code_barres' => 'nullable|string|max:100',
            'date_expiration' => 'nullable|date|date_format:Y-m-d',
        ]);

        Produit::create($data);

        return redirect()->route('admin.produits.index')->with('success', 'Produit créé.');
    }

    public function edit(Produit $produit)
    {
        return view('admin.produits.form', [
            'produit' => $produit,
            'categories' => Categorie::orderBy('nom')->get(),
            'fournisseurs' => Fournisseur::orderBy('nom')->get(),
            'action' => route('admin.produits.update', $produit),
            'method' => 'PUT',
            'title' => 'Modifier le produit',
        ]);
    }

    public function update(Request $request, Produit $produit)
    {
        $data = $request->validate([
            'reference' => 'required|string|max:50',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'prix_achat' => 'required|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'stock_minimum' => 'nullable|integer|min:0',
            'actif' => 'sometimes|boolean',
            'code_barres' => 'nullable|string|max:100',
            'date_expiration' => 'nullable|date|date_format:Y-m-d',
        ]);

        $produit->update($data);

        return redirect()->route('admin.produits.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(Produit $produit)
    {
        $produit->delete();

        return redirect()->route('admin.produits.index')->with('success', 'Produit supprimé.');
    }
}
