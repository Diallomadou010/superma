<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VenteDetail extends Model
{
    protected $fillable = [
        'vente_id',
        'produit_id',
        'quantite',
        'prix_unitaire',
        'sous_total',
    ];

    protected $casts = [
        'vente_id' => 'integer',
        'produit_id' => 'integer',
        'quantite' => 'integer',
        'prix_unitaire' => 'float',
        'sous_total' => 'float',
    ];

    /**
     * Une ligne appartient à une vente
     */
    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }

    /**
     * Produit vendu
     */
    public function produit()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Sécurité : calcul automatique du sous-total
     */
    protected static function booted()
    {
        static::saving(function ($detail) {
            if ($detail->quantite && $detail->prix_unitaire) {
                $detail->sous_total = $detail->quantite * $detail->prix_unitaire;
            }
        });
    }
}
