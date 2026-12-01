<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/ParkingModel.php';
require_once __DIR__ . '/../models/ParkingSpotModel.php';
require_once __DIR__ . '/../models/ReservationModel.php';

class ParkingController extends Controller
{
    private function frontPage($view, $data = array())
    {
        $data['title'] = $data['title'] ?? 'Parkings — SmartPark';
        $this->render($view, $data, 'views/front/layout.php');
    }

    public function index()
    {
        $this->frontPage('views/front/parkings.php', array(
            'parkings' => db() ? ParkingModel::allActive() : array(),
            'dbReady' => db() !== false,
        ));
    }

    public function view()
    {
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        $parking = $id ? ParkingModel::find($id) : null;
        if (!$parking || $parking['status'] !== 'Active') {
            http_response_code(404);
            set_flash('Parking introuvable ou indisponible.', 'error');
            redirect('parkings');
        }
        $this->frontPage('views/front/parking_view.php', array(
            'title' => $parking['name'] . ' — SmartPark',
            'parking' => $parking,
            'spots' => ParkingSpotModel::forParking($id, true),
            'minStart' => date('Y-m-d\\TH:i', time() + 300),
        ));
    }

    public function book()
    {
        $this->requireLogin();
        $this->checkCsrf();
        $spotId = filter_var($this->post('spot_id'), FILTER_VALIDATE_INT);
        $parkingId = filter_var($this->post('parking_id'), FILTER_VALIDATE_INT);
        $duration = filter_var($this->post('duration'), FILTER_VALIDATE_INT);
        $rawStart = $this->post('starts_at');
        $start = DateTime::createFromFormat('Y-m-d\\TH:i', $rawStart);
        $dateErrors = DateTime::getLastErrors();
        $validDate = $start && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
            && $start->format('Y-m-d\\TH:i') === $rawStart;
        if (!$spotId || !$parkingId || !$duration || $duration < 1 || $duration > 24 || !$validDate || $start->getTimestamp() <= time()) {
            set_flash('Choisissez une place, une durée de 1 à 24 heures et un début futur valide.', 'error');
            redirect('parking/view&id=' . rawurlencode((string) $parkingId));
        }

        $end = clone $start;
        $end->modify('+' . $duration . ' hours');
        try {
            $result = ReservationModel::create(current_user()['id'], $spotId, $parkingId, $start->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s'));
        } catch (Throwable $e) {
            $result = array('ok' => false, 'error' => 'La base de données est indisponible. Réessayez plus tard.');
        }
        set_flash($result['ok'] ? 'Réservation confirmée.' : $result['error'], $result['ok'] ? 'success' : 'error');
        redirect($result['ok'] ? 'reservations' : 'parking/view&id=' . rawurlencode((string) $parkingId));
    }

    public function reservations()
    {
        $this->requireLogin();
        $this->frontPage('views/front/reservations.php', array(
            'title' => 'Mes réservations — SmartPark',
            'reservations' => db() ? ReservationModel::forUser(current_user()['id']) : array(),
            'dbReady' => db() !== false,
        ));
    }

    public function cancel()
    {
        $this->requireLogin();
        $this->checkCsrf();
        $id = filter_var($this->post('id'), FILTER_VALIDATE_INT);
        $cancelled = $id && ReservationModel::cancel($id, current_user()['id']);
        set_flash($cancelled ? 'Réservation annulée.' : 'Annulation impossible (réservation commencée ou introuvable).', $cancelled ? 'success' : 'error');
        redirect('reservations');
    }
}

class AdminParkingController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    private function backPage($view, $data = array())
    {
        $data['title'] = $data['title'] ?? 'Gestion des parkings — SmartPark';
        $this->render($view, $data, 'views/back/layout.php');
    }

    public function index()
    {
        $this->backPage('views/back/pages/parkings.php', array(
            'parkings' => db() ? ParkingModel::all() : array(),
            'dbReady' => db() !== false,
        ));
    }

    public function form()
    {
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        $parking = $id ? ParkingModel::find($id) : null;
        if ($id && !$parking) {
            set_flash('Parking introuvable.', 'error');
            redirect('admin/parkings');
        }
        $this->backPage('views/back/pages/parking_form.php', array('parking' => $parking, 'error' => ''));
    }

    public function save()
    {
        $this->checkCsrf();
        $id = filter_var($this->post('id'), FILTER_VALIDATE_INT);
        $data = array(
            'name' => $this->post('name'), 'address' => $this->post('address'),
            'city' => $this->post('city'), 'description' => $this->post('description'),
            'status' => $this->post('status'),
        );
        if ($data['name'] === '' || strlen($data['name']) > 120
            || $data['address'] === '' || strlen($data['address']) > 190
            || $data['city'] === '' || strlen($data['city']) > 100
            || strlen($data['description']) > 2000
            || !in_array($data['status'], array('Active', 'Inactive'), true)) {
            $this->backPage('views/back/pages/parking_form.php', array(
                'parking' => $id ? ParkingModel::find($id) : null,
                'error' => 'Nom, adresse, ville et statut valide sont obligatoires.',
            ));
            return;
        }
        if ($id) {
            ParkingModel::update($id, $data);
            set_flash('Parking mis à jour.', 'success');
        } else {
            ParkingModel::create($data);
            set_flash('Parking créé.', 'success');
        }
        redirect('admin/parkings');
    }

