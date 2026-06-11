<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\LigneVente;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\User;
use App\Models\Vente;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Superette',
            'email' => 'admin@superette.test',
            'role' => 'admin',
        ]);

        $caissier = User::factory()->create([
            'name' => 'Caissier Test',
            'email' => 'caissier@superette.test',
            'role' => 'caissier',
        ]);

        $categories = collect([
            ['nom' => 'Fruits & Légumes', 'description' => 'Produits frais et de saison.'],
            ['nom' => 'Épicerie', 'description' => 'Conserves, féculents et produits secs.'],
            ['nom' => 'Boissons', 'description' => 'Jus, eau, sodas et boissons chaudes.'],
            ['nom' => 'Produits laitiers', 'description' => 'Lait, yaourts, fromages et crèmes.'],
        ])->map(fn ($data) => Categorie::create($data));

        $fournisseurs = collect([
            ['nom' => 'Primeurs du Marché', 'email' => 'contact@primeurs.fr', 'telephone' => '01 23 45 67 89', 'adresse' => '12 rue du Marché, 75010 Paris'],
            ['nom' => 'Maison Fromage', 'email' => 'fromage@maison.fr', 'telephone' => '01 11 22 33 44', 'adresse' => '4 avenue du Fromager, 75012 Paris'],
            ['nom' => 'Brasserie du Coin', 'email' => 'contact@brasserie.fr', 'telephone' => '01 98 76 54 32', 'adresse' => '1 rue de la Bière, 75011 Paris'],
        ])->map(fn ($data) => Fournisseur::create($data));

        $clients = collect([
            ['nom' => 'Marie Dupont', 'email' => 'marie.dupont@example.com', 'telephone' => '06 12 34 56 78', 'adresse' => '8 rue des Lilas, 75020 Paris'],
            ['nom' => 'Société Lebon', 'email' => 'contact@lebon.fr', 'telephone' => '01 98 76 12 34', 'adresse' => '22 avenue de la République, 75011 Paris'],
            ['nom' => 'Luc Martin', 'email' => 'luc.martin@example.com', 'telephone' => '06 98 76 54 32', 'adresse' => '15 rue de Normandie, 75018 Paris'],
        ])->map(fn ($data) => Client::create($data));

        $produits = collect([
            ['reference' => 'P001', 'nom' => 'Pommes Gala', 'description' => 'Sac de 2 kg de pommes Gala.', 'categorie_id' => $categories->firstWhere('nom', 'Fruits & Légumes')->id, 'fournisseur_id' => $fournisseurs->firstWhere('nom', 'Primeurs du Marché')->id, 'prix_achat' => 1.20, 'prix_vente' => 2.50, 'stock' => 120, 'stock_minimum' => 20, 'actif' => true, 'code_barres' => '376000000001'],
            ['reference' => 'P002', 'nom' => 'Carottes', 'description' => 'Carottes fraîches en vrac.', 'categorie_id' => $categories->firstWhere('nom', 'Fruits & Légumes')->id, 'fournisseur_id' => $fournisseurs->firstWhere('nom', 'Primeurs du Marché')->id, 'prix_achat' => 0.80, 'prix_vente' => 1.80, 'stock' => 90, 'stock_minimum' => 15, 'actif' => true, 'code_barres' => '376000000002'],
            ['reference' => 'P003', 'nom' => 'Lait demi-écrémé 1L', 'description' => 'Brique de lait demi-écrémé 1 litre.', 'categorie_id' => $categories->firstWhere('nom', 'Produits laitiers')->id, 'fournisseur_id' => $fournisseurs->firstWhere('nom', 'Maison Fromage')->id, 'prix_achat' => 0.75, 'prix_vente' => 1.60, 'stock' => 50, 'stock_minimum' => 10, 'actif' => true, 'code_barres' => '376000000003'],
            ['reference' => 'P004', 'nom' => 'Yaourt nature', 'description' => 'Pack de 4 yaourts nature.', 'categorie_id' => $categories->firstWhere('nom', 'Produits laitiers')->id, 'fournisseur_id' => $fournisseurs->firstWhere('nom', 'Maison Fromage')->id, 'prix_achat' => 0.90, 'prix_vente' => 1.90, 'stock' => 70, 'stock_minimum' => 12, 'actif' => true, 'code_barres' => '376000000004'],
            ['reference' => 'P005', 'nom' => 'Eau minérale 1.5L', 'description' => 'Bouteille d’eau minérale 1,5 litre.', 'categorie_id' => $categories->firstWhere('nom', 'Boissons')->id, 'fournisseur_id' => $fournisseurs->firstWhere('nom', 'Brasserie du Coin')->id, 'prix_achat' => 0.40, 'prix_vente' => 0.90, 'stock' => 100, 'stock_minimum' => 20, 'actif' => true, 'code_barres' => '376000000005'],
            ['reference' => 'P006', 'nom' => 'Soda cola 33cl', 'description' => 'Canette de soda cola 33cl.', 'categorie_id' => $categories->firstWhere('nom', 'Boissons')->id, 'fournisseur_id' => $fournisseurs->firstWhere('nom', 'Brasserie du Coin')->id, 'prix_achat' => 0.50, 'prix_vente' => 1.20, 'stock' => 80, 'stock_minimum' => 15, 'actif' => true, 'code_barres' => '376000000006'],
        ])->map(fn ($data) => Produit::create($data));

        $ventes = collect([
            ['client' => $clients[0], 'date' => Carbon::now()->subDays(1), 'methode_paiement' => 'espece', 'statut' => 'terminee', 'notes' => 'Acheté en magasin.'],
            ['client' => $clients[1], 'date' => Carbon::now()->subDays(2), 'methode_paiement' => 'carte', 'statut' => 'terminee', 'notes' => 'Facture envoyée.'],
            ['client' => $clients[2], 'date' => Carbon::now()->subDays(3), 'methode_paiement' => 'espece', 'statut' => 'terminee', 'notes' => 'Achat impulsif.'],
        ])->map(function ($data) use ($caissier) {
            return Vente::create([
                'client_id' => $data['client']->id,
                'user_id' => $caissier->id,
                'date' => $data['date'],
                'sous_total' => 0,
                'taxe' => 0,
                'remise' => 0,
                'total' => 0,
                'methode_paiement' => $data['methode_paiement'],
                'statut' => $data['statut'],
                'notes' => $data['notes'],
            ]);
        });

        foreach ($ventes as $index => $vente) {
            $items = match ($index) {
                0 => [
                    ['produit' => $produits->firstWhere('reference', 'P001'), 'quantite' => 3, 'remise' => 0],
                    ['produit' => $produits->firstWhere('reference', 'P005'), 'quantite' => 2, 'remise' => 0],
                ],
                1 => [
                    ['produit' => $produits->firstWhere('reference', 'P003'), 'quantite' => 4, 'remise' => 0.40],
                    ['produit' => $produits->firstWhere('reference', 'P004'), 'quantite' => 2, 'remise' => 0.30],
                ],
                default => [
                    ['produit' => $produits->firstWhere('reference', 'P002'), 'quantite' => 5, 'remise' => 0],
                    ['produit' => $produits->firstWhere('reference', 'P006'), 'quantite' => 3, 'remise' => 0.60],
                ],
            };

            $sousTotal = 0;
            foreach ($items as $item) {
                $prixUnitaire = $item['produit']->prix_vente;
                $prixTotal = ($prixUnitaire * $item['quantite']) - $item['remise'];
                $sousTotal += $prixTotal;

                LigneVente::create([
                    'vente_id' => $vente->id,
                    'produit_id' => $item['produit']->id,
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $prixUnitaire,
                    'prix_total' => $prixTotal,
                    'remise' => $item['remise'],
                    'notes' => 'Article vendu.',
                ]);
            }

            $taxe = round($sousTotal * 0.055, 2);
            $remise = 0;
            $vente->update([
                'sous_total' => $sousTotal,
                'taxe' => $taxe,
                'remise' => $remise,
                'total' => $sousTotal + $taxe - $remise,
            ]);
        }

        collect([
            ['produit' => $produits->firstWhere('reference', 'P001'), 'type' => 'entree', 'quantite' => 50, 'reference' => 'CMD-2026-001', 'notes' => 'Réception de pommes Gala.'],
            ['produit' => $produits->firstWhere('reference', 'P003'), 'type' => 'entree', 'quantite' => 30, 'reference' => 'CMD-2026-002', 'notes' => 'Réception de lait demi-écrémé.'],
            ['produit' => $produits->firstWhere('reference', 'P002'), 'type' => 'sortie', 'quantite' => 20, 'reference' => 'VENTE-2026-015', 'notes' => 'Sortie stock pour vente.'],
            ['produit' => $produits->firstWhere('reference', 'P004'), 'type' => 'ajustement', 'quantite' => 5, 'reference' => 'AJS-2026-001', 'notes' => 'Ajustement de stock suite contrôle qualité.'],
        ])->each(fn ($data) => MouvementStock::create([
            'produit_id' => $data['produit']->id,
            'user_id' => $admin->id,
            'type' => $data['type'],
            'quantite' => $data['quantite'],
            'reference' => $data['reference'],
            'notes' => $data['notes'],
        ]));
    }
}
