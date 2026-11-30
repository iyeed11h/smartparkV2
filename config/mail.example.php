<?php
/**
 * config/mail.example.php — modèle de configuration des e-mails.
 * Copier vers mail.local.php et adapter pour un vrai SMTP.
 */
return array(
    'driver'   => 'log',          // 'log' = fichier storage/mail.log, 'smtp' = à brancher
    'from'     => 'no-reply@smartpark.tn',
    'from_name'=> 'SmartPark',
    'smtp'     => array(
        'host' => 'smtp.example.com',
        'port' => 587,
        'user' => '',
        'pass' => '',
        'tls'  => true,
    ),
);
