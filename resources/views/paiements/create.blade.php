@extends('layouts.app')

@section('content')
<h2>Ajouter un Paiement</h2>

<form action="{{ route('paiements.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Montant</label>
        <input type="number" name="montant" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Mode de Paiement</label>
        <select name="modePaiement" class="form-control" required>
            <option value="cash">Cash</option>
            <option value="mobile money">Mobile Money</option>
            <option value="carte">Carte</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Date Paiement</label>
        <input type="datetime-local" name="datePaiement" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Statut</label>
        <select name="statut" class="form-control" required>
            <option value="payé">Payé</option>
            <option value="en attente">En attente</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Commande</label>
        <select name="commande_id" class="form-control" required>
            @foreach($commandes as $commande)
                <option value="{{ $commande->id }}">Commande #{{ $commande->id }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-danger">Enregistrer</button>
    <a href="{{ route('paiements.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection