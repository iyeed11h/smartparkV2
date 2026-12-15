<?php
/**
 * models/ModuleCrudModel.php — socle CRUD générique des modules SmartPark.
 * PDO/MySQL quand la table existe, sinon repli storage/<module>.json.
 * Chaque module ajoute son autre paire entité <-> users via `user_id`.
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/UserModel.php';

abstract class ModuleCrudModel extends Model
{
    protected static $table = '';
    protected static $jsonFile = '';
    protected static $fields = array();
    /** Requête CREATE TABLE optionnelle (création automatique si la table manque). */
    protected static $createSql = '';

    private static $ready = array();
    private static $owners = null;

    /** Liste des champs éditables (clé => libellé). */
    public static function fields()
    {
        return static::$fields;
    }

    /** Données initiales quand ni MySQL ni fichier JSON ne sont disponibles. */
    protected static function seeds()
    {
        return array();
    }

    /** Validation serveur : tableau d'erreurs, vide si tout est valide. */
    public static function validate($data, $id = null)
    {
        return array();
    }

    /** Règle métier de suppression (surchargeable par module). */
    public static function canDelete($record)
    {
        return true;
    }

    /** Effet de bord après création/mise à jour (surchargeable). */
    public static function afterSave($record)
    {
    }

    /**
     * Migration légère exécutée une seule fois par requête, après vérification
     * de la table. Les modules peuvent y ajouter une colonne manquante sans
     * casser une base déjà installée.
     */
    protected static function ensureSchema()
    {
    }

    /** La table existe-t-elle ? Évite de mélanger PDO et JSON sur une même session. */
    protected static function dbReady()
    {
        $key = static::$table;
        if (!array_key_exists($key, self::$ready)) {
            $ok = false;
            if (db()) {
                try {
                    db()->query('SELECT 1 FROM ' . $key . ' LIMIT 1');
                    $ok = true;
                } catch (PDOException $e) {
                    /* Table absente : on tente de la créer si le module fournit un schéma. */
                    if (static::$createSql !== '') {
                        try {
                            db()->exec(static::$createSql);
                            db()->query('SELECT 1 FROM ' . $key . ' LIMIT 1');
                            $ok = true;
                        } catch (PDOException $e2) {
                            $ok = false;
                        }
                    }
                }
            }
            if ($ok) {
                static::ensureSchema();
            }
            self::$ready[$key] = $ok;
        }
        return self::$ready[$key];
    }

    private static function path()
    {
        return STORAGE_DIR . '/' . static::$jsonFile . '.json';
    }

    private static function load()
    {
        if (!is_dir(STORAGE_DIR)) {
            @mkdir(STORAGE_DIR, 0777, true);
        }
        $raw = @file_get_contents(self::path());
        $list = json_decode($raw === false ? '' : $raw, true);
        return is_array($list) ? $list : array();
    }

    private static function save($list)
    {
        if (!is_dir(STORAGE_DIR)) {
            @mkdir(STORAGE_DIR, 0777, true);
        }
        return @file_put_contents(
            self::path(),
            json_encode(array_values($list), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        ) !== false;
    }

    private static function nextId($list)
    {
        $max = 0;
        foreach ($list as $row) {
            $max = max($max, (int) $row['id']);
        }
        return $max + 1;
    }

    protected static function normalize($row)
    {
        if (!$row) {
            return null;
        }
        $out = array(
            'id'      => (string) (isset($row['id']) ? $row['id'] : ''),
            'user_id' => (string) (isset($row['user_id']) ? $row['user_id'] : ''),
        );
        foreach (static::$fields as $key => $label) {
            $out[$key] = isset($row[$key]) ? $row[$key] : '';
            /* Un champ peut demander une normalisation (ex. prix entier). */
            if (is_array($label) && isset($label['cast']) && $label['cast'] === 'int') {
                $out[$key] = (string) (int) $out[$key];
            }
        }
        return $out;
    }

    private static function ownerName($uid)
    {
        if (self::$owners === null) {
            self::$owners = array();
            foreach (UserModel::all() as $u) {
                self::$owners[(string) $u['id']] = $u['name'];
            }
        }
        return isset(self::$owners[(string) $uid]) ? self::$owners[(string) $uid] : 'Utilisateur #' . $uid;
    }

    public static function all()
    {
        if (static::dbReady()) {
            $rows = static::fetchAll('SELECT * FROM ' . static::$table . ' ORDER BY id DESC');
            $out = array();
            foreach ($rows as $r) {
                $out[] = self::normalize($r);
            }
            return $out;
        }
        $list = self::load();
        if (!$list) {
            $list = static::seeds();
        }
        $out = array();
        foreach ($list as $r) {
            $out[] = self::normalize($r);
        }
        return $out;
    }

    /**
     * Jointure users <-> module : le nom du propriétaire vient de users.
     * C'est cette méthode qui est affichée dans les vues (front et back).
     */
    public static function allWithOwner()
    {
        if (static::dbReady()) {
            try {
                $rows = static::fetchAll(
                    'SELECT r.*, u.name AS owner_from_user
                     FROM ' . static::$table . ' r
                     INNER JOIN users u ON u.id = r.user_id
                     ORDER BY r.id DESC'
                );
                $out = array();
                foreach ($rows as $r) {
                    $row = self::normalize($r);
                    $row['owner_name'] = $r['owner_from_user'];
                    $out[] = $row;
                }
                return $out;
            } catch (PDOException $e) {
                /* Table pas encore importée : repli sur le fichier JSON. */
            }
        }
        $out = array();
        foreach (self::all() as $row) {
            $row['owner_name'] = self::ownerName($row['user_id']);
            $out[] = $row;
        }
        return $out;
    }

    /**
     * Attribue une ligne à un autre compte (usage interne uniquement).
     * Sert aux actions d'administration qui agissent pour le propriétaire,
     * par exemple une demande de remboursement créée par un Admin.
     */
    public static function assignOwner($id, $uid)
    {
        if (static::dbReady()) {
            return self::run(
                'UPDATE ' . static::$table . ' SET user_id = :uid WHERE id = :id',
                array(':uid' => $uid, ':id' => $id)
            );
        }
        $list = self::load();
        foreach ($list as $i => $row) {
            if ((string) (isset($row['id']) ? $row['id'] : '') === (string) $id) {
                $list[$i]['user_id'] = $uid;
            }
        }
        return self::save($list);
    }

    /** Variante filtrée de la jointure : uniquement les données du compte courant. */
    public static function forUserWithOwner($uid)
    {
        if (static::dbReady()) {
            try {
                $rows = static::fetchAll(
                    'SELECT r.*, u.name AS owner_from_user
                     FROM ' . static::$table . ' r
                     INNER JOIN users u ON u.id = r.user_id
                     WHERE r.user_id = :uid
                     ORDER BY r.id DESC',
                    array(':uid' => $uid)
                );
                $out = array();
                foreach ($rows as $r) {
                    $row = self::normalize($r);
                    $row['owner_name'] = $r['owner_from_user'];
                    $out[] = $row;
                }
                return $out;
            } catch (PDOException $e) {
                /* Repli JSON. */
            }
        }
        $out = array();
        foreach (self::allWithOwner() as $row) {
            if ((string) $row['user_id'] === (string) $uid) {
                $out[] = $row;
            }
        }
        return $out;
    }

    public static function find($id)
    {
        if (static::dbReady()) {
            return self::normalize(self::fetchOne(
                'SELECT * FROM ' . static::$table . ' WHERE id = :id LIMIT 1',
                array(':id' => $id)
            ));
        }
        foreach (self::all() as $row) {
            if ((string) $row['id'] === (string) $id) {
                return $row;
            }
        }
        return null;
    }

    public static function create($data)
    {
        $user = current_user();
        $row = array('user_id' => $user ? $user['id'] : 0);
        foreach (static::$fields as $key => $label) {
            $row[$key] = trim(isset($data[$key]) ? (string) $data[$key] : '');
        }
        if (static::dbReady()) {
            $cols = array_merge(array('user_id'), array_keys(static::$fields));
            $marks = array();
            foreach ($cols as $c) {
                $marks[] = ':' . $c;
            }
            $params = array();
            foreach ($cols as $c) {
                $params[':' . $c] = $row[$c];
            }
            self::run(
                'INSERT INTO ' . static::$table . ' (' . implode(', ', $cols) . ') VALUES (' . implode(', ', $marks) . ')',
                $params
            );
            $row['id'] = db()->lastInsertId();
        } else {
            $list = self::load();
            if (!$list) {
                $list = static::seeds();
            }
            $row['id'] = self::nextId($list);
            $list[] = $row;
            self::save($list);
        }
        $record = self::normalize($row);
        static::afterSave($record);
        return $record;
    }

    public static function update($id, $data)
    {
        $existing = self::find($id);
        if (!$existing) {
            return null;
        }
        $row = array('user_id' => $existing['user_id']);
        foreach (static::$fields as $key => $label) {
            $row[$key] = trim(isset($data[$key]) ? (string) $data[$key] : '');
        }
        if (static::dbReady()) {
            $sets = array();
            $params = array(':id' => $id);
            foreach (static::$fields as $key => $label) {
                $sets[] = $key . ' = :' . $key;
                $params[':' . $key] = $row[$key];
            }
            self::run('UPDATE ' . static::$table . ' SET ' . implode(', ', $sets) . ' WHERE id = :id', $params);
        } else {
            $list = self::load();
            if (!$list) {
                $list = static::seeds();
            }
            foreach ($list as $i => $r) {
                if ((string) $r['id'] === (string) $id) {
                    foreach ($row as $k => $v) {
                        $list[$i][$k] = $v;
                    }
                }
            }
            self::save($list);
        }
        $record = self::normalize(array_merge(array('id' => $id), $row));
        static::afterSave($record);
        return $record;
    }

    public static function remove($id)
    {
        $record = self::find($id);
        if (!$record || !static::canDelete($record)) {
            return false;
        }
        if (static::dbReady()) {
            return self::run('DELETE FROM ' . static::$table . ' WHERE id = :id', array(':id' => $id));
        }
        $list = self::load();
        $out = array();
        foreach ($list as $r) {
            if ((string) $r['id'] !== (string) $id) {
                $out[] = $r;
            }
        }
        return self::save($out);
    }

    public static function stats()
    {
        return array('total' => count(self::allWithOwner()));
    }
}
