# Textes à écrire par membre — SmartPark (6 modules)

Document prêt à copier : pour chaque membre, une **carte de board**, une **description**,
un **message de commit** et **deux phrases à dire à l’oral**. Les informations sont tirées
des branches réelles, de `docs/PROJECT_BOARD.md` et de `docs/REGLES_METIER.md`.

---

## Socle commun (à dire dans tous les modules)

> « Chaque module est une entité liée à `users` par `user_id` injecté depuis la session
> (jamais depuis le formulaire). La jointure `INNER JOIN users` affiche le nom du propriétaire
> dans le front et dans le back. La validation est faite deux fois : HTML5 + JavaScript
> (`assets/js/module.validation.js`), puis PHP autoritaire dans `validate()` dont les erreurs
> sont ré-affichées avec les valeurs saisies. Tous les POST passent par le jeton CSRF et les
> requêtes sont préparées avec PDO, avec repli JSON si MySQL est arrêté. »

---

## 1. Maamoun — Module Parking

- **Branche** : `01-Maamoun-Parking`
- **Carte board** : `Module Parking — CRUD + jointure users`
- **Table / routes** : `parking_records` · `?page=parkings/manage` · `?page=admin/parkings`

**Description à copier :**
> J’ai livré la recherche et la fiche détail d’un parking en MVC, puis le CRUD complet sur
> `parking_records`, entité liée à `users` via `user_id`. Côté client, `assets/js/module.validation.js`
> vérifie les champs requis et les valeurs numériques ; côté serveur, `ParkingRecordModel::validate()`
> impose un nom de 3 à 80 caractères sans chiffres, une ville choisie dans la liste des villes
> tunisiennes et une capacité entière entre 1 et 500, avec ré-affichage des erreurs. Règle métier
> avancée : un parking associé à des billets ou à des réservations ne peut pas être supprimé.
> Le back office Admin affiche toutes les lignes avec la colonne « Propriétaire » issue de la
> jointure SQL, ainsi que la gestion des billets (`?page=admin/parking-tickets`).
> Persistance PDO préparée avec repli `storage/parking_records.json`.

**Commits à citer :** `feat(parking): recherche et detail parking en MVC`, `feat(crud): CRUD parking PDO/JSON, jointure users, validation et back office`, `feat(js): validation client des formulaires CRUD`.

**À dire à l’oral :**
> « Ma table est liée à `users`, donc je ne demande jamais `user_id` dans le formulaire :
> le contrôleur le prend dans la session. Pour montrer ma règle métier, je crée un parking de
> 120 places et la suppression est refusée. »

---

## 2. Aziz Ben Ahmed — Module Réservation / Paiement

- **Branche** : `02-Aziz-Reservation-Paiement`
- **Carte board** : `Module Réservation / Paiement — CRUD + historique payé`
- **Table / routes** : `reservation_records` · `?page=reservation/manage` · `?page=admin/reservation`

**Description à copier :**
> J’ai implémenté les réservations et le paiement en MVC, puis le CRUD complet sur
> `reservation_records` liée à `users`. La validation client (`module.validation.js`) et la
> validation PHP (`ReservationRecordModel::validate()`) vérifient le format de place `A01`–`D10`,
> une date future, un montant strictement positif et un mode de paiement admis. Règle métier :
> une réservation **Payée** est conservée pour l’historique comptable, sa suppression est refusée.
> Le back office Admin montre toutes les réservations et le nom du client via la jointure
> `INNER JOIN users`. Requêtes PDO préparées, repli JSON, CSRF sur tous les POST.

**Commits à citer :** `feat(reservation): réservations et paiement en MVC`, `feat(crud): CRUD réservation PDO/JSON, jointure users, validation et back office`, `feat(js): validation client des formulaires CRUD`.

**À dire à l’oral :**
> « Le montant et la date sont re-vérifiés côté serveur, même si le navigateur est contourné.
> Ma règle avancée protège les réservations payées : on ne supprime pas une preuve de paiement. »

---

## 3. Iyeed — Module Services (+ intégration finale)

- **Branche** : `03-Iyeed-Services`
- **Carte board** : `Module Services — CRUD + prestation Énergie protégée`
- **Table / routes** : `service_records` · `?page=service/manage` · `?page=admin/service`

**Description à copier :**
> J’ai livré les services complémentaires en MVC puis le CRUD complet sur `service_records`
> liée à `users`. Validation client + PHP : nom d’au moins 3 caractères, catégorie dans une liste
> fermée, prix entre 0 et 500, durée obligatoire, erreurs ré-affichées. Règle métier : une
> prestation de catégorie **Énergie** ne peut pas être supprimée tant que le contrat est actif.
> Back office Admin avec jointure sur `users`. J’ai aussi assuré l’intégration finale sur `main` :
> routes, contrôle d’accès par rôle, sidebar/navbar, `database.sql`, documentation
> (`CRITERES_VALIDATION.md`, `REGLES_METIER.md`, `PREPARATION_VALIDATION.md`) et le
> module Utilisateurs en MVC dédié (`UserController`, `mvc/views/back/modules/users/`).

**Commits à citer :** `feat(services): services complémentaires en MVC`, `feat(crud): CRUD service PDO/JSON, jointure users, validation et back office`, `feat(js): validation client des formulaires CRUD`, `docs: grille de validation et règles métiers des modules CRUD`.

**À dire à l’oral :**
> « Le prix est un nombre contrôlé des deux côtés ; une valeur à 0 est refusée par le serveur.
> Ma règle Énergie montre qu’une règle métier n’est pas seulement un `required`. »

