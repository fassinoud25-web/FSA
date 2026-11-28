# Conception validée — Épreuves FSA (MVP)

Statut : design validé lors de la session de brainstorming — 28 novembre 2026.
Source : `Cahier_des_charges_Epreuves_FSA.pdf` (version 1.0).

## 1. Résumé de compréhension

1. Application web responsive **Épreuves FSA** : bibliothèque publique d'anciens épreuves PDF structurées **filière → matière → année**.
2. Deux profils : **visiteur** (consulter, filtrer localement, télécharger sans compte) et **administrateur authentifié** (CRUD complet).
3. Projet **Laravel vierge** à créer dans `Epreuves_FSA`, avec Laragon, MySQL, Blade/Bootstrap 5 et Git.
4. Règles structurantes : relation **plusieurs-à-plusieurs** filières↔matières ; chaque épreuve rattachée à **une association précise** ; année et PDF obligatoires ; suppression = fiche **et** fichier.
5. Périmètre MVP strict : **F01 à F11** ; recherche = **filtrage JS dynamique local** ; **F12 et F13 exclus**.
6. **Petit volume** visé (~50–200 PDF, < 1 Go, faible concurrence) ; tous les PDF sont destinés à une **diffusion publique**.
7. Recette : les **11 tests du cahier**, dont refus des non-PDF, protection de l'admin, suppression cohérente et ergonomie mobile.

## 2. Objectifs explicites et non-objectifs

**Objectifs** : centraliser les épreuves, organiser par filière/matière/année, retrouver rapidement une filière ou une matière, télécharger librement les PDF, administrer les contenus de façon sécurisée.

**Non-objectifs (hors MVP)** : comptes étudiants, dépôt par les étudiants, validation communautaire, favoris, commentaires, notifications, corrigés collaboratifs, aperçu PDF intégré (F12), compteur de téléchargements (F13), API publique, hébergement de production.

## 3. Hypothèses

- Authentification Laravel standard : comptes `users`, pas d'inscription publique, mots de passe hashés.
- PDF stockés sur un disque Laravel **privé** (`storage/app/private/epreuves`) et servis par une route contrôlée via `Storage::download()` ; aucun lien direct.
- Taille maximale **20 Mo**, configurable.
- Pas de SLA critique : sauvegardes périodiques base + PDF, sans redondance.
- Maintenance assurée par l'équipe projet ; conventions Laravel et fichiers `.env` séparés par environnement.
- Hébergement cible standard (PHP ≥ 8.3, Laravel compatible, MySQL, HTTPS) à choisir ultérieurement.
- La recherche porte uniquement sur les éléments affichés dans la page courante ; pas d'endpoint global.
- Aucune donnée initiale de filières/matières n'est fournie : saisie par l'administrateur.
- Version exacte de Laravel et usage de Vite pour les ressources frontend à confirmer lors de l'installation.

## 4. Journal de décision

| # | Décision | Alternatives écartées | Raison |
|---|---|---|---|
| D01 | Projet Laravel vierge créé dans `Epreuves_FSA` | Reprendre du code existant | Aucun code présent |
| D02 | Recherche = filtrage JS dynamique local | Page de résultats globale ; les deux | Choix utilisateur, simplicité |
| D03 | F12/F13 exclus du MVP | Aperçu PDF ; compteur | YAGNI, priorités du cahier |
| D04 | Dimensionnement petit volume | Volume moyen | Contexte facultaire, MVP |
| D05 | Diffusion publique sans contrôle dédié | Case « droit vérifié » ; accès restreint | Cahier : téléchargement libre |
| D06 | Approche A : MVC Laravel conventionnel | Laravel + Livewire ; API + SPA | Aligné sur le cahier, le plus simple à maintenir |
| D07 | Modèle pivot dédié `FiliereMatiere` | Relation `belongsToMany` avec pivot brut | Porte les épreuves et garantit l'unicité du couple |
| D08 | Épreuves groupées par année sur la page matière | Liste plate | Règle explicite du cahier |
| D09 | Recherche sans requête serveur (attributs `data-*`) | Endpoint AJAX global | Petit volume, moins de code |
| D10 | Compte admin créé par commande Artisan | Seeder avec mot de passe en dur | Évite tout secret dans le dépôt |
| D11 | Associations gérées depuis la fiche matière (`sync()`) | Matrice filières/matières ; double écriture | Une seule source d'écriture, plus simple |
| D12 | `upload_max_filesize`/`post_max_size` Laragon ≥ 21 Mo | Valeurs PHP par défaut (2 Mo) | Évite le refus silencieux des PDF de 20 Mo |
| D13 | PHPUnit pour les tests automatisés | Pest | Fourni par Laravel, aucune dépendance ajoutée |

## 5. Design détaillé

