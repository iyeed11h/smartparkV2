<?php
/**
 * models/ParkingRecordModel.php — entité CRUD du module Parking.
 * Deux entités liées : parking_records.user_id -> users.id (jointure SQL).
 *
 * Règles métier :
 *   - nom sans chiffre, ville choisie dans la liste des villes tunisiennes ;
 *   - capacité entière libre (sans flèches de type number) entre 1 et 500 ;
 *   - un parking associé à des billets (parking_tickets) ou à des réservations
 *     (reservation_records) ne peut pas être supprimé.
 */
require_once __DIR__ . '/ModuleCrudModel.php';

class ParkingRecordModel extends ModuleCrudModel
{
    protected static $table = 'parking_records';
    protected static $jsonFile = 'parking_records';

    protected static $fields = array(
        'name' => array(
            'label' => 'Nom du parking', 'type' => 'text', 'required' => true,
            'minlength' => 3, 'maxlength' => 80,
            'pattern' => '^[^0-9]+$',
            'pattern_hint' => 'Le nom du parking ne doit pas contenir de chiffres.',
        ),
        'city' => array(
            'label' => 'Ville / gouvernorat', 'type' => 'select', 'required' => true,
        ),
        'capacity' => array(
            'label' => 'Capacité (places)', 'type' => 'text', 'required' => true,
            'minlength' => 1, 'maxlength' => 3,
            'pattern' => '^[0-9]{1,3}$',
            'pattern_hint' => 'Capacité en nombre entier entre 1 et 500, sans lettres.',
            'inputmode' => 'numeric', 'integer' => true, 'min' => 1, 'max' => 500,
        ),
    );

    /** Les 24 gouvernorats / villes de Tunisie. */
    protected static $cities = array(
        'Tunis', 'Ariana', 'Béja', 'Ben Arous', 'Bizerte', 'Gabès', 'Gafsa',
        'Jendouba', 'Kairouan', 'Kasserine', 'Kébili', 'Le Kef', 'Mahdia',
        'La Manouba', 'Médenine', 'Monastir', 'Nabeul', 'Sfax', 'Sidi Bouzid',
        'Siliana', 'Sousse', 'Tataouine', 'Tozeur', 'Zaghouan',
    );

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 1, 'name' => 'Parking Lafayette', 'city' => 'Tunis', 'capacity' => 60),
        );
    }

    /** Liste fermée utilisée par le champ « ville » et par la validation serveur. */
    public static function cities()
    {
        return static::$cities;
    }

    /** Injecte la liste des villes dans les options du champ. */
    public static function fields()
    {
        $fields = static::$fields;
        $fields['city']['options'] = static::cities();
        return $fields;
    }

    /** Validation serveur : doublage de la validation HTML5 du formulaire. */
    public static function validate($data, $id = null)
    {
        $errors = array();

        $name = trim(isset($data['name']) ? (string) $data['name'] : '');
        if (mb_strlen($name) < 3 || mb_strlen($name) > 80) {
            $errors[] = 'Le nom du parking doit contenir entre 3 et 80 caractères.';
        } elseif (preg_match('/\p{N}/u', $name)) {
            $errors[] = 'Le nom du parking ne doit pas contenir de chiffres.';
        }

        $city = trim(isset($data['city']) ? (string) $data['city'] : '');
        if (!in_array($city, static::cities(), true)) {
            $errors[] = 'Choisissez une ville dans la liste proposée.';
        }

        $capacity = trim(isset($data['capacity']) ? (string) $data['capacity'] : '');
        if (!ctype_digit($capacity) || (int) $capacity < 1 || (int) $capacity > 500) {
            $errors[] = 'La capacité doit être un nombre entier compris entre 1 et 500 places.';
        }

        return $errors;
    }

    /**
     * Nombre de billets et de réservations rattachés au parking.
     * La comparaison tolère « Parking Lafayette » / « Lafayette » et
     * l'identifiant technique `parking_id` (ex. « lafayette »).
     */
    public static function usage($record)
    {
        $names = self::nameVariants($record);
        $slugs = array();
        foreach ($names as $name) {
            $slug = self::slug($name);
            if ($slug !== '') {
                $slugs[] = $slug;
            }
        }

        $tickets = self::countMatches('parking_tickets', $names, $slugs);
        $reservations = self::countMatches('reservation_records', $names, array());

        return array(
            'tickets'      => $tickets,
            'reservations' => $reservations,
            'total'        => $tickets + $reservations,
        );
    }

    /** Règle métier de suppression : aucun billet ni réservation rattaché. */
    public static function canDelete($record)
    {
        $usage = self::usage($record);
        return $usage['total'] === 0;
    }

    /* ------------------------------ helpers ------------------------------ */

    private static function nameVariants($record)
    {
        $raw = trim(isset($record['name']) ? (string) $record['name'] : '');
        if ($raw === '') {
            return array();
        }
        $variants = array($raw);
        if (preg_match('/^parking\s+/i', $raw)) {
            $short = trim(preg_replace('/^parking\s+/i', '', $raw));
            if ($short !== '') {
                $variants[] = $short;
            }
        } else {
            $variants[] = 'Parking ' . $raw;
        }
        return array_values(array_unique($variants));
    }

    private static function slug($value)
    {
        $value = strtr(mb_strtolower(trim((string) $value), 'UTF-8'), array(
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a', 'å' => 'a',
            'ç' => 'c', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'í' => 'i', 'ì' => 'i',
            'ô' => 'o', 'ö' => 'o', 'ó' => 'o', 'ò' => 'o', 'õ' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ú' => 'u',
            'ÿ' => 'y', 'ñ' => 'n',
        ));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        return trim($value, '-');
    }

    private static function countMatches($table, $names, $slugs)
    {
        if (!db()) {
            return self::countMatchesFromJson($table, $names, $slugs);
        }

        try {
            $where = array();
            $params = array();
            if ($names) {
                $marks = implode(', ', array_fill(0, count($names), '?'));
                $where[] = 'TRIM(parking) IN (' . $marks . ')';
                foreach ($names as $name) {
                    $params[] = $name;
                }
            }
            if ($slugs) {
                $marks = implode(', ', array_fill(0, count($slugs), '?'));
                $where[] = 'TRIM(parking_id) IN (' . $marks . ')';
                foreach ($slugs as $slug) {
                    $params[] = $slug;
                }
            }
            if (!$where) {
                return 0;
            }
            $stmt = db()->prepare(
                'SELECT COUNT(*) FROM ' . $table . ' WHERE (' . implode(' OR ', $where) . ')'
            );
            $stmt->execute($params);
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            return self::countMatchesFromJson($table, $names, $slugs);
        }
    }

    /** Repli sans MySQL : mêmes règles sur les fichiers storage/*.json. */
    private static function countMatchesFromJson($table, $names, $slugs)
    {
        $file = STORAGE_DIR . '/' . $table . '.json';
        if (!is_file($file)) {
            return 0;
        }
        $rows = json_decode((string) @file_get_contents($file), true);
        if (!is_array($rows)) {
            return 0;
        }
        $names = array_map('mb_strtolower', $names);
        $slugs = array_map('mb_strtolower', $slugs);
        $count = 0;
        foreach ($rows as $row) {
            $parking = mb_strtolower(trim(isset($row['parking']) ? (string) $row['parking'] : ''), 'UTF-8');
            $parkingId = mb_strtolower(trim(isset($row['parking_id']) ? (string) $row['parking_id'] : ''), 'UTF-8');
            if (in_array($parking, $names, true) || ($parkingId !== '' && in_array($parkingId, $slugs, true))) {
                $count++;
            }
        }
        return $count;
    }
}
