@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2>💳 Paiement</h2>

        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h5>Récapitulatif de la commande #{{ $commande->id }}</h5>
            </div>
            <div class="card-body">
                @foreach($commande->ligneCommandes as $ligne)
                <div class="d-flex justify-content-between">
                    <span>{{ $ligne->produit->nom }} x{{ $ligne->quantite }}</span>
                    <span>{{ number_format($ligne->sousTotal, 0, ',', ' ') }} FCFA</span>
                </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span class="text-danger">{{ number_format($commande->sousTotal, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('paiement.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="commande_id" value="{{ $commande->id }}">
                    <input type="hidden" name="montant" value="{{ $commande->sousTotal }}">

                    <div class="mb-3">
                        <label class="fw-bold">Mode de paiement</label>
                        <div class="mt-2">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="modePaiement" value="cash" id="cash" required>
                                <label class="form-check-label" for="cash">💵 Cash à la livraison</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="modePaiement" value="orange_money" id="orange">
                                <label class="form-check-label" for="orange">🟠 Orange Money</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="modePaiement" value="wave" id="wave">
                                <label class="form-check-label" for="wave">🔵 Wave</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-danger btn-lg w-100">✅ Confirmer le paiement</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection