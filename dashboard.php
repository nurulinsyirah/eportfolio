<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

  <div class="navbar">
    <h2>Admin Panel</h2>
    <ul>
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </div>

  <div class="admin-container">
    <h1>Welcome, Admin</h1>
    <p>Manage your portfolio content:</p>
    <div class="admin-links">
      <a href="manage_about.php">Manage About Me</a>
      <a href="manage_education.php">Manage Education</a>
      <a href="manage_activities.php">Manage Activities</a>
      <a href="manage_qualification.php">Manage Qualification</a>
      <a href="manage_interest.php">Manage Interest</a>
    </div>
  </div>

  <footer>
    <p>Admin Panel © 2025</p>
  </footer>

</body>
</html>
