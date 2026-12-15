# 📋 Plan de validation — SmartPark

> Semaine du **lundi 7 au dimanche 13 décembre 2026** (adapte si la date exacte change).
> Objectif : arriver le jour J avec un `main` stable, un board à jour et une démo
> répétée. Document compagnon : [`PREPARATION_VALIDATION.md`](PREPARATION_VALIDATION.md)
> (questions/réponses) et [`CRITERES_VALIDATION.md`](CRITERES_VALIDATION.md) (grille).

---

## Partie 1 — Project Board (6 vues, une par membre)

### Lien officiel

**Board :** <https://github.com/users/iyeed11h/projects/1/views/>

> C'est un **project utilisateur** (projet n°1 de `iyeed11h`), pas un project de dépôt.
> Il est privé : il faut être connecté avec un compte qui a accès.

### Une vue par membre

Chaque membre a **sa vue**, en layout **Board**, groupée par **Status**, avec 3 colonnes :

| Ordre | Colonne | Signification |
| :-: | --- | --- |
| 1 | **To do** | tâche prévue, pas commencée |
| 2 | **In progress** | code commencé, pas encore testé |
| 3 | **Done** | code sur la branche, testé, démo OK (et mergé dans `main`) |

Vues à avoir :

- Vue — Maamoun
- Vue — Aziz
- Vue — Iyeed
- Vue — Adem
- Vue — Amen Allah
- Vue — Youcef
- *(optionnel)* Vue — Intégration / `main`

### Comment créer / vérifier une vue (clics exacts)

1. Ouvrir <https://github.com/users/iyeed11h/projects/1/views/>.
2. En haut à droite des onglets de vues → **+ New view**.
3. Nom : `Vue — Maamoun` (puis les autres).
4. **Layout** : `Board`.
5. **Group by** : `Status`.
6. Vérifier les colonnes : `To do`, `In progress`, `Done` (sinon **⚙ → Status → options**).
7. **Filter** : `assignee:maamoun` si les cartes sont assignées, sinon `label:membre-maamoun`.
8. Renommer la vue si besoin (menu `⋯ → Rename view`).
9. Répéter pour chaque membre.

### Filtres / libellés utiles

| Élément | Valeur |
| --- | --- |
| Filtre par personne | `assignee:@me` ou `assignee:<compte-github>` |
| Filtre par module | `label:module-parking`, `label:module-reservation`, `label:module-services`, `label:module-abonnement`, `label:module-vehicules`, `label:module-reclamations` |
| Filtre par membre (label) | `label:membre-maamoun`, `membre-aziz`, `membre-iyeed`, `membre-adem`, `membre-amen`, `membre-youcef` |
| Vue intégration | `label:integration` |

### Ce que chaque carte contient (3 lignes)

```text
Titre : [Module] — [fonctionnalité]

Ce que j'ai fait :
- fichiers principaux

Ce qui fonctionne :
- Route front : ?page=...
- Route back  : ?page=admin/...
- Test : ...

Ce qui reste (To do / In progress) :
- ...

Statut : To do | In progress | Done
```

### Règle de passage en Done

Une carte ne passe en **Done** que si **les 4 conditions** sont vraies :

1. le code est **poussé** sur la branche du membre ;
2. `php -l` ne renvoie **aucune erreur** ;
3. la démo fonctionne (route front + route back + une validation) ;
4. le module est **mergé dans `main`** (sinon reste `In progress` / `In review`).

---

## Partie 2 — Calendrier de la semaine

| Jour | Objectif | Actions | Responsable |
| --- | --- | --- | --- |
| **Lundi 7** | Gel du code | Chacun pousse sa branche, met sa vue à jour, vérifie `php -l` | Tous |
| **Mardi 8** | Merges | Fusion dans l'ordre : socle Iyeed → Maamoun → Youcef → Aziz → Amen Allah → Adem → final Iyeed | Iyeed |
| **Mercredi 9** | Tests complets | Parcours des 6 modules en front + back, refus d'accès, validation, jointure | Tous |
| **Jeudi 10** | Répétition | Chacun répète sa démo (3 min), on chronomètre, on corrige les bugs bloquants | Tous |
| **Vendredi 11** | Sauvegardes | ZIP du projet, dump SQL, vérif du lanceur `demarrer.bat`, README/board figés | Iyeed |
| **Samedi 12** | Tampon | Rattrapage bugs / oublis uniquement, **plus de nouvelle fonctionnalité** | Tous |
| **Dimanche 13** | Veille | Repos, relire `PREPARATION_VALIDATION.md` | Tous |
| **Jour J** | Validation | Démo dans l'ordre ci-dessous | Tous |

> ⚠️ Règle d'or : après **vendredi**, on ne casse plus rien. On corrige seulement
> ce qui est bloquant, et on re-teste le parcours complet après chaque correction.

---

## Partie 3 — Ordre de démonstration

