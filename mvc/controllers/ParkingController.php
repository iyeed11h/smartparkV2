<?php
/**
 * controllers/ParkingController.php — module Recherche & Parking (Maamoun).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/ParkingRecordModel.php';
require_once __DIR__ . '/../models/ParkingModel.php';

class ParkingController extends ModuleCrudController
{
    protected static $model = 'ParkingRecordModel';
    protected static $label = 'Parking';
    protected static $baseRoute = 'parkings';
    protected static $frontView = 'views/front/modules/parking/manage.php';
    protected static $backView = 'views/back/modules/parking/manage.php';
    protected static $ruleTexts = array(
            'Validation : nom de 3 à 80 caractères sans chiffres, ville choisie dans la liste, capacité entière entre 1 et 500.',
            'Règle métier : un parking associé à des billets ou à des réservations ne peut pas être supprimé.',
    );
    protected static $deleteDeniedMessage = 'Suppression refusée : ce parking contient des billets ou des réservations.';

    private function front($view, $data)
    {
        $data['title'] = isset($data['title']) ? $data['title'] : 'SmartPark — Parking';
        $this->render($view, $data, 'views/front/layout.php');
    }

    /** ?page=recherche — recherche des parkings. */
    public function search()
    {
        $this->front('views/front/pages/recherche.php', array(
            'title'    => 'Rechercher un parking — SmartPark',
            'parkings' => ParkingModel::all(),
            'stats'    => ParkingModel::stats(),
        ));
    }

    /** ?page=parking&id=… — détail d'un parking et choix de la place. */
    public function show()
    {
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $parking = ParkingModel::find($id);
        if (!$parking) {
            set_flash('Parking introuvable.', 'error');
            redirect('recherche');
        }
        $this->front('views/front/pages/parking.php', array(
            'title'    => $parking['name'] . ' — SmartPark',
            'parking'  => $parking,
            'slots'    => ParkingModel::slots(),
            'durations'=> ParkingModel::durations(),
        ));
    }
}
