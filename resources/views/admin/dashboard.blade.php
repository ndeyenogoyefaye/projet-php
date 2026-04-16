<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .hero { background: linear-gradient(135deg, #6a11cb, #2575fc); color: white; padding: 40px; border-radius: 15px; }
        .card-action { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .card-action:hover { transform: translateY(-5px); }
        .icon-big { font-size: 3rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark px-4" style="background: #6a11cb;">
        <span class="navbar-brand fw-bold">👑 Espace Admin</span>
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
            <h2>Tableau de bord Admin 👑</h2>
            <p class="mb-0">Gérez toute la plateforme</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="{{ route('restaurants.index') }}" class="text-decoration-none">
                    <div class="card card-action p-4 text-center">
                        <div class="icon-big">🏪</div>
                        <h5 class="mt-3 fw-bold">Restaurants</h5>
                        <p class="text-muted">Ajouter et gérer les restaurants</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('produits.index') }}" class="text-decoration-none">
                    <div class="card card-action p-4 text-center">
                        <div class="icon-big">🍕</div>
                        <h5 class="mt-3 fw-bold">Produits</h5>
                        <p class="text-muted">Ajouter et gérer les produits</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('admin.livreurs') }}" class="text-decoration-none">
                    <div class="card card-action p-4 text-center">
                        <div class="icon-big">🚴</div>
                        <h5 class="mt-3 fw-bold">Livreurs</h5>
                        <p class="text-muted">Gérer les livreurs</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>