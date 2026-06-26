<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Fournisseur;
use App\Models\Produit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categories = Categorie::all()->keyBy('nom');
        $fournisseurs = Fournisseur::all()->keyBy('nom');

        $produits = [
            ['reference' => 'P001', 'nom' => 'Pommes Gala', 'description' => 'Sac de 2 kg de pommes Gala.', 'categorie_id' => $categories->get('Fruits & Légumes')->id, 'fournisseur_id' => $fournisseurs->get('Primeurs du Marché')->id, 'prix_achat' => 1.20, 'prix_vente' => 2.50, 'stock' => 120, 'stock_minimum' => 20, 'actif' => true, 'code_barres' => '376000000001'],
            ['reference' => 'P002', 'nom' => 'Carottes', 'description' => 'Carottes fraîches en vrac.', 'categorie_id' => $categories->get('Fruits & Légumes')->id, 'fournisseur_id' => $fournisseurs->get('Primeurs du Marché')->id, 'prix_achat' => 0.80, 'prix_vente' => 1.80, 'stock' => 90, 'stock_minimum' => 15, 'actif' => true, 'code_barres' => '376000000002'],
            ['reference' => 'P003', 'nom' => 'Lait demi-écrémé 1L', 'description' => 'Brique de lait demi-écrémé 1 litre.', 'categorie_id' => $categories->get('Produits laitiers')->id, 'fournisseur_id' => $fournisseurs->get('Maison Fromage')->id, 'prix_achat' => 0.75, 'prix_vente' => 1.60, 'stock' => 50, 'stock_minimum' => 10, 'actif' => true, 'code_barres' => '376000000003'],
            ['reference' => 'P004', 'nom' => 'Yaourt nature', 'description' => 'Pack de 4 yaourts nature.', 'categorie_id' => $categories->get('Produits laitiers')->id, 'fournisseur_id' => $fournisseurs->get('Maison Fromage')->id, 'prix_achat' => 0.90, 'prix_vente' => 1.90, 'stock' => 70, 'stock_minimum' => 12, 'actif' => true, 'code_barres' => '376000000004'],
            ['reference' => 'P005', 'nom' => 'Eau minérale 1.5L', 'description' => 'Bouteille d’eau minérale 1,5 litre.', 'categorie_id' => $categories->get('Boissons')->id, 'fournisseur_id' => $fournisseurs->get('Brasserie du Coin')->id, 'prix_achat' => 0.40, 'prix_vente' => 0.90, 'stock' => 100, 'stock_minimum' => 20, 'actif' => true, 'code_barres' => '376000000005'],
            ['reference' => 'P006', 'nom' => 'Soda cola 33cl', 'description' => 'Canette de soda cola 33cl.', 'categorie_id' => $categories->get('Boissons')->id, 'fournisseur_id' => $fournisseurs->get('Brasserie du Coin')->id, 'prix_achat' => 0.50, 'prix_vente' => 1.20, 'stock' => 80, 'stock_minimum' => 15, 'actif' => true, 'code_barres' => '376000000006'],
        ];

        foreach ($produits as $data) {
            Produit::updateOrCreate(
                ['reference' => $data['reference']],
                $data
            );
        }
    }
}
