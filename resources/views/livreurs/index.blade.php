@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h2>🚴 Nos Livreurs</h2>
    <a href="{{ route('livreurs.create') }}" class="btn btn-danger">+ Ajouter</a>
</div>

<table class="table table-bordered">
    <thead class="table-danger">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Véhicule</th>
            <th>Immatricule</th>
            <th>Salaire</th>
            <th>Disponible</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($livreurs as $livreur)
        <tr>
            <td>{{ $livreur->nom }}</td>
            <td>{{ $livreur->prenom }}</td>
            <td>{{ $livreur->vehicule }}</td>
            <td>{{ $livreur->immatricule }}</td>
            <td>{{ number_format($livreur->salaire, 0, ',', ' ') }} FCFA</td>
            <td>
                <span class="badge {{ $livreur->disponible ? 'bg-success' : 'bg-danger' }}">
                    {{ $livreur->disponible ? 'Disponible' : 'Occupé' }}
                </span>
            </td>
            <td>
                <a href="{{ route('livreurs.edit', $livreur->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                <form action="{{ route('livreurs.destroy', $livreur->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">🗑</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection