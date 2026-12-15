# 05 — Amen Allah · Module Véhicules

> **Branche :** `05-AmenAllah-Vehicules`
> **Module :** Véhicules + documents (`vehicle_records` + `vehicle_documents`)
> **Pages :** `?page=vehicule/manage` · `?page=admin/vehicule` · `?page=admin/vehicule-documents`

## 1. Les fichiers de TON module

| Type | Fichier |
| --- | --- |
| Modèle catalogue | `mvc/models/VehicleModel.php` |
| Modèle CRUD | `mvc/models/VehicleRecordModel.php` |
| Modèle documents (2e table) | `mvc/models/VehicleDocumentRecordModel.php` |
| Contrôleur véhicules | `mvc/controllers/VehicleController.php` |
| Contrôleur documents | `mvc/controllers/VehicleDocumentController.php` |
| Vue front véhicule | `mvc/views/front/modules/vehicule/` (`manage.php`, `_form.php`, `_table.php`) |
| Vue front documents | `mvc/views/front/modules/vehicule_document/manage.php` |
| Vue back véhicule | `mvc/views/back/modules/vehicule/` (`manage.php`, `_form.php`, `_table.php`) |
| Vue back documents | `mvc/views/back/modules/vehicule_document/manage.php` |
| JS | `assets/front/js/vehicles.js`, `assets/js/vehicle.form.js` |

> Les fichiers **partagés** (`config/routes.php`, `database.sql`, `sidebar.php`,
> `docs/`) contiennent aussi tes lignes : ne les modifie pas seul, demande à Iyeed.

## 2. Avant de travailler

```bash
git fetch origin --prune
git checkout 05-AmenAllah-Vehicules
git merge main
git status
```

## 3. Commit + push

```bash
# 1) vérifier la syntaxe PHP
php -l mvc/models/VehicleRecordModel.php
php -l mvc/models/VehicleDocumentRecordModel.php
php -l mvc/controllers/VehicleController.php
php -l mvc/controllers/VehicleDocumentController.php

# 2) ajouter uniquement TON module
git add mvc/models/VehicleModel.php mvc/models/VehicleRecordModel.php mvc/models/VehicleDocumentRecordModel.php
git add mvc/controllers/VehicleController.php mvc/controllers/VehicleDocumentController.php
git add mvc/views/front/modules/vehicule mvc/views/front/modules/vehicule_document
git add mvc/views/back/modules/vehicule mvc/views/back/modules/vehicule_document
git add assets/front/js/vehicles.js assets/js/vehicle.form.js

# 3) commit
git commit -m "feat(vehicule): CRUD véhicules + documents et validation"

# 4) push sur TA branche
git push origin 05-AmenAllah-Vehicules
```

Messages de commit conseillés :

- `feat(vehicule): CRUD véhicule MVC + jointure users`
- `feat(vehicule): plaque unique par conducteur + véhicule principal protégé`
- `feat(vehicule): 2e table vehicle_documents + back office`
- `fix(vehicule): marque dans le catalogue et validation JS/PHP`

## 4. Merge dans `main`

### Méthode recommandée (Pull Request)

1. Ouvrir :
   `https://github.com/iyeed11h/smartparkV2/compare/main...05-AmenAllah-Vehicules?expand=1`
2. **base = `main`**, **compare = `05-AmenAllah-Vehicules`**.
3. **Create pull request** → titre `Module Véhicules — CRUD + documents`.
4. **Merge pull request** → **Confirm merge**.
5. Ne pas supprimer la branche.

### Méthode locale

```bash
git checkout main
git pull origin main
git merge --no-ff 05-AmenAllah-Vehicules -m "merge: module vehicules"
git push origin main
```

## 5. Après le merge

```bash
git checkout 05-AmenAllah-Vehicules
git merge main
git push origin 05-AmenAllah-Vehicules
```

## 6. Checklist avant de pousser

- [ ] `?page=vehicule/manage` : créer, modifier, supprimer
- [ ] `?page=admin/vehicule` : Admin seulement, propriétaire affiché (jointure)
- [ ] Plaque 4–20 caractères, **unique par conducteur**
- [ ] Marque choisie dans le catalogue, type et rôle fermés
- [ ] Véhicule **Principal** non supprimable
- [ ] `?page=vehicule-documents/manage` et `?page=admin/vehicule-documents`
- [ ] Véhicule avec documents non supprimable
- [ ] `git status` ne contient que tes fichiers
- [ ] Aucun `storage/*.json` ni `config/ai.local.php` dans le commit
