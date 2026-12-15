# Règles métiers — SmartPark

Ce document décrit le **contrat commun** appliqué par les six modules MVC.
Le socle technique (`mvc/models/ModuleCrudModel.php`, `mvc/controllers/ModuleCrudController.php`)
est partagé. Chaque module possède néanmoins son propre modèle (`*RecordModel`),
son propre contrôleur (`*Controller`) et ses propres vues dédiées :
`mvc/views/front/modules/<module>/manage.php` et `mvc/views/back/modules/<module>/manage.php`.
Ces vues composent des partials CRUD communs, sans partager une vue unique entre modules.

La **gestion des utilisateurs** suit exactement le même principe, avec son propre
contrôleur (`mvc/controllers/UserController.php`), son modèle (`mvc/models/UserModel.php`) et
ses vues (`mvc/views/back/modules/users/{manage,form}.php`), sans passer par `AdminController`.

---

## 1. Règles globales

| Règle | Où | Effet |
| --- | --- | --- |
| Deux entités liées | `<Module>RecordModel.user_id` → `users.id` | Jointure SQL `INNER JOIN users` dans `allWithOwner()` et `forUserWithOwner()` |
| Propriété des données | `ModuleCrudController::owned()` | Un conducteur ne modifie/supprime que ses lignes ; un Admin peut tout faire |
| Création attribuée au compte courant | `ModuleCrudModel::create()` | `user_id` pris dans la session, jamais dans le formulaire |
| Validation HTML5 | `required`, `minlength`, `maxlength`, `pattern`, `min`, `max`, `data-future` via `module_field_attributes()` | Premier filtre dans le navigateur |
| Validation JavaScript | `assets/js/module.validation.js` (`data-module-form`) | Miroir client : requis, longueurs, regex, bornes numériques et date future |
| Validation PHP | `<Module>RecordModel::validate()` | Autoritaire : erreurs ré-affichées dans la vue avec les valeurs saisies |
| CSRF | `csrf_field()` + `Controller::checkCsrf()` | Tout POST est vérifié avant écriture |
| Requêtes préparées | `Model::fetchAll()/fetchOne()/run()` | Aucune concaténation de valeur utilisateur dans le SQL |
| Persistance | PDO/MySQL si la table existe, sinon `storage/<table>.json` | Démo possible sans démarrer MySQL |
| Back office | routes `admin/<module>` + `requireAdmin()` | Admin uniquement ; la colonne « Propriétaire (jointure) » y est visible |

**Jointure type (dans chaque module) :**

```sql
SELECT r.*, u.name AS owner_from_user
FROM <table_module> r
INNER JOIN users u ON u.id = r.user_id
ORDER BY r.id DESC;
```

---

## 2. Règles par module

### Module Utilisateurs (CRUD + rôles)

| Élément | Fichier / règle |
| --- | --- |
| Contrôleur | `mvc/controllers/UserController.php` — `index`, `form`, `save`, `delete`, `toggle` (Admin uniquement) |
| Modèle | `mvc/models/UserModel.php` — `all`, `find`, `create`, `update`, `remove`, `toggleStatus`, `validate` |
| Vues | `mvc/views/back/modules/users/manage.php` (liste, filtres, stats) et `form.php` (création/édition) |
| Validation client | `assets/back/js/users.js` — nom 3–80, e-mail, rôle/statut fermés, mot de passe ≥ 6 + confirmation |
| Validation serveur | `UserModel::validate()` — mêmes règles + e-mail unique + protections du compte courant |
| Tables | `users` ; les six tables de modules pointent vers elle par `user_id` |
| Règles métier | rôle forcé à `Conducteur` à l'inscription publique ; dernier admin non supprimable ; impossible de se retirer son rôle Admin ou de se désactiver/se supprimer soi-même |

### Les six modules métiers

| Branche / auteur | Entité liée à `users` | Table SQL | Front CRUD | Back office | Validation serveur | Règle métier avancée |
| --- | --- | --- | --- | --- | --- | --- |
| `01-Maamoun-Parking` — Maamoun | `ParkingRecordModel` | `parking_records` + `parking_tickets` | `?page=parkings/manage` | `?page=admin/parkings` + `?page=admin/parking-tickets` | Nom 3–80 sans chiffres, ville choisie dans la liste tunisienne, capacité entière 1–500 (saisie libre sans flèches) | Un parking associé à des billets ou des réservations ne peut pas être supprimé |
| `02-Aziz-Reservation-Paiement` — Aziz Ben Ahmed | `ReservationRecordModel` + `RemboursementRecordModel` | `reservation_records` + `remboursement_records` | `?page=reservation/manage` + `?page=reservations` | `?page=admin/reservation` + `?page=admin/remboursements` | Place `A01`–`D10`, date future, montant > 0, paiement admis ; remboursement éligible et montant calculé côté serveur | Une réservation **Payée** est conservée ; annulation : 100 % à ≥ 48 h, 50 % entre 24 h et 48 h, 0 % à < 24 h ; au plus un remboursement par réservation |
| `03-Iyeed-Services` — Iyeed | `ServiceRecordModel` + `ServiceReservationRecordModel` | `service_records` + `service_reservations` | `?page=service/manage` | `?page=admin/service` | Nom ≥ 3 lettres (caractères spéciaux refusés), catégorie fermée, prix entier 1–500, durée avec unité h/min | Un service déjà réservé ne peut pas être supprimé (historique conservé) |
| `04-Adem-Abonnement` — Adem | `SubscriptionRecordModel` + `SubscriptionLogRecordModel` | `subscription_records` + `subscription_logs` | `?page=abonnements/manage` + `?page=abonnement-logs/manage` | `?page=admin/abonnements` + `?page=admin/abonnement-logs` | Formule fermée, prix > 0, date valide, statut fermé ; journal lié à un abonnement existant, date non future et détails 5–255 | Un abonnement **Actif** doit d'abord être résilié ; un abonnement avec journal est conservé |
| `05-AmenAllah-Vehicules` — Amen Jebri | `VehicleRecordModel` + `VehicleDocumentRecordModel` | `vehicle_records` + `vehicle_documents` | `?page=vehicule/manage` + `?page=vehicule-documents/manage` | `?page=admin/vehicule` + `?page=admin/vehicule-documents` | Plaque libre 4–20 caractères, unique par conducteur, marque choisie dans le catalogue filtrable par lettre, type et rôle fermés | Le véhicule **Principal** ne peut pas être supprimé ; un véhicule avec documents non plus |
| `06-Youcef-Avis-Reclamations` — khoufyy | `ComplaintRecordModel` | `complaint_records` | `?page=reclamations/manage` | `?page=admin/reclamations` | Sujet ≥ 8, parking dans la liste fermée, priorité et statut fermés | Une réclamation non **Résolue** est conservée |

