<?php
/**
 * controllers/ServicesController.php — module Services complémentaires (Iyeed).
 *
 * Le module possède deux tables :
 *  - service_records      : le catalogue des prestations (CRUD historique) ;
 *  - service_reservations : les réservations de services (front + back).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/ServiceRecordModel.php';
require_once __DIR__ . '/../models/ServiceReservationRecordModel.php';
require_once __DIR__ . '/../models/ServiceModel.php';
require_once __DIR__ . '/../models/ParkingModel.php';

class ServicesController extends ModuleCrudController
{
    protected static $model = 'ServiceRecordModel';
    protected static $label = 'Service';
    protected static $baseRoute = 'service';
    protected static $frontView = 'views/front/modules/service/manage.php';
    protected static $backView = 'views/back/modules/service/manage.php';
    protected static $ruleTexts = array(
        'Validation : nom ≥ 3 lettres (caractères spéciaux refusés), catégorie connue, prix entier entre 1 et 500 DT, durée avec unité h/min.',
        'Règle métier : un service déjà lié à une réservation ne peut pas être supprimé (historique conservé).',
    );
    protected static $deleteDeniedMessage = 'Ce service possède déjà des réservations : suppression impossible (historique conservé).';

    /** Liste des parkings proposés dans les formulaires de réservation. */
    private function parkingChoices()
    {
        $out = array();
        foreach (ParkingModel::all() as $parking) {
            $out[] = $parking['short'];
        }
        return $out;
    }

    /** ?page=services — catalogue et réservation de services. */
    public function index()
    {
        $this->requireLogin();
        $user = current_user();
        $services = ServiceModel::all();
        $parkings = $this->parkingChoices();
        $slots = ParkingModel::slots();
        $errors = array();
        $values = array(
            'service' => isset($services[0]) ? $services[0]['name'] : '',
            'parking' => isset($parkings[0]) ? $parkings[0] : '',
            'date'    => date('Y-m-d'),
            'slot'    => isset($slots[0]) ? $slots[0] : '08:00',
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $values = array(
                'service' => $this->post('service'),
                'parking' => $this->post('parking'),
                'date'    => $this->post('date'),
                'slot'    => $this->post('slot'),
            );
            $values['amount'] = ServiceReservationRecordModel::priceOf($values['service']);
            $values['status'] = 'Confirmé';
            $errors = ServiceReservationRecordModel::validate($values);

            if (!$errors) {
                $record = ServiceReservationRecordModel::createFor(
                    $values['service'],
                    $values['parking'],
                    $values['date'],
                    $values['slot']
                );
                if ($record) {
                    set_flash('Service réservé avec succès.', 'success');
                    redirect('services');
                }
                $errors[] = 'Ce service n’existe plus dans le catalogue.';
            }
        }

        $this->render('views/front/pages/services.php', array(
            'title'         => 'Services complémentaires — SmartPark',
            'services'      => $services,
            'categories'    => ServiceModel::categories(),
            'myReservations'=> $user ? ServiceReservationRecordModel::forUserWithOwner($user['id']) : array(),
            'parkings'      => $parkings,
            'slots'         => $slots,
            'errors'        => $errors,
            'values'        => $values,
        ), 'views/front/layout.php');
    }

    /** CRUD front du catalogue + tableau des réservations du compte. */
    public function manage()
    {
        $this->requireLogin();
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $edit = $id !== '' ? $this->owned($id) : null;
        $u = current_user();
        $reservations = $u ? ServiceReservationRecordModel::forUserWithOwner($u['id']) : array();

        $this->render(static::$frontView, $this->crudData(array(
            'edit'   => $edit,
            'values' => $edit ? $edit : array(),
            'reservations' => $reservations,
            'reservationFields' => ServiceReservationRecordModel::fields(),
            'reservationsUrl' => url('service-reservations/manage'),
            'reservationsDeleteUrl' => url('service-reservations/delete'),
            'reservationStats' => array('total' => count($reservations)),
        )), 'views/front/layout.php');
    }

    /** Back office : catalogue + toutes les réservations de services. */
    public function adminManage()
    {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $edit = $id !== '' ? $this->owned($id) : null;
        $reservations = ServiceReservationRecordModel::allWithOwner();

        $this->render(static::$backView, $this->crudData(array(
            'edit'   => $edit,
            'values' => $edit ? $edit : array(),
            'reservations' => $reservations,
            'reservationFields' => ServiceReservationRecordModel::fields(),
            'reservationsUrl' => url('admin/service-reservations'),
            'reservationsDeleteUrl' => url('service-reservations/delete'),
            'reservationStats' => array('total' => count($reservations)),
        )), 'views/back/layout.php');
    }
}
