@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <a href="{{ route('restaurants.index') }}" class="btn btn-outline-secondary mb-4">
        ← Retour aux restaurants
    </a>

    {{-- Entête du restaurant --}}
    <div class="card mb-4 shadow-sm">
        <div class="row g-0">
            <div class="col-md-4">
                @if($restaurant->photo)
                    <img src="{{ asset('storage/' . $restaurant->photo) }}"
                         class="img-fluid rounded-start" style="height:250px; object-fit:cover; width:100%;">
                @else
                    <div class="bg-secondary d-flex align-items-center justify-content-center
                                rounded-start text-white" style="height:250px; font-size:70px;">
                        🍽️
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <div class="card-body p-4">
                    <h2 class="fw-bold">{{ $restaurant->nom }}</h2>
                    <p class="text-muted">{{ $restaurant->categorie }}</p>
                    <p>📍 {{ $restaurant->localisation }}</p>
                    <p>🕐 {{ $restaurant->horaire }}</p>
                    <span class="badge {{ $restaurant->statut == 'ouvert' ? 'bg-success' : 'bg-danger' }} fs-6">
                        {{ $restaurant->statut }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des produits --}}
    <h3 class="mb-3">🍕 Nos produits</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($restaurant->produits->isEmpty())
        <div class="alert alert-info">Aucun produit disponible pour ce restaurant.</div>
    @else
    <div class="row">
        @foreach($restaurant->produits as $produit)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">

                @if($produit->photo)
                    <img src="{{ asset('storage/' . $produit->photo) }}"
                         class="card-img-top" style="height:180px; object-fit:cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center"
                         style="height:180px; font-size:50px;">🍔</div>
                @endif

                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $produit->nom }}</h5>
                    <p class="text-muted small">{{ $produit->description }}</p>
                    <p class="fw-bold text-danger fs-5">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
                </div>

                <div class="card-footer bg-white border-0 pb-3">
                    @if(auth()->user()->isClient())
                    <form action="{{ route('panier.ajouter') }}" method="POST">
                        @csrf
                        <input type="hidden" name="produit_id" value="{{ $produit->id }}">
                        <div class="input-group mb-2">
                            <span class="input-group-text">Qté</span>
                            <input type="number" name="quantite" value="1" min="1" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-danger w-100">
                            🛒 Ajouter au panier
                        </button>
                    </form>
                    @endif
                </div>

            </div>
        </div>
        @endforeach
    </div>
    @endif

</div>
@endsection