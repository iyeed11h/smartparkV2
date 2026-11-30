<?php
/**
 * models/FamilyModel.php — module « famille » (démo MVC).
 * MySQL/PDO si disponible, sinon storage/families.json.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Model.php';

class FamilyModel extends Model
{
    protected static $table = 'families';

    private static function path()
    {
        return STORAGE_DIR . '/families.json';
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

    private static function normalize($row)
    {
        if (!$row) {
            return null;
        }
        $members = isset($row['members']) ? $row['members'] : array();
        if (is_string($members)) {
            $members = json_decode($members, true);
        }
        return array(
            'id'          => (string) $row['id'],
            'owner_id'    => (string) (isset($row['owner_id']) ? $row['owner_id'] : ''),
            'owner_name'  => isset($row['owner_name']) ? $row['owner_name'] : '',
            'name'        => isset($row['name']) ? $row['name'] : '',
            'email'       => isset($row['email']) ? $row['email'] : '',
            'phone'       => isset($row['phone']) ? $row['phone'] : '',
            'address'     => isset($row['address']) ? $row['address'] : '',
            'members'     => is_array($members) ? $members : array(),
            'token'       => isset($row['public_token']) ? $row['public_token'] : '',
            'created'     => isset($row['created']) ? $row['created'] : '',
        );
    }

    public static function all()
    {
        if (db()) {
            $rows = self::fetchAll('SELECT * FROM families ORDER BY id DESC');
            $out = array();
            foreach ($rows as $r) {
                $out[] = self::normalize($r);
            }
            return $out;
        }
        $out = array();
        foreach (self::load() as $r) {
            $out[] = self::normalize($r);
        }
        return $out;
    }

    /**
     * Jointure SQL reelle entre users et families (exigence "2 entites liees").
     * Retourne toutes les fiches avec le nom du proprietaire issu de users.
     */
    public static function allWithOwner()
    {
        if (db()) {
            try {
                $rows = self::fetchAll(
                    'SELECT f.*, u.name AS owner_name_from_user
                     FROM families f
                     INNER JOIN users u ON u.id = f.owner_id
                     ORDER BY f.id DESC'
                );
                $out = array();
                foreach ($rows as $r) {
                    $row = self::normalize($r);
                    if (!empty($r['owner_name_from_user'])) {
                        $row['owner_name'] = $r['owner_name_from_user'];
                    }
                    $out[] = $row;
                }
                return $out;
            } catch (PDOException $e) {
                /* Table families pas encore importee : repli sur storage/families.json. */
            }
        }
        $out = array();
        foreach (self::load() as $r) {
            $out[] = self::normalize($r);
        }
        return $out;
    }

    /** Jointure SQL filtre pour l'espace Conducteur (front office). */
    public static function forUserWithOwner($ownerId)
    {
        if (db()) {
            try {
                $rows = self::fetchAll(
                    'SELECT f.*, u.name AS owner_name_from_user
                     FROM families f
                     INNER JOIN users u ON u.id = f.owner_id
                     WHERE f.owner_id = :oid
                     ORDER BY f.id DESC',
                    array(':oid' => $ownerId)
                );
                $out = array();
                foreach ($rows as $r) {
                    $row = self::normalize($r);
                    if (!empty($r['owner_name_from_user'])) {
                        $row['owner_name'] = $r['owner_name_from_user'];
                    }
                    $out[] = $row;
                }
                return $out;
            } catch (PDOException $e) {
                /* Jointure indisponible : repli sur la liste JSON filtree. */
            }
        }
        return self::forUser($ownerId);
    }

    public static function forUser($ownerId)
    {
        $out = array();
        foreach (self::all() as $f) {
            if ((string) $f['owner_id'] === (string) $ownerId) {
                $out[] = $f;
            }
        }
        return $out;
    }

    /** Fiche individuelle avec le nom du proprietaire issu de users (jointure). */
    public static function findWithOwner($id)
    {
        if (db()) {
            try {
                $row = self::fetchOne(
                    'SELECT f.*, u.name AS owner_name_from_user
                     FROM families f
                     INNER JOIN users u ON u.id = f.owner_id
                     WHERE f.id = :id LIMIT 1',
                    array(':id' => $id)
                );
                if ($row) {
                    $family = self::normalize($row);
                    if (!empty($row['owner_name_from_user'])) {
                        $family['owner_name'] = $row['owner_name_from_user'];
                    }
                    return $family;
                }
            } catch (PDOException $e) {
                /* Repli : lecture simple ci-dessous. */
            }
        }
        return self::find($id);
    }

    public static function find($id)
    {
        if (db()) {
            return self::normalize(self::fetchOne('SELECT * FROM families WHERE id = :id LIMIT 1', array(':id' => $id)));
        }
        foreach (self::load() as $r) {
            if ((string) $r['id'] === (string) $id) {
                return self::normalize($r);
            }
        }
        return null;
    }

    public static function findByToken($token)
    {
        if ($token === '') {
            return null;
        }
        if (db()) {
            return self::normalize(self::fetchOne('SELECT * FROM families WHERE public_token = :t LIMIT 1', array(':t' => $token)));
        }
        foreach (self::load() as $r) {
            if (isset($r['public_token']) && hash_equals((string) $r['public_token'], (string) $token)) {
                return self::normalize($r);
            }
        }
        return null;
    }

    public static function create($data)
    {
        $user = current_user();
        $row = array(
            'owner_id'    => $user ? $user['id'] : '',
            'owner_name'  => $user ? $user['name'] : 'Invité',
            'name'        => trim(isset($data['name']) ? $data['name'] : ''),
            'email'       => trim(isset($data['email']) ? $data['email'] : ''),
            'phone'       => trim(isset($data['phone']) ? $data['phone'] : ''),
            'address'     => trim(isset($data['address']) ? $data['address'] : ''),
            'members'     => array(),
            'public_token'=> bin2hex(random_bytes(8)),
            'created'     => date('Y-m-d'),
        );
        if ($row['name'] === '') {
            return null;
        }

        if (db()) {
            self::run(
                'INSERT INTO families (owner_id, owner_name, name, email, phone, address, members, public_token, created)
                 VALUES (:oid, :oname, :name, :email, :phone, :address, :members, :token, :created)',
                array(
                    ':oid' => $row['owner_id'], ':oname' => $row['owner_name'], ':name' => $row['name'],
                    ':email' => $row['email'], ':phone' => $row['phone'], ':address' => $row['address'],
                    ':members' => json_encode($row['members']), ':token' => $row['public_token'], ':created' => $row['created'],
                )
            );
            $row['id'] = db()->lastInsertId();
            return self::normalize($row);
        }

        $list = self::load();
        $row['id'] = self::nextId($list);
        $list[] = $row;
        self::save($list);
        return self::normalize($row);
    }

    /** Mise à jour (U du CRUD) d'une fiche famille. */
    public static function update($id, $data)
    {
        $family = self::find($id);
        if (!$family) {
            return null;
        }
        $row = array(
            'name'    => trim(isset($data['name']) ? $data['name'] : ''),
            'email'   => trim(isset($data['email']) ? $data['email'] : ''),
            'phone'   => trim(isset($data['phone']) ? $data['phone'] : ''),
            'address' => trim(isset($data['address']) ? $data['address'] : ''),
        );
        if ($row['name'] === '') {
            return null;
        }
        if (db()) {
            self::run(
                'UPDATE families SET name = :name, email = :email, phone = :phone, address = :address WHERE id = :id',
                array(':name' => $row['name'], ':email' => $row['email'],
                      ':phone' => $row['phone'], ':address' => $row['address'], ':id' => $id)
            );
        } else {
            $list = self::load();
            foreach ($list as $i => $r) {
                if ((string) $r['id'] === (string) $id) {
                    foreach ($row as $k => $v) { $list[$i][$k] = $v; }
                }
            }
            self::save($list);
        }
        return self::find($id);
    }

    public static function addMember($id, $data)
    {
        $family = self::find($id);
        if (!$family) {
            return null;
        }
        $name = trim(isset($data['name']) ? $data['name'] : '');
        if ($name === '') {
            return null;
        }
        $member = array(
            'name'     => $name,
            'relation' => trim(isset($data['relation']) ? $data['relation'] : 'Membre'),
            'birth'    => trim(isset($data['birth']) ? $data['birth'] : ''),
        );
        $family['members'][] = $member;

        if (db()) {
            self::run('UPDATE families SET members = :m WHERE id = :id', array(
                ':m' => json_encode($family['members'], JSON_UNESCAPED_UNICODE), ':id' => $id,
            ));
        } else {
            $list = self::load();
            foreach ($list as $i => $r) {
                if ((string) $r['id'] === (string) $id) {
                    $list[$i]['members'] = $family['members'];
                }
            }
            self::save($list);
        }
        return $family;
    }

    public static function remove($id)
    {
        if (db()) {
            return self::run('DELETE FROM families WHERE id = :id', array(':id' => $id));
        }
        $list = array_filter(self::load(), function ($r) use ($id) {
            return (string) $r['id'] !== (string) $id;
        });
        return self::save($list);
    }

    public static function stats()
    {
        $all = self::all();
        $members = 0;
        foreach ($all as $f) {
            $members += count($f['members']);
        }
        return array('families' => count($all), 'members' => $members);
    }
}
