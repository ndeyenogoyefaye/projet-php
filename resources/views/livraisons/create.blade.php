@extends('layouts.app')

@section('content')
<h2>Ajouter une Livraison</h2>

<form action="{{ route('livraisons.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>ID Suivi</label>
        <input type="number" name="idSuivi" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Heure Départ</label>
        <input type="datetime-local" name="heureDepart" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Etape</label>
        <select name="etape" class="form-control" required>
            <option value="en attente">En attente</option>
            <option value="en route">En route</option>
            <option value="livré">Livré</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Livreur</label>
        <select name="livreur_id" class="form-control" required>
            @foreach($livreurs as $livreur)
                <option value="{{ $livreur->id }}">{{ $livreur->nom }} {{ $livreur->prenom }}</option>
            @endforeach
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
    <a href="{{ route('livraisons.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection