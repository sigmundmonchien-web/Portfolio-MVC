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
  api/api.php        API JSON
  assets/            CSS et images du site
  uploads/           images des projets (non versionnées)
src/
  Core/              Config, Database, View, Csrf, Throttle
  Security/          TokenProvider (JWT), Auth (cookie httponly)
  Model/             un Manager par table : requêtes SQL uniquement
  Service/           FileUploader
  Controller/        SiteController, ApiController, Admin/… (un contrôleur par section)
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
   - API : http://localhost:8000/api/api.php?what=p
5. **En ligne** : faire pointer la racine du domaine sur `public/`.

Composer est optionnel : `composer install` active son autoloader, sinon un autoloader intégré prend le relais.

## Sécurité

- Admin protégée par token JWT signé (cookie `httponly`, `SameSite=Strict`)
- Jeton CSRF sur tous les formulaires ; suppressions uniquement en POST
- 5 tentatives de connexion par 15 min et 5 messages de contact par heure, par IP
- Upload : type réel de l'image vérifié, nom de fichier aléatoire, scripts bloqués dans `uploads/`
- Mots de passe hashés (`password_hash`), données affichées échappées, requêtes préparées
- `config.php`, `src/` et `templates/` hors de la racine web

## API

| Requête | Réponse |
| --- | --- |
| `GET api/api.php?what=p` | tous les projets, avec leurs technologies |
| `GET api/api.php?what=p&id=3` | un projet |
| `GET api/api.php?what=p&techno=PHP` | les projets qui utilisent une technologie |
| `GET api/api.php?what=c` | les compétences |
| `GET api/api.php?what=t` | les technologies |
| `POST api/api.php` (JSON `nom`, `email`, `message`) | enregistre un message de contact |

Les images des projets sont servies à l'adresse `uploads/<image>`.

## Technologies

PHP 8.1+, MySQL / MariaDB (PDO), HTML/CSS, SB Admin 2 (Bootstrap 4).
