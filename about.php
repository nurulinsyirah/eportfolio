<?php
include 'includes/db.php';
$result = $conn->query("SELECT * FROM about_me LIMIT 1");
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Me</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="navbar">
    <h2>My E-Portfolio</h2>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About Me</a></li>
      <li><a href="education.php">Education</a></li>
      <li><a href="activities.php">Activities</a></li>
      <li><a href="qualification.php">Qualification</a></li>
      <li><a href="interest.php">Interest</a></li>
    </ul>
  </div>

  <div class="hero">
    <h1>About Me</h1>
    <p>Get to know me better</p>
  </div>

  <div class="section">
    <h2><?php echo $data['name']; ?></h2>
    <p><strong>Age:</strong> <?php echo $data['age']; ?></p>
    <p><strong>Birthdate:</strong> <?php echo $data['birthdate']; ?></p>
    <p><strong>Origin:</strong> <?php echo $data['origin']; ?></p>
    <p><strong>Email:</strong> <?php echo $data['email']; ?></p>
  </div>

  <footer>
    <p>© 2025 Nurul Insyirah. All rights reserved.</p>
  </footer>

</body>
</html>
