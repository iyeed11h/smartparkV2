<?php
/**
 * models/TicketModel.php — billets QR et validation entrée / sortie.
 *
 * Un billet est créé après paiement, affiché avec un QR code (généré côté
 * navigateur) puis scanné ou saisi par un agent à la barrière.
 *
 * Statuts : Réservé → Entré → Sorti (ou Annulé / Expiré).
 */
require_once __DIR__ . '/DataStoreModel.php';
require_once __DIR__ . '/NotificationModel.php';

class TicketModel extends DataStoreModel
{
    protected static $table = 'parking_tickets';
    protected static $jsonFile = 'parking_tickets';

    protected static $columns = array(
        'user_id', 'code', 'reservation_ref', 'parking', 'parking_id', 'spot',
        'date', 'slot', 'hours', 'amount', 'status', 'entry_at', 'exit_at', 'created_at',
    );

    protected static $createSql = "CREATE TABLE IF NOT EXISTS parking_tickets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL DEFAULT 0,
        code VARCHAR(20) NOT NULL,
        reservation_ref VARCHAR(30) NOT NULL DEFAULT '',
        parking VARCHAR(120) NOT NULL DEFAULT '',
        parking_id VARCHAR(60) NOT NULL DEFAULT '',
        spot VARCHAR(10) NOT NULL DEFAULT '',
        date DATE NULL,
        slot VARCHAR(40) NOT NULL DEFAULT '',
        hours DECIMAL(5,2) NOT NULL DEFAULT 1,
        amount DECIMAL(8,2) NOT NULL DEFAULT 0,
        status ENUM('Réservé','Entré','Sorti','Annulé','Expiré') NOT NULL DEFAULT 'Réservé',
        entry_at DATETIME NULL,
        exit_at DATETIME NULL,
        created_at DATETIME NOT NULL,
        UNIQUE KEY uq_ticket_code (code),
        KEY idx_ticket_user (user_id),
        KEY idx_ticket_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    /** Jeu de démonstration : 14 jours d'activité pour la console et l'analytique. */
    protected static function seeds()
    {
        $parkings = array(
            array('Lafayette', 'lafayette', 'B04'),
            array('Habib Bourguiba', 'habib-bourguiba', 'A07'),
            array('Berges du Lac', 'berges-du-lac', 'D21'),
            array('La Marsa', 'la-marsa', 'C09'),
            array('Gare de Tunis', 'gare-de-tunis', 'A12'),
        );
        $rows = array();
        for ($i = 0; $i < 26; $i++) {
            $p = $parkings[$i % count($parkings)];
            $daysAgo = $i % 14;
            $date = $daysAgo === 0 ? date('Y-m-d') : date('Y-m-d', strtotime('-' . $daysAgo . ' days'));
            $hour = 8 + ($i * 3) % 11;
            $entry = date('Y-m-d H:i:s', strtotime($date . ' ' . sprintf('%02d:00:00', $hour)));
            $exit = date('Y-m-d H:i:s', strtotime($entry . ' +' . (1 + ($i % 3)) . ' hours'));
            $status = 'Sorti';
            if ($i === 0 || $i === 1) {
                $status = 'Entré';
                $exit = '';
            } elseif ($i === 2) {
                $status = 'Réservé';
                $date = date('Y-m-d', strtotime('+1 day'));
                $entry = '';
                $exit = '';
            } elseif ($i === 7 || $i === 18) {
                $status = 'Annulé';
                $exit = '';
            }
            $rows[] = array(
                'user_id'         => $i % 4 === 0 ? 1 : 3,
                'code'            => 'SP-D' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'reservation_ref' => 'RS-' . (1050 + $i),
                'parking'         => $p[0],
                'parking_id'      => $p[1],
                'spot'            => $p[2],
                'date'            => $date,
                'slot'            => sprintf('%02d:00', $hour) . ' – ' . sprintf('%02d:00', min(23, $hour + 2)),
                'hours'           => 1 + ($i % 3),
                'amount'          => round(1.5 + ($i % 9) * 0.75, 2),
                'status'          => $status,
                'entry_at'        => $entry,
                'exit_at'         => $exit,
                'created_at'      => $entry,
            );
        }
        return $rows;
    }

