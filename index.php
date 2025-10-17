<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM informasi ORDER BY id_info DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Informasi Kantor UT Bendili</title>
</head>
<body>
  <h2>Informasi Terbaru</h2>
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div style="border:1px solid #ddd; padding:10px; margin:10px;">
      <h3><?= $row['judul']; ?></h3>
      <p><?= $row['isi_info']; ?></p>
      <small><?= $row['tanggal']; ?> | oleh <?= $row['dibuat_oleh']; ?></small>
    </div>
  <?php } ?>
</body>
</html>
