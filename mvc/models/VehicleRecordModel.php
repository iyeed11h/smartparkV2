<?php
/**
 * models/VehicleRecordModel.php — entité CRUD du module Véhicule.
 * Deux entités liées : vehicle_records.user_id -> users.id (jointure SQL).
 */
require_once __DIR__ . '/ModuleCrudModel.php';

class VehicleRecordModel extends ModuleCrudModel
{
    protected static $table = 'vehicle_records';
    protected static $jsonFile = 'vehicle_records';

    protected static $fields = array(
        'plate' => array('label' => 'Immatriculation', 'type' => 'text', 'required' => true,
            'minlength' => 12, 'maxlength' => 12, 'pattern' => '^[0-9]{3} TUN [0-9]{4}$', 'pattern_hint' => 'Format 123 TUN 4567'),
        'brand' => array('label' => 'Marque et modèle', 'type' => 'text', 'required' => true, 'minlength' => 2, 'maxlength' => 80),
        'type' => array('label' => 'Type', 'type' => 'select', 'required' => true,
            'options' => array('Citadine', 'Berline', 'SUV', 'Électrique')),
        'role' => array('label' => 'Rôle', 'type' => 'select', 'required' => true,
            'options' => array('Principal', 'Secondaire')),
    );

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 1, 'plate' => '123 TUN 4567', 'brand' => 'Peugeot 308', 'type' => 'Citadine', 'role' => 'Principal'),
        );
    }

    /** Validation serveur : doublage de la validation HTML5 du formulaire. */
    public static function validate($data, $id = null)
    {
        $errors = array();
        $plate = strtoupper(trim(isset($data['plate']) ? $data['plate'] : ''));
        if (!preg_match('/^[0-9]{3} TUN [0-9]{4}$/', $plate)) {
            $errors[] = 'Immatriculation attendue : 123 TUN 4567.';
        }
        $u = current_user();
        foreach (self::forUserWithOwner($u ? $u['id'] : 0) as $row) {
            if (strtoupper((string) $row['plate']) === $plate && (string) $row['id'] !== (string) $id) {
                $errors[] = 'Cette immatriculation est déjà enregistrée sur votre compte.';
                break;
            }
        }
        if (mb_strlen(trim(isset($data['brand']) ? $data['brand'] : '')) < 2) {
            $errors[] = 'La marque est obligatoire.';
        }
        if (!in_array(isset($data['type']) ? $data['type'] : '', array('Citadine', 'Berline', 'SUV', 'Électrique'), true)) {
            $errors[] = 'Type invalide.';
        }
        if (!in_array(isset($data['role']) ? $data['role'] : '', array('Principal', 'Secondaire'), true)) {
            $errors[] = 'Le rôle doit être Principal ou Secondaire.';
        }
        return $errors;
    }

    /** Règle métier de suppression. */
    public static function canDelete($record)
    {
        // Règle avancée : le véhicule principal reste enregistré tant qu'il est choisi.
        return !isset($record['role']) || $record['role'] !== 'Principal';
    }
}
