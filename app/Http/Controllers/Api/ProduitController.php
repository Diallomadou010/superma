<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Produit::with(['categorie', 'fournisseur'])->orderBy('nom')->get());
    }

    public function store(Request $request): JsonResponse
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
        ]);

        return response()->json(Produit::create($data), 201);
    }

    public function show(Produit $produit): JsonResponse
    {
        return response()->json($produit->load(['categorie', 'fournisseur', 'lignesVente', 'mouvementsStock']));
    }

    public function update(Request $request, Produit $produit): JsonResponse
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
        ]);

        $produit->update($data);

        return response()->json($produit);
    }

    public function destroy(Produit $produit): JsonResponse
    {
        $produit->delete();

        return response()->noContent();
    }
}
