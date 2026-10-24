# Portfolio MVC

API et administration de mon portfolio, en PHP natif organisé en MVC.

- **Site public** : accueil, à propos, services, portfolio, contact
- **Administration** : gestion des projets, compétences, technologies et messages reçus (template SB Admin 2)
- **API JSON** : données consommées par les fronts [Portfolio-React](https://github.com/sigmundmonchien-web/Portfolio-React) et [Portfolio-Angular](https://github.com/sigmundmonchien-web/Portfolio-Angular)

## Structure

```
bootstrap.php        autoload + chargement de config.php + fonctions e() et url()
config.example.php   modèle de configuration (config.php n'est jamais commité)
bin/                 create-admin.php : crée l'admin / change son mot de passe
database/            schema.sql (nouvelle base) + migrations/
public/              ← SEULE racine web
  index.php          site public (?page=…)
  admin/             index.php (routeur protégé), login.php, logout.php, sb-admin-2/
  api/v1/            API JSON (index.php + .htaccess)
  api/api.php        ancienne API, dépréciée
  assets/            CSS et images du site
  uploads/           images des projets (non versionnées)
src/
  Core/              Config, Database, View, Csrf, Throttle
  Security/          TokenProvider (JWT), Auth (cookie httponly)
  Model/             un Manager par table : requêtes SQL uniquement
  Service/           FileUploader
  Http/              JsonResponse, Cors
  Controller/        SiteController, Api/V1Controller, Admin/… (un contrôleur par section)
templates/           site/… et admin/… : HTML uniquement, données échappées avec e()
```

Chaque requête suit le même chemin : **point d'entrée** (`public/…`) → **contrôleur** (lit la demande, valide) → **manager** (SQL) → **template** (affichage).

## Conventions

- **Code en anglais** (classes, méthodes, variables), **données en français** (tables, colonnes, textes affichés).
- Toutes les tables sont **préfixées `portfolio_`** : la base peut être partagée avec d'autres projets sans collision.
- Classes en `PascalCase`, une classe par fichier, rangée selon son namespace (`App\Model\ProjectManager` → `src/Model/ProjectManager.php`).

## Installation

1. **Base de données** : importer `database/schema.sql` dans une base vide.
   Base créée avant octobre 2026 (tables sans préfixe) : exécuter une fois `database/migrations/2026-10-prefixe-tables.sql`.
2. **Configuration** : copier `config.example.php` en `config.php` et le remplir.
3. **Compte admin** : `php bin/create-admin.php`
4. **Lancer en local** : `php -S localhost:8000 -t public`
   - site : http://localhost:8000
   - admin : http://localhost:8000/admin/
   - API : http://localhost:8000/api/v1/projects
5. **En ligne** : faire pointer la racine du domaine sur `public/` (Apache : `mod_rewrite` et `AllowOverride All` pour l'API), et renseigner `public_url` et `cors_origins` dans `config.php`.

Composer est optionnel : `composer install` active son autoloader, sinon un autoloader intégré prend le relais.

## Sécurité

- Admin protégée par token JWT signé (cookie `httponly`, `SameSite=Strict`)
- Jeton CSRF sur tous les formulaires ; suppressions uniquement en POST
- 5 tentatives de connexion par 15 min et 5 messages de contact par heure, par IP
- Upload : type réel de l'image vérifié, nom de fichier aléatoire, scripts bloqués dans `uploads/`
- Mots de passe hashés (`password_hash`), données affichées échappées, requêtes préparées
- `config.php`, `src/` et `templates/` hors de la racine web
- API : seuls les sites listés dans `cors_origins` peuvent l'appeler depuis un navigateur

## API v1

Adresse de base : `/api/v1`. Toutes les réponses sont en JSON.

| Requête | Succès | Erreurs possibles |
| --- | --- | --- |
| `GET /projects` | 200, liste des projets | |
| `GET /projects?technology=PHP` | 200, projets qui utilisent cette technologie (liste vide si aucun) | 400 |
| `GET /projects/{id}` | 200, un projet | 404 |
| `GET /competences` | 200, compétences avec leurs technologies | |
| `GET /technologies` | 200, technologies | |
| `POST /messages` | 201, message enregistré | 400, 415, 422, 429 |

### Format des réponses

Succès :

```json
{
  "data": {
    "id": 1,
    "titre": "Portfolio Nocturne",
    "description": "Refonte du portfolio en React",
    "date": "2026-10-01",
    "image": "3f9a….png",
    "image_url": "https://exemple.be/uploads/3f9a….png",
    "technologies": [{ "id": 2, "nom": "React" }]
  }
}
```

Erreur :

```json
{
  "error": {
    "status": 422,
    "message": "Le message contient des erreurs.",
    "details": ["L'adresse email n'est pas valide."]
  }
}
```

| Code | Signification |
| --- | --- |
| 400 | requête mal formée (JSON invalide, paramètre incorrect) |
| 404 | adresse ou projet introuvable |
| 405 | méthode non autorisée (l'en-tête `Allow` liste les méthodes acceptées) |
| 415 | `POST` qui n'est pas en JSON |
| 422 | données invalides (`details` liste les problèmes) |
| 429 | trop de messages : 5 par heure et par IP (en-tête `Retry-After` en secondes) |
| 500 | erreur interne |

### Envoyer un message

```js
const response = await fetch(`${API_URL}/messages`, {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ nom, email, message }),
})
const body = await response.json()
if (!response.ok) console.log(body.error.message, body.error.details)
```

### Ancienne API

`api/api.php?what=…` reste disponible pour les fronts qui l'utilisent encore, mais elle est **dépréciée** (en-tête `Deprecation: true`) et sera supprimée une fois le front React passé à la v1.

## Technologies

PHP 8.1+, MySQL / MariaDB (PDO), HTML/CSS, SB Admin 2 (Bootstrap 4).
