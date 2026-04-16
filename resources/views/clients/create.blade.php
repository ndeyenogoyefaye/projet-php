@extends('layouts.app')

@section('content')
<h2>Ajouter un Client</h2>

<form action="{{ route('clients.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Mot de passe</label>
        <input type="password" name="motdepasse" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Utilisateur ID</label>
        <input type="number" name="utilisateur_id" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-danger">Enregistrer</button>
    <a href="{{ route('clients.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection