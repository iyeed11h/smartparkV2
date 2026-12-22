# Tâches BACK OFFICE — Youcef · Avis / Réclamations

> Connexion admin : `?page=admin/login` → `admin@smartpark.tn / admin123`
> Ces pages sont **Admin uniquement**.

## Pages à gérer

| Page | URL | Rôle |
| --- | --- | --- |
| Gestion des réclamations | `?page=admin/reclamations` | CRUD de **toutes** les réclamations + propriétaire |
| Page avis (front) | `?page=avis` | Affichage des avis / réclamations |

## Ce que tu dois faire

### 1. `?page=admin/reclamations`
- [ ] Lister **toutes** les réclamations (pas seulement les tiennes).
- [ ] Afficher le **propriétaire** (jointure `INNER JOIN users`).
- [ ] Créer / modifier / supprimer une réclamation.
- [ ] Vérifier : sujet **≥ 8 caractères**, parking dans la **liste fermée**,
      priorité et statut dans des **listes fermées**.
- [ ] Refuser la suppression d'une réclamation **non Résolue**.
- [ ] Ajouter des **filtres** : statut, priorité, parking, recherche.
- [ ] Afficher les **stats** (total, ouvertes, en cours, résolues).
- [ ] Suivi conversationnel (`reclamation_messages`) : répondre au conducteur ou ajouter une **note interne** (`is_internal = 1`, visible Admin seulement, badge « Note interne »).

### 2. `?page=avis`
- [ ] Vérifier que la page affiche les avis / réclamations sans erreur.
- [ ] Vérifier le lien entre la page publique et le module CRUD.
- [ ] Afficher le fil **Discussion** par réclamation (messages `is_internal = 0` uniquement).
- [ ] Permettre au conducteur d'envoyer un message (POST `reclamations/message`, CSRF).

## Fichiers concernés (déjà dans ce dossier)

| Fichier | Rôle back office |
| --- | --- |
| `mvc/controllers/ComplaintController.php` | `adminManage()` |
| `mvc/views/back/modules/reclamation/manage.php` | tableau + formulaire Admin |
| `mvc/views/front/modules/reclamation/manage.php` | CRUD front |
| `mvc/views/front/pages/avis.php` | page avis |
| `mvc/models/ComplaintRecordModel.php` | `allWithOwner()`, `canDelete()` |
| `mvc/models/ReclamationMessageModel.php` | 2ᵉ table `reclamation_messages` : fils, notes internes, `read_at` |
| `mvc/models/ComplaintModel.php` | catalogue / helpers |

> Routes dans `config/routes.php` (géré par Iyeed) :
> `admin/reclamations`, `reclamations/manage`, `reclamations/save`,
> `reclamations/delete`, `reclamations/message`, `avis`, `avis/send`.

## Règles métier à montrer à l'oral

- Une réclamation **non Résolue** est conservée (on ne supprime pas un ticket
  encore ouvert).
- Seul un ticket **Résolu** peut être supprimé.
- Chaque réclamation a son **fil de discussion** (`reclamation_messages`) :
  message de 2 à 500 caractères, `read_at` pour « ✓ Lu / Envoyé ».
- Une **note interne** (`is_internal = 1`) est réservée à l'équipe (Admin/Agent) :
  visible dans le back office avec le badge « Note interne », jamais côté conducteur.
- Un conducteur ne peut écrire que sur **sa propre** réclamation.

## Tests avant de pousser

- [ ] `?page=admin/reclamations` : 200, Admin seulement, propriétaire affiché.
- [ ] Création / modification / suppression d'une réclamation de test.
- [ ] Suppression refusée sur une réclamation non Résolue.
- [ ] Suppression acceptée après passage à **Résolue**.
- [ ] `?page=avis` : 200, aucune erreur PHP, fil Discussion + envoi message OK.
- [ ] `?page=admin/reclamations` : réponse publique + note interne (badge « Note interne »).
- [ ] Note interne invisible dans `?page=avis` ; accès à la réclamation d'un autre compte refusé.
- [ ] `user@smartpark.tn` est redirigé vers `?page=admin/login`.

## Carte Project Board

`Module Avis / Réclamations — back office` → **Done** après tests et merge.
