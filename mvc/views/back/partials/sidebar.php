<?php
require_once __DIR__ . '/../../../models/NotificationModel.php';
require_once __DIR__ . '/../../../models/TicketModel.php';
require_once __DIR__ . '/../../../models/RemboursementRecordModel.php';
$u = current_user();
$pendingPwd = class_exists('PasswordResetModel') ? PasswordResetModel::pendingCount() : 0;
$unreadNotif = $u ? NotificationModel::unreadCount($u['id'], $u['role']) : 0;
$ticketStats = class_exists('TicketModel') ? TicketModel::stats() : array('parked' => 0);
$pendingRefunds = class_exists('RemboursementRecordModel') ? RemboursementRecordModel::pendingCount() : 0;
?>
<aside class="admin-sidebar" id="admin-sidebar">
  <a class="admin-brand" href="<?= url('admin') ?>">
    <span class="logo-mark">P</span>
    <span class="brand-text">SmartPark<small>Back office</small></span>
  </a>

  <nav id="admin-nav" class="side-nav">
    <div class="nav-group">
      <span class="nav-group-label">Pilotage</span>
      <a class="admin-link" href="<?= url('admin') ?>"><span class="nav-ico">◫</span> Vue d’ensemble</a>
      <a class="admin-link" href="<?= url('admin/users') ?>"><span class="nav-ico">♙</span> Utilisateurs</a>
      <a class="admin-link" href="<?= url('admin/password-requests') ?>">
        <span class="nav-ico">⚿</span> Demandes MDP
        <?php if ($pendingPwd > 0): ?><span class="nav-badge"><?= (int) $pendingPwd ?></span><?php endif; ?>
      </a>
      <a class="admin-link" href="<?= url('admin/users/create') ?>"><span class="nav-ico">＋</span> Nouvel utilisateur</a>
    </div>
    <div class="nav-group">
      <span class="nav-group-label">Temps réel</span>
      <a class="admin-link" href="<?= url('agent') ?>">
        <span class="nav-ico">🛡</span> Console Agent
        <?php if ((int) $ticketStats['parked'] > 0): ?><span class="nav-badge"><?= (int) $ticketStats['parked'] ?></span><?php endif; ?>
      </a>
      <a class="admin-link" href="<?= url('admin/analytics') ?>"><span class="nav-ico">◔</span> Analytique</a>
      <a class="admin-link" href="<?= url('notifications') ?>">
        <span class="nav-ico">🔔</span> Notifications
        <?php if ($unreadNotif > 0): ?><span class="nav-badge"><?= (int) $unreadNotif ?></span><?php endif; ?>
      </a>
    </div>
    <div class="nav-group">
      <span class="nav-group-label">Module Parking</span>
      <a class="admin-link" href="<?= url('admin/parkings') ?>"><span class="nav-ico">◈</span> Gestion des parkings</a>
      <a class="admin-link" href="<?= url('admin/parking-tickets') ?>"><span class="nav-ico">◆</span> Billets de parking</a>
    </div>
    <div class="nav-group">
      <span class="nav-group-label">Module Réservation / Paiement</span>
      <a class="admin-link" href="<?= url('admin/reservation') ?>"><span class="nav-ico">◈</span> Gestion des réservations</a>
      <a class="admin-link" href="<?= url('admin/remboursements') ?>">
        <span class="nav-ico">↩</span> Remboursements
        <?php if ($pendingRefunds > 0): ?><span class="nav-badge"><?= (int) $pendingRefunds ?></span><?php endif; ?>
      </a>
    </div>
    <div class="nav-group">
      <span class="nav-group-label">Module Service</span>
      <a class="admin-link" href="<?= url('admin/service') ?>"><span class="nav-ico">◈</span> Gestion des services</a>
      <a class="admin-link" href="<?= url('admin/service-reservations') ?>"><span class="nav-ico">◇</span> Réservations de services</a>
    </div>
    <div class="nav-group">
      <span class="nav-group-label">Module Abonnement</span>
      <a class="admin-link" href="<?= url('admin/abonnements') ?>"><span class="nav-ico">◈</span> Gestion des abonnements</a>
      <a class="admin-link" href="<?= url('admin/abonnement-logs') ?>"><span class="nav-ico">◆</span> Journal des abonnements</a>
    </div>
    <div class="nav-group">
      <span class="nav-group-label">Module Véhicule</span>
      <a class="admin-link" href="<?= url('admin/vehicule') ?>"><span class="nav-ico">◈</span> Gestion des véhicules</a>
      <a class="admin-link" href="<?= url('admin/vehicule-documents') ?>"><span class="nav-ico">◇</span> Documents véhicules</a>
    </div>
    <div class="nav-group">
      <span class="nav-group-label">Module Avis / Réclamations</span>
      <a class="admin-link" href="<?= url('admin/reclamations') ?>"><span class="nav-ico">◈</span> Gestion des réclamations</a>
    </div>
    <div class="nav-group">
      <span class="nav-group-label">Espaces</span>
      <a class="admin-link" href="<?= url('') ?>"><span class="nav-ico">⌂</span> Retour au site</a>
    </div>
  </nav>

  <div class="sidebar-foot">
    <div class="foot-card">
      <span class="foot-avatar"><?= e(strtoupper(substr($u['name'], 0, 1))) ?></span>
      <div><b><?= e($u['name']) ?></b><small><?= e($u['role']) ?></small></div>
    </div>
    <a class="btn outline sm full" href="<?= url('logout') ?>">Déconnexion</a>
  </div>
</aside>
