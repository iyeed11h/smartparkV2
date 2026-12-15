<?php
/**
 * controllers/SubscriptionController.php — module Abonnement (Adem).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/SubscriptionRecordModel.php';
require_once __DIR__ . '/../models/SubscriptionModel.php';

class SubscriptionController extends ModuleCrudController
{
    protected static $model = 'SubscriptionRecordModel';
    protected static $label = 'Abonnement';
    protected static $baseRoute = 'abonnements';
    protected static $frontView = 'views/front/modules/abonnement/manage.php';
    protected static $backView = 'views/back/modules/abonnement/manage.php';
    protected static $ruleTexts = array(
            'Validation : formule connue, prix > 0, date valide, statut admis.',
            'Règle métier : résilier un abonnement avant de pouvoir le supprimer ; un abonnement avec journal est conservé.',
    );
    protected static $deleteDeniedMessage = 'Suppression refusée : résiliez l’abonnement ou vérifiez son journal.';

    /** ?page=abonnement — plans, avantages et activation. */
    public function index()
    {
        $this->render('views/front/pages/abonnement.php', array(
            'title'     => 'Abonnement — SmartPark',
            'plans'     => SubscriptionModel::plans(),
            'advantages'=> SubscriptionModel::advantages(),
            'current'   => SubscriptionModel::current(),
        ), 'views/front/layout.php');
    }
}
