# Architecture et explications du code — SmartPark

Document d'aide pour la validation orale (compréhension et architecture).

---

## 1. Choix général

Application **MVC PHP** sans framework, avec un seul point d'entrée : `index.php`.
PDO/MySQL avec repli JSON, sessions PHP, et un peu de JavaScript pour la validation et le thème.

---

## 2. Couches

| Couche | Fichiers | Rôle |
| --- | --- | --- |
| Front controller | `index.php` + `config/routes.php` | `?page=...` → contrôleur + rôle requis |
| Modèles | `mvc/models/Model.php`, `UserModel.php`, `ModuleCrudModel.php`, `*RecordModel.php` | CRUD, auth, hachage, validation, PDO ou JSON |
| Vues | `mvc/views/front/modules/<module>/`, `mvc/views/back/modules/<module>/`, `mvc/views/back/modules/users/`, layouts et partials | HTML échappé avec `e()` |
| Contrôleurs | `mvc/controllers/*.php` | Requête, rôle, CSRF, appel modèle, rendu vue |

Les helpers globaux sont dans `config/routes.php` pour respecter l'arborescence demandée
(pas de `helpers.php` à la racine). `logout.php` est remplacé par la route `?page=logout`.

### Parcours connexion

1. `?page=login` → `route_definition()` → `AuthController::loginForm()`.
2. POST → `checkCsrf()` → `UserModel::authenticate()` (`password_verify`).
3. `session_regenerate_id(true)` → `$_SESSION['user']` = `public_user()` (sans hash).
4. Admin → `?page=admin` ; Agent/Conducteur → `?page=user-space`.

`?page=admin/login` refuse tout rôle ≠ Admin avant d'ouvrir la session.

### Back office

`mvc/views/back/layout.php` inclut `partials/head.php`, `partials/topbar.php`,
`partials/sidebar.php` et `partials/scripts.php`. Le dashboard et le login sont dans
`mvc/views/back/pages/` ; chaque module possède ses écrans dédiés dans
`mvc/views/back/modules/<module>/`, et la gestion des utilisateurs dans
`mvc/views/back/modules/users/{manage,form}.php` (`UserController`).
La base CSS commune (`assets/front/css/style.css`) est chargée une seule fois, puis
`assets/back/css/style.css` (mise en page back) et `labtrack.css` (jetons clair/sombre)
prennent le relais. `theme-init.js` applique le thème avant le rendu et gère le bouton
de bascule de la topbar ; le menu latéral se replie sur mobile via `admin.js`.

### Écrans d’authentification

Côté front, `mvc/views/front/auth_layout.php` est un layout autonome (sans navbar ni
footer) utilisé par `login`, `register`, `forgot-password` et `reset-password`.
Ces écrans et la connexion admin partagent la même feuille `assets/front/css/auth.css`
(écran splitté : panneau d’information à gauche, formulaire à droite). Les jetons
`--auth-*` sont remappés sur le thème clair/sombre par `labtrack.css`.

---

## 3. Sécurité

| Mesure | Où |
| --- | --- |
| `password_hash()` / `password_verify()` | `mvc/models/UserModel.php` |
| Requêtes préparées | `mvc/models/Model.php` |
| `session_regenerate_id(true)` | `mvc/controllers/AuthController.php` |
| `session_destroy()` + cookie expiré | `AuthController::logout()` |
| CSRF | `config/routes.php` + `Controller::checkCsrf()` |
| XSS | `e()` dans toutes les vues |
| Hash non exposé | `public_user()` |
| Back office Admin uniquement | `index.php` + `AdminController` / `UserController` / `ModuleCrudController` |
| Dernier admin non supprimable | `UserModel::remove()` |
| Auto-rétrogradation / auto-désactivation interdite | `UserModel::validate()` + `UserController` |
| Rôle forcé à Conducteur à l'inscription | `UserModel::create()` sans option `admin` |

---

## 4. Stockage

| Données | Où |
| --- | --- |
| Utilisateurs | `smartpark.users` ou `storage/users.json` |
| Session | `$_SESSION['user']` |
| Mails simulés | `storage/mail.log` (`config/Mailer.php` + `mail.local.php`) |
| Erreurs PDO | `storage/db-error.log` |

---

## 5. Validation

- Client auth : `assets/front/js/form-validation.js` (`data-rule="required email name password"`).
- Client modules : attributs HTML5 générés par `module_field_attributes()` (longueur,
  format, bornes numériques, date future) puis `assets/js/module.validation.js`.
- Client utilisateurs : `assets/back/js/users.js` (nom 3–80, e-mail, rôle/statut,
  mot de passe ≥ 6 + confirmation).
- Serveur : `UserModel::validate()`, `AuthController::register()`,
  `<Module>RecordModel::validate()`.
- Back office : `users.js` (validation + confirmations) et `admin.js` (navigation/onglets).

---

## 6. Limites connues (à dire oralement)

- Paiement simulé ; mails non envoyés (écrits dans `storage/mail.log`).
- Réinitialisation sans token signé.
- HTTPS et limitation des tentatives de connexion à prévoir en production.
