<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livreur extends Model
{
    protected $fillable = [
        'nom', 'prenom', 'immatricule',
        'vehicule', 'disponible', 'salaire', 'utilisateur_id'
    ];

    // Un livreur appartient à un utilisateur
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    // Un livreur a plusieurs livraisons
    public function livraisons()
    {
        return $this->hasMany(Livraison::class, 'livreur_id');
    }
}