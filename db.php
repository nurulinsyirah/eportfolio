<?php
$host = "localhost";   // default untuk XAMPP
$user = "root";        // default user
$pass = "";            // default password kosong
$db   = "eportfolio";  // nama database

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
