<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Paiement;
use Illuminate\Http\Request;

class PaiementClientController extends Controller
{
    // Afficher le formulaire de paiement
    public function form($commande_id)
    {
        $commande = Commande::with('ligneCommandes.produit')->find($commande_id);
        return view('panier.paiement', compact('commande'));
    }

    // Enregistrer le paiement
    public function store(Request $request)
    {
        $request->validate([
            'commande_id'  => 'required',
            'modePaiement' => 'required',
        ]);

        Paiement::create([
            'montant'      => $request->montant,
            'modePaiement' => $request->modePaiement,
            'datePaiement' => now(),
            'statut'       => 'en_attente',
            'commande_id'  => $request->commande_id,
        ]);

        return redirect()->route('commande.confirmation', $request->commande_id);
    }
}
