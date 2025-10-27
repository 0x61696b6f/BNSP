<?php
require_once 'config.php';

// Proses logout
if (isLoggedIn()) {
    session_destroy();
}

redirect('login.php');
?>
