<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@supermarche.ci'],
            [
                'name'              => 'Administrateur',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'caisse@supermarche.ci'],
            [
                'name'              => 'Caissier Principal',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
