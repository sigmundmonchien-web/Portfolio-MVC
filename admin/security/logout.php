<?php
require_once 'tokenprovider.php';
require_once 'security.php';

$provider = new TokenProvider();
$security = new Security($provider);
$security->logout();

header('Location: /admin/index.php'); // Redirige vers l'index de l'admin
exit;
