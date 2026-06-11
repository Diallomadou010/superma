<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        return view('admin.clients.index', [
            'clients' => Client::orderBy('nom')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.clients.form', [
            'client' => new Client(),
            'action' => route('admin.clients.store'),
            'method' => 'POST',
            'title' => 'Nouveau client',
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

        Client::create($data);

        return redirect()->route('admin.clients.index')->with('success', 'Client créé.');
    }

    public function edit(Client $client)
    {
        return view('admin.clients.form', [
            'client' => $client,
            'action' => route('admin.clients.update', $client),
            'method' => 'PUT',
            'title' => 'Modifier le client',
        ]);
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:50',
            'adresse' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $client->update($data);

        return redirect()->route('admin.clients.index')->with('success', 'Client mis à jour.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('admin.clients.index')->with('success', 'Client supprimé.');
    }
}
