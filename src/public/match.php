<?php
require __DIR__ . '/../includes/bootstrap.php';

$matchManager = new MatchManager();
$avisManager  = new AvisManager();
$listeManager = new ListeManager();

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

// Tri des avis : "recents" par défaut, ou "populaires"
$tri = $_GET['tri'] ?? 'recents';
if (!isset(AvisManager::TRIS[$tri])) {
    $tri = 'recents';
}

// Adresse de cette page, pour y revenir après un formulaire
$urlPage = 'match.php?id=' . $match->getId() . '&tri=' . $tri;

// --- 2. Traiter les formulaires (seulement si connecté) ---
// Chaque formulaire a un champ caché "action" qui dit quel bouton a été cliqué.
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $action = $_POST['action'] ?? '';
    $idMoi  = (int) $user['id'];
    $ancre  = '';

    if ($action === 'liste') {
        $listeManager->basculerMaListe($idMoi, $match->getId());
        $ancre = '#ton-avis';
    } elseif ($action === 'favori') {
        $listeManager->basculerFavori($idMoi, $match->getId());
        $ancre = '#ton-avis';
    } elseif ($action === 'like') {
        $idAvis = filter_input(INPUT_POST, 'id_avis', FILTER_VALIDATE_INT);
        if ($idAvis) {
            $avisManager->basculerLike($idMoi, $idAvis, $match->getId());
            $ancre = '#avis-' . $idAvis; // on revient sur l'avis liké, pas en haut de la page
        }
    } elseif ($action === 'avis' && $match->estJoue()) {
        $note = filter_input(INPUT_POST, 'note', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => 5],
        ]);
        $commentaire = trim($_POST['commentaire'] ?? '');

        if ($note === false || $note === null) {
            $erreur = $t['erreur_note'];
        } elseif (mb_strlen($commentaire) > 2000) {
            $erreur = $t['erreur_commentaire_long'];
        } else {
            $avisManager->create($idMoi, $match->getId(), $note, $commentaire !== '' ? $commentaire : null);
        }
    }

    // On redirige vers la même page (sauf s'il y a une erreur à afficher) :
    // si l'utilisateur rafraîchit, le navigateur ne renvoie pas le formulaire une deuxième fois.
    if ($erreur === null) {
        header('Location: ' . $urlPage . $ancre);
        exit;
    }
}

// --- 3. Récupérer les données à afficher ---
$idMoi = $user ? (int) $user['id'] : 0; // 0 = visiteur

$avis        = $avisManager->getByMatch($match->getId(), $idMoi, $tri);
$repartition = $avisManager->getRepartition($match->getId());
$totalNotes  = $match->getNbAvis();

$dansMaListe = false;
$estFavori   = false;
if ($user) {
    $dansMaListe = $listeManager->estDansMaListe($idMoi, $match->getId());
    $estFavori   = $listeManager->estFavori($idMoi, $match->getId());
}

