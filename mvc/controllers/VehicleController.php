<?php
/**
 * controllers/VehicleController.php — module Mes véhicules (Amen Allah).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/VehicleRecordModel.php';
require_once __DIR__ . '/../models/VehicleModel.php';

class VehicleController extends ModuleCrudController
{
    protected static $model = 'VehicleRecordModel';
    protected static $label = 'Véhicule';
    protected static $baseRoute = 'vehicule';
    protected static $frontView = 'views/front/modules/vehicule/manage.php';
    protected static $backView = 'views/back/modules/vehicule/manage.php';
    protected static $ruleTexts = array(
            'Validation : plaque au format 123 TUN 4567, unique par conducteur.',
            'Règle métier : le véhicule principal ne peut pas être supprimé.',
    );

    /** ?page=vehicules — liste des véhicules du conducteur. */
    public function index()
    {
        $this->render('views/front/pages/vehicules.php', array(
            'title'   => 'Mes véhicules — SmartPark',
            'vehicles'=> VehicleModel::all(),
            'stats'   => VehicleModel::stats(),
        ), 'views/front/layout.php');
    }
}
