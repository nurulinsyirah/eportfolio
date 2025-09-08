<?php
include 'includes/db.php';
$result = $conn->query("SELECT * FROM qualification");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Qualification</title>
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
    <h1>My Qualification</h1>
    <p>Skills & achievements</p>
  </div>

  <div class="section">
    <?php while ($row = $result->fetch_assoc()) { ?>
      <div class="card">
        <h2><?php echo $row['title']; ?> - <?php echo $row['institution']; ?> (<?php echo $row['year']; ?>)</h2>
        <p><?php echo $row['description']; ?></p>
      </div>
    <?php } ?>
  </div>

  <footer>
    <p>© 2025 Nurul Insyirah. All rights reserved.</p>
  </footer>

</body>
</html>
