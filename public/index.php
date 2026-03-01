<?php

session_start();

require_once '../app/Model/Database.php';
require_once '../app/Model/User.php';

$redirectPage = isset($_SESSION['user_id']) ? 'dashboard.php' : 'login.php';

header("Location: $redirectPage");
exit;