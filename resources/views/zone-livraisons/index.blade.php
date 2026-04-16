@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Zones de Livraison</h2>
    <a href="{{ route('zone-livraisons.create') }}" class="btn btn-danger">+ Ajouter</a>
</div>

<table class="table table-bordered">
    <thead class="table-danger">
        <tr><th>Nom</th><th>Zone</th><th>Taxe</th><th>Délai (min)</th><th>Coordonnées</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @foreach($zoneLivraisons as $zone)
        <tr>
            <td>{{ $zone->nom }}</td>
            <td>{{ $zone->nomZone }}</td>
            <td>{{ $zone->taxeLivraison }} FCFA</td>
            <td>{{ $zone->delaiEstime }}</td>
            <td>{{ $zone->coordonnees }}</td>
            <td>
                <a href="{{ route('zone-livraisons.edit', $zone->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                <form action="{{ route('zone-livraisons.destroy', $zone->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection