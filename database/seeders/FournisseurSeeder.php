<?php

namespace Database\Seeders;

use App\Models\Fournisseur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FournisseurSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $fournisseurs = [
            ['nom' => 'Primeurs du Marché', 'email' => 'contact@primeurs.fr', 'telephone' => '01 23 45 67 89', 'adresse' => '12 rue du Marché, 75010 Paris'],
            ['nom' => 'Maison Fromage', 'email' => 'fromage@maison.fr', 'telephone' => '01 11 22 33 44', 'adresse' => '4 avenue du Fromager, 75012 Paris'],
            ['nom' => 'Brasserie du Coin', 'email' => 'contact@brasserie.fr', 'telephone' => '01 98 76 54 32', 'adresse' => '1 rue de la Bière, 75011 Paris'],
        ];

        foreach ($fournisseurs as $data) {
            Fournisseur::firstOrCreate(['nom' => $data['nom']], $data);
        }
    }
}
