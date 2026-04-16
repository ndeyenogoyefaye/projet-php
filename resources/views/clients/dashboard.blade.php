<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .hero { background: linear-gradient(135deg, #ff6b35, #f7931e); color: white; padding: 40px; border-radius: 15px; }
        .card-action { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.2s; cursor: pointer; }
        .card-action:hover { transform: translateY(-5px); }
        .icon-big { font-size: 3rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-danger px-4">
        <span class="navbar-brand fw-bold">🍔 Livraison Locale</span>
        <div>
            <span class="text-white me-3">👤 {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-outline-light btn-sm">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="hero mb-4">
            <h2>Bonjour, {{ auth()->user()->name }} 👋</h2>
            <p class="mb-0">Que voulez-vous manger aujourd'hui ?</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="{{ route('restaurants.index') }}" class="text-decoration-none">
                    <div class="card card-action p-4 text-center">
                        <div class="icon-big">🍔</div>
                        <h5 class="mt-3 fw-bold">Restaurants</h5>
                        <p class="text-muted">Voir tous les restaurants disponibles</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('panier.index') }}" class="text-decoration-none">
                    <div class="card card-action p-4 text-center">
                        <div class="icon-big">🛒</div>
                        <h5 class="mt-3 fw-bold">Mon Panier</h5>
                        <p class="text-muted">Voir et valider votre panier</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('commande.confirmation', 1) }}" class="text-decoration-none">
                    <div class="card card-action p-4 text-center">
                        <div class="icon-big">📦</div>
                        <h5 class="mt-3 fw-bold">Mes Commandes</h5>
                        <p class="text-muted">Suivre vos commandes en cours</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>