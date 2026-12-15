<?php
/**
 * controllers/SubscriptionLogController.php — journal des abonnements.
 * 2e table du module Abonnement : subscription_logs.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/SubscriptionLogRecordModel.php';

class SubscriptionLogController extends ModuleCrudController
{
    protected static $model = 'SubscriptionLogRecordModel';
    protected static $label = 'Journal d’abonnement';
    protected static $baseRoute = 'abonnement-logs';
    protected static $frontView = 'views/front/modules/abonnement_log/manage.php';
    protected static $backView = 'views/back/modules/abonnement_log/manage.php';
    protected static $ruleTexts = array(
        'Chaque entrée du journal est rattachée à un abonnement existant.',
        'La date de l’événement ne peut pas être dans le futur ni précéder le début de l’abonnement.',
        'Les détails sont obligatoires (5 à 255 caractères).',
        'Un abonnement qui possède un journal ne peut pas être supprimé.',
    );

    /** Ajoute les abonnements et les types d'événements aux vues. */
    protected function crudData($extra = array())
    {
        $data = parent::crudData(array_merge(array(
            'subscriptions' => SubscriptionLogRecordModel::subscriptionChoices(),
            'actions'       => SubscriptionLogRecordModel::actions(),
        ), $extra));

        /* Le conducteur ne voit que le total de son propre journal. */
        if (!has_role(array('Admin'))) {
            $data['stats'] = array('total' => count($data['records']));
        }
        return $data;
    }
}
