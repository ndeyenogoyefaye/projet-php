@extends('layouts.app')

@section('content')
<h2>👨‍💼 Dashboard Gérant</h2>
{{-- Juste après le <h2> --}}
<div class="mb-4">
    @foreach(\App\Models\Restaurant::all() as $resto)
        <a href="{{ route('gerant.produits', $resto->id) }}" class="btn btn-outline-danger me-2">
            🍕 {{ $resto->nom }}
        </a>
    @endforeach
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Client</th>
            <th>Adresse</th>
            <th>Plats</th>
            <th>Total</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($commandes as $commande)
        <tr>
            <td>{{ $commande->id }}</td>
            <td>{{ $commande->client->name ?? 'ID '.$commande->client_id }}</td>
            <td>{{ $commande->adresseLivraison }}</td>
            <td>
                <ul class="mb-0">
                    @foreach($commande->ligneCommandes as $ligne)
                        <li>{{ $ligne->produit->nom }} x{{ $ligne->quantite }}</li>
                    @endforeach
                </ul>
            </td>
            <td>{{ number_format($commande->sousTotal, 0, ',', ' ') }} FCFA</td>
            <td>
                @if($commande->statut == 'en_attente')
                    <span class="badge bg-warning">En attente</span>
                @elseif($commande->statut == 'acceptee')
                    <span class="badge bg-info">Acceptée</span>
                @elseif($commande->statut == 'en_livraison')
                    <span class="badge bg-primary">En livraison</span>
                @endif
            </td>
            <td>
                {{-- Bouton accepter --}}
                @if($commande->statut == 'en_attente')
                <form action="{{ route('gerant.accepter', $commande->id) }}" method="POST" class="mb-2">
                    @csrf
                    <button class="btn btn-success btn-sm">✅ Accepter</button>
                </form>
                @endif

                {{-- Assigner livreur --}}
                @if($commande->statut == 'acceptee')
                <form action="{{ route('gerant.assigner', $commande->id) }}" method="POST" class="d-flex gap-1">
                    @csrf
                    <select name="livreur_id" class="form-select form-select-sm" required>
                        <option value="">-- Livreur --</option>
                        @foreach($livreurs as $livreur)
                            <option value="{{ $livreur->id }}">{{ $livreur->name }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary btn-sm">🚴 Assigner</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted">Aucune commande en attente.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection