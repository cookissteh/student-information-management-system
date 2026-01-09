<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

// Destroy session
logout();

// Redirect to login
header("Location: login.php");
exit;

?>
