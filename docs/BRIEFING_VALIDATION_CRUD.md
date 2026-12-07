# Briefing — validation finale CRUD (Iyeed)

Document de préparation orale, aligné sur la grille individuelle `/100`
(9 critères). Il sert de **fiche de révision** : quoi montrer, dans quel ordre,
et quoi dire.

---

## 1. Le site en 30 secondes

**SmartPark** est une application web de gestion de stationnement à Tunis.

- **PHP MVC sans framework**, un seul point d'entrée `index.php`, routes `?page=...`.
- **POO + PDO/MySQL**, requêtes préparées, avec **repli JSON** (`storage/`) si MySQL
  est arrêté : le site reste démontrable, la logique PDO ne change pas.
- **3 rôles** : Admin (back office), Agent (console), Conducteur (front).
- **6 modules métier**, chacun avec son CRUD de **deux entités liées**
  (`<module>_records.user_id → users.id`) :
  parking (Maamoun), réservation/paiement (Aziz), **services (Iyeed)**,
  abonnement (Adem), véhicule (Amen), réclamation (Youcef).
- **5 fonctionnalités transverses** portées par Iyeed : carte, billets QR,
  console Agent, analytics, notifications.

**Pages principales**

| Espace | Pages |
| --- | --- |
| Public | accueil, login, inscription, mot de passe oublié, recherche |
| Conducteur | espace personnel, parkings, réservations, services, abonnement, véhicules, avis, notifications, profil |
| Agent | console de validation des billets QR (`?page=agent`) |
| Admin | dashboard, analytics, utilisateurs, demandes de mot de passe, CRUD des 6 modules |

**Arborescence technique**

```
index.php                 point d'entrée + sessions
config/                   routes, base de données, mail, langues
assets/                   css / js front et back
mvc/models/               Model, UserModel, ModuleCrudModel, *RecordModel
mvc/controllers/          Controller, ModuleCrudController, *Controller
mvc/views/front|back/     layouts, pages, modules/<module>/manage.php, partials
database.sql              schéma + données de démonstration
storage/                  fichiers JSON de repli
docs/                     documentation de soutenance
```

---

## 2. Carte des routes du module Services (Iyeed)

| Route | Rôle | Fichier principal | Ce que ça prouve |
| --- | --- | --- | --- |
| `?page=services` | connecté | `mvc/controllers/ServicesController.php` → `mvc/views/front/pages/services.php` | vitrine alimentée par la **vraie table** |
| `?page=service/manage` | connecté | `mvc/views/front/modules/service/manage.php` | **CRUD front** du propriétaire |
| `?page=service/save` | connecté (POST) | `ModuleCrudController::save()` | Create / Update + validation |
| `?page=service/delete` | connecté (POST) | `ModuleCrudController::delete()` | Delete + règle métier |
| `?page=admin/service` | Admin | `mvc/views/back/modules/service/manage.php` | **CRUD back office**, toutes les lignes |

**Fichiers à ouvrir d'avance dans l'éditeur**

1. `config/routes.php` (lignes 62–67)
2. `mvc/controllers/ServicesController.php`
3. `mvc/controllers/ModuleCrudController.php`
4. `mvc/models/ServiceRecordModel.php`
5. `mvc/models/ModuleCrudModel.php` (`allWithOwner`, `create`, `update`, `remove`)
6. `mvc/views/front/modules/service/manage.php` + `_form.php` + `_table.php`
7. `mvc/models/ServiceModel.php` (catalogue → `service_records`)
8. `database.sql` (table `service_records` + FK + seeds)
9. `docs/IA_TRANSPARENCE.md` (niveau N3)

---

## 3. La grille, critère par critère

### 1.1 — CRUD de deux entités avec jointures, front & back (15 pts)

**Ce qu'il attend :** Create, Read, Update, Delete complets, sur deux entités liées
par jointure, **dans le front ET le back office**.

**Deux entités :** `service_records` (prestation) et `users` (propriétaire), liées par
`service_records.user_id → users.id` (contrainte `fk_service_records_user`).

**À montrer**

- **Read** : la liste affiche la colonne **« Propriétaire (jointure) »**, issue de
  `INNER JOIN users u ON u.id = r.user_id`.
