<?php
require __DIR__ . '/../includes/bootstrap.php';

// Page privée : un visiteur est envoyé vers la connexion
if (!$user) {
    header('Location: connexion.php');
    exit;
}

// Profil demandé dans l'URL, sinon le mien
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    $id = $user['id'];
}

$utilisateurManager = new UtilisateurManager();
$profil = $utilisateurManager->getById($id);

if (!$profil) {
    http_response_code(404);
}

$titre = $t['profil_titre'] . ' – Fulltimed';
require __DIR__ . '/../includes/header.php';
?>

<main class="auth">
    <?php if (!$profil): ?>
        <p class="message erreur"><?= e($t['profil_introuvable']) ?></p>
    <?php else: ?>
        <h1><?= e($profil['username']) ?></h1>
        <p class="muted"><?= e($profil['bio']) ?></p>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
