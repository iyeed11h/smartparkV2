<?php
/**
 * controllers/ParkingTicketController.php — gestion back office de la 2e table
 * du module Parking : parking_tickets (billets QR).
 *
 * Le front et la console Agent continuent d'utiliser TicketModel ; cette page
 * ajoute uniquement la consultation, l'annulation et la suppression côté Admin.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/TicketModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class ParkingTicketController extends Controller
{
    private function loadOwners()
    {
        $owners = array();
        foreach (UserModel::all() as $user) {
            $owners[(string) $user['id']] = $user['name'];
        }
        return $owners;
    }

    public function adminManage()
    {
        $this->requireAdmin();

        $filters = array(
            'status'  => isset($_GET['status']) ? trim((string) $_GET['status']) : '',
            'parking' => isset($_GET['parking']) ? trim((string) $_GET['parking']) : '',
            'q'       => isset($_GET['q']) ? trim((string) $_GET['q']) : '',
        );
        if ($filters['status'] !== '' && !in_array($filters['status'], TicketModel::statuses(), true)) {
            $filters['status'] = '';
        }

        $all = TicketModel::all();
        $parkingOptions = array();
        foreach ($all as $ticket) {
            if ($ticket['parking'] !== '') {
                $parkingOptions[$ticket['parking']] = $ticket['parking'];
            }
        }
        ksort($parkingOptions);

        $needle = mb_strtolower($filters['q'], 'UTF-8');
        $records = array();
        $filteredAmount = 0.0;
        foreach ($all as $ticket) {
            if ($filters['status'] !== '' && $ticket['status'] !== $filters['status']) {
                continue;
            }
            if ($filters['parking'] !== '' && $ticket['parking'] !== $filters['parking']) {
                continue;
            }
            if ($needle !== '') {
                $haystack = mb_strtolower(
                    $ticket['code'] . ' ' . $ticket['parking'] . ' ' . $ticket['spot'] . ' ' . $ticket['reservation_ref'],
                    'UTF-8'
                );
                if (strpos($haystack, $needle) === false) {
                    continue;
                }
            }
            $records[] = $ticket;
            $filteredAmount += (float) $ticket['amount'];
        }

        $this->render('views/back/modules/parking_ticket/manage.php', array(
            'title'          => 'Gestion des billets de parking',
            'records'        => $records,
            'owners'         => $this->loadOwners(),
            'filters'        => $filters,
            'parkingOptions' => array_values($parkingOptions),
            'statuses'       => TicketModel::statuses(),
            'stats'          => TicketModel::stats(),
            'filteredAmount' => $filteredAmount,
            'filteredTotal'  => count($records),
            'cancelUrl'      => url('admin/parking-tickets/cancel'),
            'deleteUrl'      => url('admin/parking-tickets/delete'),
            'resetUrl'       => url('admin/parking-tickets'),
        ), 'views/back/layout.php');
    }

    public function cancel()
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/parking-tickets');
        }
        $this->checkCsrf();

        $ticket = TicketModel::find($this->post('id'));
        if (!$ticket) {
            set_flash('Billet introuvable.', 'error');
        } elseif ($ticket['status'] !== 'Réservé') {
            set_flash('Seuls les billets encore réservés peuvent être annulés.', 'error');
        } else {
            TicketModel::update($ticket['id'], array('status' => 'Annulé', 'exit_at' => ''));
            set_flash('Billet ' . $ticket['code'] . ' annulé.', 'success');
        }
        redirect('admin/parking-tickets');
    }

    public function delete()
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/parking-tickets');
        }
        $this->checkCsrf();

        $ticket = TicketModel::find($this->post('id'));
        if (!$ticket) {
            set_flash('Billet introuvable.', 'error');
        } elseif ($ticket['status'] === 'Entré') {
            set_flash('Suppression refusée : le véhicule est encore dans le parking.', 'error');
        } else {
            TicketModel::delete($ticket['id']);
            set_flash('Billet ' . $ticket['code'] . ' supprimé.', 'success');
        }
        redirect('admin/parking-tickets');
    }
}
