<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Voir tous les livreurs
    public function livreurs()
    {
        $livreurs = User::where('role', 'livreur')->get();
        return view('admin.livreurs', compact('livreurs'));
    }

    // Supprimer un livreur
    public function supprimerLivreur($id)
    {
        User::find($id)->delete();
        return redirect()->back()->with('success', 'Livreur supprimé !');
    }
    public function dashboard()
{
    return view('admin.dashboard');
}
}