<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index()
    {
        return view('admin.fournisseurs.index', [
            'fournisseurs' => Fournisseur::orderBy('nom')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.fournisseurs.form', [
            'fournisseur' => new Fournisseur(),
            'action' => route('admin.fournisseurs.store'),
            'method' => 'POST',
            'title' => 'Nouveau fournisseur',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:50',
            'adresse' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        Fournisseur::create($data);

        return redirect()->route('admin.fournisseurs.index')->with('success', 'Fournisseur créé.');
    }

    public function edit(Fournisseur $fournisseur)
    {
        return view('admin.fournisseurs.form', [
            'fournisseur' => $fournisseur,
            'action' => route('admin.fournisseurs.update', $fournisseur),
            'method' => 'PUT',
            'title' => 'Modifier le fournisseur',
        ]);
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:50',
            'adresse' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $fournisseur->update($data);

        return redirect()->route('admin.fournisseurs.index')->with('success', 'Fournisseur mis à jour.');
    }

    public function destroy(Fournisseur $fournisseur)
    {
        $fournisseur->delete();

        return redirect()->route('admin.fournisseurs.index')->with('success', 'Fournisseur supprimé.');
    }
}
