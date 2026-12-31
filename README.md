# Boutique bio

Application web de vente de produits bio de la ferme.

## Fonctionnalités
- Catalogue avec recherche et filtres
- Inscription et connexion
- Panier et commandes
- Paiement simulé (carte, virement, livraison)
- Avis clients
- API REST des produits (consultation, ajout, modification, suppression)
- Page administrateur `/admin` (commandes, livraisons, fermes, produits)

## Technologies
PHP, Laravel, MySQL, Bootstrap, JavaScript, Git, Jenkins

## Installation
1. `composer install`
2. Copier `.env.example` en `.env`
3. `php artisan key:generate`
4. Créer la base `ecommerce_bio`
5. `php artisan migrate --seed`
6. `php artisan serve`

## Administrateur
Créer un compte sur le site, puis mettre son email dans `ADMIN_EMAIL` du fichier `.env`.