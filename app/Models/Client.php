<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'adresse',
        'notes',
    ];

    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class, 'client_id');
    }
}
