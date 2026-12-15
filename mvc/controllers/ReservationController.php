<?php
/**
 * controllers/ReservationController.php — module Réservation & Paiement (Aziz).
 *
 * Cycle complet :
 *   réservation -> paiement -> annulation éventuelle -> demande de
 *   remboursement -> traitement par l'administrateur.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/ReservationRecordModel.php';
require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../models/RemboursementRecordModel.php';
require_once __DIR__ . '/../models/TicketModel.php';
require_once __DIR__ . '/../models/ParkingModel.php';
require_once __DIR__ . '/../models/NotificationModel.php';

class ReservationController extends ModuleCrudController
{
    protected static $model = 'ReservationRecordModel';
    protected static $label = 'Réservation';
    protected static $baseRoute = 'reservation';
    protected static $frontView = 'views/front/modules/reservation/manage.php';
    protected static $backView = 'views/back/modules/reservation/manage.php';
    protected static $ruleTexts = array(
        'Validation : place A01–D10, date future, montant > 0, paiement admis.',
        'Annulation : possible tant que la réservation est future et non annulée.',
        'Remboursement : 100 % à 48 h ou plus, 50 % entre 24 h et 48 h, aucun à moins de 24 h (réservation payée uniquement).',
        'Règle métier : une réservation payée ou remboursée est conservée pour l’historique comptable.',
    );
    protected static $deleteDeniedMessage = 'Une réservation payée ou remboursée est conservée pour l’historique comptable : suppression impossible.';

    private function front($view, $data)
    {
        $data['title'] = isset($data['title']) ? $data['title'] : 'SmartPark — Réservation';
        $this->render($view, $data, 'views/front/layout.php');
    }

    /** Enrichit les réservations avec leur remboursement et les règles d'annulation. */
    private function enrichReservations($reservations, $refunds)
    {
        $byReservation = array();
        foreach ($refunds as $refund) {
            $byReservation[(string) $refund['reservation_id']] = $refund;
        }

        foreach ($reservations as $index => $record) {
            $refund = isset($byReservation[(string) $record['id']]) ? $byReservation[(string) $record['id']] : null;
            $reservations[$index]['refund'] = $refund;
            $reservations[$index]['policy'] = ReservationRecordModel::refundPolicy($record);
            $reservations[$index]['can_cancel'] = ReservationRecordModel::canCancel($record);
            $reservations[$index]['status_label'] = ReservationRecordModel::displayStatus($record, $refund);
            $reservations[$index]['status_tone'] = ReservationRecordModel::displayTone($record, $refund);
            $reservations[$index]['payment_tone'] = ReservationRecordModel::paymentTone($record['payment']);
        }
        return $reservations;
    }

    private function enrichRefunds($refunds)
    {
        foreach ($refunds as $index => $refund) {
            $refunds[$index]['status_tone'] = RemboursementRecordModel::statusTone($refund['statut_remboursement']);
        }
        return $refunds;
    }

    /** ?page=reservations — réservations réelles du compte, billets et remboursements. */
    public function index()
    {
        $user = current_user();
        $uid = $user ? (string) $user['id'] : '0';
        $refunds = $this->enrichRefunds(RemboursementRecordModel::forUser($uid));
        $reservations = $this->enrichReservations(ReservationRecordModel::forUser($uid), $refunds);

        $this->front('views/front/pages/reservations.php', array(
            'title'        => 'Mes réservations — SmartPark',
            'reservations' => $reservations,
            'refunds'      => $refunds,
            'stats'        => ReservationRecordModel::statsForUser($uid),
            'refundStats'  => RemboursementRecordModel::statsForUser($uid),
            'tickets'      => $user ? TicketModel::forUser($user['id']) : array(),
            'refundMotifs' => RemboursementRecordModel::motifs(),
        ));
    }

    /** ?page=reservation/manage — CRUD front + accès au suivi des remboursements. */
    public function manage()
    {
        $this->requireLogin();
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $edit = $id !== '' ? $this->owned($id) : null;
        $user = current_user();
        $uid = $user ? (string) $user['id'] : '0';
        $refunds = $this->enrichRefunds(RemboursementRecordModel::forUser($uid));

        $this->render(static::$frontView, $this->crudData(array(
            'edit'       => $edit,
            'values'     => $edit ? $edit : array(),
            'refunds'    => $refunds,
            'refundStats'=> RemboursementRecordModel::statsForUser($uid),
            'refundsUrl' => url('reservations'),
        )), 'views/front/layout.php');
    }

    /** ?page=admin/reservation — CRUD admin + aperçu des remboursements. */
    public function adminManage()
    {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $edit = $id !== '' ? $this->owned($id) : null;

        $data = $this->crudData(array(
            'edit'   => $edit,
            'values' => $edit ? $edit : array(),
        ));

        $reservationMap = array();
        foreach ($data['records'] as $record) {
            $reservationMap[(string) $record['id']] = $record;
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

        $data['refunds'] = $refunds;
        $data['refundStats'] = RemboursementRecordModel::stats();
        $data['refundsUrl'] = url('admin/remboursements');

        $this->render(static::$backView, $data, 'views/back/layout.php');
    }

    /** ?page=paiement — récapitulatif et paiement (paramètres venant du parking). */
    public function payment()
    {
        $parkingId = isset($_GET['parking']) ? (string) $_GET['parking'] : '';
        $parking = $parkingId !== '' ? ParkingModel::find($parkingId) : null;
        $this->front('views/front/pages/paiement.php', array(
            'title'  => 'Paiement sécurisé — SmartPark',
            'parking'=> $parking ? $parking : ($parkingId === '' ? null : array('id' => $parkingId, 'name' => $parkingId)),
            'ref'    => 'SP-' . strtoupper(substr(sha1((string) microtime(true)), 0, 6)),
        ));
    }

    /** POST ?page=reservation/cancel — annulation et demande de remboursement. */
    public function cancel()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('reservations');
        }
        $this->requireLogin();
        $this->checkCsrf();

        $id = $this->post('id');
        $record = ReservationRecordModel::find($id);
        $user = current_user();
        if (!$record) {
            set_flash('Réservation introuvable.', 'error');
            redirect('reservations');
        }
        if ((string) $record['user_id'] !== (string) $user['id'] && !has_role(array('Admin'))) {
            set_flash('Accès refusé : cette réservation appartient à un autre compte.', 'error');
            redirect('reservations');
        }
        if (!ReservationRecordModel::canCancel($record)) {
            set_flash('Cette réservation ne peut plus être annulée.', 'error');
            redirect('reservations');
        }

        $data = $record;
        $data['status'] = 'Annulée';
        ReservationRecordModel::update($id, $data);
        $this->cancelTickets($id);

        $policy = ReservationRecordModel::refundPolicy($record);
        $refund = null;
        if ($this->post('refund') === '1' && $policy['eligible']) {
            $refund = RemboursementRecordModel::createForReservation($record, $this->post('motif'));
        }

        if ($refund) {
            set_flash('Réservation annulée. Demande de remboursement de '
                . format_dt($refund['montant_rembourse']) . ' envoyée (statut : en attente).', 'success');
        } else {
            set_flash('Réservation annulée sans remboursement. ' . $policy['reason'], 'success');
        }

        if (class_exists('NotificationModel')) {
            NotificationModel::push(
                (int) $record['user_id'],
                'Réservation annulée — ' . $record['parking'],
                'RS-' . $record['id'] . ' · place ' . $record['spot'] . ' · ' . $record['date'],
                $refund ? 'info' : 'warning',
                url('reservations')
            );
        }

        redirect('reservations');
    }

    /** POST ?page=reservation/refund — demande après une annulation sans remboursement. */
    public function requestRefund()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('reservations');
        }
        $this->requireLogin();
        $this->checkCsrf();

        $id = $this->post('id');
        $record = ReservationRecordModel::find($id);
        $user = current_user();
        if (!$record) {
            set_flash('Réservation introuvable.', 'error');
            redirect('reservations');
        }
        if ((string) $record['user_id'] !== (string) $user['id'] && !has_role(array('Admin'))) {
            set_flash('Accès refusé : cette réservation appartient à un autre compte.', 'error');
            redirect('reservations');
        }

        $status = isset($record['status']) && $record['status'] !== '' ? $record['status'] : 'Confirmée';
        if ($status !== 'Annulée') {
            set_flash('Annulez d’abord la réservation avant de demander un remboursement.', 'error');
            redirect('reservations');
        }
        if (RemboursementRecordModel::forReservation($id)) {
            set_flash('Une demande de remboursement existe déjà pour cette réservation.', 'error');
            redirect('reservations');
        }

        $policy = ReservationRecordModel::refundPolicy($record);
        if (!$policy['eligible']) {
            set_flash('Remboursement impossible : ' . $policy['reason'], 'error');
            redirect('reservations');
        }

        $refund = RemboursementRecordModel::createForReservation($record, $this->post('motif'));
        if ($refund) {
            set_flash('Demande de remboursement de ' . format_dt($refund['montant_rembourse'])
                . ' envoyée. Elle sera traitée par l’administrateur.', 'success');
        } else {
            set_flash('La demande de remboursement n’a pas pu être créée.', 'error');
        }
        redirect('reservations');
    }

    /** Un billet encore « Réservé » est invalidé lorsque la réservation est annulée. */
    private function cancelTickets($reservationId)
    {
        if (!class_exists('TicketModel')) {
            return;
        }
        foreach (TicketModel::where('reservation_ref', 'RS-' . $reservationId) as $ticket) {
            if ($ticket['status'] === 'Réservé') {
                TicketModel::update($ticket['id'], array('status' => 'Annulé'));
            }
        }
    }
}
