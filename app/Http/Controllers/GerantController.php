<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\User;
use Illuminate\Http\Request;

class GerantController extends Controller
{
    public function index()
    {
        $commandes = Commande::with(['client', 'ligneCommandes.produit'])
            ->whereIn('statut', ['en_attente', 'acceptee'])
            ->orderBy('created_at', 'desc')
            ->get();

        $livreurs = User::where('role', 'livreur')->get();

        return view('gerant.index', compact('commandes', 'livreurs'));
    }

    public function accepter($id)
    {
        $commande = Commande::find($id);
        $commande->update(['statut' => 'acceptee']);
        return redirect()->back()->with('success', 'Commande acceptée !');
    }

    public function assignerLivreur(Request $request, $id)
    {
        $commande = Commande::find($id);
        $commande->update([
            'livreur_id' => $request->livreur_id,
            'statut'     => 'en_livraison',
        ]);
        return redirect()->back()->with('success', 'Livreur assigné !');
    }

    public function produits($restaurant_id)
    {
        $restaurant = \App\Models\Restaurant::with('produits')->find($restaurant_id);
        return view('gerant.produits', compact('restaurant'));
    }
    public function dashboard()
{
    return view('gerant.dashboard');
}
}
