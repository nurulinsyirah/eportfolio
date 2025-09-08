<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }
include '../includes/db.php';

// Create
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $conn->query("INSERT INTO activities (title, description) VALUES ('$title','$desc')");
}

// Update
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $conn->query("UPDATE activities SET title='$title', description='$desc' WHERE id=$id");
}

// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM activities WHERE id=$id");
}

$result = $conn->query("SELECT * FROM activities");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Manage Activities</title>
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
  <h1>Manage Activities</h1>

  <div class="form-card">
    <h3>Add New Activity</h3>
    <form method="post">
      <p>Title:<br><input type="text" name="title" required></p>
      <p>Description:<br><textarea name="description"></textarea></p>
      <button type="submit" name="add">Add</button>
    </form>
  </div>

  <?php while ($row = $result->fetch_assoc()) { ?>
    <form method="post" class="form-card">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
      <p>Title:<br><input type="text" name="title" value="<?php echo $row['title']; ?>"></p>
      <p>Description:<br><textarea name="description"><?php echo $row['description']; ?></textarea></p>
      <button type="submit" name="update">Update</button>
      <a href="manage_activities.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this activity?')">Delete</a>
    </form>
  <?php } ?>
</div>

<footer>
  <p>Admin Panel © 2025</p>
</footer>

</body>
</html>
