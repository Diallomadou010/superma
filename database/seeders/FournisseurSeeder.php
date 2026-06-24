<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fournisseur;

class FournisseurSeeder extends Seeder
{
    public function run(): void
    {
        $fournisseurs = [
            [
                'nom'       => 'SOLIBRA Distribution',
                'email'     => 'contact@solibra.ci',
                'telephone' => '+225 27 20 30 10 00',
                'adresse'   => 'Zone Industrielle de Yopougon, Abidjan',
            ],
            [
                'nom'       => 'NESTLE Côte d\'Ivoire',
                'email'     => 'ci.service@nestle.com',
                'telephone' => '+225 27 20 21 85 00',
                'adresse'   => 'Marcory, Abidjan',
            ],
            [
                'nom'       => 'UNILEVER CI',
                'email'     => 'info@unilever.ci',
                'telephone' => '+225 27 20 25 15 00',
                'adresse'   => 'Treichville, Abidjan',
            ],
            [
                'nom'       => 'SIFCA Agro',
                'email'     => 'commercial@sifca.ci',
                'telephone' => '+225 27 20 22 40 00',
                'adresse'   => 'Plateau, Abidjan',
            ],
            [
                'nom'       => 'Marché Central de Gros',
                'email'     => null,
                'telephone' => '+225 07 00 11 22 33',
                'adresse'   => 'Adjamé, Abidjan',
            ],
        ];

        foreach ($fournisseurs as $data) {
            Fournisseur::firstOrCreate(['nom' => $data['nom']], $data);
        }
    }
}
