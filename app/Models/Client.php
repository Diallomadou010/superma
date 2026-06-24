<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'email', 'telephone', 'adresse', 'credit'];

    protected $casts = [
        'credit' => 'decimal:2',
    ];

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'client_id');
    }

    public function totalAchats()
    {
        return $this->commandes()->where('type', 'vente')->sum('total');
    }
}
