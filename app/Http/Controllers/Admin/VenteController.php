<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Logging\ActivityLogger;
use App\Models\Client;
use App\Models\LigneVente;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

    public function caisse()
    {
        return view('admin.ventes.caisse', [
            'clients' => Client::orderBy('nom')->get(),
            'produits' => Produit::where('actif', true)->orderBy('nom')->get(),
            'action' => route('admin.ventes.caisse.store'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'date' => 'required|date',
            'sous_total' => 'nullable|numeric|min:0',
            'taxe' => 'nullable|numeric|min:0',
            'remise' => 'nullable|numeric|min:0',
            'total' => 'nullable|numeric|min:0',
            'methode_paiement' => 'nullable|string|max:100',
            'statut' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'lignes' => 'nullable|array',
            'lignes.*.produit_id' => 'required_with:lignes|exists:produits,id',
            'lignes.*.quantite' => 'required_with:lignes|integer|min:1',
            'lignes.*.prix_unitaire' => 'required_with:lignes|numeric|min:0',
            'lignes.*.prix_total' => 'required_with:lignes|numeric|min:0',
            'lignes.*.remise' => 'nullable|numeric|min:0',
        ]);

        $data['user_id'] = Auth::id();

        if (empty($data['lignes'])) {
            $data['sous_total'] = $data['sous_total'] ?? 0;
            $data['taxe'] = $data['taxe'] ?? 0;
            $data['remise'] = $data['remise'] ?? 0;
            $data['total'] = $data['total'] ?? 0;

            $vente = Vente::create($data);

            ActivityLogger::info('Vente créée', ['vente_id' => $vente->id, 'user_id' => Auth::id(), 'client_id' => $data['client_id'] ?? null]);

            return redirect()->route('admin.ventes.index')->with('success', 'Vente créée.');
        }

        $ticketUrl = null;
        $vente = null;

        try {
            DB::transaction(function () use ($data, &$ticketUrl, &$vente) {
                $lignes = $data['lignes'];
                unset($data['lignes']);

                $vente = Vente::create([
                    'client_id' => $data['client_id'] ?? null,
                    'user_id' => $data['user_id'],
                    'date' => $data['date'],
                    'sous_total' => 0,
                    'taxe' => 0,
                    'remise' => $data['remise'] ?? 0,
                    'total' => 0,
                    'methode_paiement' => $data['methode_paiement'] ?? 'espece',
                    'statut' => $data['statut'] ?? 'terminee',
                    'notes' => $data['notes'] ?? null,
                ]);

                $sousTotal = 0;
                foreach ($lignes as $ligne) {
                    $produit = Produit::lockForUpdate()->find($ligne['produit_id']);
                    if (! $produit) {
                        continue;
                    }

                    $quantite = (int) $ligne['quantite'];
                    if ($produit->stock < $quantite) {
                        throw new \Exception('Stock insuffisant pour le produit : '.$produit->nom);
                    }

                    $prixTotal = round((float) $ligne['prix_unitaire'] * $quantite - (float) ($ligne['remise'] ?? 0), 2);
                    $sousTotal += $prixTotal;

                    LigneVente::create([
                        'vente_id' => $vente->id,
                        'produit_id' => $produit->id,
                        'quantite' => $quantite,
                        'prix_unitaire' => $ligne['prix_unitaire'],
                        'prix_total' => $prixTotal,
                        'remise' => $ligne['remise'] ?? 0,
                        'notes' => 'Vente caisse',
                    ]);

                    $produit->decrement('stock', $quantite);
                    MouvementStock::create([
                        'produit_id' => $produit->id,
                        'user_id' => $data['user_id'],
                        'type' => 'sortie',
                        'quantite' => $quantite,
                        'reference' => 'VENTE-'.$vente->id,
                        'notes' => 'Sortie stock automatique après vente caisse.',
                    ]);
                }

                $taxe = round($sousTotal * 0.055, 2);
                $vente->update([
                    'sous_total' => $sousTotal,
                    'taxe' => $taxe,
                    'total' => round($sousTotal + $taxe - ($data['remise'] ?? 0), 2),
                ]);

                ActivityLogger::info('Vente caisse créée', ['vente_id' => $vente->id, 'user_id' => $data['user_id'], 'client_id' => $data['client_id'] ?? null]);

                $ticketUrl = route('admin.ventes.ticket', $vente);
            });
        } catch (\Exception $exception) {
            return redirect()->back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        $autoDownload = class_exists(\Barryvdh\DomPDF\Facade\Pdf::class);

        if (! $autoDownload) {
            return redirect()->route('admin.ventes.index')->with('success', 'Vente caisse créée.')->with('ticket_url', $ticketUrl);
        }

        return view('admin.ventes.caisse-success', [
            'vente' => $vente,
            'ticket_url' => $ticketUrl,
            'auto_download' => true,
        ]);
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

        ActivityLogger::info('Vente mise à jour', ['vente_id' => $vente->id, 'user_id' => Auth::id()]);

        return redirect()->route('admin.ventes.index')->with('success', 'Vente mise à jour.');
    }

    public function destroy(Vente $vente)
    {
        $vente->delete();

        ActivityLogger::info('Vente supprimée', ['vente_id' => $vente->id, 'user_id' => Auth::id()]);

        return redirect()->route('admin.ventes.index')->with('success', 'Vente supprimée.');
    }

    public function ticket(Vente $vente)
    {
        $vente->loadMissing(['client', 'user', 'lignesVente.produit']);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.ventes.ticket', compact('vente'))
                ->download('ticket-vente-'.$vente->id.'.pdf');
        }

        return view('admin.ventes.ticket', compact('vente'));
    }
}
