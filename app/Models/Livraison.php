HasFactory;
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livraison extends Model
{
    protected $fillable = [
        'idSuivi', 'heureDepart',
        'etape', 'livreur_id', 'commande_id'
    ];

    public function livreur()
    {
        return $this->belongsTo(Livreur::class, 'livreur_id');
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }
}
