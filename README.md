# OMVS

Base d'une application de **gestion de missions**, construite avec **Laravel 7**. Le dépôt contient surtout la couche de données (modèles) et une première route de recherche des missions. Il n'y a pas encore d'interface : la seule vue est la page d'accueil de Laravel.

## Ce que contient le projet

- **Modèles** (`app/Models/`), générés avec Reliese depuis une base existante :
  - `Mission` : nom, dates de début et de fin, état, type, moyen de transport, couleurs d'affichage (calendrier), service en charge du traitement ;
  - les éléments liés à une mission : `Budget`, `Frai` (frais), `Equipe`, `Itineraire`, `Materiel`, `Evaluation`, `Objection`, `RapportQuotidien`, `RapportFinal`, `Imputation`, `Medium` ;
  - l'organisation : `Organisation`, `Departement`, `Personnel`, `Poste`, `Designation`, `Ville`, `Pay`, `Etat`, `Type` ;
  - les comptes : `User`, `UserType`, `Role`, et des modèles OAuth (présents dans la base d'origine).
- **Route de recherche** : `POST /whynot/missions/all` (`MissionController@getAll`), avec filtres : recherche par texte, regroupement par mois et année, journal.
- **Fabriques et seeders** pour des données d'essai : missions, frais, personnel.

## Prérequis

| Outil | Version |
|---|---|
| PHP | 7.2.5 ou plus récent (`composer.json` exige `^7.2.5`) |
| Composer | oui |
| Base de données | MySQL |

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Renseigner ensuite `.env` : nom de la base (`DB_DATABASE`), utilisateur et mot de passe MySQL (`DB_USERNAME`, `DB_PASSWORD`).

```bash
php artisan migrate
```

Attention : seules deux migrations existent (utilisateurs et tâches échouées). Les tables des missions, du personnel, des budgets, etc. n'ont pas de migration : il faut les recréer à partir de la base d'origine, qui n'est pas dans ce dépôt. Les seeders et fabriques supposent que ces tables existent.

## Lancer l'application

```bash
php artisan serve
```

Le site répond sur http://127.0.0.1:8000.

## Structure

| Dossier | Contenu |
|---|---|
| `app/Models/` | Modèles Eloquent (missions, organisation, personnel, rapports, comptes) |
| `app/Http/Controllers/` | `MissionController` (recherche des missions) |
| `routes/` | Routes web et API |
| `database/` | Migrations, fabriques et seeders |

## Licence

Laravel est distribué sous licence [MIT](https://opensource.org/licenses/MIT).
