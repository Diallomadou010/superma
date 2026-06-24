<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Product;
use App\Models\Client;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CommandeController extends Controller
{
    public function index(Request $request)
    {
        $query = Commande::with(['client', 'fournisseur', 'user']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $commandes = $query->latest()->paginate(20)->withQueryString();

        return view('commandes.index', compact('commandes'));
    }

    public function create()
    {
        $products     = Product::actif()->with('categorie')->orderBy('nom')->get();
        $clients      = Client::orderBy('nom')->get();
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        return view('commandes.create', compact('products', 'clients', 'fournisseurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type'          => 'required|in:vente,achat',
            'produits'      => 'required|array|min:1',
            'produits.*.id' => 'required|exists:products,id',
            'produits.*.quantite' => 'required|integer|min:1',
            'montant_paye'  => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $total = 0;
            $lignes = [];

            foreach ($request->produits as $item) {
                $product = Product::findOrFail($item['id']);
                $qty     = (int) $item['quantite'];

                // Vérification du stock pour une vente
                if ($request->type === 'vente' && $product->quantite_stock < $qty) {
                    throw new \Exception("Stock insuffisant pour : {$product->nom} (dispo: {$product->quantite_stock})");
                }

                $prix_unit = $request->type === 'vente' ? $product->prix_vente : $product->prix_achat;
                $prix_tot  = $prix_unit * $qty;
                $total    += $prix_tot;

                $lignes[] = [
                    'product'      => $product,
                    'quantite'     => $qty,
                    'prix_unitaire'=> $prix_unit,
                    'prix_total'   => $prix_tot,
                ];
            }

            $montantPaye = min((float) $request->montant_paye, $total);
            $reste       = $total - $montantPaye;

            $statut = 'payé';
            if ($reste > 0 && $montantPaye > 0) $statut = 'partiel';
            if ($montantPaye == 0) $statut = 'impayé';

            $commande = Commande::create([
                'user_id'       => Auth::id(),
                'client_id'     => $request->client_id ?: null,
                'fournisseur_id'=> $request->fournisseur_id ?: null,
                'total'         => $total,
                'montant_paye'  => $montantPaye,
                'type'          => $request->type,
                'statut'        => $statut,
                'note'          => $request->note,
            ]);

            // Mise à jour du stock + pivot
            foreach ($lignes as $ligne) {
                $commande->products()->attach($ligne['product']->id, [
                    'quantite'      => $ligne['quantite'],
                    'prix_unitaire' => $ligne['prix_unitaire'],
                    'prix_total'    => $ligne['prix_total'],
                ]);

                if ($request->type === 'vente') {
                    $ligne['product']->decrement('quantite_stock', $ligne['quantite']);
                } else {
                    $ligne['product']->increment('quantite_stock', $ligne['quantite']);
                }
            }

            // Mise à jour du crédit client (si paiement partiel d'une vente)
            if ($request->type === 'vente' && $reste > 0 && $request->filled('client_id')) {
                $client = \App\Models\Client::find($request->client_id);
                if ($client) {
                    $client->increment('credit', $reste);
                }
            }
        });

        return redirect()->route('commandes.index')
                         ->with('success', 'Commande enregistrée avec succès.');
    }

    public function show(Commande $commande)
    {
        $commande->load(['products', 'client', 'fournisseur', 'user']);
        return view('commandes.show', compact('commande'));
    }

    public function edit(Commande $commande)
    {
        // Les commandes ne s'éditent pas : on les annule et recrée
        return redirect()->route('commandes.show', $commande)
                         ->with('error', 'Pour modifier, veuillez annuler et recréer la commande.');
    }

    public function update(Request $request, Commande $commande)
    {
        // Seule la note et le statut peuvent être mis à jour
        $request->validate([
            'note'   => 'nullable|string|max:500',
            'statut' => 'required|in:payé,partiel,impayé',
            'montant_paye' => 'required|numeric|min:0',
        ]);

        $ancienMontantPaye = (float) $commande->montant_paye;
        $nouveauMontantPaye = min((float) $request->montant_paye, (float) $commande->total);
        $diff = $nouveauMontantPaye - $ancienMontantPaye;

        $commande->update([
            'note'         => $request->note,
            'statut'       => $request->statut,
            'montant_paye' => $nouveauMontantPaye,
        ]);

        // Ajustement du crédit client si vente
        if ($commande->type === 'vente' && $diff != 0 && $commande->client_id) {
            $client = $commande->client;
            $nouveauCredit = max(0, (float)$client->credit - $diff);
            $client->update(['credit' => $nouveauCredit]);
        }

        return redirect()->route('commandes.show', $commande)
                         ->with('success', 'Commande mise à jour.');
    }

    public function destroy(Commande $commande)
    {
        DB::transaction(function () use ($commande) {
            // Restaurer le stock
            foreach ($commande->products as $product) {
                $qty = $product->pivot->quantite;
                if ($commande->type === 'vente') {
                    $product->increment('quantite_stock', $qty);
                } else {
                    $product->decrement('quantite_stock', $qty);
                }
            }

            // Restaurer le crédit client si applicable
            $reste = (float)$commande->total - (float)$commande->montant_paye;
            if ($commande->type === 'vente' && $reste > 0 && $commande->client_id) {
                $client = $commande->client;
                $client->update(['credit' => max(0, (float)$client->credit - $reste)]);
            }

            $commande->delete();
        });

        return redirect()->route('commandes.index')
                         ->with('success', 'Commande annulée et stock restauré.');
    }

    // ── Ticket PDF ────────────────────────────────────────────────────────────
    public function ticket(Commande $commande)
    {
        $commande->load(['products', 'client', 'user']);
        $pdf = Pdf::loadView('commandes.ticket', compact('commande'))
                  ->setPaper([0, 0, 226.77, 500], 'portrait'); // largeur 80mm
        return $pdf->stream('ticket-' . $commande->id . '.pdf');
    }

    // ── Statistiques ──────────────────────────────────────────────────────────
    public function statistiques(Request $request)
    {
        $debut = $request->get('debut', now()->startOfMonth()->format('Y-m-d'));
        $fin   = $request->get('fin',   now()->format('Y-m-d'));

        // Totaux globaux
        $totalVentes   = Commande::ventes()->whereBetween('created_at', [$debut . ' 00:00:00', $fin . ' 23:59:59'])->sum('total');
        $totalAchats   = Commande::achats()->whereBetween('created_at', [$debut . ' 00:00:00', $fin . ' 23:59:59'])->sum('total');
        $nbVentes      = Commande::ventes()->whereBetween('created_at', [$debut . ' 00:00:00', $fin . ' 23:59:59'])->count();
        $totalCredits  = Commande::ventes()->whereBetween('created_at', [$debut . ' 00:00:00', $fin . ' 23:59:59'])
                                 ->whereIn('statut', ['partiel', 'impayé'])->sum(DB::raw('total - montant_paye'));

        // Ventes par produit
        $ventesParProduit = DB::table('commande_product')
            ->join('commandes', 'commandes.id', '=', 'commande_product.commande_id')
            ->join('products',  'products.id',  '=', 'commande_product.product_id')
            ->where('commandes.type', 'vente')
            ->whereBetween('commandes.created_at', [$debut . ' 00:00:00', $fin . ' 23:59:59'])
            ->select(
                'products.nom',
                DB::raw('SUM(commande_product.quantite) as total_quantite'),
                DB::raw('SUM(commande_product.prix_total) as total_montant')
            )
            ->groupBy('products.id', 'products.nom')
            ->orderByDesc('total_montant')
            ->limit(10)
            ->get();

        // Ventes par jour (courbe)
        $ventesParJour = Commande::ventes()
            ->whereBetween('created_at', [$debut . ' 00:00:00', $fin . ' 23:59:59'])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Produits à stock faible
        $stockFaible = Product::stockFaible(5)->with('categorie')->get();

        return view('stats.index', compact(
            'totalVentes', 'totalAchats', 'nbVentes', 'totalCredits',
            'ventesParProduit', 'ventesParJour', 'stockFaible', 'debut', 'fin'
        ));
    }
}
