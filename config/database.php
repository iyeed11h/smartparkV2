<?php
/**
 * config/database.php — connexion PDO / MySQL (XAMPP).
 *
 * Si MySQL n'est pas démarré, db() renvoie false et le modèle utilise
 * automatiquement le fichier storage/users.json (mode démo sans serveur SQL).
 * Cf. README.md, section « Mode démo / Mode base de données ».
 */

define('DB_HOST', getenv('SMARTPARK_DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('SMARTPARK_DB_NAME') ?: 'smartpark');
define('DB_USER', getenv('SMARTPARK_DB_USER') ?: 'root');
define('DB_PASS', getenv('SMARTPARK_DB_PASS') !== false ? getenv('SMARTPARK_DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');
define('DB_DSN', 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET);

define('STORAGE_DIR', dirname(__DIR__) . '/storage');

/**
 * Retourne l'objet PDO (ou false si MySQL est indisponible).
 */
function database_connection()
{
    static $pdo = null;
    static $tried = false;

    if ($tried) {
        return $pdo;
    }
    $tried = true;

    try {
        $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, array(
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ));
    } catch (PDOException $e) {
        $pdo = false;
        if (!is_dir(STORAGE_DIR)) {
            @mkdir(STORAGE_DIR, 0777, true);
        }
        @file_put_contents(STORAGE_DIR . '/db-error.log', date('c') . ' ' . $e->getMessage() . PHP_EOL, FILE_APPEND);
    }

    return $pdo;
}

function db()
{
    return database_connection();
}

function db_available()
{
    return db() !== false;
}
