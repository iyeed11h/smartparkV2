<?php
/**
 * config/Mailer.php — envoi « simulé » de mail (log) ou SMTP à brancher.
 * La configuration vient de mail.local.php (sinon mail.example.php).
 */
class Mailer
{
    public static function config()
    {
        static $config = null;
        if ($config === null) {
            $local = __DIR__ . '/mail.local.php';
            $file = is_file($local) ? $local : __DIR__ . '/mail.example.php';
            $config = require $file;
        }
        return $config;
    }

    public static function send($to, $subject, $body)
    {
        $config = self::config();

        if (!is_dir(STORAGE_DIR)) {
            @mkdir(STORAGE_DIR, 0777, true);
        }

        $from = isset($config['from']) ? $config['from'] : 'no-reply@smartpark.tn';
        if (isset($config['driver']) && $config['driver'] === 'log') {
            $line = date('c') . ' | ' . $from . ' -> ' . $to . ' | ' . $subject
                . ' | ' . str_replace("\n", ' ', $body) . PHP_EOL;
            return @file_put_contents(STORAGE_DIR . '/mail.log', $line, FILE_APPEND) !== false;
        }

        /* Point d'extension SMTP : voir config/mail.example.php. */
        $line = date('c') . ' | SMTP(non configuré) -> ' . $to . ' | ' . $subject . PHP_EOL;
        return @file_put_contents(STORAGE_DIR . '/mail.log', $line, FILE_APPEND) !== false;
    }
}
