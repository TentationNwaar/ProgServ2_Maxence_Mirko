<?php
require __DIR__ . '/../includes/bootstrap.php';

// Déjà connecté : rien à faire ici
if ($user) {
    header('Location: index.php');
    exit;
}

$erreur = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $motDePasse === '') {
        $erreur = 'Remplis tous les champs.';
    } else {
        $utilisateurManager = new UtilisateurManager();
        $utilisateur = $utilisateurManager->getByEmail($email);

        // Même message si l'e-mail n'existe pas ou si le mot de passe est faux :
        // on ne dit pas à un inconnu quels e-mails ont un compte.
        if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe_hash'])) {
            // On garde en session seulement ce dont le site a besoin (jamais le hash)
            $_SESSION['user'] = [
                'id'       => $utilisateur['id'],
                'username' => $utilisateur['username'],
                'role'     => $utilisateur['role'],
            ];

            header('Location: index.php');
            exit;
        } else {
            $erreur = 'E-mail ou mot de passe incorrect.';
        }
    }
}

$titre = 'Connexion – Fulltimed';
require __DIR__ . '/../includes/header.php';
?>

<main class="auth">
    <h1>Connexion</h1>
    <p class="muted">Content de te revoir ! Connecte-toi pour noter tes matchs et retrouver ta liste.</p>

    <?php if (isset($_GET['inscrit'])): ?>
        <p class="message succes">Ton compte est créé, tu peux te connecter.</p>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <p class="message erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" class="formulaire">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus>

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>

        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>

    <p class="muted centre">Pas encore de compte ? <a href="inscription.php" class="lien">Inscris-toi</a></p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
