<?php
/**
 * controllers/VehicleController.php — module Mes véhicules (Amen Allah).
 *
 * CRUD des véhicules + 2e table du module : les documents du véhicule
 * (assurance, carte grise, visite technique, vignette).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/VehicleRecordModel.php';
require_once __DIR__ . '/../models/VehicleDocumentRecordModel.php';

class VehicleController extends ModuleCrudController
{
    protected static $model = 'VehicleRecordModel';
    protected static $label = 'Véhicule';
    protected static $baseRoute = 'vehicule';
    protected static $frontView = 'views/front/modules/vehicule/manage.php';
    protected static $backView = 'views/back/modules/vehicule/manage.php';
    protected static $ruleTexts = array(
        'Validation : immatriculation au format libre (4 à 20 caractères), unique par conducteur.',
        'La marque se choisit dans la liste, filtrable par première lettre.',
        'Règle métier : le véhicule principal ne peut pas être supprimé.',
        'Règle métier : un véhicule qui possède des documents ne peut pas être supprimé.',
    );
    protected static $deleteDeniedMessage = 'Suppression refusée par une règle métier (véhicule principal ou documents liés).';

    /** ?page=vehicules — liste réelle des véhicules du conducteur. */
    public function index()
    {
        $u = current_user();
        $records = has_role(array('Admin'))
            ? VehicleRecordModel::allWithOwner()
            : VehicleRecordModel::forUserWithOwner($u ? $u['id'] : 0);
        $records = VehicleDocumentRecordModel::decorateVehicles($records);

        $primary = 0;
        foreach ($records as $record) {
            if ($record['role'] === 'Principal') {
                $primary++;
            }
        }

        $this->render('views/front/pages/vehicules.php', array(
            'title'    => 'Mes véhicules — SmartPark',
            'vehicles' => $records,
            'stats'    => array(
                'total'     => count($records),
                'primary'   => $primary,
                'secondary' => count($records) - $primary,
            ),
        ), 'views/front/layout.php');
    }

    /** Enrichit les lignes du CRUD avec le nombre de documents du véhicule. */
    protected function crudData($extra = array())
    {
        $data = parent::crudData($extra);
        $data['records'] = VehicleDocumentRecordModel::decorateVehicles($data['records']);
        return $data;
    }

    /** Suppression : message précis selon la règle métier qui bloque. */
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(static::$baseRoute . '/manage');
        }
        $this->requireLogin();
        $this->checkCsrf();

        $id = $this->post('id');
        $this->owned($id);
        $record = VehicleRecordModel::find($id);

        $page = isset($_GET['page']) ? (string) $_GET['page'] : '';
        $back = (has_role(array('Admin')) && (strpos($page, 'admin/') === 0 || $this->post('admin_context') === '1'))
            ? 'admin/' . static::$baseRoute
            : static::$baseRoute . '/manage';

        if ($record && isset($record['role']) && $record['role'] === 'Principal') {
            set_flash('Suppression refusée : le véhicule principal ne peut pas être supprimé.', 'error');
            redirect($back);
        }
        if ($record && VehicleDocumentRecordModel::forVehicle($id) !== array()) {
            set_flash('Suppression refusée : ce véhicule possède des documents. Supprimez-les d’abord.', 'error');
            redirect($back);
        }

        parent::delete();
    }
}
