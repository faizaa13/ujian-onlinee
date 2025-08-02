<?php
session_start();
include "../config.php/config.php";

// Cek login siswa
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

// Proses submit jawaban
if (isset($_POST['submit'])) {
    $skor = 0;
    $sql = mysqli_query($conn, "SELECT * FROM soal");
    while ($s = mysqli_fetch_assoc($sql)) {
        $id = $s['id'];
        $jawaban = isset($_POST['jawaban'][$id]) ? $_POST['jawaban'][$id] : "";
        if ($jawaban == $s['jawaban']) {
            $skor++;
        }
    }

    $user_id = $_SESSION['id'];
    mysqli_query($conn, "INSERT INTO hasil (user_id, skor, tanggal) VALUES ('$user_id', '$skor', NOW())");

    echo "<script>alert('Ujian selesai! Skor Anda: $skor'); window.location='lihat_hasil.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kerjakan Ujian - Ujian Online Nuansa Alam</title>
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
            background: rgba(255, 255, 255, 0.92);
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
            text-align: center;
        }

        .container-box h2 {
            color: #4a772f;
            margin-bottom: 25px;
            font-size: 26px;
        }

        .soal-box {
            background: rgba(250, 250, 250, 0.98);
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            text-align: left;
            border: 2px dashed #88b04b;
        }

        .soal-box p {
            font-size: 18px;
            color: #333;
        }

        .soal-box label {
            display: block;
            padding: 8px 0;
            cursor: pointer;
            font-size: 16px;
        }

        button[type="submit"] {
            background-color: #88b04b;
            color: #fff;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
            margin-top: 20px;
            transition: background 0.3s;
        }

        button[type="submit"]:hover {
            background-color: #6b8e23;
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
        <h2>🌿 Kerjakan Ujian Online Nuansa Alam</h2>
        <form method="POST">
            <?php
            $sql = mysqli_query($conn, "SELECT * FROM soal ORDER BY id ASC");
            $no = 1;
            while ($s = mysqli_fetch_assoc($sql)) {
                echo "<div class='soal-box'>";
                echo "<p><b>$no.</b> ".htmlspecialchars($s['pertanyaan'])."</p>";
                echo "<label><input type='radio' name='jawaban[".$s['id']."]' value='A'> A. ".htmlspecialchars($s['opsi_a'])."</label>";
                echo "<label><input type='radio' name='jawaban[".$s['id']."]' value='B'> B. ".htmlspecialchars($s['opsi_b'])."</label>";
                echo "<label><input type='radio' name='jawaban[".$s['id']."]' value='C'> C. ".htmlspecialchars($s['opsi_c'])."</label>";
                echo "<label><input type='radio' name='jawaban[".$s['id']."]' value='D'> D. ".htmlspecialchars($s['opsi_d'])."</label>";
                echo "</div>";
                $no++;
            }
            ?>
            <button type="submit" name="submit">Kirim Jawaban</button>
        </form>
        <a href="index.php" class="btn-login">⬅️ Kembali ke Dashboard</a>
    </div>
</body>
</html>
