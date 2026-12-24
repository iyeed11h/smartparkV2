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
        'Ajout d’un véhicule : un document valide (Valide = Oui et date non dépassée) est obligatoire, sinon l’ajout est refusé.',
        'Un véhicule ne peut devenir Principal que s’il possède au moins un document valide ; un seul véhicule principal par conducteur.',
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

    /**
     * Création / mise à jour du véhicule.
     * À la création, les champs du premier document sont obligatoires et le
     * document doit être valide : sans document valide, le véhicule n'est pas
     * ajouté. Le véhicule est créé en Secondaire, le document est créé, puis
     * le rôle Principal est appliqué si le conducteur l'a demandé.
     */
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(static::$baseRoute . '/manage');
        }
        $this->requireLogin();
        $this->checkCsrf();
        $id = $this->post('id');
        if ($id !== '') {
            $this->owned($id);
        }

        $data = array();
        foreach (VehicleRecordModel::fields() as $key => $label) {
            $data[$key] = $this->post($key);
        }
        $errors = VehicleRecordModel::validate($data, $id);

        $docData = null;
        if ($id === '') {
            $docData = array(
                'type_document'   => $this->post('doc_type'),
                'numero'          => $this->post('doc_numero'),
                'date_expiration' => $this->post('doc_date_expiration'),
                'valide'          => $this->post('doc_valide'),
            );
            $docErrors = VehicleDocumentRecordModel::validateDocument($docData);
            if (!$docErrors) {
                if ($docData['valide'] !== 'Oui') {
                    $docErrors[] = 'Document non valide : l’ajout du véhicule exige un document valide (Valide = Oui).';
                } elseif ($docData['date_expiration'] < date('Y-m-d')) {
                    $docErrors[] = 'Document expiré : l’ajout du véhicule exige un document dont la date d’expiration n’est pas dépassée.';
                }
            }
            $errors = array_merge($errors, $docErrors);
        }

        $page = isset($_GET['page']) ? (string) $_GET['page'] : '';
        $adminContext = has_role(array('Admin'))
            && (strpos($page, 'admin/') === 0 || $this->post('admin_context') === '1');

        if ($errors) {
            $values = $data;
            if ($docData !== null) {
                $values['doc_type']            = $docData['type_document'];
                $values['doc_numero']          = $docData['numero'];
                $values['doc_date_expiration'] = $docData['date_expiration'];
                $values['doc_valide']          = $docData['valide'];
            }
            $view = $adminContext ? static::$backView : static::$frontView;
            $layout = $adminContext ? 'views/back/layout.php' : 'views/front/layout.php';
            $this->render($view, $this->crudData(array(
                'errors' => $errors,
                'values' => $values,
                'edit'   => $id !== '' ? array_merge(array('id' => $id), $data) : null,
            )), $layout);
            return;
        }

        if ($id !== '') {
            $record = VehicleRecordModel::update($id, $data);
            set_flash($record ? 'Modification enregistrée.' : 'Enregistrement impossible.', $record ? 'success' : 'error');
            redirect($adminContext ? 'admin/' . static::$baseRoute : static::$baseRoute . '/manage');
        }

        /* Création : d'abord en Secondaire, puis document valide, puis rôle demandé. */
        $wantedRole = $data['role'];
        $data['role'] = 'Secondaire';
        $record = VehicleRecordModel::create($data);
        if (!$record) {
            set_flash('Enregistrement impossible.', 'error');
            redirect($adminContext ? 'admin/' . static::$baseRoute : static::$baseRoute . '/manage');
        }
        $docData['vehicle_id'] = $record['id'];
        $doc = VehicleDocumentRecordModel::create($docData);
        if (!$doc) {
            VehicleRecordModel::remove($record['id']);
            set_flash('Ajout annulé : le document valide n’a pas pu être enregistré.', 'error');
            redirect($adminContext ? 'admin/' . static::$baseRoute : static::$baseRoute . '/manage');
        }
        if ($wantedRole === 'Principal') {
            $record = VehicleRecordModel::update($record['id'], array_merge($data, array('role' => 'Principal')));
        }
        set_flash('Véhicule ajouté avec son document valide.', 'success');
        redirect($adminContext ? 'admin/' . static::$baseRoute : static::$baseRoute . '/manage');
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
