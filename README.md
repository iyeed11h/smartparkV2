# SmartPark — Gestion des utilisateurs (MVC PHP)

Application web de parking intelligent à Tunis, **uniquement en MVC PHP** :
front office (utilisateur) / back office (administrateur), sessions PHP, mots de
passe hachés (bcrypt), rôles, CRUD utilisateurs et contrôle d'accès centralisé.

> **État du dépôt** : ce README décrit l'application **cible**. Pour l'instant, `main`
> contient le socle initial et le module **02 · security-sessions**. Les autres modules
> sont en cours d'intégration (tableau d'avancement en §5).

---

## Sommaire

1. [Démarrage](#1-démarrage)
2. [Critères « gestion utilisateurs »](#2-critères--gestion-utilisateurs)
3. [Structure](#3-structure)
4. [Documentation](#4-documentation)
5. [Travail en équipe — 6 membres, 6 modules](#5-travail-en-équipe--6-membres-6-modules)
6. [Vérification rapide](#6-vérification-rapide)

---

## 1. Démarrage

### XAMPP (recommandé)

1. Copier le dossier dans `C:\xampp\htdocs\smartpark-html`.
2. Démarrer **Apache** et **MySQL**.
3. Importer [`database.sql`](database.sql) via phpMyAdmin ou en ligne de commande :

   ```bash
   mysql -u root < database.sql
   ```

4. Ouvrir <http://localhost/smartpark-html/>.

### Serveur PHP intégré (sans XAMPP)

```bash
php -S 127.0.0.1:8000 -t .
# puis http://127.0.0.1:8000/
```

### Sans MySQL

Si PDO ne peut pas se connecter, `config/database.php` renvoie `false` et
`models/UserModel.php` bascule automatiquement sur `storage/users.json` (créé au
premier lancement), avec des mots de passe **hachés** eux aussi. Aucune
configuration supplémentaire n'est requise.

### Comptes de démonstration

| Rôle | E-mail | Mot de passe | Redirection |
| --- | --- | --- | --- |
| Admin | `admin@smartpark.tn` | `admin123` | `?page=admin` |
| Agent | `agent@smartpark.tn` | `agent123` | `?page=user-space` |
| Conducteur | `user@smartpark.tn` | `user123` | `?page=user-space` |

### Liens rapides

| Action | URL |
| --- | --- |
| Connexion utilisateur | `index.php?page=login` |
| Connexion admin | `index.php?page=admin/login` |
| Gestion des utilisateurs (Admin seulement) | `index.php?page=admin/users` |
| Déconnexion front + back | `index.php?page=logout` |

### Ancienne version statique (démo) — restaurée et rangée

Les pages `localStorage` de la première version sont revenues, **sans revenir au
désordre d'avant** :

- pages front → `views/front/*.html` (accès : `index.php?page=legacy/index`,
  `legacy/parking`, …) ;
- pages back → `views/back/pages/admin.html` et `views/back/pages/users.html`
  (accès : `index.php?page=legacy/admin`, `legacy/users` — **Admin uniquement**) ;
- scripts → `assets/front/js/` et `assets/back/js/` ;
- MVC JavaScript de la 1ʳᵉ version → `assets/js/user.model.js`,
  `assets/js/user.view.js`, `assets/js/user.controller.js` ;
- styles partagés → `assets/front/css/style.css` et `assets/front/css/app.css`.

Tout passe par le **routeur unique** `index.php` : les routes `legacy/*` sont servies
par `FrontController::legacy()` et la colonne « rôle » de `config/routes.php` applique
le contrôle d'accès. Les liens `.html` ont été convertis en `index.php?page=legacy/...`,
donc les pages restent fonctionnelles même dans un sous-dossier XAMPP.

---

## 2. Critères « gestion utilisateurs »

| Exigence | Fichiers |
| --- | --- |
| Logout utilisateur | route `logout` dans `config/routes.php` + `AuthController::logout()` (`session_destroy()` et cookie expiré) |
| Login admin + logout | `controllers/AuthController.php`, `views/back/pages/login.php` |
| Utilisateur ne voit rien de l'admin | `index.php` (filtre de rôle avant le contrôleur), `AdminController::__construct()`, `views/front/includes/{navbar,footer}.php`, `views/front/user_space.php` |
| CRUD | `models/UserModel.php`, `AdminController`, `views/back/pages/{users,user_form}.php` |
| Rôles | `Admin`, `Agent`, `Conducteur` — matrice dans `config/routes.php` (`has_role()`, `can()`, `permissions_matrix()`) |
| Sécurité | bcrypt, PDO préparé, `session_regenerate_id()`, CSRF, `e()`, hash jamais exposé |

> Un Conducteur ou un Agent qui tape directement `index.php?page=admin/users` est
> redirigé vers `index.php?page=admin/login` : aucune donnée utilisateur ne lui est
> envoyée.

---

## 3. Structure

```text
smartpark-html/
├── assets/
│   ├── front/   # css/{style,app,auth}.css, js/ (validation + pages parking, recherche,
│   │            #   réservations, paiement, véhicules, services, abonnement, avis, login), images/
│   ├── back/    # css/{style,labtrack}.css + vendor/bootstrap.min.css,
│   │            # js/{admin,users,theme-init}.js + vendor/bootstrap.bundle.min.js
│   └── js/      # user.model.js, user.view.js, user.controller.js (MVC JS de la 1re version)
├── config/
│   ├── database.php       # PDO / MySQL + repli JSON
│   ├── routes.php         # table des routes ?page= + helpers (url, e, CSRF, rôles, flash)
│   ├── Mailer.php         # mails simulés -> storage/mail.log
│   ├── QrCode.php
│   ├── mail.example.php / mail.local.php
│   └── lang/{fr,en,ar}.php
├── controllers/           # Controller, AuthController, AdminController, FrontController, FamilyController
├── models/                # Model.php, UserModel.php
├── views/
│   ├── front/             # vues PHP, includes/ et pages *.html restaurées
│   └── back/              # layout.php, pages/{login,dashboard,users,user_form}.php,
│                          # pages/{admin,users}.html, partials/
├── docs/                  # DB_INSTALL, ARCHITECTURE_EXPLICATION, CRITERES_VALIDATION,
│                          # CONTRIBUTING, PROJECT_BOARD, PREPARATION_VALIDATION,
│                          # IA_TRANSPARENCE, contributors
├── storage/               # généré : users.json, families.json, mail.log — jamais commité
├── index.php              # routeur unique (session, langue, filtre de rôle)
├── database.sql
├── LICENSE
└── README.md
```

> Le module « famille » (`FamilyController`, `FamilyModel`, `views/front/family*`) est
> déjà livré et **hors périmètre** de la répartition « gestion des utilisateurs ».

---

## 4. Documentation

- [`docs/DB_INSTALL.md`](docs/DB_INSTALL.md) — installer XAMPP / MySQL.
- [`docs/ARCHITECTURE_EXPLICATION.md`](docs/ARCHITECTURE_EXPLICATION.md) — expliquer le MVC à l'oral.
- [`docs/CRITERES_VALIDATION.md`](docs/CRITERES_VALIDATION.md) — correspondance avec la grille.
- [`docs/CONTRIBUTING.md`](docs/CONTRIBUTING.md) / [`docs/PROJECT_BOARD.md`](docs/PROJECT_BOARD.md) — branches et suivi.
- [`docs/PREPARATION_VALIDATION.md`](docs/PREPARATION_VALIDATION.md) — questions/réponses pour la soutenance.
- [`docs/IA_TRANSPARENCE.md`](docs/IA_TRANSPARENCE.md) — usage de l'IA générative.

Les fichiers `docs/*` et `database.sql` arrivent sur `main` au fur et à mesure des
fusions (voir §5) : un lien peut être indisponible tant que son module n'est pas intégré.

**Limites assumées** : paiement et mails simulés, réinitialisation sans token signé,
HTTPS et journalisation à prévoir pour la production.

---

## 5. Travail en équipe — 6 membres, 6 modules

| # | Module | Responsable | Branche | État sur `main` |
| --- | --- | --- | --- | --- |
| 1 | `user-database` | Adem | `feature/user-database` | ⏳ à fusionner |
| 2 | `security-sessions` | Iyeed | `feature/security-sessions` | ✅ fusionné (`b1843b8`) |
| 3 | `user-auth` | Maamoun | `feature/user-auth` | ⏳ à fusionner |
| 4 | `user-profile` | Amen | `feature/user-profile` | ⏳ à fusionner |
| 5 | `user-backoffice` | **Youcef Khoufy** | `feature/user-backoffice` | ⏳ à pousser par Youcef |
| 6 | `user-validation` | Aziz | `feature/user-validation` | ⏳ à fusionner |

Ordre de fusion : `database → security → auth → profile → backoffice → validation`.

Règles Git (Git Bash) :

```bash
git checkout -b feature/<module>          # une branche par module
git add -- <ses fichiers>                 # jamais "git add ."
git commit -m 'feat(...): ...'
git push -u origin feature/<module>
git checkout main && git pull origin main
git merge --no-ff feature/<module> -m 'merge: integrer <module> (<membre>) dans main'
git push origin main
```

Chacun règle son identité avant son premier commit :

```bash
git config user.name "Prenom"
git config user.email "prenom@exemple.tn"
```

Les guides détaillés (`REPARTITION.md`, `GITHUB_WORKFLOW.md`, `GUIDE_GIT_EQUIPE.md`,
`copier-module.sh`) se trouvent dans le **dossier de répartition**, hors du dépôt.

---

## 6. Vérification rapide

Depuis Git Bash, à la racine du projet :

```bash
find . -type f -name '*.php' -exec /c/xampp/php/php.exe -l {} \;
find ./assets -type f -name '*.js' -exec node --check {} \;
git ls-remote --heads origin
```

| URL | Résultat attendu |
| --- | --- |
| `/` | 200, tour 3D visible |
| `?page=login` | 200 |
| `?page=admin/login` | 200 |
| `?page=admin/users` (Conducteur) | 302 vers `admin/login` |
| `?page=admin/users` (Admin) | 200 |
| `?page=logout` | session vidée, plus de lien Admin |
