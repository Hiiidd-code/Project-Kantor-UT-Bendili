<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
  $data = mysqli_fetch_assoc($query);

  if ($data && password_verify($password, $data['password'])) {
    if ($data['status'] == 'admin') {
      $_SESSION['username'] = $data['username'];
      $_SESSION['status'] = 'admin';
      header("Location: admin/dashboard_admin.php");
    } else {
      echo "<script>alert('Akses ditolak, hanya admin yang bisa login');</script>";
    }
  } else {
    echo "<script>alert('Username atau password salah');</script>";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login Admin - UT Bendili</title>
</head>
<body>
  <h2>Login Admin</h2>
  <form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br>
    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
  </form>
</body>
</html>
