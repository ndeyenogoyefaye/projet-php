<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'prix',
        'categorie',
        'disponible',
        'restaurant_id',
        'photo',        // ← cette ligne aussi !
    ];

    // Un produit appartient à un restaurant
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }

    // Un produit a plusieurs lignes de commande
    public function ligneCommandes()
    {
        return $this->hasMany(LigneCommande::class, 'produit_id');
    }
}
