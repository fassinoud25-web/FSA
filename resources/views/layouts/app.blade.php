<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Bibliothèque numérique des anciennes épreuves de la FSA">
    <title>@yield('title', config('app.name'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1 0 auto; }
        .brand-logo { max-height: 2.5rem; width: auto; }
        .footer-logo { max-height: 1.75rem; width: auto; }
        .chevron { display: inline-flex; flex-shrink: 0; transition: transform .15s ease-in-out; }
        .chevron svg { display: block; width: 1.15rem; height: 1.15rem; }
        [aria-expanded="true"] .chevron { transform: rotate(180deg); }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
        <div class="container">
            <a class="navbar-brand d-inline-flex align-items-center" href="{{ route('home') }}" aria-label="Épreuves FSA">
                <img src="{{ asset('images/fsa-uac.png') }}" alt="Épreuves FSA" class="brand-logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipale"
                    aria-controls="navPrincipale" aria-expanded="false" aria-label="Basculer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPrincipale">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Administration</a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">Déconnexion</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.login') }}">Connexion admin</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-body-tertiary border-top py-3 text-center small text-body-secondary">
        <div class="d-inline-flex align-items-center justify-content-center gap-2">
            <img src="{{ asset('images/fsa-uac.png') }}" alt="Épreuves FSA" class="footer-logo">
            <span>Anciennes épreuves de la FSA</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
