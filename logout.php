<?php
// Start session untuk access data login
session_start();

// Buang semua session variable
session_unset();

// Musnahkan session
session_destroy();

// Redirect balik ke login page
header("Location: login.php");
exit;
?>
