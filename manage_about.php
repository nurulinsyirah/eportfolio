<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }
include '../includes/db.php';

// Update
if (isset($_POST['update'])) {
    $id        = $_POST['id'];
    $name      = $_POST['name'];
    $age       = $_POST['age'];
    $birthdate = $_POST['birthdate'];
    $origin    = $_POST['origin'];
    $email     = $_POST['email'];

    $sql = "UPDATE about_me 
            SET name='$name', age='$age', birthdate='$birthdate', origin='$origin', email='$email' 
            WHERE id=$id";
    $conn->query($sql);
}

$result = $conn->query("SELECT * FROM about_me LIMIT 1");
$data   = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Manage About Me</title>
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
  <h1>Manage About Me</h1>
  <form method="post" class="form-card">
    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

    <p>Name:<br><input type="text" name="name" value="<?php echo $data['name']; ?>" required></p>
    <p>Age:<br><input type="text" name="age" value="<?php echo $data['age']; ?>"></p>
    <p>Birthdate:<br><input type="text" name="birthdate" value="<?php echo $data['birthdate']; ?>"></p>
    <p>Origin:<br><input type="text" name="origin" value="<?php echo $data['origin']; ?>"></p>
    <p>Email:<br><input type="email" name="email" value="<?php echo $data['email']; ?>"></p>

    <button type="submit" name="update">Update Info</button>
  </form>
</div>

<footer>
  <p>Admin Panel © 2025</p>
</footer>

</body>
</html>
