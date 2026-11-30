<?php
/**
 * controllers/FamilyController.php — module famille (front office).
 * Utilise FamilyModel et les vues views/front/family*.php + views/front/family/.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/FamilyModel.php';

class FamilyController extends Controller
{
    private function page($view, $data = array())
    {
        $data['title'] = isset($data['title']) ? $data['title'] : 'Familles — SmartPark';
        $this->render($view, $data, 'views/front/layout.php');
    }

    public function index()
    {
        $this->requireLogin();
        $this->page('views/front/family.php', array(
            'title'     => 'Mes familles — SmartPark',
            'families'  => FamilyModel::forUserWithOwner(current_user()['id']),
            'stats'     => FamilyModel::stats(),
            'error'     => '',
        ));
    }

    public function view()
    {
        $this->requireLogin();
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $family = FamilyModel::findWithOwner($id);
        if (!$family) {
            set_flash('Fiche famille introuvable.', 'error');
            redirect('family');
        }
        $this->page('views/front/family_view.php', array(
            'title'  => 'Fiche famille — SmartPark',
            'family' => $family,
        ));
    }

    public function publicCard()
    {
        $token = isset($_GET['token']) ? (string) $_GET['token'] : '';
        $family = FamilyModel::findByToken($token);
        $this->page('views/front/family_public_card.php', array(
            'title'  => 'Carte famille — SmartPark',
            'family' => $family,
            'token'  => $token,
        ));
    }

    public function create()
    {
        $this->requireLogin();
        $this->page('views/front/family.php', array(
            'title'    => 'Nouvelle famille — SmartPark',
            'families' => FamilyModel::forUserWithOwner(current_user()['id']),
            'stats'    => FamilyModel::stats(),
            'showForm' => true,
            'error'    => '',
        ));
    }

    /** Formulaire d'édition (U du CRUD front). */
    public function edit()
    {
        $this->requireLogin();
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $family = FamilyModel::findWithOwner($id);
        if (!$family) {
            set_flash('Fiche famille introuvable.', 'error');
            redirect('family');
        }
        if ((string) $family['owner_id'] !== (string) current_user()['id'] && !has_role(array('Admin'))) {
            set_flash('Accès refusé à cette fiche.', 'error');
            redirect('family');
        }
        $this->page('views/front/family.php', array(
            'title'    => 'Modifier la famille — SmartPark',
            'families' => FamilyModel::forUserWithOwner(current_user()['id']),
            'stats'    => FamilyModel::stats(),
            'showForm' => true,
            'editing'  => $family,
            'error'    => '',
        ));
    }

    /** Traitement de l'édition avec validation PHP et CSRF. */
    public function update()
    {
        $this->requireLogin();
        $this->checkCsrf();
        $id = isset($_POST['id']) ? (string) $_POST['id'] : '';
        $family = FamilyModel::find($id);
        if (!$family || ((string) $family['owner_id'] !== (string) current_user()['id'] && !has_role(array('Admin')))) {
            set_flash('Accès refusé à cette fiche.', 'error');
            redirect('family');
        }
        $email = trim($this->post('email'));
        if ($this->post('name') === '' || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            set_flash('Nom requis et e-mail invalide.', 'error');
            redirect('family/edit&id=' . rawurlencode($id));
        }
        $updated = FamilyModel::update($id, array(
            'name'    => $this->post('name'),
            'email'   => $email,
            'phone'   => $this->post('phone'),
            'address' => $this->post('address'),
        ));
        set_flash($updated ? 'Fiche famille mise à jour.' : 'Mise à jour impossible.', $updated ? 'success' : 'error');
        redirect($updated ? 'family/view&id=' . rawurlencode($id) : 'family/edit&id=' . rawurlencode($id));
    }

    public function save()
    {
        $this->requireLogin();
        $this->checkCsrf();

        $data = array(
            'name'    => $this->post('name'),
            'email'   => $this->post('email'),
            'phone'   => $this->post('phone'),
            'address' => $this->post('address'),
        );
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->page('views/front/family.php', array(
                'title'    => 'Nouvelle famille — SmartPark',
                'families' => FamilyModel::forUserWithOwner(current_user()['id']),
                'stats'    => FamilyModel::stats(),
                'showForm' => true,
                'error'    => 'Adresse e-mail invalide.',
            ));
            return;
        }
        if ($data['name'] === '') {
            $this->page('views/front/family.php', array(
                'title'    => 'Nouvelle famille — SmartPark',
                'families' => FamilyModel::forUserWithOwner(current_user()['id']),
                'stats'    => FamilyModel::stats(),
                'showForm' => true,
                'error'    => 'Le nom de la famille est requis.',
            ));
            return;
        }

        $family = FamilyModel::create($data);
        set_flash($family ? 'Famille créée.' : 'Création impossible.', $family ? 'success' : 'error');
        redirect($family ? 'family/view&id=' . rawurlencode($family['id']) : 'family');
    }

    public function addMember()
    {
        $this->requireLogin();
        $this->checkCsrf();
        $id = $this->post('family_id');
        $family = FamilyModel::find($id);
        if ($family && (string) $family['owner_id'] !== (string) current_user()['id'] && !has_role(array('Admin'))) {
            set_flash('Accès refusé à cette fiche.', 'error');
            redirect('family');
        }
        $updated = $family ? FamilyModel::addMember($id, array(
            'name'     => $this->post('name'),
            'relation' => $this->post('relation'),
            'birth'    => $this->post('birth'),
        )) : null;
        set_flash($updated ? 'Membre ajouté.' : 'Ajout impossible.', $updated ? 'success' : 'error');
        redirect('family/view&id=' . rawurlencode($id));
    }

    public function delete()
    {
        $this->requireLogin();
        $this->checkCsrf();
        $id = $this->post('id');
        $family = FamilyModel::find($id);
        if ($family && (string) $family['owner_id'] !== (string) current_user()['id'] && !has_role(array('Admin'))) {
            set_flash('Accès refusé à cette fiche.', 'error');
            redirect('family');
        }
        $removed = FamilyModel::remove($id);
        set_flash($removed ? 'Famille supprimée.' : 'Suppression impossible.', $removed ? 'success' : 'error');
        redirect('family');
    }
}
