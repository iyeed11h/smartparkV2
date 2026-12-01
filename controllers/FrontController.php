<?php
/**
 * controllers/FrontController.php — pages publiques, espace utilisateur,
 * réinitialisation et anciennes pages statiques (démo).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../config/Mailer.php';

class FrontController extends Controller
{
    public function home()
    {
        $this->render('views/front/home.php', array(
            'title' => 'SmartPark — Parking intelligent à Tunis',
            'user'  => current_user(),
        ), 'views/front/layout.php');
    }

    public function profile()
    {
        $this->requireLogin();
        $this->render('views/front/profile.php', array(
            'title' => 'Mon profil — SmartPark',
            'user'  => current_user(),
        ), 'views/front/layout.php');
    }

    public function userSpace()
    {
        $this->requireLogin();
        $this->render('views/front/user_space.php', array(
            'title' => 'Mon espace — SmartPark',
            'user'  => current_user(),
            'stats' => UserModel::stats(),
        ), 'views/front/layout.php');
    }

    public function forgotPassword()
    {
        $sent = false;
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $email = $this->post('email');
            $user = UserModel::findByEmail($email);
            if ($user) {
                Mailer::send($email, 'SmartPark — réinitialisation', 'Demande reçue pour ' . $email);
            }
            $sent = true;
        }
        $this->render('views/front/forgot_password.php', array(
            'title' => 'Mot de passe oublié — SmartPark',
            'email' => $email,
            'sent'  => $sent,
        ), 'views/front/auth_layout.php');
    }

    public function resetPassword()
    {
        $sent = false;
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $email = $this->post('email');
            $user = UserModel::findByEmail($email);
            if ($user) {
                Mailer::send($email, 'SmartPark — réinitialisation', 'Demande reçue pour ' . $email);
            }
            $sent = true;
        }
        $this->render('views/front/reset_password.php', array(
            'title' => 'Réinitialiser le mot de passe — SmartPark',
            'email' => $email,
            'sent'  => $sent,
        ), 'views/front/auth_layout.php');
    }

    /** Ancienne version statique : table blanche, aucun chemin venant de l'utilisateur. */
    public function legacy()
    {
        $pages = array(
            'legacy/index'       => 'views/front/index.html',
            'legacy/login'       => 'views/front/login.html',
            'legacy/recherche'   => 'views/front/recherche.html',
            'legacy/parking'     => 'views/front/parking.html',
            'legacy/reservations'=> 'views/front/reservations.html',
            'legacy/paiement'    => 'views/front/paiement.html',
            'legacy/vehicules'   => 'views/front/vehicules.html',
            'legacy/services'    => 'views/front/services.html',
            'legacy/abonnement'  => 'views/front/abonnement.html',
            'legacy/avis'        => 'views/front/avis.html',
            'legacy/admin'       => 'views/back/pages/admin.html',
            'legacy/users'       => 'views/back/pages/users.html',
        );

        $page = isset($_GET['page']) ? (string) $_GET['page'] : '';
        if (!isset($pages[$page])) {
            http_response_code(404);
            echo 'Page statique introuvable.';
            return;
        }

        $file = __DIR__ . '/../' . $pages[$page];
        if (!is_file($file)) {
            http_response_code(404);
            echo 'Fichier introuvable : ' . e($pages[$page]);
            return;
        }
        readfile($file);
    }
}
