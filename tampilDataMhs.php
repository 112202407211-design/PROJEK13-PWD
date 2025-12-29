<?php
session_start();
        if (!isset($_SESSION['username']))  
            {
                header("Location: login.php");
                exit;
            }
    include "koneksi.php";
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $data = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY id DESC");

// NIM: A12.2024.07211 Nama: Alexandria Patricia
include 'koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY ID DESC");
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Data Mahasiswa</title>

        <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #555; padding: 10px; text-align: center; }
        th { background: white; color: black; }
        h2 { color: #3366cc; }
        a.btn { padding: 10px; background: #28a745; color: white; text-decoration: none; }
        </style>
    </head>
    <body>
        
        <h2>Daftar Data Mahasiswa</h2>
   
        <a href="tambahDataMhs.php">Tambah Data Baru</a>
        <br><br>
        <table border="1">
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jumlah Saudara</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>Jenis Kelamin</th>
                <th>Status Keluarga</th>
                <th>Hobi</th>
                <th>Email</th>
                <th colspan="2">Aksi</th>
            </tr>

            <?php
                $no = 1;
                while($row = mysqli_fetch_assoc($data)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['id'] ?></td>
                <td><?= $row['NIM'] ?></td>
                <td><?= $row['Nama'] ?></td>
                <td><?= $row['tempatLahir'] ?></td>
                <td><?= $row['tanggalLahir'] ?></td>
                <td><?= $row['jmlSaudara'] ?></td>
                <td><?= $row['alamat'] ?></td>
                <td><?= $row['kota'] ?></td> 
                <td><?= $row['jenisKelamin'] ?></td>
                <td><?= $row['StatusKeluarga'] ?></td>
                <td><?= $row['hobi'] ?></td>
                <td><?= $row['email'] ?></td>
                

                <td><a href="koreksidataMhs.php?kode=<?= $row['id'] ?>">Edit</a></td>
                <td><a href="hapusDataMhs.php?kode=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin menghapus data ini?')">Hapus</a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </body>
</html>