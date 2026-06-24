<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'email', 'telephone', 'adresse'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'fournisseur_product')
                    ->withTimestamps();
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'fournisseur_id');
    }
}
