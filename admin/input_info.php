<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $admin = $_SESSION['username'];

  $sql = "INSERT INTO informasi (judul, isi_info, dibuat_oleh) VALUES ('$judul', '$isi_info', '$admin')";
  if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Informasi berhasil ditambahkan');window.location='view_info.php';</script>";
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Informasi</title>
</head>
<body>
  <h2>Tambah Informasi</h2>
  <form method="POST">
    <label>Judul:</label><br>
    <input type="text" name="judul" required><br>
    <label>Isi:</label><br>
    <textarea name="isi" required></textarea><br><br>
    <button type="submit">Simpan</button>
  </form>
</body>
</html>
