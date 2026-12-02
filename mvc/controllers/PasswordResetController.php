<?php
/**
 * controllers/PasswordResetController.php — back office des demandes de mot de passe.
 *
 * Le conducteur dépose une demande depuis ?page=forgot-password ; l'admin la
 * traite ici : nouveau mot de passe (ou refus). Accès strictement Admin.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/PasswordResetModel.php';
require_once __DIR__ . '/../../config/Mailer.php';

class PasswordResetController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    private function back($view, $data = array())
    {
        $data['title'] = isset($data['title']) ? $data['title'] : 'Demandes de mot de passe — SmartPark';
        $this->render($view, $data, 'views/back/layout.php');
    }

    /** READ — demandes en attente + historique. */
    public function index()
    {
        $all = PasswordResetModel::all();
        $pending = PasswordResetModel::pending();
        $treated = 0;
        $refused = 0;
        foreach ($all as $row) {
            if ($row['status'] === 'Traitée') {
                $treated++;
            } elseif ($row['status'] === 'Refusée') {
                $refused++;
            }
        }

        $this->back('views/back/modules/users/password_requests.php', array(
            'requests' => $all,
            'pending'  => $pending,
            'counts'   => array(
                'pending' => count($pending),
                'treated' => $treated,
                'refused' => $refused,
                'total'   => count($all),
            ),
        ));
    }

    /** UPDATE — nouveau mot de passe + demande marquée « Traitée ». */
    public function approve()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/password-requests');
        }
        $this->checkCsrf();

        $id = $this->post('id');
        $password = isset($_POST['password']) ? (string) $_POST['password'] : '';
        $confirm = isset($_POST['password_confirm']) ? (string) $_POST['password_confirm'] : '';
        $note = $this->post('note');

        $errors = array();
        if ($id === '') {
            $errors[] = 'Demande introuvable.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($errors) {
            set_flash(implode(' ', $errors), 'error');
            redirect('admin/password-requests');
        }

        $admin = current_user();
        $request = PasswordResetModel::approve($id, $password, $admin ? $admin['id'] : 0, $note);
        if (!$request) {
            set_flash('Réinitialisation impossible : demande déjà traitée ou compte supprimé.', 'error');
            redirect('admin/password-requests');
        }

        Mailer::send(
            $request['email'],
            'SmartPark — mot de passe réinitialisé',
            'Bonjour ' . $request['name'] . ', votre mot de passe a été réinitialisé par un administrateur. '
            . 'Connectez-vous avec le nouveau mot de passe communiqué par l’équipe.'
        );

        set_flash(
            'Mot de passe réinitialisé pour ' . $request['name'] . ' (' . $request['email'] . '). '
            . 'Nouveau mot de passe à communiquer : ' . $password,
            'success'
        );
        redirect('admin/password-requests');
    }

    /** UPDATE — refus d'une demande. */
    public function reject()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/password-requests');
        }
        $this->checkCsrf();

        $id = $this->post('id');
        $note = $this->post('note');
        $admin = current_user();
        $request = PasswordResetModel::reject($id, $admin ? $admin['id'] : 0, $note);

        if (!$request) {
            set_flash('Demande introuvable ou déjà traitée.', 'error');
        } else {
            set_flash('Demande refusée pour ' . $request['name'] . '.', 'success');
        }
        redirect('admin/password-requests');
    }
}
