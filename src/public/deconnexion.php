<?php
require __DIR__ . '/../includes/bootstrap.php';

// Vide la session puis la détruit
$_SESSION = [];
session_destroy();

header('Location: index.php');
exit;
