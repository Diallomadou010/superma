<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LigneVente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LigneVenteController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(LigneVente::with(['vente', 'produit'])->orderByDesc('id')->get());
    }

    public function store(Request $request): JsonResponse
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

        return response()->json(LigneVente::create($data), 201);
    }

    public function show(LigneVente $ligneVente): JsonResponse
    {
        return response()->json($ligneVente->load(['vente', 'produit']));
    }

    public function update(Request $request, LigneVente $ligneVente): JsonResponse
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

        $ligneVente->update($data);

        return response()->json($ligneVente);
    }

    public function destroy(LigneVente $ligneVente): JsonResponse
    {
        $ligneVente->delete();

        return response()->noContent();
    }
}
