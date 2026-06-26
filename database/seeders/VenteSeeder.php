<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\LigneVente;
use App\Models\Produit;
use App\Models\User;
use App\Models\Vente;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VenteSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $caissier = User::where('email', 'caissier@superette.test')->first();
        $clients = Client::all();
        $produits = Produit::all()->keyBy('reference');

        if (! $caissier || $clients->isEmpty() || $produits->isEmpty()) {
            return;
        }

        $ventes = [
            [
                'client' => $clients->firstWhere('email', 'marie.dupont@example.com'),
                'date' => Carbon::now()->subDays(1),
                'methode_paiement' => 'espece',
                'statut' => 'terminee',
                'notes' => 'Acheté en magasin.',
                'lignes' => [
                    ['reference' => 'P001', 'quantite' => 3, 'remise' => 0],
                    ['reference' => 'P005', 'quantite' => 2, 'remise' => 0],
                ],
            ],
            [
                'client' => $clients->firstWhere('email', 'contact@lebon.fr'),
                'date' => Carbon::now()->subDays(2),
                'methode_paiement' => 'carte',
                'statut' => 'terminee',
                'notes' => 'Facture envoyée.',
                'lignes' => [
                    ['reference' => 'P003', 'quantite' => 4, 'remise' => 0.40],
                    ['reference' => 'P004', 'quantite' => 2, 'remise' => 0.30],
                ],
            ],
            [
                'client' => $clients->firstWhere('email', 'luc.martin@example.com'),
                'date' => Carbon::now()->subDays(3),
                'methode_paiement' => 'espece',
                'statut' => 'terminee',
                'notes' => 'Achat impulsif.',
                'lignes' => [
                    ['reference' => 'P002', 'quantite' => 5, 'remise' => 0],
                    ['reference' => 'P006', 'quantite' => 3, 'remise' => 0.60],
                ],
            ],
        ];

        foreach ($ventes as $venteData) {
            $vente = Vente::create([
                'client_id' => $venteData['client']->id,
                'user_id' => $caissier->id,
                'date' => $venteData['date'],
                'sous_total' => 0,
                'taxe' => 0,
                'remise' => 0,
                'total' => 0,
                'methode_paiement' => $venteData['methode_paiement'],
                'statut' => $venteData['statut'],
                'notes' => $venteData['notes'],
            ]);

            $sousTotal = 0;

            foreach ($venteData['lignes'] as $ligneData) {
                $produit = $produits->get($ligneData['reference']);
                if (! $produit) {
                    continue;
                }

                $prixTotal = ($produit->prix_vente * $ligneData['quantite']) - $ligneData['remise'];
                $sousTotal += $prixTotal;

                LigneVente::create([
                    'vente_id' => $vente->id,
                    'produit_id' => $produit->id,
                    'quantite' => $ligneData['quantite'],
                    'prix_unitaire' => $produit->prix_vente,
                    'prix_total' => $prixTotal,
                    'remise' => $ligneData['remise'],
                    'notes' => 'Vente réalisée via seeder.',
                ]);
            }

            $taxe = round($sousTotal * 0.055, 2);
            $vente->update([
                'sous_total' => $sousTotal,
                'taxe' => $taxe,
                'remise' => 0,
                'total' => $sousTotal + $taxe,
            ]);
        }
    }
}
