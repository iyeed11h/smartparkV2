# 04 — Adem · Module Abonnement

> **Branche :** `04-Adem-Abonnement`
> **Module :** Abonnements + journal (`subscription_records` + `subscription_logs`)
> **Pages :** `?page=abonnements/manage` · `?page=admin/abonnements` · `?page=admin/abonnement-logs`

## 1. Les fichiers de TON module

| Type | Fichier |
| --- | --- |
| Modèle catalogue | `mvc/models/SubscriptionModel.php` |
| Modèle CRUD | `mvc/models/SubscriptionRecordModel.php` |
| Modèle journal (2e table) | `mvc/models/SubscriptionLogRecordModel.php` |
| Contrôleur abonnements | `mvc/controllers/SubscriptionController.php` |
| Contrôleur journal | `mvc/controllers/SubscriptionLogController.php` |
| Vue front abonnement | `mvc/views/front/modules/abonnement/manage.php` |
| Vue front journal | `mvc/views/front/modules/abonnement_log/manage.php` |
| Vue back abonnement | `mvc/views/back/modules/abonnement/manage.php` |
| Vue back journal | `mvc/views/back/modules/abonnement_log/manage.php` |
| JS | `assets/front/js/subscription.js` |

> Les fichiers **partagés** (`config/routes.php`, `database.sql`, `sidebar.php`,
> `docs/`) contiennent aussi tes lignes : ne les modifie pas seul, demande à Iyeed.

## 2. Avant de travailler

```bash
git fetch origin --prune
git checkout 04-Adem-Abonnement
git merge main
git status
```

> Ta branche peut être en retard sur `main` : le `git merge main` la remet à jour
> avant de commencer.

## 3. Commit + push

```bash
# 1) vérifier la syntaxe PHP
php -l mvc/models/SubscriptionRecordModel.php
php -l mvc/models/SubscriptionLogRecordModel.php
php -l mvc/controllers/SubscriptionController.php
php -l mvc/controllers/SubscriptionLogController.php

# 2) ajouter uniquement TON module
git add mvc/models/SubscriptionModel.php mvc/models/SubscriptionRecordModel.php mvc/models/SubscriptionLogRecordModel.php
git add mvc/controllers/SubscriptionController.php mvc/controllers/SubscriptionLogController.php
git add mvc/views/front/modules/abonnement mvc/views/front/modules/abonnement_log
git add mvc/views/back/modules/abonnement mvc/views/back/modules/abonnement_log
git add assets/front/js/subscription.js

# 3) commit
git commit -m "feat(abonnement): CRUD abonnement + journal subscription_logs"

# 4) push sur TA branche
git push origin 04-Adem-Abonnement
```

Messages de commit conseillés :

- `feat(abonnement): plans et abonnement en MVC`
- `feat(crud): CRUD abonnement PDO/JSON, jointure users, validation et back office`
- `feat(abonnement): 2e table journal subscription_logs + back office`
- `fix(abonnement): blocage suppression si actif ou journalisé`

## 4. Merge dans `main`

### Méthode recommandée (Pull Request)

1. Ouvrir :
   `https://github.com/iyeed11h/smartparkV2/compare/main...04-Adem-Abonnement?expand=1`
2. **base = `main`**, **compare = `04-Adem-Abonnement`**.
3. **Create pull request** → titre `Module Abonnement — CRUD + journal`.
4. **Merge pull request** → **Confirm merge**.
5. Ne pas supprimer la branche.

### Méthode locale

```bash
git checkout main
git pull origin main
git merge --no-ff 04-Adem-Abonnement -m "merge: module abonnement"
git push origin main
```

## 5. Après le merge

```bash
git checkout 04-Adem-Abonnement
git merge main
git push origin 04-Adem-Abonnement
```

## 6. Checklist avant de pousser

- [ ] `?page=abonnements/manage` : créer, modifier, supprimer
- [ ] `?page=admin/abonnements` : Admin seulement, propriétaire affiché (jointure)
- [ ] Formule fermée, prix > 0, date valide, statut fermé
- [ ] Abonnement **Actif** non supprimable
- [ ] `?page=abonnement-logs/manage` et `?page=admin/abonnement-logs`
- [ ] Journal : abonnement existant, date non future, détails 5–255
- [ ] Conducteur limité à **ses** abonnements
- [ ] Abonnement avec journal non supprimable
- [ ] `git status` ne contient que tes fichiers
- [ ] Aucun `storage/*.json` ni `config/ai.local.php` dans le commit
