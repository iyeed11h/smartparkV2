# Règles métiers — SmartPark

Ce document décrit le **contrat commun** appliqué par les six modules MVC.
Le socle technique (`models/ModuleCrudModel.php`, `controllers/ModuleCrudController.php`)
est partagé. Chaque module possède néanmoins son propre modèle (`*RecordModel`),
son propre contrôleur (`*Controller`) et ses propres vues dédiées :
`views/front/modules/<module>/manage.php` et `views/back/modules/<module>/manage.php`.
Ces vues composent des partials CRUD communs, sans partager une vue unique entre modules.

---

## 1. Règles globales

| Règle | Où | Effet |
| --- | --- | --- |
| Deux entités liées | `<Module>RecordModel.user_id` → `users.id` | Jointure SQL `INNER JOIN users` dans `allWithOwner()` et `forUserWithOwner()` |
| Propriété des données | `ModuleCrudController::owned()` | Un conducteur ne modifie/supprime que ses lignes ; un Admin peut tout faire |
| Création attribuée au compte courant | `ModuleCrudModel::create()` | `user_id` pris dans la session, jamais dans le formulaire |
| Validation HTML5 | `required`, `type=number`, `min` dans les vues | Premier filtre dans le navigateur |
| Validation JavaScript | `assets/js/module.validation.js` (`data-module-form`) | Miroir client : champs requis et valeurs numériques > 0 |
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

| Branche / auteur | Entité liée à `users` | Table SQL | Front CRUD | Back office | Validation serveur | Règle métier avancée |
| --- | --- | --- | --- | --- | --- | --- |
| `01-Maamoun-Parking` — Maamoun | `ParkingRecordModel` | `parking_records` | `?page=parkings/manage` | `?page=admin/parkings` | Nom ≥ 3, ville requise, capacité 1–500 | Un parking de plus de 100 places ne peut pas être supprimé |
| `02-Aziz-Reservation-Paiement` — Aziz Ben Ahmed | `ReservationRecordModel` | `reservation_records` | `?page=reservation/manage` | `?page=admin/reservation` | Place `A01`–`D10`, date future, montant > 0, paiement admis | Une réservation **Payée** est conservée (historique comptable) |
| `03-Iyeed-Services` — Iyeed | `ServiceRecordModel` | `service_records` | `?page=service/manage` | `?page=admin/service` | Nom ≥ 3, catégorie fermée, prix 0–500, durée requise | Une prestation « Énergie » ne peut pas être supprimée (contrat) |
| `04-Adem-Abonnement` — Adem | `SubscriptionRecordModel` | `subscription_records` | `?page=abonnements/manage` | `?page=admin/abonnements` | Formule fermée, prix > 0, date valide, statut fermé | Un abonnement **Actif** doit d'abord être résilié |
| `05-AmenAllah-Vehicules` — Amen Jebri | `VehicleRecordModel` | `vehicle_records` | `?page=vehicule/manage` | `?page=admin/vehicule` | Plaque `123 TUN 4567`, unique par compte, type et rôle fermés | Le véhicule **Principal** ne peut pas être supprimé |
| `06-Youcef-Avis-Reclamations` — khoufyy | `ComplaintRecordModel` | `complaint_records` | `?page=reclamations/manage` | `?page=admin/reclamations` | Sujet ≥ 8, parking requis, priorité et statut fermés | Une réclamation non **Résolue** est conservée |

---

## 3. Déroulé à montrer en soutenance

1. Se connecter avec `user@smartpark.tn / user123`.
2. Ouvrir le `?page=<route front CRUD>` du module : créer une ligne valide.
3. Soumettre une valeur invalide (ex. montant à 0) : les erreurs PHP s'affichent.
4. Observer la colonne **Auteur** : elle provient de la jointure avec `users`.
5. Tenter la suppression : la règle métier peut la refuser ; modifier puis supprimer.
6. Se connecter avec `admin@smartpark.tn / admin123` et ouvrir `?page=admin/<module>` :
   même CRUD, avec la colonne **Propriétaire (jointure)** et toutes les lignes.
7. Montrer la table correspondante dans `database.sql` et la contrainte
   `fk_<table>_user` vers `users(id)`.

---

## 4. Ce qu'il faut savoir dire

- « Pourquoi `user_id` n'est-il pas un champ du formulaire ? » → il est injecté
  par le contrôleur via la session, donc un utilisateur ne peut pas écrire pour un autre.
- « Pourquoi un repli JSON ? » → la démo fonctionne même si MySQL est arrêté ;
  la logique PDO reste la même dès que la table est importée.
- « Où est la validation ? » → navigateur (`required`, JS), puis serveur
  (`validate()`) ; le serveur ne fait jamais confiance au navigateur.
- « Quelle est la jointure ? » → `<table_module>.user_id = users.id`, avec
  `INNER JOIN` et affichage de `users.name` dans le front **et** le back.
