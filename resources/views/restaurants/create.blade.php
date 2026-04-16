@extends('layouts.app')

@section('content')
<h2>Ajouter un Restaurant</h2>

<form action="{{ route('restaurants.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label>Catégorie</label>
        <input type="text" name="categorie" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Horaire</label>
        <input type="text" name="horaire" class="form-control" placeholder="08h00 - 22h00" required>
    </div>
    <div class="mb-3">
        <label>Statut</label>
        <select name="statut" class="form-control" required>
            <option value="ouvert">Ouvert</option>
            <option value="fermé">Fermé</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Localisation</label>
        <input type="text" name="localisation" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Photo</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
    </div>
    <button type="submit" class="btn btn-danger">Enregistrer</button>
    <a href="{{ route('restaurants.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection