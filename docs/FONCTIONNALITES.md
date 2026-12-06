# Fonctionnalités ajoutées — lot Iyeed

> Branche : `03-Iyeed-Services`
> Les 5 fonctionnalités ci-dessous sont toutes dans ce lot.
> Le module **Services** (`ServiceModel`, `ServicesController`, `services.php`,
> `services.js`) est **inchangé** : les 5 idées ne sont pas dans ce module.

---

## 00 — Socle commun

Fichiers partagés par les 5 fonctionnalités (routes, schéma, layouts, stockage).

| Fichier | Rôle |
| --- | --- |
| `config/routes.php` | Routes `agent`, `ticket/create`, `notifications`, `admin/analytics` |
| `index.php` | Chargement des nouveaux contrôleurs |
| `database.sql` | Tables `parking_tickets` et `notifications` |
| `mvc/models/DataStoreModel.php` | Socle de stockage DB / JSON |
| `mvc/views/front/includes/head.php` | Assets front |
| `mvc/views/front/includes/scripts.php` | Scripts front |
| `mvc/views/back/partials/head.php` | CSRF + CSS notifications |
| `mvc/views/back/partials/scripts.php` | Scripts back |
| `mvc/views/back/partials/topbar.php` | Cloche back |
| `mvc/views/front/includes/navbar.php` | Liens Agent / notifications |
| `mvc/views/back/partials/sidebar.php` | Liens Agent / Analytics |
| `mvc/views/front/user_space.php` | Accès Agent |
| `mvc/controllers/FrontController.php` | Intégration front |

---

## 01 — Carte interactive Leaflet

| Type | Fichiers |
| --- | --- |
| JS / CSS | `assets/front/js/map.js`, `assets/front/css/map.css` |
| Vendor | `assets/front/vendor/leaflet/*` (7 fichiers) |
| Vues | `mvc/views/front/pages/recherche.php`, `mvc/views/front/pages/parking.php` |
| JS | `assets/front/js/search.js`, `assets/front/js/data.js`, `assets/front/js/parking.js` |
| Modèle | `mvc/models/ParkingModel.php` |

---

## 02 — Tickets QR

| Type | Fichiers |
| --- | --- |
| JS / CSS | `assets/front/js/tickets.js`, `assets/front/css/tickets.css` |
| Vendor | `assets/front/vendor/qrcode/qrcode.min.js` |
| Modèle | `mvc/models/TicketModel.php` |
| Contrôleurs | `mvc/controllers/TicketController.php`, `mvc/controllers/ReservationController.php` |
| Vues | `mvc/views/front/pages/paiement.php`, `mvc/views/front/pages/reservations.php` |
| JS | `assets/front/js/payment.js` |

---

## 03 — Console Agent

| Type | Fichiers |
| --- | --- |
| JS / CSS | `assets/front/js/agent.js`, `assets/front/css/agent.css` |
| Contrôleur | `mvc/controllers/AgentController.php` |
| Vue | `mvc/views/front/pages/agent.php` |

---

## 04 — Analytics admin

| Type | Fichiers |
| --- | --- |
| JS / CSS | `assets/back/js/analytics.js`, `assets/back/css/analytics.css` |
| Contrôleur | `mvc/controllers/AnalyticsController.php` |
| Modèle | `mvc/models/AnalyticsModel.php` |
| Vue | `mvc/views/back/pages/analytics.php` |

---

## 05 — Centre de notifications

| Type | Fichiers |
| --- | --- |
| JS / CSS | `assets/front/js/notifications.js`, `assets/front/css/notifications.css` |
| Modèle | `mvc/models/NotificationModel.php` |
| Contrôleur | `mvc/controllers/NotificationController.php` |
| Vues | `mvc/views/front/pages/notifications.php`, `mvc/views/front/includes/notifications_bell.php`, `mvc/views/back/partials/notifications_bell.php` |

---

## Dépendances entre fonctionnalités

```
DataStoreModel
   ├── NotificationModel  (05)
   └── TicketModel        (02)
          ├── AgentController     (03)
          └── AnalyticsModel      (04)
```

La carte (01) et le parking sont indépendants ; ils fournissent `ParkingModel`
utilisé par les tickets et la console Agent.
