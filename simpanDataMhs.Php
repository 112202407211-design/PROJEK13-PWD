<?php
include "koneksi.php";

// fungsi sanitasi
function bersih($data){
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

// ambil data dari form
$xnim = bersih($_POST['nim']);
$xnama = bersih($_POST['nama']);
$xtempat_lahir = bersih($_POST['tempat_lahir']);
$xtanggal_lahir = bersih($_POST['tanggal_lahir']);
$xjumlah_saudara = (int) $_POST['jumlah_saudara'];
$xalamat = bersih($_POST['alamat']);
$xkota = bersih($_POST['kota']);
$xjenis_kelamin = bersih($_POST['jenis_kelamin']);
$xstatuskeluarga = bersih($_POST['statuskeluarga']);

// proses hobi (array ke string)
$xhobi = "";
if(isset($_POST['hobi']) && is_array($_POST['hobi'])) {
    $xhobi = implode(", ", $_POST['hobi']);
}

$xemail = bersih($_POST['email']);
$xraw_password = bersih($_POST['password']);

// validasi password
if (empty($xraw_password) || strlen($xraw_password) < 10) {
    die("Password minimal 10 karakter.");
}

// hashing password
$xhashed_password = password_hash($xraw_password, PASSWORD_BCRYPT);

// INSERT tanpa kolom id (otomatis AUTO_INCREMENT)
$sql = "INSERT INTO mhs 
        (nim, nama, tempatLahir, tanggalLahir, jmlSaudara, alamat, kota, jenisKelamin, 
         StatusKeluarga, hobi, email, pass)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// prepared statement
$stmt = $koneksi->prepare($sql);
if ($stmt === false) {
    die("Error statement: " . $koneksi->error);
}

// binding sesuai tipe: s = string, i = integer
$stmt->bind_param("ssssisssssss",
    $xnim,
    $xnama,
    $xtempat_lahir,
    $xtanggal_lahir,
    $xjumlah_saudara,
    $xalamat,
    $xkota,
    $xjenis_kelamin,
    $xstatuskeluarga,
    $xhobi,
    $xemail,
    $xhashed_password
);

if ($stmt->execute()) {
    echo "Data berhasil disimpan.<br>";
    echo "<a href='tampilDataMhs.php'>Lihat Data</a>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$koneksi->close();
?>
