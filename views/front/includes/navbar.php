<?php
/* Barre de navigation du front office.
   $u contient l'utilisateur connecté, ou null pour un visiteur. */
$u = current_user();
$pageKey = isset($_GET['page']) ? (string) $_GET['page'] : '';

$isAdmin  = has_role(array('Admin'));
$homeUrl  = url('');
$userName = $u ? $u['name'] : '';
$initial  = $u ? strtoupper(substr($u['name'], 0, 1)) : '';

// Ajoute la classe "active" si la page courante commence par cette clé.
function nav_active($key, $current)
{
    return strpos($current, $key) === 0 ? ' active' : '';
}
?>
<!-- Le theme est applique dans head.php ; ici seulement le bouton de bascule. -->

<header class="navbar front-nav">
  <div class="container nav-inner">
    <a class="logo" href="<?= $homeUrl ?>">
      <span class="logo-mark">P</span>
      <span><?= e(t('app_name')) ?><small>Intelligent parking</small></span>
    </a>

    <nav class="nav-links" id="front-nav-links">
      <a class="nav-link<?= $pageKey === '' ? ' active' : '' ?>" href="<?= $homeUrl ?>"><?= e(t('nav_home')) ?></a>
      <a class="nav-link" href="<?= $homeUrl ?>#cest-quoi">Découvrir</a>
      <a class="nav-link" href="<?= $homeUrl ?>#comment-ca-marche">Parcours</a>
      <?php if ($u): ?>
        <a class="nav-link<?= nav_active('user-space', $pageKey) ?>" href="<?= url('user-space') ?>">Mon espace</a>
        <a class="nav-link<?= nav_active('parkings', $pageKey) ?>" href="<?= url('parkings/manage') ?>">Mes parkings</a>
        <a class="nav-link<?= nav_active('reservation', $pageKey) ?>" href="<?= url('reservation/manage') ?>">Mes réservations</a>
        <a class="nav-link<?= nav_active('service', $pageKey) ?>" href="<?= url('service/manage') ?>">Mes services</a>
        <a class="nav-link<?= nav_active('abonnements', $pageKey) ?>" href="<?= url('abonnements/manage') ?>">Mes abonnements</a>
        <a class="nav-link<?= nav_active('vehicule', $pageKey) ?>" href="<?= url('vehicule/manage') ?>">Mes véhicules</a>
        <a class="nav-link<?= nav_active('reclamations', $pageKey) ?>" href="<?= url('reclamations/manage') ?>">Mes réclamations</a>
        <a class="nav-link<?= nav_active('profile', $pageKey) ?>" href="<?= url('profile') ?>">Mon profil</a>
        <a class="nav-link<?= nav_active('recherche', $pageKey) ?>" href="<?= url('recherche') ?>">Rechercher</a>
        <a class="nav-link<?= nav_active('reservations', $pageKey) ?>" href="<?= url('reservations') ?>">Réservations</a>
        <a class="nav-link<?= nav_active('paiement', $pageKey) ?>" href="<?= url('paiement') ?>">Paiement</a>
        <a class="nav-link<?= nav_active('services', $pageKey) ?>" href="<?= url('services') ?>">Services</a>
        <a class="nav-link<?= nav_active('abonnement', $pageKey) ?>" href="<?= url('abonnement') ?>">Abonnement</a>
        <a class="nav-link<?= nav_active('vehicules', $pageKey) ?>" href="<?= url('vehicules') ?>">Véhicules</a>
        <a class="nav-link<?= nav_active('avis', $pageKey) ?>" href="<?= url('avis') ?>">Avis</a>
      <?php endif; ?>
    </nav>

    <div class="nav-actions">
      <!-- Bascule de theme : Admin, Conducteur, Agent ou visiteur. -->
      <button class="icon-link theme-toggle" id="theme-toggle" type="button" title="Changer de thème" aria-label="Changer de thème">🌗</button>

      <!-- Le lien back office n'existe QUE pour le rôle Admin. -->
      <?php if ($isAdmin): ?>
        <a class="btn outline sm" href="<?= url('admin') ?>">⚙︎ <?= e(t('nav_backoffice')) ?></a>
      <?php endif; ?>

      <?php if ($u): ?>
        <span class="nav-user" title="<?= e($u['role']) ?>">
          <span class="avatar"><?= e($initial) ?></span>
          <span><b><?= e($userName) ?></b><small><?= e($u['role']) ?></small></span>
        </span>
        <a class="icon-link" href="<?= url('logout') ?>" title="<?= e(t('nav_logout')) ?>" aria-label="Déconnexion">↪</a>
      <?php else: ?>
        <a class="btn sm" href="<?= url('login') ?>"><?= e(t('nav_login')) ?></a>
        <a class="btn outline sm" href="<?= url('register') ?>">Inscription</a>
      <?php endif; ?>

      <!-- Menu déplié sur petit écran (géré par assets/front/js/script.js). -->
      <button class="nav-toggle" type="button" aria-label="Ouvrir le menu" aria-controls="front-nav-links" aria-expanded="false">☰</button>
    </div>
  </div>
</header>
