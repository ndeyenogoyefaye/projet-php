<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Gérant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .hero { background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; padding: 40px; border-radius: 15px; }
        .card-action { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .card-action:hover { transform: translateY(-5px); }
        .icon-big { font-size: 3rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand fw-bold">👨‍💼 Espace Gérant</span>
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
            <h2>Tableau de bord Gérant 👨‍💼</h2>
            <p class="mb-0">Gérez vos commandes et livreurs</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <a href="{{ route('gerant.index') }}" class="text-decoration-none">
                    <div class="card card-action p-4 text-center">
                        <div class="icon-big">📋</div>
                        <h5 class="mt-3 fw-bold">Commandes</h5>
                        <p class="text-muted">Consulter et gérer les commandes</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6">
                <a href="{{ route('gerant.index') }}" class="text-decoration-none">
                    <div class="card card-action p-4 text-center">
                        <div class="icon-big">🚴</div>
                        <h5 class="mt-3 fw-bold">Livreurs</h5>
                        <p class="text-muted">Assigner les livreurs aux commandes</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>