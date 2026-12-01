<?php
/**
 * controllers/ServicesController.php — module Services complémentaires (Iyeed).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/ServiceRecordModel.php';
require_once __DIR__ . '/../models/ServiceModel.php';

class ServicesController extends ModuleCrudController
{
    protected static $model = 'ServiceRecordModel';
    protected static $label = 'Service';
    protected static $baseRoute = 'service';
    protected static $frontView = 'views/front/modules/service/manage.php';
    protected static $backView = 'views/back/modules/service/manage.php';
    protected static $ruleTexts = array(
            'Validation : nom ≥ 3 caractères, catégorie connue, prix entre 0 et 500 DT.',
            'Règle métier : une prestation « Énergie » ne peut pas être supprimée.',
    );

    /** ?page=services — catalogue et commande de services. */
    public function index()
    {
        $this->render('views/front/pages/services.php', array(
            'title'      => 'Services complémentaires — SmartPark',
            'services'   => ServiceModel::all(),
            'history'    => ServiceModel::history(),
            'categories' => ServiceModel::categories(),
        ), 'views/front/layout.php');
    }
}
