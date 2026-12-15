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
        'name' => array(
            'label' => 'Nom du service', 'type' => 'text', 'required' => true,
            'minlength' => 3, 'maxlength' => 80,
            'pattern' => '^[A-Za-zÀ-ÖØ-öø-ÿ0-9 \'’.()-]+$',
            'pattern_hint' => 'Lettres, chiffres, espaces, apostrophes, points, tirets et parenthèses uniquement.',
        ),
        'category' => array(
            'label' => 'Catégorie', 'type' => 'select', 'required' => true,
            'options' => array('Entretien', 'Énergie', 'Nettoyage'),
        ),
        'price' => array(
            'label' => 'Prix (DT)', 'type' => 'text', 'required' => true,
            'minlength' => 1, 'maxlength' => 3,
            'pattern' => '^[0-9]+$',
            'pattern_hint' => 'Nombre entier en DT, sans virgule ni décimale (ex. 12).',
            'inputmode' => 'numeric', 'integer' => true, 'min' => 1, 'max' => 500,
            'cast' => 'int', 'format' => 'dt',
        ),
        'duration' => array(
            'label' => 'Durée', 'type' => 'text', 'required' => true,
            'minlength' => 2, 'maxlength' => 30,
            'pattern' => '^([0-9]{1,3}h(\s?[0-9]{1,3}min)?|[0-9]{1,3}min)$',
            'pattern_hint' => 'Indiquez l’unité : 1h, 45min ou 1h 30min.',
            'placeholder' => 'Ex. : 1h ou 45min',
        ),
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

    /** Validation serveur : doublage strict de la validation HTML5 du formulaire. */
    public static function validate($data, $id = null)
    {
        $errors = array();

        /* ---- Nom : obligatoire, 3 à 80 caractères, caractères contrôlés ---- */
        $name = trim(isset($data['name']) ? (string) $data['name'] : '');
        if ($name === '') {
            $errors[] = 'Le nom du service est obligatoire.';
        } elseif (mb_strlen($name) < 3) {
            $errors[] = 'Le nom du service doit contenir au moins 3 caractères.';
        } elseif (mb_strlen($name) > 80) {
            $errors[] = 'Le nom du service ne doit pas dépasser 80 caractères.';
        } elseif (!preg_match('/^[\p{L}\p{N} \'’.()\-]+$/u', $name)) {
            $errors[] = 'Le nom du service contient des caractères interdits (seuls lettres, chiffres, espaces, apostrophes, points, tirets et parenthèses sont admis).';
        } elseif (!preg_match('/\p{L}/u', $name)) {
            $errors[] = 'Le nom du service doit contenir au moins une lettre.';
        }

        /* ---- Catégorie : une des valeurs proposées ---- */
        $category = isset($data['category']) ? (string) $data['category'] : '';
        if (!in_array($category, array('Entretien', 'Énergie', 'Nettoyage'), true)) {
            $errors[] = 'Catégorie invalide (Entretien, Énergie ou Nettoyage).';
        }

        /* ---- Prix : nombre entier uniquement, entre 1 et 500 DT ---- */
        $priceRaw = trim(isset($data['price']) ? (string) $data['price'] : '');
        if ($priceRaw === '') {
            $errors[] = 'Le prix est obligatoire.';
        } elseif (!preg_match('/^[0-9]+$/', $priceRaw)) {
            $errors[] = 'Le prix doit être un nombre entier en DT, sans virgule ni décimale (ex. 12).';
        } else {
            $price = (int) $priceRaw;
            if ($price < 1 || $price > 500) {
                $errors[] = 'Le prix doit être compris entre 1 et 500 DT.';
            }
        }

        /* ---- Durée : l’unité h ou min est obligatoire ---- */
        $duration = trim(isset($data['duration']) ? (string) $data['duration'] : '');
        if ($duration === '') {
            $errors[] = 'La durée est obligatoire.';
        } elseif (!preg_match('/^([0-9]{1,3}h(\s?[0-9]{1,3}min)?|[0-9]{1,3}min)$/', $duration)) {
            $errors[] = 'La durée doit inclure son unité : « 1h », « 45min » ou « 1h 30min ».';
        }

        return $errors;
    }

    /**
     * Règle métier de suppression : un service déjà réservé est conservé
     * pour préserver l’historique des conducteurs (la règle « Énergie »
     * précédente n’était pas liée aux données réelles).
     */
    public static function canDelete($record)
    {
        $name = isset($record['name']) ? trim((string) $record['name']) : '';
        if ($name === '') {
            return false;
        }

        require_once __DIR__ . '/ServiceReservationRecordModel.php';
        foreach (ServiceReservationRecordModel::all() as $reservation) {
            if (strcasecmp(trim((string) $reservation['service']), $name) === 0) {
                return false;
            }
        }
        return true;
    }
}
