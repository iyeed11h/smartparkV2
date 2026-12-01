# Module Parking — Maamoun

Le prototype HTML initial a été intégré au projet MVC. Le code actif est maintenant dans les dossiers communs du projet.

## Fonctionnalités

- Back Office Admin : CRUD des parkings et des places.
- Relation SQL : parking_spots.parking_id référence parkings.id.
- Front Office : consultation des parkings actifs, choix d'une place et réservation par créneau.
- Espace utilisateur : liste et annulation des réservations futures.
- Règles métier côté PHP : libellé de place unique par parking, tarif et niveau bornés, dates futures, durée de 1 à 24 heures, interdiction des chevauchements, calcul du prix côté serveur.
- PDO avec requêtes préparées, protection CSRF et contrôles de rôle sur les routes Back Office.

## Fichiers principaux

- models/ParkingModel.php
- models/ParkingSpotModel.php
- models/ReservationModel.php
- controllers/ParkingController.php
- views/back/pages/parking*.php
- views/front/parkings.php, parking_view.php, reservations.php

## Démarrage

1. Démarrer Apache et MySQL avec XAMPP.
2. Importer database.sql (les nouvelles tables parkings, parking_spots et reservations sont créées avec le reste du schéma).
3. Se connecter avec un compte Admin et ouvrir index.php?page=admin/parkings.
4. Créer un parking puis quelques places.
5. Ouvrir index.php?page=parkings, se connecter comme Conducteur et réserver un créneau.

La disponibilité des places est revalidée au moment de la réservation côté serveur; l'affichage du navigateur ne suffit pas à confirmer un créneau.
