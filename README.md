# Épreuves FSA

Bibliothèque publique d’anciens sujets d’examens de la FSA, organisés par **cycle → niveau → filière → matière → année**. La consultation, la recherche et le téléchargement sont libres, sans compte. L’administration permet de gérer les filières, les matières, leurs associations et les PDF.

Le design et les décisions du MVP sont décrits dans :

- `docs/design-mvp.md`
- `docs/implementation-plan.md`

L’ajout des niveaux Licence (L1, L2, L3) et Master (M1, M2) est décrit dans :

- `docs/design-niveaux.md`
- `docs/implementation-plan-niveaux.md`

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

Le seeder est idempotent : il crée 3 filières (`Filière A`, `Filière 2`, `Filière 3`), 3 matières (`Matière 1` à `Matière 3`, codes `MAT1` à `MAT3`), associe chaque matière à chaque filière et génère une épreuve PDF de 2024 par couple et par niveau : 9 associations × 5 niveaux (`L1`, `L2`, `L3`, `M1`, `M2`) = **45 fichiers**. Un second passage ne duplique rien et ne recrée que les fichiers manquants.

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

- `/` : uniquement les chevrons « Licences » et « Masters » révélant les niveaux ; aucune filière affichée
- `/?niveau=L1` : filières filtrées sur le niveau choisi (`L1`, `L2`, `L3`, `M1`, `M2`) et lien « Changer de niveau »
- `/filieres/{slug}` : matières d’une filière, filtrables avec `?niveau=…`
- `/filieres/{slug}/matieres/{code}` : épreuves du niveau demandé regroupées par année, avec recherche locale insensible à la casse et aux accents
- `/telecharger/{epreuve}` : téléchargement du PDF

Le paramètre `niveau` est propagé dans le fil d’Ariane et les liens du parcours. Une valeur inconnue renvoie une erreur 404.

### Administration

- `/admin/login` : connexion (tentatives limitées)
- `/admin` : tableau de bord avec cartes « Licences » et « Masters » et liens vers les épreuves filtrées par niveau
- `/admin/filieres`, `/admin/matieres`, `/admin/epreuves` : CRUD complet

Chaque épreuve porte un niveau obligatoire, choisi dans une liste fixe ; la liste des épreuves peut être filtrée par niveau. La liste des filières affiche les cinq niveaux avec le nombre d’épreuves correspondant. Une filière ou une matière qui possède encore des épreuves ne peut pas être supprimée. Les associations filière/matière sont gérées depuis la fiche matière.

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
