@extends('layouts.app')

@section('content')
<h2>Modifier le Produit</h2>

<form action="{{ route('produits.update', $produit->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nom du plat</label>
        <input type="text" name="nom" class="form-control" value="{{ $produit->nom }}" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required>{{ $produit->description }}</textarea>
    </div>
    <div class="mb-3">
        <label>Prix (FCFA)</label>
        <input type="number" name="prix" class="form-control" value="{{ $produit->prix }}" required>
    </div>
    <div class="mb-3">
        <label>Catégorie</label>
        <select name="categorie" class="form-control" required>
            <option value="plat" {{ $produit->categorie == 'plat' ? 'selected' : '' }}>🍽️ Plat principal</option>
            <option value="dessert" {{ $produit->categorie == 'dessert' ? 'selected' : '' }}>🍰 Dessert</option>
            <option value="boisson" {{ $produit->categorie == 'boisson' ? 'selected' : '' }}>🥤 Boisson</option>
            <option value="entree" {{ $produit->categorie == 'entree' ? 'selected' : '' }}>🥗 Entrée</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Disponible ?</label>
        <select name="disponible" class="form-control" required>
            <option value="oui" {{ $produit->disponible == 'oui' ? 'selected' : '' }}>✅ Oui</option>
            <option value="non" {{ $produit->disponible == 'non' ? 'selected' : '' }}>❌ Non</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Restaurant</label>
        <select name="restaurant_id" class="form-control" required>
            @foreach($restaurants as $restaurant)
                <option value="{{ $restaurant->id }}" {{ $produit->restaurant_id == $restaurant->id ? 'selected' : '' }}>
                    {{ $restaurant->nom }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Photo actuelle</label><br>
        @if($produit->photo)
            <img src="{{ asset('storage/' . $produit->photo) }}" style="height:150px; object-fit:cover;" class="rounded mb-2">
        @else
            <p class="text-muted">Aucune photo</p>
        @endif
        <label>Changer la photo</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
    </div>
    <button type="submit" class="btn btn-danger">Enregistrer</button>
    <a href="{{ route('produits.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection