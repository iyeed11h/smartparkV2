# SmartPark

Application web de parking intelligent à Tunis, **uniquement en MVC PHP** :
front office (utilisateur) / back office (administrateur), sessions PHP, mots de
passe hachés (bcrypt), rôles, CRUD utilisateurs et contrôle d'accès centralisé.

> **État du dépôt** : les **6 modules métiers sont intégrés dans `main`** (parking,
> réservation/paiement, services, abonnement, véhicules, avis/réclamations). Chaque
> module expose un CRUD complet lié à `users` par jointure, en front office et en back
> office (voir §5 et [`docs/REGLES_METIER.md`](docs/REGLES_METIER.md)).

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

1. Copier le dossier dans `C:\xampp\htdocs\smartpark`.
2. Démarrer **Apache** et **MySQL**.
3. Importer [`database.sql`](database.sql) via phpMyAdmin ou en ligne de commande :

   ```bash
   mysql -u root < database.sql
   ```

4. Ouvrir <http://localhost/smartpark/>.

### Serveur PHP intégré (sans XAMPP)

```bash
php -S 127.0.0.1:8000 -t .
# puis http://127.0.0.1:8000/
```

### Sans MySQL

Si PDO ne peut pas se connecter, `config/database.php` renvoie `false` et
`mvc/models/UserModel.php` bascule automatiquement sur `storage/users.json` (créé au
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
| Demandes de mot de passe (Admin seulement) | `index.php?page=admin/password-requests` |
| Mot de passe oublié (conducteur) | `index.php?page=forgot-password` |
| Assistant IA de support | widget en bas à droite (endpoint `index.php?page=assistant`) |
| Modules d'un utilisateur connecté | `index.php?page=user-space` |
| CRUD d'un module (ex. services) | `index.php?page=service/manage` |
| CRUD du même module en back office | `index.php?page=admin/service` |
| Déconnexion front + back | `index.php?page=logout` |

> Les modules sont **invisibles pour un visiteur** : toute route métier exige une
> session (`Admin`, `Agent` ou `Conducteur`).



## 2. Critères « gestion utilisateurs »

| Exigence | Fichiers |
| --- | --- |
| Logout utilisateur | route `logout` dans `config/routes.php` + `AuthController::logout()` (`session_destroy()` et cookie expiré) |
| Login admin + logout | `mvc/controllers/AuthController.php`, `mvc/views/back/pages/login.php` |
| Utilisateur ne voit rien de l'admin | `index.php` (filtre de rôle avant le contrôleur), `AdminController::__construct()`, `mvc/views/front/includes/{navbar,footer}.php`, `mvc/views/front/user_space.php` |
| CRUD | `mvc/models/UserModel.php`, `mvc/controllers/UserController.php`, `mvc/views/back/modules/users/{manage,form}.php`, `assets/back/js/users.js` |
| Rôles | `Admin`, `Agent`, `Conducteur` — matrice dans `config/routes.php` (`has_role()`, `can()`, `permissions_matrix()`) |
| Validation | client (`assets/back/js/users.js`) + serveur (`UserModel::validate()`) |
| Sécurité | bcrypt, PDO préparé, `session_regenerate_id()`, CSRF, `e()`, hash jamais exposé |
| Mot de passe oublié | `FrontController::forgotPassword()`, `PasswordResetModel`, `PasswordResetController`, `mvc/views/back/modules/users/password_requests.php` |

La **gestion des utilisateurs** possède sa propre architecture MVC, comme les six
modules métiers : `UserController` (Admin uniquement), `UserModel` (CRUD + validation)
et des vues dédiées `mvc/views/back/modules/users/`. Règles serveur : e-mail unique,
nom 3–80, rôle et statut fermés, mot de passe ≥ 6 caractères avec confirmation,
impossible de se retirer son rôle Admin ou de désactiver/supprimer son propre compte.

> Un Conducteur ou un Agent qui tape directement `index.php?page=admin/users` est
> redirigé vers `index.php?page=admin/login` : aucune donnée utilisateur ne lui est
> envoyée.

---

## 2 bis. Assistant IA et mot de passe oublié

**Assistant de support.** Un widget de discussion est présent sur toutes les pages du
front. Il répond grâce à une base de connaissances locale (aucune clé requise), et
peut interroger une API compatible OpenAI si `config/ai.local.php` est créé à partir
de `config/ai.example.php` (clé OpenRouter ou Groq gratuite). Le endpoint
`?page=assistant` est protégé par CSRF et limité à 25 messages / 5 minutes.
Fichiers : `mvc/models/AssistantModel.php`, `mvc/controllers/AssistantController.php`,
`mvc/views/front/includes/assistant.php`, `assets/front/{css,js}/assistant.*`.

**Mot de passe oublié.** Le conducteur saisit son e-mail sur `?page=forgot-password` ;
la demande est enregistrée (`password_reset_requests`, ou repli JSON) et apparaît dans
le back office (`?page=admin/password-requests`) avec un badge dans la sidebar.
L'administrateur y définit un nouveau mot de passe (haché en bcrypt) ; la demande
passe à « Traitée » et un e-mail de confirmation est journalisé.

---

## 3. Structure

```text
smartpark/
├── assets/
│   ├── front/   # css/{style,app,auth,theme,nav-services,scene3d,assistant}.css
│   │            # js/{common,form-validation,script,nav-services,scene3d,assistant
│   │            #   + un script par page métier}, images/
│   ├── back/    # css/{style,labtrack,premium}.css + vendor/bootstrap.min.css,
│   │            # js/{admin,users,dashboard,password-requests,theme-init}.js
│   │            # + vendor/bootstrap.bundle.min.js
│   └── js/      # module.validation.js — validation client des 6 modules métier
├── config/
│   ├── database.php       # PDO / MySQL + repli JSON
│   ├── routes.php         # routes ?page= + helpers (url, e, CSRF, rôles, flash, attributs de validation)
│   ├── Mailer.php         # mails simulés -> storage/mail.log
│   ├── ai.example.php     # configuration de l'assistant (copier vers ai.local.php)
│   ├── mail.example.php / mail.local.php
│   └── lang/{fr,en,ar}.php
├── mvc/                   # tout le MVC PHP est regroupé ici
│   ├── controllers/       # Controller, Auth, Admin, Front, User, PasswordReset, Assistant, ModuleCrud + 6 contrôleurs de module
│   ├── models/            # Model, UserModel, PasswordResetModel, AssistantModel, ModuleCrudModel + 6 *RecordModel
│   └── views/
│       ├── front/         # layout, pages/<page>.php (accueil métier), modules/<module>/manage.php
│       │                  # + partials _form/_table
│       └── back/          # layout, pages/{login,dashboard}.php,
│                          # modules/<module>/manage.php, modules/users/{manage,form}.php, partials/
├── docs/                  # DB_INSTALL, ARCHITECTURE_EXPLICATION, CRITERES_VALIDATION,
│                          # REGLES_METIER, CONTRIBUTING, PROJECT_BOARD, BOARD_VUES_PAR_MEMBRE,
│                          # PREPARATION_VALIDATION, IA_TRANSPARENCE, contributors
├── storage/               # généré : users.json, <module>_records.json, mail.log — jamais commité
├── index.php              # routeur unique (session, langue, filtre de rôle)
├── database.sql
├── LICENSE
└── README.md
```

---

## 4. Documentation

- [`docs/DB_INSTALL.md`](docs/DB_INSTALL.md) — installer XAMPP / MySQL.
- [`docs/ARCHITECTURE_EXPLICATION.md`](docs/ARCHITECTURE_EXPLICATION.md) — expliquer le MVC à l'oral.
- [`docs/CRITERES_VALIDATION.md`](docs/CRITERES_VALIDATION.md) — correspondance avec la grille.
- [`docs/REGLES_METIER.md`](docs/REGLES_METIER.md) — jointure `users`, validation et règles par module.
- [`docs/CONTRIBUTING.md`](docs/CONTRIBUTING.md) / [`docs/PROJECT_BOARD.md`](docs/PROJECT_BOARD.md) — branches et suivi.
- [`docs/BOARD_VUES_PAR_MEMBRE.md`](docs/BOARD_VUES_PAR_MEMBRE.md) — contenu des six vues du Project Board.
- [`docs/PREPARATION_VALIDATION.md`](docs/PREPARATION_VALIDATION.md) — questions/réponses pour la soutenance.
- [`docs/IA_TRANSPARENCE.md`](docs/IA_TRANSPARENCE.md) — usage de l'IA générative.

Tous les documents `docs/*` et `database.sql` sont présents sur `main`.

**Limites assumées** : paiement et mails simulés, réinitialisation sans token signé,
HTTPS et journalisation à prévoir pour la production.

---

## 5. Travail en équipe — 6 membres, 6 modules

| # | Module | Responsable | Branche | État sur `main` |
| --- | --- | --- | --- | --- |
| 1 | Parking | Maamoun | `01-Maamoun-Parking` | 
| 2 | Réservation / Paiement | Aziz | `02-Aziz-Reservation-Paiement` | 
| 3 | Services | Iyeed | `03-Iyeed-Services` |
| 4 | Abonnement | Adem | `04-Adem-Abonnement` | 
| 5 | Véhicules | Amen Allah | `05-AmenAllah-Vehicules` |
| 6 | Avis / Réclamations | Youcef | `06-Youcef-Avis-Reclamations` | 

Chaque module suit le même contrat :

- **deux entités liées** : `users` et `<module>_records`, jointure `user_id → users.id`
  (`INNER JOIN users` dans `ModuleCrudModel::allWithOwner()` / `forUserWithOwner()`) ;
- **CRUD complet** en front office (`?page=<module>/manage`) et en back office
  (`?page=admin/<module>`, Admin seulement) ;
- **validation** HTML5 (`required`, `minlength`, `maxlength`, `pattern`, `min`, `max`,
  `data-future` générés par `module_field_attributes()`) + JavaScript
  (`assets/js/module.validation.js`) + PHP (`<Module>RecordModel::validate()`) ;
- **règle métier** de suppression (`<Module>RecordModel::canDelete()`) et contrôle de
  propriété (`ModuleCrudController::owned()`).

La gestion des utilisateurs suit le même découpage MVC : `UserController` +
`UserModel::validate()` + `mvc/views/back/modules/users/` + `assets/back/js/users.js`.

Détail des règles : [`docs/REGLES_METIER.md`](docs/REGLES_METIER.md).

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

