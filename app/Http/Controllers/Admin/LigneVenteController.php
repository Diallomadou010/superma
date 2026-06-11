<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LigneVente;
use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Http\Request;

class LigneVenteController extends Controller
{
    public function index()
    {
        return view('admin.lignes-ventes.index', [
            'lignesVente' => LigneVente::with(['vente', 'produit'])->orderByDesc('id')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.lignes-ventes.form', [
            'ligneVente' => new LigneVente(),
            'ventes' => Vente::orderByDesc('date')->get(),
            'produits' => Produit::orderBy('nom')->get(),
            'action' => route('admin.lignes-ventes.store'),
            'method' => 'POST',
            'title' => 'Nouvelle ligne de vente',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vente_id' => 'required|exists:ventes,id',
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
            'prix_total' => 'required|numeric|min:0',
            'remise' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        LigneVente::create($data);

        return redirect()->route('admin.lignes-ventes.index')->with('success', 'Ligne de vente créée.');
    }

    public function edit(LigneVente $lignesVente)
    {
        return view('admin.lignes-ventes.form', [
            'ligneVente' => $lignesVente,
            'ventes' => Vente::orderByDesc('date')->get(),
            'produits' => Produit::orderBy('nom')->get(),
            'action' => route('admin.lignes-ventes.update', $lignesVente),
            'method' => 'PUT',
            'title' => 'Modifier la ligne de vente',
        ]);
    }

    public function update(Request $request, LigneVente $lignesVente)
    {
        $data = $request->validate([
            'vente_id' => 'required|exists:ventes,id',
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
            'prix_total' => 'required|numeric|min:0',
            'remise' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $lignesVente->update($data);

        return redirect()->route('admin.lignes-ventes.index')->with('success', 'Ligne de vente mise à jour.');
    }

    public function destroy(LigneVente $lignesVente)
    {
        $lignesVente->delete();

        return redirect()->route('admin.lignes-ventes.index')->with('success', 'Ligne de vente supprimée.');
    }
}
