<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Commande;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        $paiements = Paiement::with('commande')->get();
        return view('paiements.index', compact('paiements'));
    }

    public function create()
    {
        $commandes = Commande::all();
        return view('paiements.create', compact('commandes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'montant'       => 'required',
            'modePaiement'  => 'required',
            'datePaiement'  => 'required',
            'statut'        => 'required',
            'commande_id'   => 'required',
        ]);

        Paiement::create($request->all());
        return redirect()->route('paiements.index')
                         ->with('success', 'Paiement ajouté avec succès !');
    }

    public function show(Paiement $paiement)
    {
        return view('paiements.show', compact('paiement'));
    }

    public function edit(Paiement $paiement)
    {
        $commandes = Commande::all();
        return view('paiements.edit', compact('paiement', 'commandes'));
    }

    public function update(Request $request, Paiement $paiement)
    {
        $request->validate([
            'montant'       => 'required',
            'modePaiement'  => 'required',
            'datePaiement'  => 'required',
            'statut'        => 'required',
            'commande_id'   => 'required',
        ]);

        $paiement->update($request->all());
        return redirect()->route('paiements.index')
                         ->with('success', 'Paiement modifié avec succès !');
    }

    public function destroy(Paiement $paiement)
    {
        $paiement->delete();
        return redirect()->route('paiements.index')
                         ->with('success', 'Paiement supprimé avec succès !');
    }
}