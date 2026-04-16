@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h2>🍕 Nos Produits</h2>
    <a href="{{ route('produits.create') }}" class="btn btn-danger">+ Ajouter</a>
</div>

<div class="row">
    @foreach($produits as $produit)
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
            @if($produit->photo)
                <img src="{{ asset('storage/' . $produit->photo) }}" class="card-img-top" style="height:180px; object-fit:cover;">
            @else
                <img src="https://via.placeholder.com/400x180?text=Plat" class="card-img-top" style="height:180px; object-fit:cover;">
            @endif
            <div class="card-body">
                <h5>{{ $produit->nom }}</h5>
                <p class="text-muted">{{ $produit->description }}</p>
                <p>🍽️ {{ $produit->categorie }}</p>
                <p>🏠 {{ $produit->restaurant->nom }}</p>
                <h5 class="text-danger">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</h5>
                <span class="badge {{ $produit->disponible == 'oui' ? 'bg-success' : 'bg-danger' }}">
                    {{ $produit->disponible == 'oui' ? 'Disponible' : 'Indisponible' }}
                </span>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('produits.edit', $produit->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                <form action="{{ route('produits.destroy', $produit->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">🗑</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection