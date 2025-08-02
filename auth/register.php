<?php
include "../config.php/config.php";

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = mysqli_query($conn, "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password', 'siswa')");
    if ($query) {
        header("Location: login.php");
    } else {
        $error = "Gagal mendaftar!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Ujian Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container-box">
        <h2>Register Akun Siswa</h2>
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required><br>
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit" name="register">Register</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
