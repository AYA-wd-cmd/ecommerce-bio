<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'Bio Ferme') - Produits bio des fermes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-bio">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('accueil') }}">🌿 Bio Ferme</a>
        <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('accueil') }}">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('produits.index') }}">Catalogue</a></li>
            </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('panier.show') }}">🛒 Panier</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('commandes.index') }}">Mes commandes</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">@csrf
                            <button class="btn nav-link">Déconnexion ({{ Auth::user()->prenom }})</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Connexion</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Inscription</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container mt-4">
    @if(session('succes'))<div class="alert alert-success alert-auto">{{ session('succes') }}</div>@endif
    @if(session('info'))<div class="alert alert-info">{{ session('info') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('contenu')
</main>

<footer class="text-center">
    <div class="container">
        <p class="mb-1">🌱 Bio Ferme - Vente en ligne de produits bio des fermes agricoles &copy; {{ date('Y') }}</p>
        <p class="mb-0">📞 Pour toute information, veuillez nous téléphoner au : <strong>+212 6 78 44 56 78 </strong></p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>