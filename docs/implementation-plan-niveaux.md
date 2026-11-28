# Plan d'implémentation — Niveaux L1/L2/L3 et M1/M2

Référence : `docs/design-niveaux.md` (design validé le 28 novembre 2026).

## État initial

- Laravel 13.17, PHP 8.4, MySQL local `epreuves_fsa`, tests SQLite en mémoire.
- Catalogue local : 3 filières, 3 matières, 9 associations, 9 épreuves (toutes `demo-*`).
- 36 tests verts, Pint OK, dépôt synchronisé sur `origin/master`.
- Routes publiques : `/`, `/filieres/{filiere:slug}`, `/filieres/{filiere:slug}/matieres/{matiere:code}`, `/telecharger/{epreuve}`.

## Phases

### Phase 1 — Enum et migration
- Créer `app/Enums/Niveau.php` (`L1`, `L2`, `L3`, `M1`, `M2`) avec `cycle()`, `libelle()`, `options()`.
- Créer la migration `add_niveau_to_epreuves_table` : `string('niveau', 2)->default('L1')` et index composite `(filiere_matiere_id, niveau)`.
- Ajouter le cast et le scope `pourNiveau()` sur `Epreuve`.
- Livrable : `php artisan migrate` OK sur la base locale ; les 9 lignes existantes sont en `L1`.

### Phase 2 — Seeder de démonstration
- Adapter `DemoSeeder` pour boucler sur les 5 niveaux et les 9 associations.
- Idempotence sur `association + niveau + année`, titre stable.
- Noms de fichiers `demo-{niveau}-f{n}-m{n}.pdf` pour les niveaux ajoutés ; conserver les fichiers L1 existants.
- Livrable : 45 épreuves en base, 45 PDF présents sur le disque privé.

### Phase 3 — Interface publique
- `HomeController` : validation de `?niveau=`, aucune filière sans niveau, filtrage des filières et compteurs associés après choix ; gestion du niveau invalide (404).
- `home.blade.php` : deux panneaux avec chevrons Bootstrap et liens vers `?niveau=` quand aucun niveau n'est choisi ; après choix, uniquement les filières du niveau avec lien « Changer de niveau ».
- `FiliereController@show` et `MatiereController@show` : propagation du niveau, masquage des matières vides, badge dans le fil d'Ariane et sur les cartes.
- Livrable : parcours `Licences → L1 → Filière A → Matière 1 → épreuves` fonctionnel, sans nouvelle route.

### Phase 4 — Administration
- `StoreEpreuveRequest` / `UpdateEpreuveRequest` : règle `Rule::enum(Niveau::class)` et messages français.
- Formulaires create/edit : `<select name="niveau">` via `Niveau::options()`.
- `EpreuveController` : persistance et filtre `?niveau=` avec `withQueryString()`.
- Vue liste : filtre et badge niveau.
- Livrable : création, édition et filtrage d'épreuves par niveau côté admin.

### Phase 5 — Tests et recette
- Ajouter/adapter les tests : enum, modèle, seeder 45 épreuves, public filtré, 404, admin, non-régression.
- Recette navigateur : chevrons Licences/Masters, parcours L1 et M1, recherche locale, mobile.
- `php artisan test --compact` et `vendor/bin/pint --dirty --format agent`.
- Mise à jour du README (catalogue 45 épreuves, niveaux).
- Livrable : suite verte, Pint OK, commit et push sur `origin/master`.

## Contraintes de mise en œuvre

- Ne pas créer de page ni de route dédiée aux niveaux.
- Ne pas créer de table `niveaux` ni de CRUD associé.
- Conserver le paramètre resource forcé à `epreuve` dans les routes admin.
- Conserver le chargement explicite des relations (`preventLazyLoading` actif hors production).
- Conserver le stockage privé des PDF et l'interdiction d'accès direct `/storage/`.
- Sous Windows, le serveur de recette reste lancé avec `--no-reload`.
