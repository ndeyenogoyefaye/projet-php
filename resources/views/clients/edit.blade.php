@extends('layouts.app')

@section('content')
<h2>Modifier le Client</h2>

<form action="{{ route('clients.update', $client->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Mot de passe</label>
        <input type="password" name="motdepasse" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Utilisateur ID</label>
        <input type="number" name="utilisateur_id" class="form-control" value="{{ $client->utilisateur_id }}" required>
    </div>
    <button type="submit" class="btn btn-warning">Modifier</button>
    <a href="{{ route('clients.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection