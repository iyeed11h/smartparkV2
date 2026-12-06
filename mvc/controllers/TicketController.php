<?php
/**
 * controllers/TicketController.php — création des billets QR après paiement.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/TicketModel.php';
require_once __DIR__ . '/../models/ParkingModel.php';
require_once __DIR__ . '/../models/ReservationRecordModel.php';

class TicketController extends Controller
{
    /** Réponse JSON normalisée d'un billet (sans données sensibles). */
    public static function publicTicket($ticket)
    {
        if (!$ticket) {
            return null;
        }
        $parking = ParkingModel::find($ticket['parking_id']);
        $date = $ticket['date'] !== '' ? date('d/m/Y', strtotime($ticket['date'])) : '';
        return array(
            'id'             => (string) $ticket['id'],
            'code'           => $ticket['code'],
            'reservation_ref'=> $ticket['reservation_ref'],
            'parking'        => $ticket['parking'],
            'parking_id'     => $ticket['parking_id'],
            'parking_short'  => $parking ? $parking['short'] : $ticket['parking'],
            'spot'           => $ticket['spot'],
            'date'           => $ticket['date'],
            'date_label'     => $date,
            'slot'           => $ticket['slot'],
            'hours'          => (float) $ticket['hours'],
            'amount'         => (float) $ticket['amount'],
            'amount_label'   => number_format((float) $ticket['amount'], 3, ',', ' ') . ' DT',
            'status'         => $ticket['status'],
            'status_tone'    => TicketModel::statusTone($ticket['status']),
            'entry_at'       => $ticket['entry_at'],
            'exit_at'        => $ticket['exit_at'],
            'created_at'     => $ticket['created_at'],
            'qr_payload'     => TicketModel::qrPayload($ticket['code']),
        );
    }

    /** POST ?page=ticket/create — appelé par payment.js après le paiement. */
    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            json_response(array('ok' => false, 'message' => 'Méthode non autorisée.'), 405);
        }
        $this->requireLogin();
        if (!verify_csrf()) {
            json_response(array('ok' => false, 'message' => 'Jeton CSRF invalide. Rechargez la page.'), 403);
        }

        $spot = strtoupper($this->post('spot', 'B04'));
        if (!preg_match('/^[A-D]\d{2}$/', $spot)) {
            json_response(array('ok' => false, 'message' => 'Place invalide (format A01 à D10).'), 422);
        }

        $parkingId = preg_replace('/[^a-z0-9\-]/', '', strtolower($this->post('parking_id', '')));
        $parking = $parkingId !== '' ? ParkingModel::find($parkingId) : null;
        $parkingName = $parking ? $parking['name'] : $this->post('parking', 'Parking SmartPark');

        $hours = (float) $this->post('hours', '2');
        if ($hours <= 0 || $hours > 10) {
            $hours = 2;
        }
        /* Le montant est recalculé côté serveur : le prix client n'est pas fiable. */
        $amount = $parking ? round((float) $parking['price'] * $hours + 0.5, 2) : (float) $this->post('amount', '0');
        if ($amount <= 0 || $amount > 500) {
            $amount = 3.5;
        }

        $date = $this->post('date', date('Y-m-d'));
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date) {
            $date = date('Y-m-d');
        }

        $ref = $this->post('reservation_ref', '');
        if ($ref === '') {
            $ref = 'RS-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        }

        /* On garde aussi une réservation métier pour l'historique du compte. */
        $reservation = null;
        if (class_exists('ReservationRecordModel')) {
            $reservation = ReservationRecordModel::create(array(
                'parking' => $parking ? $parking['short'] : $parkingName,
                'spot'    => $spot,
                'date'    => $date,
                'amount'  => $amount,
                'payment' => 'Payé',
            ));
        }

        $ticket = TicketModel::createFor(array(
            'parking'         => $parkingName,
            'parking_id'      => $parking ? $parking['id'] : $parkingId,
            'spot'            => $spot,
            'date'            => $date,
            'slot'            => $this->post('slot', '14:00 – 16:00'),
            'hours'           => $hours,
            'amount'          => $amount,
            'reservation_ref' => $reservation ? 'RS-' . $reservation['id'] : $ref,
        ));

        if (!$ticket) {
            json_response(array('ok' => false, 'message' => 'Impossible de créer le billet. Réessayez.'), 500);
        }

        json_response(array(
            'ok'       => true,
            'message'  => 'Paiement accepté — billet QR généré.',
            'ticket'   => self::publicTicket($ticket),
            'reservation_id' => $reservation ? $reservation['id'] : null,
        ));
    }
}
