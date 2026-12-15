# 01 — Maamoun · Module Parking

> **Branche :** `01-Maamoun-Parking`
> **Module :** Parkings + billets (`parking_records` + `parking_tickets`)
> **Pages :** `?page=parkings/manage` · `?page=admin/parkings` · `?page=admin/parking-tickets`

## 1. Les fichiers de TON module

| Type | Fichier |
| --- | --- |
| Modèle catalogue | `mvc/models/ParkingModel.php` |
| Modèle CRUD | `mvc/models/ParkingRecordModel.php` |
| Modèle billets | `mvc/models/TicketModel.php` |
| Contrôleur parkings | `mvc/controllers/ParkingController.php` |
| Contrôleur billets (back) | `mvc/controllers/ParkingTicketController.php` |
| Vue front | `mvc/views/front/modules/parking/manage.php` |
| Vue back parking | `mvc/views/back/modules/parking/manage.php` |
| Vue back billets | `mvc/views/back/modules/parking_ticket/manage.php` |
| JS | `assets/front/js/parking.js` |

> Les fichiers **partagés** (`config/routes.php`, `database.sql`, `sidebar.php`,
> `docs/`) contiennent aussi tes lignes : ne les modifie pas seul, demande à Iyeed.

## 2. Avant de travailler

```bash
git fetch origin --prune
git checkout 01-Maamoun-Parking
git pull origin 01-Maamoun-Parking
git merge main
git status
```

Si `git status` affiche des fichiers d'un autre module : **ne les ajoute pas**.

## 3. Commit + push

```bash
# 1) vérifier la syntaxe PHP
php -l mvc/models/ParkingRecordModel.php
php -l mvc/controllers/ParkingController.php
php -l mvc/controllers/ParkingTicketController.php

# 2) ajouter uniquement TON module
git add mvc/models/ParkingModel.php mvc/models/ParkingRecordModel.php mvc/models/TicketModel.php
git add mvc/controllers/ParkingController.php mvc/controllers/ParkingTicketController.php
git add mvc/views/front/modules/parking mvc/views/back/modules/parking mvc/views/back/modules/parking_ticket
git add assets/front/js/parking.js

# 3) commit
git commit -m "feat(parking): CRUD parkings, validation et billets back office"

# 4) push sur TA branche
git push origin 01-Maamoun-Parking
```

Messages de commit conseillés :

- `feat(parking): CRUD parkings en MVC + jointure users`
- `feat(parking): validation capacité 1-500, ville fermée et nom sans chiffres`
- `feat(parking): gestion back office des billets`
- `fix(parking): blocage suppression si billets ou réservations`

## 4. Merge dans `main`

### Méthode recommandée (Pull Request)

1. Ouvrir :
   `https://github.com/iyeed11h/smartparkV2/compare/main...01-Maamoun-Parking?expand=1`
2. **base = `main`**, **compare = `01-Maamoun-Parking`**.
3. **Create pull request** → titre `Module Parking — CRUD + billets`.
4. **Merge pull request** → **Confirm merge**.
5. Ne pas supprimer la branche.

### Méthode locale

```bash
git checkout main
git pull origin main
git merge --no-ff 01-Maamoun-Parking -m "merge: module parking"
git push origin main
```

## 5. Après le merge

```bash
git checkout 01-Maamoun-Parking
git merge main
git push origin 01-Maamoun-Parking
```

## 6. Checklist avant de pousser

- [ ] `?page=parkings/manage` : créer, modifier, supprimer un parking
- [ ] `?page=admin/parkings` : Admin seulement, propriétaire affiché (jointure)
- [ ] `?page=admin/parking-tickets` : filtres, annulation, suppression
- [ ] Capacité : saisie libre 1 → 500 (pas de flèches)
- [ ] Nom 3–80 caractères **sans chiffres**, ville dans la liste tunisienne
- [ ] Suppression refusée si le parking a des billets ou des réservations
- [ ] `git status` ne contient que tes fichiers
- [ ] Aucun `storage/*.json` ni `config/ai.local.php` dans le commit
