@extends('layouts.app')

@section('title', 'Accueil — Lycée des Tilleuls')
@section('description', 'Présentation du lycée fictif des Tilleuls.')

@section('content')
<div class="page-shell">
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-dot"></span> PROJET DE CLASSE · LAYOUTS LARAVEL</p>
            <h1>Apprendre.<br><em>Grandir.</em><br>Avancer.</h1>
            <p class="lead">Bienvenue au lycée des Tilleuls, un établissement fictif imaginé pour présenter un site en trois pages.</p>
            <a class="button" href="{{ route('a-propos') }}">Découvrir le lycée <span aria-hidden="true">↗</span></a>
        </div>
        <aside class="hero-note" aria-label="À propos du projet">
            <div class="note-top"><span class="note-label">EN BREF</span><span class="note-number">01 / 03</span></div>
            <div class="note-rule"></div>
            <p class="note-title">Un seul layout.<br>Trois pages.</p>
            <p class="note-text">La navigation et le pied de page restent identiques. Seul le contenu change d’une page à l’autre.</p>
            <a class="text-link" href="{{ route('contact') }}">Nous contacter <span aria-hidden="true">→</span></a>
            <span class="note-seal" aria-hidden="true">LT</span>
        </aside>
    </section>
    <section class="home-bottom" aria-label="Pages du site">
        <p class="bottom-label">EXPLORER LE SITE</p>
        <a class="page-teaser" href="{{ route('a-propos') }}"><span class="teaser-index">01</span><span>À propos<small>Le projet et l’établissement</small></span><span class="teaser-arrow" aria-hidden="true">↗</span></a>
        <a class="page-teaser" href="{{ route('contact') }}"><span class="teaser-index">02</span><span>Contact<small>Coordonnées de démonstration</small></span><span class="teaser-arrow" aria-hidden="true">↗</span></a>
    </section>
</div>
@endsection
