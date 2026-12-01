<?php
/**
 * config/routes.php — table des routes ?page= + fonctions partagées.
 * Clé = ?page= ; valeur = contrôleur + méthode + rôle requis (null = public).
 */

function smartpark_routes()
{
    return array(
        ''                    => array('FrontController', 'home',           null),
        'login'               => array('AuthController', 'loginForm',      null),
        'register'            => array('AuthController', 'registerForm',   null),
        'logout'              => array('AuthController', 'logout',         null),
        'forgot-password'     => array('FrontController', 'forgotPassword', null),
        'reset-password'      => array('FrontController', 'resetPassword', null),
        'profile'             => array('FrontController', 'profile',       array('Admin', 'Agent', 'Conducteur')),
        'user-space'          => array('FrontController', 'userSpace',     array('Admin', 'Agent', 'Conducteur')),

        /* Back office — Admin uniquement */
        'admin/login'         => array('AuthController', 'adminLoginForm', null),
        'admin'               => array('AdminController', 'dashboard',    array('Admin')),
        'admin/dashboard'     => array('AdminController', 'dashboard',    array('Admin')),
        'admin/users'         => array('UserController', 'index',        array('Admin')),
        'admin/users/create'  => array('UserController', 'form',         array('Admin')),
        'admin/users/edit'    => array('UserController', 'form',         array('Admin')),
        'admin/users/save'    => array('UserController', 'save',         array('Admin')),
        'admin/users/delete'  => array('UserController', 'delete',       array('Admin')),
        'admin/users/toggle'  => array('UserController', 'toggle',       array('Admin')),

        'recherche'           => array('ParkingController', 'search',       array('Admin', 'Agent', 'Conducteur')),
        'parking'             => array('ParkingController', 'show',         array('Admin', 'Agent', 'Conducteur')),
        /* CRUD Parking : front (propriétaire) + back office (Admin). */
        'parkings/manage'      => array('ParkingController', 'manage',      array('Admin', 'Agent', 'Conducteur')),
        'parkings/save'        => array('ParkingController', 'save',        array('Admin', 'Agent', 'Conducteur')),
        'parkings/delete'      => array('ParkingController', 'delete',      array('Admin', 'Agent', 'Conducteur')),
        'admin/parkings'       => array('ParkingController', 'adminManage', array('Admin')),

        'reservations'        => array('ReservationController', 'index',      array('Admin', 'Agent', 'Conducteur')),
        'paiement'            => array('ReservationController', 'payment',    array('Admin', 'Agent', 'Conducteur')),
        /* CRUD Réservation/Paiement : front (propriétaire) + back office (Admin). */
        'reservation/manage'      => array('ReservationController', 'manage',      array('Admin', 'Agent', 'Conducteur')),
        'reservation/save'        => array('ReservationController', 'save',        array('Admin', 'Agent', 'Conducteur')),
        'reservation/delete'      => array('ReservationController', 'delete',      array('Admin', 'Agent', 'Conducteur')),
        'admin/reservation'       => array('ReservationController', 'adminManage', array('Admin')),

        'services'            => array('ServicesController', 'index',        array('Admin', 'Agent', 'Conducteur')),
        /* CRUD Service : front (propriétaire) + back office (Admin). */
        'service/manage'      => array('ServicesController', 'manage',      array('Admin', 'Agent', 'Conducteur')),
        'service/save'        => array('ServicesController', 'save',        array('Admin', 'Agent', 'Conducteur')),
        'service/delete'      => array('ServicesController', 'delete',      array('Admin', 'Agent', 'Conducteur')),
        'admin/service'       => array('ServicesController', 'adminManage', array('Admin')),

        'abonnement'          => array('SubscriptionController', 'index',     array('Admin', 'Agent', 'Conducteur')),
        /* CRUD Abonnement : front (propriétaire) + back office (Admin). */
        'abonnements/manage'      => array('SubscriptionController', 'manage',      array('Admin', 'Agent', 'Conducteur')),
        'abonnements/save'        => array('SubscriptionController', 'save',        array('Admin', 'Agent', 'Conducteur')),
        'abonnements/delete'      => array('SubscriptionController', 'delete',      array('Admin', 'Agent', 'Conducteur')),
        'admin/abonnements'       => array('SubscriptionController', 'adminManage', array('Admin')),

        'vehicules'           => array('VehicleController', 'index',         array('Admin', 'Agent', 'Conducteur')),
        /* CRUD Véhicule : front (propriétaire) + back office (Admin). */
        'vehicule/manage'      => array('VehicleController', 'manage',      array('Admin', 'Agent', 'Conducteur')),
        'vehicule/save'        => array('VehicleController', 'save',        array('Admin', 'Agent', 'Conducteur')),
        'vehicule/delete'      => array('VehicleController', 'delete',      array('Admin', 'Agent', 'Conducteur')),
        'admin/vehicule'       => array('VehicleController', 'adminManage', array('Admin')),

        'avis'                => array('ComplaintController', 'index',        array('Admin', 'Agent', 'Conducteur')),
        /* CRUD Réclamation : front (propriétaire) + back office (Admin). */
        'reclamations/manage'      => array('ComplaintController', 'manage',      array('Admin', 'Agent', 'Conducteur')),
        'reclamations/save'        => array('ComplaintController', 'save',        array('Admin', 'Agent', 'Conducteur')),
        'reclamations/delete'      => array('ComplaintController', 'delete',      array('Admin', 'Agent', 'Conducteur')),
        'admin/reclamations'       => array('ComplaintController', 'adminManage', array('Admin')),

        /* Ancienne version statique (démo), servie par FrontController::legacy() */
        'legacy/index'        => array('FrontController', 'legacy', null),
        'legacy/login'        => array('FrontController', 'legacy', null),
        'legacy/recherche'    => array('FrontController', 'legacy', null),
        'legacy/parking'      => array('FrontController', 'legacy', null),
        'legacy/reservations' => array('FrontController', 'legacy', null),
        'legacy/paiement'     => array('FrontController', 'legacy', null),
        'legacy/vehicules'    => array('FrontController', 'legacy', null),
        'legacy/services'     => array('FrontController', 'legacy', null),
        'legacy/abonnement'   => array('FrontController', 'legacy', null),
        'legacy/avis'         => array('FrontController', 'legacy', null),
        'legacy/admin'        => array('FrontController', 'legacy', array('Admin')),
        'legacy/users'        => array('FrontController', 'legacy', array('Admin')),
    );
}

