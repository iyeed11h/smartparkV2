<?php
/**
 * controllers/ReservationController.php — module Réservation & Paiement (Aziz).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/ReservationModel.php';

class ReservationController extends Controller
{
    private function front($view, $data)
    {
        $data['title'] = isset($data['title']) ? $data['title'] : 'SmartPark — Réservation';
        $this->render($view, $data, 'views/front/layout.php');
    }

    /** ?page=reservations — liste des réservations. */
    public function index()
    {
        $this->front('views/front/pages/reservations.php', array(
            'title'       => 'Mes réservations — SmartPark',
            'reservations'=> ReservationModel::all(),
            'stats'       => ReservationModel::stats(),
        ));
    }

    /** ?page=paiement — récapitulatif et paiement (paramètres venant du parking). */
    public function payment()
    {
        $parkingId = isset($_GET['parking']) ? (string) $_GET['parking'] : '';
        $this->front('views/front/pages/paiement.php', array(
            'title'  => 'Paiement sécurisé — SmartPark',
            'parking'=> $parkingId === '' ? null : array('id' => $parkingId, 'name' => $parkingId),
            'ref'    => 'SP-' . strtoupper(substr(sha1((string) microtime(true)), 0, 6)),
        ));
    }
}
