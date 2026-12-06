# 📋 Tableau de suivi — GitHub Project Board

> **Board officiel :** <https://github.com/users/iyeed11h/projects/1/views/>
>
> C'est un **project utilisateur** (projet n°1 de `iyeed11h`), privé : il faut être
> connecté avec un compte qui a accès.

---

## Colonnes

**To do → In progress → Done** (3 colonnes).

| Colonne | Signification |
| --- | --- |
| **To do** | tâche prévue, pas commencée |
| **In progress** | code commencé, pas encore testé |
| **Done** | code poussé, testé, démo OK et mergé dans `main` |

> Une carte ne passe en **Done** que si le code est sur la branche, testé, la démo
> fonctionne **et** le module est mergé dans `main`. Sinon elle reste `In progress`.

---

## Une vue par membre

Le project contient **six vues**, une par membre, groupées par `Status` :

`Vue — Maamoun` · `Vue — Aziz` · `Vue — Iyeed` · `Vue — Adem` ·
`Vue — Amen Allah` · `Vue — Youcef`

Chaque membre y écrit ce qu'il a fait, ce qui fonctionne et ce qui reste.
Le détail des filtres, libellés et cartes pré-remplies est dans
[`BOARD_VUES_PAR_MEMBRE.md`](BOARD_VUES_PAR_MEMBRE.md), et la marche à suivre
complète dans [`PLAN_VALIDATION.md`](PLAN_VALIDATION.md).

### Créer une vue (rappel)

1. Ouvrir <https://github.com/users/iyeed11h/projects/1/views/>
2. **+ New view** → nom `Vue — <Membre>`
3. **Layout** : `Board` · **Group by** : `Status`
4. Colonnes : `To do`, `In progress`, `Done`
5. **Filter** : `assignee:@me` ou `label:membre-<nom>`
6. Répéter pour les six membres

### Libellés recommandés (à créer une fois)

`module-parking` · `module-reservation` · `module-services` · `module-abonnement` ·
`module-vehicules` · `module-reclamations` · `membre-maamoun` · `membre-aziz` ·
`membre-iyeed` · `membre-adem` · `membre-amen` · `membre-youcef` · `integration`

---

## Modules métiers (intégrés dans `main`)

| Carte | Responsable | Branche | Statut |
| --- | --- | --- | :-: |
| Module Parking — CRUD parkings + jointure users | Maamoun | `01-Maamoun-Parking` | Done |
| Module Réservation / Paiement — CRUD + « payée non supprimable » | Aziz | `02-Aziz-Reservation-Paiement` | Done |
| Module Services — CRUD + « catégorie Énergie protégée » | Iyeed | `03-Iyeed-Services` | Done |
| Module Abonnement — CRUD + « actif non supprimable » | Adem | `04-Adem-Abonnement` | Done |
| Module Véhicules — CRUD + immatriculation unique + véhicule principal protégé | Amen Allah | `05-AmenAllah-Vehicules` | Done |
| Module Avis / Réclamations — CRUD + « seul un ticket résolu est supprimable » | Youcef | `06-Youcef-Avis-Reclamations` | Done |
| Intégration finale (routes, rôles, sidebar, navbar, `database.sql`) | Iyeed | `main` | Done |
| Validation JS + PHP des formulaires CRUD | Tous | `assets/js/module.validation.js` | Done |
| Accès aux modules réservé aux utilisateurs connectés | Iyeed | `main` | Done |
| Module Utilisateurs — MVC dédié (`UserController` + vues `modules/users`) | Iyeed | `main` | Done |
| Six vues Project Board — une par membre | Tous | Project GitHub | Done |

---

## Fonctionnalités transverses (lot Iyeed)

| Carte | Fichiers principaux | Statut |
| --- | --- | :-: |
| Carte interactive Leaflet | `assets/front/js/map.js`, `recherche.php`, `ParkingModel` | Done |
| Billets QR + validation | `TicketModel`, `TicketController`, `vendor/qrcode` | Done |
| Console Agent | `AgentController`, `mvc/views/front/pages/agent.php` | Done |
| Analytics admin + export CSV | `AnalyticsModel`, `AnalyticsController`, `analytics.php` | Done |
| Centre de notifications + cloche | `NotificationModel`, `NotificationController`, `notifications_bell.php` | Done |

Détail : [`docs/FONCTIONNALITES.md`](FONCTIONNALITES.md).

---

## Socle (travaux antérieurs, déjà sur `main`)

| Carte | Statut |
| --- | :-: |
| `feature/user-auth` — login front + redirection par rôle | Done |
| `feature/security-sessions` — logout, `session_regenerate_id`, CSRF | Done |
| `feature/user-backoffice` — login admin + CRUD utilisateurs | Done |
| `feature/user-database` — PDO + repli JSON + SQL | Done |
| `feature/user-validation` — JS + PHP | Done |
| `feature/user-profile` — profil et espace utilisateur | Done |
| `docs/contributors` — README, DB_INSTALL, CONTRIBUTING | Done |

---

## Règles

- Une carte passe en **In progress** au démarrage, **Done** après tests et fusion dans `main`.
- Chaque commit significatif cite la carte : `feat(services): ...`.
- Le board doit rester à jour **jusqu'à la soutenance**.
- Ne jamais merger les anciennes branches legacy :
  `origin/Youcef-Avis-et-Reclamations`, `origin/vehicule`, `origin/feature/user-auth`.
