<?php
/**
 * models/ParkingRecordModel.php — entité CRUD du module Parking.
 * Deux entités liées : parking_records.user_id -> users.id (jointure SQL).
 */
require_once __DIR__ . '/ModuleCrudModel.php';

class ParkingRecordModel extends ModuleCrudModel
{
    protected static $table = 'parking_records';
    protected static $jsonFile = 'parking_records';

    protected static $fields = array(
        'name' => array('label' => 'Nom du parking', 'type' => 'text', 'required' => true, 'minlength' => 3, 'maxlength' => 80),
        'city' => array('label' => 'Ville', 'type' => 'text', 'required' => true, 'minlength' => 2, 'maxlength' => 60),
        'capacity' => array('label' => 'Capacité (places)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 500),
    );

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 1, 'name' => 'Parking Lafayette', 'city' => 'Tunis', 'capacity' => 60),
        );
    }

    /** Validation serveur : doublage de la validation HTML5 du formulaire. */
    public static function validate($data, $id = null)
    {
        $errors = array();
        if (mb_strlen(trim(isset($data['name']) ? $data['name'] : '')) < 3) {
            $errors[] = 'Le nom du parking doit contenir au moins 3 caractères.';
        }
        if (trim(isset($data['city']) ? $data['city'] : '') === '') {
            $errors[] = 'La ville est obligatoire.';
        }
        $capacity = isset($data['capacity']) ? (string) $data['capacity'] : '';
        if (!ctype_digit($capacity) || (int) $capacity < 1 || (int) $capacity > 500) {
            $errors[] = 'La capacité doit être comprise entre 1 et 500 places.';
        }
        return $errors;
    }

    /** Règle métier de suppression. */
    public static function canDelete($record)
    {
        // Règle avancée : un grand parking (> 100 places) ne peut pas être supprimé.
        return (int) $record['capacity'] <= 100;
    }
}