---

## 4. Adem — Module Abonnement

- **Branche** : `04-Adem-Abonnement`
- **Carte board** : `Module Abonnement — CRUD + journal + actif non supprimable`
- **Table / routes** : `subscription_records` + `subscription_logs` · `?page=abonnements/manage` + `?page=abonnement-logs/manage` · `?page=admin/abonnements` + `?page=admin/abonnement-logs`

**Description à copier :**
> J’ai créé les plans et la gestion des abonnements en MVC, puis le CRUD complet sur
> `subscription_records` liée à `users`. Validation HTML5/JS et PHP : formule dans une liste
> fermée, prix strictement positif, date valide, statut fermé (`Actif`, `Résilié`, `Expiré`).
> J’ai ajouté une 2e table liée, `subscription_logs`, pour journaliser les événements
> (création, renouvellement, suspension, réactivation, résiliation, expiration, modification).
> Règle métier : un abonnement **Actif** doit d’abord être résilié avant suppression, et un
> abonnement qui possède un journal est conservé. La vue back office Admin liste tous les
> abonnements avec le propriétaire issu de la jointure SQL.
> Données en PDO préparé avec repli JSON, CSRF vérifié sur chaque écriture.

**Commits à citer :** `feat(abonnement): plans et abonnement en MVC`, `feat(crud): CRUD abonnement PDO/JSON, jointure users, validation et back office`, `feat(abonnement): journal subscription_logs`, `feat(js): validation client des formulaires CRUD`.

**À dire à l’oral :**
> « Je montre la résiliation : je passe le statut à `Résilié`, et seulement après la suppression
> est autorisée. Le journal `subscription_logs` conserve l’historique des événements et empêche
> aussi la suppression d’un abonnement déjà journalisé. »

---

## 5. Amen Jebri — Module Véhicules

- **Branche** : `05-AmenAllah-Vehicules`
- **Carte board** : `Module Véhicules — CRUD + plaque unique + principal protégé`
- **Table / routes** : `vehicle_records` · `?page=vehicule/manage` · `?page=admin/vehicule`

**Description à copier :**
> J’ai livré « Mes véhicules » en MVC puis le CRUD complet sur `vehicle_records`, liée à `users`
> par `user_id`. Validation client et serveur : immatriculation au format `123 TUN 4567`,
> unique **par compte**, type et rôle dans des listes fermées. Règle métier avancée : le véhicule
> **Principal** ne peut pas être supprimé. Un conducteur ne modifie que ses propres lignes
> (`owned()`), l’Admin voit tout dans `?page=admin/vehicule` avec la colonne « Propriétaire »
> de la jointure `INNER JOIN users`. PDO préparé avec repli JSON, CSRF sur tous les POST.

**Commits à citer :** `feat(vehicules): mes véhicules en MVC`, `feat(crud): CRUD véhicule PDO/JSON, jointure users, validation et back office`, `feat(js): validation client des formulaires CRUD`.

**À dire à l’oral :**
> « Je saisis une plaque invalide : l’erreur serveur s’affiche et ma valeur est conservée.
> Ensuite j’essaie de supprimer le véhicule Principal : la règle refuse, mais un véhicule
> Secondaire se supprime normalement. »

---

## 6. Youcef (khoufyy) — Module Avis / Réclamations

- **Branche** : `06-Youcef-Avis-Reclamations`
- **Carte board** : `Module Avis / Réclamations — CRUD + ticket non résolu conservé`
- **Table / routes** : `complaint_records` · `?page=reclamations/manage` · `?page=admin/reclamations`

**Description à copier :**
> J’ai implémenté les avis et réclamations en MVC puis le CRUD complet sur `complaint_records`
> liée à `users`. Validation client + PHP : sujet d’au moins 8 caractères, parking requis,
> priorité et statut dans des listes fermées, avec ré-affichage des erreurs. Règle métier :
> une réclamation qui n’est pas **Résolue** est conservée (le ticket doit rester ouvert).
> Le back office Admin affiche toutes les réclamations et le nom du déclarant via la jointure
> `INNER JOIN users`. Persistance PDO préparée / repli JSON, CSRF sur chaque POST.

**Commits à citer :** `feat(avis): avis et réclamations en MVC`, `feat(crud): CRUD réclamation PDO/JSON, jointure users, validation et back office`, `feat(js): validation client des formulaires CRUD`.

**À dire à l’oral :**
> « Une réclamation `En cours` ne se supprime pas : il faut d’abord la passer à `Résolu`.
> Je montre aussi que le nom du déclarant vient de la table `users`, pas d’un champ du formulaire. »

---

## Tableau récapitulatif (à mettre sur le board)

| Membre | Module | Table liée à `users` | Règle métier avancée | Statut |
| --- | --- | --- | --- | --- |
| Maamoun | Parking | `parking_records` + `parking_tickets` | Billets/réservations liés non supprimables | Done |
| Aziz Ben Ahmed | Réservation / Paiement | `reservation_records` | Payée non supprimable | Done |
| Iyeed | Services + intégration | `service_records` | Énergie non supprimable | Done |
| Adem | Abonnement | `subscription_records` + `subscription_logs` | Actif à résilier ; abonnement avec journal conservé | Done |
| Amen Jebri | Véhicules | `vehicle_records` | Principal non supprimable | Done |
| Youcef (khoufyy) | Avis / Réclamations | `complaint_records` | Non Résolue conservée | Done |

> Remarque : les liens vers les six modules sont dans **Mon espace** (`?page=user-space`) ;
> la page **Mon profil** reste limitée aux informations du compte.
