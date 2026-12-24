<?php
/**
 * models/VehicleDocumentRecordModel.php — 2e table du module Véhicule.
 *
 * Chaque document (assurance, carte grise, visite technique, vignette) est
 * rattaché à un véhicule de l'utilisateur :
 *   vehicle_documents.vehicle_id -> vehicle_records.id
 *   vehicle_documents.user_id    -> users.id (propriétaire du véhicule)
 *
 * Règles métier :
 *   - un seul document par type et par véhicule ;
 *   - numéro de document unique ;
 *   - statut calculé : Expiré / Non valide / Expire bientôt (30 jours) / Valide.
 */
require_once __DIR__ . '/ModuleCrudModel.php';
require_once __DIR__ . '/VehicleRecordModel.php';

class VehicleDocumentRecordModel extends ModuleCrudModel
{
    protected static $table = 'vehicle_documents';
    protected static $jsonFile = 'vehicle_documents';

    /** Table créée automatiquement si MySQL est disponible et qu'elle manque. */
    protected static $createSql = "CREATE TABLE IF NOT EXISTS vehicle_documents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        vehicle_id INT NOT NULL,
        type_document ENUM('Assurance','Carte grise','Visite technique','Vignette') NOT NULL,
        numero VARCHAR(40) NOT NULL,
        date_expiration DATE NOT NULL,
        valide ENUM('Oui','Non') NOT NULL DEFAULT 'Oui',
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_vehicle_documents_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        CONSTRAINT fk_vehicle_documents_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicle_records(id) ON DELETE CASCADE,
        UNIQUE KEY uq_vehicle_documents_type (vehicle_id, type_document),
        UNIQUE KEY uq_vehicle_documents_numero (numero)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    protected static $fields = array(
        'vehicle_id' => array('label' => 'Véhicule', 'type' => 'select', 'required' => true),
        'type_document' => array('label' => 'Type de document', 'type' => 'select', 'required' => true),
        'numero' => array(
            'label' => 'Numéro du document', 'type' => 'text', 'required' => true,
            'minlength' => 3, 'maxlength' => 40,
            'pattern' => '^[A-Za-z0-9 .\-\/]+$',
            'pattern_hint' => 'Lettres, chiffres, espaces, points, tirets ou slashs.',
            'placeholder' => 'Ex. ASS-2026-001',
        ),
        'date_expiration' => array('label' => 'Date d’expiration', 'type' => 'date', 'required' => true),
        'valide' => array('label' => 'Document valide ?', 'type' => 'select', 'required' => true,
            'options' => array('Oui', 'Non')),
    );

    /**
     * La table référencée (vehicle_records) doit exister avant la contrainte
     * FOREIGN KEY : on la sollicite en premier.
     */
    protected static function dbReady()
    {
        VehicleRecordModel::all();
        return parent::dbReady();
    }

    /* ------------------------------- options -------------------------------- */

    public static function types()
    {
        return array('Assurance', 'Carte grise', 'Visite technique', 'Vignette');
    }

    /** Véhicules sélectionnables : les siens, ou tous pour un administrateur. */
    public static function vehicleChoices()
    {
        $u = current_user();
        $isAdmin = function_exists('has_role') && has_role(array('Admin'));
        $vehicles = $isAdmin
            ? VehicleRecordModel::all()
            : VehicleRecordModel::forUserWithOwner($u ? $u['id'] : 0);

        $out = array();
        foreach ($vehicles as $vehicle) {
            $out[(string) $vehicle['id']] = $vehicle['plate'] . ' · ' . $vehicle['brand'];
        }
        return $out;
    }

    /* -------------------------------- statut -------------------------------- */

    /** Statut calculé d'un document (jamais saisi par le client). */
    public static function statut($document)
    {
        $expiration = isset($document['date_expiration']) ? (string) $document['date_expiration'] : '';
        if ($expiration !== '' && $expiration < date('Y-m-d')) {
            return 'Expiré';
        }
        if (isset($document['valide']) && (string) $document['valide'] === 'Non') {
            return 'Non valide';
        }
        if ($expiration !== '' && $expiration <= date('Y-m-d', strtotime('+30 days'))) {
            return 'Expire bientôt';
        }
        return 'Valide';
    }

