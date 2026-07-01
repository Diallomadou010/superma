<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Client::class, 'client');
    }

    public function index(Request $request)
    {
        $query = Client::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nom', 'like', '%' . $request->search . '%')
                  ->orWhere('telephone', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $clients = $query->latest()->paginate(15)->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'email'     => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:30',
            'adresse'   => 'nullable|string|max:500',
            'credit'    => 'nullable|numeric|min:0',
        ]);

        $validated['credit'] = $validated['credit'] ?? 0;

        Client::create($validated);

        return redirect()->route('clients.index')
                         ->with('success', 'Client créé avec succès.');
    }

    public function show(Client $client)
    {
        $commandes = $client->commandes()->with('products')->latest()->paginate(10);

        return view('clients.show', compact('client', 'commandes'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'email'     => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:30',
            'adresse'   => 'nullable|string|max:500',
            'credit'    => 'nullable|numeric|min:0',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')
                         ->with('success', 'Client modifié.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
                         ->with('success', 'Client supprimé.');
    }

    public function remboursement(Request $request, Client $client)
    {
        $request->validate([
            'montant' => 'required|numeric|min:0.01',
        ]);

        if ($request->montant > $client->credit) {
            return redirect()->back()->with('error', 'Montant supérieur au crédit du client.');
        }

        $client->decrement('credit', $request->montant);

        return redirect()->back()->with('success',
            'Crédit remboursé : ' . number_format($request->montant, 2) . ' FCFA'
        );
    }


    public function ajouterCredit(Request $request, Client $client)
{
    $request->validate([
        'montant' => 'required|numeric|min:0.01',
    ]);

    $client->increment('credit', $request->montant);

    return back()->with('success', 'Crédit ajouté.');
}

 public function retirerCredit(Request $request, Client $client)
{
    $request->validate([
        'montant' => 'required|numeric|min:0.01',
    ]);

    if ($request->montant > $client->credit) {
        return back()->with('error', 'Montant supérieur au crédit.');
    }

    $client->decrement('credit', $request->montant);

    return back()->with('success', 'Crédit retiré.');
}




}
