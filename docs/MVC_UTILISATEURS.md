# MVC du module Utilisateurs — SmartPark

Le module Utilisateurs est **transversal** : il gère la table `users` qui est jointe par les
six modules métier. Il suit exactement la même séparation que les modules métier :
**contrôleur dédié**, **modèle dédié**, **vues dédiées**, **routes dédiées** et **validation
client + serveur**.

---

## 1. Fichiers

| Couche | Fichier | Rôle |
| --- | --- | --- |
| Contrôleur | `mvc/controllers/UserController.php` | Liste, recherche, formulaire, création, mise à jour, suppression, activation. |
| Modèle | `mvc/models/UserModel.php` | Accès `users` (PDO + repli JSON), `validate()`, hachage, authentification, règles métier. |
| Vue liste | `mvc/views/back/modules/users/manage.php` | Tableau des comptes, recherche, filtres par rôle, actions. |
| Vue formulaire | `mvc/views/back/modules/users/form.php` | Création / édition avec erreurs et valeurs conservées. |
| JS client | `assets/back/js/users.js` | Aide à la saisie et validation côté navigateur. |
| Layout | `mvc/views/back/layout.php` | En-tête, barre latérale, pied de page du back office. |
| Routes | `config/routes.php` | `admin/users*`. |

Le contrôleur hérite de `mvc/controllers/Controller.php` (`render()`, `requireAdmin()`,
`checkCsrf()`, `post()`) et force `requireAdmin()` dans son constructeur : **toutes** les
routes du module sont réservées au rôle `Admin`.

---

## 2. Routes

| Route `?page=` | Méthode | Action |
| --- | --- | --- |
| `admin/users` | `index` | Liste, recherche `q`, filtre `role`, statistiques. |
| `admin/users/create` | `form` | Formulaire vide de création. |
| `admin/users/edit&id=…` | `form` | Formulaire pré-rempli d'édition. |
| `admin/users/save` (POST) | `save` | Création ou mise à jour après validation. |
| `admin/users/delete` (POST) | `delete` | Suppression contrôlée. |
| `admin/users/toggle` (POST) | `toggle` | Bascule `Active` / `Inactive`. |

Toutes les routes sont déclarées avec le rôle `array('Admin')` dans `config/routes.php` ;
le filtre de rôle du routeur bloque un Agent ou un Conducteur avant même le contrôleur.

---

## 3. Modèle `UserModel`

### Table

`users(id, name, email, password_hash, role, status, created)`.

### Champs et validation (`UserModel::validate()`)

| Champ | Règle serveur |
| --- | --- |
| `name` | 3 à 80 caractères. |
| `email` | Format valide (`FILTER_VALIDATE_EMAIL`) et **unique** (hors compte en cours d'édition). |
| `role` | `Admin`, `Agent` ou `Conducteur`. |
| `status` | `Active` ou `Inactive`. |
| `password` | ≥ 6 caractères à la création ou si modifié ; doit égaler `password_confirm`. |
| protection de soi | Un Admin ne peut pas retirer son propre rôle Admin ni se désactiver. |

Les mots de passe ne sont jamais stockés en clair : `password_hash()` à l'écriture,
`password_verify()` à l'authentification. `public_user()` retire le hash avant tout affichage.

### Méthodes principales

- `all()`, `find($id)`, `findByEmail($email)` — lecture.
- `create($data, $options)` — le rôle n'est libre que si `$options['admin'] === true` ;
  sinon il est forcé à `Conducteur` (inscription publique).
- `update($id, $data, $options)` — mise à jour, e-mail unique.
- `remove($id)` — refuse la suppression du **dernier administrateur actif**.
- `toggleStatus($id)`, `setRole()`, `setStatus()`, `resetPassword()`.
- `authenticate($email, $password)` — vérifie le hash et le statut.
- `stats()` — total, administrateurs, agents, conducteurs, actifs.

---

## 4. Contrôleur `UserController`

```text
GET  ?page=admin/users              → index()   → manage.php
GET  ?page=admin/users/create       → form()    → form.php
GET  ?page=admin/users/edit&id=…    → form()    → form.php
POST ?page=admin/users/save         → save()    → validate() puis redirect
POST ?page=admin/users/delete       → delete()  → contrôles puis redirect
POST ?page=admin/users/toggle       → toggle()  → contrôles puis redirect
```

Règles appliquées dans le contrôleur :

1. `requireAdmin()` systématique.
2. `checkCsrf()` sur chaque POST.
3. En cas d'erreur de validation, la vue formulaire est ré-affichée avec les valeurs et les
   messages (les mots de passe sont vidés).
4. Un Admin ne peut ni supprimer ni désactiver **son propre compte**.
5. La suppression du dernier administrateur est refusée par le modèle.

---

## 5. Vues et validation client

- `mvc/views/back/modules/users/manage.php` : recherche `q`, filtre `role`, badges de rôle et de
  statut, actions modifier / activer / supprimer (formulaires POST avec jeton CSRF).
- `mvc/views/back/modules/users/form.php` : champs `name`, `email`, `role`, `status`, mot de passe
  et confirmation. Les attributs HTML5 (`required`, `minlength`, `maxlength`, `type="email"`)
  sont complétés par `assets/back/js/users.js`.
- La validation PHP reste **autoritaire** : le JS ne fait qu'améliorer l'expérience.

---

## 6. Lien avec les six modules métier

La table `users` est le parent de toutes les tables métier :

```text
users (1) ──< parking_records
        ──< reservation_records
        ──< service_records
        ──< subscription_records
        ──< vehicle_records
        ──< complaint_records
```

Chaque table porte `user_id` avec
`FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE`.
La suppression d'un compte supprime donc ses enregistrements métier, sauf si une règle métier
ou une protection du dernier admin l'en empêche en amont.

Voir `docs/MVC_MODULES.md` pour le détail des six modules.
