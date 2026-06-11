# masuperette

Application web de gestion de supérette développée avec Laravel.

## État actuel du projet

- Installation initiale du squelette Laravel 13.15.0.
- Environnement local configuré avec PHP 8.4.
- Dépendances Composer installées dans `vendor`.
- Clé d'application Laravel générée avec `php artisan key:generate`.
- Fichier `.env` préparé pour une connexion MySQL locale.
- Authentification installée avec Laravel Breeze.
- Modèles et migrations créés pour : catégories, produits, clients, fournisseurs, ventes, lignes de vente et mouvements de stock.
- Interface d'administration Blade disponible pour les ressources principales.
- Seeder réaliste ajouté pour données de démonstration.

## Branches Git importantes

- `main` : branche principale avec l'état actuel du projet.
- `enigma` : branche de travail active.
- `mr_uknown` : branche de travail secondaire disponible.

## Stack technique

- Laravel 13.x
- PHP 8.4
- MySQL / MariaDB local via phpMyAdmin
- Composer local (`composer.phar`)
- Front-end : Vite, Tailwind / Blade (Laravel par défaut)

## Configuration locale

1. Créer la base de données `superette` dans phpMyAdmin.
2. Vérifier l'accès MySQL en local.
3. Mettre à jour, si nécessaire, les identifiants dans le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=superette
DB_USERNAME=root
DB_PASSWORD=
```

4. Lancer les migrations lorsque les modèles et tables seront prêts :

```bash
php artisan migrate
```

## Commandes utiles

- Pour démarrer le serveur de développement Laravel :

```bash
php artisan serve
```

- Pour installer les dépendances Composer :

```bash
php composer.phar install
```

- Pour générer une clé d'application :

```bash
php artisan key:generate
```

## Notes importantes

- Le projet contient actuellement l'ensemble des fichiers Laravel générés ainsi que le dossier `vendor`.
- Le fichier `.env` est configuré pour une base locale, et il est inclus dans ce commit comme demandé.
- Les modèles métier et la structure de la base de données seront définis après ce commit initial.

## Objectif du projet

L'objectif est de construire une application de superette avec :

- gestion des produits et des catégories
- gestion des fournisseurs
- gestion du stock
- module de caisse et enregistrement des ventes
- tableau de bord et rapports
- authentification et rôles utilisateurs

## Branches et Git

Ce commit initial est destiné à la branche `main`.

