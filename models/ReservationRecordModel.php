<?php
/**
 * models/ReservationRecordModel.php — entité CRUD du module Réservation.
 * Deux entités liées : reservation_records.user_id -> users.id (jointure SQL).
 */
require_once __DIR__ . '/ModuleCrudModel.php';

class ReservationRecordModel extends ModuleCrudModel
{
    protected static $table = 'reservation_records';
    protected static $jsonFile = 'reservation_records';

    protected static $fields = array(
        'parking' => array('label' => 'Parking', 'type' => 'text', 'required' => true, 'minlength' => 2, 'maxlength' => 80),
        'spot' => array('label' => 'Place (ex. B04)', 'type' => 'text', 'required' => true,
            'minlength' => 3, 'maxlength' => 3, 'pattern' => '^[A-D][0-9]{2}$', 'pattern_hint' => 'Format A01 à D10'),
        'date' => array('label' => 'Date', 'type' => 'date', 'required' => true, 'future' => true),
        'amount' => array('label' => 'Montant (DT)', 'type' => 'number', 'required' => true, 'min' => 0.01, 'max' => 200),
        'payment' => array('label' => 'Paiement', 'type' => 'select', 'required' => true,
            'options' => array('Payé', 'À régler', 'Remboursé')),
    );

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 1, 'parking' => 'Lafayette', 'spot' => 'B04', 'date' => '2026-12-15', 'amount' => 3.5, 'payment' => 'Payé'),
        );
    }

    /** Validation serveur : doublage de la validation HTML5 du formulaire. */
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
        if (!in_array(isset($data['payment']) ? $data['payment'] : '', array('Payé', 'À régler', 'Remboursé'), true)) {
            $errors[] = 'Statut de paiement invalide.';
        }
        return $errors;
    }

    /** Règle métier de suppression. */
    public static function canDelete($record)
    {
        // Règle avancée : une réservation payée est conservée pour l'historique comptable.
        return isset($record['payment']) && $record['payment'] !== 'Payé';
    }
}
