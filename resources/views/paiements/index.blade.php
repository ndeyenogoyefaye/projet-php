@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Liste des Paiements</h2>
    <a href="{{ route('paiements.create') }}" class="btn btn-danger">+ Ajouter</a>
</div>

<table class="table table-bordered">
    <thead class="table-danger">
        <tr>
            <th>Montant</th>
            <th>Mode</th>
            <th>Date</th>
            <th>Statut</th>
            <th>Commande</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($paiements as $paiement)
        <tr>
            <td>{{ $paiement->montant }} FCFA</td>
            <td>{{ $paiement->modePaiement }}</td>
            <td>{{ $paiement->datePaiement }}</td>
            <td>{{ $paiement->statut }}</td>
            <td>Commande #{{ $paiement->commande_id }}</td>
            <td>
                <a href="{{ route('paiements.edit', $paiement->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                <form action="{{ route('paiements.destroy', $paiement->id) }}" method="POST" style="display:inline">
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