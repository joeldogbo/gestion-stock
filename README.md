# CIDATA Stock Pro — Application de Gestion de Stock

Application web Laravel complète pour la gestion d'inventaire de l'entreprise **CIDATA**.

---

## 🚀 Fonctionnalités

| Module | Fonctionnalités |
|---|---|
| **Tableau de bord** | KPIs temps réel, alertes stock, mouvements récents, graphiques |
| **Produits** | CRUD complet, recherche, filtres, export CSV, fiche détaillée |
| **Mouvements** | Entrées / Sorties / Ajustements, historique complet, validation stock |
| **Catégories** | Gestion des catégories avec icônes et couleurs |
| **Fournisseurs** | Annuaire des partenaires, liaison aux produits |
| **Rapports** | Analyse valeur stock, top produits, export CSV/PDF |
| **Utilisateurs** | 3 rôles : Admin, Superviseur, Magasinier |
| **Sécurité** | Middleware de rôles, authentification session |

---

## 📋 Prérequis

- PHP **8.1+**
- MySQL **5.7+** ou MariaDB **10.3+**
- Composer **2.x**
- Node.js **16+** (optionnel, pour assets)

---

## ⚙️ Installation étape par étape

### 1. Cloner / extraire le projet

```bash
unzip cidata-stock.zip -d cidata-stock
cd cidata-stock
```

### 2. Installer les dépendances PHP

```bash
composer install --optimize-autoloader
```

### 3. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Editer le fichier `.env` :

```ini
APP_NAME="CIDATA Stock"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cidata_stock      # Créez cette base en MySQL
DB_USERNAME=root               # Votre utilisateur MySQL
DB_PASSWORD=votre_mot_de_passe
```

### 4. Créer la base de données MySQL

```sql
CREATE DATABASE cidata_stock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Lancer les migrations et le seeder

```bash
php artisan migrate
php artisan db:seed
```

Cela crée :
- Toutes les tables
- 5 catégories, 4 fournisseurs, 19 produits de démonstration
- 3 comptes utilisateurs

### 6. Lier le stockage (pour les images)

```bash
php artisan storage:link
```

### 7. Lancer le serveur de développement

```bash
php artisan serve
```

Accéder à : **http://localhost:8000**

---

## 👤 Comptes de démonstration

| Rôle | Email | Mot de passe | Accès |
|---|---|---|---|
| **Administrateur** | admin@cidata.ci | password | Accès total |
| **Magasinier** | magasinier@cidata.ci | password | Produits + Mouvements |
| **Superviseur** | superviseur@cidata.ci | password | Lecture + Rapports |

---

## 📁 Structure du projet

```
cidata-stock/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ProductController.php
│   │   │   ├── StockMovementController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── SupplierController.php
│   │   │   ├── ReportController.php
│   │   │   └── UserController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Models/
│       ├── User.php
│       ├── Product.php
│       ├── Category.php
│       ├── Supplier.php
│       └── StockMovement.php
├── database/
│   ├── migrations/          # 5 migrations
│   └── seeders/
│       └── DatabaseSeeder.php
├── public/
│   ├── css/app.css          # Styles complets
│   └── js/app.js            # JavaScript
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── auth/login.blade.php
│   ├── dashboard/index.blade.php
│   ├── products/            # index, create, edit, show
│   ├── movements/           # index, create
│   ├── categories/          # index, create, edit
│   ├── suppliers/           # index, create, edit
│   ├── reports/             # index
│   └── users/               # index, create, edit
└── routes/web.php
```

---

## 🔄 Réinitialiser les données de démo

```bash
php artisan migrate:fresh --seed
```

---

## 🏭 Déploiement en production

```bash
# Optimisation
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Variables d'environnement
APP_ENV=production
APP_DEBUG=false
```

---

## 📊 Base de données — Schéma

```
users          → id, name, email, password, role, is_active
categories     → id, name, icon, description, color
suppliers      → id, name, contact_name, phone, email, address, is_active
products       → id, reference*, name, category_id, supplier_id,
                 purchase_price, sale_price, current_stock, alert_threshold,
                 unit, image_path, is_active
stock_movements→ id, product_id, user_id, type(in/out/adjustment),
                 quantity, stock_before, stock_after, reason,
                 reference_doc, unit_price
```

---

## 🛠️ Technologies utilisées

- **Laravel 10/11** — Framework PHP
- **MySQL** — Base de données
- **Blade** — Moteur de templates
- **CSS custom** — Design vert CIDATA sans framework externe
- **DM Sans + DM Mono** — Typographie Google Fonts

---

## 📞 Support

Application développée pour **CIDATA** — Abidjan, Côte d'Ivoire.

---

*CIDATA Stock Pro v1.0*
