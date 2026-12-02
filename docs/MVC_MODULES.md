# MVC des 6 modules métier — SmartPark

Chaque module métier possède **son contrôleur**, **son modèle d'entité** (et un modèle de
données pour les pages d'accueil), **ses vues front et back** et **ses routes**. Tous suivent
le même contrat : table dédiée liée à `users` par `user_id`, CRUD front + back, validation
client (HTML5 + JavaScript) et serveur (PHP), CSRF, contrôle de propriété et règle métier de
suppression.

---

## 1. Socle commun

| Élément | Rôle |
| --- | --- |
| `mvc/controllers/Controller.php` | `render()`, `requireLogin()`, `requireAdmin()`, `checkCsrf()`, `post()`. |
| `mvc/controllers/ModuleCrudController.php` | CRUD partagé : `manage()`, `adminManage()`, `save()`, `delete()`, `owned()`. |
| `mvc/models/ModuleCrudModel.php` | PDO/MySQL + repli JSON, `fields()`, `validate()`, `canDelete()`, `allWithOwner()`, `forUserWithOwner()`, `stats()`. |
| `config/routes.php` | Table `?page=` → contrôleur + méthode + rôle. |
| `mvc/views/front/modules/_form.php` / `_table.php` | Formulaire et tableau communs au front. |
| `mvc/views/back/modules/_form.php` / `_table.php` | Formulaire et tableau communs au back office. |
| `assets/js/module.validation.js` | Validation client branchée sur les attributs `data-*` des champs. |
| `assets/front/js/form-validation.js` | `SPARK.validate()` / `SPARK.initPage()` pour les formulaires. |

### Flux d'une requête

```text
index.php?page=<route>
  → config/routes.php (table des routes + rôle)
  → <Module>Controller extends ModuleCrudController
  → <Module>RecordModel (jointure INNER JOIN users)
  → mvc/views/front/modules/<module>/manage.php  ou  mvc/views/back/modules/<module>/manage.php
```

### Jointure obligatoire vers `users`

Chaque table métier contient `user_id INT NOT NULL` avec
`FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE`.
Le modèle expose :

- `allWithOwner()` : `INNER JOIN users` pour le back office et l'Admin ;
- `forUserWithOwner($uid)` : même jointure filtrée sur `user_id = :uid` pour le conducteur.

Le `user_id` est **injecté depuis la session** (`current_user()`), jamais lu dans le POST.

### Validation à deux niveaux

1. **Client** : attributs HTML5 (`required`, `minlength`, `maxlength`, `pattern`, `min`,
   `max`, `type="date"` + `data-future`) générés par `module_field_attributes()`, puis
   `assets/js/module.validation.js`.
2. **Serveur** : `validate()` de chaque `*RecordModel`, autoritaire ; en cas d'erreur, la vue
   est ré-affichée avec les valeurs saisies et les messages.

### Règle métier de suppression

`canDelete($record)` est appelé dans `ModuleCrudController::delete()` avant `remove()`.
Un refus affiche un message flash et ne supprime rien.

---

## 2. Parking — Maamoun

| | |
| --- | --- |
| Contrôleur | `mvc/controllers/ParkingController.php` |
| Modèles | `mvc/models/ParkingRecordModel.php` (CRUD) · `mvc/models/ParkingModel.php` (recherche/détail) |
| Vues front | `mvc/views/front/pages/recherche.php`, `mvc/views/front/pages/parking.php`, `mvc/views/front/modules/parking/manage.php` |
| Vue back | `mvc/views/back/modules/parking/manage.php` |
| Table | `parking_records` (`user_id → users.id`) |
| Routes | `recherche`, `parking`, `parkings/manage\|save\|delete`, `admin/parkings` |

- **Champs** : `name` (3–80), `city` (2–60), `capacity` (1–500).
- **Validation serveur** : nom ≥ 3 caractères, ville obligatoire, capacité entière 1–500.
- **Règle métier** : un parking de **plus de 100 places** ne peut pas être supprimé.

---

## 3. Réservation / Paiement — Aziz Ben Ahmed

| | |
| --- | --- |
| Contrôleur | `mvc/controllers/ReservationController.php` |
| Modèles | `mvc/models/ReservationRecordModel.php` (CRUD) · `mvc/models/ReservationModel.php` (liste/paiement) |
| Vues front | `mvc/views/front/pages/reservations.php`, `mvc/views/front/pages/paiement.php`, `mvc/views/front/modules/reservation/manage.php` |
| Vue back | `mvc/views/back/modules/reservation/manage.php` |
| Table | `reservation_records` (`user_id → users.id`) |
| Routes | `reservations`, `paiement`, `reservation/manage\|save\|delete`, `admin/reservation` |

- **Champs** : `parking` (2–80), `spot` (`^[A-D][0-9]{2}$`), `date` (future), `amount`
  (0,01–200 DT), `payment` (`Payé`, `À régler`, `Remboursé`).
