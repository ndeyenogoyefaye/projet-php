@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Liste des Commandes</h2>
    <a href="{{ route('commandes.create') }}" class="btn btn-danger">+ Ajouter</a>
</div>

<table class="table table-bordered">
    <thead class="table-danger">
        <tr>
            <th>Date</th>
            <th>Adresse</th>
            <th>Statut</th>
            <th>Total</th>
            <th>Client</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($commandes as $commande)
        <tr>
            <td>{{ $commande->dateCommande }}</td>
            <td>{{ $commande->adresseLivraison }}</td>
            <td>{{ $commande->statut }}</td>
            <td>{{ $commande->sousTotal }} FCFA</td>
            <td>{{ $commande->client->id }}</td>
            <td>
                <a href="{{ route('commandes.edit', $commande->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                <form action="{{ route('commandes.destroy', $commande->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection