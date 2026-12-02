<?php /* Structure commune à toutes les pages du front office. */ ?>
<?php include __DIR__ . '/includes/head.php'; ?>
<body class="front">
<!-- Barre de progression du défilement. -->
<div class="scroll-progress" aria-hidden="true"></div>

<?php include __DIR__ . '/includes/navbar.php'; ?>

<!-- Contenu propre à la page en cours. -->
<main class="front-main"><?= $content ?></main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<!-- Bouton "retour en haut" (affiché par le JS après un peu de scroll). -->
<button class="to-top" type="button" aria-label="Retour en haut" title="Retour en haut">↑</button>

<?php include __DIR__ . '/includes/spinner.php'; ?>
<?php include __DIR__ . '/includes/assistant.php'; ?>
<?php include __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
