<?php
/**
 * controllers/UserController.php — module Gestion des utilisateurs (MVC).
 * Modèle : models/UserModel.php — Vues : views/back/modules/users/*.
 *
 * Contrôle d'accès : Admin uniquement (requireAdmin dans le constructeur).
 * Validation : UserModel::validate() côté serveur + assets/back/js/users.js côté client.
 * Règles métier : e-mail unique, mot de passe haché, dernier admin protégé,
 * un administrateur ne peut ni se supprimer ni se retirer ses droits.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';

class UserController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    private function back($view, $data = array())
    {
        $data['title'] = isset($data['title']) ? $data['title'] : 'Utilisateurs — SmartPark';
        $this->render($view, $data, 'views/back/layout.php');
    }

    private function filters()
    {
        return array(
            'q'    => isset($_GET['q']) ? trim((string) $_GET['q']) : '',
            'role' => isset($_GET['role']) ? trim((string) $_GET['role']) : '',
        );
    }

    /** READ — liste, recherche et filtre par rôle. */
    public function index()
    {
        $this->back('views/back/modules/users/manage.php', array_merge(array(
            'title' => t('users_title') . ' — SmartPark',
            'users' => UserModel::all(),
            'stats' => UserModel::stats(),
        ), $this->filters()));
    }

    /** CREATE / UPDATE — formulaire (GET ?id= pour modifier). */
    public function form()
    {
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $user = $id !== '' ? UserModel::find($id) : null;
        if ($id !== '' && !$user) {
            set_flash('Utilisateur introuvable.', 'error');
            redirect('admin/users');
        }
        $this->back('views/back/modules/users/form.php', array(
            'title'  => ($user ? 'Modifier' : 'Nouvel') . ' utilisateur — SmartPark',
            'user'   => $user,
            'values' => $user ? $user : array(),
            'errors' => array(),
        ));
    }

    /** CREATE / UPDATE — POST + CSRF + validation serveur. */
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/users');
        }
        $this->checkCsrf();

        $id = $this->post('id');
        $data = array(
            'name'             => $this->post('name'),
            'email'            => $this->post('email'),
            'role'             => $this->post('role'),
            'status'           => $this->post('status'),
            'password'         => isset($_POST['password']) ? (string) $_POST['password'] : '',
            'password_confirm' => isset($_POST['password_confirm']) ? (string) $_POST['password_confirm'] : '',
        );

        $errors = UserModel::validate($data, $id !== '' ? $id : null);
        if ($errors) {
            $this->back('views/back/modules/users/form.php', array(
                'title'  => 'Utilisateur — SmartPark',
                'user'   => $id !== '' ? UserModel::find($id) : null,
                'values' => array_merge($data, array('password' => '', 'password_confirm' => '')),
                'errors' => $errors,
            ));
            return;
        }

        if ($id !== '') {
            UserModel::update($id, $data, array('admin' => true));
            set_flash('Utilisateur mis à jour.', 'success');
        } else {
            UserModel::create($data, array('admin' => true));
            set_flash('Utilisateur créé.', 'success');
        }
        redirect('admin/users');
    }

    /** DELETE — POST + CSRF + règles métier. */
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/users');
        }
        $this->checkCsrf();
        $id = $this->post('id');
        if ((string) $id === (string) current_user()['id']) {
            set_flash('Vous ne pouvez pas supprimer votre propre compte.', 'error');
        } elseif (!UserModel::remove($id)) {
            set_flash('Suppression impossible (dernier administrateur ou compte introuvable).', 'error');
        } else {
            set_flash('Utilisateur supprimé.', 'success');
        }
        redirect('admin/users');
    }

    /** UPDATE — activation / désactivation d'un compte. */
    public function toggle()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/users');
        }
        $this->checkCsrf();
        $id = $this->post('id');
        if ((string) $id === (string) current_user()['id']) {
            set_flash('Vous ne pouvez pas désactiver votre propre compte.', 'error');
        } else {
            UserModel::toggleStatus($id);
            set_flash('Statut mis à jour.', 'success');
        }
        redirect('admin/users');
    }
}
