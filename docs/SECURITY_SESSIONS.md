# Branche `feature/security-sessions` — Sécurité & sessions (Iyeed)

> **Branche d'origine :** `feature/security-sessions`
> **Auteur :** Iyeed
> **Statut :** ✅ fusionnée dans `main` (merge `b1843b8`)
> **Sujet :** jetons CSRF, sessions, contrôle d'accès par rôle, déconnexion
>
> Ce fichier est **l'enregistrement de la branche**. Le code actif, lui, est dans
> `main` (et dans le dossier `03-Iyeed-Services` de la répartition). Cette branche
> ne se merge plus : elle sert d'archive et de preuve pour la soutenance.

## 1. À quoi sert cette branche

Elle regroupe les **4 protections transverses** du projet, utilisées par les
6 modules :

1. **Jeton CSRF** sur tous les formulaires POST.
2. **Sessions** : régénération de l'identifiant après connexion (anti-fixation)
   et déconnexion réelle.
3. **Contrôle d'accès par rôle** : Admin / Agent / Conducteur, avec une garde
   centrale dans le front controller.
4. **404 centralisée** et **échappement HTML** des sorties.

## 2. Où vit le code aujourd'hui

| Fichier | Ce qu'il contient |
| --- | --- |
| `config/routes.php` | table des routes `?page=` + `csrf_token()`, `csrf_field()`, `verify_csrf()`, `has_role()`, `permissions_matrix()`, `can()`, `require_role()`, `public_user()` |
| `index.php` | `session_start()`, résolution de la route, **garde d'accès**, page 404 |
| `mvc/controllers/Controller.php` | `checkCsrf()`, `requireAdmin()`, `requireLogin()` (contrôleur de base) |
| `mvc/controllers/AuthController.php` | `session_regenerate_id(true)` après connexion / inscription / mot de passe, `logout()` |
| `mvc/views/**` | `csrf_field()` dans les **31** formulaires POST |
| `mvc/views/*/includes/head.php` | `<meta name="csrf-token">` pour les appels `fetch()` en JS |

> À l'époque de la branche, l'arborescence était `controllers/`, `views/`.
> Le code a ensuite été déplacé dans `mvc/controllers/`, `mvc/views/` **sans
> changer la logique**.

## 3. Jeton CSRF

```php
/* config/routes.php */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf() {
    $sent = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    return is_string($sent) && hash_equals(csrf_token(), $sent);
}
```

- Jeton **aléatoire de 32 octets** (`random_bytes`), stocké en session.
- Comparaison avec **`hash_equals()`** : pas d'attaque temporelle.
- `Controller::checkCsrf()` est appelé au début de **chaque action POST** :

```php
protected function checkCsrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verify_csrf()) {
        http_response_code(403);
        echo 'Jeton CSRF invalide.';
        exit;
    }
}
```

- Contrôleurs qui appellent `checkCsrf()` : `AuthController`, `FrontController`,
  `UserController`, `PasswordResetController`, `ModuleCrudController`,
  `ServicesController`, `VehicleController`, `ComplaintController`,
  `ReservationController`, `RemboursementController`, `ParkingTicketController`.

## 4. Sessions

| Moment | Code |
| --- | --- |
| Démarrage | `index.php` → `session_start()` (une seule fois) |
| Connexion front | `AuthController::login()` → `session_regenerate_id(true)` |
| Inscription | `AuthController::register()` → `session_regenerate_id(true)` |
| Mot de passe | `AuthController` (reset) → `session_regenerate_id(true)` |
| Déconnexion | `AuthController::logout()` → `$_SESSION = array()`, cookie expiré, `session_destroy()` |

Résultat :

- **anti-fixation de session** : l'identifiant `PHPSESSID` change après connexion ;
- **déconnexion totale** : front + back office, plus aucun lien Admin visible ;
- la session ne stocke que `public_user()` : `id`, `name`, `email`, `role`,
  `status`, `created` — **jamais le mot de passe**.

## 5. Contrôle d'accès par rôle

