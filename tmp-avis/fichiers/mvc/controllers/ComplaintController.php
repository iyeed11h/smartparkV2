<?php
/**
 * controllers/ComplaintController.php — module Avis & réclamations (Youcef).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/ComplaintRecordModel.php';
require_once __DIR__ . '/../models/ComplaintModel.php';

class ComplaintController extends ModuleCrudController
{
    protected static $model = 'ComplaintRecordModel';
    protected static $label = 'Réclamation';
    protected static $baseRoute = 'reclamations';
    protected static $frontView = 'views/front/modules/reclamation/manage.php';
    protected static $backView = 'views/back/modules/reclamation/manage.php';
    protected static $ruleTexts = array(
            'Validation : sujet ≥ 8 caractères, priorité et statut dans une liste fermée.',
            'Règle métier : une réclamation non résolue ne peut pas être supprimée.',
    );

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
