<?php
/**
 * models/ServiceRecordModel.php — entité CRUD du module Service.
 * Deux entités liées : service_records.user_id -> users.id (jointure SQL).
 */
require_once __DIR__ . '/ModuleCrudModel.php';

class ServiceRecordModel extends ModuleCrudModel
{
    protected static $table = 'service_records';
    protected static $jsonFile = 'service_records';

    protected static $fields = array(
        'name' => array('label' => 'Nom du service', 'type' => 'text', 'required' => true, 'minlength' => 3, 'maxlength' => 80),
        'category' => array('label' => 'Catégorie', 'type' => 'select', 'required' => true,
            'options' => array('Entretien', 'Énergie', 'Nettoyage')),
        'price' => array('label' => 'Prix (DT)', 'type' => 'number', 'required' => true, 'min' => 0.01, 'max' => 500),
        'duration' => array('label' => 'Durée', 'type' => 'text', 'required' => true, 'minlength' => 2, 'maxlength' => 30),
    );

    protected static function seeds()
    {
        return array(
            array('id' => 1, 'user_id' => 1, 'name' => 'Lavage véhicule', 'category' => 'Entretien', 'price' => 12, 'duration' => '30 min'),
            array('id' => 2, 'user_id' => 1, 'name' => 'Maintenance véhicule', 'category' => 'Entretien', 'price' => 25, 'duration' => '1 h'),
            array('id' => 3, 'user_id' => 1, 'name' => 'Borne de recharge', 'category' => 'Énergie', 'price' => 8, 'duration' => '45 min'),
            array('id' => 4, 'user_id' => 1, 'name' => 'Detailing premium', 'category' => 'Entretien', 'price' => 35, 'duration' => '1 h 30'),
            /* Ligne du compte de démonstration conducteur (Karim, user 3) :
               rend la jointure users visible dès le front, sans créer de données. */
            array('id' => 5, 'user_id' => 3, 'name' => 'Nettoyage express', 'category' => 'Nettoyage', 'price' => 15, 'duration' => '20 min'),
        );
    }

    /** Validation serveur : doublage de la validation HTML5 du formulaire. */
    public static function validate($data, $id = null)
    {
        $errors = array();
        if (mb_strlen(trim(isset($data['name']) ? $data['name'] : '')) < 3) {
            $errors[] = 'Le nom du service doit contenir au moins 3 caractères.';
        }
        if (!in_array(isset($data['category']) ? $data['category'] : '', array('Entretien', 'Énergie', 'Nettoyage'), true)) {
            $errors[] = 'Catégorie invalide (Entretien, Énergie ou Nettoyage).';
        }
        $price = isset($data['price']) ? (float) $data['price'] : 0;
        if ($price <= 0 || $price > 500) {
            $errors[] = 'Le prix doit être compris entre 0 et 500 DT.';
        }
        if (trim(isset($data['duration']) ? $data['duration'] : '') === '') {
            $errors[] = 'La durée est obligatoire.';
        }
        return $errors;
    }

    /** Règle métier de suppression. */
    public static function canDelete($record)
    {
        // Règle avancée : les prestations énergie font l'objet d'un contrat, non supprimable.
        return !isset($record['category']) || $record['category'] !== 'Énergie';
    }
}
