<?php
/**
 * models/DataStoreModel.php — socle de stockage des fonctionnalités « temps réel »
 * (billets QR, notifications).
 *
 * Même philosophie que ModuleCrudModel : MySQL/PDO quand la table existe (elle est
 * créée automatiquement au premier accès), sinon repli sur storage/<fichier>.json.
 * Les modèles enfants déclarent leurs colonnes et un éventuel jeu de démonstration.
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';

abstract class DataStoreModel extends Model
{
    protected static $table = '';
    protected static $jsonFile = '';
    protected static $columns = array();
    protected static $createSql = '';

    /** Colonnes que l'on peut laisser vides (DATETIME NULL côté MySQL). */
    protected static $nullable = array('entry_at', 'exit_at', 'read_at', 'handled_at');

    private static $ready = array();
    private static $seeded = array();

    /** Jeu de démonstration utilisé quand la table est vide. */
    protected static function seeds()
    {
        return array();
    }

    protected static function now()
    {
        return date('Y-m-d H:i:s');
    }

    /** La table existe-t-elle ? Sinon on tente de la créer, sinon repli JSON. */
    protected static function dbReady()
    {
        $key = static::$table;
        if (array_key_exists($key, self::$ready)) {
            return self::$ready[$key];
        }

        $ok = false;
        if (db()) {
            try {
                db()->query('SELECT 1 FROM ' . $key . ' LIMIT 1');
                $ok = true;
            } catch (PDOException $e) {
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
        self::$ready[$key] = $ok;

        if ($ok) {
            self::seedDatabaseOnce();
        }
        return $ok;
    }

    /** Remplit une table MySQL vide avec les données de démonstration. */
    private static function seedDatabaseOnce()
    {
        $key = static::$table;
        if (!empty(self::$seeded[$key])) {
            return;
        }
        self::$seeded[$key] = true;
        try {
            $count = (int) db()->query('SELECT COUNT(*) FROM ' . $key)->fetchColumn();
            if ($count > 0) {
                return;
            }
            foreach (static::seeds() as $row) {
                self::insertRaw($row);
            }
        } catch (PDOException $e) {
            /* Table sans jeu de démonstration : rien à faire. */
        }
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
        if ($raw === false || trim($raw) === '') {
            $seeds = static::seeds();
            if ($seeds) {
                self::save($seeds);
            }
            return $seeds;
        }
        $list = json_decode($raw, true);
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
            $max = max($max, (int) (isset($row['id']) ? $row['id'] : 0));
        }
        return $max + 1;
    }

    /** Toutes les colonnes présentes, avec des valeurs vides par défaut. */
    protected static function normalize($row)
    {
        if (!$row) {
            return null;
        }
        $out = array('id' => (string) (isset($row['id']) ? $row['id'] : ''));
        foreach (static::$columns as $col) {
            $out[$col] = isset($row[$col]) ? $row[$col] : '';
        }
        return $out;
    }

    private static function prepare($data, $withCreated = false)
    {
        $row = array();
        foreach (static::$columns as $col) {
            if (array_key_exists($col, $data)) {
                $row[$col] = is_string($data[$col]) ? trim($data[$col]) : $data[$col];
            }
        }
        if ($withCreated && in_array('created_at', static::$columns, true) && empty($row['created_at'])) {
            $row['created_at'] = self::now();
        }
        return $row;
    }

    /** Insertion interne (sans appel de hook) utilisée aussi pour les seeds. */
    protected static function insertRaw($data)
    {
        $row = $data;
        if (in_array('created_at', static::$columns, true) && empty($row['created_at'])) {
            $row['created_at'] = self::now();
        }

        if (self::dbReady()) {
            $cols = array();
            $marks = array();
            $params = array();
            foreach (static::$columns as $col) {
                if (!array_key_exists($col, $row)) {
                    continue;
                }
                $cols[] = '`' . $col . '`';
                $marks[] = ':' . $col;
                $value = $row[$col];
                if ($value === '' && in_array($col, static::$nullable, true)) {
                    $value = null;
                } elseif ($value === '' && preg_match('/_at$/', $col)) {
                    $value = null;
                }
                $params[':' . $col] = $value;
            }
            $sql = 'INSERT INTO ' . static::$table . ' (' . implode(', ', $cols) . ') VALUES (' . implode(', ', $marks) . ')';
            self::run($sql, $params);
            return (string) db()->lastInsertId();
        }

        $list = self::load();
        $row['id'] = self::nextId($list);
        $list[] = $row;
        self::save($list);
        return (string) $row['id'];
    }

    public static function all($order = 'id DESC')
    {
        if (self::dbReady()) {
            $rows = static::fetchAll('SELECT * FROM ' . static::$table . ' ORDER BY ' . $order);
            $out = array();
            foreach ($rows as $row) {
                $out[] = self::normalize($row);
            }
            return $out;
        }
        $out = array();
        foreach (self::load() as $row) {
            $out[] = self::normalize($row);
        }
        return $out;
    }

    public static function find($id)
    {
        if (self::dbReady()) {
            return self::normalize(self::fetchOne(
                'SELECT * FROM ' . static::$table . ' WHERE id = :id LIMIT 1',
                array(':id' => $id)
            ));
        }
        foreach (self::load() as $row) {
            if ((string) (isset($row['id']) ? $row['id'] : '') === (string) $id) {
                return self::normalize($row);
            }
        }
        return null;
    }

    public static function findBy($column, $value)
    {
        if (!in_array($column, static::$columns, true)) {
            return null;
        }
        if (self::dbReady()) {
            return self::normalize(self::fetchOne(
                'SELECT * FROM ' . static::$table . ' WHERE `' . $column . '` = :value ORDER BY id DESC LIMIT 1',
                array(':value' => $value)
            ));
        }
        foreach (self::load() as $row) {
            if (isset($row[$column]) && (string) $row[$column] === (string) $value) {
                return self::normalize($row);
            }
        }
        return null;
    }

    public static function where($column, $value)
    {
        if (!in_array($column, static::$columns, true)) {
            return array();
        }
        $out = array();
        foreach (self::all() as $row) {
            if (isset($row[$column]) && (string) $row[$column] === (string) $value) {
                $out[] = $row;
            }
        }
        return $out;
    }

    public static function insert($data)
    {
        $row = self::prepare($data, true);
        $id = self::insertRaw($row);
        return self::find($id);
    }

    public static function update($id, $data)
    {
        $existing = self::find($id);
        if (!$existing) {
            return null;
        }
        $row = self::prepare($data);

        if (self::dbReady()) {
            if ($row) {
                $sets = array();
                $params = array(':id' => $id);
                foreach ($row as $col => $value) {
                    $sets[] = '`' . $col . '` = :' . $col;
                    if ($value === '' && in_array($col, static::$nullable, true)) {
                        $value = null;
                    }
                    $params[':' . $col] = $value;
                }
                self::run('UPDATE ' . static::$table . ' SET ' . implode(', ', $sets) . ' WHERE id = :id', $params);
            }
            return self::find($id);
        }

        $list = self::load();
        foreach ($list as $i => $r) {
            if ((string) (isset($r['id']) ? $r['id'] : '') === (string) $id) {
                foreach ($row as $col => $value) {
                    $list[$i][$col] = $value;
                }
            }
        }
        self::save($list);
        return self::find($id);
    }

    public static function delete($id)
    {
        if (!self::find($id)) {
            return false;
        }
        if (self::dbReady()) {
            return self::run('DELETE FROM ' . static::$table . ' WHERE id = :id', array(':id' => $id));
        }
        $list = self::load();
        $out = array();
        foreach ($list as $row) {
            if ((string) (isset($row['id']) ? $row['id'] : '') !== (string) $id) {
                $out[] = $row;
            }
        }
        return self::save($out);
    }

    public static function count()
    {
        if (self::dbReady()) {
            return (int) db()->query('SELECT COUNT(*) FROM ' . static::$table)->fetchColumn();
        }
        return count(self::load());
    }
}
