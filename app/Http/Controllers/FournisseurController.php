<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\Product;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Fournisseur::class, 'fournisseur');
    }

    public function index()
    {
        $fournisseurs = Fournisseur::withCount('products')->latest()->paginate(15);
        return view('fournisseurs.index', compact('fournisseurs'));
    }

    public function create()
    {
        $products = Product::actif()->orderBy('nom')->get();
        return view('fournisseurs.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'email'     => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:30',
            'adresse'   => 'nullable|string|max:500',
        ]);

        $fournisseur = Fournisseur::create($validated);

        if ($request->filled('products')) {
            $fournisseur->products()->sync($request->products);
        }

        return redirect()->route('fournisseurs.index')
                         ->with('success', 'Fournisseur créé avec succès.');
    }

    public function show(Fournisseur $fournisseur)
    {
        $fournisseur->load('products');
        $commandes = $fournisseur->commandes()->latest()->paginate(10);
        return view('fournisseurs.show', compact('fournisseur', 'commandes'));
    }

    public function edit(Fournisseur $fournisseur)
    {
        $products         = Product::actif()->orderBy('nom')->get();
        $selectedProducts = $fournisseur->products->pluck('id')->toArray();
        return view('fournisseurs.edit', compact('fournisseur', 'products', 'selectedProducts'));
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'email'     => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:30',
            'adresse'   => 'nullable|string|max:500',
        ]);

        $fournisseur->update($validated);

        $fournisseur->products()->sync($request->products ?? []);

        return redirect()->route('fournisseurs.index')
                         ->with('success', 'Fournisseur modifié avec succès.');
    }

    public function destroy(Fournisseur $fournisseur)
    {
        $fournisseur->delete();
        return redirect()->route('fournisseurs.index')
                         ->with('success', 'Fournisseur supprimé.');
    }
}
