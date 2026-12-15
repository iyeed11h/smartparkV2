# 03 — Iyeed · Services + intégration

> **Branche :** `03-Iyeed-Services`
> **Statut :** ✅ module fusionné dans `main` via Pull Request
> **Module :** Services + réservations de services (`service_records` + `service_reservations`)
> **Pages :** `?page=service/manage` · `?page=admin/service` · `?page=admin/service-reservations`
> **Branche transverse :** `feature/security-sessions` → [`docs/SECURITY_SESSIONS.md`](../SECURITY_SESSIONS.md)
> **Tâches :** [`docs/TACHES_IYEED.md`](../TACHES_IYEED.md)

## 1. Les fichiers de TON module

| Type | Fichier |
| --- | --- |
| Modèle catalogue | `mvc/models/ServiceModel.php` |
| Modèle CRUD | `mvc/models/ServiceRecordModel.php` |
| Modèle 2e table | `mvc/models/ServiceReservationRecordModel.php` |
| Contrôleur services | `mvc/controllers/ServicesController.php` |
| Contrôleur réservations | `mvc/controllers/ServiceReservationController.php` |
| Vue front service | `mvc/views/front/modules/service/manage.php` |
| Vue front réservation | `mvc/views/front/modules/service_reservation/manage.php` |
| Vue back service | `mvc/views/back/modules/service/manage.php` |
| Vue back réservation | `mvc/views/back/modules/service_reservation/manage.php` |
| JS | `assets/front/js/services.js` |

## 2. Fichiers d'intégration (Iyeed uniquement)

| Fichier | Rôle |
| --- | --- |
| `config/routes.php` | toutes les routes `?page=` |
| `database.sql` | tables + données de démonstration |
| `index.php` | routeur, garde Admin |
| `mvc/views/back/partials/sidebar.php` | liens du back office |
| `mvc/views/front/modules/_form.php` | formulaire partagé front |
| `mvc/views/back/modules/_form.php` | formulaire partagé back |
| `mvc/views/back/modules/_table.php` | tableau partagé back |
| `assets/js/module.validation.js` | validation JS commune |
| `mvc/controllers/ModuleCrudController.php` | socle CRUD |
| `mvc/models/ModuleCrudModel.php` | socle CRUD + jointure |
| `assets/front/css/*`, `assets/back/css/*` | thème clair/sombre |

> Les autres membres ne modifient pas ces fichiers : ils passent par toi.

## 3. Avant de travailler

```bash
git fetch origin --prune
git checkout 03-Iyeed-Services
git pull origin 03-Iyeed-Services
git status
```

## 4. Commit + push

```bash
# 1) vérifier la syntaxe
php -l mvc/models/ServiceRecordModel.php
php -l mvc/models/ServiceReservationRecordModel.php
php -l mvc/controllers/ServicesController.php
php -l mvc/controllers/ServiceReservationController.php

# 2) module Services
git add mvc/models/ServiceModel.php mvc/models/ServiceRecordModel.php mvc/models/ServiceReservationRecordModel.php
git add mvc/controllers/ServicesController.php mvc/controllers/ServiceReservationController.php
git add mvc/views/front/modules/service mvc/views/front/modules/service_reservation
git add mvc/views/back/modules/service mvc/views/back/modules/service_reservation
git add assets/front/js/services.js

# 3) intégration (si modifiée)
git add config/routes.php database.sql index.php
git add mvc/views/back/partials/sidebar.php
git add mvc/views/front/modules/_form.php mvc/views/front/modules/_table.php
git add mvc/views/back/modules/_form.php mvc/views/back/modules/_table.php
git add assets/js/module.validation.js
git add mvc/controllers/ModuleCrudController.php mvc/models/ModuleCrudModel.php

# 4) commit + push
git commit -m "feat(services): CRUD services + réservations de services et intégration"
git push origin 03-Iyeed-Services
```

## 5. Merge dans `main`

### Méthode recommandée (Pull Request)

1. Ouvrir :
   `https://github.com/iyeed11h/smartparkV2/compare/main...03-Iyeed-Services?expand=1`
2. **base = `main`**, **compare = `03-Iyeed-Services`**.
3. **Create pull request** → titre `Module Services + intégration`.
4. **Merge pull request** → **Confirm merge**.
5. Ne pas supprimer la branche.

### Méthode locale

```bash
git checkout main
git pull origin main
git merge --no-ff 03-Iyeed-Services -m "merge: services + intégration"
git push origin main
```

## 6. Après le merge

```bash
git checkout 03-Iyeed-Services
git merge main
git push origin 03-Iyeed-Services
```

## 7. Checklist avant de pousser

- [ ] `?page=service/manage` et `?page=admin/service`
- [ ] `?page=service-reservations/manage` et `?page=admin/service-reservations`
- [ ] Nom = 3 lettres, catégorie fermée, prix 1–500, durée h/min
- [ ] Service déjà réservé non supprimable
- [ ] `?page=admin/service-reservations` : jointure `users` + `service_records`
- [ ] Theme clair/sombre OK, formulaires partagés OK
- [ ] `php -l` sur tous les fichiers touchés
- [ ] `git status` propre (hors `storage/*.json`)
