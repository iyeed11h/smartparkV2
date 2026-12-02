# Contributeurs

Voir `CONTRIBUTING.md` pour les branches et le workflow, et `PROJECT_BOARD.md` pour le suivi.

| # | Module | Branche | Responsable |
| --- | --- | --- | --- |
| 1 | Parking | `01-Maamoun-Parking` | Maamoun |
| 2 | Réservation / Paiement | `02-Aziz-Reservation-Paiement` | Aziz Ben Ahmed |
| 3 | Services | `03-Iyeed-Services` | Iyeed |
| 4 | Abonnement | `04-Adem-Abonnement` | Adem |
| 5 | Véhicules | `05-Amen-Vehicules` | Amen Jebri |
| 6 | Avis / Réclamations | `06-Youcef-Avis-Reclamations` | Youcef (khoufyy) |
| 7 | Utilisateurs (transversal) | `main` | Équipe intégration (Iyeed) |

Les six modules métier partagent le même socle : `users` + `<module>_records` joints par
`user_id`, CRUD front/back, validation client (`assets/js/module.validation.js`) et serveur
(`validate()` des `*RecordModel`). Tout le code MVC est regroupé dans `mvc/` :
`mvc/controllers/`, `mvc/models/`, `mvc/views/`.
