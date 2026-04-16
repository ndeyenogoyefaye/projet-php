<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Commande;
use App\Models\LigneCommande;
use Illuminate\Http\Request;

class PanierController extends Controller
{
    // Afficher le panier
    public function index()
    {
        $panier = session()->get('panier', []);
        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }
        return view('panier.index', compact('panier', 'total'));
    }

    // Ajouter un produit au panier
    public function ajouter(Request $request)
    {
        $produit = Produit::find($request->produit_id);
        $panier = session()->get('panier', []);

        if (isset($panier[$produit->id])) {
            $panier[$produit->id]['quantite'] += $request->quantite;
        } else {
            $panier[$produit->id] = [
                'nom'           => $produit->nom,
                'prix'          => $produit->prix,
                'quantite'      => $request->quantite,
                'photo'         => $produit->photo,
                'restaurant_id' => $request->restaurant_id,
            ];
        }

        session()->put('panier', $panier);
        return redirect()->back()->with('success', 'Produit ajouté au panier !');
    }

    // Supprimer un produit du panier
    public function supprimer($id)
    {
        $panier = session()->get('panier', []);
        unset($panier[$id]);
        session()->put('panier', $panier);
        return redirect()->route('panier.index')->with('success', 'Produit supprimé !');
    }

    // Valider la commande
    public function valider(Request $request)
    {
        $request->validate([
            'adresse_livraison' => 'required',
            'client_id'         => 'required',
        ]);

        $panier = session()->get('panier', []);

        if (empty($panier)) {
            return redirect()->route('panier.index')->with('error', 'Votre panier est vide !');
        }

        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        // Créer la commande
        $commande = Commande::create([
            'dateCommande'     => now(),
            'adresseLivraison' => $request->adresse_livraison,
            'statut'           => 'en_attente',
            'sousTotal'        => $total,
            'client_id'        => $request->client_id,
        ]);

        // Créer les lignes de commande
        foreach ($panier as $produitId => $item) {
            LigneCommande::create([
                'quantite'     => $item['quantite'],
                'prixUnitaire' => $item['prix'],
                'sousTotal'    => $item['prix'] * $item['quantite'],
                'commande_id'  => $commande->id,
                'produit_id'   => $produitId,
            ]);
        }

        // Vider le panier
        session()->forget('panier');

        return redirect()->route('paiement.form', $commande->id);
    }
}