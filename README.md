# masuperette

Application web de gestion de supérette développée avec Laravel. POS/Caisse avec tickets PDF, gestion du stock en temps réel, logging des ventes et date d'expiration des produits.

## ✅ Réalisations complètes

### 1. **Architecture & Configuration**
- ✅ Laravel 13.15.0 + PHP 8.4
- ✅ Base de données MySQL 8.0 (locale via XAMPP/phpMyAdmin)
- ✅ `.env` configuré pour connexion MySQL locale
- ✅ Locale française (APP_LOCALE=fr, FAKER_LOCALE=fr_FR)
- ✅ Authentification Laravel Breeze avec roles utilisateur
- ✅ Interface d'administration Blade responsive

### 2. **Base de données & Modèles**
- ✅ **8 tables créées** : users, categories, fournisseurs, clients, produits, ventes, ligne_ventes, mouvement_stocks
- ✅ **9 migrations** exécutées et validées (toutes EXÉCUTÉES sur MySQL)
- ✅ **Date d'expiration produits** :
  - Colonne `date_expiration` (nullable date)
  - Colonne `alerte_expiration` (boolean) pour alertes < 7 jours
  - Intégration complète dans le modèle `Produit` (fillable + casts)
  - Validation dans ProduitController (format YYYY-MM-DD)
  - Migration exécutée avec succès le 2026-07-02
- ✅ **Tous les modèles avec relations** :
  - `Vente` → Client, User, LignesVente
  - `Produit` → Categorie, Fournisseur, Mouvements de stock
  - `LigneVente` → Vente, Produit
  - `MouvementStock` → Produit, User
- ✅ Timestamps et soft deletes configurés

### 3. **Système de Design Professionnel**
- ✅ **Palette Tailwind personnalisée** :
  - Couleurs primaires bleu (5485ff, 4366e8, 364cd4)
  - Couleurs grises (slate) harmonisées
  - Espacements variables (xs, sm, md, lg, xl, 2xl)
  - Ombres et border-radius cohérents
- ✅ **Sidebar administrative** :
  - Navigation sombre (slate-900)
  - Sections organisées (Catalogue, Ventes, Données)
  - Active state avec couleur primaire
  - Caisse (POS) en vert émeraude
  - Responsive (cachée sur mobile)
- ✅ **Pages refondées** :
  - `welcome.blade.php` : page d'accueil professionnelle avec features
  - `dashboard.blade.php` : tableau de bord avec statistiques
  - Layout admin cohérent et intuitif

### 4. **Contrôleurs & Routes Admin**
- ✅ **Route resource complète** pour ventes (index, create, show, edit, update, destroy)
- ✅ **CategorieController** (CRUD complet)
- ✅ **ProduitController** (CRUD complet)
- ✅ **ClientController** (CRUD complet)
- ✅ **FournisseurController** (CRUD complet)
- ✅ **VenteController** extensions :
  - `store()` pour caisse avec gestion de stock et transaction
  - `caisse()` pour le formulaire POS refondé
  - `ticket()` pour génération PDF
- ✅ LigneVenteController et MouvementStockController (CRUD)
- ✅ Toutes les routes protégées avec middleware `auth`

### 5. **Système POS/Caisse (Refondé)**
- ✅ **Page caisse complète** : `/admin/ventes/caisse`
- ✅ **Layout 2 colonnes** : panier gauche, résumé droit
- ✅ Sélection dynamique de clients et produits
- ✅ Tableau d'ajout de lignes avec :
  - Sélection produit + quantité + remise
  - Validation du stock disponible avant ajout
  - Calcul automatique du prix total par ligne
  - Suppression de lignes avec bouton ✕
- ✅ **Calculs automatiques** :
  - Sous-total (somme des lignes)
  - Taxe 5.5% (calcul automatique)
  - Total TTC en bleu primaire large
- ✅ **Gestion des erreurs** :
  - Message friendly si stock insuffisant
  - Validation des quantités et prix
  - Rollback transaction en cas d'erreur
- ✅ Décrémentation automatique du stock après vente
- ✅ Enregistrement automatique MouvementStock à chaque sortie
- ✅ Appel à `Enter` pour ajouter rapidement au panier

