@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Liste des Livraisons</h2>
    <a href="{{ route('livraisons.create') }}" class="btn btn-danger">+ Ajouter</a>
</div>

<table class="table table-bordered">
    <thead class="table-danger">
        <tr>
            <th>ID Suivi</th>
            <th>Heure Départ</th>
            <th>Etape</th>
            <th>Livreur</th>
            <th>Commande</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($livraisons as $livraison)
        <tr>
            <td>{{ $livraison->idSuivi }}</td>
            <td>{{ $livraison->heureDepart }}</td>
            <td>{{ $livraison->etape }}</td>
            <td>{{ $livraison->livreur->nom }}</td>
            <td>Commande #{{ $livraison->commande_id }}</td>
            <td>
                <a href="{{ route('livraisons.edit', $livraison->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                <form action="{{ route('livraisons.destroy', $livraison->id) }}" method="POST" style="display:inline">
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