<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../classes/Database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

$pdo = Database::getConnection();

// 3. Suppression d'un avis (formulaire POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Jeton anti-CSRF : la requête doit venir de cette page
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Requête invalide.');
    }

    $idAvis = filter_input(INPUT_POST, 'id_avis', FILTER_VALIDATE_INT);
    if ($idAvis) {
        $stmt = $pdo->prepare('DELETE FROM avis WHERE id = :id');
        $stmt->execute(['id' => $idAvis]);
    }

    // Redirection pour éviter de renvoyer le formulaire en rechargeant
    header('Location: moderation.php?supprime=1');
    exit;
}

// 4. Jeton CSRF pour les formulaires
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

// 5. Tous les avis, du plus récent au plus ancien
$avis = $pdo->query("
    SELECT a.id, a.note, a.commentaire, a.date,
           u.username,
           ed.nom AS domicile, ee.nom AS exterieur
    FROM avis a
    JOIN utilisateur u ON u.id = a.id_utilisateur
    JOIN matchs m      ON m.id = a.id_match
    JOIN equipe ed     ON ed.id = m.id_equipe_domicile
    JOIN equipe ee     ON ee.id = m.id_equipe_exterieur
    ORDER BY a.date DESC
")->fetchAll();

$titre = $t['nav_moderation'] . ' – Fulltimed';
require __DIR__ . '/../includes/header.php';
?>

<main class="auth">
    <h1><?= e($t['nav_moderation']) ?></h1>
    <p class="muted"><?= e($t['moderation_intro']) ?></p>

    <?php if (isset($_GET['supprime'])): ?>
        <p class="message">Avis supprimé.</p>
    <?php endif; ?>

    <?php if (!$avis): ?>
        <p class="muted">Aucun avis pour l'instant.</p>
    <?php endif; ?>

    <?php foreach ($avis as $a): ?>
        <article style="border-bottom:1px solid #333; padding:1rem 0;">
            <p>
                <strong><?= e($a['username']) ?></strong>
                · <?= e($a['domicile']) ?> – <?= e($a['exterieur']) ?>
                · <?= (int) $a['note'] ?>/5
                · <span class="muted"><?= e($a['date']) ?></span>
            </p>
            <?php if ($a['commentaire'] !== null): ?>
                <p><?= e($a['commentaire']) ?></p>
            <?php endif; ?>

            <form method="post" onsubmit="return confirm('Supprimer cet avis ?');">
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <input type="hidden" name="id_avis" value="<?= (int) $a['id'] ?>">
                <button type="submit">Supprimer</button>
            </form>
        </article>
    <?php endforeach; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
