<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Alimentation générale',
            'Produits laitiers',
            'Boissons & Jus',
            'Boulangerie & Pâtisserie',
            'Viandes & Poissons',
            'Fruits & Légumes',
            'Hygiène & Beauté',
            'Entretien & Nettoyage',
            'Épices & Condiments',
            'Conserves & Bocaux',
        ];

        foreach ($categories as $nom) {
            Categorie::firstOrCreate(['nom' => $nom]);
        }
    }
}
