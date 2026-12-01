# Installation de la base de données — SmartPark

## 1. XAMPP

1. Installer XAMPP (<https://www.apachefriends.org/>).
2. Ouvrir le panneau de contrôle et démarrer **Apache** + **MySQL**.
3. Copier le dossier `smartpark` dans `C:\xampp\htdocs\smartpark`.

## 2. Créer la base

### phpMyAdmin

1. Aller sur <http://localhost/phpmyadmin>.
2. Onglet **Importer** → choisir `database.sql` → **Exécuter**.

### Ligne de commande

```bash
mysql -u root < database.sql
```

Le script crée la base `smartpark`, la table `users`, les **6 tables de modules**
(`parking_records`, `reservation_records`, `service_records`, `subscription_records`,
`vehicle_records`, `complaint_records`), leurs clés étrangères `user_id → users.id`,
et 3 comptes de démonstration dont les mots de passe sont des hash bcrypt.

## 3. Configuration (optionnelle)

`config/database.php` lit les variables d'environnement :

| Variable | Défaut |
| --- | --- |
| `SMARTPARK_DB_HOST` | `127.0.0.1` |
| `SMARTPARK_DB_NAME` | `smartpark` |
| `SMARTPARK_DB_USER` | `root` |
| `SMARTPARK_DB_PASS` | chaîne vide |

Sous Windows PowerShell :

```powershell
$env:SMARTPARK_DB_PASS = "monmot DePasse"
$env:SMARTPARK_DB_USER = "smartpark_user"
```

## 4. Tester

- <http://localhost/smartpark/> → accueil MVC
- <http://localhost/smartpark/index.php?page=admin/login> → connexion admin
- <http://localhost/smartpark/index.php?page=admin/users> → module Utilisateurs (Admin seulement)
- <http://localhost/smartpark/index.php?page=service/manage> → CRUD d'un module (connecté)

Si MySQL n'est pas démarré, l'application bascule automatiquement sur
`storage/users.json` (mode démo). Le journal `storage/db-error.log` contient
alors la raison de la panne PDO.

## 5. Dépannage

| Symptôme | Solution |
| --- | --- |
| « Accès refusé » avec `admin@smartpark.tn` | Vérifier que `database.sql` a bien été importé, ou supprimer `storage/users.json` pour régénérer les comptes de démo. |
| Page blanche | Activer `display_errors` dans `php.ini` et regarder `storage/db-error.log`. |
| Sessions qui sautent | Vérifier que `session_start()` n'est pas appelé après du HTML (tous les fichiers passent par `index.php`). |