    /* ------------------------------ helpers ------------------------------ */

    public static function statuses()
    {
        return array('Réservé', 'Entré', 'Sorti', 'Annulé', 'Expiré');
    }

    public static function statusTone($status)
    {
        switch ($status) {
            case 'Entré':   return 'mint';
            case 'Sorti':   return 'blue';
            case 'Annulé':  return 'red';
            case 'Expiré':  return 'orange';
            default:        return 'violet';
        }
    }

    /** Extrait un code depuis un contenu de QR ou une saisie libre. */
    public static function extractCode($raw)
    {
        $raw = strtoupper(trim((string) $raw));
        if (preg_match('/SP-[A-Z0-9]{4,10}/', $raw, $m)) {
            return $m[0];
        }
        return $raw;
    }

    public static function qrPayload($code)
    {
        return 'SMARTPARK:TICKET:' . strtoupper((string) $code);
    }

    public static function generateCode()
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $code = 'SP-';
            for ($i = 0; $i < 6; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (self::findByCode($code));
        return $code;
    }

    /* ------------------------------ accès ------------------------------ */

    public static function findByCode($code)
    {
        $code = self::extractCode($code);
        if ($code === '') {
            return null;
        }
        return self::findBy('code', $code);
    }

    public static function forUser($uid)
    {
        return self::where('user_id', $uid);
    }

    public static function parked()
    {
        return self::where('status', 'Entré');
    }

    public static function recent($limit = 8)
    {
        return array_slice(self::all('id DESC'), 0, (int) $limit);
    }

    /* --------------------------- création / scan --------------------------- */

    public static function createFor($data)
    {
        $user = current_user();
        $uid = $user ? (int) $user['id'] : 0;
        $amount = isset($data['amount']) ? (float) $data['amount'] : 0;
        $hours = isset($data['hours']) ? (float) $data['hours'] : 2;
        $date = isset($data['date']) && $data['date'] !== '' ? $data['date'] : date('Y-m-d');
        $ticket = self::insert(array(
            'user_id'         => $uid,
            'code'            => self::generateCode(),
            'reservation_ref' => isset($data['reservation_ref']) ? $data['reservation_ref'] : '',
            'parking'         => isset($data['parking']) ? $data['parking'] : '',
            'parking_id'      => isset($data['parking_id']) ? $data['parking_id'] : '',
            'spot'            => isset($data['spot']) ? strtoupper($data['spot']) : '',
            'date'            => $date,
            'slot'            => isset($data['slot']) ? $data['slot'] : '',
            'hours'           => $hours,
            'amount'          => $amount,
            'status'          => 'Réservé',
            'entry_at'        => '',
            'exit_at'         => '',
            'created_at'      => self::now(),
        ));

        if ($ticket && class_exists('NotificationModel')) {
            NotificationModel::push(
                $uid,
                'Billet confirmé — ' . $ticket['parking'],
                'Votre billet ' . $ticket['code'] . ' est prêt. Présentez le QR code à l’entrée.',
                'success',
                url('reservations'),
                ''
            );
        }
        return $ticket;
    }

    /** Entrée : le billet doit être au statut « Réservé ». */
    public static function checkIn($rawCode)
    {
        $ticket = self::findByCode($rawCode);
        if (!$ticket) {
            return array('ok' => false, 'message' => 'Billet introuvable. Vérifiez le code saisi.');
        }
        if ($ticket['status'] === 'Entré') {
            return array('ok' => false, 'message' => 'Ce véhicule est déjà entré (' . $ticket['entry_at'] . ').', 'ticket' => $ticket);
        }
        if ($ticket['status'] === 'Sorti') {
            return array('ok' => false, 'message' => 'Ce billet a déjà été utilisé et clôturé.', 'ticket' => $ticket);
        }
        if (in_array($ticket['status'], array('Annulé', 'Expiré'), true)) {
            return array('ok' => false, 'message' => 'Ce billet est ' . strtolower($ticket['status']) . '.', 'ticket' => $ticket);
        }

        $updated = self::update($ticket['id'], array(
            'status'   => 'Entré',
            'entry_at' => self::now(),
            'exit_at'  => '',
        ));
        self::notifyCheck('in', $updated);
        return array('ok' => true, 'action' => 'in', 'message' => 'Entrée validée. Barrière ouverte.', 'ticket' => $updated);
    }

