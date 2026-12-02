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

/* Liens du menu "Services" réservé aux utilisateurs connectés.
   Chaque entrée indique aussi les pages de gestion qui doivent la surligner. */
$serviceLinks = array(
    array(
        'url'   => 'recherche',
        'match' => array('recherche', 'parkings/manage'),
        'icon'  => '🔍',
        'label' => 'Rechercher',
        'desc'  => 'Trouver un parking disponible',
    ),
    array(
        'url'   => 'reservations',
        'match' => array('reservations', 'reservation/manage'),
        'icon'  => '📅',
        'label' => 'Réservations',
        'desc'  => 'Voir mes réservations',
    ),
    array(
        'url'   => 'paiement',
        'match' => array('paiement'),
        'icon'  => '💳',
        'label' => 'Paiement',
        'desc'  => 'Régler en ligne',
    ),
    array(
        'url'   => 'services',
        'match' => array('services', 'service/manage'),
        'icon'  => '🧼',
        'label' => 'Services',
        'desc'  => 'Prestations complémentaires',
    ),
    array(
        'url'   => 'abonnement',
        'match' => array('abonnement', 'abonnements/manage'),
        'icon'  => '🎫',
        'label' => 'Abonnement',
        'desc'  => 'Formules et tarifs',
    ),
    array(
        'url'   => 'vehicules',
        'match' => array('vehicules', 'vehicule/manage'),
        'icon'  => '🚗',
        'label' => 'Véhicules',
        'desc'  => 'Mes véhicules',
    ),
    array(
        'url'   => 'avis',
        'match' => array('avis', 'reclamations/manage'),
        'icon'  => '⭐',
        'label' => 'Avis',
        'desc'  => 'Avis et réclamations',
    ),
);

$servicesActive = false;
foreach ($serviceLinks as $serviceLink) {
    if (in_array($pageKey, $serviceLink['match'], true)) {
        $servicesActive = true;
        break;
    }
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
        <div class="nav-dropdown">
          <button type="button" class="nav-link nav-drop-toggle<?= $servicesActive ? ' active' : '' ?>" aria-expanded="false" aria-controls="nav-services-menu" aria-haspopup="menu">
            <span>Services</span>
            <span class="nav-drop-chevron" aria-hidden="true">▾</span>
          </button>
          <div class="nav-dropdown-menu" id="nav-services-menu" role="menu" aria-hidden="true">
            <?php foreach ($serviceLinks as $serviceLink): ?>
              <?php $itemActive = in_array($pageKey, $serviceLink['match'], true); ?>
              <a class="nav-drop-item<?= $itemActive ? ' is-active' : '' ?>" role="menuitem" href="<?= url($serviceLink['url']) ?>"<?= $itemActive ? ' aria-current="page"' : '' ?>>
                <span class="nav-drop-icon" aria-hidden="true"><?= $serviceLink['icon'] ?></span>
                <span class="nav-drop-text">
                  <b><?= e($serviceLink['label']) ?></b>
                  <small><?= e($serviceLink['desc']) ?></small>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <a class="nav-link<?= nav_active('user-space', $pageKey) ?>" href="<?= url('user-space') ?>">Mon espace</a>
        <a class="nav-link<?= nav_active('profile', $pageKey) ?>" href="<?= url('profile') ?>">Mon profil</a>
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
