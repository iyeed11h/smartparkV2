# Board GitHub — une vue par membre

Chaque membre possède **sa propre vue** dans le Project GitHub. Il y écrit ce qu’il a fait,
ce qui fonctionne et ce qui reste, avec les statuts **To do / In progress / In review / Done**.

---

## 1. Créer les vues dans GitHub Projects

Dans `https://github.com/iyeed11h/smartparkV2/projects` → ouvrir le projet → **+ New view** :

| Réglage | Valeur |
| --- | --- |
| Nom de la vue | `Vue — Maamoun` (puis Aziz, Iyeed, Adem, Amen, Youcef) |
| Layout | **Board** |
| Group by | **Status** |
| Colonnes | `To do` · `In progress` · `In review` · `Done` |
| Filtre | `label:module-parking` (ou `assignee:nom-du-membre`) |

Répéter pour les six membres. La vue principale reste celle de l’intégration (Iyeed).

### Libellés recommandés (à créer une seule fois)

`module-parking` · `module-reservation` · `module-services` · `module-abonnement`
· `module-vehicules` · `module-reclamations` · `membre-maamoun` · `membre-aziz`
· `membre-iyeed` · `membre-adem` · `membre-amen` · `membre-youcef`

---

## 2. Ce que chaque membre écrit dans sa carte

Pour chaque carte, trois lignes suffisent :

1. **Ce que j’ai fait** → fonctionnalité + fichiers principaux.
2. **Ce qui fonctionne** → route front, route back, test ou preuve visible.
3. **Ce qui reste** → ce qui est encore `To do` ou `In progress` (sinon « rien »).

> Un membre ne passe une carte en **Done** que si le code est sur sa branche, testé,
> et que la démo fonctionne. Sinon elle reste **In progress** ou **In review**.

---

## 3. Vues pré-remplies

### Vue — Maamoun (Parking)

| Statut | Carte | Ce que j’ai fait | Ce qui fonctionne | Reste |
| --- | --- | --- | --- | --- |
| Done | Recherche + détail parking | `ParkingController`, vues parking, routage MVC | `?page=recherche`, fiche parking | — |
| Done | CRUD Parking + jointure | `ParkingRecordModel`, `ParkingController`, `parking_records` | `?page=parkings/manage` et `?page=admin/parkings` | — |
| Done | Gestion des billets | `ParkingTicketController`, `parking_tickets` | `?page=admin/parking-tickets` (filtres, annulation, suppression) | — |
| Done | Validation + règle métier | validation JS/PHP, `canDelete()` | nom sans chiffres, ville dans la liste tunisienne, capacité entière 1–500 ; parking avec billets/réservations non supprimable | — |
| To do | Démo orale | préparation des 3 phrases | — | Répéter la démonstration |

**Texte de carte :**
> CRUD Parking livré sur `parking_records` liée à `users` (`user_id`). Jointure `INNER JOIN users`
> pour afficher le propriétaire. Validation client + PHP : nom 3–80 sans chiffres, ville choisie
> dans la liste des villes tunisiennes, capacité entière 1–500 saisie librement.
> Règle métier : un parking associé à des billets ou des réservations ne peut pas être supprimé.
> Front et back office testés, plus la page `?page=admin/parking-tickets`.

### Vue — Aziz Ben Ahmed (Réservation / Paiement)

| Statut | Carte | Ce que j’ai fait | Ce qui fonctionne | Reste |
| --- | --- | --- | --- | --- |
| Done | Réservations + paiement MVC | `ReservationController`, vues réservation | `?page=reservations`, `?page=paiement` | — |
| Done | CRUD Réservation + jointure | `ReservationRecordModel`, `reservation_records` | `?page=reservation/manage` et `?page=admin/reservation` | — |
| Done | Validation + règle métier | validation JS/PHP, `canDelete()` | place `A01`–`D10`, date future, montant > 0 ; réservation Payée non supprimable | — |
| To do | Démo orale | préparation des 3 phrases | — | Répéter la démonstration |

**Texte de carte :**
> CRUD Réservation livré sur `reservation_records` liée à `users`. Jointure `INNER JOIN users`.
> Validation client + PHP : place `A01`–`D10`, date future, montant > 0, paiement admis.
> Règle métier : une réservation **Payée** est conservée pour l’historique comptable.
> Front et back office testés.

### Vue — Iyeed (Services + intégration)

| Statut | Carte | Ce que j’ai fait | Ce qui fonctionne | Reste |
| --- | --- | --- | --- | --- |
| Done | Services MVC | `ServicesController`, vues services | `?page=services` | — |
| Done | CRUD Services + jointure | `ServiceRecordModel`, `service_records` | `?page=service/manage` et `?page=admin/service` | — |
| Done | Validation + règle métier | validation JS/PHP, `canDelete()` | prix 0–500 ; prestation Énergie non supprimable | — |
| Done | Intégration `main` | routes, rôles, sidebar/navbar, `database.sql`, docs | 7 CRUD, 12/12 routes testées, `php -l` 0 erreur | — |
| Done | Module Utilisateurs MVC | `UserController`, `UserModel::validate()`, `mvc/views/back/modules/users/` | `?page=admin/users`, création/édition/suppression testées | — |
| Done | Vues board par membre | ce document + libellés | 6 vues créées, une par membre | — |
| To do | Démo orale | préparation des 3 phrases | — | Répéter la démonstration |

