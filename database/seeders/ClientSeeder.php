<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'nom'       => 'Kouassi Ama Bénédicte',
                'email'     => 'ama.kouassi@gmail.com',
                'telephone' => '+225 07 11 22 33 44',
                'adresse'   => 'Cocody Riviera 3, Abidjan',
                'credit'    => 2500,
            ],
            [
                'nom'       => 'Traoré Moussa Ibrahim',
                'email'     => null,
                'telephone' => '+225 05 88 77 66 55',
                'adresse'   => 'Yopougon Selmer, Abidjan',
                'credit'    => 0,
            ],
            [
                'nom'       => 'Bamba Fatoumata',
                'email'     => 'f.bamba@orange.ci',
                'telephone' => '+225 07 44 55 66 77',
                'adresse'   => 'Abobo Nord, Abidjan',
                'credit'    => 5000,
            ],
            [
                'nom'       => 'Koné Jean-Baptiste',
                'email'     => null,
                'telephone' => '+225 01 23 45 67 89',
                'adresse'   => 'Marcory Zone 4, Abidjan',
                'credit'    => 0,
            ],
            [
                'nom'       => 'Diallo Mariama',
                'email'     => 'mariama.diallo@yahoo.fr',
                'telephone' => '+225 07 99 88 77 66',
                'adresse'   => 'Adjamé, Abidjan',
                'credit'    => 1200,
            ],
            [
                'nom'       => 'Séka Roseline',
                'email'     => null,
                'telephone' => '+225 05 12 34 56 78',
                'adresse'   => 'Treichville, Abidjan',
                'credit'    => 0,
            ],
            [
                'nom'       => 'Aka N\'Goran Pierre',
                'email'     => 'pierre.aka@gmail.com',
                'telephone' => '+225 07 65 43 21 00',
                'adresse'   => 'Deux Plateaux, Abidjan',
                'credit'    => 0,
            ],
        ];

        foreach ($clients as $data) {
            Client::firstOrCreate(['nom' => $data['nom']], $data);
        }
    }
}
