@extends('layouts.app')

@section('content')
<h2>Modifier un Paiement</h2>

<form action="{{ route('paiements.update', $paiement->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Montant</label>
        <input type="number" name="montant" class="form-control" value="{{ $paiement->montant }}" required></div>
    <div class="mb-3"><label>Mode de Paiement</label>
        <select name="modePaiement" class="form-control" required>
            @foreach(['cash','mobile money','carte'] as $m)
                <option value="{{ $m }}" {{ $paiement->modePaiement == $m ? 'selected' : '' }}>{{ ucfirst($m) }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3"><label>Date de Paiement</label>
        <input type="datetime-local" name="datePaiement" class="form-control" value="{{ $paiement->datePaiement }}" required></div>
    <div class="mb-3"><label>Statut</label>
        <select name="statut" class="form-control" required>
            <option value="payé" {{ $paiement->statut == 'payé' ? 'selected' : '' }}>Payé</option>
            <option value="en attente" {{ $paiement->statut == 'en attente' ? 'selected' : '' }}>En attente</option>
        </select>
    </div>
    <div class="mb-3"><label>Commande</label>
        <select name="commande_id" class="form-control" required>
            @foreach($commandes as $commande)
                <option value="{{ $commande->id }}" {{ $paiement->commande_id == $commande->id ? 'selected' : '' }}>Commande #{{ $commande->id }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-danger">Mettre à jour</button>
    <a href="{{ route('paiements.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection