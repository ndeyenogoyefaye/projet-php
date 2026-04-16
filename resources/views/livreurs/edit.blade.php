@extends('layouts.app')

@section('content')
<h2>Modifier le Livreur</h2>

<form action="{{ route('livreurs.update', $livreur->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" value="{{ $livreur->nom }}" required>
    </div>
    <div class="mb-3">
        <label>Prénom</label>
        <input type="text" name="prenom" class="form-control" value="{{ $livreur->prenom }}" required>
    </div>
    <div class="mb-3">
        <label>Immatricule</label>
        <input type="text" name="immatricule" class="form-control" value="{{ $livreur->immatricule }}" required>
    </div>
    <div class="mb-3">
        <label>Véhicule</label>
        <select name="vehicule" class="form-control" required>
            <option value="moto" {{ $livreur->vehicule == 'moto' ? 'selected' : '' }}>Moto</option>
            <option value="vélo" {{ $livreur->vehicule == 'vélo' ? 'selected' : '' }}>Vélo</option>
            <option value="voiture" {{ $livreur->vehicule == 'voiture' ? 'selected' : '' }}>Voiture</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Disponible</label>
        <select name="disponible" class="form-control" required>
            <option value="1" {{ $livreur->disponible ? 'selected' : '' }}>Oui</option>
            <option value="0" {{ !$livreur->disponible ? 'selected' : '' }}>Non</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Salaire</label>
        <input type="number" name="salaire" class="form-control" value="{{ $livreur->salaire }}" required>
    </div>
    <div class="mb-3">
        <label>Utilisateur ID</label>
        <input type="number" name="utilisateur_id" class="form-control" value="{{ $livreur->utilisateur_id }}" required>
    </div>
    <button type="submit" class="btn btn-warning">Modifier</button>
    <a href="{{ route('livreurs.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection