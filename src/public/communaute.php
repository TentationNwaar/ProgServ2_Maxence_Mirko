<?php
require __DIR__ . '/../includes/bootstrap.php';

// Page privée : un visiteur est envoyé vers la connexion
if (!$user) {
    header('Location: connexion.php');
    exit;
}

$titre = $t['nav_communaute'] . ' – Fulltimed';
$pageActive = 'communaute';
require __DIR__ . '/../includes/header.php';
?>

<main class="auth">
    <h1><?= e($t['nav_communaute']) ?></h1>
    <p class="muted"><?= e($t['communaute_intro']) ?></p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
