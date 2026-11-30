<?php
/**
 * controllers/ComplaintController.php — module Avis & réclamations (Youcef).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/ComplaintModel.php';

class ComplaintController extends Controller
{
    /** ?page=avis — avis et réclamations. */
    public function index()
    {
        $this->render('views/front/pages/avis.php', array(
            'title'     => 'Avis & réclamations — SmartPark',
            'complaints'=> ComplaintModel::all(),
            'stats'     => ComplaintModel::stats(),
        ), 'views/front/layout.php');
    }
}
