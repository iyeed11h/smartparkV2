<?php
/**
 * controllers/ParkingController.php — module Recherche & Parking (Maamoun).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/ParkingModel.php';

class ParkingController extends Controller
{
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
