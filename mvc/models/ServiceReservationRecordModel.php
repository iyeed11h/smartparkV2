<?php
/**
 * models/ServiceReservationRecordModel.php — 2e table du module Services.
 *
 * Une réservation relie un utilisateur (user_id -> users.id) à une prestation
 * du catalogue (service_records). Le nom du service est conservé en instantané
 * pour que l'historique reste lisible si le catalogue évolue ensuite.
 */
require_once __DIR__ . '/ModuleCrudModel.php';
require_once __DIR__ . '/ServiceRecordModel.php';
require_once __DIR__ . '/ParkingModel.php';

class ServiceReservationRecordModel extends ModuleCrudModel
{
    protected static $table = 'service_reservations';
    protected static $jsonFile = 'service_reservations';

    /** Table créée automatiquement si MySQL est disponible et qu'elle manque. */
    protected static $createSql = "CREATE TABLE IF NOT EXISTS service_reservations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        service VARCHAR(120) NOT NULL,
        parking VARCHAR(120) NOT NULL,
        date DATE NOT NULL,
        slot VARCHAR(40) NOT NULL,
        amount DECIMAL(8,2) NOT NULL DEFAULT 0,
        status ENUM('Confirmé','En cours','Terminé','Annulé') NOT NULL DEFAULT 'Confirmé',
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_service_reservations_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    /**
     * Champs éditables (libellés et types).
     * Les options (catalogue, parkings, créneaux, statuts) sont ajoutées
     * dynamiquement par fields() pour rester à jour après une modification
     * du catalogue par un administrateur.
     */
    protected static $fields = array(
        'service' => array('label' => 'Service', 'type' => 'select', 'required' => true),
        'parking' => array('label' => 'Parking', 'type' => 'select', 'required' => true),
        'date'    => array('label' => 'Date', 'type' => 'date', 'required' => true),
        'slot'    => array('label' => 'Créneau', 'type' => 'select', 'required' => true),
        'amount'  => array('label' => 'Montant (DT)', 'type' => 'text', 'required' => true,
            'minlength' => 1, 'maxlength' => 3, 'pattern' => '^[0-9]+$',
            'pattern_hint' => 'Nombre entier en DT, sans virgule ni décimale (ex. 12).',
            'inputmode' => 'numeric', 'integer' => true, 'min' => 1, 'max' => 500,
            'cast' => 'int', 'format' => 'dt'),
        'status'  => array('label' => 'Statut', 'type' => 'select', 'required' => true),
    );

    /* ------------------------------ options ------------------------------ */

    /** Noms du catalogue, utilisés dans les listes déroulantes. */
    public static function serviceOptions()
    {
        $out = array();
        foreach (ServiceRecordModel::all() as $service) {
            $name = trim((string) $service['name']);
            if ($name !== '' && !in_array($name, $out, true)) {
                $out[] = $name;
            }
        }
        return $out;
    }

    public static function parkingOptions()
    {
        $out = array();
        foreach (ParkingModel::all() as $parking) {
            $name = trim((string) $parking['short']);
            if ($name !== '' && !in_array($name, $out, true)) {
                $out[] = $name;
            }
        }
        return $out;
    }

    public static function slotOptions()
    {
        return ParkingModel::slots();
    }

    public static function statuses()
    {
        return array('Confirmé', 'En cours', 'Terminé', 'Annulé');
    }

    public static function statusTone($status)
    {
        switch ($status) {
            case 'Confirmé': return 'mint';
            case 'En cours': return 'orange';
            case 'Terminé':  return 'blue';
            case 'Annulé':   return 'red';
            default:         return 'violet';
        }
    }

    /** Champs enrichis des options réellement présentes en base. */
    public static function fields()
    {
        $fields = static::$fields;
        $fields['service']['options'] = self::serviceOptions();
        $fields['parking']['options'] = self::parkingOptions();
        $fields['slot']['options']    = self::slotOptions();
        $fields['status']['options']  = self::statuses();
        return $fields;
    }