### 5.1 Architecture

Une seule application Laravel. Routes publiques : `/` (accueil avec cartes des filières et compteur d'épreuves), `/filiere/{filiere:slug}`, `/filiere/{filiere:slug}/matiere/{matiere:code}` et `/telechargement/{epreuve}`. Le `code` de la matière sert d'identifiant d'URL lisible et unique ; le `slug` est utilisé pour les filières.

Administration sous `/admin` avec middleware `auth` : connexion, tableau de bord, trois CRUD (filières, matières, épreuves). Contrôleurs publics (`FiliereController`, `MatiereController`, `EpreuveController`, `DownloadController`) séparés des contrôleurs `Admin\...`. Validation via des `FormRequest`, dont `StoreEpreuveRequest` (`file|mimes:pdf|max:20480`).

Vues Blade avec layout commun et Bootstrap 5. Un fichier JavaScript unique gère le filtrage dynamique des cartes de filières et des lignes de matières via attributs `data-*`. Les PDF sont sur le disque privé avec nom généré sûr.

### 5.2 Modèle de données

- `filieres` : `id`, `nom`, `slug` unique, `description`, timestamps.
- `matieres` : `id`, `nom`, `code` unique, `description`, timestamps.
- `filiere_matiere` : `id`, `filiere_id`, `matiere_id`, unicité sur le couple, clés étrangères en `cascade`.
- `epreuves` : `id`, `filiere_matiere_id`, `titre`, `annee` (4 chiffres), `fichier` (chemin sûr), `nom_original`, timestamps.
- `users` : `id`, `name`, `email` unique, `password`, timestamps.

Relations : `Filiere` ↔ `Matiere` en `belongsToMany` via le pivot ; `FiliereMatiere` `hasMany(Epreuve)` et `belongsTo` filière/matière ; `Epreuve` `belongsTo(FiliereMatiere)`.

Suppression d'une épreuve : vérifier le rattachement, supprimer le PDF s'il existe, puis supprimer la ligne. Le nettoyage des fichiers s'applique aussi aux suppressions de filière ou de matière pour éviter les orphelins.

### 5.3 Parcours publics, recherche et téléchargement

- **Accueil** : filières avec compteur d'épreuves via `hasManyThrough`.
- **Page filière** : seules les matières associées, avec compteur.
- **Page matière** : association retrouvée par les deux clés ; épreuves triées par année décroissante, regroupées par année dans la vue.
- **Recherche** : champ unique, événement `input`, comparaison insensible à la casse et aux accents, message « Aucun résultat », aucune requête réseau.
- **Téléchargement** : `/telechargement/{epreuve}` vérifie l'existence du fichier puis renvoie `Storage::download()` avec `nom_original`. Fichier manquant → redirection avec message explicite.
- Listes d'administration paginées ; pages publiques complètes vu le faible volume.

### 5.4 Administration, validation et cas limites

Connexion `/admin/login` avec limitation des tentatives ; middleware `auth` sur `/admin` ; compte initial créé par commande Artisan. Tableau de bord avec compteurs et accès aux modules.

CRUD filières (nom, slug, description), matières (nom, code unique, description) et épreuves (filière, matière, titre, année, PDF). Associations gérées par cases à cocher sur la fiche matière avec `sync()`, lecture seule sur la fiche filière. Deux listes déroulantes liées en JavaScript pour filtrer les matières selon la filière choisie.

Validation serveur : `file|mimes:pdf|max:20480`, messages en français. Nommage sûr par hash + `.pdf`. Modification possible avec remplacement du PDF (ancien fichier supprimé après succès). Suppression avec confirmation.

Cas limites : PDF absent, doublon d'association ou de slug/code, année invalide, échec de suppression de fichier (journalisation), accès invité à `/admin`, réglage des limites PHP dans Laragon.

### 5.5 Tests et recette

PHPUnit avec `RefreshDatabase` et `Storage::fake('private')`. Tests : accueil et compteurs, matières associées, regroupement par année, téléchargement sans auth et nom d'origine, fichier manquant, redirection invité, ajout PDF valide, refus non-PDF et trop volumineux, suppression fichier + ligne.

Vérifications manuelles dans le navigateur : filtrage JavaScript, affichage mobile, et les 11 tests de la grille de recette du cahier. Commande de référence : `php artisan test`.

### 5.6 Risques assumés

- Le filtrage local doit gérer casse et accents correctement.
- Les limites d'upload de Laragon doivent être relevées à au moins 21 Mo.
- La suppression de fichier peut échouer : journalisation et message explicite.
- La vérification des droits de diffusion reste sous la responsabilité de l'administrateur.
- L'hébergement de production n'est pas encore choisi.

## 6. Étape suivante

Plan d'implémentation à préparer après validation de ce document, puis passage au code.
