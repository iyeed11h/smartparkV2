<?php
/**
 * models/ReclamationMessageModel.php — 2e table du module Avis / Réclamations.
 *
 * Suivi conversationnel d'une réclamation :
 *   reclamation_messages.complaint_id -> complaint_records.id
 *   reclamation_messages.sender_id    -> users.id (conducteur, agent ou admin)
 *
 * Règles métier :
 *   - chaque message est rattaché à une réclamation existante ;
 *   - le message contient entre 2 et 500 caractères ;
 *   - une note interne (is_internal = 1) n'est jamais visible côté conducteur ;
 *   - read_at est posé quand le destinataire ouvre la discussion.
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/UserModel.php';
require_once __DIR__ . '/ComplaintRecordModel.php';

class ReclamationMessageModel extends Model
{
    protected static $table = 'reclamation_messages';
    protected static $jsonFile = 'reclamation_messages';
    protected static $ready = null;

    /** Table créée automatiquement si MySQL est disponible et qu'elle manque. */
    protected static $createSql = "CREATE TABLE IF NOT EXISTS reclamation_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        complaint_id INT NOT NULL,
        sender_id INT NOT NULL,
        message TEXT NOT NULL,
        is_internal TINYINT(1) NOT NULL DEFAULT 0,
        read_at DATETIME DEFAULT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_recmsg_complaint FOREIGN KEY (complaint_id) REFERENCES complaint_records(id) ON DELETE CASCADE,
        CONSTRAINT fk_recmsg_sender FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
        KEY idx_recmsg_complaint (complaint_id),
        KEY idx_recmsg_sender (sender_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    /* ----------------------------- stockage ------------------------------- */

    /** La table complaint_records doit exister avant la contrainte FOREIGN KEY. */
    protected static function dbReady()
    {
        if (self::$ready !== null) {
            return self::$ready;
        }
        ComplaintRecordModel::all();
        $ok = false;
        if (db()) {
            try {
                db()->query('SELECT 1 FROM ' . self::$table . ' LIMIT 1');
                $ok = true;
            } catch (PDOException $e) {
                try {
                    db()->exec(self::$createSql);
                    db()->query('SELECT 1 FROM ' . self::$table . ' LIMIT 1');
                    $ok = true;
                } catch (PDOException $e2) {
                    $ok = false;
                }
            }
        }
        self::$ready = $ok;
        return $ok;
    }

    private static function path()
    {
        return STORAGE_DIR . '/' . self::$jsonFile . '.json';
    }

    private static function loadJson()
    {
        $raw = @file_get_contents(self::path());
        $list = json_decode($raw === false ? '' : $raw, true);
        return is_array($list) ? $list : array();
    }

    private static function saveJson($list)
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

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'complaint_id' => 1, 'sender_id' => 3,
                'message' => "Bonsoir, l'éclairage du niveau 2 est en panne depuis lundi.",
                'is_internal' => 0, 'read_at' => '2026-12-17 20:05:00', 'created_at' => '2026-12-17 20:02:00'),
            array('id' => 2, 'complaint_id' => 1, 'sender_id' => 1,
                'message' => 'Merci pour le signalement, une équipe passe demain matin.',
                'is_internal' => 0, 'read_at' => '2026-12-17 20:20:00', 'created_at' => '2026-12-17 20:18:00'),
            array('id' => 3, 'complaint_id' => 1, 'sender_id' => 1,
                'message' => 'Prévoir 2 projecteurs LED et vérifier le tableau électrique.',
                'is_internal' => 1, 'read_at' => '', 'created_at' => '2026-12-17 20:19:00'),
            array('id' => 4, 'complaint_id' => 1, 'sender_id' => 3,
                'message' => 'Toujours rien ce matin, le niveau 2 est complètement noir.',
                'is_internal' => 0, 'read_at' => '', 'created_at' => '2026-12-18 08:40:00'),
            array('id' => 5, 'complaint_id' => 1, 'sender_id' => 1,
                'message' => 'Réparé à 11 h, pouvez-vous confirmer ?',
                'is_internal' => 0, 'read_at' => '', 'created_at' => '2026-12-18 11:05:00'),
            array('id' => 6, 'complaint_id' => 2, 'sender_id' => 3,
                'message' => "La place B04 est trop étroite, impossible d'ouvrir la portière.",
                'is_internal' => 0, 'read_at' => '2026-12-17 19:20:00', 'created_at' => '2026-12-17 19:15:00'),
            array('id' => 7, 'complaint_id' => 2, 'sender_id' => 1,
                'message' => 'Nous vérifions le marquage au sol cette semaine.',
                'is_internal' => 0, 'read_at' => '', 'created_at' => '2026-12-17 19:18:00'),
            array('id' => 8, 'complaint_id' => 2, 'sender_id' => 1,
                'message' => 'Voir si on peut décaler la ligne de 20 cm.',
                'is_internal' => 1, 'read_at' => '', 'created_at' => '2026-12-17 19:19:00'),
        );
    }

    protected static function normalize($row)
    {
        if (!$row) {
            return null;
        }
        return array(
            'id'           => (string) (isset($row['id']) ? $row['id'] : ''),
            'complaint_id' => (string) (isset($row['complaint_id']) ? $row['complaint_id'] : ''),
            'sender_id'    => (string) (isset($row['sender_id']) ? $row['sender_id'] : ''),
            'message'      => isset($row['message']) ? (string) $row['message'] : '',
            'is_internal'  => !empty($row['is_internal']) ? 1 : 0,
            'read_at'      => isset($row['read_at']) && $row['read_at'] !== null ? (string) $row['read_at'] : '',
            'created_at'   => isset($row['created_at']) ? (string) $row['created_at'] : '',
        );
    }

    /** Toutes les lignes (les plus anciennes d'abord). */
    public static function all()
    {
        if (self::dbReady()) {
            try {
                $rows = self::fetchAll('SELECT * FROM ' . self::$table . ' ORDER BY id ASC');
                $out = array();
                foreach ($rows as $row) {
                    $out[] = self::normalize($row);
                }
                return $out;
            } catch (PDOException $e) {
                /* Repli JSON. */
            }
        }
        $list = self::loadJson();
        if (!$list) {
            $list = self::seeds();
        }
        $out = array();
        foreach ($list as $row) {
            $out[] = self::normalize($row);
        }
        return $out;
    }

    /* ------------------------------ lecture ------------------------------- */

    private static function usersById()
    {
        $users = array();
        foreach (UserModel::all() as $u) {
            $users[(string) $u['id']] = $u;
        }
        return $users;
    }

    protected static function decorateRow($row, $users)
    {
        $sid = (string) $row['sender_id'];
        $u = isset($users[$sid]) ? $users[$sid] : null;
        $row['sender_name'] = $u ? $u['name'] : 'Utilisateur #' . $sid;
        $row['sender_role'] = $u ? $u['role'] : '';
        $row['created_label'] = $row['created_at'] !== ''
            ? date('d/m/Y H:i', strtotime($row['created_at']))
            : '—';
        $row['is_internal'] = (int) $row['is_internal'];
        return $row;
    }

    /** Messages d'une réclamation (notes internes exclues par défaut). */
    public static function forComplaint($complaintId, $includeInternal = false)
    {
        $users = self::usersById();
        $out = array();
        foreach (self::all() as $row) {
            if ($row['complaint_id'] !== (string) $complaintId) {
                continue;
            }
            if (!$includeInternal && (int) $row['is_internal'] === 1) {
                continue;
            }
            $out[] = self::decorateRow($row, $users);
        }
        return $out;
    }

    /**
     * Discussions groupées par réclamation : [complaint_id => [messages...]].
     * Chaque réclamation demandée possède sa clé (même tableau vide).
     */
    public static function threadsForComplaints($complaintIds, $includeInternal = false)
    {
        $out = array();
        foreach ($complaintIds as $id) {
            $out[(string) $id] = array();
        }
        $users = self::usersById();
        foreach (self::all() as $row) {
            $cid = $row['complaint_id'];
            if (!array_key_exists($cid, $out)) {
                continue;
            }
            if (!$includeInternal && (int) $row['is_internal'] === 1) {
                continue;
            }
            $out[$cid][] = self::decorateRow($row, $users);
        }
        return $out;
    }

    /* ----------------------------- validation ----------------------------- */

    public static function validate($data, $complaintId = null)
    {
        $errors = array();
        if ($complaintId !== null && (string) $complaintId !== '') {
            if (!ComplaintRecordModel::find($complaintId)) {
                $errors[] = 'La réclamation liée est introuvable.';
            }
        }
        $message = trim(isset($data['message']) ? (string) $data['message'] : '');
        if ($message === '') {
            $errors[] = 'Le message est obligatoire.';
        } elseif (mb_strlen($message) < 2 || mb_strlen($message) > 500) {
            $errors[] = 'Le message doit contenir entre 2 et 500 caractères.';
        }
        $internal = isset($data['is_internal']) ? (string) $data['is_internal'] : '0';
        if (!in_array($internal, array('0', '1'), true)) {
            $errors[] = 'Type de message invalide.';
        } elseif ($internal === '1') {
            $u = current_user();
            if (!$u || !in_array($u['role'], array('Admin', 'Agent'), true)) {
                $errors[] = 'Seule l’équipe peut ajouter une note interne.';
            }
        }
        return $errors;
    }

    /* ------------------------------ écriture ------------------------------ */

    /** Ajoute un message au nom de l'utilisateur connecté. */
    public static function createMessage($complaintId, $message, $isInternal = false)
    {
        $u = current_user();
        $senderId = $u ? (int) $u['id'] : 0;
        $now = date('Y-m-d H:i:s');
        $row = array(
            'complaint_id' => (int) $complaintId,
            'sender_id'    => $senderId,
            'message'      => trim((string) $message),
            'is_internal'  => $isInternal ? 1 : 0,
            'read_at'      => '',
            'created_at'   => $now,
        );
        if (self::dbReady()) {
            self::run(
                'INSERT INTO ' . self::$table . ' (complaint_id, sender_id, message, is_internal, read_at, created_at)
                 VALUES (:complaint_id, :sender_id, :message, :is_internal, NULL, :created_at)',
                array(
                    ':complaint_id' => $row['complaint_id'],
                    ':sender_id'    => $row['sender_id'],
                    ':message'      => $row['message'],
                    ':is_internal'  => $row['is_internal'],
                    ':created_at'   => $row['created_at'],
                )
            );
            $row['id'] = (string) db()->lastInsertId();
            return self::normalize($row);
        }
        $list = self::loadJson();
        if (!$list) {
            $list = self::seeds();
        }
        $row['id'] = (string) self::nextId($list);
        $list[] = $row;
        return self::saveJson($list) ? self::normalize($row) : null;
    }

    /** Marque comme lus les messages des autres participants d'une réclamation. */
    public static function markRead($complaintId, $readerId)
    {
        $now = date('Y-m-d H:i:s');
        if (self::dbReady()) {
            try {
                self::run(
                    'UPDATE ' . self::$table . '
                     SET read_at = :now
                     WHERE complaint_id = :cid AND sender_id <> :uid AND read_at IS NULL',
                    array(':now' => $now, ':cid' => $complaintId, ':uid' => $readerId)
                );
            } catch (PDOException $e) {
                /* Lecture non bloquante. */
            }
            return;
        }
        $list = self::loadJson();
        if (!$list) {
            $list = self::seeds();
        }
        $changed = false;
        foreach ($list as $i => $row) {
            if ((string) $row['complaint_id'] === (string) $complaintId
                && (string) $row['sender_id'] !== (string) $readerId
                && empty($row['read_at'])) {
                $list[$i]['read_at'] = $now;
                $changed = true;
            }
        }
        if ($changed) {
            self::saveJson($list);
        }
    }
}
