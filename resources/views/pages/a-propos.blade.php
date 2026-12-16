@extends('layouts.app')

@section('title', 'À propos — Lycée des Tilleuls')
@section('description', 'Présentation du lycée fictif des Tilleuls.')

@section('content')
<div class="page-shell inner-page">
    <p class="eyebrow"><span class="eyebrow-dot"></span> LE PROJET</p>
    <h1 class="page-title">Un lieu pour apprendre<br><em>et avancer.</em></h1>
    <p class="lead page-lead">Le lycée des Tilleuls est un établissement entièrement fictif. Ce mini-site sert d’exemple pour montrer comment plusieurs pages peuvent partager un même layout.</p>
    <section class="info-panel">
        <div class="panel-number">01</div>
        <div>
            <h2>Une structure simple</h2>
            <p>Chaque page possède son contenu propre, tandis que l’en-tête, la navigation et le pied de page restent communs. Les vues du devoir héritent de ce layout partagé.</p>
        </div>
    </section>
    <a class="text-link back-link" href="{{ route('contact') }}">Voir la page contact <span aria-hidden="true">→</span></a>
</div>
@endsection
