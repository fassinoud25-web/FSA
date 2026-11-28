# Conception validée — Niveaux L1/L2/L3 et M1/M2

Statut : design validé lors d'une session de brainstorming — 28 novembre 2026.
Référence : `docs/design-mvp.md` (design initial) et `Cahier_des_charges_Epreuves_FSA.pdf`.

## 1. Résumé de compréhension

1. On ajoute un **niveau obligatoire** à chaque épreuve : `L1`, `L2`, `L3` (cycle **Licence**) et `M1`, `M2` (cycle **Master**).
2. Le cycle est **déduit du niveau** ; les valeurs sont fixes dans le code (enum PHP), sans table ni CRUD supplémentaire.
3. **Aucune page dédiée aux niveaux** : l'accueil affiche uniquement deux blocs « Licences » et « Masters » avec un **chevron** qui révèle les niveaux ; aucune filière n'est visible à cette étape.
4. Choisir un niveau remplace le sélecteur par les filières de ce niveau et filtre le parcours : **niveau → filière → matière → épreuves regroupées par année**.
5. Les filières et matières restent **globales et partagées** entre les niveaux (3 chacune actuellement) ; chaque niveau contient les 9 couples, soit **45 épreuves de démonstration**.
6. L'administration dispose d'un champ niveau obligatoire sur les épreuves et d'un filtre par niveau dans la liste.
7. Contraintes inchangées : petit volume (~50–200 PDF), recherche JavaScript locale, PDF sur disque privé, admin authentifié, aucun SLA.

## 2. Hypothèses

- Colonne `niveau` en `string(2)` sur `epreuves`, avec valeur par défaut `L1` et index composite `(filiere_matiere_id, niveau)`.
- Aucune contrainte `CHECK` en base : le cast Eloquent vers l'enum et la validation `Rule::enum()` garantissent les valeurs autorisées ; cela reste portable entre SQLite (tests) et MariaDB/MySQL (local).
- Le filtre niveau circule par la **query string** `?niveau=L1` sur les routes existantes, sans nouvelle route et sans duplication de pages.
- Une valeur `niveau` invalide côté public renvoie **404** ; côté administration elle est ignorée (liste complète).
- Sans paramètre `niveau`, le comportement actuel est conservé (toutes les épreuves) : les liens existants ne cassent pas.
- Le niveau est affiché sur les cartes d'épreuves, dans le fil d'Ariane et dans la liste d'administration.
- Les 9 épreuves actuelles passent en `L1` et conservent leur nom de fichier ; les 36 autres suivent `demo-{niveau}-f{n}-m{n}.pdf`.

## 3. Décisions

| # | Décision | Alternatives écartées | Raison |
|---|---|---|---|
| D20 | Le niveau est porté par l'épreuve | Niveau sur filière, sur matière, ou remplacement des filières | Le même couple filière/matière doit pouvoir avoir une épreuve à chaque niveau. |
| D21 | Enum fixe `Niveau` (L1, L2, L3, M1, M2) | Table `niveaux`, tables `cycles` + `niveaux` | Valeurs stables et connues ; aucun CRUD superflu (YAGNI). |
| D22 | Pas de page niveau : chevrons sur l'accueil + filtre `?niveau=` | Page dédiée par niveau, routes `/licences/l1/...` | Correspond à la demande explicite et évite la duplication des pages publiques. |
| D23 | 3 filières et 3 matières globales partagées par les 5 niveaux (45 épreuves) | 15 filières et 15 matières propres à chaque niveau | L'utilisateur a confirmé que ce sont les mêmes entités pour tous les niveaux. |
| D24 | Idempotence du seeder sur `association + niveau + année` | Idempotence sur le seul titre | Évite les doublons entre niveaux et reste stable même si le nom affiché d'une filière change. |
| D25 | Parcours public `niveau → filière → matière`, filtre propagé dans les liens | Vue globale toutes épreuves, page niveau intermédiaire | Parcours choisi par l'utilisateur, sans écran supplémentaire. |
| D26 | Administration : `<select>` niveau + filtre de liste, pas de CRUD niveau | Gestion administrable des cycles/niveaux | Cohérent avec D21 et avec la taille du catalogue. |
| D27 | Accueil limité à « Licences » et « Masters » ; filières affichées seulement après choix d'un niveau | Afficher chevrons et filières ensemble | L'utilisateur veut un parcours en deux étapes, sans filière visible avant la sélection. |

