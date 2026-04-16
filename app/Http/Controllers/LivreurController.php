<?php

namespace App\Http\Controllers;

use App\Models\Livreur;
use Illuminate\Http\Request;

class LivreurController extends Controller
{
    public function index()
    {
        $livreurs = Livreur::all();
        return view('livreurs.index', compact('livreurs'));
    }

    public function create()
    {
        return view('livreurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required',
            'prenom'      => 'required',
            'immatricule' => 'required',
            'vehicule'    => 'required',
            'salaire'     => 'required|numeric',
        ]);

        Livreur::create([
            'nom'            => $request->nom,
            'prenom'         => $request->prenom,
            'immatricule'    => $request->immatricule,
            'vehicule'       => $request->vehicule,
            'disponible'     => true,
            'salaire'        => $request->salaire,
            'utilisateur_id' => 1,
        ]);

        return redirect()->route('livreurs.index')
                         ->with('success', 'Livreur ajouté !');
    }

    public function edit(Livreur $livreur)
    {
        return view('livreurs.edit', compact('livreur'));
    }

    public function update(Request $request, Livreur $livreur)
    {
        $livreur->update([
            'nom'         => $request->nom,
            'prenom'      => $request->prenom,
            'immatricule' => $request->immatricule,
            'vehicule'    => $request->vehicule,
            'disponible'  => $request->disponible ?? true,
            'salaire'     => $request->salaire,
        ]);

        return redirect()->route('livreurs.index')
                         ->with('success', 'Livreur modifié !');
    }

    public function destroy(Livreur $livreur)
    {
        $livreur->delete();
        return redirect()->route('livreurs.index')
                         ->with('success', 'Livreur supprimé !');
    }

    public function show(Livreur $livreur)
    {
        return view('livreurs.show', compact('livreur'));
    }
}