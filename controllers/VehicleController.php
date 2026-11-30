<?php
/**
 * controllers/VehicleController.php — module Mes véhicules (Amen Allah).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/VehicleModel.php';

class VehicleController extends Controller
{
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
