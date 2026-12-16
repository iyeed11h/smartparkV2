<h1 align="center">🅿️ SmartPark</h1>

<p align="center">
  <b>Parking intelligent à Tunis</b><br/>
  Application web <b>PHP MVC</b> — front office conducteur &amp; back office administrateur
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Architecture-MVC-FF6F00?style=for-the-badge" alt="MVC" />
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript" />
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5" />
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3" />
</p>

<p align="center">
  <img src="https://img.shields.io/github/last-commit/iyeed11h/smartparkV2?style=flat-square&color=blue&label=dernier%20commit" alt="Dernier commit" />
  <img src="https://img.shields.io/github/languages/top/iyeed11h/smartparkV2?style=flat-square" alt="Langage principal" />
  <img src="https://img.shields.io/github/repo-size/iyeed11h/smartparkV2?style=flat-square&color=orange" alt="Taille du dépôt" />
  <img src="https://img.shields.io/badge/licence-MIT-2ECC71?style=flat-square" alt="Licence MIT" />
  <img src="https://img.shields.io/badge/statut-actif-brightgreen?style=flat-square" alt="Statut" />
</p>

<p align="center">
  <b>🌐 Dépôt :</b> <a href="https://github.com/iyeed11h/smartparkV2">github.com/iyeed11h/smartparkV2</a>
  &nbsp;·&nbsp;
  <b>📋 Project Board :</b> <a href="https://github.com/users/iyeed11h/projects/1/views/">6 vues, une par membre</a>
</p>

---

> **📌 État du dépôt**
> Les **6 modules métiers** sont intégrés dans `main` (parking, réservation/paiement,
> services, abonnement, véhicules, avis/réclamations). Chaque module expose un CRUD
> complet lié à `users` par jointure, en front office et en back office.
> Les **5 fonctionnalités transverses** (carte, tickets QR, console agent, analytics,
> notifications) sont, elles aussi, intégrées et documentées dans
> [`docs/FONCTIONNALITES.md`](docs/FONCTIONNALITES.md).

---

## ✨ Fonctionnalités transverses

> Ajoutées par **Iyeed** — elles vivent dans leurs propres fichiers MVC et **ne sont pas**
> rangées dans le module « Services ».

<p align="center">
  <img src="https://img.shields.io/badge/🗺️%20Carte-Leaflet-3DDC84?style=for-the-badge" alt="Carte" />
  <img src="https://img.shields.io/badge/🎫%20Tickets-QR-1E90FF?style=for-the-badge" alt="Tickets QR" />
  <img src="https://img.shields.io/badge/🛡️%20Console-Agent-FF8C00?style=for-the-badge" alt="Console Agent" />
  <img src="https://img.shields.io/badge/📊%20Analytics-Admin-9B59B6?style=for-the-badge" alt="Analytics" />
  <img src="https://img.shields.io/badge/🔔%20Centre-Notifications-E91E63?style=for-the-badge" alt="Notifications" />
</p>

| Fonctionnalité | Description | Fichiers clés |
| --- | --- | --- |
| 🗺️ **Carte interactive** | Carte Leaflet des parkings, recherche et géolocalisation | `assets/front/js/map.js`, `mvc/views/front/pages/recherche.php`, `ParkingModel` |
| 🎫 **Billets QR** | Billet généré après paiement, QR code, validation entrée / sortie | `TicketModel`, `TicketController`, `assets/front/vendor/qrcode` |
| 🛡️ **Console Agent** | Espace agent : scan et validation des billets | `AgentController`, `mvc/views/front/pages/agent.php` |
| 📊 **Analytics admin** | Tableau de bord administrateur + export CSV | `AnalyticsModel`, `AnalyticsController`, `mvc/views/back/pages/analytics.php` |
| 🔔 **Notifications** | Centre de notifications + cloche (front &amp; back) | `NotificationModel`, `NotificationController`, `notifications_bell.php` |

Détail complet et dépendances : [`docs/FONCTIONNALITES.md`](docs/FONCTIONNALITES.md).

---

## 🧩 Les 6 modules métiers

| # | Module | Responsable | Branche |
| :-: | --- | --- | --- |
| 1 | 🚗 Parking | Maamoun | `01-Maamoun-Parking` |
| 2 | 📅 Réservation / Paiement | Aziz | `02-Aziz-Reservation-Paiement` |
| 3 | 🧾 Services | Iyeed | `03-Iyeed-Services` |
| 4 | 🔁 Abonnement | Adem | `04-Adem-Abonnement` |
| 5 | 🚙 Véhicules | Amen Allah | `05-AmenAllah-Vehicules` |
| 6 | ⭐ Avis / Réclamations | Youcef | `06-Youcef-Avis-Reclamations` |

