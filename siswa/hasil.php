<?php
session_start();
include "../config.php/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];
$query = mysqli_query($conn, "SELECT * FROM hasil WHERE user_id='$user_id' ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Saya - Ujian Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container-box">
        <h2>Hasil Ujian Saya</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Skor</th>
                <th>Tanggal Ujian</th>
            </tr>
            <?php
            $no = 1;
            while ($data = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>".$no++."</td>";
                echo "<td>".$data['skor']."</td>";
                echo "<td>".$data['tanggal']."</td>";
                echo "</tr>";
            }
            ?>
        </table>
        <a href="index.php" class="btn-login">Kembali ke Dashboard</a>
    </div>
</body>
</html>
