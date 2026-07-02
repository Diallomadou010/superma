<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produit extends Model
{
    protected $fillable = [
        'reference',
        'nom',
        'description',
        'categorie_id',
        'fournisseur_id',
        'prix_achat',
        'prix_vente',
        'stock',
        'stock_minimum',
        'actif',
        'code_barres',
        'date_expiration',
        'alerte_expiration',
    ];

    protected $casts = [
        'prix_achat' => 'decimal:2',
        'prix_vente' => 'decimal:2',
        'stock' => 'integer',
        'stock_minimum' => 'integer',
        'actif' => 'boolean',
        'alerte_expiration' => 'boolean',
        'date_expiration' => 'date',
    ];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }

    public function lignesVente(): HasMany
    {
        return $this->hasMany(LigneVente::class, 'produit_id');
    }

    public function mouvementsStock(): HasMany
    {
        return $this->hasMany(MouvementStock::class, 'produit_id');
    }
}
