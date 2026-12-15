# 06 — Youcef · Avis / Réclamations

> **Branche :** `06-Youcef-Avis-Reclamations`
> **Module :** Avis / réclamations (`complaint_records` liée à `users`)
> **Pages :** `?page=reclamations/manage` · `?page=admin/reclamations` · `?page=avis`

## 1. Les fichiers de TON module

| Type | Fichier |
| --- | --- |
| Modèle catalogue | `mvc/models/ComplaintModel.php` |
| Modèle CRUD | `mvc/models/ComplaintRecordModel.php` |
| Contrôleur | `mvc/controllers/ComplaintController.php` |
| Vue front CRUD | `mvc/views/front/modules/reclamation/manage.php` |
| Vue back | `mvc/views/back/modules/reclamation/manage.php` |
| Page avis | `mvc/views/front/pages/avis.php` |
| JS | `assets/front/js/complaints.js` |

> Les fichiers **partagés** (`config/routes.php`, `database.sql`, `sidebar.php`,
> `docs/`) contiennent aussi tes lignes : ne les modifie pas seul, demande à Iyeed.

## 2. Avant de travailler

```bash
git fetch origin --prune
git checkout 06-Youcef-Avis-Reclamations
git merge main
git status
```

Si la branche n'existe pas encore sur GitHub :

```bash
git checkout -b 06-Youcef-Avis-Reclamations
git push -u origin 06-Youcef-Avis-Reclamations
```

> La branche distante `Youcef-Avis-et-reclamations` est l'**ancienne** branche :
> ne pas la merger, travailler uniquement sur `06-Youcef-Avis-Reclamations`.

## 3. Commit + push

```bash
# 1) vérifier la syntaxe PHP
php -l mvc/models/ComplaintRecordModel.php
php -l mvc/controllers/ComplaintController.php

# 2) ajouter uniquement TON module
git add mvc/models/ComplaintModel.php mvc/models/ComplaintRecordModel.php
git add mvc/controllers/ComplaintController.php
git add mvc/views/front/modules/reclamation mvc/views/back/modules/reclamation
git add mvc/views/front/pages/avis.php
git add assets/front/js/complaints.js

# 3) commit
git commit -m "feat(reclamation): CRUD avis et réclamations + validation"

# 4) push sur TA branche
git push origin 06-Youcef-Avis-Reclamations
```

Messages de commit conseillés :

- `feat(reclamation): CRUD réclamation MVC + jointure users`
- `feat(reclamation): validation sujet, parking, priorité et statut`
- `fix(reclamation): réclamation non Résolue conservée`

## 4. Merge dans `main`

### Méthode recommandée (Pull Request)

1. Ouvrir :
   `https://github.com/iyeed11h/smartparkV2/compare/main...06-Youcef-Avis-Reclamations?expand=1`
2. **base = `main`**, **compare = `06-Youcef-Avis-Reclamations`**.
3. **Create pull request** → titre `Module Avis / Réclamations`.
4. **Merge pull request** → **Confirm merge**.
5. Ne pas supprimer la branche.

### Méthode locale

```bash
git checkout main
git pull origin main
git merge --no-ff 06-Youcef-Avis-Reclamations -m "merge: module reclamations"
git push origin main
```

## 5. Après le merge

```bash
git checkout 06-Youcef-Avis-Reclamations
git merge main
git push origin 06-Youcef-Avis-Reclamations
```

## 6. Checklist avant de pousser

- [ ] `?page=reclamations/manage` : créer, modifier, supprimer
- [ ] `?page=admin/reclamations` : Admin seulement, propriétaire affiché (jointure)
- [ ] Sujet ≥ 8 caractères, parking dans la liste fermée
- [ ] Priorité et statut dans les listes fermées
- [ ] Réclamation non **Résolue** non supprimable
- [ ] `?page=avis` affiche les avis / réclamations
- [ ] `git status` ne contient que tes fichiers
- [ ] Aucun `storage/*.json` ni `config/ai.local.php` dans le commit
