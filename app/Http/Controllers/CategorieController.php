<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Categorie::class, 'categorie');
    }

    public function index()
    {
        $categories = Categorie::withCount('products')->latest()->paginate(15);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:categories,nom',
        ]);

        Categorie::create($request->only('nom'));

        return redirect()->route('categories.index')
                         ->with('success', 'Catégorie créée avec succès.');
    }

    public function show(Categorie $categorie)
    {
        $products = $categorie->products()->paginate(10);
        return view('categories.show', compact('categorie', 'products'));
    }

    public function edit(Categorie $categorie)
    {
        return view('categories.edit', compact('categorie'));
    }

    public function update(Request $request, Categorie $categorie)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:categories,nom,' . $categorie->id,
        ]);

        $categorie->update($request->only('nom'));

        return redirect()->route('categories.index')
                         ->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(Categorie $categorie)
    {
        if ($categorie->products()->count() > 0) {
            return redirect()->route('categories.index')
                             ->with('error', 'Impossible de supprimer : cette catégorie contient des produits.');
        }

        $categorie->delete();

        return redirect()->route('categories.index')
                         ->with('success', 'Catégorie supprimée.');
    }
}
