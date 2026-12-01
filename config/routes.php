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

        /* Module famille */
        'family'              => array('FamilyController', 'index',        array('Admin', 'Agent', 'Conducteur')),
        'family/view'         => array('FamilyController', 'view',         array('Admin', 'Agent', 'Conducteur')),
        'family/create'       => array('FamilyController', 'create',       array('Admin', 'Agent', 'Conducteur')),
        'family/save'         => array('FamilyController', 'save',         array('Admin', 'Agent', 'Conducteur')),
        'family/delete'       => array('FamilyController', 'delete',       array('Admin', 'Agent', 'Conducteur')),
        'family/member/add'   => array('FamilyController', 'addMember',    array('Admin', 'Agent', 'Conducteur')),
        'family/public'       => array('FamilyController', 'publicCard',   null),

        /* Module parking — front office */
        'parkings'                  => array('ParkingController', 'index',        null),
        'parking/view'              => array('ParkingController', 'view',         null),
        'parking/book'              => array('ParkingController', 'book',         array('Admin', 'Agent', 'Conducteur')),
        'reservations'              => array('ParkingController', 'reservations', array('Admin', 'Agent', 'Conducteur')),
        'reservation/cancel'        => array('ParkingController', 'cancel',       array('Admin', 'Agent', 'Conducteur')),

        /* Back office — parkings et places (Admin uniquement) */
        'admin/parkings'             => array('AdminParkingController', 'index',      array('Admin')),
        'admin/parkings/create'      => array('AdminParkingController', 'form',       array('Admin')),
        'admin/parkings/edit'        => array('AdminParkingController', 'form',       array('Admin')),
        'admin/parkings/save'        => array('AdminParkingController', 'save',       array('Admin')),
        'admin/parkings/delete'      => array('AdminParkingController', 'delete',     array('Admin')),
        'admin/parking-spots'        => array('AdminParkingController', 'spots',      array('Admin')),
        'admin/parking-spots/create' => array('AdminParkingController', 'spotForm',   array('Admin')),
        'admin/parking-spots/edit'   => array('AdminParkingController', 'spotForm',   array('Admin')),
        'admin/parking-spots/save'   => array('AdminParkingController', 'saveSpot',   array('Admin')),
        'admin/parking-spots/delete' => array('AdminParkingController', 'deleteSpot', array('Admin')),
        /* Back office — Admin uniquement */
        'admin/login'         => array('AuthController', 'adminLoginForm', null),
        'admin'               => array('AdminController', 'dashboard',    array('Admin')),
        'admin/dashboard'     => array('AdminController', 'dashboard',    array('Admin')),
        'admin/users'         => array('AdminController', 'users',        array('Admin')),
        'admin/families'      => array('AdminController', 'families',     array('Admin')),
        'admin/users/create'  => array('AdminController', 'userForm',     array('Admin')),
        'admin/users/edit'    => array('AdminController', 'userForm',     array('Admin')),
        'admin/users/save'    => array('AdminController', 'saveUser',     array('Admin')),
        'admin/users/delete'  => array('AdminController', 'deleteUser',   array('Admin')),
        'admin/users/toggle'  => array('AdminController', 'toggleUser',   array('Admin')),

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
        'Agent'      => array('view', 'family'),
        'Conducteur' => array('view', 'family'),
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

