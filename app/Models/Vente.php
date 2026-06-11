<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vente extends Model
{
    protected $fillable = [
        'client_id',
        'user_id',
        'date',
        'sous_total',
        'taxe',
        'remise',
        'total',
        'methode_paiement',
        'statut',
        'notes',
    ];

    protected $casts = [
        'date' => 'datetime',
        'sous_total' => 'decimal:2',
        'taxe' => 'decimal:2',
        'remise' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lignesVente(): HasMany
    {
        return $this->hasMany(LigneVente::class, 'vente_id');
    }
}
