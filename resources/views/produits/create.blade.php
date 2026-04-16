
@extends('layouts.app')

@section('content')
<h2>Ajouter un Produit</h2>

<form action="{{ route('produits.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Nom du plat</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label>Prix (FCFA)</label>
        <input type="number" name="prix" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Catégorie</label>
        <select name="categorie" class="form-control" required>
            <option value="plat">🍽️ Plat principal</option>
            <option value="dessert">🍰 Dessert</option>
            <option value="boisson">🥤 Boisson</option>
            <option value="entree">🥗 Entrée</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Disponible ?</label>
        <select name="disponible" class="form-control" required>
            <option value="oui">✅ Oui</option>
            <option value="non">❌ Non</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Restaurant</label>
        <select name="restaurant_id" class="form-control" required>
            @foreach($restaurants as $restaurant)
                <option value="{{ $restaurant->id }}">{{ $restaurant->nom }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Photo du plat</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
    </div>
    <button type="submit" class="btn btn-danger">Enregistrer</button>
    <a href="{{ route('produits.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection