<?php
/**
 * index.php — front controller unique.
 * Tout passe par ?page=clé. Voir config/routes.php.
 */
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE_PATH', $basePath === '/' ? '' : $basePath);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Africa/Tunis');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/routes.php';
require_once __DIR__ . '/config/Mailer.php';

/* Langue : ?lang=fr|en|ar */
$lang = 'fr';
if (isset($_GET['lang'])) {
    $lang = preg_replace('/[^a-z]/', '', strtolower($_GET['lang']));
} elseif (isset($_SESSION['lang'])) {
    $lang = $_SESSION['lang'];
}
if (!in_array($lang, array('fr', 'en', 'ar'), true)) {
    $lang = 'fr';
}
$_SESSION['lang'] = $lang;
$SMARTPARK_LANG = require __DIR__ . '/config/lang/' . $lang . '.php';

require_once __DIR__ . '/mvc/controllers/Controller.php';
require_once __DIR__ . '/mvc/controllers/FrontController.php';
require_once __DIR__ . '/mvc/controllers/AuthController.php';
require_once __DIR__ . '/mvc/controllers/AdminController.php';
require_once __DIR__ . '/mvc/controllers/UserController.php';
require_once __DIR__ . '/mvc/controllers/PasswordResetController.php';
require_once __DIR__ . '/mvc/controllers/AssistantController.php';
require_once __DIR__ . '/mvc/controllers/ParkingController.php';
require_once __DIR__ . '/mvc/controllers/ParkingTicketController.php';
require_once __DIR__ . '/mvc/controllers/ReservationController.php';
require_once __DIR__ . '/mvc/controllers/RemboursementController.php';
require_once __DIR__ . '/mvc/controllers/ServicesController.php';
require_once __DIR__ . '/mvc/controllers/ServiceReservationController.php';
require_once __DIR__ . '/mvc/controllers/SubscriptionController.php';
require_once __DIR__ . '/mvc/controllers/SubscriptionLogController.php';
require_once __DIR__ . '/mvc/controllers/VehicleController.php';
require_once __DIR__ . '/mvc/controllers/VehicleDocumentController.php';
require_once __DIR__ . '/mvc/controllers/ComplaintController.php';
require_once __DIR__ . '/mvc/controllers/TicketController.php';
require_once __DIR__ . '/mvc/controllers/AgentController.php';
require_once __DIR__ . '/mvc/controllers/NotificationController.php';
require_once __DIR__ . '/mvc/controllers/AnalyticsController.php';

$page = isset($_GET['page']) ? trim((string) $_GET['page'], '/') : '';
$definition = route_definition($page);

if (!$definition) {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="fr"><meta charset="utf-8"><title>404 — SmartPark</title>'
        . '<body style="font-family:system-ui;background:#0b1220;color:#e7edf7;display:grid;place-items:center;min-height:100vh">'
        . '<div><h1>404</h1><p>Cette page n’existe pas.</p><a style="color:#38e8d0" href="' . e(url('')) . '">Retour à l’accueil</a></div></body></html>';
    exit;
}

list($class, $method, $roles) = $definition;

/* Contrôle d'accès centralisé : le front ne voit jamais le back office. */
if ($roles && !has_role($roles)) {
    set_flash(t('access_denied'), 'error');
    redirect($page === 'admin/login' ? 'login' : ($roles === array('Admin') ? 'admin/login' : 'login'));
}

$controller = new $class();

/* Les formulaires POST utilisent la même URL que leur page GET. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postActions = array(
        'login'       => 'login',
        'register'    => 'register',
        'admin/login' => 'adminLogin',
    );
    if (isset($postActions[$page])) {
        $action = $postActions[$page];
        $controller->$action();
        exit;
    }
}

$controller->$method();
