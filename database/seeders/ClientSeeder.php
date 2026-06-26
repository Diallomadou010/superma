<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $clients = [
            ['nom' => 'Marie Dupont', 'email' => 'marie.dupont@example.com', 'telephone' => '06 12 34 56 78', 'adresse' => '8 rue des Lilas, 75020 Paris'],
            ['nom' => 'Société Lebon', 'email' => 'contact@lebon.fr', 'telephone' => '01 98 76 12 34', 'adresse' => '22 avenue de la République, 75011 Paris'],
            ['nom' => 'Luc Martin', 'email' => 'luc.martin@example.com', 'telephone' => '06 98 76 54 32', 'adresse' => '15 rue de Normandie, 75018 Paris'],
        ];

        foreach ($clients as $data) {
            Client::firstOrCreate(['email' => $data['email']], $data);
        }
    }
}
