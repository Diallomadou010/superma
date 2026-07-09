<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vente;
use Illuminate\Auth\Access\HandlesAuthorization;

class VentePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, Vente $vente): bool
    {
        return in_array($user->role, ['admin', 'caissier'], true);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Vente $vente): bool
    {
        return false;
    }

    public function delete(User $user, Vente $vente): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Vente $vente): bool
    {
        return false;
    }

    public function forceDelete(User $user, Vente $vente): bool
    {
        return false;
    }
}