    public static function statutTone($statut)
    {
        switch ($statut) {
            case 'Expiré':       return 'red';
            case 'Non valide':   return 'orange';
            case 'Expire bientôt': return 'orange';
            default:             return 'mint';
        }
    }

    /* ------------------------------ validation ------------------------------ */

    /** Validation des champs propres au document (sans le véhicule lié). */
    public static function validateDocument($data, $id = null)
    {
        $errors = array();

        $type = trim(isset($data['type_document']) ? (string) $data['type_document'] : '');
        if (!in_array($type, self::types(), true)) {
            $errors[] = 'Choisissez un type de document.';
        }

        $numero = trim(isset($data['numero']) ? (string) $data['numero'] : '');
        if ($numero === '') {
            $errors[] = 'Le numéro du document est obligatoire.';
        } elseif (mb_strlen($numero) < 3 || mb_strlen($numero) > 40) {
            $errors[] = 'Le numéro doit contenir entre 3 et 40 caractères.';
        } elseif (!preg_match('/^[A-Za-z0-9 .\-\/]+$/', $numero)) {
            $errors[] = 'Numéro invalide : lettres, chiffres, espaces, points, tirets ou slashs.';
        } else {
            foreach (self::all() as $row) {
                if ((string) $row['id'] !== (string) $id
                    && strcasecmp(trim((string) $row['numero']), $numero) === 0) {
                    $errors[] = 'Ce numéro de document est déjà utilisé.';
                    break;
                }
            }
        }

        $expiration = trim(isset($data['date_expiration']) ? (string) $data['date_expiration'] : '');
        $parsed = DateTime::createFromFormat('Y-m-d', $expiration);
        if (!$parsed || $parsed->format('Y-m-d') !== $expiration) {
            $errors[] = 'La date d’expiration est invalide.';
        }

        $valide = isset($data['valide']) ? (string) $data['valide'] : '';
        if (!in_array($valide, array('Oui', 'Non'), true)) {
            $errors[] = 'Indiquez si le document est valide (Oui / Non).';
        }

        return $errors;
    }

    public static function validate($data, $id = null)
    {
        $errors = array();
        $u = current_user();
        $isAdmin = function_exists('has_role') && has_role(array('Admin'));

        $vehicleId = trim(isset($data['vehicle_id']) ? (string) $data['vehicle_id'] : '');
        $vehicle = $vehicleId !== '' ? VehicleRecordModel::find($vehicleId) : null;
        if (!$vehicle) {
            $errors[] = 'Choisissez un véhicule valide.';
        } elseif (!$isAdmin && (string) $vehicle['user_id'] !== (string) ($u ? $u['id'] : '')) {
            $errors[] = 'Ce véhicule n’appartient pas à votre compte.';
        }

        $errors = array_merge($errors, self::validateDocument($data, $id));

        $type = trim(isset($data['type_document']) ? (string) $data['type_document'] : '');
        if ($vehicle && in_array($type, self::types(), true)) {
            foreach (self::all() as $row) {
                if ((string) $row['vehicle_id'] === (string) $vehicle['id']
                    && (string) $row['type_document'] === $type
                    && (string) $row['id'] !== (string) $id) {
                    $errors[] = 'Ce véhicule possède déjà un document de type « ' . $type . ' ».';
                    break;
                }
            }
        }

        return $errors;
    }

    /* ------------------------------- lecture -------------------------------- */

    public static function forVehicle($vehicleId)
    {
        $out = array();
        foreach (self::all() as $row) {
            if ((string) $row['vehicle_id'] === (string) $vehicleId) {
                $out[] = $row;
            }
        }
        return $out;
    }

    public static function forUser($uid)
    {
        $out = array();
        foreach (self::all() as $row) {
            if ((string) $row['user_id'] === (string) $uid) {
                $out[] = $row;
            }
        }
        return $out;
    }

