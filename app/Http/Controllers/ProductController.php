<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Categorie;
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Product::class, 'produit');
    }

    public function index(Request $request)
    {
        $query = Product::with('categorie');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nom', 'like', '%' . $request->search . '%')
                  ->orWhere('code_barre', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        if ($request->filled('actif')) {
            $query->where('actif', $request->actif);
        }

        $products   = $query->latest()->paginate(20)->withQueryString();
        $categories = Categorie::orderBy('nom')->get();

        return view('produits.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories  = Categorie::orderBy('nom')->get();
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        return view('produits.create', compact('categories', 'fournisseurs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:255',
            'code_barre'     => 'nullable|string|unique:products,code_barre',
            'categorie_id'   => 'required|exists:categories,id',
            'prix_achat'     => 'required|numeric|min:0',
            'prix_vente'     => 'required|numeric|min:0',
            'unite'          => 'required|string|max:50',
            'quantite_stock' => 'required|integer|min:0',
            'actif'          => 'boolean',
        ]);

        $validated['actif'] = $request->boolean('actif', true);
        $product = Product::create($validated);

        if ($request->filled('fournisseurs')) {
            $product->fournisseurs()->sync($request->fournisseurs);
        }

        return redirect()->route('produits.index')
                         ->with('success', 'Produit créé avec succès.');
    }

    public function show(Product $produit)
    {
        $produit->load(['categorie', 'fournisseurs']);
        $historique = $produit->commandes()->latest()->take(10)->get();
        return view('produits.show', compact('produit', 'historique'));
    }

    public function edit(Product $produit)
    {
        $categories   = Categorie::orderBy('nom')->get();
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $selectedFournisseurs = $produit->fournisseurs->pluck('id')->toArray();
        return view('produits.edit', compact('produit', 'categories', 'fournisseurs', 'selectedFournisseurs'));
    }

    public function update(Request $request, Product $produit)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:255',
            'code_barre'     => 'nullable|string|unique:products,code_barre,' . $produit->id,
            'categorie_id'   => 'required|exists:categories,id',
            'prix_achat'     => 'required|numeric|min:0',
            'prix_vente'     => 'required|numeric|min:0',
            'unite'          => 'required|string|max:50',
            'quantite_stock' => 'required|integer|min:0',
        ]);

        $validated['actif'] = $request->boolean('actif', false);
        $produit->update($validated);

        if ($request->has('fournisseurs')) {
            $produit->fournisseurs()->sync($request->fournisseurs);
        } else {
            $produit->fournisseurs()->detach();
        }

        return redirect()->route('produits.index')
                         ->with('success', 'Produit modifié avec succès.');
    }

    public function destroy(Product $produit)
    {
        $produit->delete();
        return redirect()->route('produits.index')
                         ->with('success', 'Produit supprimé.');
    }

    public function toggleActif(Product $produit)
    {
        $this->authorize('update', $produit);

        $produit->update(['actif' => !$produit->actif]);

        $etat = $produit->actif ? 'activé' : 'désactivé';

        return redirect()->back()
            ->with('success', "Produit {$etat}.");
    }





}
