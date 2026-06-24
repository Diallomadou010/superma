#!/usr/bin/env bash
# ============================================================
# Script d'installation automatique — Gestion SuperMarché
# Usage : bash install.sh
# ============================================================
set -e

GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

step() { echo -e "\n${BLUE}══ $1 ══${NC}"; }
ok()   { echo -e "${GREEN}✔  $1${NC}"; }
warn() { echo -e "${YELLOW}⚠  $1${NC}"; }
err()  { echo -e "${RED}✘  $1${NC}"; exit 1; }

echo -e "${GREEN}"
echo "  ╔══════════════════════════════════════════╗"
echo "  ║    🛒  Gestion SuperMarché — Laravel     ║"
echo "  ║         Script d'installation            ║"
echo "  ╚══════════════════════════════════════════╝"
echo -e "${NC}"

# ── 1. Vérifications préalables ────────────────────────────
step "Vérification des prérequis"

command -v php  >/dev/null 2>&1 || err "PHP n'est pas installé. Installez PHP ≥ 8.2"
command -v composer >/dev/null 2>&1 || err "Composer n'est pas installé."
ok "PHP $(php -r 'echo PHP_VERSION;') détecté"
ok "Composer $(composer --version --no-ansi | awk '{print $3}') détecté"

# ── 2. Créer le projet Laravel ─────────────────────────────
step "Création du projet Laravel"
if [ -d "supermarche_app" ]; then
    warn "Le dossier 'supermarche_app' existe déjà. Suppression et recréation…"
    rm -rf supermarche_app
fi

composer create-project laravel/laravel supermarche_app --quiet
ok "Projet Laravel créé dans ./supermarche_app"

# ── 3. Copier les fichiers du projet ───────────────────────
step "Copie des fichiers du projet"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
APP_DIR="$SCRIPT_DIR/supermarche_app"

# Modèles
cp "$SCRIPT_DIR/app/Models/"*.php "$APP_DIR/app/Models/"

# Contrôleurs
cp "$SCRIPT_DIR/app/Http/Controllers/"*.php "$APP_DIR/app/Http/Controllers/"

# Migrations
cp "$SCRIPT_DIR/database/migrations/"*.php "$APP_DIR/database/migrations/"

# Seeders
cp "$SCRIPT_DIR/database/seeders/"*.php "$APP_DIR/database/seeders/"

# Routes
cp "$SCRIPT_DIR/routes/web.php" "$APP_DIR/routes/web.php"

# Vues
mkdir -p "$APP_DIR/resources/views/"{layouts,produits,categories,fournisseurs,clients,commandes,stats}
cp -r "$SCRIPT_DIR/resources/views/"* "$APP_DIR/resources/views/"

ok "Fichiers copiés avec succès"

# ── 4. Installer les dépendances ───────────────────────────
cd "$APP_DIR"
step "Installation des dépendances Composer"
composer require barryvdh/laravel-dompdf --quiet
ok "DomPDF installé"

step "Installation de Laravel Breeze (authentification)"
composer require laravel/breeze --dev --quiet
php artisan breeze:install blade --quiet
ok "Breeze installé"

# ── 5. Configuration environnement ─────────────────────────
step "Configuration de l'environnement"
cp "$SCRIPT_DIR/.env.example" .env
php artisan key:generate --quiet
ok "Clé d'application générée"

# SQLite par défaut
touch database/database.sqlite
sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=sqlite/' .env
sed -i '/^DB_HOST/d; /^DB_PORT/d; /^DB_DATABASE/d; /^DB_USERNAME/d; /^DB_PASSWORD/d' .env
ok "Base SQLite configurée"

# ── 6. Migrations + Seeders ────────────────────────────────
step "Migrations et données de démo"
php artisan migrate --quiet
php artisan db:seed --quiet
ok "Base de données migrée et remplie"

# ── 7. Permissions storage ─────────────────────────────────
step "Permissions"
chmod -R 775 storage bootstrap/cache
ok "Permissions appliquées"

# ── 8. Nettoyage cache ─────────────────────────────────────
php artisan config:clear --quiet
php artisan view:clear --quiet
ok "Cache nettoyé"

# ── Résumé final ───────────────────────────────────────────
echo ""
echo -e "${GREEN}╔══════════════════════════════════════════════════════╗"
echo -e "║   ✅  Installation terminée avec succès !             ║"
echo -e "╠══════════════════════════════════════════════════════╣"
echo -e "║  Démarrer : cd supermarche_app && php artisan serve  ║"
echo -e "║  URL      : http://localhost:8000                    ║"
echo -e "║                                                       ║"
echo -e "║  Comptes de démo :                                    ║"
echo -e "║  📧 admin@supermarche.ci  🔑 password                ║"
echo -e "║  📧 caisse@supermarche.ci 🔑 password                ║"
echo -e "╚══════════════════════════════════════════════════════╝${NC}"
echo ""
