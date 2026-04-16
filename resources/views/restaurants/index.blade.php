@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- Bouton Ajouter visible uniquement pour l'admin --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🍽️ Nos Restaurants</h2>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('restaurants.create') }}" class="btn btn-danger">+ Ajouter un restaurant</a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($restaurants->isEmpty())
        <div class="alert alert-info">Aucun restaurant disponible.</div>
    @else
    <div class="row">
        @foreach($restaurants as $restaurant)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">

                {{-- Photo --}}
                @if($restaurant->photo)
                    <img src="{{ asset('storage/' . $restaurant->photo) }}"
                         class="card-img-top" style="height:200px; object-fit:cover;">
                @else
                    <div class="bg-secondary d-flex align-items-center justify-content-center"
                         style="height:200px; font-size:60px;">🍽️</div>
                @endif

                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $restaurant->nom }}</h5>
                    <p class="text-muted mb-1">{{ $restaurant->categorie }}</p>
                    <p class="mb-1"><small>🕐 {{ $restaurant->horaire }}</small></p>
                    <p class="mb-2"><small>📍 {{ $restaurant->localisation }}</small></p>
                    <span class="badge {{ $restaurant->statut == 'ouvert' ? 'bg-success' : 'bg-danger' }}">
                        {{ $restaurant->statut }}
                    </span>
                </div>

                <div class="card-footer bg-white border-0 pb-3">

                    {{-- Bouton Voir les plats pour TOUT LE MONDE --}}
                    <a href="{{ route('restaurants.show', $restaurant->id) }}"
                       class="btn btn-danger w-100 mb-2">
                        🍕 Voir les plats
                    </a>

                    {{-- Boutons Modifier/Supprimer UNIQUEMENT pour l'admin --}}
                    @if(auth()->user()->isAdmin())
                    <div class="d-flex gap-2">
                        <a href="{{ route('restaurants.edit', $restaurant->id) }}"
                           class="btn btn-warning btn-sm flex-fill">✏️ Modifier</a>
                        <form action="{{ route('restaurants.destroy', $restaurant->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Supprimer ce restaurant ?')">🗑️</button>
                        </form>
                    </div>
                    @endif

                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

</div>
@endsection