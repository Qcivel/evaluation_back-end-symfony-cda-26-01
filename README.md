# Evaluation back-end blog symfony

Application de blog

# Prérequis
- PHP 8.4 
- Composer
- Symfony CLI
- MySQL 8.0


## Installation
```bash
git clone https://github.com/Qcivel/evaluation_back-end-symfony-cda-26-01.git
cd evaluation_back-end-symfony-cda-26-01
composer install
```

## Configuration de la base
Créer un fichier `.env.local` à la racine et adapter les identifiants :
```
DATABASE_URL="mysql://UTILISATEUR:MOT_DE_PASSE@127.0.0.1:3306/blog?serverVersion=8.0.46&charset=utf8mb4"
```

Puis créer la base, les tables et les données de test :
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```
Attention : la dernière commande vide la base avant de la remplir.

## Démarrage
```bash
symfony serve
```
Ouvrir l'adresse affichée dans le terminal, puis `/article`.

## Compte administrateur
Créé par les fixtures, pour un usage local uniquement :
- E-mail : `admin@admin.com`
- Mot de passe : `123456789`

Les comptes utilisateurs se créent sur `/register`, toujours avec `ROLE_USER`.

## Fonctionnalités terminées
- Liste, détail et filtre des articles par catégorie
- Inscription, connexion, déconnexion
- Création, modification, suppression d'articles et page « Mes articles »
- Liste et ajout de catégories (administrateur)
- Composants Twig `Navbar` et `Toast`

## Tester les droits d'accès
1. Visiteur : `/article/new` redirige vers `/login`.
2. Créer un compte sur `/register`, se connecter, puis écrire un article.
3. Avec ce compte, ouvrir `/article/1/edit` (article de l'admin) : erreur 403.
4. Avec ce compte, ouvrir `/categories` : erreur 403.
5. Avec l'admin, ouvrir l'adresse `/article/ID/edit` de l'article créé à
   l'étape 2 : accès autorisé.

## Limitations
- Pas de modification ni de suppression des catégories dans l'interface

