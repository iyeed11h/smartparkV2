<?php
/**
 * models/PasswordResetModel.php — demandes de réinitialisation de mot de passe.
 *
 * Flux : le conducteur envoie une demande depuis ?page=forgot-password ;
 * l'administrateur la voit dans le back office (?page=admin/password-requests),
 * saisit un nouveau mot de passe puis la demande passe à « Traitée ».
 *
 * MySQL (table password_reset_requests) quand elle existe, sinon repli
 * storage/password_reset_requests.json — même logique que les autres modèles.
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/UserModel.php';

class PasswordResetModel extends Model
{
    protected static $table = 'password_reset_requests';

    /** null = pas encore testé, true/false ensuite. */
    private static $ready = null;

    /* ------------------------------ stockage ------------------------------ */

    private static function dbReady()
    {
        if (self::$ready !== null) {
            return self::$ready;
        }
        self::$ready = false;
        if (db()) {
            try {
                db()->query('SELECT 1 FROM password_reset_requests LIMIT 1');
                self::$ready = true;
            } catch (PDOException $e) {
                self::$ready = false;
            }
        }
        return self::$ready;
    }

    private static function storagePath()
    {
        return STORAGE_DIR . '/password_reset_requests.json';
    }

    private static function loadFile()
    {
        if (!is_dir(STORAGE_DIR)) {
            @mkdir(STORAGE_DIR, 0777, true);
        }
        $raw = @file_get_contents(self::storagePath());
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
        return array(
            'id'           => (string) (isset($row['id']) ? $row['id'] : ''),
            'user_id'      => (string) (isset($row['user_id']) ? $row['user_id'] : ''),
            'name'         => isset($row['name']) ? (string) $row['name'] : '',
            'email'        => isset($row['email']) ? (string) $row['email'] : '',
            'status'       => isset($row['status']) ? (string) $row['status'] : 'En attente',
            'requested_at' => isset($row['requested_at']) ? (string) $row['requested_at'] : '',
            'handled_at'   => isset($row['handled_at']) ? (string) $row['handled_at'] : '',
            'handled_by'   => isset($row['handled_by']) ? (string) $row['handled_by'] : '',
            'note'         => isset($row['note']) ? (string) $row['note'] : '',
        );
    }

    private static function rows()
    {
        if (self::dbReady()) {
            $rows = self::fetchAll('SELECT * FROM password_reset_requests ORDER BY id DESC');
            $out = array();
            foreach ($rows as $row) {
                $out[] = self::normalize($row);
            }
            return $out;
        }
        $out = array();
        foreach (self::loadFile() as $row) {
            $out[] = self::normalize($row);
        }
        return $out;
    }

    /* ------------------------------- READ -------------------------------- */

    /** Toutes les demandes, les plus récentes d'abord. */
    public static function all()
    {
        $rows = self::rows();
        usort($rows, function ($a, $b) {
            return strcmp($b['requested_at'], $a['requested_at']);
        });
        return $rows;
    }

    /** Demandes encore en attente, les plus anciennes d'abord. */
    public static function pending()
    {
        $out = array();
        foreach (self::all() as $row) {
            if ($row['status'] === 'En attente') {
                $out[] = $row;
            }
        }
        usort($out, function ($a, $b) {
            return strcmp($a['requested_at'], $b['requested_at']);
        });
        return $out;
    }

    public static function pendingCount()
    {
        return count(self::pending());
    }

    public static function find($id)
    {
        foreach (self::rows() as $row) {
            if ((string) $row['id'] === (string) $id) {
                return $row;
            }
        }
        return null;
    }

    /* ------------------------------ CREATE ------------------------------- */

    /**
     * Enregistre la demande d'un utilisateur existant.
     * Une seule demande en attente par compte : la suivante est ignorée.
     */
    public static function createFor($user, $note = '')
    {
        if (!$user || !isset($user['id'])) {
            return null;
        }
        foreach (self::pending() as $row) {
            if ((string) $row['user_id'] === (string) $user['id']) {
                return $row;
            }
        }

        $row = array(
            'user_id'      => (string) $user['id'],
            'name'         => isset($user['name']) ? (string) $user['name'] : '',
            'email'        => isset($user['email']) ? (string) $user['email'] : '',
            'status'       => 'En attente',
            'requested_at' => date('Y-m-d H:i:s'),
            'handled_at'   => null,
            'handled_by'   => null,
            'note'         => trim((string) $note),
        );

        if (self::dbReady()) {
            self::run(
                'INSERT INTO password_reset_requests (user_id, name, email, status, requested_at, note)
                 VALUES (:user_id, :name, :email, :status, :requested_at, :note)',
                array(
                    ':user_id'      => $row['user_id'],
                    ':name'         => $row['name'],
                    ':email'        => $row['email'],
                    ':status'       => $row['status'],
                    ':requested_at' => $row['requested_at'],
                    ':note'         => $row['note'],
                )
            );
            $row['id'] = db()->lastInsertId();
            return self::normalize($row);
        }

        $list = self::loadFile();
        $row['id'] = self::nextId($list);
        $list[] = $row;
        self::saveFile($list);
        return self::normalize($row);
    }

    /* ------------------------------ UPDATE ------------------------------- */

    /**
     * Réinitialise le mot de passe du demandeur puis marque la demande traitée.
     * @return array|null la demande traitée (avec name/email), sinon null
     */
    public static function approve($id, $newPassword, $adminId, $note = '')
    {
        $request = self::find($id);
        if (!$request || $request['status'] !== 'En attente') {
            return null;
        }
        if (strlen((string) $newPassword) < 6) {
            return null;
        }

        $user = UserModel::resetPassword($request['user_id'], $newPassword);
        if (!$user) {
            return null;
        }

        self::finish($request, 'Traitée', $adminId, $note);
        $request['status'] = 'Traitée';
        $request['handled_at'] = date('Y-m-d H:i:s');
        return $request;
    }

    /** Refuse une demande en attente. */
    public static function reject($id, $adminId, $note = '')
    {
        $request = self::find($id);
        if (!$request || $request['status'] !== 'En attente') {
            return null;
        }
        self::finish($request, 'Refusée', $adminId, $note);
        $request['status'] = 'Refusée';
        $request['handled_at'] = date('Y-m-d H:i:s');
        return $request;
    }

    private static function finish($request, $status, $adminId, $note)
    {
        $handledAt = date('Y-m-d H:i:s');
        $note = trim((string) $note);

        if (self::dbReady()) {
            self::run(
                'UPDATE password_reset_requests
                 SET status = :status, handled_at = :handled_at, handled_by = :handled_by, note = :note
                 WHERE id = :id',
                array(
                    ':status'     => $status,
                    ':handled_at' => $handledAt,
                    ':handled_by' => (string) $adminId,
                    ':note'       => $note,
                    ':id'         => $request['id'],
                )
            );
            return;
        }

        $list = self::loadFile();
        foreach ($list as $i => $row) {
            if ((string) $row['id'] === (string) $request['id']) {
                $list[$i]['status'] = $status;
                $list[$i]['handled_at'] = $handledAt;
                $list[$i]['handled_by'] = (string) $adminId;
                $list[$i]['note'] = $note;
            }
        }
        self::saveFile($list);
    }
}
