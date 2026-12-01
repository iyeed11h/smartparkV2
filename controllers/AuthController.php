<?php
/**
 * controllers/AuthController.php — connexion, inscription, déconnexion.
 * Le back office reste strictement réservé au rôle Admin.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController extends Controller
{
    /* ---------- Front office ---------- */
    public function loginForm()
    {
        if (is_logged_in()) {
            redirect(has_role(array('Admin')) ? 'admin' : 'user-space');
        }
        $this->render('views/front/login.php', array(
            'title' => t('login_title') . ' — SmartPark',
            'error' => '',
        ), 'views/front/auth_layout.php');
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->loginForm();
            return;
        }
        $this->checkCsrf();
        $user = UserModel::authenticate($this->post('email'), isset($_POST['password']) ? (string) $_POST['password'] : '');

        if (!$user) {
            $this->render('views/front/login.php', array(
                'title' => t('login_title') . ' — SmartPark',
                'error' => 'E-mail, mot de passe incorrect ou compte désactivé.',
            ), 'views/front/auth_layout.php');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        set_flash('Bienvenue ' . $user['name'] . ' 👋', 'success');
        redirect(has_role(array('Admin')) ? 'admin' : 'user-space');
    }

    /** Inscription publique : le rôle est forcé à Conducteur par UserModel. */
    public function registerForm()
    {
        if (is_logged_in()) {
            redirect('user-space');
        }
        $this->render('views/front/register.php', array(
            'title' => 'Créer un compte — SmartPark',
            'error' => '',
        ), 'views/front/auth_layout.php');
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->registerForm();
            return;
        }
        $this->checkCsrf();

        $name = $this->post('name');
        $email = $this->post('email');
        $password = isset($_POST['password']) ? (string) $_POST['password'] : '';
        $confirm = isset($_POST['confirm']) ? (string) $_POST['confirm'] : '';

        $error = '';
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Nom requis et e-mail invalide.';
        } elseif (strlen($password) < 6) {
            $error = 'Mot de passe : 6 caractères minimum.';
        } elseif ($password !== $confirm) {
            $error = 'Les mots de passe ne correspondent pas.';
        } elseif (UserModel::findByEmail($email)) {
            $error = 'Cet e-mail est déjà utilisé.';
        }

        if ($error !== '') {
            $this->render('views/front/register.php', array(
                'title' => 'Créer un compte — SmartPark',
                'error' => $error,
            ), 'views/front/auth_layout.php');
            return;
        }

        $user = UserModel::create(array(
            'name' => $name,
            'email' => $email,
            'password' => $password,
        )); /* pas d'option admin : rôle Conducteur garanti */

        if (!$user) {
            $this->render('views/front/register.php', array(
                'title' => 'Créer un compte — SmartPark',
                'error' => 'Impossible de créer le compte.',
            ), 'views/front/auth_layout.php');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        set_flash('Compte créé. Bienvenue ' . $user['name'] . ' 👋', 'success');
        redirect('user-space');
    }

    /** Déconnexion front + back (route ?page=logout). */
    public function logout()
    {
        $_SESSION = array();
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        redirect('');
    }

    /* ---------- Back office : ADMIN uniquement ---------- */
    public function adminLoginForm()
    {
        if (has_role(array('Admin'))) {
            redirect('admin');
        }
        $this->render('views/back/pages/login.php', array(
            'title' => 'Administration — Connexion',
            'error' => '',
        ));
    }

    public function adminLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->adminLoginForm();
            return;
        }
        $this->checkCsrf();
        $user = UserModel::authenticate($this->post('email'), isset($_POST['password']) ? (string) $_POST['password'] : '');

        if (!$user || $user['role'] !== 'Admin') {
            $this->render('views/back/pages/login.php', array(
                'title' => 'Administration — Connexion',
                'error' => t('access_denied'),
            ));
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        set_flash('Session administrateur ouverte.', 'success');
        redirect('admin');
    }
}
