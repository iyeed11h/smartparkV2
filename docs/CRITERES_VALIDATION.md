# Grille de validation — SmartPark

Correspondance entre les exigences et les fichiers livrés.

---

## 1. Maîtrise technique — 40 pts

### 1.1 CRUD des utilisateurs — 10 pts

| Opération | Fichier |
| --- | --- |
| Create | `UserModel::create()` via `UserController::save()` |
| Read | `UserModel::all()/find()/findByEmail()`, `mvc/views/back/modules/users/manage.php` |
| Update | `UserModel::update()` (rôle, statut, mot de passe) via `UserController::save()` |
| Delete | `UserModel::remove()` (dernier administrateur protégé) via `UserController::delete()` |
| Toggle statut | `UserModel::toggleStatus()` via `UserController::toggle()` |
| Validation | `UserModel::validate()` + `assets/back/js/users.js` |

Le module Utilisateurs a donc son propre MVC (`UserController`, `UserModel`,
`mvc/views/back/modules/users/`), distinct du dashboard `AdminController`.

**Deux entités liées par une jointure** : chaque module possède une table avec
`user_id` → `users.id` et une requête `INNER JOIN users` (`ModuleCrudModel::allWithOwner()`).
La jointure est visible dans le front (colonnes « Auteur ») et le back
(« Propriétaire (jointure) »). Détail par module : `docs/REGLES_METIER.md`.

### 1.2 Rôles et opérations métiers — 10 pts

- Rôles : `Admin`, `Agent`, `Conducteur` — `permissions_matrix()` dans `config/routes.php`.
- Back office strictement **Admin** (`index.php`, `AdminController::__construct()`,
  `UserController::__construct()`, `ModuleCrudController`).
- Inscription publique (`AuthController::register()`) → rôle forcé `Conducteur`.
- Activer/désactiver, changer rôle, réinitialiser MDP depuis
  `mvc/views/back/modules/users/manage.php` et `form.php`.
- Scripts : `assets/back/js/users.js`, `assets/back/js/admin.js`.
- SOCLE des modules : `mvc/models/ModuleCrudModel.php`, `mvc/controllers/ModuleCrudController.php`,
  vues dédiées par module + partials `_form.php` / `_table.php`,
  `assets/js/module.validation.js`.

### 1.3 Sécurité, sessions, contrôle d'accès — 12 pts

| Exigence | Fichier |
| --- | --- |
| Session PHP + `session_regenerate_id()` | `mvc/controllers/AuthController.php` |
| Logout utilisateur et admin | `AuthController::logout()` → `?page=logout` |
| Login admin dédié | `AuthController::adminLogin*()`, `mvc/views/back/pages/login.php` |
| Conducteur ne voit rien de l'admin | `index.php`, `mvc/views/front/includes/*`, `mvc/views/back/*` |
| Hash bcrypt | `mvc/models/UserModel.php` |
| Requêtes préparées | `mvc/models/Model.php` |
| CSRF | `config/routes.php` + `Controller::checkCsrf()` |
| XSS | `e()` dans les vues |
| Hash non exposé | `public_user()` |

Démo : `user@smartpark.tn / user123` puis `?page=admin/users` → redirection vers
`?page=admin/login`, aucun tableau utilisateur n'est affiché.

### 1.4 Compréhension & architecture — 8 pts

Voir `ARCHITECTURE_EXPLICATION.md` (routeur, modèles, vues, contrôleurs, config, assets)
et `docs/REGLES_METIER.md` (socle CRUD partagé, jointure `users`, règles par module).

### 1.5 Mot de passe oublié et assistant IA

| Fonction | Fichiers |
| --- | --- |
| Demande conducteur | `mvc/views/front/forgot_password.php`, `FrontController::forgotPassword()` |
| Stockage des demandes | `mvc/models/PasswordResetModel.php` (table `password_reset_requests`, repli JSON) |
| Traitement admin | `mvc/controllers/PasswordResetController.php`, `mvc/views/back/modules/users/password_requests.php`, `assets/back/js/password-requests.js` |
| Badge sidebar | `mvc/views/back/partials/sidebar.php` + `.nav-badge` (`assets/back/css/style.css`) |
| Chatbot (local + API optionnelle) | `mvc/models/AssistantModel.php`, `mvc/controllers/AssistantController.php`, `config/ai.example.php` |
| Widget front | `mvc/views/front/includes/assistant.php`, `assets/front/js/assistant.js`, `assets/front/css/assistant.css` |
| Contrôles 3D et navbar Services | `assets/front/js/{scene3d,nav-services}.js`, `assets/front/css/{scene3d,nav-services}.css` |

Le chatbot répond sans clé grâce à sa base de connaissances locale ; une API
compatible OpenAI peut être activée en copiant `config/ai.example.php` vers
`config/ai.local.php`. L'endpoint `?page=assistant` est protégé par CSRF et limité
à 25 messages / 5 minutes.

---

## 2. Performance & qualité — 30 pts

### 2.1 Validation des saisies — 15 pts

| Côté | Fichier |
| --- | --- |
| Client auth | `assets/front/js/form-validation.js` (`data-rule`) |
| Client modules | attributs HTML5 générés par `module_field_attributes()` + `assets/js/module.validation.js` (`data-module-form`) |
| Client utilisateurs | `assets/back/js/users.js` (nom, e-mail, rôle/statut, mot de passe + confirmation) |
| Serveur | `UserModel::validate()`, `AuthController::register()`, `<Module>RecordModel::validate()` |
| Règles métiers | `<Module>RecordModel::canDelete()` — détail dans `docs/REGLES_METIER.md` |

### 2.2 Intégration, stabilité, UX — 15 pts

- Une seule machine : XAMPP + MySQL, ou mode démo sans base (`storage/*.json`).
- Front `assets/front/` et back `assets/back/` (Bootstrap + `labtrack.css` + thème).
- Guides : `README.md`, `DB_INSTALL.md`, `CONTRIBUTING.md`,
  `docs/REGLES_METIER.md`, `docs/PREPARATION_VALIDATION.md`.

---

## 3. Engagement & processus — 20 pts

- Une branche par module (`CONTRIBUTING.md`).
- Project Board : six vues, une par membre, avec les colonnes
  To do → In progress → In review → Done (`PROJECT_BOARD.md`, `BOARD_VUES_PAR_MEMBRE.md`).
- README complet : installation, configuration, comptes démo, arborescence.

---

## 4. Usage de l'IA générative — 10 pts

Voir `IA_TRANSPARENCE.md`.

---

## Total : 100 pts
