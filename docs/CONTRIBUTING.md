# Contribuer — SmartPark (Esprit PW 2A)

## Branches

Les branches suivies dans le dépôt (voir capture GitHub) :

| Branche | Responsable | Contenu |
| --- | --- | --- |
| `feature/user-auth` | Connexion / inscription | `AuthController`, `mvc/views/front/login.php`, sessions |
| `feature/user-profile` | Profil utilisateur | `mvc/views/front/profile.php`, `user_space.php` |
| `docs/contributors` | Documentation | `README.md`, `CONTRIBUTING.md`, `PROJECT_BOARD.md` |
| `feature/security-sessions` | Sécurité | CSRF, `session_regenerate_id()`, logout total |
| `feature/user-database` | Base de données | `config/database.php`, `database.sql`, `UserModel` |
| `feature/user-validation` | Validation | `assets/front/js/form-validation.js`, contrôles PHP |
| `feature/user-backoffice` | Back office | `AdminController`, `mvc/views/back/*`, `assets/back/*` |

## Règles

> Le guide détaillé, avec **un fichier par membre** (commandes push + merge),
> est dans [`docs/GIT/README.md`](GIT/README.md).

1. Créer une branche depuis `main` : `git checkout -b feature/xxx`.
2. Ne jamais committer `storage/users.json`, `storage/*.log`, ni `.env`.
3. Un commit = une modification cohérente, message préfixé :
   `feat:`, `fix:`, `docs:`, `refactor:`, `test:`.
4. Ouvrir une Pull Request vers `main` ; au moins une relecture avant fusion.
5. Déplacer la carte du GitHub Project Board de **To do** → **In progress** →
   **In review** → **Done** (voir `PROJECT_BOARD.md`).

## Vérifications avant PR

- [ ] `index.php?page=login` fonctionne avec `user@smartpark.tn / user123`
- [ ] `index.php?page=admin/login` refuse `user@smartpark.tn`
- [ ] `?page=logout` déconnecte réellement (plus de lien Admin)
- [ ] `index.php?page=admin/users` refusé pour un Conducteur
- [ ] Aucun mot de passe en clair dans le code ou les réponses
