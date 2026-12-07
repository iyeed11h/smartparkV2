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

    protected static $fields = array(
        'subject' => array('label' => 'Sujet', 'type' => 'textarea', 'required' => true, 'minlength' => 8, 'maxlength' => 255),
        'parking' => array('label' => 'Parking concerné', 'type' => 'text', 'required' => true, 'minlength' => 2, 'maxlength' => 80),
        'priority' => array('label' => 'Priorité', 'type' => 'select', 'required' => true,
            'options' => array('Basse', 'Moyenne', 'Haute')),
        'status' => array('label' => 'Statut', 'type' => 'select', 'required' => true,
            'options' => array('À traiter', 'En cours', 'Résolu')),
    );

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 1, 'subject' => 'Éclairage insuffisant niveau 2', 'parking' => 'Lafayette', 'priority' => 'Haute', 'status' => 'À traiter'),
        );
    }

    /** Validation serveur : doublage de la validation HTML5 du formulaire. */
    public static function validate($data, $id = null)
    {
        $errors = array();
        if (mb_strlen(trim(isset($data['subject']) ? $data['subject'] : '')) < 8) {
            $errors[] = 'Le sujet doit contenir au moins 8 caractères.';
        }
        if (trim(isset($data['parking']) ? $data['parking'] : '') === '') {
            $errors[] = 'Le parking concerné est obligatoire.';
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
