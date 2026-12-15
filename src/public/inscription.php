<?php
require __DIR__ . '/../includes/bootstrap.php';

// Déjà connecté : pas besoin de créer un compte
if ($user) {
    header('Location: index.php');
    exit;
}

$erreur = null;
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    // Le "required" du HTML ne suffit pas : on revérifie tout côté serveur
    if ($username === '' || $email === '' || $motDePasse === '' || $confirmation === '') {
        $erreur = $t['erreur_champs_vides'];
    } elseif (mb_strlen($username) > 50) {
        $erreur = $t['erreur_username_long'];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = $t['erreur_email_invalide'];
    } elseif (strlen($motDePasse) < 8) {
        $erreur = $t['erreur_mdp_court'];
    } elseif ($motDePasse !== $confirmation) {
        $erreur = $t['erreur_mdp_differents'];
    } else {
        $utilisateurManager = new UtilisateurManager();

        if ($utilisateurManager->existe($username, $email)) {
            $erreur = $t['erreur_deja_pris'];
        } else {
            // On ne stocke jamais le mot de passe en clair
            $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
            $utilisateurManager->create($username, $email, $hash);

            // E-mail de bienvenue. Si l'envoi échoue, le compte est quand même créé.
            $mailer = new Mailer();
            $texte = $t['mail_bonjour'] . ' ' . $username . ",\n\n" . $t['mail_bienvenue_texte'];
            $mailer->envoyer($email, $username, $t['mail_bienvenue_sujet'], $texte);

            header('Location: connexion.php?inscrit=1');
            exit;
        }
    }
}

$titre = $t['inscription_titre'] . ' – Fulltimed';
require __DIR__ . '/../includes/header.php';
?>

<main class="auth">
    <h1><?= e($t['inscription_titre']) ?></h1>
    <p class="muted"><?= e($t['inscription_intro']) ?></p>

    <?php if ($erreur): ?>
        <p class="message erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" class="formulaire">
        <label for="username"><?= e($t['inscription_username']) ?></label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>" maxlength="50" required autofocus>

        <label for="email"><?= e($t['commun_email']) ?></label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

        <label for="mot_de_passe"><?= e($t['inscription_mdp_min']) ?></label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>

        <label for="confirmation"><?= e($t['inscription_confirmation']) ?></label>
        <input type="password" id="confirmation" name="confirmation" minlength="8" required>

        <button type="submit" class="btn btn-primary"><?= e($t['inscription_bouton']) ?></button>
    </form>

    <p class="muted centre"><?= e($t['inscription_deja_inscrit']) ?> <a href="connexion.php" class="lien"><?= e($t['commun_connecte_toi']) ?></a></p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
