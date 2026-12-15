# 02 — Aziz Ben Ahmed · Réservation / Paiement

> **Branche :** `02-Aziz-Reservation-Paiement`
> **Module :** Réservations + remboursements (`reservation_records` + `remboursement_records`)
> **Pages :** `?page=reservation/manage` · `?page=admin/reservation` · `?page=admin/remboursements`

## 1. Les fichiers de TON module

| Type | Fichier |
| --- | --- |
| Modèle catalogue | `mvc/models/ReservationModel.php` |
| Modèle CRUD | `mvc/models/ReservationRecordModel.php` |
| Modèle remboursements | `mvc/models/RemboursementRecordModel.php` |
| Contrôleur réservations | `mvc/controllers/ReservationController.php` |
| Contrôleur remboursements | `mvc/controllers/RemboursementController.php` |
| Vue front | `mvc/views/front/modules/reservation/manage.php` |
| Vue back réservation | `mvc/views/back/modules/reservation/manage.php` |
| Vue back remboursement | `mvc/views/back/modules/remboursement/manage.php` |
| JS | `assets/front/js/reservations.js`, `assets/front/js/payment.js`, `assets/front/js/refunds.js` |

> Les fichiers **partagés** (`config/routes.php`, `database.sql`, `sidebar.php`,
> `docs/`) contiennent aussi tes lignes : ne les modifie pas seul, demande à Iyeed.

## 2. Avant de travailler

```bash
git fetch origin --prune
git checkout 02-Aziz-Reservation-Paiement
git pull origin 02-Aziz-Reservation-Paiement
git merge main
git status
```

Si `git status` affiche des fichiers d'un autre module : **ne les ajoute pas**.

## 3. Commit + push

```bash
# 1) vérifier la syntaxe PHP
php -l mvc/models/ReservationRecordModel.php
php -l mvc/models/RemboursementRecordModel.php
php -l mvc/controllers/ReservationController.php
php -l mvc/controllers/RemboursementController.php

# 2) ajouter uniquement TON module
git add mvc/models/ReservationModel.php mvc/models/ReservationRecordModel.php mvc/models/RemboursementRecordModel.php
git add mvc/controllers/ReservationController.php mvc/controllers/RemboursementController.php
git add mvc/views/front/modules/reservation mvc/views/back/modules/reservation mvc/views/back/modules/remboursement
git add assets/front/js/reservations.js assets/front/js/payment.js assets/front/js/refunds.js

# 3) commit
git commit -m "feat(reservation): CRUD réservation, paiement et remboursements"

# 4) push sur TA branche
git push origin 02-Aziz-Reservation-Paiement
```

Messages de commit conseillés :

- `feat(reservation): CRUD réservation MVC + jointure users`
- `feat(reservation): paiement et règle réservation Payée non supprimable`
- `feat(remboursement): demande, acceptation et calcul 100/50/0 %`
- `fix(reservation): validation place A01-D10 et date future`

## 4. Merge dans `main`

### Méthode recommandée (Pull Request)

1. Ouvrir :
   `https://github.com/iyeed11h/smartparkV2/compare/main...02-Aziz-Reservation-Paiement?expand=1`
2. **base = `main`**, **compare = `02-Aziz-Reservation-Paiement`**.
3. **Create pull request** → titre `Module Réservation — CRUD + paiement + remboursement`.
4. **Merge pull request** → **Confirm merge**.
5. Ne pas supprimer la branche.

### Méthode locale

```bash
git checkout main
git pull origin main
git merge --no-ff 02-Aziz-Reservation-Paiement -m "merge: module reservation"
git push origin main
```

## 5. Après le merge

```bash
git checkout 02-Aziz-Reservation-Paiement
git merge main
git push origin 02-Aziz-Reservation-Paiement
```

## 6. Checklist avant de pousser

- [ ] `?page=reservation/manage` : créer, modifier, supprimer
- [ ] `?page=admin/reservation` : Admin seulement, propriétaire affiché (jointure)
- [ ] Place `A01` → `D10`, date future, montant > 0, paiement admis
- [ ] Réservation **Payée** non supprimable
- [ ] Remboursement : 100 % ≥ 48 h, 50 % entre 24 h et 48 h, 0 % < 24 h
- [ ] Un seul remboursement par réservation
- [ ] `git status` ne contient que tes fichiers
- [ ] Aucun `storage/*.json` ni `config/ai.local.php` dans le commit