- **Validation serveur** : parking obligatoire, place `A01`→`D10`, date valide et future,
  montant 0–200 DT, statut de paiement dans la liste.
- **Règle métier** : une réservation **Payée** est conservée pour l'historique comptable.

---

## 4. Services — Iyeed

| | |
| --- | --- |
| Contrôleur | `mvc/controllers/ServicesController.php` |
| Modèles | `mvc/models/ServiceRecordModel.php` (CRUD) · `mvc/models/ServiceModel.php` (catalogue) |
| Vues front | `mvc/views/front/pages/services.php`, `mvc/views/front/modules/service/manage.php` |
| Vue back | `mvc/views/back/modules/service/manage.php` |
| Table | `service_records` (`user_id → users.id`) |
| Routes | `services`, `service/manage\|save\|delete`, `admin/service` |

- **Champs** : `name` (3–80), `category` (`Entretien`, `Énergie`, `Nettoyage`), `price`
  (0,01–500 DT), `duration` (2–30).
- **Validation serveur** : nom ≥ 3 caractères, catégorie dans la liste, prix 0–500 DT,
  durée obligatoire.
- **Règle métier** : une prestation **Énergie** est protégée (contrat) et non supprimable.

---

## 5. Abonnement — Adem

| | |
| --- | --- |
| Contrôleur | `mvc/controllers/SubscriptionController.php` |
| Modèles | `mvc/models/SubscriptionRecordModel.php` (CRUD) · `mvc/models/SubscriptionModel.php` (formules) |
| Vues front | `mvc/views/front/pages/abonnement.php`, `mvc/views/front/modules/abonnement/manage.php` |
| Vue back | `mvc/views/back/modules/abonnement/manage.php` |
| Table | `subscription_records` (`user_id → users.id`) |
| Routes | `abonnement`, `abonnements/manage\|save\|delete`, `admin/abonnements` |

- **Champs** : `plan` (`Mensuel`, `Trimestriel`, `Annuel`), `price` (0,01–5000 DT),
  `start` (date valide), `status` (`Actif`, `Résilié`, `Expiré`).
- **Validation serveur** : formule dans la liste, prix > 0, date de début valide, statut
  dans la liste.
- **Règle métier** : un abonnement **Actif** doit d'abord être résilié avant suppression.

---

## 6. Véhicules — Amen Jebri

| | |
| --- | --- |
| Contrôleur | `mvc/controllers/VehicleController.php` |
| Modèles | `mvc/models/VehicleRecordModel.php` (CRUD) · `mvc/models/VehicleModel.php` (liste) |
| Vues front | `mvc/views/front/pages/vehicules.php`, `mvc/views/front/modules/vehicule/manage.php` |
| Vue back | `mvc/views/back/modules/vehicule/manage.php` |
| Table | `vehicle_records` (`user_id → users.id`) |
| Routes | `vehicules`, `vehicule/manage\|save\|delete`, `admin/vehicule` |

- **Champs** : `plate` (`^[0-9]{3} TUN [0-9]{4}$`), `brand` (2–80), `type`
  (`Citadine`, `Berline`, `SUV`, `Électrique`), `role` (`Principal`, `Secondaire`).
- **Validation serveur** : immatriculation au format `123 TUN 4567`, unicité par compte,
  marque obligatoire, type et rôle dans la liste.
- **Règle métier** : le véhicule **Principal** reste enregistré tant qu'il est choisi.

---

## 7. Avis / Réclamations — Youcef (khoufyy)

| | |
| --- | --- |
| Contrôleur | `mvc/controllers/ComplaintController.php` |
| Modèles | `mvc/models/ComplaintRecordModel.php` (CRUD) · `mvc/models/ComplaintModel.php` (avis) |
| Vues front | `mvc/views/front/pages/avis.php`, `mvc/views/front/modules/reclamation/manage.php` |
| Vue back | `mvc/views/back/modules/reclamation/manage.php` |
| Table | `complaint_records` (`user_id → users.id`) |
| Routes | `avis`, `reclamations/manage\|save\|delete`, `admin/reclamations` |

- **Champs** : `subject` (8–255), `parking` (2–80), `priority` (`Basse`, `Moyenne`,
  `Haute`), `status` (`À traiter`, `En cours`, `Résolu`).
- **Validation serveur** : sujet ≥ 8 caractères, parking obligatoire, priorité et statut
  dans la liste.
- **Règle métier** : une réclamation **non Résolue** est conservée jusqu'à sa résolution.

---

## 8. Vérification rapide

```bash
php -l mvc/controllers/ParkingController.php     # et les autres
node --check assets/js/module.validation.js
```

Tests HTTP de référence : `test_module_views.py`, `test_modules_crud.py`,
`test_forged_context.py`, `test_smartpark_main.py`.
