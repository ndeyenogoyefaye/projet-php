@extends('layouts.app')

@section('content')
<h2>Modifier la Commande</h2>

<form action="{{ route('commandes.update', $commande->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Date Commande</label>
        <input type="datetime-local" name="dateCommande" class="form-control" value="{{ $commande->dateCommande }}" required>
    </div>
    <div class="mb-3">
        <label>Adresse Livraison</label>
        <input type="text" name="adresseLivraison" class="form-control" value="{{ $commande->adresseLivraison }}" required>
    </div>
    <div class="mb-3">
        <label>Statut</label>
        <select name="statut" class="form-control" required>
            <option value="en attente" {{ $commande->statut == 'en attente' ? 'selected' : '' }}>En attente</option>
            <option value="en cours" {{ $commande->statut == 'en cours' ? 'selected' : '' }}>En cours</option>
            <option value="livré" {{ $commande->statut == 'livré' ? 'selected' : '' }}>Livré</option>
            <option value="annulé" {{ $commande->statut == 'annulé' ? 'selected' : '' }}>Annulé</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Sous Total</label>
        <input type="number" name="sousTotal" class="form-control" value="{{ $commande->sousTotal }}" required>
    </div>
    <div class="mb-3">
        <label>Client</label>
        <select name="client_id" class="form-control" required>
            @foreach($clients as $client)
                <option value="{{ $client->id }}" {{ $commande->client_id == $client->id ? 'selected' : '' }}>
                    Client #{{ $client->id }}
                </option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-warning">Modifier</button>
    <a href="{{ route('commandes.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection