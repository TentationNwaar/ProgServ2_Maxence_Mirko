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
        $erreur = 'Remplis tous les champs.';
    } elseif (mb_strlen($username) > 50) {
        $erreur = 'Le nom d\'utilisateur fait 50 caractères maximum.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Cet e-mail n\'est pas valide.';
    } elseif (strlen($motDePasse) < 8) {
        $erreur = 'Le mot de passe doit faire au moins 8 caractères.';
    } elseif ($motDePasse !== $confirmation) {
        $erreur = 'Les deux mots de passe ne sont pas identiques.';
    } else {
        $utilisateurManager = new UtilisateurManager();

        if ($utilisateurManager->existe($username, $email)) {
            $erreur = 'Ce nom d\'utilisateur ou cet e-mail est déjà pris.';
        } else {
            // On ne stocke jamais le mot de passe en clair
            $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
            $utilisateurManager->create($username, $email, $hash);

            header('Location: connexion.php?inscrit=1');
            exit;
        }
    }
}

$titre = 'Créer un compte – Fulltimed';
require __DIR__ . '/../includes/header.php';
?>

<main class="auth">
    <h1>Créer un compte</h1>
    <p class="muted">Rejoins la communauté et commence ton carnet de matchs.</p>

    <?php if ($erreur): ?>
        <p class="message erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" class="formulaire">
        <label for="username">Nom d'utilisateur</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>" maxlength="50" required autofocus>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

        <label for="mot_de_passe">Mot de passe (8 caractères min.)</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>

        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" minlength="8" required>

        <button type="submit" class="btn btn-primary">Créer mon compte</button>
    </form>

    <p class="muted centre">Déjà inscrit ? <a href="connexion.php" class="lien">Connecte-toi</a></p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
