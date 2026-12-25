# OMVS

Application de **gestion de missions** : une API **Laravel 7** et une interface **Angular 7**. Elle sert à préparer, suivre et archiver des missions (équipes, itinéraires, matériel, personnel, rapports).

> Application développée pour un client. Laravel 7 et Angular 7 ne reçoivent plus de correctifs de sécurité : ne pas l'exposer tel quel sur Internet.

## Contenu du dépôt

| Dossier | Rôle |
|---|---|
| `back-end/omvs` | API Laravel 7 (PHP ≥ 7.2.5) : 33 contrôleurs, 75 routes d'API, entités, dépôts (`Repositories`), envoi de courriels |
| `front-end` | Interface Angular 7.2 (Angular CLI 7.3) |

Côté interface, les écrans sont regroupés en modules : compte, accueil, cartes, matériel, missions, ressources humaines, paramètres et utilisateurs. Les services Angular correspondent aux ressources de l'API : missions, équipes, équipements, itinéraires, personnel, rapports quotidiens et finaux, évaluations, imputations, notes, objections, archives, pays et villes.

## Aperçu

Captures réalisées sur une base de démonstration aux données **entièrement fictives** (missions, personnel, matériel). Les noms, lieux et montants sont inventés.

| Connexion | Liste des missions |
|---|---|
| ![Connexion](docs/screenshots/01-connexion.png) | ![Missions](docs/screenshots/02-missions.png) |

| Calendrier | Détail d'une mission |
|---|---|
| ![Calendrier](docs/screenshots/03-calendrier.png) | ![Détail](docs/screenshots/04-details-mission.png) |

| Circuit de validation | Personnel |
|---|---|
| ![Validation](docs/screenshots/05-validation-mission.png) | ![Personnel](docs/screenshots/09-personnel.png) |

| Stock de matériel | Tableau de bord |
|---|---|
| ![Matériel](docs/screenshots/12-materiel.png) | ![Tableau de bord](docs/screenshots/15-tableau-de-bord.png) |

Autres écrans : [types de mission](docs/screenshots/06-types-de-mission.png), [évaluations](docs/screenshots/07-evaluations.png), [archives](docs/screenshots/08-archives.png), [départements](docs/screenshots/10-departements.png), [postes](docs/screenshots/11-postes.png), [pays](docs/screenshots/13-pays.png), [villes](docs/screenshots/14-villes.png), [configuration](docs/screenshots/16-configuration.png).

## Installation

### API

```powershell
cd back-end\omvs
composer install
copy .env.example .env
php artisan key:generate
```

Renseigner la base de données dans `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), puis :

```powershell
php artisan migrate
php artisan serve
```

L'API écoute alors sur `http://127.0.0.1:8000/api/`.

### Interface

```powershell
cd front-end
npm install
npm start
```

L'adresse de l'API est fixée dans `front-end/src/app/services/server.ts` (par défaut `http://127.0.0.1:8000`).

## Sécurité

Aucun identifiant n'est versionné : `.env`, l'export SQL, les archives et les dossiers `vendor` et `node_modules` sont exclus. Le fichier `.env.example` ne contient que des valeurs vides ou génériques.
