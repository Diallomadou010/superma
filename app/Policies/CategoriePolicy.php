<?php

namespace App\Policies;

use App\Models\Categorie;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoriePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, Categorie $categorie): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Categorie $categorie): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Categorie $categorie): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Categorie $categorie): bool
    {
        return false;
    }

    public function forceDelete(User $user, Categorie $categorie): bool
    {
        return false;
    }
}
