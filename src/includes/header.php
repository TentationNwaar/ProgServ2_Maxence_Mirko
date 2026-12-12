<?php
// Haut de page commun.
// Variables attendues avant l'include :
//   $titre      : titre de l'onglet
//   $pageActive : 'accueil', 'matchs' ou 'communaute' (lien souligné dans la navbar)
$titre      = $titre ?? 'Fulltimed';
$pageActive = $pageActive ?? '';

/**
 * Variables créées dans bootstrap.php :
 * @var array|null $user
 * @var string     $lang
 * @var array      $t
 */
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../public/css/style.css') ?>">
</head>

<body>

    <header class="navbar">
        <nav class="navbar-inner">
            <a href="index.php" class="logo">Fulltimed</a>
            <ul class="nav-links">
                <li><a href="index.php" class="<?= $pageActive === 'accueil' ? 'active' : '' ?>"><?= e($t['nav_accueil']) ?></a></li>
                <li><a href="matchs.php" class="<?= $pageActive === 'matchs' ? 'active' : '' ?>"><?= e($t['nav_matchs']) ?></a></li>
                <?php if ($user): ?>
                    <li><a href="communaute.php" class="<?= $pageActive === 'communaute' ? 'active' : '' ?>"><?= e($t['nav_communaute']) ?></a></li>
                <?php endif; ?>
            </ul>

            <div class="nav-right">
                <!-- Changement de langue : traité dans bootstrap.php -->
                <form method="POST" class="langues">
                    <button type="submit" name="language" value="fr" class="<?= $lang === 'fr' ? 'active' : '' ?>">FR</button> |
                    <button type="submit" name="language" value="en" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</button>
                </form>
                <?php if ($user): ?>
                    <?php if ($user['role'] === 'administrateur'): ?>
                        <a href="moderation.php"><?= e($t['nav_moderation']) ?></a>
                    <?php endif; ?>
                    <a href="profil.php"><?= e($user['username']) ?></a>
                    <a href="deconnexion.php"><?= e($t['nav_deconnexion']) ?></a>
                <?php else: ?>
                    <a href="connexion.php"><?= e($t['nav_connexion']) ?></a>
                    <a href="inscription.php" class="btn btn-primary"><?= e($t['nav_inscription']) ?></a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