### Module Réservation & Paiement — annulation et remboursement

| Élément | Règle |
| --- | --- |
| Cycle réservation | `status` : `Confirmée` → `Annulée` ; `payment` : `Payé`, `À régler`, `Remboursé`, `Partiellement remboursé` |
| Éligibilité | Réservation payée, date future, montant remboursable > 0 ; le montant n'est jamais fourni par le navigateur |
| Barème | ≥ 48 h avant la date : 100 % ; entre 24 h et 48 h : 50 % ; < 24 h : aucun remboursement |
| Table liée | `remboursement_records.reservation_id` → `reservation_records.id` (et `user_id` → `users.id`) |
| Statuts remboursement | `En attente` → `Accepté` ou `Refusé` ; `Accepté` → `Effectué` ; `Effectué` met le paiement à `Remboursé` (ou `Partiellement remboursé`) |
| Unicité | Une réservation ne peut avoir qu'une seule demande de remboursement |
| Traitement | Uniquement l'Admin, via `?page=admin/remboursements` ; chaque transition est vérifiée côté serveur |
| Suppression | L'historique des remboursements n'est jamais supprimé |

### Module Véhicule — documents du véhicule

| Élément | Règle |
| --- | --- |
| Table liée | `vehicle_documents.vehicle_id` → `vehicle_records.id` (et `user_id` → `users.id`) |
| Types | `Assurance`, `Carte grise`, `Visite technique`, `Vignette` |
| Unicité | Un seul document par type et par véhicule ; numéro de document unique |
| Validité | Champ `valide` (`Oui` / `Non`) saisi par le conducteur ou l'admin |
| Statut calculé | `Expiré` si la date est passée, `Non valide` si `valide = Non`, `Expire bientôt` à moins de 30 jours, sinon `Valide` |
| Propriétaire | Le document reste rattaché au propriétaire du véhicule, même si un Admin le crée |
| Suppression | Un document peut être supprimé ; un véhicule qui possède des documents ne peut pas être supprimé |

---

## 3. Déroulé à montrer en soutenance

1. Se connecter avec `user@smartpark.tn / user123`.
2. Ouvrir le `?page=<route front CRUD>` du module : créer une ligne valide.
3. Soumettre une valeur invalide (ex. montant à 0) : les erreurs PHP s'affichent.
4. Observer la colonne **Auteur** : elle provient de la jointure avec `users`.
5. Tenter la suppression : la règle métier peut la refuser ; modifier puis supprimer.
6. Se connecter avec `admin@smartpark.tn / admin123` et ouvrir `?page=admin/<module>` :
   même CRUD, avec la colonne **Propriétaire (jointure)** et toutes les lignes.
7. Ouvrir `?page=admin/users` : créer puis modifier un utilisateur, tester un e-mail en
   double et la confirmation du mot de passe ; montrer le refus d'auto-rétrogradation.
8. Montrer la table correspondante dans `database.sql` et la contrainte
   `fk_<table>_user` vers `users(id)`.

---

## 4. Ce qu'il faut savoir dire

- « Pourquoi `user_id` n'est-il pas un champ du formulaire ? » → il est injecté
  par le contrôleur via la session, donc un utilisateur ne peut pas écrire pour un autre.
- « Pourquoi un repli JSON ? » → la démo fonctionne même si MySQL est arrêté ;
  la logique PDO reste la même dès que la table est importée.
- « Où est la validation ? » → navigateur (`required`, longueurs, regex, bornes),
  JS (`module.validation.js`, `users.js`), puis serveur (`validate()`) ; le serveur ne
  fait jamais confiance au navigateur.
- « Quelle est la jointure ? » → `<table_module>.user_id = users.id`, avec
  `INNER JOIN` et affichage de `users.name` dans le front **et** le back.
- « La gestion des utilisateurs est-elle un module comme les autres ? » → oui :
  `UserController` + `UserModel` + `mvc/views/back/modules/users/`, avec sa validation
  client/serveur et ses règles métier (e-mail unique, protections admin).
