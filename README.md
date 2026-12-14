# ATL Shop — Site e-commerce de la Librairie ATL

Boutique en ligne Laravel 13 / MySQL de la librairie ATL : catalogue, panier, commande avec livraison ou retrait en boutique, comptes clients et back-office.

## Fonctionnalités

**Boutique (clients)**
- Accueil : coups de cœur, meilleures ventes, nouveautés, rayons.
- Catalogue par catégorie, recherche (titre, auteur, ISBN), tri par prix / titre, filtre « disponibles ».
- Fiche produit : disponibilité (« En stock », « Plus que N », « Rupture »), prix barré, articles du même rayon.
- Panier en session (quantités plafonnées au stock).
- Commande : livraison à domicile (frais fixes, 1 000 FCFA par défaut) ou retrait gratuit en boutique, paiement à la réception.
- Compte client : inscription, connexion, mot de passe oublié, historique et suivi des commandes, annulation tant que la commande est « En attente », profil.
- Pages À propos, Contact (téléphone, WhatsApp, e-mail), Conditions de vente.

**Administration (`/admin`)**
- Tableau de bord : commandes du jour, en attente, CA du mois, clients, ruptures.
- Commandes : filtres, détail, changement de statut (en attente → confirmée → expédiée → livrée, ou annulée), appel / WhatsApp au client.
- Produits : création, modification, prix barré, stock, image (URL), mise en avant, publication.
- Catégories (ordre d'affichage) et liste des clients.

Règles : les prix sont relus en base à la validation et figés dans la commande ; le stock est réservé dans une transaction (verrou de ligne) et restitué si la commande est annulée.

## Installation locale

Prérequis : PHP 8.3+, Composer, MySQL 8 (ou MariaDB 10.6+), Node.js 20+ (seulement pour recompiler le CSS).

```bash
git clone https://github.com/yvesroland-yrn/atl-ecommerce.git
cd atl-ecommerce
composer install
cp .env.example .env
php artisan key:generate
```

```sql
CREATE DATABASE atl_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate --seed
php artisan serve
```

Comptes de démonstration (mot de passe `password`) : client `client@atl.test`, administrateur `admin@atl.test`.

Paramètres de la boutique dans `.env` : `SHOP_SHIPPING_FEE`, `SHOP_PHONE`, `SHOP_WHATSAPP`, `SHOP_EMAIL`, `SHOP_ADDRESS`, `SHOP_HOURS`.
Les e-mails (mot de passe oublié) partent dans `storage/logs` tant que `MAIL_MAILER=log` ; configurez un SMTP pour la production.

Tests : `php artisan test`. CSS/JS déjà compilés dans `public/build` (`npm install && npm run build` pour les modifier).

## Déploiement de la démo sur Vercel

Identique à ATL Stock, avec la base `atl_shop` :

1. Base MySQL externe (ex. [Aiven for MySQL](https://aiven.io/mysql) gratuit, ou [TiDB Cloud](https://tidbcloud.com)) avec une base `atl_shop`.
2. Depuis votre poste : `DB_HOST=... DB_PORT=... DB_DATABASE=atl_shop DB_USERNAME=... DB_PASSWORD=... php artisan migrate --seed --force`.
3. [vercel.com/new](https://vercel.com/new) → importer `atl-ecommerce` (Framework : **Other**).
4. Variables d'environnement : `APP_KEY`, `APP_URL`, `APP_DEMO=true`, `DB_HOST`, `DB_PORT`, `DB_DATABASE=atl_shop`, `DB_USERNAME`, `DB_PASSWORD`, `MYSQL_ATTR_SSL_CA=/etc/pki/tls/certs/ca-bundle.crt`, `DB_SSL_VERIFY` (`false` pour Aiven, `true` pour TiDB).
5. Redéployer.

Sur Vercel il n'y a pas de disque persistant : les images produits sont donc des URL, les sessions sont en cookie chiffré.
