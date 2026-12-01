# Tableau de suivi (GitHub Project Board)

Colonnes : **To do → In progress → In review → Done**.

## Board GitHub

Le tableau officiel est sur GitHub :
`https://github.com/iyeed11h/smartparkV2/projects` → modèle « Board » → colonnes
`To do / In progress / In review / Done`.

Le Project Board contient déjà **six vues, une par membre** (`Vue — Maamoun`,
`Vue — Aziz`, `Vue — Iyeed`, `Vue — Adem`, `Vue — Amen`, `Vue — Youcef`), groupées
par `Status`. Chaque membre y écrit ce qu’il a fait, ce qui fonctionne et ce qui reste.
Le détail des filtres, des libellés et des cartes pré-remplies est dans
[`BOARD_VUES_PAR_MEMBRE.md`](BOARD_VUES_PAR_MEMBRE.md).

## Modules métiers (intégrés dans `main`)

| Carte | Responsable | Branche | Statut |
| --- | --- | --- | --- |
| Module Parking — CRUD parkings + jointure users | Maamoun | `01-Maamoun-Parking` | Done |
| Module Réservation / Paiement — CRUD + règle « payé non supprimable » | Aziz | `02-Aziz-Reservation-Paiement` | Done |
| Module Services — CRUD + règle « catégorie Énergie protégée » | Iyeed | `03-Iyeed-Services` | Done |
| Module Abonnement — CRUD + règle « actif non supprimable » | Adem | `04-Adem-Abonnement` | Done |
| Module Véhicules — CRUD + immatriculation unique + véhicule principal protégé | Amen Allah | `05-AmenAllah-Vehicules` | Done |
| Module Avis / Réclamations — CRUD + règle « seul un ticket résolu est supprimable » | Youcef | `06-Youcef-Avis-Reclamations` | Done |
| Intégration finale (routes, rôles, sidebar, navbar, `database.sql`) | Iyeed | `main` | Done |
| Validation JS + PHP des formulaires CRUD | Tous | `assets/js/module.validation.js` | Done |
| Accès aux modules réservé aux utilisateurs connectés | Iyeed | `main` | Done |
| Module Utilisateurs — MVC dédié (`UserController` + vues `modules/users`) | Iyeed | `main` | Done |
| Six vues Project Board — une par membre | Tous | Project GitHub | Done |

## Socle (travaux antérieurs, déjà sur `main`)

| Carte | Statut |
| --- | --- |
| `feature/user-auth` — login front + redirection par rôle | Done |
| `feature/security-sessions` — logout, `session_regenerate_id`, CSRF | Done |
| `feature/user-backoffice` — login admin + CRUD utilisateurs | Done |
| `feature/user-database` — PDO + repli JSON + SQL | Done |
| `feature/user-validation` — JS + PHP | Done |
| `feature/user-profile` — profil et espace utilisateur | Done |
| `docs/contributors` — README, DB_INSTALL, CONTRIBUTING | Done |

## Règles

- Une carte passe en **In progress** au démarrage, **In review** après les tests,
  **Done** après fusion dans `main`.
- Chaque commit significatif cite la carte (`feat(services): ...`).
- Le board doit rester à jour jusqu'à la soutenance.
