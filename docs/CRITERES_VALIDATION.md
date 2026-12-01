# Grille de validation — SmartPark

Correspondance entre les exigences et les fichiers livrés.

---

## 1. Maîtrise technique — 40 pts

### 1.1 CRUD des utilisateurs — 10 pts

| Opération | Fichier |
| --- | --- |
| Create | `UserModel::create()` via `AdminController::saveUser()` |
| Read | `UserModel::all()/find()/findByEmail()`, `views/back/pages/users.php` |
| Update | `UserModel::update()` (rôle, statut, mot de passe) |
| Delete | `UserModel::remove()` (dernier administrateur protégé) |

**Deux entités liées par une jointure** : `users` ↔ `families` (`families.owner_id = users.id`).
- Requêtes SQL : `FamilyModel::allWithOwner()` et `FamilyModel::forUserWithOwner()` (`INNER JOIN users`).
- Front : `?page=family` affiche les fiches du conducteur avec le propriétaire issu de la jointure.
- Back : `?page=admin/families` affiche toutes les fiches avec leur propriétaire (`Admin` uniquement).
- Schéma : contrainte `fk_families_owner` dans `database.sql`.

### 1.2 Rôles et opérations métiers — 10 pts

- Rôles : `Admin`, `Agent`, `Conducteur` — `permissions_matrix()` dans `config/routes.php`.
- Back office strictement **Admin** (`index.php`, `AdminController::__construct()`).
- Inscription publique (`AuthController::register()`) → rôle forcé `Conducteur`.
- Activer/désactiver, changer rôle, réinitialiser MDP depuis `views/back/pages/users.php`.
- Scripts : `assets/back/js/users.js`, `assets/back/js/admin.js`.
- Module famille : `FamilyModel.php`, `FamilyController.php`, `views/front/family*.php`.

### 1.3 Sécurité, sessions, contrôle d'accès — 12 pts

| Exigence | Fichier |
| --- | --- |
| Session PHP + `session_regenerate_id()` | `controllers/AuthController.php` |
| Logout utilisateur et admin | `AuthController::logout()` → `?page=logout` |
| Login admin dédié | `AuthController::adminLogin*()`, `views/back/pages/login.php` |
| Conducteur ne voit rien de l'admin | `index.php`, `views/front/includes/*`, `views/back/*` |
| Hash bcrypt | `models/UserModel.php` |
| Requêtes préparées | `models/Model.php` |
| CSRF | `config/routes.php` + `Controller::checkCsrf()` |
| XSS | `e()` dans les vues |
| Hash non exposé | `public_user()` |

Démo : `user@smartpark.tn / user123` puis `?page=admin/users` → redirection vers
`?page=admin/login`, aucun tableau utilisateur n'est affiché.

### 1.4 Compréhension & architecture — 8 pts

Voir `ARCHITECTURE_EXPLICATION.md` (routeur, modèles, vues, contrôleurs, config, assets).

---

### Module parking individuel — Maamoun

- Entités liées : parkings ↔ parking_spots par parking_spots.parking_id.
- Back Office Admin : création, lecture, modification et suppression des parkings et des places.
- Front Office : catalogue joint, réservation d'une place par créneau, consultation et annulation avant le début.
- PDO et règles serveur : libellé unique par parking, dates futures, durée 1–24 h, tarif calculé serveur, chevauchement interdit.
- Implémentation : ParkingModel.php, ParkingSpotModel.php, ReservationModel.php, ParkingController.php, database.sql.
## 2. Performance & qualité — 30 pts

### 2.1 Validation des saisies — 15 pts

| Côté | Fichier |
| --- | --- |
| Client | `assets/front/js/form-validation.js` (`data-rule`) |
| Serveur | `AdminController::saveUser()`, `AuthController::register()`, `FamilyController::save()` |

### 2.2 Intégration, stabilité, UX — 15 pts

- Une seule machine : XAMPP + MySQL, ou mode démo sans base (`storage/*.json`).
- Front `assets/front/` et back `assets/back/` (Bootstrap + `labtrack.css` + thème).
- Guides : `README.md`, `DB_INSTALL.md`, `CONTRIBUTING.md`, `PROJECT_BOARD.md`.

---

## 3. Engagement & processus — 20 pts

- Une branche par module (`CONTRIBUTING.md`).
- Project Board : To do → In progress → In review → Done (`PROJECT_BOARD.md`).
- README complet : installation, configuration, comptes démo, arborescence.

---

## 4. Usage de l'IA générative — 10 pts

Voir `IA_TRANSPARENCE.md`.

---

## Total : 100 pts

