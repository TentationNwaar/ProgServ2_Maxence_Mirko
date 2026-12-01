<?php
require __DIR__ . '/../includes/bootstrap.php';

$matchManager = new MatchManager();
$avisManager  = new AvisManager();

// --- 1. Récupérer le match demandé ---
// filter_input renvoie l'id en entier, ou false/null si ce n'en est pas un
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$match = $id ? $matchManager->getById($id) : null;

if (!$match) {
    http_response_code(404);
    $titre = $t['match_introuvable_titre'] . ' – Fulltimed';
    require __DIR__ . '/../includes/header.php';
    echo '<main class="page"><p>' . e($t['match_introuvable']) . ' <a href="index.php">' . e($t['match_retour_accueil']) . '</a></p></main>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user && $match->estJoue()) {
    $note = filter_input(INPUT_POST, 'note', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 5],
    ]);
    $commentaire = trim($_POST['commentaire'] ?? '');

    if ($note === false || $note === null) {
        $erreur = $t['erreur_note'];
    } elseif (mb_strlen($commentaire) > 2000) {
        $erreur = $t['erreur_commentaire_long'];
    } else {
        $avisManager->create($user['id'], $match->getId(), $note, $commentaire !== '' ? $commentaire : null);

        // On redirige vers la même page : si l'utilisateur rafraîchit,
        // le navigateur ne renvoie pas le formulaire une deuxième fois.
        header('Location: match.php?id=' . $match->getId());
        exit;
    }
}

$avis = $avisManager->getByMatch($match->getId());

$titre = $match->getEquipeDomicile() . ' – ' . $match->getEquipeExterieur() . ' – Fulltimed';
$pageActive = 'matchs';
require __DIR__ . '/../includes/header.php';
?>

<main class="page page-colonne">
    <a href="matchs.php" class="muted"><?= e($t['match_retour_matchs']) ?></a>

    <!-- En-tête du match -->
    <section class="hero hero-match">
        <p class="badge"><?= e($match->getCompetition()) ?></p>

        <div class="affiche">
            <span class="equipe"><?= e($match->getEquipeDomicile()) ?></span>
            <strong class="score score-grand"><?= e($match->getScore()) ?></strong>
            <span class="equipe"><?= e($match->getEquipeExterieur()) ?></span>
        </div>

        <p class="muted">
            <?= e($match->getDateLongue($t['jours'], $t['mois'])) ?> · <?= $match->estJoue() ? e($t['commun_termine']) : e($t['commun_a_venir']) ?>
        </p>

        <?php if ($match->aDesAvis()): ?>
            <p class="note note-grande">★ <?= e($match->getMoyenne()) ?> / 5 · <?= e($match->getNbAvis()) ?> <?= e($t['commun_avis']) ?></p>
        <?php endif; ?>

        <?php if ($match->getDescription()): ?>
            <p><?= e($match->getDescription()) ?></p>
        <?php endif; ?>
    </section>

    <!-- Formulaire d'avis -->
    <section class="bloc">
        <h2><?= e($t['match_ton_avis']) ?></h2>

        <?php if (!$match->estJoue()): ?>
            <p class="muted"><?= e($t['match_pas_joue']) ?></p>

        <?php elseif (!$user): ?>
            <p class="muted">
                <a href="connexion.php" class="lien"><?= e($t['commun_connecte_toi']) ?></a> <?= e($t['match_pour_noter']) ?>
            </p>

        <?php else: ?>
            <?php if ($erreur): ?>
                <p class="erreur"><?= e($erreur) ?></p>
            <?php endif; ?>

            <form method="post" class="form-avis">
                <label for="note"><?= e($t['match_note']) ?></label>
                <select name="note" id="note" required>
                    <option value=""><?= e($t['match_choisir']) ?></option>
                    <?php for ($i = 5; $i >= 0; $i--): ?>
                        <option value="<?= e($i) ?>"><?= e($i) ?> / 5</option>
                    <?php endfor; ?>
                </select>

                <label for="commentaire"><?= e($t['match_commentaire']) ?></label>
                <textarea name="commentaire" id="commentaire" rows="4" maxlength="2000"
                    placeholder="<?= e($t['match_placeholder']) ?>"></textarea>

                <button type="submit" class="btn btn-primary"><?= e($t['match_publier']) ?></button>
            </form>
        <?php endif; ?>
    </section>

    <!-- Avis de la communauté -->
    <section class="bloc">
        <h2><?= e($t['match_avis_communaute']) ?> (<?= e(count($avis)) ?>)</h2>

        <?php if (empty($avis)): ?>
            <p class="muted"><?= e($t['match_aucun_avis']) ?></p>
        <?php else: ?>
            <ul class="liste-avis">
                <?php foreach ($avis as $a): ?>
                    <li class="avis">
                        <div class="avis-entete">
                            <a href="profil.php?id=<?= e($a['id_utilisateur']) ?>" class="avis-auteur">
                                <?= e($a['username']) ?>
                            </a>
                            <span class="note">★ <?= e($a['note']) ?> / 5</span>
                            <span class="muted"><?= e(date('d.m.Y', strtotime($a['date']))) ?></span>
                        </div>

                        <?php if ($a['commentaire']): ?>
                            <p><?= nl2br(e($a['commentaire'])) ?></p>
                        <?php endif; ?>

                        <p class="muted avis-likes">♥ <?= e($a['nb_likes']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
