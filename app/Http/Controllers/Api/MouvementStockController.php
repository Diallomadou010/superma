<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MouvementStock;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MouvementStockController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(MouvementStock::with(['produit', 'user'])->orderByDesc('id')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'user_id' => 'nullable|exists:users,id',
            'type' => 'required|string|max:100',
            'quantite' => 'required|integer|min:1',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        return response()->json(MouvementStock::create($data), 201);
    }

    public function show(MouvementStock $mouvementStock): JsonResponse
    {
        return response()->json($mouvementStock->load(['produit', 'user']));
    }

    public function update(Request $request, MouvementStock $mouvementStock): JsonResponse
    {
        $data = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'user_id' => 'nullable|exists:users,id',
            'type' => 'required|string|max:100',
            'quantite' => 'required|integer|min:1',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $mouvementStock->update($data);

        return response()->json($mouvementStock);
    }

    public function destroy(MouvementStock $mouvementStock): JsonResponse
    {
        $mouvementStock->delete();

        return response()->noContent();
    }
}
