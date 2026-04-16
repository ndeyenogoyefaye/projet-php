<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'dateCommande', 'adresseLivraison',
        'statut', 'sousTotal', 'client_id'
    ];

    // Une commande appartient à un client
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    // Une commande a plusieurs lignes
    public function ligneCommandes()
    {
        return $this->hasMany(LigneCommande::class, 'commande_id');
    }

    // Une commande a un paiement
    public function paiement()
    {
        return $this->hasOne(Paiement::class, 'commande_id');
    }

    // Une commande a une livraison
    public function livraison()
    {
        return $this->hasOne(Livraison::class, 'commande_id');
    }
}