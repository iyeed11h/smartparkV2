<?php
/**
 * models/NotificationModel.php — centre de notifications SmartPark.
 *
 * Une notification appartient soit à un utilisateur précis (user_id > 0),
 * soit à un rôle entier (user_id = 0, role = 'Admin' / 'Agent' / 'Conducteur'),
 * soit à tout le monde (user_id = 0, role = '').
 */
require_once __DIR__ . '/DataStoreModel.php';

class NotificationModel extends DataStoreModel
{
    protected static $table = 'notifications';
    protected static $jsonFile = 'notifications';

    protected static $columns = array(
        'user_id', 'role', 'title', 'body', 'type', 'link', 'read_at', 'created_at',
    );

    protected static $createSql = "CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL DEFAULT 0,
        `role` VARCHAR(20) NOT NULL DEFAULT '',
        title VARCHAR(160) NOT NULL DEFAULT '',
        body VARCHAR(500) NOT NULL DEFAULT '',
        type VARCHAR(20) NOT NULL DEFAULT 'info',
        link VARCHAR(255) NOT NULL DEFAULT '',
        read_at DATETIME NULL,
        created_at DATETIME NOT NULL,
        KEY idx_notification_user (user_id),
        KEY idx_notification_role (`role`),
        KEY idx_notification_read (read_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    protected static function seeds()
    {
        $now = time();
        return array(
            array('user_id' => 3, 'role' => '', 'title' => 'Billet confirmé — Lafayette',
                'body' => 'Votre billet est prêt. Présentez le QR code à l’entrée du parking.',
                'type' => 'success', 'link' => 'reservations', 'read_at' => '', 'created_at' => date('Y-m-d H:i:s', $now - 1800)),
            array('user_id' => 3, 'role' => '', 'title' => 'Entrée enregistrée — Lafayette',
                'body' => 'Votre véhicule est bien stationné. Bonne journée !',
                'type' => 'info', 'link' => 'reservations', 'read_at' => '', 'created_at' => date('Y-m-d H:i:s', $now - 5400)),
            array('user_id' => 3, 'role' => '', 'title' => '−20 % sur votre prochain abonnement',
                'body' => 'Offre fidélité valable jusqu’à dimanche sur toutes les formules.',
                'type' => 'promo', 'link' => 'abonnement', 'read_at' => date('Y-m-d H:i:s', $now - 86400), 'created_at' => date('Y-m-d H:i:s', $now - 172800)),
            array('user_id' => 2, 'role' => '', 'title' => 'Prise de service — Console Agent',
                'body' => '3 véhicules sont actuellement stationnés. Pensez à valider les sorties.',
                'type' => 'info', 'link' => 'agent', 'read_at' => '', 'created_at' => date('Y-m-d H:i:s', $now - 2400)),
            array('user_id' => 2, 'role' => '', 'title' => 'Nouveau véhicule entré',
                'body' => 'Lafayette · place B04 · billet SP-D0001.',
                'type' => 'success', 'link' => 'agent', 'read_at' => '', 'created_at' => date('Y-m-d H:i:s', $now - 3600)),
            array('user_id' => 1, 'role' => '', 'title' => 'Rapport quotidien disponible',
                'body' => 'Les revenus et l’occupation du jour sont prêts dans l’analytique.',
                'type' => 'info', 'link' => 'admin/analytics', 'read_at' => '', 'created_at' => date('Y-m-d H:i:s', $now - 1200)),
            array('user_id' => 1, 'role' => '', 'title' => 'Objectif de revenus atteint',
                'body' => 'La barre des 1 000 DT sur 14 jours vient d’être franchie.',
                'type' => 'success', 'link' => 'admin/analytics', 'read_at' => '', 'created_at' => date('Y-m-d H:i:s', $now - 7200)),
            array('user_id' => 1, 'role' => '', 'title' => '1 demande de mot de passe',
                'body' => 'Une demande attend une validation dans le back office.',
                'type' => 'warning', 'link' => 'admin/password-requests', 'read_at' => '', 'created_at' => date('Y-m-d H:i:s', $now - 10800)),
        );
    }

    public static function push($userId, $title, $body, $type = 'info', $link = '', $role = '')
    {
        $userId = (int) $userId;
        $role = (string) $role;
        if ($userId <= 0 && $role === '') {
            $role = '';
        }
        return self::insert(array(
            'user_id'    => $userId,
            'role'       => $role,
            'title'      => trim((string) $title),
            'body'       => trim((string) $body),
            'type'       => $type,
            'link'       => (string) $link,
            'read_at'    => '',
            'created_at' => self::now(),
        ));
    }

    /** Notification destinée à tous les membres d'un rôle. */
    public static function pushRole($role, $title, $body, $type = 'info', $link = '')
    {
        return self::push(0, $title, $body, $type, $link, $role);
    }

    private static function belongs($row, $uid, $role)
    {
        if (!$row) {
            return false;
        }
        if ((string) $row['user_id'] !== '0') {
            return (string) $row['user_id'] === (string) $uid;
        }
        return $row['role'] === '' || $row['role'] === $role;
    }

    public static function forUser($uid, $role, $limit = 30, $unreadOnly = false)
    {
        $out = array();
        foreach (self::all('id DESC') as $row) {
            if (!self::belongs($row, $uid, $role)) {
                continue;
            }
            if ($unreadOnly && $row['read_at'] !== '') {
                continue;
            }
            $out[] = $row;
        }
        usort($out, function ($a, $b) {
            $cmp = strcmp((string) $b['created_at'], (string) $a['created_at']);
            return $cmp !== 0 ? $cmp : ((int) $b['id'] - (int) $a['id']);
        });
        return array_slice($out, 0, (int) $limit);
    }

    public static function unreadCount($uid, $role)
    {
        $n = 0;
        foreach (self::all() as $row) {
            if ($row['read_at'] === '' && self::belongs($row, $uid, $role)) {
                $n++;
            }
        }
        return $n;
    }

    public static function markRead($id, $uid, $role)
    {
        $row = self::find($id);
        if (!self::belongs($row, $uid, $role)) {
            return false;
        }
        if ($row['read_at'] !== '') {
            return true;
        }
        return self::update($id, array('read_at' => self::now())) !== null;
    }

    public static function markAllRead($uid, $role)
    {
        $count = 0;
        foreach (self::all() as $row) {
            if ($row['read_at'] === '' && self::belongs($row, $uid, $role)) {
                self::update($row['id'], array('read_at' => self::now()));
                $count++;
            }
        }
        return $count;
    }

    public static function stats($uid, $role)
    {
        return array(
            'total'  => count(self::forUser($uid, $role, 9999)),
            'unread' => self::unreadCount($uid, $role),
        );
    }

    /** Icône et couleur associées au type, prêtes pour les vues. */
    public static function typeMeta($type)
    {
        $map = array(
            'success' => array('icon' => '✓', 'tone' => 'mint'),
            'warning' => array('icon' => '!', 'tone' => 'orange'),
            'promo'   => array('icon' => '★', 'tone' => 'violet'),
            'ticket'  => array('icon' => '▣', 'tone' => 'blue'),
            'system'  => array('icon' => '⚙', 'tone' => 'blue'),
            'info'    => array('icon' => 'i', 'tone' => 'blue'),
        );
        return isset($map[$type]) ? $map[$type] : $map['info'];
    }

    /** Temps relatif lisible (ex. « il y a 5 min »). */
    public static function ago($datetime)
    {
        if ($datetime === '') {
            return '';
        }
        $ts = strtotime((string) $datetime);
        if (!$ts) {
            return '';
        }
        $diff = time() - $ts;
        if ($diff < 0) {
            $diff = 0;
        }
        if ($diff < 60) {
            return 'à l’instant';
        }
        if ($diff < 3600) {
            return 'il y a ' . floor($diff / 60) . ' min';
        }
        if ($diff < 86400) {
            return 'il y a ' . floor($diff / 3600) . ' h';
        }
        if ($diff < 604800) {
            return 'il y a ' . floor($diff / 86400) . ' j';
        }
        return date('d/m/Y', $ts);
    }
}
