# CryptoPredictfoliofolio

> Plateforme web de gestion de portefeuille et de prédiction de cryptomonnaies, avec classement des utilisateurs et dashboard interactif.

---

[![PHP](https://img.shields.io/badge/PHP-%3E=8.0-blue.svg)](https://www.php.net/)


## Table des matières

- [CryptoPredictfoliofolio](#cryptopredictfoliofolio)
  - [Table des matières](#table-des-matières)
  - [Présentation](#présentation)
  - [Prérequis](#prérequis)
  - [Installation](#installation)
  - [Configuration](#configuration)
  - [Usage](#usage)
  - [Architecture \& Design](#architecture--design)
  - [Sécurité](#sécurité)
  - [Auteurs](#auteurs)

---

## Présentation

CryptoPredictfolio est une application PHP permettant :
- La gestion de portefeuilles crypto (trades, historique, stats)
- La prédiction de prix via analyse EMA/Bollinger
- Un classement ROI/profit des utilisateurs
- Un dashboard interactif (admin & user)
- Import/export de données JSON
- Authentification, gestion des comptes, avatars

## Prérequis

| Outil         | Version recommandée |
|---------------|--------------------|
| PHP           | >= 8.0             |
| Composer      | >= 2.0             |
| PostgreSQL    | >= 13              |
| Navigateur    | Moderne            |

## Installation

```bash
# 1. Cloner le dépôt
git clone https://github.com/roro627/CryptoPredictfolio
cd CryptoPredictfolio

# 2. Installer les dépendances PHP
composer install

# 3. Configurer la base de données
# Modifier config/database.php avec vos identifiants PostgreSQL

# 4. Importer le schéma SQL
psql -h <host> -U <user> -d <db> -f script.sql

# 5. Lancer le serveur local
php -S localhost:8000 -t public
```

## Configuration

| Variable/Fichier         | Description                                 | Exemple/Default           |
|--------------------------|---------------------------------------------|---------------------------|
| config/database.php      | Connexion à la base PostgreSQL              | host, port, user, pass    |
| import_data_test.json    | Données d’import pour tests/admin           | users, trades, cryptos    |
| public/uploads/avatars/  | Dossier avatars utilisateurs                | default.png, *.png/*.jpg  |

## Usage

- Accès web : http://localhost:8000
- Authentification : /login, /register, /forgot-password
- Dashboard utilisateur : /users/dashboard
- Dashboard admin : /admin/dashboard
- Gestion des trades : /users/trades, /users/trades/add, /users/trades/edit/{id}
- Liste cryptos : /users/crypto, /users/crypto/detail
- Classements : /users/rankings
- Import JSON : /admin/import

## Architecture & Design

- **MVC custom** : src/Controllers, src/Models, src/Views
- **Routing** : src/Core/Router.php + src/Core/routes.php
- **Middleware** : src/Core/AdminMiddleware.php, src/Core/UserMiddleware.php
- **Base de données** : PostgreSQL, accès via PDO (src/Core/Database.php)
- **Prédiction** : src/Utils/PredictionCrypto.php (EMA, Bollinger)
- **Classement** : src/Models/Ranking.php, script.sql (user_roi_ranking, user_profit_ranking)
- **Import/Export** : src/Controllers/ImportController.php, import_data_test.json
- **UI** : TailwindCSS, ApexCharts, FontAwesome

## Sécurité

- Gestion des sessions et des rôles (admin/user)
- Protection des routes sensibles par middleware
- Les mots de passe sont stockés hashés

## Auteurs

- LAMBERT Romain
- KARAMI Anir