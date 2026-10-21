# Portfolio MVC

Portfolio dynamique en PHP natif, organisé en MVC, avec une administration et une API JSON.

- **Site public** (`index.php` + `public/`) : accueil, services, portfolio, à propos, contact
- **Administration** (`admin/`) : gestion des projets, compétences, technologies et messages reçus, sur le template SB Admin 2. Connexion protégée par un token JWT signé, stocké dans un cookie `httponly`
- **API** (`api/api.php`) : données en JSON, consommée par le front Angular

## Structure

```
model/        Accès aux données (un "Manager" par table) + connexion PDO + config
admin/
  controller/ Lit l'action demandée (?section=…&action=…) et appelle le manager
  view/       Génère le HTML (un "Viewer" par section)
  security/   Login, logout, création et vérification des tokens
  uploads/    Images des projets
public/       Pages et template du site public
api/          Point d'entrée JSON
divers/       Schéma SQL, script de création de l'admin, cahier des charges
```

## Installation

1. **Base de données** : importer `divers/portfolio.sql` dans une base vide.
2. **Configuration** : copier `config.example.php` en `config.php` et le remplir (accès BD, clé secrète, `base_url`, `debug`). `config.php` n'est jamais commité.
3. **Compte admin** : à la racine du projet, lancer
   ```
   php divers/create-admin.php
   ```
   Le même script sert à changer le mot de passe.
4. Ouvrir `<base_url>` pour le site et `<base_url>admin/` pour l'administration.

## API

| Requête | Réponse |
| --- | --- |
| `GET api/api.php?what=p` | tous les projets, avec leurs technologies |
| `GET api/api.php?what=p&id=3` | un projet |
| `GET api/api.php?what=p&techno=PHP` | les projets qui utilisent une technologie |
| `GET api/api.php?what=c` | les compétences |
| `GET api/api.php?what=t` | les technologies |
| `POST api/api.php` (JSON `nom`, `email`, `message`) | enregistre un message de contact |

## Technologies

PHP 8, MySQL (PDO), HTML/CSS, SB Admin 2 (Bootstrap).
