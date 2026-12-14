# ATL — Projets & matériel (site e-commerce)

Site vitrine et boutique d'ATL : catalogue de matériel (informatique, réseau, solaire, électricité,
sécurité, outillage), réalisations de l'entreprise, demandes de devis et commandes avec paiement
à la livraison. Laravel 13, MySQL, Tailwind (compilé dans `public/build`), montants en FCFA.

## Fonctionnalités
- **Catalogue** : catégories, recherche (nom, marque, référence), tri, fiche produit avec
  caractéristiques techniques, garantie et bouton « Demander un devis ».
- **Réalisations** : vitrine des projets réalisés (secteur, client, lieu, date), filtre par secteur.
- **Devis** : formulaire public (prérempli depuis un produit ou une réalisation), anti-spam,
  numéro `DEV-AAAAMMJJ-0001`, suivi des statuts dans l'administration.
- **Commandes** : panier, compte client, livraison ou retrait, paiement à la livraison.
- **Administration** (`/admin`) : tableau de bord, commandes, devis, produits, réalisations,
  catégories, clients.

## Installation (MySQL)
```bash
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
# Renseigner DB_DATABASE=atl_shop, DB_USERNAME, DB_PASSWORD dans .env
php artisan migrate --seed
php artisan serve
```
Comptes de démonstration (mot de passe `password`) : `admin@atl.test`, `client@atl.test`.

## Tests
```bash
php artisan test
```

## Démo sur Vercel
`vercel.json` utilise le runtime `vercel-php`. Par défaut la démo tourne sur une base SQLite
embarquée (`database/demo.sqlite`, copiée dans `/tmp` au démarrage : les modifications sont
temporaires). La clé `APP_KEY` est générée aléatoirement à chaque build.

Pour une base MySQL persistante (ex. TiDB Cloud, gratuit), définir sur Vercel :
`DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT=4000`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`,
`MYSQL_ATTR_SSL_CA=/etc/pki/tls/certs/ca-bundle.crt`, puis lancer les migrations depuis un poste.

Pour regénérer la base de démo :
`touch database/demo.sqlite && DB_CONNECTION=sqlite DB_DATABASE=$PWD/database/demo.sqlite php artisan migrate:fresh --seed`
