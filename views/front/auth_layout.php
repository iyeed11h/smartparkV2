<?php
/* Layout autonome des écrans d'authentification : pas de navbar ni de footer,
   comme la connexion admin. La feuille auth.css est chargée via $extra_css. */
$extra_css = array('assets/front/css/auth.css');
include __DIR__ . '/includes/head.php';
?>
<body class="front auth-body">
<?= flash_html() ?>
<?= $content ?>
<?php include __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
