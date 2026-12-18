# Flight PHP + SQLite

Squelette de départ pour une application PHP utilisant Flight et SQLite.

## Prérequis

- PHP 8.1 ou supérieur
- Composer
- Extensions PHP `pdo` et `pdo_sqlite`

## Installation et démarrage

```bash
composer install
composer serve
```

L'application est accessible sur <http://127.0.0.1:8000>.

- `GET /` retourne un statut de bienvenue en JSON.
- `GET /health` vérifie l'application et la connexion SQLite.

La base persistante est créée automatiquement dans `var/app.sqlite` au premier démarrage. Pour utiliser un autre chemin, définir la variable d'environnement `DB_PATH`.
