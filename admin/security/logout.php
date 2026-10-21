<?php
require_once __DIR__ . '/tokenprovider.php';
require_once __DIR__ . '/security.php';

$provider = new TokenProvider();
$security = new Security($provider);
$security->logout();

header('Location: login.php'); // Retour au formulaire de connexion
exit;
