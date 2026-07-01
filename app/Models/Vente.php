<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'client_id',
        'user_id',
        'total',
        'montant_paye',
        'reste',
        'statut',
        'date_vente',
    ];

    protected $casts = [
        'client_id' => 'integer',
        'user_id' => 'integer',
        'total' => 'float',
        'montant_paye' => 'float',
        'reste' => 'float',
        'date_vente' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔥 relation POS (important)
    public function details()
    {
        return $this->hasMany(VenteDetail::class);
    }

    // scopes
    public function scopePayees($query)
    {
        return $query->where('statut', 'payee');
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function getTotalFormatteAttribute()
    {
        return number_format($this->total, 0, ',', ' ');
    }
    protected static function booted()
{
    static::creating(function ($vente) {
        $vente->reference = 'VTE-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5));
    });
}

  
}