### 6. **Système d'Alerte d'Expiration des Produits**
- ✅ **Colonne date_expiration** dans formulaires produits (optionnel)
- ✅ **Badges visuels intelligents** dans la liste des produits :
  - 🟢 **Badge vert** `✓ dd/mm/yyyy` : produit valide avec date d'expiration
  - 🟠 **Badge orange** `⚠ X jour(s)` : expiration imminente (0-7 jours)
  - 🔴 **Badge rouge** `✕ Expiré` : produit expiré
  - **Tiret** `—` : pas de date d'expiration définie
- ✅ **Validation côté serveur** : format YYYY-MM-DD dans formulaires
- ✅ **Calcul automatique jours restants** : via `Carbon::diffInDays()`
- ✅ **Responsive design** : badges adaptés au layout mobile/desktop
- ✅ **Intégration ProduitController** : validation en store() et update()

### 7. **Tickets PDF & Téléchargement**
- ✅ **Package barryvdh/laravel-dompdf** installé et configuré
- ✅ Vue de ticket PDF : `resources/views/admin/ventes/ticket.blade.php`
  - Affichage détails vente (numéro, date, client)
  - Détails des lignes (produit, quantité, prix)
  - Calculs (sous-total, taxe, total)
- ✅ Route de téléchargement : `GET admin/ventes/{vente}/ticket`
- ✅ Auto-téléchargement après création vente
- ✅ Lien de téléchargement direct dans page de succès
- ✅ Page de confirmation après vente créée (`caisse-success.blade.php`)

### 8. **Système de Logging & Audit**
- ✅ **Canal de log dédié** `sales` configuré dans `config/logging.php`
- ✅ **ActivityLogger helper** créé : `app/Logging/ActivityLogger.php`
  - `info()` pour actions normales
  - `error()` pour erreurs
  - `log($level)` pour logs personnalisés
- ✅ **Logs structurés** pour chaque vente :
  - Vente créée
  - Vente mise à jour
  - Vente supprimée
  - Contexte : user_id, vente_id, client_id
- ✅ Fichier logs : `storage/logs/sales.log` opérationnel

### 9. **Seeders & Données Réalistes**
- ✅ **DatabaseSeeder** orchestrant tous les seeders
- ✅ **UserSeeder** : 1 user admin + 5 users clients
- ✅ **CategorieSeeder** : 5 catégories (Épicerie, Laiterie, Boulangerie, Boissons, Hygiène)
- ✅ **FournisseurSeeder** : 5 fournisseurs réalistes
- ✅ **ClientSeeder** : 10 clients avec SIRET/SIREN
- ✅ **ProduitSeeder** : 20 produits avec prix vente/achat, stocks, catégories
- ✅ **VenteSeeder** : ventes historiques avec lignes
- ✅ **MouvementStockSeeder** : mouvements d'entrée/sortie
- ✅ Seeders idempotentes (pas de doublons)
- ✅ `php artisan db:seed` validé sans erreur

### 10. **Interface Admin Professionnelle**
- ✅ **Navigation admin cohérente** (layout.blade.php)
- ✅ **Liens vers tous les modules** : Dashboard, Catégories, Produits, Clients, Fournisseurs, Ventes, **Caisse**, Lignes de vente, Stock
- ✅ **Notifications session** (success, error, ticket_url)
- ✅ **Responsive design** Tailwind CSS
- ✅ Pages listées :
  - `index.blade.php` : liste des ventes avec lien ticket
  - `caisse.blade.php` : formulaire POS interactif refondé
  - `caisse-success.blade.php` : confirmation après vente

### 11. **Validations & Gestion d'erreur**
- ✅ Validation des données caisse avec Laravel validation rules
- ✅ Vérification stock avant création ligne
- ✅ Gestion exception stock insuffisant (message clair)
- ✅ Transaction DB avec rollback automatique
- ✅ Validation quantité > 0 et prix >= 0
- ✅ Redirection avec messages d'erreur après exception

