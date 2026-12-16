# Mon lycée — Laravel 12

Mini-site scolaire en français avec trois pages et un layout Blade commun. Contrairement à une maquette HTML, ce dépôt contient une vraie application Laravel complète : framework, routes, vues, tests et conteneur de production Vercel.

## Pages et layout

- `/` : accueil
- `/a-propos` : présentation
- `/contact` : coordonnées fictives d’exemple
- `/health` : réponse JSON de santé utilisée pour vérifier le déploiement

Le layout partagé est `resources/views/layouts/app.blade.php`. Les vues `resources/views/pages/*.blade.php` commencent par `@extends('layouts.app')`, et chacune définit son contenu dans une section `content`. Les routes nommées correspondantes se trouvent dans `routes/web.php`.

## Lancer sur son ordinateur

Prérequis : PHP 8.2+ et Composer 2.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Ouvrir `http://127.0.0.1:8000`. Pour vérifier les pages et la route de santé :

```bash
php artisan test
```

Le site n’utilise aucune base de données pour ses trois pages.

## Déploiement Vercel

Le projet utilise le conteneur Docker avec FrankenPHP, suivant le [guide officiel Vercel pour Laravel](https://vercel.com/kb/guide/laravel-php-with-docker). Les fichiers `Dockerfile`, `Caddyfile`, `.dockerignore` et `vercel.json` sont déjà dans la racine du dépôt.

1. Dans Vercel, créer un projet et importer `Loutaladio/monlycee_exemple_code_layout_laravel`. Garder la racine à `.` ; si nécessaire, sélectionner le preset **Container**.
2. Avant de déployer, ouvrir **Settings → Environment Variables** et ajouter `APP_KEY` pour Production. Générer une valeur avec `php artisan key:generate --show` dans un projet local. Ne jamais pousser cette clé, un fichier `.env`, ou un jeton dans GitHub.
3. Lancer le déploiement. Le conteneur configure `APP_ENV=production`, `APP_DEBUG=false`, les sessions et le cache en mémoire ainsi que des logs sur la sortie standard.

Vercel construit le conteneur depuis le `Dockerfile`. Le disque du conteneur n’est pas persistant ; cette application stateless ne stocke ni fichiers utilisateur ni données. Pour ajouter ultérieurement des sessions persistantes, une base de données ou des téléversements, configurer au préalable des services externes.
