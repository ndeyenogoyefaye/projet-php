<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::with('restaurant')->get();
        return view('produits.index', compact('produits'));
    }

    public function create()
    {
        $restaurants = Restaurant::all();
        return view('produits.create', compact('restaurants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'           => 'required',
            'description'   => 'required',
            'prix'          => 'required|numeric',
            'categorie'     => 'required',
            'disponible'    => 'required',
            'restaurant_id' => 'required',
        ]);

        $data = $request->only(['nom','description','prix','categorie','disponible','restaurant_id']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('produits', 'public');
        }

        Produit::create($data);
        return redirect()->route('produits.index')
                         ->with('success', 'Produit ajouté !');
    }

    public function show(Produit $produit)
    {
        return view('produits.show', compact('produit'));
    }

    public function edit(Produit $produit)
    {
        $restaurants = Restaurant::all();
        return view('produits.edit', compact('produit', 'restaurants'));
    }

    public function update(Request $request, Produit $produit)
    {
        $data = $request->only(['nom','description','prix','categorie','disponible','restaurant_id']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('produits', 'public');
        }

        $produit->update($data);
        return redirect()->route('produits.index')
                         ->with('success', 'Produit modifié !');
    }

    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('produits.index')
                         ->with('success', 'Produit supprimé !');
    }
}