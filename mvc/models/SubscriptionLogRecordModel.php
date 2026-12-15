<?php
/**
 * models/SubscriptionLogRecordModel.php — 2e table du module Abonnement.
 *
 * Journal des événements d'un abonnement :
 *   subscription_logs.subscription_id -> subscription_records.id
 *   subscription_logs.user_id         -> users.id (propriétaire de l'abonnement)
 *
 * Règles métier :
 *   - chaque entrée est rattachée à un abonnement existant ;
 *   - la date du journal ne peut pas être dans le futur ni précéder le début
 *     de l'abonnement ;
 *   - un abonnement qui possède un journal ne peut plus être supprimé.
 */
require_once __DIR__ . '/ModuleCrudModel.php';
require_once __DIR__ . '/SubscriptionRecordModel.php';

class SubscriptionLogRecordModel extends ModuleCrudModel
{
    protected static $table = 'subscription_logs';
    protected static $jsonFile = 'subscription_logs';

    /** Table créée automatiquement si MySQL est disponible et qu'elle manque. */
    protected static $createSql = "CREATE TABLE IF NOT EXISTS subscription_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        subscription_id INT NOT NULL,
        action ENUM('Création','Renouvellement','Suspension','Réactivation','Résiliation','Expiration','Modification') NOT NULL,
        log_date DATE NOT NULL,
        details VARCHAR(255) NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_subscription_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        CONSTRAINT fk_subscription_logs_subscription FOREIGN KEY (subscription_id) REFERENCES subscription_records(id) ON DELETE CASCADE,
        KEY idx_subscription_logs_subscription (subscription_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    protected static $fields = array(
        'subscription_id' => array('label' => 'Abonnement', 'type' => 'select', 'required' => true),
        'action' => array('label' => 'Événement', 'type' => 'select', 'required' => true),
        'log_date' => array('label' => 'Date de l’événement', 'type' => 'date', 'required' => true),
        'details' => array(
            'label' => 'Détails', 'type' => 'textarea', 'required' => true,
            'minlength' => 5, 'maxlength' => 255,
            'placeholder' => 'Ex. : passage du Mensuel au Trimestriel après paiement.',
        ),
    );

    protected static function seeds()
    {
        return array(
            array(
                'id' => 1, 'user_id' => 1, 'subscription_id' => 1,
                'action' => 'Création', 'log_date' => '2026-11-01',
                'details' => 'Abonnement Mensuel activé.',
            ),
        );
    }

    /**
     * La table référencée (subscription_records) doit exister avant la contrainte
     * FOREIGN KEY : on la sollicite en premier.
     */
    protected static function dbReady()
    {
        SubscriptionRecordModel::all();
        return parent::dbReady();
    }

    /* ------------------------------- options -------------------------------- */

    public static function actions()
    {
        return array(
            'Création', 'Renouvellement', 'Suspension', 'Réactivation',
            'Résiliation', 'Expiration', 'Modification',
        );
    }

    /** Abonnements sélectionnables : les siens, ou tous pour un administrateur. */
    public static function subscriptionChoices()
    {
        $u = function_exists('current_user') ? current_user() : null;
        $isAdmin = function_exists('has_role') && has_role(array('Admin'));
        $subscriptions = $isAdmin
            ? SubscriptionRecordModel::allWithOwner()
            : SubscriptionRecordModel::forUserWithOwner($u ? $u['id'] : 0);

        $out = array();
        foreach ($subscriptions as $subscription) {
            $out[(string) $subscription['id']] = self::subscriptionLabel($subscription);
        }
        return $out;
    }

    /** Injecte les listes dans les champs du formulaire partagé. */
    public static function fields()
    {
        $fields = static::$fields;
        $fields['subscription_id']['options'] = self::subscriptionChoices();
        $fields['action']['options'] = self::actions();
        return $fields;
    }

    public static function actionTone($action)
    {
        switch ($action) {
            case 'Création':      return 'mint';
            case 'Renouvellement': return 'blue';
            case 'Suspension':    return 'orange';
            case 'Réactivation':  return 'mint';
            case 'Résiliation':   return 'red';
            case 'Expiration':    return 'orange';
            default:              return 'violet';
        }
    }

    private static function subscriptionLabel($subscription)
    {
        $start = !empty($subscription['start']) ? date('d/m/Y', strtotime($subscription['start'])) : '—';
        return '#' . $subscription['id'] . ' · ' . $subscription['plan']
            . ' · ' . number_format((float) $subscription['price'], 0, ',', ' ') . ' DT'
            . ' · ' . $start . ' · ' . $subscription['status'];
    }

    /* ------------------------------ validation ------------------------------ */

    public static function validate($data, $id = null)
    {
        $errors = array();
        $u = function_exists('current_user') ? current_user() : null;
        $isAdmin = function_exists('has_role') && has_role(array('Admin'));

        $subscriptionId = trim(isset($data['subscription_id']) ? (string) $data['subscription_id'] : '');
        $subscription = $subscriptionId !== '' ? SubscriptionRecordModel::find($subscriptionId) : null;
        if (!$subscription) {
            $errors[] = 'Choisissez un abonnement valide.';
        } elseif (!$isAdmin && (string) $subscription['user_id'] !== (string) ($u ? $u['id'] : '')) {
            $errors[] = 'Cet abonnement n’appartient pas à votre compte.';
        }

        $action = trim(isset($data['action']) ? (string) $data['action'] : '');
        if (!in_array($action, self::actions(), true)) {
            $errors[] = 'Choisissez un événement du journal.';
        }

        $logDate = trim(isset($data['log_date']) ? (string) $data['log_date'] : '');
        $parsed = DateTime::createFromFormat('Y-m-d', $logDate);
        if (!$parsed || $parsed->format('Y-m-d') !== $logDate) {
            $errors[] = 'La date de l’événement est invalide.';
        } elseif ($logDate > date('Y-m-d')) {
            $errors[] = 'La date de l’événement ne peut pas être dans le futur.';
        } elseif ($subscription && !empty($subscription['start']) && $logDate < $subscription['start']) {
            $errors[] = 'La date de l’événement ne peut pas précéder le début de l’abonnement.';
        }

        $details = trim(isset($data['details']) ? (string) $data['details'] : '');
        if ($details === '') {
            $errors[] = 'Les détails de l’événement sont obligatoires.';
        } elseif (mb_strlen($details) < 5 || mb_strlen($details) > 255) {
            $errors[] = 'Les détails doivent contenir entre 5 et 255 caractères.';
        }

        return $errors;
    }

    /* ------------------------------- lecture -------------------------------- */

    /** Nombre d'entrées de journal pour un abonnement (règle de suppression). */
    public static function countForSubscription($subscriptionId)
    {
        $count = 0;
        foreach (self::all() as $row) {
            if ((string) $row['subscription_id'] === (string) $subscriptionId) {
                $count++;
            }
        }
        return $count;
    }

    /** Ajoute le libellé de l'abonnement, la date formatée et la couleur d'action. */
    protected static function decorate($rows)
    {
        $subscriptions = array();
        foreach (SubscriptionRecordModel::all() as $subscription) {
            $subscriptions[(string) $subscription['id']] = $subscription;
        }

        $out = array();
        foreach ($rows as $row) {
            $subscription = isset($subscriptions[(string) $row['subscription_id']])
                ? $subscriptions[(string) $row['subscription_id']]
                : null;
            $row['subscription_label'] = $subscription
                ? self::subscriptionLabel($subscription)
                : 'Abonnement supprimé';
            $row['action_tone'] = self::actionTone($row['action']);
            $row['log_date_label'] = $row['log_date'] !== ''
                ? date('d/m/Y', strtotime($row['log_date']))
                : '—';
            $out[] = $row;
        }
        return $out;
    }

    public static function allWithOwner()
    {
        return self::decorate(parent::allWithOwner());
    }

    public static function forUserWithOwner($uid)
    {
        return self::decorate(parent::forUserWithOwner($uid));
    }

    /**
     * Une entrée de journal appartient toujours au propriétaire de l'abonnement,
     * même lorsqu'un administrateur la crée pour un conducteur.
     */
    public static function afterSave($record)
    {
        $subscription = SubscriptionRecordModel::find($record['subscription_id']);
        if ($subscription && (string) $subscription['user_id'] !== (string) $record['user_id']) {
            self::assignOwner($record['id'], $subscription['user_id']);
        }
    }
}
