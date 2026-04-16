@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Liste des Clients</h2>
    <a href="{{ route('clients.create') }}" class="btn btn-danger">+ Ajouter</a>
</div>

<table class="table table-bordered">
    <thead class="table-danger">
        <tr>
            <th>ID</th>
            <th>Mot de passe</th>
            <th>Utilisateur ID</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($clients as $client)
        <tr>
            <td>{{ $client->id }}</td>
            <td>{{ $client->motdepasse }}</td>
            <td>{{ $client->utilisateur_id }}</td>
            <td>
                <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline">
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