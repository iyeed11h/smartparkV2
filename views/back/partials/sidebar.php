<?php $u = current_user(); ?>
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
      <a class="admin-link" href="<?= url('admin/users/create') ?>"><span class="nav-ico">＋</span> Nouvel utilisateur</a>
      <a class="admin-link" href="<?= url('admin/parkings') ?>"><span class="nav-ico">▦</span> Parkings & places</a>
      <a class="admin-link" href="<?= url('admin/families') ?>"><span class="nav-ico">♧</span> Familles (jointure)</a>
    </div>
    <div class="nav-group">
      <span class="nav-group-label">Démonstration</span>
      <a class="admin-link" href="<?= url('legacy/admin') ?>"><span class="nav-ico">▦</span> Ancien tableau de bord</a>
    </div>
    <div class="nav-group">
      <span class="nav-group-label">Espaces</span>
      <a class="admin-link" href="<?= url('') ?>"><span class="nav-ico">⌂</span> Retour au site</a>
      <a class="admin-link" href="<?= url('family') ?>"><span class="nav-ico">♧</span> Module famille</a>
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

