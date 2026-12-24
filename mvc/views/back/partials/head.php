<?php $title = isset($title) ? $title : 'Administration — SmartPark'; ?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0b1220">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($title) ?></title>
  <script src="<?= url('assets/back/js/theme-init.js') ?>"></script>
  <link rel="stylesheet" href="<?= url('assets/back/css/vendor/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/front/css/style.css') ?>?v=11">
  <link rel="stylesheet" href="<?= url('assets/front/css/auth.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/front/css/notifications.css') ?>?v=1">
  <link rel="stylesheet" href="<?= url('assets/back/css/style.css') ?>?v=3">
  <link rel="stylesheet" href="<?= url('assets/back/css/labtrack.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/back/css/premium.css') ?>?v=3">
</head>