// Forme des deux équipes avant ce match
$formes = [
    $match->getEquipeDomicile()  => $matchManager->getForme($match->getIdEquipeDomicile(), $match->getDateHeure()),
    $match->getEquipeExterieur() => $matchManager->getForme($match->getIdEquipeExterieur(), $match->getDateHeure()),
];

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
    </section>

    <div class="match-colonnes">
        <!-- Colonne principale -->
        <div class="match-principal">

            <!-- Ton avis + boutons Ma liste / Favori -->
            <section class="bloc" id="ton-avis">
                <div class="bloc-entete">
                    <h2><?= e($t['match_ton_avis']) ?></h2>

                    <?php if ($user): ?>
                        <div class="actions-match">
                            <form method="post">
                                <input type="hidden" name="action" value="liste">
                                <button type="submit" class="btn-action <?= $dansMaListe ? 'active' : '' ?>">
                                    <?= $dansMaListe ? '✓ ' . e($t['match_dans_liste']) : '+ ' . e($t['match_ajouter_liste']) ?>
                                </button>
                            </form>
                            <form method="post">
                                <input type="hidden" name="action" value="favori">
                                <button type="submit" class="btn-action <?= $estFavori ? 'active' : '' ?>">
                                    <?= $estFavori ? '♥' : '♡' ?> <?= e($t['match_favori']) ?>
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!$match->estJoue()): ?>
                    <p class="muted"><?= e($t['match_pas_joue']) ?></p>

                <?php elseif (!$user): ?>
                    <p class="muted">
                        <a href="connexion.php" class="lien"><?= e($t['commun_connecte_toi']) ?></a> <?= e($t['match_pour_noter']) ?>
                    </p>

                <?php else: ?>
                    <?php if ($erreur): ?>
                        <p class="message erreur"><?= e($erreur) ?></p>
                    <?php endif; ?>

                    <form method="post" class="form-avis">
                        <input type="hidden" name="action" value="avis">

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

            <!-- À propos du match -->
            <?php if ($match->getDescription()): ?>
                <section class="bloc">
                    <h2><?= e($t['match_a_propos']) ?></h2>
                    <p><?= e($match->getDescription()) ?></p>
                </section>
            <?php endif; ?>

            <!-- Avis de la communauté -->
            <section>
                <div class="section-titre">
                    <h2><?= e($t['match_avis_communaute']) ?> <span class="compteur"><?= e(count($avis)) ?></span></h2>
                    <ul class="onglets">
                        <li><a href="match.php?id=<?= e($match->getId()) ?>&tri=recents" class="<?= $tri === 'recents' ? 'active' : '' ?>"><?= e($t['match_tri_recents']) ?></a></li>
                        <li><a href="match.php?id=<?= e($match->getId()) ?>&tri=populaires" class="<?= $tri === 'populaires' ? 'active' : '' ?>"><?= e($t['match_tri_populaires']) ?></a></li>
                    </ul>
                </div>

                <?php if (empty($avis)): ?>
                    <p class="muted"><?= e($t['match_aucun_avis']) ?></p>
                <?php else: ?>
                    <ul class="liste-avis">
                        <?php foreach ($avis as $a): ?>
                            <li class="avis" id="avis-<?= e($a['id']) ?>">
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

                                <div class="avis-pied">
                                    <?php if ($user): ?>
                                        <!-- Like / retirer le like -->
                                        <form method="post">
                                            <input type="hidden" name="action" value="like">
                                            <input type="hidden" name="id_avis" value="<?= e($a['id']) ?>">
                                            <button type="submit" class="btn-like <?= $a['deja_like'] ? 'active' : '' ?>" title="<?= e($t['match_aimer']) ?>">
                                                <?= $a['deja_like'] ? '♥' : '♡' ?> <?= e($a['nb_likes']) ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="muted">♥ <?= e($a['nb_likes']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>

        <!-- Colonne de droite -->
        <aside class="match-cote">

            <!-- Note moyenne et répartition des notes -->
            <section class="bloc">
                <h2><?= e($t['match_note_moyenne']) ?></h2>

                <?php if ($totalNotes === 0): ?>
                    <p class="muted"><?= e($t['match_pas_note']) ?></p>
                <?php else: ?>
                    <p class="moyenne">
                        <strong><?= e($match->getMoyenne()) ?></strong>
                        <span class="muted"><?= e($t['match_sur']) ?> <?= e($totalNotes) ?> <?= e($t['match_notes']) ?></span>
                    </p>

                    <ul class="repartition">
                        <?php foreach ($repartition as $note => $nb): ?>
                            <?php $pourcent = round($nb * 100 / $totalNotes); ?>
                            <li>
                                <span><?= e($note) ?></span>
                                <div class="barre">
                                    <div style="width: <?= e($pourcent) ?>%"></div>
                                </div>
                                <span class="muted"><?= e($pourcent) ?>%</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <!-- Forme des équipes -->
            <section class="bloc">
                <h2><?= e($t['match_forme']) ?></h2>

                <ul class="formes">
                    <?php foreach ($formes as $nomEquipe => $forme): ?>
                        <li>
                            <strong><?= e($nomEquipe) ?></strong>
                            <?php if (empty($forme)): ?>
                                <span class="muted"><?= e($t['match_forme_aucune']) ?></span>
                            <?php else: ?>
                                <span class="pastilles">
                                    <?php foreach ($forme as $resultat): ?>
                                        <span class="pastille forme-<?= e($resultat) ?>"><?= e($t['forme_' . $resultat]) ?></span>
                                    <?php endforeach; ?>
                                </span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="muted petit"><?= e($t['match_forme_legende']) ?></p>
            </section>
        </aside>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
