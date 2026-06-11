<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.categories.form', [
            'categorie' => new Categorie(),
            'action' => route('admin.categories.store'),
            'method' => 'POST',
            'title' => 'Nouvelle catégorie',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Categorie::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée.');
    }

    public function edit(Categorie $categorie)
    {
        return view('admin.categories.form', [
            'categorie' => $categorie,
            'action' => route('admin.categories.update', $categorie),
            'method' => 'PUT',
            'title' => 'Modifier la catégorie',
        ]);
    }

    public function update(Request $request, Categorie $categorie)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $categorie->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Categorie $categorie)
    {
        $categorie->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée.');
    }
}
