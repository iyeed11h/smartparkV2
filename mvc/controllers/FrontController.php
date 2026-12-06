<?php
/**
 * controllers/FrontController.php — pages publiques, espace utilisateur
 * et réinitialisation du mot de passe.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/PasswordResetModel.php';
require_once __DIR__ . '/../models/NotificationModel.php';
require_once __DIR__ . '/../../config/Mailer.php';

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

    /**
     * Demande de réinitialisation : elle est transmise à l'administrateur,
     * qui la traite depuis ?page=admin/password-requests.
     * On affiche toujours le même message (pas d'énumération des comptes).
     */
    public function forgotPassword()
    {
        $sent = false;
        $email = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $email = $this->post('email');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Adresse e-mail invalide.';
            } else {
                $user = UserModel::findByEmail($email);
                if ($user) {
                    PasswordResetModel::createFor($user);
                    NotificationModel::pushRole(
                        'Admin',
                        'Nouvelle demande de mot de passe',
                        $user['name'] . ' (' . $user['email'] . ') demande une réinitialisation.',
                        'warning',
                        url('admin/password-requests')
                    );
                    Mailer::send(
                        $user['email'],
                        'SmartPark — demande de réinitialisation',
                        'Bonjour ' . $user['name'] . ', votre demande a été transmise à un administrateur. '
                        . 'Vous recevrez votre nouveau mot de passe après validation.'
                    );
                }
                $sent = true;
            }
        }

        $this->render('views/front/forgot_password.php', array(
            'title' => 'Mot de passe oublié — SmartPark',
            'email' => $email,
            'sent'  => $sent,
            'error' => $error,
        ), 'views/front/auth_layout.php');
    }

    /** Ancienne page de lien de réinitialisation : redirige vers la demande. */
    public function resetPassword()
    {
        redirect('forgot-password');
    }
}
