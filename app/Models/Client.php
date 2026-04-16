<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['motdepasse', 'utilisateur_id'];

    // Un client appartient à un utilisateur
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    // Un client a plusieurs commandes
    public function commandes()
    {
        return $this->hasMany(Commande::class, 'client_id');
    }
}