Chaque module suit le même contrat :

- **deux entités liées** : `users` et `<module>_records`, jointure `user_id → users.id` ;
- **CRUD complet** en front office (`?page=<module>/manage`) et en back office
  (`?page=admin/<module>`, Admin seulement) ;
- **validation** HTML5 + JavaScript (`assets/js/module.validation.js`) + PHP
  (`<Module>RecordModel::validate()`) ;
- **règle métier** de suppression et contrôle de propriété
  (`ModuleCrudController::owned()`).

Règles détaillées : [`docs/REGLES_METIER.md`](docs/REGLES_METIER.md).

---

## 🔐 Comptes de démonstration

| Rôle | E-mail | Mot de passe | Redirection |
| --- | --- | --- | --- |
| 👑 Admin | `admin@smartpark.tn` | `admin123` | `?page=admin` |
| 🛡️ Agent | `agent@smartpark.tn` | `agent123` | `?page=user-space` |
| 🚗 Conducteur | `user@smartpark.tn` | `user123` | `?page=user-space` |

---

## 🚀 Démarrage rapide

### Option 1 — XAMPP (recommandé)

1. Copier le dossier dans `C:\xampp\htdocs\smartpark`.
2. Démarrer **Apache** et **MySQL**.
3. Importer [`database.sql`](database.sql) via phpMyAdmin :

   ```bash
   mysql -u root < database.sql
   ```

4. Ouvrir <http://localhost/smartpark/>.

### Option 2 — Serveur PHP intégré (Windows)

Double-cliquer sur **`demarrer.bat`** : le serveur démarre et le navigateur
s'ouvre sur <http://127.0.0.1:8000/>.

Ou en ligne de commande :

```bash
php -S 127.0.0.1:8000 -t .
# puis http://127.0.0.1:8000/
```

### Option 3 — Sans MySQL

Si PDO ne peut pas se connecter, `config/database.php` renvoie `false` et les modèles
basculent automatiquement sur `storage/*.json` (créé au premier lancement), avec des
mots de passe **hachés**. Aucune configuration supplémentaire.

---

## 🧱 Architecture MVC

```text
smartpark/
├── assets/
│   ├── front/   # css + js par page métier, vendor (Leaflet, QRCode), images/
│   ├── back/    # css + js admin, vendor Bootstrap
│   └── js/      # module.validation.js (validation client des 6 modules)
├── config/
│   ├── database.php       # PDO / MySQL + repli JSON
│   ├── routes.php         # routes ?page= + helpers (url, e, CSRF, rôles, flash)
│   ├── Mailer.php         # mails simulés -> storage/mail.log
│   ├── ai.example.php     # configuration de l'assistant (copier vers ai.local.php)
│   ├── mail.example.php / mail.local.php
│   └── lang/{fr,en,ar}.php
├── mvc/
│   ├── controllers/       # Controller, Auth, Admin, Front, User, Ticket, Agent,
│   │                      # Analytics, Notification, ModuleCrud + 6 contrôleurs module
│   ├── models/            # Model, UserModel, DataStore, Ticket, Notification,
│   │                      # Analytics + 6 *RecordModel
│   └── views/
│       ├── front/         # layout, pages/<page>.php, modules/<module>/manage.php
│       └── back/          # layout, pages/{login,dashboard,analytics}.php,
│                          # modules/<module>/manage.php, partials/
├── docs/                  # documentation projet (voir ci-dessous)
├── storage/               # généré : *.json, mail.log — jamais commité
├── index.php              # routeur unique (session, langue, filtre de rôle)
├── database.sql
├── demarrer.bat           # lanceur local Windows
├── LICENSE
└── README.md
```

### 🔒 Sécurité & bonnes pratiques

- Mots de passe **bcrypt**, requêtes **PDO préparées**, `session_regenerate_id()`.
- **CSRF** token sur les formulaires, échappement systématique via `e()`.
- Contrôle d'accès centralisé par rôle (`Admin`, `Agent`, `Conducteur`) dans
  `config/routes.php` (`has_role()`, `can()`, `permissions_matrix()`).
- Un visiteur ne voit **aucune** route métier : session obligatoire.

---

## 🌿 Workflow Git

Une branche par membre, **jamais** de `git add .`, jamais de push direct sur `main`.

```bash
git checkout -b feature/<module>          # une branche par module
git add -- <ses fichiers>                 # fichiers choisis uniquement
git commit -m 'feat(...): ...'
git push -u origin feature/<module>
git checkout main && git pull origin main
git merge --no-ff feature/<module> -m 'merge: integrer <module> (<membre>) dans main'
git push origin main
```

Avant le premier commit :

```bash
git config user.name  "Prenom"
git config user.email "prenom@exemple.tn"
```

---

## 📚 Documentation

| Document | Contenu |
| --- | --- |
| [`docs/DB_INSTALL.md`](docs/DB_INSTALL.md) | Installer XAMPP / MySQL |
| [`docs/ARCHITECTURE_EXPLICATION.md`](docs/ARCHITECTURE_EXPLICATION.md) | Expliquer le MVC à l'oral |
| [`docs/CRITERES_VALIDATION.md`](docs/CRITERES_VALIDATION.md) | Correspondance avec la grille |
| [`docs/REGLES_METIER.md`](docs/REGLES_METIER.md) | Jointure `users`, validation, règles par module |
| [`docs/FONCTIONNALITES.md`](docs/FONCTIONNALITES.md) | Les 5 fonctionnalités transverses et leurs fichiers |
| [`docs/CONTRIBUTING.md`](docs/CONTRIBUTING.md) | Branches et contributions |
| [`docs/PROJECT_BOARD.md`](docs/PROJECT_BOARD.md) | Suivi des tâches |
| [`docs/BOARD_VUES_PAR_MEMBRE.md`](docs/BOARD_VUES_PAR_MEMBRE.md) | Vues du Project Board par membre |
| [`docs/PREPARATION_VALIDATION.md`](docs/PREPARATION_VALIDATION.md) | Questions/réponses pour la soutenance |
| [`docs/PLAN_VALIDATION.md`](docs/PLAN_VALIDATION.md) | Plan de la semaine : board, démo, checklist |
| [`docs/IA_TRANSPARENCE.md`](docs/IA_TRANSPARENCE.md) | Usage de l'IA générative |
| [`docs/GIT/README.md`](docs/GIT/README.md) | Un guide Git par membre : push + merge |
| [`docs/SECURITY_SESSIONS.md`](docs/SECURITY_SESSIONS.md) | Branche `feature/security-sessions` : CSRF, sessions, rôles |
| [`docs/TACHES_IYEED.md`](docs/TACHES_IYEED.md) | Tâches de Iyeed (module, back office, sécurité, intégration) |
| [`docs/VALIDATION/README.md`](docs/VALIDATION/README.md) | Validation finale (semaine 13) : les 4 obligations |
| [`docs/VALIDATION/VIDEO_SCRIPT_3MIN_EN.md`](docs/VALIDATION/VIDEO_SCRIPT_3MIN_EN.md) | Vidéo de démo 3 min — script anglais minuté |
| [`docs/VALIDATION/POSTER_EN.html`](docs/VALIDATION/POSTER_EN.html) | Affiche commerciale A3 en anglais (→ PDF) |
| [`docs/VALIDATION/SmartPark_Poster_A3.pdf`](docs/VALIDATION/SmartPark_Poster_A3.pdf) | Affiche **prête** : A3, 1 page |
| [`docs/VALIDATION/POST_LINKEDIN_EN.md`](docs/VALIDATION/POST_LINKEDIN_EN.md) | Post LinkedIn individuel (1,5 pt) + critères |
| [`docs/VALIDATION/CHECKLIST_PR.md`](docs/VALIDATION/CHECKLIST_PR.md) | Une Pull Request par membre (historique Git) |

**Limites assumées** : paiement et e-mails simulés, réinitialisation sans token signé,
HTTPS et journalisation à prévoir pour la production.

---

## ✅ Vérification rapide

Depuis Git Bash, à la racine du projet :

```bash
# Syntaxe PHP
find . -type f -name '*.php' -exec /c/xampp/php/php.exe -l {} \;

# Syntaxe JS
find ./assets -type f -name '*.js' -exec node --check {} \;

# Branches distantes
git ls-remote --heads origin
```

---

<p align="center">
  <img src="https://img.shields.io/badge/Fait%20avec-❤️%20et%20PHP-777BB4?style=for-the-badge" alt="Fait avec PHP" />
</p>

<p align="center">
  <sub>Projet Web 2A — SmartPark © 2026 — Licence MIT</sub>
</p>
