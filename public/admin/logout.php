<?php
require __DIR__ . '/../../bootstrap.php';

(new App\Security\Auth())->logout();

header('Location: login.php');
exit;
