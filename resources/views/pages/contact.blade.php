@extends('layouts.app')

@section('title', 'Contact — Lycée des Tilleuls')
@section('description', 'Page de contact de démonstration du lycée des Tilleuls.')

@section('content')
<div class="page-shell inner-page">
    <p class="eyebrow"><span class="eyebrow-dot"></span> RESTONS EN CONTACT</p>
    <h1 class="page-title">Une question ?<br><em>Écrivez-nous.</em></h1>
    <p class="lead page-lead">Ces coordonnées sont des exemples réservés à la démonstration du devoir.</p>
    <section class="contact-card">
        <div>
            <span class="contact-label">COURRIEL</span>
            <a class="contact-value" href="mailto:contact@lycee-demo.example">contact@lycee-demo.example</a>
        </div>
        <div class="contact-divider"></div>
        <div>
            <span class="contact-label">ADRESSE</span>
            <p class="contact-value">Établissement fictif<br>Adresse non renseignée</p>
        </div>
        <span class="contact-stamp" aria-hidden="true">À<br>BIENTÔT</span>
    </section>
    <a class="text-link back-link" href="{{ route('accueil') }}">Retour à l’accueil <span aria-hidden="true">→</span></a>
</div>
@endsection
