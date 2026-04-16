<?php

namespace App\Http\Controllers;

use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\Commande;
use Illuminate\Http\Request;

class LivraisonController extends Controller
{
    public function index()
    {
        $livraisons = Livraison::with(['livreur', 'commande'])->get();
        return view('livraisons.index', compact('livraisons'));
    }

    public function create()
    {
        $livreurs  = Livreur::all();
        $commandes = Commande::all();
        return view('livraisons.create', compact('livreurs', 'commandes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idSuivi'     => 'required',
            'heureDepart' => 'required',
            'etape'       => 'required',
            'livreur_id'  => 'required',
            'commande_id' => 'required',
        ]);

        Livraison::create($request->all());
        return redirect()->route('livraisons.index')
                         ->with('success', 'Livraison ajoutée avec succès !');
    }

    public function show(Livraison $livraison)
    {
        return view('livraisons.show', compact('livraison'));
    }

    public function edit(Livraison $livraison)
    {
        $livreurs  = Livreur::all();
        $commandes = Commande::all();
        return view('livraisons.edit', compact('livraison', 'livreurs', 'commandes'));
    }

    public function update(Request $request, Livraison $livraison)
    {
        $request->validate([
            'idSuivi'     => 'required',
            'heureDepart' => 'required',
            'etape'       => 'required',
            'livreur_id'  => 'required',
            'commande_id' => 'required',
        ]);

        $livraison->update($request->all());
        return redirect()->route('livraisons.index')
                         ->with('success', 'Livraison modifiée avec succès !');
    }

    public function destroy(Livraison $livraison)
    {
        $livraison->delete();
        return redirect()->route('livraisons.index')
                         ->with('success', 'Livraison supprimée avec succès !');
    }
}