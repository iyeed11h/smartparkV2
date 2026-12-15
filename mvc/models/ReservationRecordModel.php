<?php
/**
 * models/ReservationRecordModel.php — entité CRUD du module Réservation.
 *
 * Deux entités liées : reservation_records.user_id -> users.id (jointure SQL)
 * et remboursement_records.reservation_id -> reservation_records.id (module
 * Remboursement). Le statut de la réservation est géré séparément du paiement :
 *   - status  : Confirmée / Annulée
 *   - payment : Payé / À régler / Remboursé / Partiellement remboursé
 *
 * Règle métier de remboursement (calculée côté serveur, jamais côté client) :
 *   - annulation à 48 h ou plus avant la date  -> remboursement intégral ;
 *   - annulation entre 24 h et 48 h           -> remboursement de 50 % ;
 *   - annulation à moins de 24 h              -> aucun remboursement ;
 *   - seules les réservations payées sont concernées.
 */
require_once __DIR__ . '/ModuleCrudModel.php';

class ReservationRecordModel extends ModuleCrudModel
{
    protected static $table = 'reservation_records';
    protected static $jsonFile = 'reservation_records';

    /** Table créée automatiquement si MySQL est disponible et qu'elle manque. */
    protected static $createSql = "CREATE TABLE IF NOT EXISTS reservation_records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        parking VARCHAR(120) NOT NULL,
        spot VARCHAR(10) NOT NULL,
        date DATE NOT NULL,
        amount DECIMAL(8,2) NOT NULL,
        payment ENUM('Payé','À régler','Remboursé','Partiellement remboursé') NOT NULL DEFAULT 'À régler',
        status ENUM('Confirmée','Annulée') NOT NULL DEFAULT 'Confirmée',
        CONSTRAINT fk_reservation_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    protected static $fields = array(
        'parking' => array('label' => 'Parking', 'type' => 'text', 'required' => true, 'minlength' => 2, 'maxlength' => 80),
        'spot' => array('label' => 'Place (ex. B04)', 'type' => 'text', 'required' => true,
            'minlength' => 3, 'maxlength' => 3, 'pattern' => '^[A-D][0-9]{2}$', 'pattern_hint' => 'Format A01 à D10'),
        'date' => array('label' => 'Date', 'type' => 'date', 'required' => true, 'future' => true),
        'amount' => array('label' => 'Montant (DT)', 'type' => 'number', 'required' => true,
            'min' => 0.01, 'max' => 200, 'step' => '0.01', 'format' => 'dt'),
        'payment' => array('label' => 'Paiement', 'type' => 'select', 'required' => true),
        /* Le statut est réservé au back office : un conducteur annule via le
           parcours dédié (règle de remboursement), pas en modifiant ce select. */
        'status' => array('label' => 'Statut', 'type' => 'select', 'required' => true, 'admin_only' => true),
    );

    /* ------------------------------ options ------------------------------ */

    public static function statuses()
    {
        return array('Confirmée', 'Annulée');
    }

    public static function paymentOptions()
    {
        return array('Payé', 'À régler', 'Remboursé', 'Partiellement remboursé');
    }

    /** Champs enrichis ; le statut n'apparaît que pour l'administrateur. */
    public static function fields()
    {
        $fields = static::$fields;
        $fields['payment']['options'] = self::paymentOptions();
        $fields['status']['options']  = self::statuses();
        if (!has_role(array('Admin'))) {
            unset($fields['status']);
        }
        return $fields;
    }

