@extends('layouts.app')

@section('content')
<h2>Ajouter un Livreur</h2>

<form action="{{ route('livreurs.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Prénom</label>
        <input type="text" name="prenom" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Immatricule</label>
        <input type="text" name="immatricule" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Véhicule</label>
        <select name="vehicule" class="form-control" required>
            <option value="moto">🏍️ Moto</option>
            <option value="velo">🚲 Vélo</option>
            <option value="voiture">🚗 Voiture</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Salaire (FCFA)</label>
        <input type="number" name="salaire" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-danger">Enregistrer</button>
    <a href="{{ route('livreurs.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection