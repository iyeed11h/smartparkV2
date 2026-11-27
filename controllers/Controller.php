<?php
/**
 * controllers/Controller.php — contrôleur de base (MVC).
 */
class Controller
{
    /** Rend une vue dans un layout et renvoie le HTML. */
    protected function render($view, $data = array(), $layout = null)
    {
        $content = $this->capture($view, $data);
        if ($layout === null) {
            echo $content;
            return;
        }
        echo $this->capture($layout, array_merge($data, array('content' => $content)));
    }

    private function capture($file, $data)
    {
        extract($data, EXTR_SKIP);
        ob_start();
        include __DIR__ . '/../' . $file;
        return ob_get_clean();
    }

    protected function post($key, $default = '')
    {
        return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
    }

    protected function checkCsrf()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verify_csrf()) {
            http_response_code(403);
            echo 'Jeton CSRF invalide.';
            exit;
        }
    }

    protected function requireAdmin()
    {
        require_role(array('Admin'), 'admin/login');
    }

    protected function requireLogin()
    {
        if (!is_logged_in()) {
            set_flash('Connectez-vous pour accéder à cette page.', 'error');
            redirect('login');
        }
    }
}
