<?php
/**
 * controllers/AdminController.php — tableau de bord du back office (Admin).
 *
 * La gestion des utilisateurs possède désormais son propre contrôleur
 * (controllers/UserController.php) et ses propres vues
 * (views/back/modules/users/*), comme les six modules métiers.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';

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

    public function dashboard()
    {
        $this->backLayout('views/back/pages/dashboard.php', array(
            'stats' => UserModel::stats(),
            'users' => UserModel::all(),
        ));
    }
}
