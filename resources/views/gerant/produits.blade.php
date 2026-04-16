@extends('layouts.app')

@section('content')
<h2>🍕 Gestion des Produits — {{ $restaurant->nom }}</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Formulaire ajout produit --}}
<div class="card mb-4">
    <div class="card-header bg-danger text-white">➕ Ajouter un produit</div>
    <div class="card-body">
        <form action="{{ route('produits.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <input type="text" name="nom" class="form-control" placeholder="Nom du plat" required>
                </div>
                <div class="col-md-3 mb-2">
                    <input type="text" name="description" class="form-control" placeholder="Description" required>
                </div>
                <div class="col-md-2 mb-2">
                    <input type="number" name="prix" class="form-control" placeholder="Prix (FCFA)" required>
                </div>
                <div class="col-md-2 mb-2">
                    <input type="text" name="categorie" class="form-control" placeholder="Catégorie" required>
                </div>
                <div class="col-md-2 mb-2">
                    <select name="disponible" class="form-control" required>
                        <option value="oui">Disponible</option>
                        <option value="non">Indisponible</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-danger w-100">Ajouter</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Liste des produits --}}
<div class="row">
    @forelse($restaurant->produits as $produit)
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm h-100">
            @if($produit->photo)
                <img src="{{ asset('storage/' . $produit->photo) }}" class="card-img-top" style="height:150px; object-fit:cover;">
            @else
                <img src="https://via.placeholder.com/300x150?text=Plat" class="card-img-top" style="height:150px; object-fit:cover;">
            @endif
            <div class="card-body p-2">
                <h6>{{ $produit->nom }}</h6>
                <p class="text-danger fw-bold mb-1">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
                <span class="badge {{ $produit->disponible == 'oui' ? 'bg-success' : 'bg-secondary' }}">
                    {{ $produit->disponible == 'oui' ? 'Disponible' : 'Indisponible' }}
                </span>
            </div>
            <div class="card-footer p-2 d-flex gap-1">
                <a href="{{ route('produits.edit', $produit->id) }}" class="btn btn-warning btn-sm w-50">✏️</a>
                <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" class="w-50">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm w-100" onclick="return confirm('Supprimer ?')">🗑</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <p class="text-muted">Aucun produit pour ce restaurant.</p>
    @endforelse
</div>
@endsection