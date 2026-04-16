<?php

namespace App\Http\Controllers;

use App\Models\ZoneLivraison;
use Illuminate\Http\Request;

class ZoneLivraisonController extends Controller
{
    public function index()
    {
        $zoneLivraisons = ZoneLivraison::all();
        return view('zone-livraisons.index', compact('zoneLivraisons'));
    }

    public function create()
    {
        return view('zone-livraisons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'           => 'required',
            'nomZone'       => 'required',
            'taxeLivraison' => 'required',
            'delaiEstime'   => 'required',
            'coordonnees'   => 'required',
        ]);

        ZoneLivraison::create($request->all());
        return redirect()->route('zone-livraisons.index')
                         ->with('success', 'Zone de livraison ajoutée avec succès !');
    }

    public function show(ZoneLivraison $zoneLivraison)
    {
        return view('zone-livraisons.show', compact('zoneLivraison'));
    }

    public function edit(ZoneLivraison $zoneLivraison)
    {
        return view('zone-livraisons.edit', compact('zoneLivraison'));
    }

    public function update(Request $request, ZoneLivraison $zoneLivraison)
    {
        $request->validate([
            'nom'           => 'required',
            'nomZone'       => 'required',
            'taxeLivraison' => 'required',
            'delaiEstime'   => 'required',
            'coordonnees'   => 'required',
        ]);

        $zoneLivraison->update($request->all());
        return redirect()->route('zone-livraisons.index')
                         ->with('success', 'Zone de livraison modifiée avec succès !');
    }

    public function destroy(ZoneLivraison $zoneLivraison)
    {
        $zoneLivraison->delete();
        return redirect()->route('zone-livraisons.index')
                         ->with('success', 'Zone de livraison supprimée avec succès !');
    }
}