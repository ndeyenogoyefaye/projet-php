<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme de Livraison</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand" href="/">🍔 Livraison Locale</a>
            <div class="navbar-nav ms-auto">

                @auth
                    @if(auth()->user()->isClient())
                        <a class="nav-link text-white" href="{{ route('restaurants.index') }}">🍔 Restaurants</a>
                        <a class="nav-link text-white" href="{{ route('panier.index') }}">🛒 Panier</a>
                    @endif

                    @if(auth()->user()->isGerant())
                        <a class="nav-link text-white" href="{{ route('gerant.index') }}">📋 Commandes</a>
                    @endif

                    @if(auth()->user()->isAdmin())
                        <a class="nav-link text-white" href="{{ route('restaurants.index') }}">🏪 Restaurants</a>
                        <a class="nav-link text-white" href="{{ route('produits.index') }}">🍕 Produits</a>
                        <a class="nav-link text-white" href="{{ route('admin.livreurs') }}">🚴 Livreurs</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm ms-2">Déconnexion</button>
                    </form>
                @endauth

            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>