Chaque route déclare les rôles autorisés (`null` = public) :

```php
'admin'      => array('AdminController', 'dashboard', array('Admin')),
'agent'      => array('AgentController', 'console',   array('Admin', 'Agent')),
'reservations' => array('ReservationController', 'index', array('Admin','Agent','Conducteur')),
'login'      => array('AuthController', 'loginForm', null),
```

La garde est **centrale**, dans `index.php` :

```php
list($class, $method, $roles) = $definition;

/* Contrôle d'accès centralisé : le front ne voit jamais le back office. */
if ($roles && !has_role($roles)) {
    set_flash(t('access_denied'), 'error');
    redirect($page === 'admin/login' ? 'login'
        : ($roles === array('Admin') ? 'admin/login' : 'login'));
}
```

Matrice des permissions (`permissions_matrix()`) :

| Action | Admin | Agent | Conducteur |
| --- | :-: | :-: | :-: |
| `view` | ✅ | ✅ | ✅ |
| `create`, `edit`, `delete` | ✅ | ❌ | ❌ |
| `changeRole`, `toggleStatus`, `resetPassword` | ✅ | ❌ | ❌ |
| `accessAdmin`, `accessAnalytics` | ✅ | ❌ | ❌ |
| `accessAgent`, `scanTickets` | ✅ | ✅ | ❌ |

Double contrôle dans les contrôleurs :

- `require_role()` (fonction partagée) ;
- `Controller::requireAdmin()` — utilisé par **13** contrôleurs ;
- `Controller::requireLogin()` pour les pages privées.

## 6. Historique de la branche

| Commit | Date | Message |
| --- | --- | --- |
| `a210be4` | 2026-11-27 | feat(security): garde d'accès par rôle, CSRF et session durable |
| `b1843b8` | 2026-11-27 | merge: intégrer security-sessions (Iyeed) dans main |
| `9546f59` | 2026-11-30 | chore(integration): socle complet (front, mail, lang, vues back) |
| `45a6c59` | 2026-11-30 | feat(security): thème clair/sombre sur le front et navbar partagée |

Fichiers apportés par le merge `b1843b8` :

```
A  config/routes.php
A  controllers/Controller.php
A  index.php
A  views/front/includes/navbar.php
```

## 7. Comment le montrer à l'oral (3 minutes)

1. **Connexion** : `?page=login` → `user@smartpark.tn / user123`.
2. **Conducteur bloqué** : taper `?page=admin` → redirection vers `admin/login`
   (jamais le back office).
3. **Admin OK** : `admin@smartpark.tn / admin123` → `?page=admin` s'ouvre.
4. **Déconnexion** : `?page=logout` → session détruite, plus de lien Admin.
5. **CSRF** : soumettre un formulaire sans `csrf_token` (ou avec un jeton modifié)
   → **403 « Jeton CSRF invalide. »**
6. **Anti-fixation** : noter `PHPSESSID` avant / après connexion → l'identifiant
   a changé (`session_regenerate_id(true)`).

## 8. Correspondance avec la grille

| Critère | Preuve |
| --- | --- |
| Sécurité des formulaires | `csrf_field()` dans 31 vues + `checkCsrf()` dans 11 contrôleurs |
| Sessions | `session_regenerate_id(true)` ×3, `logout()` complet |
| Contrôle d'accès | table de routes avec rôles + garde `index.php` + `requireAdmin()` |
| Rôles Admin / Agent / Conducteur | `permissions_matrix()` + `can()` |
| Défense en profondeur | garde dans `index.php` **et** dans les contrôleurs |
| Sessions sans secret | `public_user()` : jamais de mot de passe en session |

## 9. Rappel

- Branche **fusionnée** : ne pas la merger une deuxième fois dans `main`.
- Le code de référence est dans `main` (`config/routes.php`, `index.php`,
  `mvc/controllers/Controller.php`, `mvc/controllers/AuthController.php`).
- Pour retrouver la branche : `git log --oneline feature/security-sessions`.
