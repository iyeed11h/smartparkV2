<?php
/**
 * controllers/RemboursementController.php — back office des remboursements.
 *
 * L'administrateur consulte toutes les demandes, les informations de la
 * réservation liée, puis accepte, refuse ou marque le remboursement effectué.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/RemboursementRecordModel.php';
require_once __DIR__ . '/../models/ReservationRecordModel.php';

class RemboursementController extends Controller
{
    /** ?page=admin/remboursements */
    public function adminManage()
    {
        $this->requireAdmin();

        $reservationMap = array();
        foreach (ReservationRecordModel::allWithOwner() as $reservation) {
            $reservationMap[(string) $reservation['id']] = $reservation;
        }

        $refunds = RemboursementRecordModel::allWithOwner();
        foreach ($refunds as $index => $refund) {
            $reservation = isset($reservationMap[(string) $refund['reservation_id']])
                ? $reservationMap[(string) $refund['reservation_id']]
                : null;
            $refunds[$index]['reservation'] = $reservation;
            $refunds[$index]['status_tone'] = RemboursementRecordModel::statusTone($refund['statut_remboursement']);
            if ($reservation && isset($reservation['owner_name'])) {
                $refunds[$index]['owner_name'] = $reservation['owner_name'];
            }
        }

        $this->render('views/back/modules/remboursement/manage.php', array(
            'title'   => 'Gestion des remboursements — SmartPark',
            'refunds' => $refunds,
            'stats'   => RemboursementRecordModel::stats(),
        ), 'views/back/layout.php');
    }

    /** POST ?page=remboursements/accept */
    public function accept()
    {
        $this->changeStatus('Accepté');
    }

    /** POST ?page=remboursements/refuse */
    public function refuse()
    {
        $this->changeStatus('Refusé');
    }

    /** POST ?page=remboursements/effectuer */
    public function effectuer()
    {
        $this->changeStatus('Effectué');
    }

    private function changeStatus($status)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/remboursements');
        }
        $this->requireAdmin();
        $this->checkCsrf();

        $id = $this->post('id');
        $updated = RemboursementRecordModel::updateStatus($id, $status);

        if ($updated) {
            set_flash('Statut du remboursement mis à jour : ' . $status . '.', 'success');
        } else {
            set_flash('Mise à jour impossible : transition de statut non autorisée.', 'error');
        }
        redirect('admin/remboursements');
    }
}
