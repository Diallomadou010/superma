<?php

namespace Database\Seeders;

use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MouvementStockSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::where('email', 'admin@superette.test')->first();
        $produits = Produit::all()->keyBy('reference');

        if (! $admin || $produits->isEmpty()) {
            return;
        }

        $mouvements = [
            ['reference' => 'CMD-2026-001', 'produit' => 'P001', 'type' => 'entree', 'quantite' => 50, 'notes' => 'Réception de pommes Gala.'],
            ['reference' => 'CMD-2026-002', 'produit' => 'P003', 'type' => 'entree', 'quantite' => 30, 'notes' => 'Réception de lait demi-écrémé.'],
            ['reference' => 'VENTE-2026-015', 'produit' => 'P002', 'type' => 'sortie', 'quantite' => 20, 'notes' => 'Sortie stock pour vente.'],
            ['reference' => 'AJS-2026-001', 'produit' => 'P004', 'type' => 'ajustement', 'quantite' => 5, 'notes' => 'Ajustement de stock suite contrôle qualité.'],
        ];

        foreach ($mouvements as $data) {
            $produit = $produits->get($data['produit']);
            if (! $produit) {
                continue;
            }

            MouvementStock::firstOrCreate(
                ['reference' => $data['reference']],
                [
                    'produit_id' => $produit->id,
                    'user_id' => $admin->id,
                    'type' => $data['type'],
                    'quantite' => $data['quantite'],
                    'notes' => $data['notes'],
                ]
            );
        }
    }
}
