<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::all();
        return view('restaurants.index', compact('restaurants'));
    }

    public function create()
    {
        return view('restaurants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'          => 'required',
            'description'  => 'required',
            'categorie'    => 'required',
            'horaire'      => 'required',
            'statut'       => 'required',
            'localisation' => 'required',
        ]);

        $data = $request->only(['nom','description','categorie','horaire','statut','localisation']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('restaurants', 'public');
        }

        Restaurant::create($data);
        return redirect()->route('restaurants.index')
                         ->with('success', 'Restaurant ajouté !');
    }

    public function show(Restaurant $restaurant)
{
    $restaurant->load('produits');
    return view('restaurants.show', compact('restaurant'));
}

    public function edit(Restaurant $restaurant)
    {
        return view('restaurants.edit', compact('restaurant'));
    }

    public function update(Request $request, Restaurant $restaurant)
    {
        $data = $request->only(['nom','description','categorie','horaire','statut','localisation']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('restaurants', 'public');
        }

        $restaurant->update($data);
        return redirect()->route('restaurants.index')
                         ->with('success', 'Restaurant modifié !');
    }

    public function destroy(Restaurant $restaurant)
    {
        $restaurant->delete();
        return redirect()->route('restaurants.index')
                         ->with('success', 'Restaurant supprimé !');
    }
    public function adminIndex()
{
    $restaurants = \App\Models\Restaurant::all();
    return view('restaurants.index', compact('restaurants'));
}
}