# Branche `feature/user-backoffice` — Back office (Youcef)

> **Branche :** `feature/user-backoffice`
> **Membre :** Youcef
> **Statut :** ✅ fusionnée dans `main` (Pull Request **#1**, merge `522fe47`)
> **Sujet :** tableau de bord admin, CRUD utilisateurs, rôles, thème back office
> **Commit :** `35152b6` (2026-11-28)

## 1. Ce que la branche contient

| Fichier apporté | Rôle |
| --- | --- |
| `controllers/AdminController.php` | tableau de bord (stats des modules) |
| `assets/back/css/labtrack.css` | charte graphique du back office |
| `assets/back/css/style.css` | styles complémentaires |
| `assets/back/js/admin.js` | interactions du back office |
| `assets/back/js/users.js` | actions du CRUD utilisateurs |
| `assets/back/js/theme-init.js` | thème clair / sombre |
| `views/back/...` | layout, sidebar, pages et formulaires |

## 2. Où vit le code aujourd'hui

| Fichier | Rôle |
| --- | --- |
| `mvc/controllers/AdminController.php` | `dashboard()` : compteurs par module + demandes en attente |
| `mvc/controllers/UserController.php` | `index()`, `form()`, `save()`, `delete()`, `toggle()` |
| `mvc/views/back/layout.php` | squelette du back office |
| `mvc/views/back/pages/dashboard.php` | tableau de bord |
| `mvc/views/back/pages/login.php` | connexion administration |
| `mvc/views/back/modules/users/manage.php` | tableau des utilisateurs |
| `mvc/views/back/modules/users/form.php` | création / modification |
| `mvc/views/back/modules/users/password_requests.php` | demandes de réinitialisation |
| `mvc/views/back/partials/sidebar.php` | navigation par module |
| `mvc/views/back/partials/topbar.php`, `head.php`, `scripts.php` | en-tête, thème, scripts |
| `assets/back/css/labtrack.css`, `premium.css` | design back office |
| `assets/back/js/admin.js`, `users.js`, `theme-init.js` | interactions + thème |

## 3. Le tableau de bord

```php
public function dashboard() {
    $modules = $this->modules();          // compte les lignes de chaque module
    $recordsTotal = 0;
    foreach ($modules as $module) { $recordsTotal += (int) $module['count']; }

    $pending = PasswordResetModel::pending();   // demandes « En attente »
    ...
}
```

Il affiche :

- le **nombre d'enregistrements** de chaque module (parkings, réservations,
  services, abonnements, véhicules, réclamations…) ;
- le **total** ;
- les **demandes de réinitialisation** en attente (5 dernières) ;
- les raccourcis vers les pages `?page=admin/...`.

## 4. CRUD utilisateurs (`UserController`)

| Action | URL | Détail |
| --- | --- | --- |
| Liste | `?page=admin/users` | tous les comptes + rôle + statut |
| Créer / modifier | `?page=admin/users/create`, `?page=admin/users/edit` | formulaire + `UserModel::validate()` |
| Enregistrer | `?page=admin/users/save` | `checkCsrf()` puis create / update |
| Supprimer | `?page=admin/users/delete` | confirmation + CSRF |
| Activer / désactiver | `?page=admin/users/toggle` | `toggleStatus()` |
| Mot de passe | `?page=admin/users` | `resetPassword()` (haché) |

> Toutes ces pages sont **Admin uniquement** : `require_role(array('Admin'))`
> dans `index.php` + `requireAdmin()` dans le contrôleur.

## 5. Thème clair / sombre

- `assets/back/js/theme-init.js` applique le thème **avant** le rendu
  (pas de flash blanc) ;
- préférence conservée dans `localStorage['smartpark:theme']` ;
- le front utilise **la même clé** → cohérence entre les deux espaces ;
- `labtrack.css` définit les variables de couleur des deux thèmes.

## 6. Démonstration

1. `?page=admin/login` → `admin@smartpark.tn / admin123`.
2. `?page=admin` → tableau de bord : compteurs par module + demandes en attente.
3. `?page=admin/users` → tableau des comptes (rôle, statut).
4. Créer un utilisateur → rôle **Conducteur** par défaut, e-mail unique exigé.
5. Modifier un utilisateur → changer le rôle en **Agent** → reconnexion : l'Agent
   accède à `?page=agent` mais **pas** à `?page=admin/users`.
6. Cliquer sur le bouton de thème → clair / sombre, préférence conservée.
7. Se connecter avec `user@smartpark.tn` sur `?page=admin/login` → **refusé**.

## 7. Correspondance avec la grille

| Critère | Preuve |
| --- | --- |
| Back office | `mvc/views/back/*` + `AdminController` |
| CRUD utilisateurs | `UserController` : create / edit / delete / toggle |
| Rôles | Admin / Agent / Conducteur + `requireAdmin()` |
| Sécurité | CSRF sur chaque POST + session |
| Ergonomie | sidebar par module, topbar, thème clair / sombre |
| Tableau de bord | compteurs par module + demandes en attente |

## 8. Rappel

- Branche **fusionnée** dans `main` : ne pas la merger une deuxième fois.
- Le code de référence est celui de `main` (chemins `mvc/...`).
- Les modules CRUD (parkings, services, abonnements…) ont **leur propre**
  back office : voir `TACHES_BACKOFFICE.md` de ton dossier.
- Pour revoir la branche : `git log --oneline feature/user-backoffice`.
