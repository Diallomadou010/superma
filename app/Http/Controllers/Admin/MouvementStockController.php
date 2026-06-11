<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MouvementStock;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MouvementStockController extends Controller
{
    public function index()
    {
        return view('admin.mouvements-stock.index', [
            'mouvementsStock' => MouvementStock::with(['produit', 'user'])->orderByDesc('created_at')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.mouvements-stock.form', [
            'mouvementStock' => new MouvementStock(),
            'produits' => Produit::orderBy('nom')->get(),
            'action' => route('admin.mouvements-stock.store'),
            'method' => 'POST',
            'title' => 'Nouveau mouvement de stock',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'type' => 'required|in:entree,sortie,ajustement',
            'quantite' => 'required|integer|min:1',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $data['user_id'] = Auth::id();

        MouvementStock::create($data);

        return redirect()->route('admin.mouvements-stock.index')->with('success', 'Mouvement de stock créé.');
    }

    public function edit(MouvementStock $mouvementStock)
    {
        return view('admin.mouvements-stock.form', [
            'mouvementStock' => $mouvementStock,
            'produits' => Produit::orderBy('nom')->get(),
            'action' => route('admin.mouvements-stock.update', $mouvementStock),
            'method' => 'PUT',
            'title' => 'Modifier le mouvement de stock',
        ]);
    }

    public function update(Request $request, MouvementStock $mouvementStock)
    {
        $data = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'type' => 'required|in:entree,sortie,ajustement',
            'quantite' => 'required|integer|min:1',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $mouvementStock->update($data);

        return redirect()->route('admin.mouvements-stock.index')->with('success', 'Mouvement de stock mis à jour.');
    }

    public function destroy(MouvementStock $mouvementStock)
    {
        $mouvementStock->delete();

        return redirect()->route('admin.mouvements-stock.index')->with('success', 'Mouvement de stock supprimé.');
    }
}
