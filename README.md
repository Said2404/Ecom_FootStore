# FOOT STORE

Application e-commerce developpee avec Symfony autour de la vente d'equipements de football.

![FOOT STORE Homepage](./public/uploads/README.png)

## Contexte

Ce projet a ete realise dans le cadre d'un exercice individuel de creation d'un site e-commerce avec PHP et Symfony.

L'objectif etait de concevoir une boutique complete avec gestion des produits, utilisateurs, commandes, panier dynamique, backoffice administrateur et fonctionnalites Symfony UX.

## Ce que j'ai realise

- mise en place d'un catalogue produits avec categories, images, stock et statuts;
- creation d'un espace d'administration pour gerer produits, utilisateurs et commandes;
- systeme d'authentification avec roles administrateur / client;
- panier dynamique avec mise a jour sans rechargement complet de la page;
- page de recherche dynamique avec Symfony UX;
- formulaire dynamique pour la gestion de cartes bancaires factices;
- tableau de bord administrateur avec indicateurs sur les produits et les commandes;
- gestion des fixtures pour disposer d'un jeu de donnees de demonstration;
- traduction de l'interface en francais et en anglais.

## Stack technique

- PHP 8.2 ou plus recent
- Symfony
- Composer
- Node.js + npm
- Docker Desktop
- MySQL
- Stimulus / Symfony UX

## Installation locale

Le projet tourne en local apres installation des dependances, demarrage de Docker, creation du schema Doctrine et chargement des fixtures.

Note importante:
- les migrations presentes dans `migrations/` ne se rejouent pas correctement sur une base vide;
- pour une installation locale propre, utiliser `doctrine:schema:create` plutot que `doctrine:migrations:migrate`.

### 1. Aller dans le projet

```bash
cd FOOT_Store-main
```

### 2. Creer les fichiers d'environnement locaux

Le depot fournit uniquement des exemples. Creer vos fichiers locaux a partir de ceux-ci:

```bash
copy .env.example .env
copy .env.test.example .env.test
```

Puis adapter si besoin les valeurs locales comme `DATABASE_URL`.

### 3. Installer les dependances PHP

```bash
composer install
```

### 4. Installer les dependances front

Sous Windows PowerShell, si `npm` est bloque par la policy, utiliser `npm.cmd`:

```bash
npm.cmd install
npm.cmd run dev
```

### 5. Verifier la connexion MySQL PHP

Verifier que `pdo_mysql` est bien active:

```bash
php -m
```

Si besoin, decommenter cette ligne dans `C:\Users\aitba\php\php.ini`:

```ini
extension=pdo_mysql
```

## Base de donnees

### 6. Demarrer les services Docker

```bash
docker compose up -d
```

Services utiles:
- MySQL: `127.0.0.1:3306`
- Mailpit SMTP: `127.0.0.1:54541`
- Mailpit web: `http://127.0.0.1:54542`

### 7. Creer la base et le schema

```bash
php bin/console doctrine:database:create
php bin/console doctrine:schema:create
```

### 8. Charger les fixtures

```bash
php bin/console doctrine:fixtures:load --no-interaction
```

## Lancer le site

Option 1:

```bash
symfony serve --no-tls
```

Option 2 si le serveur Symfony local pose probleme:

```bash
php -S 127.0.0.1:8000 -t public public/index.php
```

Acces:
- `http://127.0.0.1:8000`
- `http://localhost:8000`

## Fonctionnalites

- Catalogue produits
- Panier dynamique
- Authentification utilisateur + admin
- Backoffice admin
- Dashboard
- Traduction FR / EN
- Gestion des cartes bancaires
- Recherche

## Avant publication sur GitHub

Avant un `git push`, verifier ces points:

- ne jamais versionner `.env`, `.env.dev`, `.env.test`, `.env.local` ou `.env.*.local` avec de vraies valeurs;
- versionner uniquement des fichiers d'exemple comme `.env.example` et `.env.test.example`;
- ne pas pousser les fichiers generes localement comme `node_modules/`, `vendor/`, `var/`, `public/build/` ou `static-export/`;
- ne pas pousser les scripts de debug temporaires comme `debug_orders.php`;
- laisser dans `compose.yaml` uniquement des valeurs de developpement generiques, jamais des identifiants reels;
- si la base locale contient de vraies donnees, ne pas les exporter dans le projet; preferer des fixtures de test anonymes.

## Commandes utiles

```bash
php bin/console about
php bin/console debug:router
php bin/console doctrine:schema:validate
php bin/console doctrine:fixtures:load --no-interaction
docker compose ps
```