## 4. Design final

### 4.1 Données

- `app/Enums/Niveau.php` : enum string avec `L1`, `L2`, `L3`, `M1`, `M2` ; `cycle(): string` (`licence`/`master`), `libelle(): string`, `options(): array` pour les selects.
- Migration `add_niveau_to_epreuves_table` : colonne `niveau` (`string(2)`, défaut `L1`) et index `(filiere_matiere_id, niveau)`.
- `Epreuve` : cast `niveau => Niveau::class`, scope `pourNiveau(Niveau $niveau)`, suppression du PDF inchangée dans `deleting`.
- `DemoSeeder` : 5 niveaux × 9 associations = 45 épreuves, titre stable, fichiers `demo-{niveau}-f{n}-m{n}.pdf` pour les niveaux ajoutés.
- Aucune nouvelle table, aucun modèle ni contrôleur pour les niveaux.

### 4.2 Interface publique

- Accueil sans niveau : uniquement deux panneaux « Licences » et « Masters » avec chevron Bootstrap (`collapse`) ; les niveaux sont des liens `route('home', ['niveau' => 'L1'])` ; aucune requête ni carte de filière.
- `HomeController@index` valide `?niveau=` via `Niveau::tryFrom()` (invalide → 404). Avec un niveau actif : le sélecteur est remplacé par les filières ayant des épreuves à ce niveau, compteurs recalculés, badge du niveau et lien « Changer de niveau ».
- `FiliereController@show` et `MatiereController@show` acceptent et propagent le même paramètre ; les matières sans épreuve au niveau demandé sont masquées ; le regroupement par année reste inchangé.
- Fil d'Ariane : `Accueil › Licences › L1 › Filière A › Matière 1`.
- Le filtrage JavaScript local existant (casse et accents) continue de s'appliquer aux épreuves affichées.

### 4.3 Administration

- `StoreEpreuveRequest` : `'niveau' => ['required', Rule::enum(Niveau::class)]` avec message français ; `UpdateEpreuveRequest` hérite.
- Formulaires création/édition : `<select name="niveau">` alimenté par `Niveau::options()`, valeur par défaut `L1`.
- `EpreuveController` : persistance du niveau dans `store()` et `update()` ; filtre `?niveau=` dans `index()` en plus du filtre `association`, avec `withQueryString()` pour la pagination.
- Liste admin : badge niveau sur chaque ligne et sélecteur de filtre. Liste des filières : les cinq niveaux avec compteurs et liens filtrés. Tableau de bord : cartes « Licences » et « Masters » avec compteurs par niveau et liens vers la liste filtrée.

### 4.4 Cas limites et erreurs

- Migration : les 9 lignes existantes héritent de `L1`, aucun fichier n'est déplacé.
- Niveau sans aucune filière/épreuve : message explicite sur l'accueil ; pas de 404 (le niveau existe, le contenu arrive).
- `?niveau=L9` → 404 public ; filtre admin invalide ignoré.
- Suppression d'une épreuve supprime toujours son PDF via l'événement `deleting`.
- Le seeder relancé ne duplique rien grâce à la clé `association + niveau + année`.

### 4.5 Tests

- Enum : `cycle()`, `libelle()`, `options()`.
- Modèle : cast du niveau et scope `pourNiveau()`.
- Seeder : 45 épreuves, fichiers présents, second passage sans doublon.
- Public : chevrons et liens filtrés sur l'accueil, 404 sur niveau invalide, filière et matière filtrées, propagation du niveau dans les liens, badge niveau.
- Admin : champ niveau requis, filtre et édition d'une épreuve.
- Non-régression : téléchargement privé, filtrage JS, protection `/admin`.

### 4.6 Risques

- Une épreuve créée avant la migration aurait `L1` par défaut : comportement acceptable pour un catalogue de démonstration.
- L'ajout futur d'un niveau (L4, M3) demandera une modification de l'enum et une migration : accepté, car hors périmètre actuel.
- Le filtre par query string est moins « propre » qu'une URL dédiée, mais évite toute duplication de routes et de vues.

## 5. Étape suivante

Plan d'implémentation dans `docs/implementation-plan-niveaux.md`, puis passage au code après feu vert.
