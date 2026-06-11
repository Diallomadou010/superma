<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VenteController extends Controller
{
    public function index()
    {
        return view('admin.ventes.index', [
            'ventes' => Vente::with(['client', 'user'])->orderByDesc('date')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.ventes.form', [
            'vente' => new Vente(),
            'clients' => Client::orderBy('nom')->get(),
            'action' => route('admin.ventes.store'),
            'method' => 'POST',
            'title' => 'Nouvelle vente',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'date' => 'required|date',
            'sous_total' => 'required|numeric|min:0',
            'taxe' => 'nullable|numeric|min:0',
            'remise' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'methode_paiement' => 'nullable|string|max:100',
            'statut' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $data['user_id'] = Auth::id();

        Vente::create($data);

        return redirect()->route('admin.ventes.index')->with('success', 'Vente créée.');
    }

    public function edit(Vente $vente)
    {
        return view('admin.ventes.form', [
            'vente' => $vente,
            'clients' => Client::orderBy('nom')->get(),
            'action' => route('admin.ventes.update', $vente),
            'method' => 'PUT',
            'title' => 'Modifier la vente',
        ]);
    }

    public function update(Request $request, Vente $vente)
    {
        $data = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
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

        return redirect()->route('admin.ventes.index')->with('success', 'Vente mise à jour.');
    }

    public function destroy(Vente $vente)
    {
        $vente->delete();

        return redirect()->route('admin.ventes.index')->with('success', 'Vente supprimée.');
    }
}
