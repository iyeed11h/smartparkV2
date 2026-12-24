<?php
/**
 * models/VehicleRecordModel.php — entité CRUD du module Véhicule.
 *
 * Deux entités liées :
 *   - vehicle_records.user_id -> users.id (jointure SQL, propriétaire) ;
 *   - vehicle_documents.vehicle_id -> vehicle_records.id (documents du véhicule).
 *
 * L'immatriculation accepte un format libre (4 à 20 caractères) et reste
 * unique par conducteur. La marque est choisie dans un catalogue filtrable
 * par première lettre (voir brandLetters()).
 */
require_once __DIR__ . '/ModuleCrudModel.php';

class VehicleRecordModel extends ModuleCrudModel
{
    protected static $table = 'vehicle_records';
    protected static $jsonFile = 'vehicle_records';

    /** Table créée automatiquement si MySQL est disponible et qu'elle manque. */
    protected static $createSql = "CREATE TABLE IF NOT EXISTS vehicle_records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        plate VARCHAR(20) NOT NULL UNIQUE,
        brand VARCHAR(120) NOT NULL,
        type VARCHAR(40) NOT NULL,
        role ENUM('Principal','Secondaire') NOT NULL DEFAULT 'Secondaire',
        CONSTRAINT fk_vehicle_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    protected static $fields = array(
        'plate' => array(
            'label' => 'Immatriculation', 'type' => 'text', 'required' => true,
            'minlength' => 4, 'maxlength' => 20,
            'pattern' => '^[A-Za-z0-9 .\-\/]+$',
            'pattern_hint' => 'Lettres, chiffres, espaces, points, tirets ou slashs (ex. 128 TUN 4567 ou 128 TUNIS).',
            'placeholder' => '128 TUN 4567',
        ),
        'brand' => array('label' => 'Marque', 'type' => 'select', 'required' => true),
        'type' => array('label' => 'Type', 'type' => 'select', 'required' => true,
            'options' => array('Citadine', 'Berline', 'SUV', 'Électrique')),
        'role' => array('label' => 'Rôle', 'type' => 'select', 'required' => true,
            'options' => array('Principal', 'Secondaire')),
    );

    /* --------------------------- catalogue marques --------------------------- */

    /** Catalogue des marques proposé au conducteur et à l'administrateur. */
    public static function brands()
    {
        return array(
            'Alfa Romeo', 'Audi', 'Autre', 'BMW', 'BYD', 'Chery', 'Chevrolet', 'Citroën',
            'Cupra', 'Dacia', 'DS Automobiles', 'Fiat', 'Ford', 'Geely', 'Honda', 'Hyundai',
            'Iveco', 'Jaguar', 'Jeep', 'Kia', 'Lada', 'Land Rover', 'Lexus', 'Mahindra',
            'Mazda', 'Mercedes-Benz', 'MG', 'Mini', 'Mitsubishi', 'Nissan', 'Opel', 'Peugeot',
            'Porsche', 'Renault', 'Seat', 'Skoda', 'Smart', 'SsangYong', 'Subaru', 'Suzuki',
            'Tesla', 'Toyota', 'Volkswagen', 'Volvo',
        );
    }

    /** Première lettre affichable d'une marque (accents ramenés à A-Z). */
    public static function brandLetter($brand)
    {
        $brand = trim((string) $brand);
        if ($brand === '') {
            return '';
        }
        $first = mb_substr($brand, 0, 1, 'UTF-8');
        $map = array(
            'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ä' => 'A', 'Ç' => 'C',
            'É' => 'E', 'È' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'Î' => 'I',
            'Ï' => 'I', 'Ô' => 'O', 'Ö' => 'O', 'Ù' => 'U', 'Û' => 'U', 'Ü' => 'U',
        );
        $first = strtr(mb_strtoupper($first, 'UTF-8'), $map);
        return preg_match('/^[A-Z]$/', $first) ? $first : '#';
    }

    /** Lettres réellement présentes dans le catalogue, triées. */
    public static function brandLetters()
    {
        $letters = array();
        foreach (self::brands() as $brand) {
            $letter = self::brandLetter($brand);
            if ($letter !== '' && !in_array($letter, $letters, true)) {
                $letters[] = $letter;
            }
        }
        sort($letters);
        return $letters;
    }

