<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with('client')->get();
        return view('commandes.index', compact('commandes'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('commandes.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dateCommande'     => 'required',
            'adresseLivraison' => 'required',
            'statut'           => 'required',
            'sousTotal'        => 'required',
            'client_id'        => 'required',
        ]);

        Commande::create($request->all());
        return redirect()->route('commandes.index')
                         ->with('success', 'Commande ajoutée avec succès !');
    }

    public function show(Commande $commande)
    {
        return view('commandes.show', compact('commande'));
    }

    public function edit(Commande $commande)
    {
        $clients = Client::all();
        return view('commandes.edit', compact('commande', 'clients'));
    }

    public function update(Request $request, Commande $commande)
    {
        $request->validate([
            'dateCommande'     => 'required',
            'adresseLivraison' => 'required',
            'statut'           => 'required',
            'sousTotal'        => 'required',
            'client_id'        => 'required',
        ]);

        $commande->update($request->all());
        return redirect()->route('commandes.index')
                         ->with('success', 'Commande modifiée avec succès !');
    }

    public function destroy(Commande $commande)
    {
        $commande->delete();
        return redirect()->route('commandes.index')
                         ->with('success', 'Commande supprimée avec succès !');
    }
}