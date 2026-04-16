@extends('layouts.app')

@section('content')
<h2>Modifier le Restaurant</h2>

<form action="{{ route('restaurants.update', $restaurant->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" value="{{ $restaurant->nom }}" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required>{{ $restaurant->description }}</textarea>
    </div>
    <div class="mb-3">
        <label>Catégorie</label>
        <input type="text" name="categorie" class="form-control" value="{{ $restaurant->categorie }}" required>
    </div>
    <div class="mb-3">
        <label>Horaire</label>
        <input type="text" name="horaire" class="form-control" value="{{ $restaurant->horaire }}" required>
    </div>
    <div class="mb-3">
        <label>Statut</label>
        <select name="statut" class="form-control" required>
            <option value="ouvert" {{ $restaurant->statut == 'ouvert' ? 'selected' : '' }}>Ouvert</option>
            <option value="fermé" {{ $restaurant->statut == 'fermé' ? 'selected' : '' }}>Fermé</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Localisation</label>
        <input type="text" name="localisation" class="form-control" value="{{ $restaurant->localisation }}" required>
    </div>
    <div class="mb-3">
        <label>Photo actuelle</label><br>
        @if($restaurant->photo)
            <img src="{{ asset('storage/' . $restaurant->photo) }}" style="height:150px; object-fit:cover;" class="rounded mb-2">
        @else
            <p class="text-muted">Aucune photo</p>
        @endif
        <label>Changer la photo</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
    </div>
    <button type="submit" class="btn btn-danger">Enregistrer</button>
    <a href="{{ route('restaurants.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection