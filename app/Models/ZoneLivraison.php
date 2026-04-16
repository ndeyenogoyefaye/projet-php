<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZoneLivraison extends Model
{
    protected $fillable = [
        'nom', 'nomZone', 'taxeLivraison',
        'delaiEstime', 'coordonnees'
    ];
}