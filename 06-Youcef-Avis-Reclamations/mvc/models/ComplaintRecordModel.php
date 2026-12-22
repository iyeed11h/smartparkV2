<?php
/**
 * models/ComplaintRecordModel.php — entité CRUD du module Réclamation.
 * Deux entités liées : complaint_records.user_id -> users.id (jointure SQL).
 */
require_once __DIR__ . '/ModuleCrudModel.php';

class ComplaintRecordModel extends ModuleCrudModel
{
    protected static $table = 'complaint_records';
    protected static $jsonFile = 'complaint_records';

    /** Liste fermée des parkings proposés dans le formulaire d'avis. */
    protected static $parkings = array(
        'Lafayette',
        'Centre Urbain',
        'Berges du Lac',
        'La Marsa',
        'Habib Bourguiba',
        'Gare de Tunis',
    );

    protected static $fields = array(
        'subject' => array('label' => 'Sujet', 'type' => 'textarea', 'required' => true, 'minlength' => 8, 'maxlength' => 255),
        'parking' => array('label' => 'Parking concerné', 'type' => 'select', 'required' => true, 'options' => array()),
        'priority' => array('label' => 'Priorité', 'type' => 'select', 'required' => true,
            'options' => array('Basse', 'Moyenne', 'Haute')),
        'status' => array('label' => 'Statut', 'type' => 'select', 'required' => true,
            'options' => array('À traiter', 'En cours', 'Résolu')),
    );

    /** Injecte la liste fermée des parkings dans les options du champ. */
    public static function fields()
    {
        $fields = static::$fields;
        $fields['parking']['options'] = static::$parkings;
        return $fields;
    }

    /** Liste des parkings autorisés. */
    public static function parkings()
    {
        return static::$parkings;
    }

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 1, 'subject' => 'Éclairage insuffisant niveau 2', 'parking' => 'Lafayette', 'priority' => 'Haute', 'status' => 'À traiter'),
            array('id' => 2, 'user_id' => 3, 'subject' => 'Place B04 trop étroite pour un SUV', 'parking' => 'Habib Bourguiba', 'priority' => 'Moyenne', 'status' => 'En cours'),
        );
    }

    /** Validation serveur : doublage de la validation HTML5 du formulaire. */
    public static function validate($data, $id = null)
    {
        $errors = array();
        $subject = trim(isset($data['subject']) ? $data['subject'] : '');
        if (mb_strlen($subject) < 8) {
            $errors[] = 'Le sujet doit contenir au moins 8 caractères.';
        }
        $parking = trim(isset($data['parking']) ? $data['parking'] : '');
        if ($parking === '') {
            $errors[] = 'Le parking concerné est obligatoire.';
        } elseif (!in_array($parking, static::$parkings, true)) {
            $errors[] = 'Le parking choisi ne fait pas partie de la liste.';
        }
        if (!in_array(isset($data['priority']) ? $data['priority'] : '', array('Basse', 'Moyenne', 'Haute'), true)) {
            $errors[] = 'Priorité invalide.';
        }
        if (!in_array(isset($data['status']) ? $data['status'] : '', array('À traiter', 'En cours', 'Résolu'), true)) {
            $errors[] = 'Statut invalide.';
        }
        return $errors;
    }

    /** Règle métier de suppression. */
    public static function canDelete($record)
    {
        // Règle avancée : une réclamation ouverte est conservée jusqu'à sa résolution.
        return !isset($record['status']) || $record['status'] === 'Résolu';
    }
}
