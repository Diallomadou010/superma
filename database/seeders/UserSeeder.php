<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@superette.test'],
            [
                'name' => 'Admin Superette',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => bin2hex(random_bytes(10)),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'caissier@superette.test'],
            [
                'name' => 'Caissier Test',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => bin2hex(random_bytes(10)),
                'role' => 'caissier',
            ]
        );
    }
}
