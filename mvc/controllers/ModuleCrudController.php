<?php
/**
 * controllers/ModuleCrudController.php — actions CRUD partagées par les modules.
 * Validation PHP + CSRF + contrôle de propriété + règles métiers déléguées au modèle.
 */
require_once __DIR__ . '/Controller.php';

abstract class ModuleCrudController extends Controller
{
    /**
     * Le contexte back office est déterminé par la route ET le rôle,
     * jamais par un champ POST que le client pourrait falsifier.
     */
    private function isAdminContext()
    {
        if (!has_role(array('Admin'))) {
            return false;
        }
        $page = isset($_GET['page']) ? (string) $_GET['page'] : '';
        if (strpos($page, 'admin/') === 0) {
            return true;
        }
        /* Les formulaires du back office ajoutent ce champ : il évite de
           retomber sur le front après un save/delete lancé depuis l'admin.
           Le rôle est vérifié ; un conducteur ne peut donc pas le falsifier. */
        return $this->post('admin_context') === '1';
    }

    protected static $model = '';
    protected static $label = 'Élément';
    protected static $baseRoute = '';
    protected static $frontView = '';
    protected static $backView = '';
    protected static $ruleTexts = array();
    /** Message affiché lorsqu'une règle métier bloque la suppression. */
    protected static $deleteDeniedMessage = 'Suppression refusée par une règle métier.';

    protected function crudData($extra = array())
    {
        $class = static::$model;
        $base = static::$baseRoute;
        $u = current_user();
        $records = has_role(array('Admin'))
            ? $class::allWithOwner()
            : $class::forUserWithOwner($u ? $u['id'] : 0);
        return array_merge(array(
            'title'     => 'Gestion des ' . static::$label,
            'label'     => static::$label,
            'records'   => $records,
            'fields'    => $class::fields(),
            'stats'     => $class::stats(),
            'errors'    => array(),
            'values'    => array(),
            'edit'      => null,
            'rules'     => static::$ruleTexts,
            'manageUrl' => url($base . '/manage'),
            'saveUrl'   => url($base . '/save'),
            'deleteUrl' => url($base . '/delete'),
            'adminUrl'  => url('admin/' . $base),
        ), $extra);
    }

    /** L'utilisateur ne modifie que ses propres données (sauf Admin). */
    protected function owned($id)
    {
        $class = static::$model;
        $record = $class::find($id);
        if (!$record) {
            set_flash('Enregistrement introuvable.', 'error');
            redirect(static::$baseRoute . '/manage');
        }
        $u = current_user();
        if ((string) $record['user_id'] !== (string) $u['id'] && !has_role(array('Admin'))) {
            set_flash('Accès refusé : cet enregistrement appartient à un autre compte.', 'error');
            redirect(static::$baseRoute . '/manage');
        }
        return $record;
    }

    /** Formulaire front (création ou édition avec ?id=). */
    public function manage()
    {
        $this->requireLogin();
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $edit = $id !== '' ? $this->owned($id) : null;
        $this->render(static::$frontView, $this->crudData(array(
            'edit'   => $edit,
            'values' => $edit ? $edit : array(),
        )), 'views/front/layout.php');
    }

    /** Le même CRUD est disponible dans le back office (Admin). */
    public function adminManage()
    {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
        $edit = $id !== '' ? $this->owned($id) : null;
        $this->render(static::$backView, $this->crudData(array(
            'edit'   => $edit,
            'values' => $edit ? $edit : array(),
        )), 'views/back/layout.php');
    }

    /** Création / mise à jour, avec validation serveur et CSRF. */
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(static::$baseRoute . '/manage');
        }
        $this->requireLogin();
        $this->checkCsrf();
        $class = static::$model;
        $id = $this->post('id');
        if ($id !== '') {
            $this->owned($id);
        }
        $data = array();
        foreach ($class::fields() as $key => $label) {
            $data[$key] = $this->post($key);
        }
        $errors = $class::validate($data, $id);
        $adminContext = $this->isAdminContext();
        if ($errors) {
            $view = $adminContext ? static::$backView : static::$frontView;
            $layout = $adminContext ? 'views/back/layout.php' : 'views/front/layout.php';
            $this->render($view, $this->crudData(array(
                'errors' => $errors,
                'values' => $data,
                'edit'   => $id !== '' ? array_merge(array('id' => $id), $data) : null,
            )), $layout);
            return;
        }
        $record = $id !== '' ? $class::update($id, $data) : $class::create($data);
        set_flash($record ? 'Enregistrement réussi.' : 'Enregistrement impossible.', $record ? 'success' : 'error');
        redirect($adminContext ? 'admin/' . static::$baseRoute : static::$baseRoute . '/manage');
    }

    /** Suppression avec CSRF, droit de propriété et règle métier canDelete(). */
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(static::$baseRoute . '/manage');
        }
        $this->requireLogin();
        $this->checkCsrf();
        $class = static::$model;
        $id = $this->post('id');
        $this->owned($id);
        $adminContext = $this->isAdminContext();
        $record = $class::find($id);
        if ($record && !$class::canDelete($record)) {
            set_flash(static::$deleteDeniedMessage, 'error');
            redirect($adminContext ? 'admin/' . static::$baseRoute : static::$baseRoute . '/manage');
        }
        $removed = $class::remove($id);
        set_flash($removed ? 'Suppression réussie.' : 'Suppression impossible.', $removed ? 'success' : 'error');
        redirect($adminContext ? 'admin/' . static::$baseRoute : static::$baseRoute . '/manage');
    }
}
