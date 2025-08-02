<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container-box">
        <h2>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h2>
        <a href="ujian.php" class="btn-login">Kerjakan Ujian</a>
        <a href="hasil.php" class="btn-login">Lihat Hasil Saya</a>
        <a href="../auth/logout.php" class="btn-login">Logout</a>
    </div>
</body>
</html>