    /** La table déjà installée reçoit les nouvelles colonnes sans réimport. */
    protected static function ensureSchema()
    {
        if (!db()) {
            return;
        }
        try {
            $status = db()->query("SHOW COLUMNS FROM reservation_records LIKE 'status'")->fetch();
            if (!$status) {
                db()->exec("ALTER TABLE reservation_records
                    ADD COLUMN status ENUM('Confirmée','Annulée') NOT NULL DEFAULT 'Confirmée' AFTER payment");
            }
            $payment = db()->query("SHOW COLUMNS FROM reservation_records LIKE 'payment'")->fetch();
            if ($payment && strpos((string) $payment['Type'], 'Partiellement') === false) {
                db()->exec("ALTER TABLE reservation_records
                    MODIFY COLUMN payment ENUM('Payé','À régler','Remboursé','Partiellement remboursé')
                    NOT NULL DEFAULT 'À régler'");
            }
        } catch (PDOException $e) {
            /* Base ancienne ou droits limités : le repli applicatif reste utilisé. */
        }
    }

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 1, 'parking' => 'Lafayette', 'spot' => 'B04',
                'date' => date('Y-m-d', strtotime('+2 days')), 'amount' => 3.5,
                'payment' => 'Payé', 'status' => 'Confirmée'),
            array('id' => 2, 'user_id' => 3, 'parking' => 'Habib Bourguiba', 'spot' => 'A07',
                'date' => date('Y-m-d', strtotime('+7 days')), 'amount' => 6.5,
                'payment' => 'Payé', 'status' => 'Confirmée'),
        );
    }

    /* ------------------------------ écriture ----------------------------- */

    /** Création : le statut par défaut est « Confirmée ». */
    public static function create($data)
    {
        if (!isset($data['status']) || trim((string) $data['status']) === '') {
            $data['status'] = 'Confirmée';
        }
        return parent::create($data);
    }

    /** Mise à jour : un formulaire front ne peut pas écraser le statut. */
    public static function update($id, $data)
    {
        $existing = self::find($id);
        if ($existing && (!isset($data['status']) || trim((string) $data['status']) === '')) {
            $data['status'] = $existing['status'] !== '' ? $existing['status'] : 'Confirmée';
        }
        return parent::update($id, $data);
    }

    /** Utilisé par le module Remboursement lorsqu'un remboursement est effectué. */
    public static function markPayment($id, $payment)
    {
        $record = self::find($id);
        if (!$record || !in_array($payment, self::paymentOptions(), true)) {
            return null;
        }
        $data = array();
        foreach (static::$fields as $key => $field) {
            $data[$key] = isset($record[$key]) ? $record[$key] : '';
        }
        $data['payment'] = $payment;
        return self::update($id, $data);
    }

    /* ---------------------------- validation ----------------------------- */

    public static function validate($data, $id = null)
    {
        $errors = array();

        if (trim(isset($data['parking']) ? $data['parking'] : '') === '') {
            $errors[] = 'Le parking est obligatoire.';
        }
        if (!preg_match('/^[A-D]\d{2}$/i', trim(isset($data['spot']) ? $data['spot'] : ''))) {
            $errors[] = 'La place doit être au format A01 à D10.';
        }

        $date = isset($data['date']) ? (string) $data['date'] : '';
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date || $date < date('Y-m-d')) {
            $errors[] = 'La date doit être valide et dans le futur.';
        }

        $amount = isset($data['amount']) ? (float) $data['amount'] : 0;
        if ($amount <= 0 || $amount > 200) {
            $errors[] = 'Le montant doit être compris entre 0 et 200 DT.';
        }

        $payment = isset($data['payment']) ? (string) $data['payment'] : '';
        if (!in_array($payment, self::paymentOptions(), true)) {
            $errors[] = 'Statut de paiement invalide.';
        }

        /* Le statut est facultatif côté front : le modèle applique alors la
           valeur par défaut (création) ou conserve la valeur existante (édition). */
        if (array_key_exists('status', $data) && trim((string) $data['status']) !== '') {
            if (!in_array((string) $data['status'], self::statuses(), true)) {
                $errors[] = 'Statut de réservation invalide.';
            }
        }

        return $errors;
    }

    /** Règle métier de suppression : l'historique comptable est conservé. */
    public static function canDelete($record)
    {
        $payment = isset($record['payment']) ? (string) $record['payment'] : '';
        return !in_array($payment, array('Payé', 'Remboursé', 'Partiellement remboursé'), true);
    }

    /* ------------------------- règles de remboursement ------------------- */

    /**
     * Conditions de remboursement d'une réservation payée.
     * Retourne eligible, percent, amount, days et reason (message lisible).
     */
    public static function refundPolicy($record)
    {
        $today = date('Y-m-d');
        $date = isset($record['date']) ? (string) $record['date'] : '';
        $payment = isset($record['payment']) ? (string) $record['payment'] : '';
        $amount = isset($record['amount']) ? (float) $record['amount'] : 0.0;

        $result = array(
            'eligible' => false,
            'percent'  => 0,
            'amount'   => 0.0,
            'days'     => 0,
            'reason'   => '',
        );

        if ($date === '' || strtotime($date) === false) {
            $result['reason'] = 'La date de la réservation est invalide.';
            return $result;
        }
        if ($date < $today) {
            $result['reason'] = 'La date de la réservation est passée : aucun remboursement possible.';
            return $result;
        }
        if ($payment !== 'Payé') {
            $result['reason'] = 'Seule une réservation entièrement payée peut être remboursée.';
            return $result;
        }

        $days = (int) floor((strtotime($date) - strtotime($today)) / 86400);
        $result['days'] = $days;

        if ($days >= 2) {
            $result['percent'] = 100;
            $result['reason'] = 'Annulation à 48 h ou plus : remboursement intégral.';
        } elseif ($days >= 1) {
            $result['percent'] = 50;
            $result['reason'] = 'Annulation entre 24 h et 48 h : remboursement de 50 %.';
        } else {
            $result['reason'] = 'Moins de 24 h avant la réservation : aucun remboursement.';
            return $result;
        }

        $result['amount'] = round($amount * $result['percent'] / 100, 2);
        $result['eligible'] = $result['amount'] > 0;
        return $result;
    }

    /** Une réservation future et non annulée peut encore être annulée. */
    public static function canCancel($record)
    {
        $status = isset($record['status']) && $record['status'] !== '' ? (string) $record['status'] : 'Confirmée';
        $date = isset($record['date']) ? (string) $record['date'] : '';
        if ($status === 'Annulée' || $date === '' || strtotime($date) === false) {
            return false;
        }
        return $date >= date('Y-m-d');
    }

    /* ------------------------------ affichage ---------------------------- */

    public static function statusTone($status)
    {
        return $status === 'Annulée' ? 'red' : 'mint';
    }

    public static function paymentTone($payment)
    {
        switch ($payment) {
            case 'Payé':                    return 'mint';
            case 'Remboursé':               return 'blue';
            case 'Partiellement remboursé': return 'violet';
            default:                        return 'orange';
        }
    }

    /**
     * Libellé complet du statut (réservation + remboursement éventuel).
     * Le statut « Terminée » est calculé à partir de la date.
     */
    public static function displayStatus($record, $refund = null)
    {
        $status = isset($record['status']) && $record['status'] !== '' ? (string) $record['status'] : 'Confirmée';
        if ($status === 'Annulée') {
            $refundStatus = $refund && isset($refund['statut_remboursement']) ? (string) $refund['statut_remboursement'] : '';
            switch ($refundStatus) {
                case 'En attente': return 'Annulée · remboursement en attente';
                case 'Accepté':    return 'Annulée · remboursement accepté';
                case 'Effectué':   return (isset($record['payment']) && $record['payment'] === 'Partiellement remboursé')
                    ? 'Annulée · partiellement remboursée'
                    : 'Annulée · remboursée';
                case 'Refusé':     return 'Annulée sans remboursement';
            }
            return 'Annulée sans remboursement';
        }
        $date = isset($record['date']) ? (string) $record['date'] : '';
        if ($date !== '' && $date < date('Y-m-d')) {
            return 'Terminée';
        }
        return 'Confirmée';
    }

    public static function displayTone($record, $refund = null)
    {
        $status = isset($record['status']) && $record['status'] !== '' ? (string) $record['status'] : 'Confirmée';
        if ($status === 'Annulée') {
            $refundStatus = $refund && isset($refund['statut_remboursement']) ? (string) $refund['statut_remboursement'] : '';
            switch ($refundStatus) {
                case 'En attente': return 'orange';
                case 'Accepté':    return 'violet';
                case 'Effectué':   return 'mint';
                default:           return 'red';
            }
        }
        $date = isset($record['date']) ? (string) $record['date'] : '';
        return ($date !== '' && $date < date('Y-m-d')) ? 'blue' : 'mint';
    }

    /* ------------------------------- données ----------------------------- */

    public static function forUser($uid)
    {
        return self::forUserWithOwner($uid);
    }

    public static function stats()
    {
        return self::calculateStats(self::all());
    }

    public static function statsForUser($uid)
    {
        return self::calculateStats(self::forUser($uid));
    }

    private static function calculateStats($records)
    {
        $total = 0;
        $paid = 0;
        $cancelled = 0;
        $upcoming = 0;
        $amount = 0.0;
        $today = date('Y-m-d');

        foreach ($records as $record) {
            $total++;
            $payment = isset($record['payment']) ? (string) $record['payment'] : '';
            $status = isset($record['status']) && $record['status'] !== '' ? (string) $record['status'] : 'Confirmée';
            $date = isset($record['date']) ? (string) $record['date'] : '';

            if (in_array($payment, array('Payé', 'Remboursé', 'Partiellement remboursé'), true)) {
                $paid++;
            }
            if ($status === 'Annulée') {
                $cancelled++;
            }
            if ($status !== 'Annulée' && $date !== '' && $date >= $today) {
                $upcoming++;
                $amount += isset($record['amount']) ? (float) $record['amount'] : 0.0;
            }
        }

        return array(
            'total'     => $total,
            'paid'      => $paid,
            'cancelled' => $cancelled,
            'upcoming'  => $upcoming,
            'amount'    => round($amount, 2),
        );
    }
}
