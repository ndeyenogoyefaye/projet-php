<?php

namespace App\Http\Controllers;

use App\Models\LigneCommande;
use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Http\Request;

class LigneCommandeController extends Controller
{
    public function index()
    {
        $ligneCommandes = LigneCommande::with(['commande', 'produit'])->get();
        return view('ligne-commandes.index', compact('ligneCommandes'));
    }

    public function create()
    {
        $commandes = Commande::all();
        $produits  = Produit::all();
        return view('ligne-commandes.create', compact('commandes', 'produits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'quantite'     => 'required',
            'prixUnitaire' => 'required',
            'sousTotal'    => 'required',
            'commande_id'  => 'required',
            'produit_id'   => 'required',
        ]);

        LigneCommande::create($request->all());
        return redirect()->route('ligne-commandes.index')
                         ->with('success', 'Ligne commande ajoutée avec succès !');
    }

    public function show(LigneCommande $ligneCommande)
    {
        return view('ligne-commandes.show', compact('ligneCommande'));
    }

    public function edit(LigneCommande $ligneCommande)
    {
        $commandes = Commande::all();
        $produits  = Produit::all();
        return view('ligne-commandes.edit', compact('ligneCommande', 'commandes', 'produits'));
    }

    public function update(Request $request, LigneCommande $ligneCommande)
    {
        $request->validate([
            'quantite'     => 'required',
            'prixUnitaire' => 'required',
            'sousTotal'    => 'required',
            'commande_id'  => 'required',
            'produit_id'   => 'required',
        ]);

        $ligneCommande->update($request->all());
        return redirect()->route('ligne-commandes.index')
                         ->with('success', 'Ligne commande modifiée avec succès !');
    }

    public function destroy(LigneCommande $ligneCommande)
    {
        $ligneCommande->delete();
        return redirect()->route('ligne-commandes.index')
                         ->with('success', 'Ligne commande supprimée avec succès !');
    }
}