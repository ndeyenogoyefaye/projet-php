<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'categorie',
        'horaire',
        'statut',
        'localisation',
        'photo',
    ];
    public function produits()
{
    return $this->hasMany(Produit::class);
}
}
