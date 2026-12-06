<?php
/**
 * views/front/pages/notifications.php — centre de notifications.
 * Rendu serveur complet : la page reste lisible et navigable sans JavaScript.
 */
$items = isset($items) && is_array($items) ? $items : array();
$stats = isset($stats) && is_array($stats) ? $stats : array();
$total = isset($stats['total']) ? (int) $stats['total'] : count($items);
$unread = isset($stats['unread']) ? (int) $stats['unread'] : 0;
$csrf = csrf_token();

/** Transforme le lien stocké (clé de route, URL absolue, ancre…) en href sûr. */
$notifHref = function ($link) {
    $link = trim((string) $link);
    if ($link === '') {
        return '';
    }
    if ($link[0] === '?' || $link[0] === '#' || preg_match('#^(https?:)?//#i', $link)) {
        return $link;
    }
    return url($link);
};
?>
<section class="section container page notif-center" data-notif-center
         data-read-url="<?= e(url('notifications/read')) ?>"
         data-read-all-url="<?= e(url('notifications/read-all')) ?>"
         data-base-url="<?= e(url('')) ?>"
         data-csrf="<?= e($csrf) ?>">

  <header class="notif-center-hero">
    <div>
      <div class="eyebrow">Mon espace · Notifications</div>
      <h1 class="mt8">Centre de notifications</h1>
      <p class="muted mt8 mb0">Suivez vos billets, vos réservations et l’activité de votre compte en un seul endroit.</p>
    </div>
    <a class="btn outline sm" href="<?= e(url('user-space')) ?>">← Mon espace</a>
  </header>

  <div class="notif-stat-grid" aria-label="Résumé des notifications">
    <article class="notif-stat">
      <span class="notif-stat-ico tone-blue" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v12H7l-3 3z"/><path d="M8 9h8M8 13h5"/></svg>
      </span>
      <div>
        <b data-notif-total-count><?= $total ?></b>
        <span>Notification<?= $total > 1 ? 's' : '' ?> au total</span>
      </div>
    </article>

    <article class="notif-stat notif-stat--unread">
      <span class="notif-stat-ico tone-mint" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
      </span>
      <div>
        <b data-notif-unread-count><?= $unread ?></b>
        <span>Non lue<?= $unread > 1 ? 's' : '' ?></span>
      </div>
    </article>

    <article class="notif-stat">
      <span class="notif-stat-ico tone-violet" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
      </span>
      <div>
        <b>45 s</b>
        <span>Actualisation auto</span>
      </div>
    </article>
  </div>

  <div class="notif-toolbar">
    <div class="notif-chips" role="group" aria-label="Filtrer les notifications">
      <button class="notif-chip is-active" type="button" data-notif-filter="all" aria-pressed="true">
        Toutes <span class="notif-chip-count"><?= $total ?></span>
      </button>
      <button class="notif-chip" type="button" data-notif-filter="unread" aria-pressed="false">
        Non lues <span class="notif-chip-count notif-chip-count--accent" data-notif-unread-count><?= $unread ?></span>
      </button>
    </div>
    <button class="btn outline sm notif-readall" type="button" data-notif-read-all>
      <span aria-hidden="true">✓</span> Tout marquer lu
    </button>
  </div>

  <div class="notif-center-list" data-notif-center-list>
    <?php if (!$items): ?>
      <div class="notif-center-empty" data-notif-base-empty>
        <span class="notif-center-empty-ico" aria-hidden="true">🔔</span>
        <h3>Aucune notification pour le moment</h3>
        <p class="muted">Vos prochaines alertes (billet, réservation, abonnement) apparaîtront ici.</p>
        <a class="btn sm" href="<?= e(url('recherche')) ?>">Trouver un parking</a>
      </div>
    <?php else: ?>
      <?php foreach ($items as $item): ?>
        <?php
        $id = (int) $item['id'];
        $isRead = $item['read_at'] !== '';
        $meta = NotificationModel::typeMeta($item['type']);
        $href = $notifHref($item['link']);
        ?>
        <article class="notif-center-card<?= $isRead ? '' : ' is-unread' ?>"
                 data-notif-card data-notif-id="<?= $id ?>" data-read="<?= $isRead ? '1' : '0' ?>">
          <span class="notif-center-icon tone-<?= e($meta['tone']) ?>" aria-hidden="true"><?= e($meta['icon']) ?></span>
          <div class="notif-center-body">
            <div class="notif-center-head">
              <h3><?= e($item['title']) ?></h3>
              <?php if (!$isRead): ?><span class="notif-center-new">Nouveau</span><?php endif; ?>
              <time class="notif-center-time" datetime="<?= e($item['created_at']) ?>"><?= e(NotificationModel::ago($item['created_at'])) ?></time>
            </div>
            <?php if ($item['body'] !== ''): ?>
              <p class="notif-center-text"><?= e($item['body']) ?></p>
            <?php endif; ?>
            <div class="notif-center-actions">
              <?php if ($href !== ''): ?>
                <a class="btn ghost sm" href="<?= e($href) ?>" data-notif-center-read<?= $isRead ? '' : ' data-notif-unread-action="1"' ?>>
                  <?= $meta['tone'] === 'mint' ? 'Voir le détail' : 'Ouvrir' ?> <span aria-hidden="true">→</span>
                </a>
              <?php endif; ?>
              <?php if (!$isRead): ?>
                <button class="btn ghost sm" type="button" data-notif-center-read data-notif-unread-action="1">Marquer comme lu</button>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>

    <div class="notif-center-empty notif-center-empty--filter" data-notif-filter-empty hidden>
      <span class="notif-center-empty-ico" aria-hidden="true">✓</span>
      <h3>Vous êtes à jour</h3>
      <p class="muted">Aucune notification non lue dans cette liste.</p>
    </div>
  </div>
</section>
