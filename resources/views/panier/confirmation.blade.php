@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 text-center">
        <div class="card shadow">
            <div class="card-body p-5">
                <h1>🎉</h1>
                <h2 class="text-success">Commande confirmée !</h2>
                <p class="text-muted">Votre commande #{{ $commande->id }} a été passée avec succès.</p>
                <p>Le gérant du restaurant va accepter votre commande et assigner un livreur.</p>
                <hr>
                <p><strong>Adresse de livraison :</strong> {{ $commande->adresseLivraison }}</p>
                <p><strong>Total :</strong> {{ number_format($commande->sousTotal, 0, ',', ' ') }} FCFA</p>
                <p><strong>Statut :</strong> <span class="badge bg-warning">En attente</span></p>
                <hr>
                <a href="{{ route('restaurants.index') }}" class="btn btn-danger">🏠 Retour à l'accueil</a>
            </div>
        </div>
    </div>
</div>
@endsection