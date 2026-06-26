<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categories = [
            ['nom' => 'Fruits & Légumes', 'description' => 'Produits frais et de saison.'],
            ['nom' => 'Épicerie', 'description' => 'Conserves, féculents et produits secs.'],
            ['nom' => 'Boissons', 'description' => 'Jus, eau, sodas et boissons chaudes.'],
            ['nom' => 'Produits laitiers', 'description' => 'Lait, yaourts, fromages et crèmes.'],
        ];

        foreach ($categories as $data) {
            Categorie::firstOrCreate(['nom' => $data['nom']], $data);
        }
    }
}
