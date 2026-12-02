<?php
/**
 * controllers/AssistantController.php — endpoint JSON du chatbot SmartPark.
 *
 * POST uniquement, protégé par CSRF et limité à 25 messages par 5 minutes.
 * Aucun rendu HTML : la réponse est toujours un objet JSON.
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/AssistantModel.php';

class AssistantController extends Controller
{
    /** POST ?page=assistant — répond en JSON. */
    public function chat()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            $this->json(array('error' => 'Méthode non autorisée. Utilisez POST.'), 405);
        }

        $data = $this->payload();

        /* verify_csrf() lit $_POST['csrf_token'] : on y place le jeton du widget. */
        $token = '';
        if (isset($data['_token'])) {
            $token = $data['_token'];
        } elseif (isset($_POST['_token'])) {
            $token = $_POST['_token'];
        } elseif (isset($_POST['csrf_token'])) {
            $token = $_POST['csrf_token'];
        }
        $_POST['csrf_token'] = is_string($token) ? $token : '';

        if (!verify_csrf()) {
            $this->json(array(
                'error' => 'Session expirée ou jeton invalide. Rechargez la page puis réessayez.',
            ), 403);
        }

        $message = '';
        if (isset($data['message'])) {
            $message = $data['message'];
        } elseif (isset($_POST['message'])) {
            $message = $_POST['message'];
        }
        $message = is_string($message) ? trim($message) : '';
        $length  = mb_strlen($message, 'UTF-8');

        if ($length < 1 || $length > 600) {
            $this->json(array(
                'error' => 'Le message doit contenir entre 1 et 600 caractères.',
            ), 422);
        }

        /* Limite simple en session : 25 messages sur 5 minutes. */
        $now        = time();
        $window     = 300;
        $limit      = 25;
        $timestamps = isset($_SESSION['assistant_rate']) && is_array($_SESSION['assistant_rate'])
            ? $_SESSION['assistant_rate']
            : array();
        $recent = array();
        foreach ($timestamps as $timestamp) {
            $timestamp = (int) $timestamp;
            if ($now - $timestamp < $window) {
                $recent[] = $timestamp;
            }
        }

        if (count($recent) >= $limit) {
            $retry = max(1, $window - ($now - min($recent)));
            header('Retry-After: ' . $retry);
            $this->json(array(
                'error' => 'Trop de messages envoyés. Patientez quelques minutes avant de réessayer.',
            ), 429);
        }

        $recent[] = $now;
        $_SESSION['assistant_rate'] = $recent;

        $result = AssistantModel::reply($message);

        $source = isset($result['source']) && $result['source'] === 'api' ? 'api' : 'local';
        $suggestions = isset($result['suggestions']) && is_array($result['suggestions'])
            ? array_values(array_slice($result['suggestions'], 0, 3))
            : array();

        $this->json(array(
            'reply'       => isset($result['reply']) ? (string) $result['reply'] : '',
            'source'      => $source,
            'suggestions' => $suggestions,
        ), 200);
    }

    /** Lit le corps JSON (ou un tableau vide). */
    private function payload()
    {
        $raw = file_get_contents('php://input');
        if (!is_string($raw) || trim($raw) === '') {
            return array();
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : array();
    }

    /** Envoie un objet JSON et termine la requête. */
    private function json($payload, $status)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
