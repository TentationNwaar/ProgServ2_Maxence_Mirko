<?php
require __DIR__ . '/../includes/bootstrap.php';

// Onglet actif, uniquement parmi les tris autorisés
$tri = $_GET['tri'] ?? 'populaires';
if (!isset(MatchManager::TRIS[$tri])) {
    $tri = 'populaires';
}

// Récupération des données
$matchManager = new MatchManager();
$competitionManager = new CompetitionManager();

$competitions = $competitionManager->getAll();
$matchDuJour  = $matchManager->getMatchDuJour();
$matchs       = $matchManager->getMatchsAffiche($tri);

$titre = $t['accueil_titre_onglet'];
$pageActive = 'accueil';
require __DIR__ . '/../includes/header.php';
?>

<div class="page">
    <!-- Barre latérale -->
    <aside class="sidebar">
        <form action="matchs.php" method="get">
            <input type="search" name="q" placeholder="<?= e($t['commun_rechercher']) ?>" class="search">
        </form>

        <h2 class="label"><?= e($t['commun_competitions']) ?></h2>
        <ul class="comp-list">
            <li><a href="matchs.php" class="active"><?= e($t['commun_toutes_comp']) ?></a></li>
            <?php foreach ($competitions as $comp): ?>
                <li><a href="matchs.php?competition=<?= e($comp['id']) ?>"><?= e($comp['nom']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <main class="main">
        <!-- Hero -->
        <section class="hero">
            <div class="hero-texte">
                <p class="badge"><?= e($t['accueil_badge']) ?></p>
                <h1><?= e($t['accueil_titre']) ?></h1>
                <p class="muted"><?= e($t['accueil_intro']) ?></p>

                <div class="boutons">
                    <?php if (!$user): ?>
                        <a href="inscription.php" class="btn btn-primary"><?= e($t['nav_inscription']) ?></a>
                    <?php endif; ?>
                    <a href="matchs.php" class="btn btn-secondary"><?= e($t['accueil_explorer']) ?></a>
                </div>
            </div>

            <?php if ($matchDuJour): ?>
                <article class="match-du-jour">
                    <p class="badge badge-star"><?= e($t['accueil_match_du_jour']) ?></p>
                    <a href="match.php?id=<?= e($matchDuJour->getId()) ?>" class="affiche">
                        <span><?= e($matchDuJour->getEquipeDomicile()) ?></span>
                        <strong class="score score-grand"><?= e($matchDuJour->getScore()) ?></strong>
                        <span><?= e($matchDuJour->getEquipeExterieur()) ?></span>
                    </a>
                    <p class="muted"><?= e($matchDuJour->getCompetition()) ?> · <?= e($matchDuJour->getDateCourte()) ?></p>
                    <?php if ($matchDuJour->aDesAvis()): ?>
                        <p class="note">★ <?= e($matchDuJour->getMoyenne()) ?> · <?= e($matchDuJour->getNbAvis()) ?> <?= e($t['commun_avis']) ?></p>
                    <?php endif; ?>
                </article>
            <?php endif; ?>
        </section>

        <!-- Matchs à l'affiche -->
        <section>
            <div class="section-titre">
                <h2><?= e($t['accueil_a_l_affiche']) ?></h2>
                <ul class="onglets">
                    <li><a href="?tri=populaires" class="<?= $tri === 'populaires' ? 'active' : '' ?>"><?= e($t['accueil_tri_populaires']) ?></a></li>
                    <li><a href="?tri=recents" class="<?= $tri === 'recents' ? 'active' : '' ?>"><?= e($t['accueil_tri_recents']) ?></a></li>
                    <li><a href="?tri=mieux-notes" class="<?= $tri === 'mieux-notes' ? 'active' : '' ?>"><?= e($t['accueil_tri_mieux']) ?></a></li>
                </ul>
            </div>

            <?php if (empty($matchs)): ?>
                <p class="muted"><?= e($t['accueil_aucun_match']) ?></p>
            <?php else: ?>
                <div class="grille">
                    <?php foreach ($matchs as $match): ?>
                        <article class="carte">
                            <a href="match.php?id=<?= e($match->getId()) ?>">
                                <p class="carte-meta"><?= e($match->getCompetition()) ?> · <?= e($match->getDateCourte()) ?></p>
                                <p class="affiche">
                                    <span><?= e($match->getEquipeDomicile()) ?></span>
                                    <strong class="score"><?= e($match->getScore()) ?></strong>
                                    <span><?= e($match->getEquipeExterieur()) ?></span>
                                </p>
                                <?php if ($match->aDesAvis()): ?>
                                    <p class="note">★ <?= e($match->getMoyenne()) ?> · <?= e($match->getNbAvis()) ?> <?= e($t['commun_avis']) ?></p>
                                <?php else: ?>
                                    <p class="muted"><?= e($t['accueil_pas_note']) ?></p>
                                <?php endif; ?>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="centre">
                <a href="matchs.php" class="btn btn-secondary"><?= e($t['accueil_voir_plus']) ?></a>
            </div>
        </section>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
