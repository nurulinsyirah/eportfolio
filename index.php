<?php
// kalau nak connect DB boleh include
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My E-Portfolio</title>
  <link rel="stylesheet" href="style.css"> <!-- kalau ada CSS -->
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <h2 class="logo">My E-Portfolio</h2>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About Me</a></li>
      <li><a href="activities.php">My Activities</a></li>
      <li><a href="education.php">My Education</a></li>
      <li><a href="qualification.php">My Qualification</a></li>
      <li><a href="interest.php">My Interest</a></li>
      <li><a href="login.php">Admin Login</a></li>
    </ul>
  </div>

  <!-- Hero Section -->
  <div class="hero">
    <h1>Welcome to My E-Portfolio</h1>
    <p>Hello! My name is <strong>Nurul Insyirah Binti Izwan Araffad</strong>.  
       Explore my website to know more about me, my education journey, my activities, qualifications and interests.</p>
    <a href="about.php"><button>Get Started</button></a>
  </div>

  <!-- Footer -->
  <footer>
    <p>© 2025 Nurul Insyirah. All rights reserved.</p>
    <p>
      <a href="https://facebook.com" target="_blank">Facebook</a> |
      <a href="https://instagram.com" target="_blank">Instagram</a> 
    </p>
  </footer>

</body>
</html>
