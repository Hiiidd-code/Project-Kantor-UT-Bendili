<?php
session_start();
include '../koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM informasi ORDER BY id_info DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Data Informasi</title>
</head>
<body>
  <h2>Data Informasi</h2>
  <a href="dashboard_admin.php">Kembali ke Dashboard</a>
  <table border="1" cellpadding="5" cellspacing="0">
    <tr>
      <th>No</th>
      <th>Judul</th>
      <th>Isi</th>
      <th>Tanggal</th>
      <th>Dibuat Oleh</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= $row['judul']; ?></td>
      <td><?= $row['isi_info']; ?></td>
      <td><?= $row['tanggal']; ?></td>
      <td><?= $row['dibuat_oleh']; ?></td>
    </tr>
    <?php } ?>,
  </table>
</body>
</html>
