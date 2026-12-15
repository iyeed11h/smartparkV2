<?php
/**
 * controllers/ComplaintController.php — module Avis & réclamations (Youcef).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/ComplaintRecordModel.php';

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

    /** ?page=avis — avis et réclamations, lus en base pour le compte courant. */
    public function index()
    {
        $this->requireLogin();
        $user = current_user();
        $this->render('views/front/pages/avis.php', array(
            'title'    => 'Avis & réclamations — SmartPark',
            'records'  => ComplaintRecordModel::forUserWithOwner($user['id']),
            'parkings' => ComplaintRecordModel::parkings(),
            'stats'    => ComplaintRecordModel::stats(),
        ), 'views/front/layout.php');
    }

    /** ?page=avis/send — enregistrement d'un avis (POST). */
    public function send()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('avis');
        }
        $this->requireLogin();
        $this->checkCsrf();

        $data = array(
            'subject'  => $this->post('subject'),
            'parking'  => $this->post('parking'),
            'priority' => 'Moyenne',
            'status'   => 'À traiter',
        );

        $errors = ComplaintRecordModel::validate($data);
        if ($errors) {
            set_flash(implode(' ', $errors), 'error');
            redirect('avis');
        }

        $record = ComplaintRecordModel::create($data);
        set_flash(
            $record ? 'Votre avis a bien été enregistré. Il sera traité sous 48 h.' : "L'enregistrement de l'avis a échoué.",
            $record ? 'success' : 'error'
        );
        redirect('avis');
    }
}