    /** Ajoute le libellé du véhicule et le statut calculé à chaque ligne. */
    protected static function decorate($rows)
    {
        $vehicles = array();
        foreach (VehicleRecordModel::all() as $vehicle) {
            $vehicles[(string) $vehicle['id']] = $vehicle;
        }

        $out = array();
        foreach ($rows as $row) {
            $vehicle = isset($vehicles[(string) $row['vehicle_id']]) ? $vehicles[(string) $row['vehicle_id']] : null;
            $row['vehicle_plate'] = $vehicle ? $vehicle['plate'] : 'Véhicule supprimé';
            $row['vehicle_brand'] = $vehicle ? $vehicle['brand'] : '';
            $row['vehicle_label'] = $vehicle
                ? ($vehicle['plate'] . ' · ' . $vehicle['brand'])
                : 'Véhicule supprimé';
            $statut = self::statut($row);
            $row['statut'] = $statut;
            $row['statut_tone'] = self::statutTone($statut);
            $out[] = $row;
        }
        return $out;
    }

    public static function allWithOwner()
    {
        return self::decorate(parent::allWithOwner());
    }

    public static function forUserWithOwner($uid)
    {
        return self::decorate(parent::forUserWithOwner($uid));
    }

    /**
     * Enrichit une liste de véhicules du nombre de documents et des alertes.
     * Utilisé par la page « Mes véhicules » et les tableaux du CRUD.
     */
    public static function decorateVehicles($vehicles)
    {
        $summary = array();
        foreach (self::all() as $document) {
            $vid = (string) $document['vehicle_id'];
            if (!isset($summary[$vid])) {
                $summary[$vid] = array('total' => 0, 'expire' => 0, 'soon' => 0, 'ok' => 0);
            }
            $summary[$vid]['total']++;
            $statut = self::statut($document);
            if ($statut === 'Expiré' || $statut === 'Non valide') {
                $summary[$vid]['expire']++;
            } elseif ($statut === 'Expire bientôt') {
                $summary[$vid]['soon']++;
            } else {
                $summary[$vid]['ok']++;
            }
        }

        $out = array();
        foreach ($vehicles as $vehicle) {
            $counts = isset($summary[(string) $vehicle['id']])
                ? $summary[(string) $vehicle['id']]
                : array('total' => 0, 'expire' => 0, 'soon' => 0, 'ok' => 0);
            $vehicle['doc_total'] = $counts['total'];
            $vehicle['doc_expired'] = $counts['expire'];
            $vehicle['doc_soon'] = $counts['soon'];
            $vehicle['doc_ok'] = $counts['ok'];
            $out[] = $vehicle;
        }
        return $out;
    }

    /* -------------------------------- stats --------------------------------- */

    public static function stats()
    {
        return self::statsFrom(self::all());
    }

    /** Statistiques limitées aux documents d'un conducteur (page front). */
    public static function statsForUser($uid)
    {
        return self::statsFrom(self::forUser($uid));
    }

    protected static function statsFrom($documents)
    {
        $out = array('total' => 0, 'valide' => 0, 'bientot' => 0, 'expire' => 0, 'non_valide' => 0);
        foreach ($documents as $document) {
            $out['total']++;
            switch (self::statut($document)) {
                case 'Expiré':
                    $out['expire']++;
                    break;
                case 'Non valide':
                    $out['non_valide']++;
                    break;
                case 'Expire bientôt':
                    $out['bientot']++;
                    break;
                default:
                    $out['valide']++;
            }
        }
        return $out;
    }

    /**
     * Un document appartient toujours au propriétaire du véhicule, même
     * lorsqu'un administrateur le crée pour un conducteur.
     */
    public static function afterSave($record)
    {
        $vehicle = VehicleRecordModel::find($record['vehicle_id']);
        if ($vehicle && (string) $vehicle['user_id'] !== (string) $record['user_id']) {
            self::assignOwner($record['id'], $vehicle['user_id']);
        }
    }
}
