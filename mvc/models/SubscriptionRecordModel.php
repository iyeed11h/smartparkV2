<?php
/**
 * models/SubscriptionRecordModel.php — entité CRUD du module Abonnement.
 * Deux entités liées : subscription_records.user_id -> users.id (jointure SQL).
 */
require_once __DIR__ . '/ModuleCrudModel.php';

class SubscriptionRecordModel extends ModuleCrudModel
{
    protected static $table = 'subscription_records';
    protected static $jsonFile = 'subscription_records';

    protected static $fields = array(
        'plan' => array('label' => 'Formule', 'type' => 'select', 'required' => true,
            'options' => array('Mensuel', 'Trimestriel', 'Annuel')),
        'price' => array('label' => 'Prix (DT)', 'type' => 'number', 'required' => true, 'min' => 0.01, 'max' => 5000),
        'start' => array('label' => 'Début', 'type' => 'date', 'required' => true),
        'status' => array('label' => 'Statut', 'type' => 'select', 'required' => true,
            'options' => array('Actif', 'Résilié', 'Expiré')),
    );

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 1, 'plan' => 'Mensuel', 'price' => 120, 'start' => '2026-11-01', 'status' => 'Actif'),
        );
    }

    /** Validation serveur : doublage de la validation HTML5 du formulaire. */
    public static function validate($data, $id = null)
    {
        $errors = array();
        if (!in_array(isset($data['plan']) ? $data['plan'] : '', array('Mensuel', 'Trimestriel', 'Annuel'), true)) {
            $errors[] = 'Formule invalide (Mensuel, Trimestriel ou Annuel).';
        }
        $price = isset($data['price']) ? (float) $data['price'] : 0;
        if ($price <= 0 || $price > 5000) {
            $errors[] = 'Le prix doit être supérieur à 0 DT.';
        }
        $start = isset($data['start']) ? (string) $data['start'] : '';
        $parsed = DateTime::createFromFormat('Y-m-d', $start);
        if (!$parsed || $parsed->format('Y-m-d') !== $start) {
            $errors[] = 'La date de début est invalide.';
        }
        if (!in_array(isset($data['status']) ? $data['status'] : '', array('Actif', 'Résilié', 'Expiré'), true)) {
            $errors[] = 'Statut invalide.';
        }
        return $errors;
    }

    /**
     * Règle métier de suppression :
     *   - un abonnement actif doit d'abord être résilié ;
     *   - un abonnement qui possède un journal (subscription_logs) est conservé.
     */
    public static function canDelete($record)
    {
        if (isset($record['status']) && $record['status'] === 'Actif') {
            return false;
        }
        if (!class_exists('SubscriptionLogRecordModel')) {
            require_once __DIR__ . '/SubscriptionLogRecordModel.php';
        }
        return SubscriptionLogRecordModel::countForSubscription($record['id']) === 0;
    }
}
