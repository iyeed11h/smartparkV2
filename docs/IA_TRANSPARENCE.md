# Transparence sur l'usage de l'IA générative

Document individuel — critère 4.1 (transparence, justification, esprit critique,
relecture et adaptation du code IA).

---

## 1. Déclaration

Une IA conversationnelle a servi d'**outil d'aide** : structuration du projet MVC,
rédaction de certaines vues, du modèle et des documents. Le code a ensuite été relu,
corrigé et testé localement. Elle n'a pas remplacé la réflexion du groupe.

---

## 2. Ce qui a été aidé par l'IA

- Structure `config/`, `mvc/models/`, `mvc/controllers/`, `mvc/views/front`, `mvc/views/back`, `assets/`.
- `UserModel.php` (CRUD, hachage bcrypt, repli JSON) et la matrice de rôles.
- `AuthController.php` / `AdminController.php` (sessions, CSRF, contrôle d'accès).
- Vues front/back et CSS associé.
- Assistant de support (`AssistantModel`, `AssistantController`, widget front) : base de
  connaissances locale + appel optionnel à une API compatible OpenAI. L'IA du projet
  n'a pas généré les réponses en production : le chatbot répond par règles locales,
  et la clé éventuelle reste dans `config/ai.local.php` (non versionné).
- Workflow « mot de passe oublié » (`PasswordResetModel`, `PasswordResetController`,
  vue back dédiée) : le conducteur dépose une demande, l'administrateur la traite.
- Documentation : `README.md`, `DB_INSTALL.md`, `ARCHITECTURE_EXPLICATION.md`,
  `CRITERES_VALIDATION.md`, `PREPARATION_VALIDATION.md`.

---

## 3. Justification des choix

- **PHP MVC** : répond directement aux critères « config base de données PHP »,
  « mvc/models/UserModel.php », « views front/back », « controllers ».
- **PDO avec repli JSON** : la soutenance fonctionne même si MySQL n'est pas démarré.
- **Back office Admin uniquement** : exigence « l'utilisateur ne voit rien de l'admin ».
- **CSRF + `password_hash()` + requêtes préparées** : reprise du workshop sécurité.

---

## 4. Esprit critique et corrections apportées

| Point | Correction |
| --- | --- |
| Liens Admin visibles pour tous | Masqués dans `index.php`, `navbar.php`, `footer.php`, `user_space.php` |
| Redirection `?next=admin.html` détournable | Filtrée dans le routeur / contrôleur |
| Mot de passe en clair | Remplacé par `password_hash()` / `password_verify()` |
| Rôle choisi à l'inscription | Forcé à Conducteur dans `UserModel::create()` |
| Hash exposé | `public_user()` le retire systématiquement |
| Pas de CSRF | `csrf_field()` + `verify_csrf()` sur tous les POST |
| Doublons (API JSON, ancien SQL) | Supprimés : une seule base PHP (`database.sql`) |
| Ancienne version statique | Supprimée : routes `legacy/*`, méthode `FrontController::legacy()`, pages `.html` et JS morts retirés ; tout passe par le MVC PHP (`?page=...`) |
| Nouvelle arborescence demandée | `assets/back/{css,js}/vendor`, `config/{Mailer,mail.*}`, `mvc/views/back/{pages,partials}`, `LICENSE` |
| Ancien back office JS | Supprimé avec `assets/front/js/auth.js` ; le back office est rendu par les contrôleurs PHP et gardé par le rôle Admin |
| Syntaxe | Vérifiée avec `php -l` et `node --check` : 0 erreur |

---

## 5. Ce que l'IA n'a pas fait

- Elle n'a pas choisi les modules ni réparti le travail entre les membres.
- Elle n'a pas créé le dépôt GitHub, les branches ni les Pull Requests.
- Elle n'a pas importé la base dans phpMyAdmin à notre place.
- Elle ne connaît pas le contexte local : les noms et consignes ont été fournis et vérifiés manuellement.

---

## 6. Ce que chaque membre doit dire à l'oral

> « J'ai utilisé l'IA pour structurer mon module et accelerer la rédaction. J'ai relu le
> code, testé les parcours dans le navigateur (login user, login admin, refus d'accès,
> logout, CRUD) et corrigé les erreurs. Je sais expliquer le rôle de chaque fichier :
> model, vue, contrôleur, routeur et configuration de la base. »

---

## 7. Limites assumées

- Paiement et mails simulés.
- Réinitialisation sans token signé : l'administrateur définit lui-même le nouveau
  mot de passe depuis le back office (pas de lien envoyé par e-mail).
- L'assistant utilise une API gratuite si une clé est configurée ; sinon il répond
  uniquement avec sa base locale et ne prétend pas connaître les données du compte.
- Pas encore de HTTPS ni de limitation des tentatives de connexion.
- Ces limites sont documentées dans `README.md` et `ARCHITECTURE_EXPLICATION.md`.
