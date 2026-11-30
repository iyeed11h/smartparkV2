<?php
/**
 * controllers/SubscriptionController.php — module Abonnement (Adem).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/SubscriptionModel.php';

class SubscriptionController extends Controller
{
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
