<?php
/**
 * config/mail.local.php — configuration locale (ne pas committer de secret).
 * Laisse 'driver' => 'log' pour la démo : les mails sont écrits dans storage/mail.log.
 */
return array(
    'driver'    => 'log',
    'from'      => 'no-reply@smartpark.tn',
    'from_name' => 'SmartPark',
    'smtp'      => array(
        'host' => 'smtp.example.com',
        'port' => 587,
        'user' => '',
        'pass' => '',
        'tls'  => true,
    ),
);
