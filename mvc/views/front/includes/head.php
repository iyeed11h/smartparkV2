<?php
/* En-tête HTML commun : métadonnées, feuilles de style et titre. */
$title = isset($title) ? $title : 'SmartPark';
?>
<!DOCTYPE html>
<html lang="<?= e($_SESSION['lang'] ?? 'fr') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>
  <meta name="description" content="SmartPark — trouvez, réservez et payez votre place de parking à Tunis.">
  <meta name="theme-color" content="#070b14">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

  <!-- Aucun flash : le theme est pose avant le chargement des feuilles de style.
       Meme preference que le back office (localStorage['smartpark:theme']). -->
  <script src="<?= url('assets/front/js/theme-init.js') ?>"></script>

  <!-- Base commune, puis design du front office. -->
  <link rel="stylesheet" href="<?= url('assets/front/css/style.css') ?>?v=11">
  <link rel="stylesheet" href="<?= url('assets/front/css/app.css') ?>?v=10">
  <link rel="stylesheet" href="<?= url('assets/front/css/theme.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/front/css/nav-services.css') ?>?v=9">
  <link rel="stylesheet" href="<?= url('assets/front/css/scene3d.css') ?>?v=1">
  <link rel="stylesheet" href="<?= url('assets/front/css/assistant.css') ?>?v=1">
  <link rel="stylesheet" href="<?= url('assets/front/css/tickets.css') ?>?v=1">
  <link rel="stylesheet" href="<?= url('assets/front/css/notifications.css') ?>?v=1">

  <!-- Feuilles de style supplémentaires demandées par certaines pages. -->
  <?php foreach ((array) (isset($extra_css) ? $extra_css : array()) as $css): ?>
    <link rel="stylesheet" href="<?= url($css) ?>">
  <?php endforeach; ?>

  <!-- Sans JavaScript, le contenu animé reste visible. -->
  <noscript><style>.reveal{opacity:1 !important;transform:none !important}</style></noscript>
</head>
