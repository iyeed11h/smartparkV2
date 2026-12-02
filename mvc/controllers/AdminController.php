<?php
/**
 * controllers/AdminController.php — tableau de bord du back office (Admin).
 *
 * La gestion des utilisateurs possède son propre contrôleur
 * (controllers/UserController.php) et ses propres vues
 * (views/back/modules/users/*), comme les six modules métiers.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/PasswordResetModel.php';
require_once __DIR__ . '/../models/ParkingRecordModel.php';
require_once __DIR__ . '/../models/ReservationRecordModel.php';
require_once __DIR__ . '/../models/ServiceRecordModel.php';
require_once __DIR__ . '/../models/SubscriptionRecordModel.php';
require_once __DIR__ . '/../models/VehicleRecordModel.php';
require_once __DIR__ . '/../models/ComplaintRecordModel.php';
require_once __DIR__ . '/../../config/Mailer.php';

class AdminController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    private function backLayout($view, $data = array())
    {
        $data['title'] = isset($data['title']) ? $data['title'] : 'Administration — SmartPark';
        $this->render($view, $data, 'views/back/layout.php');
    }

    /** Les six modules métiers affichés sur la vue d'ensemble. */
    private function modules()
    {
        $definitions = array(
            array('key' => 'parking',      'label' => 'Parking',      'icon' => '◈', 'model' => 'ParkingRecordModel',      'url' => 'admin/parkings',     'color' => '#38e8d0'),
            array('key' => 'reservations', 'label' => 'Réservations', 'icon' => '▤', 'model' => 'ReservationRecordModel', 'url' => 'admin/reservation',  'color' => '#8b7cff'),
            array('key' => 'services',     'label' => 'Services',     'icon' => '✦', 'model' => 'ServiceRecordModel',     'url' => 'admin/service',      'color' => '#4da3ff'),
            array('key' => 'abonnements',  'label' => 'Abonnements',  'icon' => '∞', 'model' => 'SubscriptionRecordModel', 'url' => 'admin/abonnements', 'color' => '#c6f24e'),
            array('key' => 'vehicules',    'label' => 'Véhicules',    'icon' => '⛟', 'model' => 'VehicleRecordModel',     'url' => 'admin/vehicule',     'color' => '#ffb84d'),
            array('key' => 'reclamations', 'label' => 'Réclamations', 'icon' => '☏', 'model' => 'ComplaintRecordModel',   'url' => 'admin/reclamations', 'color' => '#ff7a7a'),
        );

        $out = array();
        foreach ($definitions as $def) {
            $model = $def['model'];
            $count = 0;
            if (class_exists($model)) {
                $count = count($model::all());
            }
            $out[] = array(
                'key'   => $def['key'],
                'label' => $def['label'],
                'icon'  => $def['icon'],
                'count' => $count,
                'url'   => url($def['url']),
                'color' => $def['color'],
            );
        }
        return $out;
    }

    /** Libellés prêts à afficher pour l'état du système. */
    private function systemState()
    {
        $database = db() ? 'MySQL connectée' : 'Mode démo JSON';

        $assistant = 'Moteur local';
        if (class_exists('AssistantModel')) {
            $config = AssistantModel::config();
            if (!empty($config['enabled']) && !empty($config['api_key'])) {
                $assistant = 'API ' . (isset($config['provider']) ? $config['provider'] : 'distante');
            }
        }

        $mailConfig = Mailer::config();
        $mail = (isset($mailConfig['driver']) && $mailConfig['driver'] === 'log')
            ? 'Simulation (log)'
            : 'SMTP configuré';

        return array(
            'database'  => $database,
            'assistant' => $assistant,
            'mail'      => $mail,
        );
    }

    public function dashboard()
    {
        $modules = $this->modules();
        $recordsTotal = 0;
        foreach ($modules as $module) {
            $recordsTotal += (int) $module['count'];
        }

        $pending = PasswordResetModel::pending();
        $pendingLight = array();
        foreach (array_slice($pending, 0, 5) as $row) {
            $pendingLight[] = array(
                'id'           => $row['id'],
                'user_id'      => $row['user_id'],
                'name'         => $row['name'],
                'email'        => $row['email'],
                'requested_at' => $row['requested_at'],
            );
        }

        $this->backLayout('views/back/pages/dashboard.php', array(
            'stats'                => UserModel::stats(),
            'users'                => UserModel::all(),
            'modules'              => $modules,
            'recordsTotal'         => $recordsTotal,
            'pendingPassword'      => $pendingLight,
            'pendingPasswordCount' => count($pending),
            'system'               => $this->systemState(),
        ));
    }
}
