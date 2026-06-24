# 🛒 Système de Gestion — SuperMarché (Laravel 11)

Projet Laravel complet pour gérer un supermarché : produits, stock, fournisseurs, clients, ventes, crédits et statistiques avec tickets de vente PDF.

---

## 📁 Structure du projet

```
supermarche/
├── app/
│   ├── Http/Controllers/
│   │   ├── CategorieController.php
│   │   ├── ProductController.php
│   │   ├── FournisseurController.php
│   │   ├── ClientController.php
│   │   └── CommandeController.php      ← ventes, achats, ticket, stats
│   └── Models/
│       ├── Categorie.php
│       ├── Product.php
│       ├── Fournisseur.php
│       ├── Client.php
│       └── Commande.php
├── database/
│   ├── migrations/                      ← 7 migrations ordonnées
│   └── seeders/                         ← données de démo
├── resources/views/
│   ├── layouts/app.blade.php            ← layout Bootstrap 5 + sidebar
│   ├── produits/
│   ├── categories/
│   ├── fournisseurs/
│   ├── clients/
│   ├── commandes/
│   │   └── ticket.blade.php             ← ticket PDF 80mm
│   └── stats/index.blade.php            ← dashboard + Chart.js
└── routes/web.php
```

---

## ⚡ Installation rapide

### 1. Créer un nouveau projet Laravel

```bash
composer create-project laravel/laravel supermarche
cd supermarche
```

### 2. Copier les fichiers du projet

Copiez tous les fichiers fournis dans les répertoires correspondants de votre projet Laravel.

### 3. Installer les dépendances

```bash
# Dépendance PDF (tickets)
composer require barryvdh/laravel-dompdf

# Authentification (Laravel Breeze — recommandé)
composer require laravel/breeze --dev
php artisan breeze:install blade
```

### 4. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

**Option SQLite (la plus simple) :**
```bash
touch database/database.sqlite
```
Dans `.env`, assurez-vous d'avoir :
```
DB_CONNECTION=sqlite
```

**Option MySQL :**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=supermarche
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```
Puis créez la base :
```sql
CREATE DATABASE supermarche CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Migrations et données de démo

```bash
# Créer toutes les tables
php artisan migrate

# Charger les données de démonstration
php artisan db:seed

# Ou tout en une commande (recrée la base)
php artisan migrate:fresh --seed
```

### 6. Lancer le serveur

```bash
php artisan serve
```

Ouvrez → **http://localhost:8000**

---

## 🔑 Comptes de démonstration

| Rôle          | Email                        | Mot de passe |
|---------------|------------------------------|--------------|
| Administrateur | admin@supermarche.ci         | `password`   |
| Caissier       | caisse@supermarche.ci        | `password`   |

---

## 🗄️ Base de données — Schéma

```
categories          products             fournisseurs
──────────          ────────             ────────────
id                  id                   id
nom                 nom                  nom
                    code_barre           email
                    categorie_id ──FK──> categories.id
                    prix_achat           telephone
                    prix_vente           adresse
                    unite
                    quantite_stock       fournisseur_product (pivot)
                    actif                ─────────────────────
                                         fournisseur_id
                                         product_id

clients             commandes            commande_product (pivot)
───────             ─────────            ────────────────────────
id                  id                   commande_id
nom                 user_id ──FK──> users.id
email               client_id (nullable)
telephone           fournisseur_id (nullable)
adresse             total
credit              montant_paye
                    type (vente|achat)   product_id
                    statut               quantite
                    note                 prix_unitaire
                                         prix_total
```

---

## ✨ Fonctionnalités

### Gestion des produits
- ✅ CRUD complet avec catégorie, fournisseurs, code-barre
- ✅ Activation / désactivation d'un produit
- ✅ Suivi du stock en temps réel
- ✅ Alertes stock faible (≤ 5) et rupture
- ✅ Filtres par catégorie, statut, nom/code-barre

### Ventes & Achats
- ✅ Formulaire dynamique multi-lignes (JS)
- ✅ Calcul automatique des totaux
- ✅ Mise à jour automatique du stock à chaque vente/achat
- ✅ Gestion paiement partiel → crédit client auto
- ✅ Annulation de commande avec restauration du stock
- ✅ Mise à jour du statut de paiement (payé / partiel / impayé)

### Clients & Crédit
- ✅ Fiche client avec historique des achats
- ✅ Cumul automatique des crédits (impayés)
- ✅ Encaissement de remboursement

### Fournisseurs
- ✅ Association produits ↔ fournisseurs (many-to-many)
- ✅ Historique des achats par fournisseur

### Statistiques
- ✅ Tableau de bord avec KPI (CA, nb ventes, achats, crédits)
- ✅ Graphique d'évolution des ventes (Chart.js)
- ✅ Top 10 produits les plus vendus
- ✅ Alerte produits à stock faible
- ✅ Filtrage par période (date début / fin)

### Ticket PDF
- ✅ Format thermique 80mm (compatible imprimante caisse)
- ✅ Informations complètes : articles, totaux, monnaie rendue / crédit
- ✅ Accessible depuis la liste et le détail de chaque vente

---

## 🛠️ Commandes Artisan utiles

```bash
# Migrations
php artisan migrate                   # Appliquer toutes les migrations
php artisan migrate:rollback          # Annuler la dernière migration
php artisan migrate:fresh --seed      # Recréer et remplir la base

# Seeders
php artisan db:seed                   # Tous les seeders
php artisan db:seed --class=ProductSeeder   # Un seeder spécifique

# Cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Développement
php artisan tinker                    # Console interactive
php artisan route:list                # Lister toutes les routes
php artisan serve                     # Serveur de développement
```

---

## 📦 Dépendances principales

| Package | Version | Usage |
|---------|---------|-------|
| `laravel/framework` | ^11.0 | Framework PHP |
| `barryvdh/laravel-dompdf` | ^3.0 | Génération des tickets PDF |
| `laravel/breeze` | ^2.1 | Authentification (dev) |
| Bootstrap 5.3 (CDN) | — | Interface utilisateur |
| Bootstrap Icons (CDN) | — | Icônes |
| Chart.js 4.4 (CDN) | — | Graphiques statistiques |

---

## 🔧 Configuration DomPDF (ticket PDF)

Publiez la configuration :
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

Dans `config/dompdf.php`, vous pouvez ajuster :
```php
'orientation'  => 'portrait',
'paper'        => 'A4',    // Ou [0, 0, 226.77, 600] pour 80mm
'enable_php'   => false,
```

---

## 🌐 Routes disponibles

```
GET    /                                     → Dashboard statistiques
GET    /statistiques                         → Statistiques détaillées
GET    /categories                           → Liste catégories
GET    /produits                             → Liste produits
GET    /fournisseurs                         → Liste fournisseurs
GET    /clients                              → Liste clients
GET    /commandes                            → Liste ventes/achats
GET    /commandes/create                     → Formulaire vente
GET    /commandes/{id}/ticket                → Ticket PDF
POST   /clients/{client}/remboursement       → Encaisser crédit
PATCH  /produits/{produit}/toggle-actif      → Activer/Désactiver produit
```

---

## 📝 Licence

MIT — Libre d'utilisation, modification et distribution.

---

> Développé avec ❤️ pour la gestion de supermarché en Côte d'Ivoire 🇨🇮
