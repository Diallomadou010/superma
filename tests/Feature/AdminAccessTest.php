<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use App\Models\User;
use App\Models\Vente;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_users_index(): void
    {
        $user = User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'caissier',
        ]);

        $response = $this->actingAs($user)->get('/users');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_users_index(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/users');

        $response->assertStatus(200);
    }

    public function test_last_admin_cannot_be_demotioned(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin2@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post('/users/' . $admin->id . '/role', [
            'role' => 'caissier',
        ]);

        $response->assertRedirect('/users');
        $response->assertSessionHas('error', 'Impossible de démoter le dernier administrateur.');
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);
    }

    public function test_admin_user_store_saves_role(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin3@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post('/users', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'role' => 'caissier',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'email' => 'newuser@example.com',
            'role' => 'caissier',
        ]);
    }

    public function test_caissier_cannot_access_categories_index(): void
    {
        $user = User::create([
            'name' => 'User',
            'email' => 'caissier2@example.com',
            'password' => Hash::make('password'),
            'role' => 'caissier',
        ]);

        $response = $this->actingAs($user)->get('/categories');

        $response->assertStatus(403);
    }

    public function test_caissier_cannot_store_client(): void
    {
        $user = User::create([
            'name' => 'User',
            'email' => 'caissier3@example.com',
            'password' => Hash::make('password'),
            'role' => 'caissier',
        ]);

        $response = $this->actingAs($user)->post('/clients', [
            'nom' => 'Client Test',
            'email' => 'clienttest@example.com',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('clients', ['email' => 'clienttest@example.com']);
    }

    public function test_caissier_cannot_delete_fournisseur(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin4@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $fournisseur = \App\Models\Fournisseur::create([
            'nom' => 'Fournisseur Test',
            'email' => 'supplier@example.com',
        ]);

        $user = User::create([
            'name' => 'User',
            'email' => 'caissier4@example.com',
            'password' => Hash::make('password'),
            'role' => 'caissier',
        ]);

        $response = $this->actingAs($user)->delete('/fournisseurs/' . $fournisseur->id);

        $response->assertStatus(403);
        $this->assertDatabaseHas('fournisseurs', ['id' => $fournisseur->id]);
    }

    public function test_caissier_cannot_delete_vente(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin5@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $sale = Vente::create([
            'client_id' => null,
            'user_id' => $admin->id,
            'total' => 100,
            'montant_paye' => 100,
            'reste' => 0,
            'statut' => 'payee',
            'date_vente' => now(),
        ]);

        $user = User::create([
            'name' => 'User',
            'email' => 'caissier5@example.com',
            'password' => Hash::make('password'),
            'role' => 'caissier',
        ]);

        $response = $this->actingAs($user)->delete('/ventes/' . $sale->id);

        $response->assertStatus(403);
        $this->assertDatabaseHas('ventes', ['id' => $sale->id]);
    }
}
