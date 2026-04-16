@extends('layouts.app')

@section('content')
<h2>🛒 Mon Panier</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(empty($panier))
    <div class="alert alert-warning">Votre panier est vide. <a href="{{ route('restaurants.index') }}">Voir les restaurants</a></div>
@else
<table class="table table-bordered">
    <thead class="table-danger">
        <tr>
            <th>Produit</th>
            <th>Prix unitaire</th>
            <th>Quantité</th>
            <th>Sous-total</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($panier as $id => $item)
        <tr>
            <td>{{ $item['nom'] }}</td>
            <td>{{ number_format($item['prix'], 0, ',', ' ') }} FCFA</td>
            <td>{{ $item['quantite'] }}</td>
            <td>{{ number_format($item['prix'] * $item['quantite'], 0, ',', ' ') }} FCFA</td>
            <td>
                <a href="{{ route('panier.supprimer', $id) }}" class="btn btn-sm btn-danger">🗑 Supprimer</a>
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3" class="text-end">Total :</th>
            <th>{{ number_format($total, 0, ',', ' ') }} FCFA</th>
            <th></th>
        </tr>
    </tfoot>
</table>

<hr>
<h4>📦 Informations de livraison</h4>

<form action="{{ route('panier.valider') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Adresse de livraison</label>
        <input type="text" name="adresse_livraison" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Votre ID client</label>
        <input type="number" name="client_id" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-danger btn-lg">✅ Valider la commande</button>
    <a href="{{ route('restaurants.index') }}" class="btn btn-secondary btn-lg">← Continuer les achats</a>
</form>
@endif
@endsection