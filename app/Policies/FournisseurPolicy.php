<?php

namespace App\Policies;

use App\Models\Fournisseur;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FournisseurPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, Fournisseur $fournisseur): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Fournisseur $fournisseur): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Fournisseur $fournisseur): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Fournisseur $fournisseur): bool
    {
        return false;
    }

    public function forceDelete(User $user, Fournisseur $fournisseur): bool
    {
        return false;
    }
}
