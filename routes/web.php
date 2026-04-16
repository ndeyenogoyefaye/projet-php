<?php
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LivreurController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\PaiementClientController;
use App\Http\Controllers\GerantController;

Route::get('/', function () {
    return redirect('/login');
});

// ─── Auth ────────────────────────────────────────────────
Route::get('/login',  [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout',[App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// ─── Routes CLIENT ───────────────────────────────────────
Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/client/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
    Route::get('/restaurants', [RestaurantController::class, 'index'])->name('restaurants.index');
   Route::get('/restaurants/{restaurant}', [RestaurantController::class, 'show'])->name('restaurants.show');
    Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
    Route::post('/panier/ajouter', [PanierController::class, 'ajouter'])->name('panier.ajouter');
    Route::get('/panier/supprimer/{id}', [PanierController::class, 'supprimer'])->name('panier.supprimer');
    Route::post('/panier/valider', [PanierController::class, 'valider'])->name('panier.valider');
    Route::get('/paiement/{commande_id}', [PaiementClientController::class, 'form'])->name('paiement.form');
    Route::post('/paiement/store', [PaiementClientController::class, 'store'])->name('paiement.store');
    Route::get('/commande/confirmation/{id}', function($id) {
        $commande = \App\Models\Commande::find($id);
        return view('panier.confirmation', compact('commande'));
    })->name('commande.confirmation');
});

// ─── Routes GÉRANT ───────────────────────────────────────
Route::middleware(['auth', 'role:gerant'])->group(function () {
    Route::get('/gerant/dashboard', [GerantController::class, 'dashboard'])->name('gerant.dashboard');
    Route::get('/gerant', [GerantController::class, 'index'])->name('gerant.index');
    Route::post('/gerant/accepter/{id}', [GerantController::class, 'accepter'])->name('gerant.accepter');
    Route::post('/gerant/assigner/{id}', [GerantController::class, 'assignerLivreur'])->name('gerant.assigner');
    Route::get('/gerant/produits/{restaurant_id}', [GerantController::class, 'produits'])->name('gerant.produits');
});

// ─── Routes ADMIN ────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('restaurants', RestaurantController::class)->except(['index', 'show']);
Route::get('/admin/restaurants', [RestaurantController::class, 'adminIndex'])->name('admin.restaurants.index');
    Route::resource('produits', ProduitController::class);
    Route::resource('commandes', CommandeController::class);
    Route::get('/admin/livreurs', [AdminController::class, 'livreurs'])->name('admin.livreurs');
    Route::delete('/admin/livreurs/{id}', [AdminController::class, 'supprimerLivreur'])->name('admin.livreurs.supprimer');
});