### 12. **État de la base de données**
- ✅ Migrations status : **TOUTES EXÉCUTÉES** (batches 1 & 2)
- ✅ Migration date_expiration exécutée avec succès le 2026-07-02
- ✅ Connexion MySQL validée avec `php artisan tinker`
- ✅ Base `superette` opérationnel avec 8 tables
- ✅ Tables avec données de test (seeders)
- ✅ Logs d'activité enregistrés et consultables
- ✅ Colonnes date_expiration et alerte_expiration actives dans produits table

## 🔄 Commandes de démarrage

```bash
# Démarrer le serveur Laravel
php artisan serve

# Accès à l'admin
http://localhost:8000/admin

# Credentials par défaut (seeder)
Email: admin@superette.fr
Password: password
```

## 📝 API & Endpoints Admin

| Endpoint | Méthode | Description |
|----------|---------|-------------|
| `/admin` | GET | Dashboard |
| `/admin/categories` | GET/POST | Gestion catégories |
| `/admin/produits` | GET/POST | Gestion produits |
| `/admin/clients` | GET/POST | Gestion clients |
| `/admin/fournisseurs` | GET/POST | Gestion fournisseurs |
| `/admin/ventes` | GET/POST | CRUD ventes |
| `/admin/ventes/caisse` | GET/POST | **POS/Caisse** |
| `/admin/ventes/{id}/ticket` | GET | Téléchargement PDF ticket |
| `/admin/mouvements-stock` | GET | Historique stock |

## 🎯 Prochaines améliorations

### ✅ Terminées dans cette phase
- [x] Refonte complète du design des vues
- [x] Dashboard avec statistiques (ventes, clients, catégories, produits)
- [x] Page d'accueil professionnelle (sans défauts Laravel)
- [x] Système d'alerte d'expiration produits

### 🔄 À explorer
- [ ] Amélioration UX caisse (autocomplete produits, clavier numérique, etc.)
- [ ] Rapports de ventes (journaliers, mensuels, PDF export)
- [ ] Gestion clients avancée (historique achat, crédit, etc.)
- [ ] Paramètres admin (taux taxe, conditions paiement, devises, etc.)
- [ ] API REST pour intégrations externes (POS mobiles, etc.)
- [ ] Tests unitaires & fonctionnels
- [ ] Intégration alertes expiration en caisse (empêcher vente produits expirés)
- [ ] Dashboard avec alertes produits expirés
- [ ] Export données (CSV, Excel, PDF)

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

4. Lancer les migrations :

```bash
php artisan migrate
```

## Installation des données de démonstration

1. S'assurer que la base est migrée.
2. Exécuter le seeder principal :

```bash
php artisan db:seed --class=DatabaseSeeder
```

3. Données insérées :
   - utilisateurs : `admin@superette.test`, `caissier@superette.test`
   - catégories de produits
   - fournisseurs
   - clients
   - produits réalistes de supérette
   - ventes de test avec lignes de vente
   - mouvements de stock d’entrée/sortie/ajustement

## Commandes utiles

- Pour démarrer le serveur de développement Laravel :

```bash
php artisan serve
```

- Pour installer les dépendances Composer :

```bash
composer install
```

- Pour installer les dépendances NPM :

```bash
npm install
```

- Pour générer une clé d'application :

```bash
php artisan key:generate
```

- Pour vider le cache de configuration :

```bash
php artisan config:clear
```

## Fonctionnalités ajoutées

- Génération de ticket PDF pour chaque vente.
- Logger dédié `sales` pour tracer les actions commerciales.
- Seeders réalistes de produits, clients, ventes et mouvements de stock.
- Pages admin Blade pour gérer les ventes et les lignes de vente.

## Feuille de route proposée

1. Vérifier l’installation locale et lancer le projet.
2. Exécuter les migrations et le seeder.
3. Tester l’interface d’administration et la création de ventes.
4. Tester la génération du ticket PDF depuis la liste des ventes.
5. Tester la page de caisse : `admin/ventes/caisse`.
6. Vérifier la création automatique des lignes de vente et la mise à jour du stock.
7. Ajouter des rapports de stock et de ventes.
7. Mettre en place la gestion des stocks en temps réel sur chaque vente.
8. Ajouter des rapports de ventes, stocks bas et performance des produits.
9. Ajouter une gestion des utilisateurs/roles plus fine.
10. Ajouter des tests fonctionnels pour le POS et le ticket PDF.

