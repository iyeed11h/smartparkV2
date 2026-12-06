<?php
/**
 * views/back/partials/notifications_bell.php — cloche de notifications du back office.
 *
 * Markup seul : les assets sont chargés une fois par le layout back
 * (notifications.css dans partials/head.php, notifications.js dans partials/scripts.php).
 */
$notifUser = current_user();
if (!$notifUser) {
    return;
}

require_once __DIR__ . '/../../../models/NotificationModel.php';

$notifUid    = (int) $notifUser['id'];
$notifRole   = (string) $notifUser['role'];
$notifUnread = NotificationModel::unreadCount($notifUid, $notifRole);
$notifItems  = NotificationModel::forUser($notifUid, $notifRole, 5);
$notifBadge  = $notifUnread > 99 ? '99+' : (string) $notifUnread;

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
<div class="notif notif--back" data-notif-root
     data-feed-url="<?= e(url('notifications/feed')) ?>"
     data-read-url="<?= e(url('notifications/read')) ?>"
     data-read-all-url="<?= e(url('notifications/read-all')) ?>"
     data-base-url="<?= e(url('')) ?>"
     data-csrf="<?= e(csrf_token()) ?>">
  <button class="notif-bell" type="button" data-notif-toggle aria-label="Notifications" aria-expanded="false">
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
      <path d="M13.7 21a2 2 0 0 1-3.4 0"/>
    </svg>
    <span class="notif-badge" data-notif-badge<?= $notifUnread > 0 ? '' : ' hidden' ?>><?= e($notifBadge) ?></span>
  </button>

  <div class="notif-panel" data-notif-panel role="dialog" aria-label="Notifications" hidden>
    <div class="notif-head">
      <h3>Notifications</h3>
      <button class="notif-markall" type="button" data-notif-read-all>Tout marquer lu</button>
    </div>

    <div class="notif-list" data-notif-list>
      <?php if (!$notifItems): ?>
        <div class="notif-empty">Aucune notification pour le moment.</div>
      <?php else: ?>
        <?php foreach ($notifItems as $notifItem): ?>
          <?php
          $notifId = (int) $notifItem['id'];
          $notifIsRead = $notifItem['read_at'] !== '';
          $notifMeta = NotificationModel::typeMeta($notifItem['type']);
          $notifLink = $notifHref($notifItem['link']);
          $notifAgo = NotificationModel::ago($notifItem['created_at']);
          ?>
          <?php if ($notifLink !== ''): ?>
            <a class="notif-item<?= $notifIsRead ? '' : ' is-unread' ?>"
               href="<?= e($notifLink) ?>"
               data-notif-id="<?= $notifId ?>"
               data-notif-link="<?= e($notifLink) ?>">
          <?php else: ?>
            <button class="notif-item<?= $notifIsRead ? '' : ' is-unread' ?>" type="button"
                    data-notif-id="<?= $notifId ?>">
          <?php endif; ?>
              <span class="notif-ico tone-<?= e($notifMeta['tone']) ?>" aria-hidden="true"><?= e($notifMeta['icon']) ?></span>
              <span class="notif-copy">
                <span class="notif-title"><?= e($notifItem['title']) ?></span>
                <?php if ($notifItem['body'] !== ''): ?>
                  <span class="notif-text"><?= e($notifItem['body']) ?></span>
                <?php endif; ?>
                <span class="notif-meta">
                  <?php if (!$notifIsRead): ?><span class="notif-dot" aria-hidden="true"></span><?php endif; ?>
                  <span><?= e($notifAgo) ?></span>
                </span>
              </span>
          <?php if ($notifLink !== ''): ?>
            </a>
          <?php else: ?>
            </button>
          <?php endif; ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="notif-foot">
      <a href="<?= e(url('notifications')) ?>">Ouvrir le centre de notifications <span aria-hidden="true">→</span></a>
    </div>
  </div>
</div>