- **Create** : formulaire front, ajout d'une prestation → elle apparaît avec le nom du
  compte connecté.
- **Update** : bouton « Modifier » → formulaire pré-rempli → prix changé → liste mise à jour.
- **Delete** : suppression d'une prestation non-Énergie → disparaît.
- **Back office** : `?page=admin/service`, mêmes actions, mais **toutes** les lignes et
  tous les propriétaires (l'Admin voit tout).

**À dire**

> « Mon entité métier est `service_records`. Elle est liée à `users` par `user_id`,
> avec une clé étrangère. La jointure est faite dans `ModuleCrudModel::allWithOwner()`
> et `forUserWithOwner()`. Le front ne montre que mes lignes ; le back office, réservé
> à l'Admin, montre toutes les lignes avec le propriétaire. »

**Preuve code** : `mvc/models/ModuleCrudModel.php` lignes 155–215.

---

### 1.2 — Fonctionnalités & règles métier (15 pts)

**Règles du module Service**

| Règle | Où | Effet |
| --- | --- | --- |
| Nom ≥ 3 caractères, ≤ 80 | `ServiceRecordModel::validate()` | erreur PHP ré-affichée |
| Catégorie fermée : Entretien / Énergie / Nettoyage | `validate()` + `fields()` | valeur falsifiée refusée |
| Prix entre 0,01 et 500 DT | `validate()` + attributs `min`/`max` | borne client + serveur |
| Durée obligatoire | `validate()` | erreur |
| **Prestation « Énergie » non supprimable** (contrat) | `canDelete()` | suppression refusée, message flash |
| Propriété des données | `ModuleCrudController::owned()` | un conducteur ne touche pas aux lignes d'un autre |

**Démo de la règle métier** : se connecter en **Admin**, ouvrir `?page=admin/service`,
cliquer « Supprimer » sur **Borne de recharge** (Énergie) → message « Suppression refusée
par une règle métier. » Puis supprimer une ligne non-Énergie → succès.

**Démo de la propriété** (front, compte Karim) : cliquer « Supprimer » sur une ligne
d'Admin (ex. Borne de recharge) → « Accès refusé : cet enregistrement appartient à un
autre compte. » Deux contrôles différents, deux messages différents.

**À dire**

> « La règle métier est dans le modèle, pas dans la vue : `canDelete()` renvoie `false`
> pour la catégorie Énergie, car ces prestations sont liées à un contrat. Le contrôleur
> vérifie la règle avant d'appeler `remove()`. »

**Bonus cohérence** : le catalogue `?page=services` lit désormais la même table
(`ServiceModel::all()` → `ServiceRecordModel::allWithOwner()`), donc la vitrine et le
CRUD affichent les mêmes données.

---

### 1.3 — Compréhension & architecture (15 pts)

**Le trajet d'une requête** (à réciter sans hésiter) :

1. `index.php` démarre la session, charge `config/database.php` et `config/routes.php`.
2. `?page=service/save` → `route_definition()` renvoie `ServicesController::save`
   + rôles autorisés.
3. Le contrôleur vérifie la connexion, le **CSRF**, la **propriété**, puis lit `$_POST`.
4. `ServiceRecordModel::validate()` valide ; en cas d'erreur, la vue est ré-affichée
   avec les valeurs et les messages.
5. `ServiceRecordModel::create()` / `update()` écrit via **PDO préparé** (ou JSON).
6. Redirection + message flash → la liste relit la jointure.

**Séparation MVC**

| Couche | Fichier | Rôle |
| --- | --- | --- |
| Routeur | `config/routes.php` | `?page=` → contrôleur + rôle |
| Contrôleur | `ServicesController` + `ModuleCrudController` | requête, droits, CSRF, rendu |
| Modèle | `ServiceRecordModel` + `ModuleCrudModel` | validation, règles, SQL/JSON |
| Vue | `views/front|back/modules/service/manage.php` + partials | HTML échappé `e()` |

**Pourquoi un socle partagé ?** Éviter la duplication (DRY) : le CRUD générique vit
dans `ModuleCrudModel` / `ModuleCrudController` ; chaque module garde **son** modèle,
**son** contrôleur et **ses** vues dédiées. Pas de vue unique partagée entre modules.

**À dire**

> « Le contrôleur ne contient pas de SQL et la vue ne contient pas de règle métier.
> Le modèle est la seule couche qui connaît la table et la validation. Le routeur
> associe chaque URL à un rôle : `admin/service` est réservé à l'Admin. »

---

### 2.1 — Contrôle et validation des saisies PHP / JS (10 pts)

**Trois couches, dans cet ordre :**

1. **HTML5** : `required`, `minlength`, `maxlength`, `min`, `max`, `pattern` générés par
   `module_field_attributes()` à partir des métadonnées du modèle.
2. **JavaScript** : `assets/js/module.validation.js` (formulaire `data-module-form`),
   miroir client (longueurs, bornes, regex, date future), messages sous le champ.
3. **PHP (autoritaire)** : `ServiceRecordModel::validate()` — le serveur ne fait jamais
   confiance au navigateur.

**Démo la plus convaincante (validation PHP)**

1. Ouvrir le formulaire, inspecter le champ prix.
2. Dans la console / l'inspecteur, passer `max="500"` à `max="9999"`.
3. Saisir `600`, soumettre → le JS et le HTML5 laissent passer, **PHP refuse** :
   « Le prix doit être compris entre 0 et 500 DT. »
4. Montrer le code `validate()` : la même règle est écrite côté serveur.

**Autre démo** : nom de 2 caractères → message JS ; vider la durée → requis.
**CSRF** : supprimer le champ `csrf_token` avant de soumettre → « Jeton CSRF invalide. »
(403).

**À dire**

> « HTML5 et le JS améliorent l'expérience, mais la sécurité est côté serveur :
> `validate()` et `verify_csrf()` s'exécutent à chaque POST. »

---

### 2.2 — Template, ergonomie, cohérence (10 pts)

- **Un seul layout front** (`views/front/layout.php`) et **un seul layout back**
  (`views/back/layout.php`) pour tous les membres : navbar, footer, cartes, badges,
  boutons, tableaux, messages flash.
- Les vues de module **composent les mêmes partials** `_form.php` / `_table.php` :
  cohérence visuelle sans dupliquer le HTML.
- **Responsive** : grilles `bento` / `grid`, tableaux scrollables horizontalement.
- **Accessibilité de base** : labels, `aria-invalid`, messages d'erreur, focus.
- **Français** partout, formats de prix `DT`, dates, badges de statut.

**À montrer** : front CRUD → back office → page publique ; le même header/footer, les
mêmes classes CSS, les mêmes cartes. Le jury doit voir **un seul site**, pas six.

---

### 2.3 — Scénario de démonstration (10 pts)

Le scénario ci-dessous (§4) est **chronométré** et suit un parcours métier :
un conducteur gère ses prestations, l'admin supervise, une règle métier bloque une
suppression. Ne pas cliquer au hasard : annoncer chaque étape.

**Structure attendue** : contexte (2 phrases) → parcours → preuve technique → conclusion.
Chaque clic a un but ; chaque écran est nommé.

---

### 3.1 — Git / GitHub / branches par module (10 pts)

**À montrer sur GitHub** (ou en terminal) :

- Branche dédiée : **`03-Iyeed-Services`**.
- Commits réguliers et explicites : ex. `feat(services): CRUD ...`,
  `fix(services): catalogue front alimente par service_records`.
- Fusion dans `main` via merge (historique conservé), pas de commit direct sur `main`.
- Traçabilité : chaque membre a sa branche (`01-Maamoun-Parking`, etc.).

**Commandes**

```powershell
git log --oneline --graph --all -20
git branch -a
git log --oneline main..03-Iyeed-Services
```

**À dire**

> « J'ai travaillé sur une branche par module. J'ai fusionné dans `main` après tests.
> L'historique montre les commits et la fusion : on peut retrouver qui a fait quoi. »

⚠️ **Le dépôt doit être public** (ou le jury ajouté comme collaborateur), sinon il ne
peut pas consulter l'historique.

---

### 3.2 — GitHub Project Board (5 pts)

**À montrer** : projet **SMART PARK** → vue **`Vue — Iyeed`** → colonnes
**Todo / In Progress / Done** (cliquer **Group by → Status** si ce n'est pas déjà fait)
→ les cartes du module Services (analyse, modèle, contrôleur, vues, validation, tests,
documentation, démo orale).

**À dire**

> « Chaque membre a sa vue. La mienne suit l'avancement des tâches du module Services,
> de la définition à la démo. »

---

### 4.1 — Transparence IA, niveau N1–N5 (10 pts)

**Déclaration : niveau N3 — Collaboration avec l'IA.**

- L'IA a proposé le squelette MVC, des vues, des modèles et de la documentation.
- Ces propositions ont été **relues, testées, corrigées et adaptées** : mot de passe
  haché, CSRF, hash retiré, liens Admin masqués, doublons supprimés, validation
  doublée, règle métier assumée.
- L'IA n'a pas choisi les modules, les règles métier, les comptes ni le scénario de
  démonstration.

**À dire**

> « Niveau N3 : l'IA m'a aidé à structurer et à rédiger des propositions. J'ai relu,
> testé et corrigé ; je sais expliquer chaque fichier et chaque choix. »

Le détail et les preuves sont dans **`docs/IA_TRANSPARENCE.md`** (§0).

---

## 4. Script de démo minuté (8–10 min)

> Avant de commencer : MySQL démarré, site ouvert, onglets préparés
> (front, back, GitHub, board, éditeur). Ne pas montrer `?page=services` comme preuve
> du CRUD : c'est la vitrine. Le CRUD noté est `service/manage` et `admin/service`.

| Temps | Action | Ce que tu dis |
| --- | --- | --- |
| 0:00 | Accueil | « SmartPark gère parkings, réservations et services. Application PHP MVC, PDO/MySQL, trois rôles. » |
| 0:30 | `?page=login` → `user@smartpark.tn / user123` | « Je me connecte comme conducteur. » |
| 0:50 | `?page=service/manage` | « Mon espace Services : modèle `ServiceRecordModel`, contrôleur `ServicesController`. » |
| 1:10 | Lire la ligne « Nettoyage express » | « Read : elle m'appartient ; la colonne Propriétaire vient de la jointure `users`. » |
| 1:40 | **Create** : « Lavage express », Entretien, 20 DT, 30 min → Ajouter | « Create : `user_id` est pris dans la session, jamais dans le formulaire. » |
| 2:30 | **Update** : Modifier → prix 22 → Enregistrer | « Update : le formulaire est pré-rempli, la validation repasse. » |
| 3:10 | **Delete** la ligne créée | « Delete : CSRF vérifié, propriété vérifiée. » |
| 3:40 | Tenter Delete sur **Borne de recharge** (ligne d'Admin) | « Contrôle de propriété : `owned()` refuse, ce n'est pas ma ligne. » |
| 4:20 | Validation : nom `ab` puis **Tab** → message JS ; puis prix 600 après avoir modifié `max` dans l'inspecteur | « HTML5, JS, puis PHP autoritaire : `validate()` refuse 600. » |
| 5:30 | Montrer `ServiceRecordModel::validate()` et `canDelete()` | « La règle est dans le modèle, pas dans la vue. » |
| 6:00 | Déconnexion → `admin@smartpark.tn / admin123` → `?page=admin/service` | « Back office : mêmes actions, toutes les lignes, colonne Propriétaire. » |
| 6:40 | Modifier une ligne ; tenter Delete sur **Borne de recharge** | « Règle métier : `canDelete()` refuse, car Énergie = contrat. » |
| 7:00 | Supprimer une ligne non-Énergie | « CRUD complet aussi côté admin. » |
| 7:10 | Tentative d'accès `?page=admin/service` avec le compte conducteur (optionnel) | « Contrôle de rôle : accès refusé. » |
| 7:30 | GitHub : branche, commits, fusion ; board `Vue — Iyeed` | « Branche par module, commits réguliers, vue de suivi. » |
| 8:30 | `docs/IA_TRANSPARENCE.md` | « Niveau N3, preuves de relecture et corrections. » |
| 9:00 | Conclusion | « CRUD deux entités jointes, front et back, validation trois couches, règle métier, traçabilité. » |

**Plan B** : si MySQL tombe, le site bascule en JSON (`storage/`) sans changer le code.
Le dire calmement : « mode démo, même logique ; PDO reprend dès que MySQL est lancé. »

---

## 5. Questions probables du jury

| Question | Réponse courte |
| --- | --- |
| Quelles sont tes deux entités ? | `service_records` et `users`, FK `user_id`. |
| Où est la jointure ? | `ModuleCrudModel::allWithOwner()` : `INNER JOIN users u ON u.id = r.user_id`. |
| Pourquoi `user_id` n'est pas dans le formulaire ? | Injecté depuis la session dans `create()` : impossible d'écrire pour un autre compte. |
| Un conducteur peut-il modifier la ligne d'un autre ? | Non : `owned()` compare `user_id` à la session, sauf Admin. |
| Où est la validation ? | HTML5 + `module.validation.js` + `validate()` en PHP (autoritaire). |
| Pourquoi le repli JSON ? | Démo robuste si MySQL est arrêté ; la logique et les règles restent identiques. |
| Comment évites-tu l'injection SQL ? | Requêtes préparées PDO, `ATTR_EMULATE_PREPARES = false`, aucune concaténation de valeur. |
| Et le XSS ? | `e()` = `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` sur toutes les sorties. |
| CSRF ? | `csrf_field()` dans chaque formulaire, `verify_csrf()` sur chaque POST. |
| Mots de passe ? | `password_hash()` / `password_verify()` (bcrypt), hash jamais exposé. |
| Pourquoi un contrôleur partagé ? | DRY : socle commun ; chaque module garde son modèle, son contrôleur et ses vues. |
| Différence front / back ? | Front = données du propriétaire ; back = Admin, toutes les lignes + jointure visible. |
| Pourquoi Énergie non supprimable ? | Règle métier : prestation sous contrat ; `canDelete()` la protège. |
| Pourquoi ce prix max 500 ? | Borne métier réaliste + validation double (client/serveur). |
| Que fait l'IA dans ton projet ? | N3 : propositions relues, testées, corrigées ; je sais expliquer le code. |
| Pourquoi `?page=services` ne prouve pas le CRUD ? | C'est la vitrine ; elle lit la même table, mais le CRUD noté est `service/manage` / `admin/service`. |

---

## 6. Checklist la veille / le matin

- [ ] **MySQL démarré** (XAMPP Control Panel → Start MySQL). Vérifier le port 3306.
- [ ] Base `smartpark` importée (`database.sql` est idempotent, sans `DROP`).
- [ ] `service_records` contient **5 lignes** (dont « Nettoyage express » pour Karim).
- [ ] Site lancé : `demarrer.bat` → <http://127.0.0.1:8000/> (ou XAMPP/htdocs).
- [ ] Connexion testée : `admin@smartpark.tn / admin123` et `user@smartpark.tn / user123`.
- [ ] `?page=service/manage` affiche 1 ligne pour Karim ; `?page=admin/service` en affiche 5.
- [ ] `?page=services` affiche 5 services (même table).
- [ ] **Dépôt GitHub public** ou jury ajouté comme collaborateur.
- [ ] Board : vue `Vue — Iyeed`, **Group by → Status** appliqué.
- [ ] **Révoquer les 3 tokens** collés dans le chat (fine-grained ×2 + classic `ghp_…`).
- [ ] Onglets ouverts : front CRUD, back CRUD, GitHub branches/commits, board, `IA_TRANSPARENCE.md`.
- [ ] Éditeur ouvert sur `ServiceRecordModel.php` et `ModuleCrudModel.php`.
- [ ] Batterie / chargeur, pas de notifications, volume du téléphone coupé.

---

## 7. Pièges à éviter

1. **Ne pas confondre** la vitrine `?page=services` et le CRUD noté
   `?page=service/manage` / `?page=admin/service`.
2. **Ne pas dire** « c'est la base de données » si MySQL est arrêté : dire « mode démo
   JSON, repli prévu ; PDO reprend au démarrage ».
3. **Ne pas supprimer** la Borne de recharge en croyant à un bug : c'est la règle métier.
4. **Ne pas modifier** `max` dans l'inspecteur sans le remettre (recharger la page après).
5. **Ne pas laisser** le jury croire que la validation est seulement HTML5 : montrer
   `validate()`.
6. **Ne pas oublier** de nommer les fichiers quand tu parles : modèle, contrôleur, vue,
   routeur, jointure.
