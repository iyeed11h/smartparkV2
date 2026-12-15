# Mes tâches — Iyeed

> **Membre :** Iyeed
> **Branche :** `03-iyeed`
> **Modules :** Services · Utilisateurs · Intégration · Sécurité & sessions
> **Board :** <https://github.com/users/iyeed11h/projects/1/views/>
>
> Légende : ✅ fait · 🔄 en cours · ⬜ à faire

## 0. Vue d'ensemble

| Lot | Tâches | Statut |
| --- | :-: | :-: |
| A. Module Services (front) | 6 | ✅ |
| B. Module Services (back office) | 6 | ✅ |
| C. Réservations de services (2ᵉ table) | 5 | ✅ |
| D. Intégration du projet | 8 | ✅ |
| E. Sécurité & sessions | 5 | ✅ |
| F. Module Utilisateurs | 4 | ✅ |
| G. Fonctionnalités transverses | 5 | ✅ |
| H. Documentation & board | 5 | ✅ |
| I. Tests & démo | 6 | ✅ |
| **Total** | **50** | **✅ 50 / 50** |

---

## A. Module Services — front conducteur

- [x] Catalogue `?page=services` alimenté par la **BDD** (`service_records`), pas codé en dur
- [x] Modèle catalogue : `mvc/models/ServiceModel.php` (`allWithOwner()`, `history()`, `decorate()`, `demoCatalog()`)
- [x] Modèle CRUD : `mvc/models/ServiceRecordModel.php` (PDO + repli JSON, jointure `users`)
- [x] Contrôleur : `mvc/controllers/ServicesController.php` (`manage`, `save`, `delete`)
- [x] Vue : `mvc/views/front/modules/service/manage.php` (formulaire + tableau partagés)
- [x] JS : `assets/front/js/services.js` (filtres, recherche, compteur)

## B. Module Services — back office (Admin)

- [x] `?page=admin/service` : `adminManage()` → **tous** les services
- [x] Colonne **Propriétaire** (jointure `INNER JOIN users`)
- [x] Créer / modifier / supprimer depuis le back office
- [x] Règle métier : service **Énergie** non supprimable
- [x] Règle métier : service **déjà réservé** non supprimable (`canDelete()`)
- [x] Vue : `mvc/views/back/modules/service/manage.php`

## C. Réservations de services — 2ᵉ table

- [x] Table `service_reservations` (SQL + seeds)
- [x] Modèle : `mvc/models/ServiceReservationRecordModel.php`
- [x] Contrôleur : `mvc/controllers/ServiceReservationController.php`
- [x] Pages : `?page=service-reservations/manage` et `?page=admin/service-reservations`
- [x] Double jointure : `users` (propriétaire) + `service_records` (service)

## D. Intégration du projet (lot Iyeed)

- [x] `config/routes.php` : toutes les routes `?page=` des 6 modules + rôles
- [x] `database.sql` : schéma complet + seeds de démonstration
- [x] `mvc/views/back/partials/sidebar.php` : liens back office par module
- [x] Formulaires partagés : `mvc/views/front/modules/_form.php`, `_table.php` (back idem)
- [x] Validation partagée : `assets/js/module.validation.js` (+ `form-validation.js`)
- [x] Thème clair / sombre : `theme.css`, `labtrack.css`, `theme-init.js`
- [x] Accès aux modules réservé aux utilisateurs **connectés**
- [x] Merge des 6 modules dans `main` + résolution des conflits

## E. Sécurité & sessions — branche `feature/security-sessions`

- [x] **CSRF** : `csrf_token()`, `csrf_field()`, `verify_csrf()` (`hash_equals`), `checkCsrf()`
- [x] **Sessions** : `session_regenerate_id(true)` après connexion / inscription / mot de passe
- [x] **Déconnexion** : `logout()` vide la session, expire le cookie, `session_destroy()`
- [x] **Rôles** : table de routes + garde centrale dans `index.php` + `requireAdmin()`
- [x] Session sans secret : `public_user()` (jamais de mot de passe)

> Détail complet : [`SECURITY_SESSIONS.md`](SECURITY_SESSIONS.md)

## F. Module Utilisateurs

- [x] `mvc/controllers/UserController.php` : CRUD utilisateurs (Admin)
- [x] Vues `mvc/views/back/modules/users/` (`manage.php`, `form.php`, `password_requests.php`)
- [x] Rôles : `Admin`, `Agent`, `Conducteur` + `toggleStatus()`
- [x] Réinitialisation de mot de passe (`PasswordResetController`)

## G. Fonctionnalités transverses

- [x] Carte interactive Leaflet (`assets/front/js/map.js`)
- [x] Billets QR + validation (`TicketModel`, `TicketController`, `vendor/qrcode`)
- [x] Console Agent (`AgentController`, `mvc/views/front/pages/agent.php`)
- [x] Analytics admin + export CSV (`AnalyticsModel`, `AnalyticsController`)
- [x] Centre de notifications + cloche (`NotificationModel`, `NotificationController`)

## H. Documentation & board

- [x] `docs/CRITERES_VALIDATION.md`, `docs/REGLES_METIER.md`, `docs/FONCTIONNALITES.md`
- [x] `docs/ARCHITECTURE_EXPLICATION.md`, `docs/DB_INSTALL.md`
- [x] `docs/IA_TRANSPARENCE.md` (niveau **N3**)
- [x] Guides Git : `docs/GIT/` (un fichier par membre) + `03-iyeed` (partie seule)
- [x] Cartes Project Board (une vue par membre)

## I. Tests & démo

- [x] `php -l` sur **123** fichiers → 0 erreur
- [x] 14 pages **admin** → HTTP 200, aucune erreur PHP
- [x] 9 pages **conducteur** → HTTP 200
- [x] `?page=services` : catalogue BDD + JSON + scripts OK
- [x] `user@smartpark.tn` refusé sur `?page=admin/*`
- [x] `?page=logout` déconnecte réellement (front + back)

---

## Mes commits (extrait)

| Commit | Sujet |
| --- | --- |
| `a210be4` | feat(security): garde d'accès par rôle, CSRF et session durable |
| `b1843b8` | merge: intégrer security-sessions dans `main` |
| `45a6c59` | feat(security): thème clair/sombre + navbar partagée |
| `44c3025` | Merge `origin/03-Iyeed-Services` (catalogue services BDD) |
| `69f15f5` | feat(integration): parking, abonnement, véhicules, remboursements + guides Git |
| `9c769a3` | docs(git): guides push + merge par membre |
| `e917044` | docs(security): enregistrer `feature/security-sessions` |

## Ce qui reste (optionnel)

- ⬜ Carte Project Board pour `parking_tickets` et `subscription_logs`
- ⬜ Script de démo 2 min (module Services + 2 tables liées)
- ⬜ Captures d'écran pour le dossier de validation