    /* ------------------------------ données ------------------------------ */

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 3, 'service' => 'Lavage véhicule', 'parking' => 'Lafayette',
                'date' => date('Y-m-d', strtotime('+1 day')), 'slot' => '14:00', 'amount' => 12,
                'status' => 'Confirmé', 'created_at' => date('Y-m-d H:i:s')),
            array('id' => 2, 'user_id' => 3, 'service' => 'Borne de recharge', 'parking' => 'Habib Bourguiba',
                'date' => date('Y-m-d', strtotime('+3 days')), 'slot' => '10:00', 'amount' => 8,
                'status' => 'En cours', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))),
        );
    }

    /** Prix actuel d'un service du catalogue (0 si introuvable). */
    public static function priceOf($serviceName)
    {
        $serviceName = trim((string) $serviceName);
        foreach (ServiceRecordModel::all() as $service) {
            if (strcasecmp(trim((string) $service['name']), $serviceName) === 0) {
                return (float) $service['price'];
            }
        }
        return 0.0;
    }

    /* ---------------------------- validation ----------------------------- */

    public static function validate($data, $id = null)
    {
        $errors = array();

        $service = trim(isset($data['service']) ? (string) $data['service'] : '');
        if (!in_array($service, self::serviceOptions(), true)) {
            $errors[] = 'Choisissez un service du catalogue.';
        }

        $parking = trim(isset($data['parking']) ? (string) $data['parking'] : '');
        $parkings = self::parkingOptions();
        if ($parking === '' || ($parkings && !in_array($parking, $parkings, true))) {
            $errors[] = 'Choisissez un parking valide.';
        }

        $date = isset($data['date']) ? (string) $data['date'] : '';
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date) {
            $errors[] = 'La date de la réservation est invalide.';
        } elseif (($id === null || (string) $id === '') && $date < date('Y-m-d')) {
            $errors[] = 'La date de la réservation doit être aujourd’hui ou dans le futur.';
        }

        $slot = trim(isset($data['slot']) ? (string) $data['slot'] : '');
        if (!in_array($slot, self::slotOptions(), true)) {
            $errors[] = 'Choisissez un créneau valide.';
        }

        $amountRaw = trim(isset($data['amount']) ? (string) $data['amount'] : '');
        if ($amountRaw === '') {
            $errors[] = 'Le montant est obligatoire.';
        } elseif (!preg_match('/^[0-9]+$/', $amountRaw)) {
            $errors[] = 'Le montant doit être un nombre entier en DT, sans virgule ni décimale (ex. 12).';
        } else {
            $amount = (int) $amountRaw;
            if ($amount < 1 || $amount > 500) {
                $errors[] = 'Le montant doit être compris entre 1 et 500 DT.';
            }
        }

        $status = isset($data['status']) ? (string) $data['status'] : '';
        if (!in_array($status, self::statuses(), true)) {
            $errors[] = 'Statut de réservation invalide.';
        }

        return $errors;
    }

    /** Règle métier : une réservation terminée reste dans l'historique. */
    public static function canDelete($record)
    {
        return !isset($record['status']) || $record['status'] !== 'Terminé';
    }

    /* ----------------------------- création ------------------------------ */

    /**
     * Création depuis la page catalogue (?page=services).
     * Le montant vient du prix serveur du service, jamais du navigateur.
     */
    public static function createFor($serviceName, $parking, $date, $slot)
    {
        $price = self::priceOf($serviceName);
        if ($price <= 0) {
            return null;
        }

        $record = self::create(array(
            'service' => $serviceName,
            'parking' => $parking,
            'date'    => $date,
            'slot'    => $slot,
            'amount'  => $price,
            'status'  => 'Confirmé',
        ));

        if ($record && class_exists('NotificationModel')) {
            require_once __DIR__ . '/NotificationModel.php';
            NotificationModel::push(
                (int) (current_user() ? current_user()['id'] : 0),
                'Service réservé — ' . $record['service'],
                $record['parking'] . ' · ' . $record['date'] . ' · ' . $record['slot'] . ' · '
                    . format_dt($record['amount']),
                'success',
                url('service-reservations/manage')
            );
        }

        return $record;
    }
}
