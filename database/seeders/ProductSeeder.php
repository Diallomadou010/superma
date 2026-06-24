<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Categorie;
use App\Models\Fournisseur;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $cats = Categorie::pluck('id', 'nom');
        $fourns = Fournisseur::all();

        $produits = [
            // Alimentation générale
            ['nom' => 'Riz parfumé 5kg',          'cat' => 'Alimentation générale', 'achat' => 3500,  'vente' => 4500,  'unite' => 'sac',     'stock' => 120],
            ['nom' => 'Huile végétale Dinor 1L',   'cat' => 'Alimentation générale', 'achat' => 1200,  'vente' => 1500,  'unite' => 'bouteille','stock' => 80],
            ['nom' => 'Farine de blé 1kg',         'cat' => 'Alimentation générale', 'achat' => 600,   'vente' => 750,   'unite' => 'kg',      'stock' => 60],
            ['nom' => 'Sucre cristallisé 1kg',     'cat' => 'Alimentation générale', 'achat' => 500,   'vente' => 650,   'unite' => 'kg',      'stock' => 90],
            ['nom' => 'Pâtes alimentaires 500g',   'cat' => 'Alimentation générale', 'achat' => 350,   'vente' => 500,   'unite' => 'paquet',  'stock' => 50],
            // Produits laitiers
            ['nom' => 'Lait en poudre Nido 400g',  'cat' => 'Produits laitiers',     'achat' => 2800,  'vente' => 3500,  'unite' => 'boîte',   'stock' => 30],
            ['nom' => 'Yaourt nature 500ml',        'cat' => 'Produits laitiers',     'achat' => 450,   'vente' => 600,   'unite' => 'pot',     'stock' => 25],
            // Boissons
            ['nom' => 'Coca-Cola 1,5L',            'cat' => 'Boissons & Jus',        'achat' => 700,   'vente' => 900,   'unite' => 'bouteille','stock' => 48],
            ['nom' => 'Jus d\'orange Pur Jus 1L',  'cat' => 'Boissons & Jus',        'achat' => 900,   'vente' => 1200,  'unite' => 'bouteille','stock' => 36],
            ['nom' => 'Eau minérale 1,5L',         'cat' => 'Boissons & Jus',        'achat' => 250,   'vente' => 350,   'unite' => 'bouteille','stock' => 100],
            // Hygiène
            ['nom' => 'Savon Omo 400g',            'cat' => 'Hygiène & Beauté',      'achat' => 500,   'vente' => 700,   'unite' => 'paquet',  'stock' => 40],
            ['nom' => 'Gel douche 250ml',           'cat' => 'Hygiène & Beauté',      'achat' => 800,   'vente' => 1100,  'unite' => 'flacon',  'stock' => 3],
            // Entretien
            ['nom' => 'Détergent Ariel 1kg',       'cat' => 'Entretien & Nettoyage', 'achat' => 1800,  'vente' => 2300,  'unite' => 'paquet',  'stock' => 20],
            ['nom' => 'Javel concentrée 1L',       'cat' => 'Entretien & Nettoyage', 'achat' => 400,   'vente' => 600,   'unite' => 'bouteille','stock' => 0],
            // Épices
            ['nom' => 'Tomate concentrée 400g',    'cat' => 'Épices & Condiments',   'achat' => 450,   'vente' => 600,   'unite' => 'boîte',   'stock' => 55],
            ['nom' => 'Cube Maggi x100',            'cat' => 'Épices & Condiments',   'achat' => 1200,  'vente' => 1500,  'unite' => 'boîte',   'stock' => 40],
            // Conserves
            ['nom' => 'Thon en boîte 160g',        'cat' => 'Conserves & Bocaux',    'achat' => 750,   'vente' => 950,   'unite' => 'boîte',   'stock' => 35],
            ['nom' => 'Sardines à l\'huile 125g',   'cat' => 'Conserves & Bocaux',    'achat' => 400,   'vente' => 550,   'unite' => 'boîte',   'stock' => 60],
            // Boulangerie
            ['nom' => 'Pain de mie 500g',          'cat' => 'Boulangerie & Pâtisserie','achat'=> 500,  'vente' => 700,   'unite' => 'paquet',  'stock' => 15],
            // Fruits
            ['nom' => 'Bananes plantain (régime)',  'cat' => 'Fruits & Légumes',      'achat' => 600,   'vente' => 850,   'unite' => 'kg',      'stock' => 8],
        ];

        foreach ($produits as $data) {
            $catId = $cats[$data['cat']] ?? $cats->first();
            $product = Product::firstOrCreate(
                ['nom' => $data['nom']],
                [
                    'categorie_id'   => $catId,
                    'prix_achat'     => $data['achat'],
                    'prix_vente'     => $data['vente'],
                    'unite'          => $data['unite'],
                    'quantite_stock' => $data['stock'],
                    'actif'          => true,
                    'code_barre'     => '6' . str_pad(rand(1000000, 9999999), 7, '0', STR_PAD_LEFT) . rand(10, 99),
                ]
            );

            // Association aléatoire à 1-2 fournisseurs
            if ($fourns->isNotEmpty()) {
                $sample = $fourns->random(min(2, $fourns->count()))->pluck('id')->toArray();
                $product->fournisseurs()->syncWithoutDetaching($sample);
            }
        }
    }
}
