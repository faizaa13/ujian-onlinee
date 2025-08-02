<?php
session_start();
include "../config/config.php";

// Cek jika bukan admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $opsi_a = mysqli_real_escape_string($conn, $_POST['opsi_a']);
    $opsi_b = mysqli_real_escape_string($conn, $_POST['opsi_b']);
    $opsi_c = mysqli_real_escape_string($conn, $_POST['opsi_c']);
    $opsi_d = mysqli_real_escape_string($conn, $_POST['opsi_d']);
    $jawaban = $_POST['jawaban'];

    $query = "INSERT INTO soal (pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban)
              VALUES ('$pertanyaan', '$opsi_a', '$opsi_b', '$opsi_c', '$opsi_d', '$jawaban')";
    mysqli_query($conn, $query);

    echo "<script>alert('Soal berhasil ditambahkan!'); window.location='tambah_soal.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Soal - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container-box">
        <h2>Tambah Soal Baru</h2>
        <form method="POST">
            <textarea name="pertanyaan" placeholder="Tulis pertanyaan..." required style="width:90%;height:80px;border-radius:10px;padding:10px;"></textarea><br>
            <input type="text" name="opsi_a" placeholder="Opsi A" required><br>
            <input type="text" name="opsi_b" placeholder="Opsi B" required><br>
            <input type="text" name="opsi_c" placeholder="Opsi C" required><br>
            <input type="text" name="opsi_d" placeholder="Opsi D" required><br>
            <select name="jawaban" required style="padding:10px; border-radius:10px; width:95%; margin-top:10px;">
                <option value="">Pilih Kunci Jawaban</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
            </select><br>
            <button type="submit" name="submit">Tambah Soal</button>
        </form>
    </div>
</body>
</html>
