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
| Modèles | `models/Model.php`, `UserModel.php`, `FamilyModel.php` | CRUD, auth, hachage, PDO ou JSON |
| Vues | `views/front/*`, `views/back/{layout,pages,partials}` | HTML échappé avec `e()` |
| Contrôleurs | `controllers/*.php` | Requête, rôle, CSRF, appel modèle, rendu vue |

Les helpers globaux sont dans `config/routes.php` pour respecter l'arborescence demandée
(pas de `helpers.php` à la racine). `logout.php` est remplacé par la route `?page=logout`.

### Parcours connexion

1. `?page=login` → `route_definition()` → `AuthController::loginForm()`.
2. POST → `checkCsrf()` → `UserModel::authenticate()` (`password_verify`).
3. `session_regenerate_id(true)` → `$_SESSION['user']` = `public_user()` (sans hash).
4. Admin → `?page=admin` ; Agent/Conducteur → `?page=user-space`.

`?page=admin/login` refuse tout rôle ≠ Admin avant d'ouvrir la session.

### Back office

`views/back/layout.php` inclut `partials/head.php`, `partials/topbar.php`,
`partials/sidebar.php` et `partials/scripts.php`. Les écrans sont dans `views/back/pages/`.
La base CSS commune (`assets/front/css/style.css`) est chargée une seule fois, puis
`assets/back/css/style.css` (mise en page back) et `labtrack.css` (jetons clair/sombre)
prennent le relais. `theme-init.js` applique le thème avant le rendu et gère le bouton
de bascule de la topbar ; le menu latéral se replie sur mobile via `admin.js`.

### Écrans d’authentification

Côté front, `views/front/auth_layout.php` est un layout autonome (sans navbar ni
footer) utilisé par `login`, `register`, `forgot-password` et `reset-password`.
Ces écrans et la connexion admin partagent la même feuille `assets/front/css/auth.css`
(écran splitté : panneau d’information à gauche, formulaire à droite). Les jetons
`--auth-*` sont remappés sur le thème clair/sombre par `labtrack.css`.

### Module famille

`FamilyController` appelle `FamilyModel` (PDO ou `storage/families.json`) :
création d'une fiche, ajout de membres, suppression, et carte publique par jeton
(`?page=family/public&token=...`) avec QR code (`config/QrCode.php`).
Les vues sont `views/front/family*.php` et les partiels dans `views/front/family/`.

---

## 3. Sécurité

| Mesure | Où |
| --- | --- |
| `password_hash()` / `password_verify()` | `models/UserModel.php` |
| Requêtes préparées | `models/Model.php` |
| `session_regenerate_id(true)` | `controllers/AuthController.php` |
| `session_destroy()` + cookie expiré | `AuthController::logout()` |
| CSRF | `config/routes.php` + `Controller::checkCsrf()` |
| XSS | `e()` dans toutes les vues |
| Hash non exposé | `public_user()` |
| Back office Admin uniquement | `index.php` + `AdminController` |
| Dernier admin non supprimable | `UserModel::remove()` |
| Rôle forcé à Conducteur à l'inscription | `UserModel::create()` sans option `admin` |

---

## 4. Stockage

| Données | Où |
| --- | --- |
| Utilisateurs | `smartpark.users` ou `storage/users.json` |
| Familles | `smartpark.families` ou `storage/families.json` |
| Session | `$_SESSION['user']` |
| Mails simulés | `storage/mail.log` (`config/Mailer.php` + `mail.local.php`) |
| Erreurs PDO | `storage/db-error.log` |

---

## 5. Validation

- Client : `assets/front/js/form-validation.js` (`data-rule="required email name password"`).
- Serveur : `AdminController::saveUser()`, `AuthController::register()`, `FamilyController::save()`.
- Back office : `assets/back/js/users.js` (confirmations) et `admin.js` (onglets de la démo statique).

---

## 6. Limites connues (à dire oralement)

- Paiement simulé ; mails non envoyés (écrits dans `storage/mail.log`).
- Réinitialisation sans token signé.
- QR local = visuel de démonstration ; `QrCode::url()` dépend d'un service externe.
- HTTPS et limitation des tentatives de connexion à prévoir en production.