    /** Champs enrichis : le select « Marque » vient du catalogue. */
    public static function fields()
    {
        $fields = static::$fields;
        $fields['brand']['options'] = self::brands();
        return $fields;
    }

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 1, 'plate' => '123 TUN 4567', 'brand' => 'Peugeot', 'type' => 'Citadine', 'role' => 'Principal'),
        );
    }

    /** Le véhicule possède-t-il au moins un document valide (non expiré) ? */
    public static function hasValidDocument($vehicleId)
    {
        require_once __DIR__ . '/VehicleDocumentRecordModel.php';
        foreach (VehicleDocumentRecordModel::forVehicle($vehicleId) as $doc) {
            $statut = VehicleDocumentRecordModel::statut($doc);
            if ($statut === 'Valide' || $statut === 'Expire bientôt') {
                return true;
            }
        }
        return false;
    }

    /**
     * Un seul véhicule principal par conducteur : quand un véhicule devient
     * Principal, les autres véhicules principaux du même compte repassent
     * en Secondaire.
     */
    public static function afterSave($record)
    {
        if (!isset($record['role']) || $record['role'] !== 'Principal') {
            return;
        }
        static $running = false;
        if ($running) {
            return;
        }
        $running = true;
        foreach (self::all() as $row) {
            if ((string) $row['id'] !== (string) $record['id']
                && (string) $row['user_id'] === (string) $record['user_id']
                && isset($row['role']) && $row['role'] === 'Principal') {
                $data = $row;
                $data['role'] = 'Secondaire';
                parent::update($row['id'], $data);
            }
        }
        $running = false;
    }

    /* ---------------------------- normalisation ----------------------------- */

    /** Immatriculation normalisée : majuscules, espaces simples, sans bords. */
    protected static function cleanPlate($value)
    {
        $value = strtoupper(trim(preg_replace('/\s+/u', ' ', (string) $value)));
        return $value;
    }

    public static function create($data)
    {
        $data['plate'] = self::cleanPlate(isset($data['plate']) ? $data['plate'] : '');
        return parent::create($data);
    }

    public static function update($id, $data)
    {
        $data['plate'] = self::cleanPlate(isset($data['plate']) ? $data['plate'] : '');
        return parent::update($id, $data);
    }

    /* ------------------------------ validation ------------------------------ */

    /** Validation serveur : format libre, unicité par conducteur, marque du catalogue. */
    public static function validate($data, $id = null)
    {
        $errors = array();
        $existing = ($id !== null && (string) $id !== '') ? self::find($id) : null;

        $plate = self::cleanPlate(isset($data['plate']) ? $data['plate'] : '');
        if ($plate === '') {
            $errors[] = 'L’immatriculation est obligatoire.';
        } elseif (mb_strlen($plate) < 4 || mb_strlen($plate) > 20) {
            $errors[] = 'L’immatriculation doit contenir entre 4 et 20 caractères.';
        } elseif (!preg_match('/^[A-Z0-9 .\-\/]+$/', $plate)) {
            $errors[] = 'Immatriculation invalide : lettres, chiffres, espaces, points, tirets ou slashs uniquement.';
        } else {
            $ownerId = $existing ? $existing['user_id'] : (current_user() ? current_user()['id'] : 0);
            foreach (self::all() as $row) {
                if ((string) $row['user_id'] === (string) $ownerId
                    && self::cleanPlate($row['plate']) === $plate
                    && (string) $row['id'] !== (string) $id) {
                    $errors[] = 'Cette immatriculation est déjà enregistrée sur ce compte.';
                    break;
                }
            }
        }

        $brand = trim(isset($data['brand']) ? (string) $data['brand'] : '');
        $known = in_array($brand, self::brands(), true)
            || ($existing && (string) $existing['brand'] === $brand);
        if ($brand === '') {
            $errors[] = 'La marque est obligatoire.';
        } elseif (!$known) {
            $errors[] = 'Choisissez une marque dans la liste.';
        }

        if (!in_array(isset($data['type']) ? $data['type'] : '', array('Citadine', 'Berline', 'SUV', 'Électrique'), true)) {
            $errors[] = 'Type invalide.';
        }
        if (!in_array(isset($data['role']) ? $data['role'] : '', array('Principal', 'Secondaire'), true)) {
            $errors[] = 'Le rôle doit être Principal ou Secondaire.';
        } elseif ($data['role'] === 'Principal' && $existing
            && (string) $existing['role'] !== 'Principal'
            && !self::hasValidDocument($existing['id'])) {
            $errors[] = 'Un véhicule ne peut devenir Principal que s’il possède au moins un document valide.';
        }
        return $errors;
    }

    /* ------------------------------ suppression ----------------------------- */

    /**
     * Règle métier : le véhicule principal reste enregistré, et un véhicule
     * qui possède des documents (assurance, visite technique…) aussi.
     */
    public static function canDelete($record)
    {
        if (isset($record['role']) && $record['role'] === 'Principal') {
            return false;
        }
        if (!class_exists('VehicleDocumentRecordModel')) {
            require_once __DIR__ . '/VehicleDocumentRecordModel.php';
        }
        return VehicleDocumentRecordModel::forVehicle($record['id']) === array();
    }

    /* -------------------------------- stats --------------------------------- */

    public static function stats()
    {
        $rows = self::all();
        $primary = 0;
        foreach ($rows as $row) {
            if (isset($row['role']) && $row['role'] === 'Principal') {
                $primary++;
            }
        }
        return array(
            'total'     => count($rows),
            'primary'   => $primary,
            'secondary' => count($rows) - $primary,
        );
    }
}
