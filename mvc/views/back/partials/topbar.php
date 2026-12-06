<?php
require_once __DIR__ . '/../../../models/NotificationModel.php';
$u = current_user();
$pageKey = isset($_GET['page']) ? (string) $_GET['page'] : 'admin';
$labels = array(
    'admin'              => 'Vue d’ensemble',
    'admin/dashboard'    => 'Vue d’ensemble',
    'admin/analytics'    => 'Analytique',
    'admin/users'        => 'Utilisateurs',
    'admin/users/create' => 'Nouvel utilisateur',
    'admin/users/edit'   => 'Modifier un utilisateur',
    'admin/password-requests' => 'Demandes de mot de passe',
    'admin/parkings'     => 'Parking',
    'admin/reservation'  => 'Réservations / Paiement',
    'admin/service'      => 'Services',
    'admin/abonnements'  => 'Abonnements',
    'admin/vehicule'     => 'Véhicules',
    'admin/reclamations' => 'Avis / Réclamations',
    'agent'              => 'Console Agent',
    'notifications'      => 'Notifications',
);
$current = isset($labels[$pageKey]) ? $labels[$pageKey] : 'Administration';
$initial = $u ? strtoupper(substr($u['name'], 0, 1)) : 'A';
?>
<header class="topbar">
  <div class="topbar-left">
    <button class="icon-btn menu-toggle" id="menu-toggle" type="button" aria-label="Ouvrir le menu">☰</button>
    <div class="breadcrumb">
      <a href="<?= url('') ?>">SmartPark</a><span>/</span>
      <a href="<?= url('admin') ?>">Administration</a><span>/</span>
      <b><?= e($current) ?></b>
    </div>
  </div>
  <div class="topbar-right">
    <span class="topbar-date"><?= e(date('d/m/Y')) ?></span>
    <?php include __DIR__ . '/notifications_bell.php'; ?>
    <button class="icon-btn" id="theme-toggle" type="button" title="Changer de thème" aria-label="Changer de thème">🌗</button>
    <div class="user-chip">
      <span class="avatar user-avatar"><?= e($initial) ?></span>
      <span class="user-meta"><b><?= e($u ? $u['name'] : 'Admin') ?></b><small><?= e($u ? $u['role'] : '') ?></small></span>
    </div>
    <a class="icon-btn danger-hover" href="<?= url('logout') ?>" title="Déconnexion" aria-label="Déconnexion">↪</a>
  </div>
</header>
