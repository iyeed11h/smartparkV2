<?php
/**
 * controllers/ReservationController.php — module Réservation & Paiement (Aziz).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/ReservationRecordModel.php';
require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../models/TicketModel.php';
require_once __DIR__ . '/../models/ParkingModel.php';

class ReservationController extends ModuleCrudController
{
    protected static $model = 'ReservationRecordModel';
    protected static $label = 'Réservation';
    protected static $baseRoute = 'reservation';
    protected static $frontView = 'views/front/modules/reservation/manage.php';
    protected static $backView = 'views/back/modules/reservation/manage.php';
    protected static $ruleTexts = array(
            'Validation : place A01–D10, date future, montant > 0, paiement admis.',
            'Règle métier : une réservation déjà payée ne peut pas être supprimée.',
    );

    private function front($view, $data)
    {
        $data['title'] = isset($data['title']) ? $data['title'] : 'SmartPark — Réservation';
        $this->render($view, $data, 'views/front/layout.php');
    }

    /** ?page=reservations — liste des réservations et billets QR. */
    public function index()
    {
        $user = current_user();
        $this->front('views/front/pages/reservations.php', array(
            'title'       => 'Mes réservations — SmartPark',
            'reservations'=> ReservationModel::all(),
            'stats'       => ReservationModel::stats(),
            'tickets'     => $user ? TicketModel::forUser($user['id']) : array(),
        ));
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
}
