<?php
// Code commun chargé au début de chaque page.

session_start();

// Charge automatiquement une classe la première fois qu'on l'utilise :
// "new MatchManager()" va chercher src/classes/MatchManager.php
spl_autoload_register(function ($classe) {
    // "PHPMailer\PHPMailer\PHPMailer" devient "PHPMailer/PHPMailer/PHPMailer"
    $chemin = str_replace('\\', '/', $classe);
    $fichier = __DIR__ . '/../classes/' . $chemin . '.php';

    if (file_exists($fichier)) {
        require $fichier;
    }
});

// Raccourci pour sécuriser l'affichage
function e($texte) {
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Utilisateur connecté ? (null = visiteur)
$user = $_SESSION['user'] ?? null;

// --- Langue (i18n) ---
const LANGUES = ['fr', 'en'];
const LANGUE_PAR_DEFAUT = 'fr';

// Charge le tableau de traductions d'une langue.
// La langue vient d'un cookie (donc du client) : on la vérifie avant le require.
function loadTranslation(string $lang): array {
    if (!in_array($lang, LANGUES)) {
        $lang = LANGUE_PAR_DEFAUT;
    }
    return require __DIR__ . "/../i18n/translation/$lang.php";
}

// L'utilisateur a cliqué sur FR ou EN dans le header
if (isset($_POST['language'])) {
    $choix = $_POST['language'];
    if (!in_array($choix, LANGUES)) {
        $choix = LANGUE_PAR_DEFAUT;
    }
    // Cookie valable 30 jours
    setcookie('lang', $choix, time() + 60 * 60 * 24 * 30);

    // On recharge la même page (avec son ?id=...) :
    // le cookie ne sera lisible dans $_COOKIE qu'à la requête suivante.
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

$lang = $_COOKIE['lang'] ?? LANGUE_PAR_DEFAUT;
if (!in_array($lang, LANGUES)) {
    $lang = LANGUE_PAR_DEFAUT;
}
$t = loadTranslation($lang);
