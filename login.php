<?php
session_start();

// Jika sudah login, langsung ke halaman utama
if (isset($_SESSION['username'])) {
    header("Location: tampildatamhs.php");
    exit;
}

require_once "koneksi.php";

$error = "";

// Cek apakah form sudah dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Mengambil data dari form dengan pengecekan agar tidak error undefined
    $nim      = isset($_POST['nim']) ? trim($_POST['nim']) : "";
    $password = isset($_POST['passw']) ? trim($_POST['passw']) : "";

    if (!empty($nim) && !empty($password)) {

        // SESUAI GAMBAR: Tabel='mhs', Kolom='NIM', 'Nama', 'pass'
        $sql = "SELECT NIM, Nama, pass FROM mhs WHERE NIM = ? LIMIT 1";
        
        $stmt = mysqli_prepare($koneksi, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $nim);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) === 1) {
                $data = mysqli_fetch_assoc($result);

                // Verifikasi Password 
                // Catatan: Ini menggunakan password_verify (untuk password yang di-hash)
                if (password_verify($password, $data['pass'])) {
                    
                    // Set Session
                    $_SESSION['username'] = $data['NIM'];
                    $_SESSION['nama']     = $data['Nama']; 
                    
                    header("Location: tampildatamhs.php");
                    exit;
                } else {
                    // JIKA password_verify gagal, coba cek teks biasa (hanya untuk testing)
                    if ($password === $data['pass']) {
                        $_SESSION['username'] = $data['NIM'];
                        $_SESSION['nama']     = $data['Nama'];
                        header("Location: tampildatamhs.php");
                        exit;
                    } else {
                        $error = "Password yang Anda masukkan salah.";
                    }
                }
            } else {
                $error = "NIM tidak ditemukan.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Terjadi kesalahan query database.";
        }
    } else {
        $error = "NIM dan Password wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f7f6;
            font-family: sans-serif;
        }
        .container-small {
            width: 100%;
            max-width: 400px;
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container-small">
    <div class="card">
        <h2 style="text-align:center;">Login Sistem</h2>
        <p style="text-align:center; color:#666; margin-bottom:20px;">Masukkan NIM dan Password Anda</p>

        <?php if (!empty($error)) : ?>
            <div style="background:#ffe3e3; color:#e03131; padding:10px; border-radius:4px; margin-bottom:15px; font-size:14px; text-align:center;">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" placeholder="Masukkan NIM..." required autofocus>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="passw" placeholder="Masukkan Password..." required>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; margin-top:10px;">Masuk</button>
        </form>
        
        <div style="text-align:center; margin-top:15px; font-size:13px;">
            Belum punya akun? <a href="tambahdatamhs.php" style="color:#007bff; text-decoration:none;">Daftar di sini</a>
        </div>
    </div>
</div>

</body>
</html>