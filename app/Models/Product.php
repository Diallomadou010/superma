<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'code_barre', 'categorie_id', 'prix_achat',
        'prix_vente', 'unite', 'quantite_stock', 'actif',
    ];

    protected $casts = [
        'actif'         => 'boolean',
        'prix_achat'    => 'decimal:2',
        'prix_vente'    => 'decimal:2',
        'quantite_stock'=> 'integer',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function commandes()
    {
        return $this->belongsToMany(Commande::class, 'commande_product')
                    ->withPivot('quantite', 'prix_unitaire', 'prix_total')
                    ->withTimestamps();
    }

    public function fournisseurs()
    {
        return $this->belongsToMany(Fournisseur::class, 'fournisseur_product')
                    ->withTimestamps();
    }

    // Scope : produits actifs uniquement
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    // Scope : stock faible (< 5 unités)
    public function scopeStockFaible($query, int $seuil = 5)
    {
        return $query->where('quantite_stock', '<=', $seuil);
    }
}
