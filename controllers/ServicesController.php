<?php
/**
 * controllers/ServicesController.php — module Services complémentaires (Iyeed).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/ServiceModel.php';

class ServicesController extends Controller
{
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