function route_definition($key)
{
    $routes = smartpark_routes();
    return isset($routes[$key]) ? $routes[$key] : null;
}

/* ------------------------------------------------------------------ */
/* Helpers globaux (url, e, sessions, CSRF, rôles,flash)                */
/* ------------------------------------------------------------------ */

function url($path = '')
{
    $base = defined('BASE_PATH') ? BASE_PATH : '';
    $path = ltrim((string) $path, '/');

    if ($path === '') {
        return $base . '/';
    }
    if ($path[0] === '?' || $path[0] === '#') {
        return $base . '/' . $path;
    }
    if (preg_match('/\.(php|html|css|js|png|jpe?g|gif|svg|ico)(\?|$)/i', $path)) {
        return $base . '/' . $path;
    }

    $parts = explode('&', $path, 2);
    $route = str_replace('%2F', '/', rawurlencode($parts[0]));
    $query = 'page=' . $route;
    if (isset($parts[1])) {
        $query .= '&' . $parts[1];
    }
    return $base . '/?' . $query;
}

function redirect($path = '')
{
    header('Location: ' . url($path));
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Attributs HTML5 de validation d'un champ de module, à partir de ses métadonnées.
 * Une seule définition (dans les *RecordModel) alimente le HTML et le JavaScript.
 */
function module_field_attributes($field)
{
    $attrs = array();
    foreach (array('minlength', 'maxlength', 'min', 'max') as $key) {
        if (isset($field[$key]) && $field[$key] !== '') {
            $attrs[$key] = $field[$key];
        }
    }
    if (!empty($field['pattern'])) {
        $attrs['pattern'] = $field['pattern'];
        if (!empty($field['pattern_hint'])) {
            $attrs['title'] = $field['pattern_hint'];
        }
    }
    if (!empty($field['future'])) {
        $attrs['data-future'] = '1';
    }
    $html = '';
    foreach ($attrs as $key => $value) {
        $html .= ' ' . $key . '="' . e($value) . '"';
    }
    return $html;
}

function t($key, $default = null)
{
    global $SMARTPARK_LANG;
    if (!is_array($SMARTPARK_LANG)) {
        $SMARTPARK_LANG = require __DIR__ . '/lang/fr.php';
    }
    if (isset($SMARTPARK_LANG[$key])) {
        return $SMARTPARK_LANG[$key];
    }
    return $default === null ? $key : $default;
}

function set_flash($message, $type = 'info')
{
    $_SESSION['flash'] = array('message' => $message, 'type' => $type);
}

function take_flash()
{
    $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf()
{
    $sent = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    return is_string($sent) && hash_equals(csrf_token(), $sent);
}

function current_user()
{
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function is_logged_in()
{
    return current_user() !== null;
}

function has_role($roles)
{
    $user = current_user();
    if (!$user) {
        return false;
    }
    if (is_string($roles)) {
        $roles = array($roles);
    }
    return in_array($user['role'], $roles, true);
}

function permissions_matrix()
{
    return array(
        'Admin'      => array('view', 'create', 'edit', 'delete', 'changeRole', 'toggleStatus', 'resetPassword', 'accessAdmin'),
        'Agent'      => array('view'),
        'Conducteur' => array('view'),
    );
}

function can($action)
{
    $user = current_user();
    if (!$user) {
        return false;
    }
    $matrix = permissions_matrix();
    return isset($matrix[$user['role']]) && in_array($action, $matrix[$user['role']], true);
}

function require_role($roles, $login_page = 'login')
{
    if (!has_role($roles)) {
        set_flash(t('access_denied', 'Accès refusé.'), 'error');
        redirect($login_page);
    }
}

function public_user($user)
{
    if (!$user) {
        return null;
    }
    return array(
        'id'      => (string) $user['id'],
        'name'    => $user['name'],
        'email'   => $user['email'],
        'role'    => $user['role'],
        'status'  => $user['status'],
        'created' => isset($user['created']) ? $user['created'] : '',
    );
}

function flash_html()
{
    $flash = take_flash();
    if (!$flash) {
        return '';
    }
    $tone = $flash['type'] === 'error' ? 'error' : 'success';
    return '<div class="alert alert-' . e($tone) . '">' . e($flash['message']) . '</div>';
}

function old($key, $default = '')
{
    return isset($_POST[$key]) ? e($_POST[$key]) : e($default);
}