    public function delete()
    {
        $this->checkCsrf();
        $id = filter_var($this->post('id'), FILTER_VALIDATE_INT);
        $deleted = $id && ParkingModel::delete($id);
        set_flash($deleted ? 'Parking supprimé.' : 'Suppression impossible : conservez le parking tant que des réservations y sont liées.', $deleted ? 'success' : 'error');
        redirect('admin/parkings');
    }

    public function spots()
    {
        $parkingId = filter_var($_GET['parking_id'] ?? '', FILTER_VALIDATE_INT);
        $parking = $parkingId ? ParkingModel::find($parkingId) : null;
        if (!$parking) {
            set_flash('Parking introuvable.', 'error');
            redirect('admin/parkings');
        }
        $this->backPage('views/back/pages/parking_spots.php', array(
            'parking' => $parking, 'spots' => ParkingSpotModel::forParking($parkingId),
        ));
    }

    public function spotForm()
    {
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        $spot = $id ? ParkingSpotModel::find($id) : null;
        $parkingId = filter_var($_GET['parking_id'] ?? ($spot['parking_id'] ?? ''), FILTER_VALIDATE_INT);
        $parking = $parkingId ? ParkingModel::find($parkingId) : null;
        if (($id && (!$spot || (int) $spot['parking_id'] !== (int) $parkingId)) || !$parking) {
            set_flash('Parking ou place introuvable.', 'error');
            redirect('admin/parkings');
        }
        $this->backPage('views/back/pages/parking_spot_form.php', array('parking' => $parking, 'spot' => $spot, 'error' => ''));
    }

    public function saveSpot()
    {
        $this->checkCsrf();
        $id = filter_var($this->post('id'), FILTER_VALIDATE_INT);
        $parkingId = filter_var($this->post('parking_id'), FILTER_VALIDATE_INT);
        $label = strtoupper($this->post('label'));
        $level = filter_var($this->post('level'), FILTER_VALIDATE_INT);
        $rate = filter_var($this->post('hourly_rate'), FILTER_VALIDATE_FLOAT);
        $status = $this->post('status');
        $parking = $parkingId ? ParkingModel::find($parkingId) : null;
        if (!$parking) {
            set_flash('Parking introuvable.', 'error');
            redirect('admin/parkings');
        }
        if ($id) {
            $existingSpot = ParkingSpotModel::find($id);
            if (!$existingSpot || (int) $existingSpot['parking_id'] !== (int) $parkingId) {
                set_flash('Place introuvable pour ce parking.', 'error');
                redirect('admin/parking-spots&parking_id=' . (int) $parkingId);
            }
        }
        $valid = preg_match('/^[A-Z0-9-]{1,12}$/', $label)
            && $level !== false && $level >= -3 && $level <= 20
            && $rate !== false && $rate >= 0.1 && $rate <= 1000
            && in_array($status, array('Active', 'Inactive'), true)
            && !ParkingSpotModel::isLabelTaken($parkingId, $label, $id ?: 0);
        if (!$valid) {
            $this->backPage('views/back/pages/parking_spot_form.php', array(
                'parking' => $parking, 'spot' => $id ? ParkingSpotModel::find($id) : null,
                'error' => 'Vérifiez le parking, le numéro unique de place, le niveau et le tarif (0,1–1000 DT/h).',
            ));
            return;
        }
        $data = array('parking_id' => $parkingId, 'label' => $label, 'level' => $level, 'hourly_rate' => $rate, 'status' => $status);
        if ($id) {
            ParkingSpotModel::update($id, $data);
            set_flash('Place mise à jour.', 'success');
        } else {
            ParkingSpotModel::create($data);
            set_flash('Place créée.', 'success');
        }
        redirect('admin/parking-spots&parking_id=' . $parkingId);
    }

    public function deleteSpot()
    {
        $this->checkCsrf();
        $id = filter_var($this->post('id'), FILTER_VALIDATE_INT);
        $parkingId = filter_var($this->post('parking_id'), FILTER_VALIDATE_INT);
        $deleted = $id && ParkingSpotModel::delete($id);
        set_flash($deleted ? 'Place supprimée.' : 'Suppression impossible : conservez la place tant que des réservations y sont liées.', $deleted ? 'success' : 'error');
        redirect('admin/parking-spots&parking_id=' . (int) $parkingId);
    }
}

