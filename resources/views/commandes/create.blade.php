@extends('layouts.app')

@section('content')
<h2>Nouvelle Commande</h2>

<form action="{{ route('commandes.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Date Commande</label>
        <input type="datetime-local" name="dateCommande" class="form-control" required></div>
    <div class="mb-3"><label>Adresse de Livraison</label>
        <input type="text" name="adresseLivraison" class="form-control" required></div>
    <div class="mb-3"><label>Statut</label>
        <select name="statut" class="form-control" required>
            <option value="en attente">En attente</option>
            <option value="en cours">En cours</option>
            <option value="livré">Livré</option>
            <option value="annulé">Annulé</option>
        </select>
    </div>
    <div class="mb-3"><label>Sous-Total</label>
        <input type="number" name="sousTotal" class="form-control" required></div>
    <div class="mb-3"><label>Client</label>
        <select name="client_id" class="form-control" required>
            @foreach($clients as $client)
                <option value="{{ $client->id }}">Client #{{ $client->id }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-danger">Enregistrer</button>
    <a href="{{ route('commandes.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection