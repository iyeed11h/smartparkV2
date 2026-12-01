# Préparation à la soutenance — SmartPark

Questions/réponses courtes pour expliquer le projet à l'oral.

---

## Démonstration (9 étapes)

| # | URL | Ce que tu dis |
| --- | --- | --- |
| 1 | `index.php` | « Point d'entrée unique : tout passe par `?page=` et `config/routes.php`. » |
| 2 | `?page=register` | « Inscription publique : le rôle est forcé à Conducteur. » |
| 3 | `?page=login` | « Connexion utilisateur : `password_verify()`, session PHP, CSRF. » |
| 4 | `?page=user-space` | « Espace Conducteur/Agent : aucun lien d'administration. » |
| 5 | `?page=family` | « Module famille : créer une fiche, ajouter des membres. » |
| 6 | `?page=family/public&token=...` | « Carte publique avec QR code (`QrCode.php`). » |
| 7 | `?page=admin/login` | « Connexion admin dédiée : un Conducteur est refusé avant la session. » |
| 8 | `?page=admin/users` | « CRUD complet et contrôle de rôle centralisé. » |
| 8b | `?page=admin/families` | « Deux entités liées : jointure SQL users ↔ families, visible dans le back. » |
| 9 | `?page=logout` | « `session_destroy()`, cookie expiré, retour accueil. » |

---

## Axe 1.1 — CRUD

**« Où sont les opérations CRUD ? »**
« Dans `models/UserModel.php` : `create()`, `find()/all()`, `update()`, `remove()`.
`AdminController` les appelle et `views/back/pages/users.php` affiche le tableau. »

**« Comment garantir l'unicité de l'e-mail ? »**
`findByEmail()` avant création/modification + contrainte `UNIQUE` dans `database.sql`.

---

## Axe 1.2 — Rôles

- Trois rôles : Admin, Agent, Conducteur.
- Admin seul accède au back office ; Agent et Conducteur restent dans le front.
- Même en tapant directement `?page=admin/users`, `index.php` redirige vers `?page=admin/login`.
- Module famille : chaque utilisateur gère ses propres fiches ; un Admin peut aussi les modifier.

---

## Axe 1.3 — Sécurité

- `session_regenerate_id(true)` après login (anti fixation de session).
- `password_hash()` / `password_verify()` ; le hash n'est jamais envoyé aux vues (`public_user()`).
- Jeton CSRF sur tous les POST ; `e()` contre le XSS ; requêtes PDO préparées.
- Repli JSON (`storage/users.json`, `storage/families.json`) si MySQL est éteint.

---

## Axe 1.4 — Architecture

« Model = données (`models/`), View = HTML (`views/front`, `views/back/pages`),
Controller = orchestration (`controllers/`). `index.php` choisit le contrôleur selon `?page=`.
Les helpers sont dans `config/routes.php`, la config DB dans `config/database.php`,
le back office utilise Bootstrap et `assets/back/css/labtrack.css`. »

---

## Limites à assumer

- Paiement et mails simulés (`storage/mail.log`).
- Réinitialisation sans token signé.
- Pas encore de HTTPS ni de limitation des tentatives.
- QR local de démonstration.

---

## Checklist avant de répondre

- [ ] Je sais montrer le refus d'accès avec `user@smartpark.tn`
- [ ] Je sais expliquer `session_regenerate_id()`
- [ ] Je sais montrer le jeton CSRF dans un formulaire
- [ ] Je sais dire où est `public_user()` et pourquoi
- [ ] Je sais montrer les tables `users` et `families` dans phpMyAdmin
