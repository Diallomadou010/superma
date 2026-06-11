<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VenteController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Vente::with(['client', 'user', 'lignesVente'])->orderByDesc('date')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'user_id' => 'nullable|exists:users,id',
            'date' => 'required|date',
            'sous_total' => 'required|numeric|min:0',
            'taxe' => 'nullable|numeric|min:0',
            'remise' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'methode_paiement' => 'nullable|string|max:100',
            'statut' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        return response()->json(Vente::create($data), 201);
    }

    public function show(Vente $vente): JsonResponse
    {
        return response()->json($vente->load(['client', 'user', 'lignesVente']));
    }

    public function update(Request $request, Vente $vente): JsonResponse
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'user_id' => 'nullable|exists:users,id',
            'date' => 'required|date',
            'sous_total' => 'required|numeric|min:0',
            'taxe' => 'nullable|numeric|min:0',
            'remise' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'methode_paiement' => 'nullable|string|max:100',
            'statut' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $vente->update($data);

        return response()->json($vente);
    }

    public function destroy(Vente $vente): JsonResponse
    {
        $vente->delete();

        return response()->noContent();
    }
}
