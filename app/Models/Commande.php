<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'client_id', 'fournisseur_id',
        'total', 'montant_paye', 'type', 'statut', 'note',
    ];

    protected $casts = [
        'total'        => 'decimal:2',
        'montant_paye' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'commande_product')
                    ->withPivot('quantite', 'prix_unitaire', 'prix_total')
                    ->withTimestamps();
    }

    public function getResteAttribute(): float
    {
        return max(0, (float)$this->total - (float)$this->montant_paye);
    }

    // Scope par type
    public function scopeVentes($query)
    {
        return $query->where('type', 'vente');
    }

    public function scopeAchats($query)
    {
        return $query->where('type', 'achat');
    }
}
