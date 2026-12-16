<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Le lycée des Tilleuls, exemple pédagogique.')">
    <title>@yield('title', 'Lycée des Tilleuls')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('accueil') }}" aria-label="Lycée des Tilleuls, accueil">
            <span class="brand-mark">LT</span>
            <span class="brand-name">Lycée des Tilleuls<small>UN EXEMPLE PÉDAGOGIQUE</small></span>
        </a>

        <nav class="site-nav" aria-label="Navigation principale">
            <a href="{{ route('accueil') }}" @if (request()->routeIs('accueil')) aria-current="page" @endif>Accueil</a>
            <a href="{{ route('a-propos') }}" @if (request()->routeIs('a-propos')) aria-current="page" @endif>À propos</a>
            <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <span>© 2026 · Projet scolaire fictif</span>
        <span>Réalisé avec un layout partagé</span>
    </footer>
</body>
</html>
