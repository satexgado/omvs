# OMVS

Application de **gestion de missions** : une API **Laravel 7** et une interface **Angular 7**. Elle sert à préparer, suivre et archiver des missions (équipes, itinéraires, matériel, personnel, rapports).

> Projet d'apprentissage, non maintenu. Laravel 7 et Angular 7 ne reçoivent plus de correctifs de sécurité : ne pas l'exposer tel quel sur Internet.

## Contenu du dépôt

| Dossier | Rôle |
|---|---|
| `back-end/omvs` | API Laravel 7 (PHP ≥ 7.2.5) : 33 contrôleurs, 75 routes d'API, entités, dépôts (`Repositories`), envoi de courriels |
| `front-end` | Interface Angular 7.2 (Angular CLI 7.3) |

Côté interface, les écrans sont regroupés en modules : compte, accueil, cartes, matériel, missions, ressources humaines, paramètres et utilisateurs. Les services Angular correspondent aux ressources de l'API : missions, équipes, équipements, itinéraires, personnel, rapports quotidiens et finaux, évaluations, imputations, notes, objections, archives, pays et villes.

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

## Limites connues

- **Base de données incomplète** : le dépôt ne contient que 2 migrations. Les tables des missions, équipes, personnel, etc. ne sont pas décrites ici, car l'export SQL d'origine n'est pas publié (il contient des données). Il faut recréer le schéma à partir des entités de `back-end/omvs/app/Entities`.
- L'interface Angular porte encore le nom « Senepharma » dans son `package.json` : elle vient d'un projet voisin et a été adaptée.
- Aucun jeu de données de démonstration.

## Sécurité

Aucun identifiant n'est versionné : `.env`, l'export SQL, les archives et les dossiers `vendor` et `node_modules` sont exclus. Le fichier `.env.example` ne contient que des valeurs vides ou génériques.