**Texte de carte :**
> CRUD Services sur `service_records` lié à `users`, jointure SQL, validation double, règle
> Énergie protégée. J’ai aussi intégré les six modules dans `main` (routes, rôles, sidebar,
> navbar, SQL), la validation JS commune et les documents de soutenance.

### Vue — Adem (Abonnement)

| Statut | Carte | Ce que j’ai fait | Ce qui fonctionne | Reste |
| --- | --- | --- | --- | --- |
| Done | Plans + abonnement MVC | `SubscriptionController`, vues abonnement | `?page=abonnement` | — |
| Done | CRUD Abonnement + jointure | `SubscriptionRecordModel`, `subscription_records` | `?page=abonnements/manage` et `?page=admin/abonnements` | — |
| Done | Journal des abonnements | `SubscriptionLogRecordModel`, `SubscriptionLogController`, `subscription_logs` | `?page=abonnement-logs/manage` et `?page=admin/abonnement-logs` | — |
| Done | Validation + règle métier | validation JS/PHP, `canDelete()` | formule fermée, prix > 0, date valide ; abonnement Actif ou avec journal non supprimable | — |
| To do | Démo orale | préparation des 3 phrases | — | Répéter la démonstration |

**Texte de carte :**
> CRUD Abonnement sur `subscription_records` lié à `users`, jointure `INNER JOIN users`.
> Validation client + PHP : formule fermée, prix > 0, date valide, statut fermé.
> Règle métier : un abonnement **Actif** doit être résilié avant suppression, et un abonnement
> qui possède un journal (`subscription_logs`) est conservé. Le journal se gère sur
> `?page=abonnement-logs/manage` (front) et `?page=admin/abonnement-logs` (back office).

### Vue — Amen Jebri (Véhicules)

| Statut | Carte | Ce que j’ai fait | Ce qui fonctionne | Reste |
| --- | --- | --- | --- | --- |
| Done | Mes véhicules MVC | `VehicleController`, vues véhicules | `?page=vehicules` | — |
| Done | CRUD Véhicules + jointure | `VehicleRecordModel`, `vehicle_records` | `?page=vehicule/manage` et `?page=admin/vehicule` | — |
| Done | Validation + règle métier | validation JS/PHP, `canDelete()` | plaque `123 TUN 4567`, unique par compte ; véhicule Principal non supprimable | — |
| To do | Démo orale | préparation des 3 phrases | — | Répéter la démonstration |

**Texte de carte :**
> CRUD Véhicules sur `vehicle_records` lié à `users`, jointure SQL. Validation double :
> immatriculation `123 TUN 4567`, unique par compte, type et rôle fermés.
> Règle métier : le véhicule **Principal** ne peut pas être supprimé.

### Vue — Youcef / khoufyy (Avis / Réclamations)

| Statut | Carte | Ce que j’ai fait | Ce qui fonctionne | Reste |
| --- | --- | --- | --- | --- |
| Done | Avis + réclamations MVC | `ComplaintController`, vues avis | `?page=avis` | — |
| Done | CRUD Réclamations + jointure | `ComplaintRecordModel`, `complaint_records` | `?page=reclamations/manage` et `?page=admin/reclamations` | — |
| Done | Validation + règle métier | validation JS/PHP, `canDelete()` | sujet ≥ 8, parking requis, priorité/statut fermés ; non Résolue non supprimable | — |
| To do | Démo orale | préparation des 3 phrases | — | Répéter la démonstration |

**Texte de carte :**
> CRUD Avis/Réclamations sur `complaint_records` lié à `users`, jointure `INNER JOIN users`.
> Validation client + PHP : sujet ≥ 8 caractères, parking requis, priorité et statut fermés.
> Règle métier : une réclamation non **Résolue** est conservée.

---

## 4. Modèle vide (à copier dans une nouvelle carte)

```text
Titre : [Module] — [fonctionnalité]

Ce que j'ai fait :
- ...

Ce qui fonctionne :
- Route front : ?page=...
- Route back  : ?page=admin/...
- Test : ...

Ce qui reste (To do / In progress) :
- ...

Statut : To do | In progress | In review | Done
```

---

## 5. Règles de statut

- **To do** : tâche prévue, pas commencée.
- **In progress** : code commencé, non testé.
- **In review** : code terminé, en attente de test ou de revue.
- **Done** : code sur la branche, testé, démo OK, jointure et règle métier vérifiées.

Chaque membre met à jour sa vue après chaque commit significatif.
