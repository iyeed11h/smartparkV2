<?php
/**
 * controllers/AdminController.php — BACK OFFICE (Admin uniquement).
 * Toutes les actions passent par requireAdmin() : un Conducteur qui
 * essaie d'appeler une de ces URLs est redirigé vers la connexion admin.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/FamilyModel.php';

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

    public function users()
    {
        $this->backLayout('views/back/pages/users.php', array(
            'title' => t('users_title') . ' — SmartPark',
            'users' => UserModel::all(),
            'q'     => isset($_GET['q']) ? trim((string) $_GET['q']) : '',
            'role'  => isset($_GET['role']) ? trim((string) $_GET['role']) : '',
        ));
    }

    /**
     * Les deux entites users / families sont presentees dans le back office
     * grace a une jointure SQL (FamilyModel::allWithOwner()).
     */
    public function families()
    {
        $this->backLayout('views/back/pages/families.php', array(
            'title'    => 'Familles — SmartPark',
            'families' => FamilyModel::allWithOwner(),
            'stats'    => FamilyModel::stats(),
        ));
    }

    /** Édition d'une famille depuis le back office (CRUD des 2 entités). */
    public function editFamily()
    {
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $family = FamilyModel::findWithOwner($id);
        if (!$family) {
            set_flash('Fiche famille introuvable.', 'error');
            redirect('admin/families');
        }
        $this->backLayout('views/back/pages/family_form.php', array(
            'title'  => 'Modifier la famille — SmartPark',
            'family' => $family,
            'error'  => '',
        ));
    }

    public function updateFamily()
    {
        $this->checkCsrf();
        $id = $this->post('id');
        $email = trim($this->post('email'));
        if ($this->post('name') === '' || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            set_flash('Nom requis et e-mail invalide.', 'error');
            redirect('admin/families/edit&id=' . rawurlencode($id));
        }
        $updated = FamilyModel::update($id, array(
            'name'    => $this->post('name'),
            'email'   => $email,
            'phone'   => $this->post('phone'),
            'address' => $this->post('address'),
        ));
        set_flash($updated ? 'Fiche famille mise à jour.' : 'Mise à jour impossible.', $updated ? 'success' : 'error');
        redirect('admin/families');
    }

    public function deleteFamily()
    {
        $this->checkCsrf();
        $removed = FamilyModel::remove($this->post('id'));
        set_flash($removed ? 'Fiche famille supprimée.' : 'Suppression impossible.', $removed ? 'success' : 'error');
        redirect('admin/families');
    }

    public function userForm()
    {
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $user = $id !== '' ? UserModel::find($id) : null;
        if ($id !== '' && !$user) {
            set_flash('Utilisateur introuvable.', 'error');
            redirect('admin/users');
        }
        $this->backLayout('views/back/pages/user_form.php', array(
            'title' => ($user ? 'Modifier' : 'Nouvel') . ' utilisateur — SmartPark',
            'user'  => $user,
            'error' => '',
        ));
    }

    public function saveUser()
    {
        $this->checkCsrf();
        $id = $this->post('id');
        $data = array(
            'name'     => $this->post('name'),
            'email'    => $this->post('email'),
            'role'     => $this->post('role'),
            'status'   => $this->post('status'),
            'password' => isset($_POST['password']) ? (string) $_POST['password'] : '',
        );

        if ($data['name'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->backLayout('views/back/pages/user_form.php', array(
                'title' => 'Utilisateur — SmartPark',
                'user'  => $id !== '' ? UserModel::find($id) : null,
                'error' => 'Nom requis et e-mail invalide.',
            ));
            return;
        }

        $exists = UserModel::findByEmail($data['email']);
        if ($exists && (string) $exists['id'] !== (string) $id) {
            $this->backLayout('views/back/pages/user_form.php', array(
                'title' => 'Utilisateur — SmartPark',
                'user'  => $id !== '' ? UserModel::find($id) : null,
                'error' => 'Cet e-mail est déjà utilisé.',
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

    public function deleteUser()
    {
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

    public function toggleUser()
    {
        $this->checkCsrf();
        UserModel::toggleStatus($this->post('id'));
        set_flash('Statut mis à jour.', 'success');
        redirect('admin/users');
    }
}
