# Épreuves FSA

Bibliothèque publique d’anciens sujets d’examens de la FSA, organisés par **filière → matière → année**. La consultation, la recherche et le téléchargement sont libres, sans compte. L’administration permet de gérer les filières, les matières, leurs associations et les PDF.

Le design et les décisions du MVP sont décrits dans :

- `docs/design-mvp.md`
- `docs/implementation-plan.md`

## Prérequis

- PHP 8.3+ avec les extensions Laravel habituelles (pdo_mysql, fileinfo, mbstring, etc.)
- Composer
- MySQL ou MariaDB
- `upload_max_filesize` et `post_max_size` ≥ 21 Mo pour accepter un PDF de 20 Mo

## Installation locale

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Créer une base `epreuves_fsa` en `utf8mb4_unicode_ci`, puis renseigner `DB_*` dans `.env`.

```bash
php artisan migrate
php artisan admin:create admin@fsa.local --name=Admin
```

La commande demande le mot de passe s’il n’est pas fourni avec `--password=` (8 caractères minimum).

Pour peupler l’application avec un catalogue de démonstration :

```bash
php artisan db:seed
```

Le seeder est idempotent : il crée 10 filières (`Filière 1` à `Filière 10`, slugs `filiere-1` à `filiere-10`), 10 matières (`Matière 1` à `Matière 10`, codes `MAT1` à `MAT10`), associe chaque matière à chaque filière et génère une épreuve PDF de 2024 par association (100 fichiers). Un second passage ne duplique rien et ne recrée que les fichiers manquants.

Lancer le serveur de développement :

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

> **Windows avec `php artisan serve`** : ajoutez `--no-reload`. Sans cette option, Laravel retire les variables `TMP`/`TEMP` du processus serveur et PHP ne peut pas créer le fichier temporaire de l’upload (« unable to create a temporary file »). Les serveurs web classiques (Apache/Nginx avec PHP-FPM) ne sont pas concernés.

Bootstrap 5 est chargé par CDN dans `resources/views/layouts/app.blade.php` : aucun build Vite n’est nécessaire pour les vues du MVP.

## Configuration des épreuves

Les variables de `.env` sont lues par `config/epreuves.php` :

| Variable | Défaut | Rôle |
| --- | --- | --- |
| `EPREUVES_DISK` | `local` | Disque Laravel privé utilisé pour les PDF |
| `EPREUVES_DIRECTORY` | `epreuves` | Répertoire racine des fichiers sur ce disque |
| `EPREUVES_MAX_FILE_SIZE_KB` | `20480` | Taille maximale d’un PDF (20 Mo) |

Les fichiers sont enregistrés sous `epreuves/{annee}/{nom-aleatoire}.pdf` et ne sont jamais exposés directement sous `/storage/`. Le téléchargement passe toujours par la route nommée `epreuves.download`, qui renvoie le PDF avec son `nom_original`.

## Parcours de l’application

### Public

- `/` : liste des filières avec compteurs
- `/filieres/{slug}` : matières d’une filière
- `/filieres/{slug}/matieres/{code}` : épreuves regroupées par année, avec recherche locale insensible à la casse et aux accents
- `/telecharger/{epreuve}` : téléchargement du PDF

### Administration

- `/admin/login` : connexion (tentatives limitées)
- `/admin` : tableau de bord
- `/admin/filieres`, `/admin/matieres`, `/admin/epreuves` : CRUD complet

Une filière ou une matière qui possède encore des épreuves ne peut pas être supprimée. Les associations filière/matière sont gérées depuis la fiche matière.

## Tests et qualité

```bash
php artisan test --compact
vendor/bin/pint --dirty --format agent
```

Les tests feature couvrent l’authentification, les CRUD, les associations, le cycle de vie des PDF, le téléchargement et les pages publiques. Ils utilisent SQLite en mémoire et `Storage::fake()`.

## Sauvegardes

Pour sauvegarder l’application, exporter **la base de données** et le répertoire des PDF `storage/app/private/epreuves/` (ou le disque configuré par `EPREUVES_DISK`). Le fichier `.env` contient la clé de chiffrement et doit aussi être conservé hors du dépôt.

## Hors périmètre du MVP

Comptes étudiants, dépôt communautaire, favoris, commentaires, notifications, corrigés et compteur de téléchargements.
