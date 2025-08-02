<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container-box">
        <h2>Dashboard Admin</h2>
        <a href="tambah_soal.php" class="btn-login">Tambah Soal</a>
        <a href="lihat_hasil.php" class="btn-login">Lihat Hasil Ujian</a>
        <a href="../auth/logout.php" class="btn-login">Logout</a>
    </div>
</body>
</html>
