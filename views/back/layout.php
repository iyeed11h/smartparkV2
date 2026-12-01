<?php include __DIR__ . '/partials/head.php'; ?>
<body class="back">
<div class="admin-shell">
  <?php include __DIR__ . '/partials/sidebar.php'; ?>
  <div class="admin-content">
    <?php include __DIR__ . '/partials/topbar.php'; ?>
    <main class="admin-main">
      <?= flash_html() ?>
      <?= $content ?>
    </main>
  </div>
</div>
<div class="sidebar-overlay" id="sidebar-overlay" aria-hidden="true"></div>
<?php include __DIR__ . '/partials/scripts.php'; ?>
</body>
</html>
