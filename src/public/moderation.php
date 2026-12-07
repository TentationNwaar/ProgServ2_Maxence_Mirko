<?php
require __DIR__ . '/../includes/bootstrap.php';

// 1. Pas connecté : vers la connexion
if (!$user) {
    header('Location: connexion.php');
    exit;
}

// 2. Connecté mais pas administrateur : accès refusé (code 403)
if ($user['role'] !== 'administrateur') {
    http_response_code(403);
    $titre = $t['acces_refuse'] . ' – Fulltimed';
    require __DIR__ . '/../includes/header.php';
    echo '<main class="auth"><p class="message erreur">' . e($t['acces_refuse']) . '</p></main>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

$titre = $t['nav_moderation'] . ' – Fulltimed';
require __DIR__ . '/../includes/header.php';
?>

<main class="auth">
    <h1><?= e($t['nav_moderation']) ?></h1>
    <p class="muted"><?= e($t['moderation_intro']) ?></p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