| # | Qui | Montre | Route(s) |
| :-: | --- | --- | --- |
| 1 | **Iyeed** | Intro : MVC, `index.php`, rôles, sécurité | `?page=login`, `?page=admin/login` |
| 2 | **Maamoun** | Parking : recherche + CRUD | `?page=recherche`, `?page=parking/manage`, `?page=admin/parking` |
| 3 | **Aziz** | Réservation / Paiement | `?page=reservations`, `?page=reservation/manage`, `?page=admin/reservation` |
| 4 | **Iyeed** | Services + module Utilisateurs | `?page=services`, `?page=service/manage`, `?page=admin/users` |
| 5 | **Adem** | Abonnement | `?page=abonnement`, `?page=abonnement/manage`, `?page=admin/abonnement` |
| 6 | **Amen Allah** | Véhicules | `?page=vehicules`, `?page=vehicule/manage`, `?page=admin/vehicule` |
| 7 | **Youcef** | Avis / Réclamations | `?page=avis`, `?page=reclamation/manage`, `?page=admin/reclamation` |
| 8 | **Iyeed** | Les 5 fonctionnalités transverses | `?page=recherche` (carte), `?page=paiement` (ticket QR), `?page=agent`, `?page=admin/analytics`, `?page=notifications` |
| 9 | **Iyeed** | Conclusion : limites + pistes | — |

> Si le temps manque, garder 1, 2, 3, 4, 8 et la conclusion. Les autres modules
> peuvent être montrés en 30 secondes chacun.

---

## Partie 4 — Script de chaque membre (3 phrases)

Chaque membre dit exactement :

1. **« Mon module sert à … »** (1 phrase fonctionnelle).
2. **« Côté technique, j'ai … »** (contrôleur + modèle + vue + validation).
3. **« La règle métier, c'est … »** (la règle `canDelete()` de son module).

Puis il montre, sans expliquer le code ligne par ligne :

- une **route front** (`?page=<module>` ou `<crud>/manage`) ;
- une **route back** (`?page=admin/<module>`) ;
- une **erreur de validation** (champ vide → message) ;
- une **règle métier** (tentative de suppression refusée).

### Règles métier à citer

| Membre | Règle |
| --- | --- |
| Maamoun | Parking avec billets ou réservations non supprimable |
| Aziz | Réservation **Payée** non supprimable (historique comptable) |
| Iyeed | Prestation **Énergie** non supprimable |
| Adem | Abonnement **Actif** à résilier avant suppression ; abonnement avec journal conservé |
| Amen Allah | Véhicule **Principal** non supprimable + plaque unique par compte |
| Youcef | Réclamation non **Résolue** conservée |

---

## Partie 5 — Preuves à fournir

| Preuve | Où | Qui |
| --- | --- | --- |
| Branche poussée | `git ls-remote --heads origin` | Tous |
| Commit du module | historique GitHub | Tous |
| Carte **Done** sur le board | vue du membre | Tous |
| `php -l` sans erreur | sortie console | Iyeed (global) |
| Démo répétée | jeudi 10 | Tous |
| Sauvegarde ZIP + dump SQL | dossier local | Iyeed |
| README + docs à jour | `main` | Iyeed |

---

## Partie 6 — Correspondance avec la grille (100 pts)

| Bloc | Points | Ce qu'il faut montrer |
| --- | :-: | --- |
| Maîtrise technique (CRUD, rôles, sécurité, archi) | **40** | module Utilisateurs, CRUD module, refus admin, bcrypt, CSRF, MVC |
| Performance & qualité (validation, intégration, UX) | **30** | validation double, 6 modules cohérents, front/back |
| Engagement & processus (branches, board, README) | **20** | 6 branches, 6 vues board, README design |
| Usage de l'IA (transparence) | **10** | `docs/IA_TRANSPARENCE.md` |

Détail : [`CRITERES_VALIDATION.md`](CRITERES_VALIDATION.md).

---

## Partie 7 — Checklist finale (à cocher la veille)

- [ ] `main` est à jour et **aucune** branche utile n'est en retard
- [ ] Les 6 vues du board sont visibles, chacune avec ses colonnes To do / In progress / Done
- [ ] Chaque carte **Done** correspond à un code réellement mergé
- [ ] `demarrer.bat` lance le site (`http://127.0.0.1:8000/` → 200)
- [ ] Les comptes démo fonctionnent : Admin / Agent / Conducteur
- [ ] Le refus d'accès `?page=admin/users` avec un Conducteur est démontré
- [ ] Une validation PHP invalide est démontrée
- [ ] Une règle métier de suppression refusée est démontrée
- [ ] La carte (Leaflet), un ticket QR, la console Agent, Analytics et les notifications s'ouvrent
- [ ] Une sauvegarde ZIP + dump SQL existe **hors** du dépôt
- [ ] Tout le monde connaît son ordre de passage et ses 3 phrases

---

## Partie 8 — Risques et solutions

| Risque | Solution |
| --- | --- |
| MySQL ne démarre pas | le mode JSON (`storage/*.json`) prend le relais automatiquement |
| Port 8000 occupé | fermer l'ancienne fenêtre serveur, ou changer de port dans `demarrer.bat` |
| Une branche n'est pas mergée | la fusionner mardi, pas le jour J |
| Conflit de merge | résoudre **avant** vendredi, re-tester le parcours complet |
| Board en retard | mettre à jour les statuts **à chaque commit**, pas à la fin |
| `git status` vide pour un membre | normal : son module est déjà dans `main` ; pousser quand même la branche + doc du module |

---

> **Rappel :** ne jamais merger les anciennes branches legacy
> `origin/Youcef-Avis-et-Reclamations`, `origin/vehicule`, `origin/feature/user-auth`.
> Une branche par membre, jamais de `git add .`, jamais de push direct sur `main`.
