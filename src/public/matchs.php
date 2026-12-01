<?php
require __DIR__ . '/../includes/bootstrap.php';

// --- 1. Lire les filtres dans l'URL ---

// Jour affiché : celui de l'URL (?date=2026-11-01), sinon aujourd'hui
$timestamp = strtotime($_GET['date'] ?? '');
if ($timestamp === false) {
    $timestamp = strtotime('today');
}
$date = date('Y-m-d', $timestamp);

// Compétition choisie (null = toutes)
$idCompetition = filter_input(INPUT_GET, 'competition', FILTER_VALIDATE_INT);
if (!$idCompetition) {
    $idCompetition = null;
}

// Recherche d'équipe (barre de recherche à gauche)
$recherche = trim($_GET['q'] ?? '');

// --- 2. Récupérer les données ---
$matchManager = new MatchManager();
$competitionManager = new CompetitionManager();

$competitions = $competitionManager->getAll();

if ($recherche !== '') {
    // Quand on cherche une équipe, on cherche sur toutes les dates
    $matchs = $matchManager->getMatchs(null, $idCompetition, $recherche);
} else {
    $matchs = $matchManager->getMatchs($date, $idCompetition, '');
}

// Regrouper les matchs par compétition : ['Serie A' => [match, match], ...]
$groupes = [];
foreach ($matchs as $match) {
    $groupes[$match->getCompetition()][] = $match;
}

// --- 3. Préparer l'affichage des dates ---
// Les noms des jours et des mois viennent du fichier de langue
$joursCourts = $t['jours_courts'];
$joursLongs  = $t['jours'];
$mois        = $t['mois'];

$dateTitre = $joursLongs[date('w', $timestamp)] . ' ' . date('j', $timestamp) . ' '
    . $mois[date('n', $timestamp)] . ' ' . date('Y', $timestamp);

$hier    = date('Y-m-d', strtotime('-1 day', $timestamp));
$demain  = date('Y-m-d', strtotime('+1 day', $timestamp));
$aujourdhui = date('Y-m-d');

// Construit un lien vers cette page en gardant la compétition choisie
function lienMatchs($date, $idCompetition) {
    $url = 'matchs.php?date=' . $date;
    if ($idCompetition !== null) {
        $url .= '&competition=' . $idCompetition;
    }
    return $url;
}

// "1 match" ou "3 matchs" (le mot dépend de la langue)
$motMatchs = count($matchs) > 1 ? $t['commun_matchs'] : $t['commun_match'];

$titre = $t['matchs_titre'] . ' – Fulltimed';
$pageActive = 'matchs';
require __DIR__ . '/../includes/header.php';
?>

<div class="page">
    <!-- Barre latérale -->
    <aside class="sidebar">
        <form action="matchs.php" method="get">
            <input type="search" name="q" value="<?= e($recherche) ?>" placeholder="<?= e($t['commun_rechercher']) ?>" class="search">
        </form>

        <h2 class="label"><?= e($t['commun_competitions']) ?></h2>
        <ul class="comp-list">
            <li>
                <a href="<?= e(lienMatchs($date, null)) ?>" class="<?= $idCompetition === null ? 'active' : '' ?>"><?= e($t['commun_toutes_comp']) ?></a>
            </li>
            <?php foreach ($competitions as $comp): ?>
                <li>
                    <a href="<?= e(lienMatchs($date, $comp['id'])) ?>" class="<?= $idCompetition === (int) $comp['id'] ? 'active' : '' ?>"><?= e($comp['nom']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <main class="main">
        <div class="section-titre">
            <div>
                <h1><?= e($t['matchs_titre']) ?></h1>
                <?php if ($recherche !== ''): ?>
                    <p class="muted"><?= e($t['matchs_resultats']) ?> « <?= e($recherche) ?> » · <?= count($matchs) ?> <?= e($motMatchs) ?></p>
                <?php else: ?>
                    <p class="muted"><?= e($dateTitre) ?> · <?= count($matchs) ?> <?= e($motMatchs) ?></p>
                <?php endif; ?>
            </div>

            <?php if ($recherche === ''): ?>
                <ul class="onglets">
                    <li><a href="<?= e(lienMatchs($hier, $idCompetition)) ?>">‹</a></li>
                    <li><a href="<?= e(lienMatchs($aujourdhui, $idCompetition)) ?>" class="<?= $date === $aujourdhui ? 'active' : '' ?>"><?= e($t['matchs_aujourdhui']) ?></a></li>
                    <li><a href="<?= e(lienMatchs($demain, $idCompetition)) ?>">›</a></li>
                </ul>
            <?php endif; ?>
        </div>

        <?php if ($recherche === ''): ?>
            <!-- Les 7 jours autour du jour affiché -->
            <ul class="jours">
                <?php for ($i = -3; $i <= 3; $i++): ?>
                    <?php $jour = strtotime($i . ' days', $timestamp); ?>
                    <li>
                        <a href="<?= e(lienMatchs(date('Y-m-d', $jour), $idCompetition)) ?>" class="jour <?= $i === 0 ? 'active' : '' ?>">
                            <span><?= e($joursCourts[date('w', $jour)]) ?></span>
                            <strong><?= date('d', $jour) ?></strong>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        <?php endif; ?>

        <?php if (empty($groupes)): ?>
            <p class="muted"><?= e($t['matchs_aucun']) ?></p>
        <?php endif; ?>

        <!-- Un bloc par compétition -->
        <?php foreach ($groupes as $nomCompetition => $matchsCompetition): ?>
            <section class="groupe">
                <h2><?= e($nomCompetition) ?> <span class="muted"><?= count($matchsCompetition) ?> <?= count($matchsCompetition) > 1 ? e($t['commun_matchs']) : e($t['commun_match']) ?></span></h2>

                <?php foreach ($matchsCompetition as $match): ?>
                    <a href="match.php?id=<?= e($match->getId()) ?>" class="ligne-match">
                        <div>
                            <?php if ($recherche !== ''): ?>
                                <strong><?= e($match->getDateCourte()) ?></strong>
                            <?php else: ?>
                                <strong><?= e($match->getHeure()) ?></strong>
                            <?php endif; ?>
                            <p class="muted"><?= $match->estJoue() ? e($t['commun_termine']) : e($t['commun_a_venir']) ?></p>
                        </div>

                        <p class="affiche">
                            <span class="dom"><?= e($match->getEquipeDomicile()) ?></span>
                            <strong class="score"><?= e($match->getScore()) ?></strong>
                            <span><?= e($match->getEquipeExterieur()) ?></span>
                        </p>

                        <p class="note">
                            <?php if ($match->aDesAvis()): ?>
                                ★ <?= e($match->getMoyenne()) ?> <span class="muted">(<?= e($match->getNbAvis()) ?>)</span>
                            <?php else: ?>
                                <span class="muted">–</span>
                            <?php endif; ?>
                        </p>
                    </a>
                <?php endforeach; ?>
            </section>
        <?php endforeach; ?>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