    /** Sortie : le billet doit être au statut « Entré ». */
    public static function checkOut($rawCode)
    {
        $ticket = self::findByCode($rawCode);
        if (!$ticket) {
            return array('ok' => false, 'message' => 'Billet introuvable. Vérifiez le code saisi.');
        }
        if ($ticket['status'] !== 'Entré') {
            return array('ok' => false, 'message' => 'Aucune entrée active pour ce billet (' . $ticket['status'] . ').', 'ticket' => $ticket);
        }

        $updated = self::update($ticket['id'], array(
            'status'  => 'Sorti',
            'exit_at' => self::now(),
        ));
        self::notifyCheck('out', $updated);
        return array('ok' => true, 'action' => 'out', 'message' => 'Sortie validée. Bonne route !', 'ticket' => $updated);
    }

    /** Validation automatique : entrée si réservé, sortie si déjà entré. */
    public static function validate($rawCode)
    {
        $ticket = self::findByCode($rawCode);
        if (!$ticket) {
            return array('ok' => false, 'message' => 'Billet introuvable. Vérifiez le code saisi.');
        }
        return $ticket['status'] === 'Entré' ? self::checkOut($ticket['code']) : self::checkIn($ticket['code']);
    }

    private static function notifyCheck($action, $ticket)
    {
        if (!$ticket || !class_exists('NotificationModel')) {
            return;
        }
        $isIn = $action === 'in';
        NotificationModel::push(
            (int) $ticket['user_id'],
            $isIn ? 'Entrée enregistrée — ' . $ticket['parking'] : 'Sortie enregistrée — ' . $ticket['parking'],
            $isIn
                ? 'Votre véhicule est bien stationné. Billet ' . $ticket['code'] . '.'
                : 'Votre stationnement est clôturé. Billet ' . $ticket['code'] . '.',
            $isIn ? 'info' : 'success',
            url('reservations'),
            ''
        );
        NotificationModel::pushRole(
            'Agent',
            $isIn ? 'Véhicule entré' : 'Véhicule sorti',
            $ticket['parking'] . ' · place ' . $ticket['spot'] . ' · ' . $ticket['code'],
            $isIn ? 'info' : 'success',
            url('agent')
        );
        NotificationModel::pushRole(
            'Admin',
            $isIn ? 'Entrée parking' : 'Sortie parking',
            $ticket['parking'] . ' · ' . $ticket['code'] . ' · ' . number_format((float) $ticket['amount'], 2, ',', ' ') . ' DT',
            'info',
            url('admin/analytics')
        );
    }

    /* ------------------------------ stats ------------------------------ */

    public static function stats()
    {
        $all = self::all();
        $today = date('Y-m-d');
        $parked = 0;
        $reserved = 0;
        $entriesToday = 0;
        $exitsToday = 0;
        $revenue = 0.0;
        foreach ($all as $t) {
            if ($t['status'] === 'Entré') {
                $parked++;
            }
            if ($t['status'] === 'Réservé') {
                $reserved++;
            }
            if (substr((string) $t['entry_at'], 0, 10) === $today) {
                $entriesToday++;
            }
            if (substr((string) $t['exit_at'], 0, 10) === $today) {
                $exitsToday++;
            }
            if (!in_array($t['status'], array('Annulé', 'Expiré'), true)) {
                $revenue += (float) $t['amount'];
            }
        }
        return array(
            'total'          => count($all),
            'parked'         => $parked,
            'reserved'       => $reserved,
            'entries_today'  => $entriesToday,
            'exits_today'    => $exitsToday,
            'revenue'        => round($revenue, 2),
            'revenue_today'  => self::revenueOn($today),
            'avg'            => count($all) ? round($revenue / count($all), 2) : 0,
        );
    }

    public static function revenueOn($date)
    {
        $sum = 0.0;
        foreach (self::all() as $t) {
            if (substr((string) $t['created_at'], 0, 10) === $date && !in_array($t['status'], array('Annulé', 'Expiré'), true)) {
                $sum += (float) $t['amount'];
            }
        }
        return round($sum, 2);
    }
}
