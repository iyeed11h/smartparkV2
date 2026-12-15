<?php
/**
 * models/RemboursementRecordModel.php — table des demandes de remboursement.
 *
 * Relation : remboursement_records.reservation_id -> reservation_records.id
 *            remboursement_records.user_id        -> users.id
 *
 * Une demande est créée par le système quand un conducteur annule une
 * réservation payée et éligible. Le montant est calculé par
 * ReservationRecordModel::refundPolicy() : jamais fourni par le navigateur.
 */
require_once __DIR__ . '/ModuleCrudModel.php';
require_once __DIR__ . '/ReservationRecordModel.php';
require_once __DIR__ . '/NotificationModel.php';

class RemboursementRecordModel extends ModuleCrudModel
{
    protected static $table = 'remboursement_records';
    protected static $jsonFile = 'remboursement_records';

    protected static $createSql = "CREATE TABLE IF NOT EXISTS remboursement_records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        reservation_id INT NOT NULL,
        date_remboursement DATE NOT NULL,
        montant_rembourse DECIMAL(8,2) NOT NULL DEFAULT 0,
        motif_remboursement VARCHAR(255) NOT NULL,
        statut_remboursement ENUM('En attente','Accepté','Refusé','Effectué') NOT NULL DEFAULT 'En attente',
        CONSTRAINT fk_remboursement_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        CONSTRAINT fk_remboursement_records_reservation FOREIGN KEY (reservation_id) REFERENCES reservation_records(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    protected static $fields = array(
        'reservation_id'      => array('label' => 'Réservation', 'type' => 'select', 'required' => true),
        'date_remboursement'  => array('label' => 'Date de la demande', 'type' => 'date', 'required' => true),
        'montant_rembourse'   => array('label' => 'Montant remboursé (DT)', 'type' => 'number', 'required' => true,
            'min' => 0, 'max' => 500, 'step' => '0.01', 'format' => 'dt'),
        'motif_remboursement' => array('label' => 'Motif du remboursement', 'type' => 'select', 'required' => true),
        'statut_remboursement'=> array('label' => 'Statut', 'type' => 'select', 'required' => true),
    );

    /* ------------------------------ options ------------------------------ */

    public static function motifs()
    {
        return array(
            'Annulation conducteur',
            'Changement de programme',
            'Erreur de réservation',
            'Service non conforme',
            'Autre',
        );
    }

    public static function statuses()
    {
        return array('En attente', 'Accepté', 'Refusé', 'Effectué');
    }

    public static function statusTone($status)
    {
        switch ($status) {
            case 'En attente': return 'orange';
            case 'Accepté':    return 'violet';
            case 'Refusé':     return 'red';
            case 'Effectué':   return 'mint';
            default:           return 'violet';
        }
    }

    public static function fields()
    {
        $fields = static::$fields;
        $fields['motif_remboursement']['options'] = self::motifs();
        $fields['statut_remboursement']['options'] = self::statuses();
        return $fields;
    }

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 3, 'reservation_id' => 2,
                'date_remboursement' => date('Y-m-d'), 'montant_rembourse' => 6.5,
                'motif_remboursement' => 'Changement de programme',
                'statut_remboursement' => 'En attente'),
        );
    }

    /**
     * La table des remboursements référence reservation_records :
     * on s'assure que la table parente existe avant de créer la contrainte FK.
     */
    protected static function dbReady()
    {
        if (db()) {
            ReservationRecordModel::all();
        }
        return parent::dbReady();
    }

    /* ---------------------------- validation ----------------------------- */

    public static function validate($data, $id = null)
    {
        $errors = array();

        $reservationId = trim(isset($data['reservation_id']) ? (string) $data['reservation_id'] : '');
        $reservation = $reservationId !== '' ? ReservationRecordModel::find($reservationId) : null;
        if (!$reservation) {
            $errors[] = 'La réservation liée est introuvable.';
        }

        $date = isset($data['date_remboursement']) ? (string) $data['date_remboursement'] : '';
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date) {
            $errors[] = 'La date du remboursement est invalide.';
        }

        $amount = isset($data['montant_rembourse']) ? (float) $data['montant_rembourse'] : -1;
        if ($amount < 0 || $amount > 500) {
            $errors[] = 'Le montant remboursé doit être compris entre 0 et 500 DT.';
        } elseif ($reservation && $amount > (float) $reservation['amount'] + 0.001) {
            $errors[] = 'Le montant remboursé ne peut pas dépasser le montant de la réservation.';
        }

        $motif = trim(isset($data['motif_remboursement']) ? (string) $data['motif_remboursement'] : '');
        if (!in_array($motif, self::motifs(), true)) {
            $errors[] = 'Choisissez un motif de remboursement valide.';
        }

        $status = isset($data['statut_remboursement']) ? (string) $data['statut_remboursement'] : '';
        if (!in_array($status, self::statuses(), true)) {
            $errors[] = 'Statut de remboursement invalide.';
        }

        if ($reservation && ($id === null || (string) $id === '')) {
            if (self::forReservation($reservationId)) {
                $errors[] = 'Une demande de remboursement existe déjà pour cette réservation.';
            }
        }

        return $errors;
    }

    /** L'historique des remboursements ne doit pas être supprimé. */
    public static function canDelete($record)
    {
        return false;
    }

    /* ------------------------------ données ------------------------------ */

    public static function forUser($uid)
    {
        return self::forUserWithOwner($uid);
    }

    public static function forReservation($reservationId)
    {
        foreach (self::all() as $record) {
            if ((string) $record['reservation_id'] === (string) $reservationId) {
                return $record;
            }
        }
        return null;
    }

    public static function stats()
    {
        return self::calculateStats(self::allWithOwner());
    }

    public static function statsForUser($uid)
    {
        return self::calculateStats(self::forUser($uid));
    }

    public static function pendingCount()
    {
        $count = 0;
        foreach (self::all() as $record) {
            if ($record['statut_remboursement'] === 'En attente') {
                $count++;
            }
        }
        return $count;
    }

    private static function calculateStats($records)
    {
        $stats = array(
            'total'    => 0,
            'pending'  => 0,
            'accepted' => 0,
            'refused'  => 0,
            'done'     => 0,
            'amount'   => 0.0,
        );
        foreach ($records as $record) {
            $stats['total']++;
            $amount = isset($record['montant_rembourse']) ? (float) $record['montant_rembourse'] : 0.0;
            switch (isset($record['statut_remboursement']) ? $record['statut_remboursement'] : '') {
                case 'En attente':
                    $stats['pending']++;
                    break;
                case 'Accepté':
                    $stats['accepted']++;
                    break;
                case 'Refusé':
                    $stats['refused']++;
                    break;
                case 'Effectué':
                    $stats['done']++;
                    $stats['amount'] += $amount;
                    break;
            }
        }
        $stats['amount'] = round($stats['amount'], 2);
        return $stats;
    }

    /* ------------------------------ création ----------------------------- */

    /**
     * Crée une demande depuis une réservation payée et éligible.
     * Le montant et le statut initial sont imposés par le serveur.
     */
    public static function createForReservation($reservation, $motif)
    {
        if (!$reservation || !isset($reservation['id'])) {
            return null;
        }
        if (self::forReservation($reservation['id'])) {
            return null;
        }

        $policy = ReservationRecordModel::refundPolicy($reservation);
        if (!$policy['eligible']) {
            return null;
        }

        $motif = trim((string) $motif);
        if (!in_array($motif, self::motifs(), true)) {
            $motif = 'Annulation conducteur';
        }

        $data = array(
            'reservation_id'       => (string) $reservation['id'],
            'date_remboursement'   => date('Y-m-d'),
            'montant_rembourse'    => number_format($policy['amount'], 2, '.', ''),
            'motif_remboursement'  => $motif,
            'statut_remboursement' => 'En attente',
        );

        /* Validation serveur commune, puis création. */
        if (self::validate($data) !== array()) {
            return null;
        }

        $record = self::create($data);

        /* Si l'action est lancée par un Admin pour le compte d'un conducteur,
           la demande reste rattachée au propriétaire de la réservation. */
        $ownerId = isset($reservation['user_id']) ? (int) $reservation['user_id'] : 0;
        if ($record && $ownerId > 0 && (string) $record['user_id'] !== (string) $ownerId) {
            self::assignOwner($record['id'], $ownerId);
            $record['user_id'] = (string) $ownerId;
        }

        if ($record && class_exists('NotificationModel')) {
            NotificationModel::push(
                $ownerId,
                'Demande de remboursement enregistrée',
                'Réservation RS-' . $reservation['id'] . ' · ' . format_dt($record['montant_rembourse'])
                    . ' · statut : en attente de traitement.',
                'info',
                url('reservations')
            );
            NotificationModel::pushRole(
                'Admin',
                'Nouvelle demande de remboursement',
                'RS-' . $reservation['id'] . ' · ' . format_dt($record['montant_rembourse'])
                    . ' · ' . $motif,
                'warning',
                url('admin/remboursements')
            );
        }

        return $record;
    }

    /* ------------------------------ traitement --------------------------- */

    /**
     * Change le statut d'une demande en respectant le cycle :
     * En attente -> Accepté / Refusé ; Accepté -> Effectué.
     * Lors du passage à « Effectué », le paiement de la réservation est mis à jour.
     */
    public static function updateStatus($id, $newStatus)
    {
        $record = self::find($id);
        if (!$record || !in_array($newStatus, self::statuses(), true)) {
            return null;
        }

        $transitions = array(
            'En attente' => array('Accepté', 'Refusé'),
            'Accepté'    => array('Effectué'),
            'Refusé'     => array(),
            'Effectué'   => array(),
        );
        $current = isset($record['statut_remboursement']) ? (string) $record['statut_remboursement'] : '';
        if (!isset($transitions[$current]) || !in_array($newStatus, $transitions[$current], true)) {
            return null;
        }

        $data = array();
        foreach (static::$fields as $key => $field) {
            $data[$key] = isset($record[$key]) ? $record[$key] : '';
        }
        $data['statut_remboursement'] = $newStatus;
        $updated = parent::update($id, $data);

        if (!$updated) {
            return null;
        }

        $reservation = ReservationRecordModel::find($record['reservation_id']);
        if ($reservation && $newStatus === 'Effectué') {
            $payment = ((float) $record['montant_rembourse'] + 0.001 >= (float) $reservation['amount'])
                ? 'Remboursé'
                : 'Partiellement remboursé';
            ReservationRecordModel::markPayment($reservation['id'], $payment);
        }

        if (class_exists('NotificationModel')) {
            $ownerId = isset($record['user_id']) ? (int) $record['user_id'] : 0;
            $amount = format_dt($record['montant_rembourse']);
            $link = url('reservations');
            if ($newStatus === 'Accepté') {
                NotificationModel::push($ownerId, 'Remboursement accepté',
                    'Votre demande de ' . $amount . ' est acceptée. Le versement sera effectué prochainement.',
                    'success', $link);
            } elseif ($newStatus === 'Refusé') {
                NotificationModel::push($ownerId, 'Remboursement refusé',
                    'Votre demande de ' . $amount . ' a été refusée après vérification des conditions.',
                    'error', $link);
            } elseif ($newStatus === 'Effectué') {
                NotificationModel::push($ownerId, 'Remboursement effectué',
                    'Le remboursement de ' . $amount . ' a été effectué. Consultez votre historique.',
                    'success', $link);
            }
        }

        return $updated;
    }
}
