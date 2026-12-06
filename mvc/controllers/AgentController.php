<?php
/**
 * controllers/AgentController.php — console Agent : validation des billets
 * QR à l'entrée et à la sortie, suivi des véhicules stationnés.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/TicketController.php';
require_once __DIR__ . '/../models/TicketModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/ParkingModel.php';

class AgentController extends Controller
{
    public function __construct()
    {
        require_role(array('Admin', 'Agent'), 'login');
    }

    private static function elapsed($datetime)
    {
        if ($datetime === '') {
            return '';
        }
        $ts = strtotime((string) $datetime);
        if (!$ts) {
            return '';
        }
        $mins = max(0, (int) floor((time() - $ts) / 60));
        if ($mins < 60) {
            return $mins . ' min';
        }
        $h = (int) floor($mins / 60);
        $m = $mins % 60;
        return $h . ' h' . ($m > 0 ? ' ' . str_pad((string) $m, 2, '0', STR_PAD_LEFT) : '');
    }

    /** Données prêtes pour la console (et pour le rafraîchissement JSON). */
    public static function agentTicket($ticket)
    {
        if (!$ticket) {
            return null;
        }
        $public = TicketController::publicTicket($ticket);
        $owner = null;
        if ((int) $ticket['user_id'] > 0) {
            $user = UserModel::find($ticket['user_id']);
            if ($user) {
                $owner = $user['name'];
            }
        }
        $public['owner'] = $owner ? $owner : 'Conducteur invité';
        $public['status_tone'] = TicketModel::statusTone($ticket['status']);
        $public['entry_label'] = $ticket['entry_at'] !== '' ? date('H:i', strtotime($ticket['entry_at'])) : '';
        $public['exit_label'] = $ticket['exit_at'] !== '' ? date('H:i', strtotime($ticket['exit_at'])) : '';
        $public['elapsed'] = self::elapsed($ticket['entry_at']);
        return $public;
    }

    private static function feedData()
    {
        $parked = array();
        foreach (TicketModel::parked() as $ticket) {
            $parked[] = self::agentTicket($ticket);
        }
        $recent = array();
        foreach (TicketModel::recent(10) as $ticket) {
            $recent[] = self::agentTicket($ticket);
        }
        $all = TicketModel::all();
        $sampleReserved = null;
        $sampleParked = null;
        foreach ($all as $ticket) {
            if ($sampleReserved === null && $ticket['status'] === 'Réservé') {
                $sampleReserved = self::agentTicket($ticket);
            }
            if ($sampleParked === null && $ticket['status'] === 'Entré') {
                $sampleParked = self::agentTicket($ticket);
            }
        }
        return array(
            'stats'           => TicketModel::stats(),
            'parked'          => $parked,
            'recent'          => $recent,
            'sample_reserved' => $sampleReserved,
            'sample_parked'   => $sampleParked,
        );
    }

    /** ?page=agent — console temps réel. */
    public function console()
    {
        $data = self::feedData();
        $this->render('views/front/pages/agent.php', array_merge(array(
            'title' => 'Console Agent — SmartPark',
            'user'  => current_user(),
        ), $data), 'views/front/layout.php');
    }

    /** GET ?page=agent/feed — rafraîchissement JSON. */
    public function feed()
    {
        json_response(array_merge(array('ok' => true), self::feedData()));
    }

    /** POST ?page=agent/validate — entrée, sortie ou validation automatique. */
    public function validate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            json_response(array('ok' => false, 'message' => 'Méthode non autorisée.'), 405);
        }
        if (!verify_csrf()) {
            json_response(array('ok' => false, 'message' => 'Jeton CSRF invalide. Rechargez la console.'), 403);
        }

        $code = $this->post('code', '');
        if ($code === '') {
            json_response(array('ok' => false, 'message' => 'Saisissez ou scannez un code billet.'), 422);
        }
        $action = $this->post('action', 'auto');
        if ($action === 'in') {
            $result = TicketModel::checkIn($code);
        } elseif ($action === 'out') {
            $result = TicketModel::checkOut($code);
        } else {
            $result = TicketModel::validate($code);
        }

        if (!empty($result['ticket'])) {
            $result['ticket'] = self::agentTicket($result['ticket']);
        }
        $result['agent'] = current_user() ? current_user()['name'] : 'Agent';
        json_response($result);
    }
}
