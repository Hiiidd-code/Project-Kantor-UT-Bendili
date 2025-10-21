<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'admin') {
  header("Location: ../login.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Admin - UT Bendili</title>
</head>
<body>
  <h2>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
  <a href="input_info.php">Tambah Informasi</a> |
  <a href="view_info.php">Lihat Informasi</a> |
  <a href="../logout.php">Logout</a>
</body>
</html>
