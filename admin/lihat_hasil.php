<?php
session_start();
include "../config.php/config.php";

// Cek jika bukan siswa
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil hasil ujian user ini
$user_id = $_SESSION['id'];
$query = mysqli_query($conn, "
    SELECT skor, tanggal 
    FROM hasil 
    WHERE user_id = '$user_id' 
    ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Ujian Saya - Ujian Online Nuansa Alam</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Comic Sans MS', 'Fredoka One', cursive;
            background: url('../assets/img/bg.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .container-box {
            background: rgba(255,255,255,0.95);
            max-width: 700px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }
        h2 {
            color: #4a772f;
            margin-bottom: 20px;
        }
        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
            font-size: 16px;
        }
        th {
            background: #88b04b;
            color: white;
        }
        .btn-login {
            display: inline-block;
            margin-top: 15px;
            color: #4a772f;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-login:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container-box">
        <h2>📊 Hasil Ujian Saya</h2>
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
        <a href="index.php" class="btn-login">⬅️ Kembali ke Dashboard</a>
    </div>
</body>
</html>
