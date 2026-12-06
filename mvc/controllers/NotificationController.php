<?php
/**
 * controllers/NotificationController.php — centre de notifications SmartPark.
 *
 * Page complète (front / back office) + flux JSON utilisé par la cloche
 * (alimentation, marquage lu et « tout marquer lu »).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/NotificationModel.php';

class NotificationController extends Controller
{
    /** ?page=notifications — centre de notifications de l'utilisateur connecté. */
    public function index()
    {
        $this->requireLogin();
        $user = current_user();
        $uid  = (int) $user['id'];
        $role = (string) $user['role'];

        $items = NotificationModel::forUser($uid, $role, 60);
        $stats = NotificationModel::stats($uid, $role);

        $this->render('views/front/pages/notifications.php', array(
            'title' => 'Centre de notifications — SmartPark',
            'items' => $items,
            'stats' => $stats,
            'user'  => $user,
        ), 'views/front/layout.php');
    }

    /** ?page=notifications/feed — 25 dernières notifications en JSON. */
    public function feed()
    {
        $this->requireLogin();
        $user = current_user();
        $uid  = (int) $user['id'];
        $role = (string) $user['role'];

        $items = array();
        foreach (NotificationModel::forUser($uid, $role, 25) as $row) {
            $meta = NotificationModel::typeMeta($row['type']);
            $items[] = array(
                'id'         => (int) $row['id'],
                'title'      => (string) $row['title'],
                'body'       => (string) $row['body'],
                'type'       => (string) $row['type'],
                'tone'       => (string) $meta['tone'],
                'icon'       => (string) $meta['icon'],
                'link'       => (string) $row['link'],
                'read'       => $row['read_at'] !== '',
                'ago'        => NotificationModel::ago($row['created_at']),
                'created_at' => (string) $row['created_at'],
            );
        }

        $this->json(array(
            'ok'     => true,
            'unread' => NotificationModel::unreadCount($uid, $role),
            'items'  => $items,
        ));
    }

    /** ?page=notifications/read — marque une notification comme lue (POST JSON). */
    public function read()
    {
        $this->requireLogin();
        if (!$this->isPost()) {
            $this->json(array('ok' => false, 'message' => 'Méthode non autorisée.'), 405);
        }
        if (!verify_csrf()) {
            $this->json(array('ok' => false, 'message' => 'Jeton CSRF invalide.'), 403);
        }

        $user = current_user();
        $uid  = (int) $user['id'];
        $role = (string) $user['role'];
        $id   = (int) $this->post('id', '0');

        if ($id <= 0) {
            $this->json(array('ok' => false, 'unread' => NotificationModel::unreadCount($uid, $role), 'message' => 'Notification introuvable.'), 422);
        }
        if (!NotificationModel::markRead($id, $uid, $role)) {
            $this->json(array('ok' => false, 'unread' => NotificationModel::unreadCount($uid, $role), 'message' => 'Notification introuvable.'), 404);
        }

        $this->json(array(
            'ok'      => true,
            'unread'  => NotificationModel::unreadCount($uid, $role),
            'message' => 'Notification marquée comme lue.',
        ));
    }

    /** ?page=notifications/read-all — marque toutes les notifications comme lues. */
    public function readAll()
    {
        $this->requireLogin();
        if (!$this->isPost()) {
            $this->json(array('ok' => false, 'message' => 'Méthode non autorisée.'), 405);
        }
        if (!verify_csrf()) {
            $this->json(array('ok' => false, 'message' => 'Jeton CSRF invalide.'), 403);
        }

        $user   = current_user();
        $uid    = (int) $user['id'];
        $role   = (string) $user['role'];
        $marked = NotificationModel::markAllRead($uid, $role);

        $this->json(array(
            'ok'      => true,
            'unread'  => 0,
            'message' => $marked > 0
                ? 'Toutes les notifications ont été marquées comme lues.'
                : 'Aucune notification non lue.',
            'marked'  => (int) $marked,
        ));
    }

    private function isPost()
    {
        return isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /** Réponse JSON puis arrêt immédiat (aucun HTML de layout parasite). */
    private function json($payload, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
