# Plan d'implémentation — Épreuves FSA (MVP)

Référence : `docs/design-mvp.md` (design validé) et `Cahier_des_charges_Epreuves_FSA.pdf`.

## Environnement constaté

- PHP 8.4.25 (CLI), Composer 2.9.7, Git, Node/npm : présents.
- Extensions Laravel requises : ctype, curl, dom, fileinfo, mbstring, openssl, PDO, pdo_mysql, session, tokenizer, xml, zip : présentes.
- Accès à Packagist : OK (HTTP 200).
- MySQL : binaire XAMPP présent (`C:\xampp\mysql\bin\mysqld.exe`), mais **aucun service actif ni port 3306 à l'écoute** au moment de la vérification. Laragon n'a pas été trouvé.
- Conséquence : la configuration MySQL sera préparée, mais les tests automatisés utiliseront SQLite en mémoire ; le démarrage du serveur MySQL local sera traité avant la première migration réelle.

## Phases

### Phase 0 — Préparation du dépôt
- Créer le squelette Laravel dans un dossier temporaire, puis le copier dans `Epreuves_FSA` sans écraser le cahier ni `docs/`.
- Initialiser Git et vérifier `.gitignore` (vendor, node_modules, .env, storage/app/private).
- Livrable : squelette Laravel dans le dossier du projet.

### Phase 1 — Installation et configuration
- Installer les dépendances Composer ; installer/builder les ressources frontend si nécessaire.
- Configurer `.env` (APP_NAME « Épreuves FSA », APP_ENV=local, DB MySQL XAMPP), générer APP_KEY.
- Ajuster la configuration des fichiers (disque privé, taille max 20 Mo) et vérifier les limites `upload_max_filesize`/`post_max_size` (D12).
- Livrable : `php artisan --version` fonctionnel et configuration lisible.

### Phase 2 — Base de données et modèles
- Migrations : `filieres`, `matieres`, `filiere_matiere` (unicité du couple, cascade), `epreuves`, `users`.
- Modèles Eloquent et relations : `Filiere`, `Matiere`, `FiliereMatiere`, `Epreuve`, `User`.
- Livrable : schéma cohérent avec le design, testable via SQLite en mémoire.

### Phase 3 — Authentification et protection de l'administration
- Commande Artisan de création du compte admin (D10).
- Page de connexion, limitation des tentatives, middleware `auth` sur `/admin`.
- Livrable : visiteur redirigé, administrateur connecté accédant au tableau de bord.

### Phase 4 — CRUD filières, matières et associations
- Contrôleurs `Admin\FiliereController` et `Admin\MatiereController`, `FormRequest` dédiés.
- Vues Blade : listes paginées, formulaires, confirmations de suppression.
- Gestion des associations par cases à cocher avec `sync()` (D11).
- Livrable : gestion complète des filières/matières, doublons refusés.

### Phase 5 — Épreuves : upload, stockage et téléchargement
- `Admin\EpreuveController` : création/modification/suppression, deux listes liées, validation `file|mimes:pdf|max:20480`.
- Disque privé, nom sûr, `nom_original`, suppression du fichier et nettoyage en cascade.
- Route publique `DownloadController` avec `Storage::download()`.
- Livrable : cycle de vie complet d'un PDF, sans accès direct au stockage.

### Phase 6 — Interface publique et recherche
- Pages accueil, filière, matière (regroupement par année, compteurs).
- JavaScript local de filtrage insensible à la casse/aux accents, message « Aucun résultat ».
- Mise en page Bootstrap 5 responsive.
- Livrable : parcours étudiant complet, sans compte.

### Phase 7 — Tests, recette et documentation
- Tests PHPUnit (`RefreshDatabase`, `Storage::fake('private')`) couvrant les points du design.
- Vérification navigateur du filtrage JS et du rendu mobile (11 tests de recette).
- README : installation locale, création du compte admin, commandes utiles, sauvegardes.
- Livrable : MVP fonctionnel et documenté.

## Décisions de mise en œuvre à confirmer en chemin

- Démarrage de MySQL XAMPP ou bascule temporaire vers SQLite pour le développement local.
- Version exacte de Laravel retenue à l'installation (compatible PHP 8.4).
- Usage de Vite selon le squelette généré.
