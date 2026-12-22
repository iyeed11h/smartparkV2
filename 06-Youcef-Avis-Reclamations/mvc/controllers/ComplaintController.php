<?php
/**
 * controllers/ComplaintController.php — module Avis & réclamations (Youcef).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/ComplaintRecordModel.php';
require_once __DIR__ . '/../models/ReclamationMessageModel.php';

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
        $records = ComplaintRecordModel::forUserWithOwner($user['id']);
        $ids = array();
        foreach ($records as $row) {
            $ids[] = $row['id'];
            ReclamationMessageModel::markRead($row['id'], $user['id']);
        }
        $this->render('views/front/pages/avis.php', array(
            'title'         => 'Avis & réclamations — SmartPark',
            'records'       => $records,
            'parkings'      => ComplaintRecordModel::parkings(),
            'stats'         => ComplaintRecordModel::stats(),
            'threads'       => ReclamationMessageModel::threadsForComplaints($ids, false),
            'currentUserId' => (string) $user['id'],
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

    /**
     * Ajoute le suivi conversationnel (2e table reclamation_messages) aux vues CRUD.
     * Notes internes incluses uniquement pour un administrateur.
     */
    protected function crudData($extra = array())
    {
        $data = parent::crudData($extra);
        $user = current_user();
        $ids = array();
        foreach ($data['records'] as $row) {
            $ids[] = $row['id'];
            ReclamationMessageModel::markRead($row['id'], $user['id']);
        }
        $isAdmin = has_role(array('Admin'));
        $data['threads'] = ReclamationMessageModel::threadsForComplaints($ids, $isAdmin);
        $data['currentUserId'] = (string) $user['id'];
        $data['isAdmin'] = $isAdmin;
        return $data;
    }

    /** ?page=reclamations/message — message conducteur ou réponse / note interne équipe (POST). */
    public function message()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('avis');
        }
        $this->requireLogin();
        $this->checkCsrf();

        $user = current_user();
        $isStaff = has_role(array('Admin', 'Agent'));
        $toAdmin = $this->post('back') === 'admin' && has_role(array('Admin'));
        $fallback = $toAdmin ? 'admin/reclamations' : 'avis';

        $complaintId = $this->post('complaint_id');
        $complaint = $complaintId !== '' ? ComplaintRecordModel::find($complaintId) : null;
        if (!$complaint) {
            set_flash('Réclamation introuvable.', 'error');
            redirect($fallback);
        }
        if (!$isStaff && (string) $complaint['user_id'] !== (string) $user['id']) {
            set_flash('Accès refusé : cette réclamation appartient à un autre compte.', 'error');
            redirect('avis');
        }

        $data = array(
            'message'     => $this->post('message'),
            'is_internal' => ($isStaff && $this->post('is_internal') === '1') ? '1' : '0',
        );
        $errors = ReclamationMessageModel::validate($data, $complaintId);
        if ($errors) {
            set_flash(implode(' ', $errors), 'error');
            redirect($fallback);
        }

        $internal = $data['is_internal'] === '1';
        $record = ReclamationMessageModel::createMessage($complaintId, $data['message'], $internal);
        if (!$record) {
            set_flash('Envoi du message impossible.', 'error');
            redirect($fallback);
        }
        set_flash(
            $internal
                ? 'Note interne enregistrée (visible uniquement dans le back office).'
                : 'Message envoyé.',
            'success'
        );
        redirect($fallback);
    }
}
