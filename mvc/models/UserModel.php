<?php
/**
 * models/UserModel.php — MODÈLE « utilisateurs » (MVC).
 *
 * Deux modes de stockage, une seule interface :
 *  - MySQL/PDO quand config/database.php arrive à se connecter ;
 *  - storage/users.json sinon (mode démo, mots de passe hachés quand même).
 *
 * Règles métier :
 *  - l'inscription publique force le rôle « Conducteur » ;
 *  - seul le back office (AdminController) peut changer rôle / statut / MDP ;
 *  - le hash bcrypt n'est jamais renvoyé aux vues (public_user()).
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';

class UserModel extends Model
{
    protected static $table = 'users';

    /* ------------------------------ stockage ------------------------------ */

    private static function storagePath()
    {
        return STORAGE_DIR . '/users.json';
    }

    private static function seed()
    {
        return array(
            array(
                'id'            => 1,
                'name'          => 'Admin SmartPark',
                'email'         => 'admin@smartpark.tn',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'          => 'Admin',
                'status'        => 'Active',
                'created'       => date('Y-m-d'),
            ),
            array(
                'id'            => 2,
                'name'          => 'Mehdi Jlassi',
                'email'         => 'agent@smartpark.tn',
                'password_hash' => password_hash('agent123', PASSWORD_DEFAULT),
                'role'          => 'Agent',
                'status'        => 'Active',
                'created'       => date('Y-m-d'),
            ),
            array(
                'id'            => 3,
                'name'          => 'Karim Trabelsi',
                'email'         => 'user@smartpark.tn',
                'password_hash' => password_hash('user123', PASSWORD_DEFAULT),
                'role'          => 'Conducteur',
                'status'        => 'Active',
                'created'       => date('Y-m-d'),
            ),
        );
    }

    private static function loadFile()
    {
        if (!is_dir(STORAGE_DIR)) {
            @mkdir(STORAGE_DIR, 0777, true);
        }
        $path = self::storagePath();
        if (!file_exists($path)) {
            self::saveFile(self::seed());
        }
        $raw = @file_get_contents($path);
        $list = json_decode($raw === false ? '' : $raw, true);
        return is_array($list) ? $list : array();
    }

    private static function saveFile($list)
    {
        if (!is_dir(STORAGE_DIR)) {
            @mkdir(STORAGE_DIR, 0777, true);
        }
        return @file_put_contents(
            self::storagePath(),
            json_encode(array_values($list), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        ) !== false;
    }

    /** Toutes les lignes, y compris password_hash (usage interne uniquement). */
    private static function rows()
    {
        if (db()) {
            return self::fetchAll('SELECT * FROM users ORDER BY id');
        }
        return self::loadFile();
    }

    private static function rowById($id)
    {
        if (db()) {
            return self::fetchOne('SELECT * FROM users WHERE id = :id LIMIT 1', array(':id' => $id));
        }
        foreach (self::loadFile() as $u) {
            if ((string) $u['id'] === (string) $id) {
                return $u;
            }
        }
        return null;
    }

    private static function rowByEmail($email)
    {
        $email = strtolower(trim((string) $email));
        if (db()) {
            return self::fetchOne('SELECT * FROM users WHERE email = :email LIMIT 1', array(':email' => $email));
        }
        foreach (self::loadFile() as $u) {
            if (strtolower($u['email']) === $email) {
                return $u;
            }
        }
        return null;
    }

    private static function nextId($list)
    {
        $max = 0;
        foreach ($list as $u) {
            $max = max($max, (int) $u['id']);
        }
        return $max + 1;
    }

    private static function validRole($role)
    {
        return in_array($role, array('Admin', 'Agent', 'Conducteur'), true) ? $role : 'Conducteur';
    }

    private static function validStatus($status)
    {
        return $status === 'Inactive' ? 'Inactive' : 'Active';
    }

    /* ------------------------------- READ -------------------------------- */

    /** Liste publique (sans hash) pour les vues. */
    public static function all()
    {
        $out = array();
        foreach (self::rows() as $u) {
            $out[] = public_user($u);
        }
        return $out;
    }

    public static function find($id)
    {
        $u = self::rowById($id);
        return $u ? public_user($u) : null;
    }

    public static function findByEmail($email)
    {
        $u = self::rowByEmail($email);
        return $u ? public_user($u) : null;
    }

    /* ---------------------------- VALIDATION ----------------------------- */

    /**
     * Validation serveur du formulaire de gestion des utilisateurs.
     * Miroir de assets/back/js/users.js : le PHP reste la source de vérité.
     *
     * @param array       $data name, email, role, status, password, password_confirm
     * @param string|null $id   identifiant en modification (null en création)
     * @return array liste des erreurs (vide si tout est valide)
     */
    public static function validate($data, $id = null)
    {
        $errors = array();
        $name  = trim(isset($data['name']) ? (string) $data['name'] : '');
        $email = strtolower(trim(isset($data['email']) ? (string) $data['email'] : ''));
        $role  = isset($data['role']) ? (string) $data['role'] : '';
        $status = isset($data['status']) ? (string) $data['status'] : '';
        $password = isset($data['password']) ? (string) $data['password'] : '';
        $confirm  = isset($data['password_confirm']) ? (string) $data['password_confirm'] : '';

        if (mb_strlen($name) < 3) {
            $errors[] = 'Le nom doit contenir au moins 3 caractères.';
        }
        if (mb_strlen($name) > 80) {
            $errors[] = 'Le nom ne doit pas dépasser 80 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse e-mail invalide.';
        } else {
            $exists = self::findByEmail($email);
            if ($exists && (string) $exists['id'] !== (string) $id) {
                $errors[] = 'Cet e-mail est déjà utilisé par un autre compte.';
            }
        }
        if (!in_array($role, array('Admin', 'Agent', 'Conducteur'), true)) {
            $errors[] = 'Rôle invalide : Admin, Agent ou Conducteur.';
        }
        if (!in_array($status, array('Active', 'Inactive'), true)) {
            $errors[] = 'Statut invalide : Active ou Inactive.';
        }

        $creating = $id === null || (string) $id === '';
        if ($creating || $password !== '') {
            if (strlen($password) < 6) {
                $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
            }
            if ($password !== $confirm) {
                $errors[] = 'Les deux mots de passe ne correspondent pas.';
            }
        }

        /* Un admin ne peut pas se retirer lui-même ses droits ni se désactiver. */
        $me = current_user();
        if ($me && (string) $me['id'] === (string) $id) {
            if ($role !== 'Admin') {
                $errors[] = 'Vous ne pouvez pas retirer votre propre rôle Admin.';
            }
            if ($status !== 'Active') {
                $errors[] = 'Vous ne pouvez pas désactiver votre propre compte.';
            }
        }

        return $errors;
    }

    /* ------------------------------ CREATE ------------------------------- */

    /**
     * $options['admin'] = true autorise le choix du rôle (back office uniquement).
     * Sans cette option, le rôle est forcé à « Conducteur ».
     */
    public static function create($data, $options = array())
    {
        $email = strtolower(trim(isset($data['email']) ? $data['email'] : ''));
        if ($email === '' || self::rowByEmail($email)) {
            return null;
        }

        $role = !empty($options['admin']) ? self::validRole(isset($data['role']) ? $data['role'] : '') : 'Conducteur';
        $row = array(
            'name'          => trim(isset($data['name']) ? $data['name'] : ''),
            'email'         => $email,
            'password_hash' => password_hash(isset($data['password']) && $data['password'] !== '' ? $data['password'] : 'smart2026', PASSWORD_DEFAULT),
            'role'          => $role,
            'status'        => self::validStatus(isset($data['status']) ? $data['status'] : 'Active'),
            'created'       => date('Y-m-d'),
        );

        if (db()) {
            self::run(
                'INSERT INTO users (name, email, password_hash, role, status, created) VALUES (:name, :email, :hash, :role, :status, :created)',
                array(':name' => $row['name'], ':email' => $row['email'], ':hash' => $row['password_hash'],
                    ':role' => $row['role'], ':status' => $row['status'], ':created' => $row['created'])
            );
            $row['id'] = db()->lastInsertId();
            return public_user($row);
        }

        $list = self::loadFile();
        $row['id'] = self::nextId($list);
        $list[] = $row;
        self::saveFile($list);
        return public_user($row);
    }

    /* ------------------------------ UPDATE ------------------------------- */

    public static function update($id, $data, $options = array())
    {
        $row = self::rowById($id);
        if (!$row) {
            return null;
        }

        if (isset($data['name']) && trim($data['name']) !== '') {
            $row['name'] = trim($data['name']);
        }
        if (isset($data['email']) && trim($data['email']) !== '') {
            $email = strtolower(trim($data['email']));
            $other = self::rowByEmail($email);
            if (!$other || (string) $other['id'] === (string) $id) {
                $row['email'] = $email;
            }
        }
        if (!empty($options['admin'])) {
            if (isset($data['role'])) {
                $row['role'] = self::validRole($data['role']);
            }
            if (isset($data['status'])) {
                $row['status'] = self::validStatus($data['status']);
            }
        }
        if (isset($data['password']) && $data['password'] !== '') {
            $row['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (db()) {
            self::run(
                'UPDATE users SET name = :name, email = :email, password_hash = :hash, role = :role, status = :status WHERE id = :id',
                array(':name' => $row['name'], ':email' => $row['email'], ':hash' => $row['password_hash'],
                    ':role' => $row['role'], ':status' => $row['status'], ':id' => $id)
            );
        } else {
            $list = self::loadFile();
            foreach ($list as $i => $u) {
                if ((string) $u['id'] === (string) $id) {
                    $list[$i] = $row;
                }
            }
            self::saveFile($list);
        }
        return public_user($row);
    }

    /* ------------------------------ DELETE ------------------------------- */

    public static function remove($id)
    {
        $row = self::rowById($id);
        if (!$row) {
            return false;
        }

        /* On ne supprime pas le dernier administrateur. */
        if ($row['role'] === 'Admin') {
            $admins = 0;
            foreach (self::rows() as $u) {
                if ($u['role'] === 'Admin' && $u['status'] === 'Active') {
                    $admins++;
                }
            }
            if ($admins <= 1) {
                return false;
            }
        }

        if (db()) {
            return self::run('DELETE FROM users WHERE id = :id', array(':id' => $id));
        }
        $list = array_filter(self::loadFile(), function ($u) use ($id) {
            return (string) $u['id'] !== (string) $id;
        });
        return self::saveFile($list);
    }

    /* --------------------------- MÉTIER / AUTH --------------------------- */

    public static function setRole($id, $role)
    {
        return self::update($id, array('role' => $role), array('admin' => true));
    }

    public static function setStatus($id, $status)
    {
        return self::update($id, array('status' => $status), array('admin' => true));
    }

    public static function toggleStatus($id)
    {
        $u = self::rowById($id);
        if (!$u) {
            return null;
        }
        return self::setStatus($id, $u['status'] === 'Active' ? 'Inactive' : 'Active');
    }

    public static function resetPassword($id, $newPassword)
    {
        if (strlen((string) $newPassword) < 6) {
            return null;
        }
        return self::update($id, array('password' => $newPassword), array('admin' => true));
    }

    public static function authenticate($email, $password)
    {
        $row = self::rowByEmail($email);
        if (!$row || $row['status'] !== 'Active') {
            return null;
        }
        if (!password_verify((string) $password, $row['password_hash'])) {
            return null;
        }
        return public_user($row);
    }

    public static function stats()
    {
        $all = self::rows();
        $active = 0;
        $admins = 0;
        foreach ($all as $u) {
            if ($u['status'] === 'Active') {
                $active++;
            }
            if ($u['role'] === 'Admin') {
                $admins++;
            }
        }
        return array(
            'total'   => count($all),
            'active'  => $active,
            'inactive'=> count($all) - $active,
            'admins'  => $admins,
        );
    }
}
