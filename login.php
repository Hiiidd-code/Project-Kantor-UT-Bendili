<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        // jika password tidak di-hash
        if ($password == $data['password']) {
            if ($data['status'] == 'admin') {
                $_SESSION['username'] = $data['username'];
                $_SESSION['status']   = $data['status'];
                header("Location: admin/dashboard_admin.php");
                exit;
            } else {
                echo "<script>alert('Hanya admin yang bisa login');</script>";
            }
        } else {
            echo "<script>alert('Password salah');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
  <title>Login Admin - UT Bendili</title>
  <style>
    body {
      font-family: Arial;
      background: #f7f7f7;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    form {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 300px;
    }
    input {
      width: 100%;
      padding: 8px;
      margin: 6px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      width: 100%;
      background: #ffcc00;
      border: none;
      padding: 8px;
      cursor: pointer;
      border-radius: 5px;
    }
  </style>
</head>
<body>
  <form method="POST">
    <h3>Login Admin</h3>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
</body>
</html>
