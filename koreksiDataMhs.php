<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sistem Informasi Akademik::Edit Data Mahasiswa</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="bootstrap-5.3.8/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <script src="bootstrap-5.3.8/js/bootstrap.js"></script>
    <style> 
>
        body {
            margin-left: 100px;
            margin-top: 50px;
        }
        h1{
            padding-bottom: 50px;
        }

    </style>
</head>
<body>
    <?php
    require "koneksi.php";
    $id = $_GET['kode'];
    $sql="SELECT * from mhs where id='$id'";
    $qry=mysqli_query($koneksi,$sql);
    $row1=mysqli_fetch_assoc($qry);
    ?>

<!---Form yang dapat menampilkan data pada masing2 isian,
dan sekaligus digunakan untuk memperbaiki apabila ada yang diperbaiki-->
<h1> Formulir pendataan Mahasiswa</h1>
<form action="simpanekoreksiDataMhs.php" method="POST">

    NIM: 
    <input type="text" name="NIM" id="NIM" value="<?php echo $row1['NIM']; ?>">
    <br>

    Nama:
    <input type="text" name="Nama" id="Nama" value="<?php echo $row1['Nama']; ?>">
    
    Tempat Lahir:
    <input type="text" name="tempat_lahir" id="tempat_lahir" value="<?php echo $row1['tempatLahir']; ?>">
    <br>

    Tanggal Lahir:
    <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?php echo $row1['tanggalLahir']; ?>">
    <br>

    Jumlah Saudara:
    <input type="number" name="jumlah_saudara" id="jumlah_saudara" value="<?php echo $row1['jmlSaudara']; ?>">
    
    Alamat
    <input type="text" name="alamat" id="alamat" value="<?php echo $row1['alamat']; ?>">
    <br>

    <select> name="kota" id="kota">
        <option value="Semarang" <?php if($row1['kota']=='Semarang') echo 'selected'; ?>>Semarang</option>
        <option value="Solo" <?php if($row1['kota']=='Solo') echo 'selected'; ?>>Solo</option>
        <option value="Brebes" <?php if($row1['kota']=='Brebes') echo 'selected'; ?>>Brebes</option>
        <option value="Kudus" <?php if($row1['kota']=='Kudus') echo 'selected'; ?>>Kudus</option>
    </select>

    <br>
Jenis Kelamin
<input type="radio" name="jenisKelamin" value="Pria" <?= ($row1['jenisKelamin']=='Pria') ? 'checked' : ''; ?>>Pria
<input type="radio" name="jenisKelamin" value="Wanita" <?= ($row1['jenisKelamin']=='Wanita') ? 'checked' : ''; ?>>Wanita
<br>
Status Keluarga
<input type="radio" name="StatusKeluarga" value="Belum Menikah" <?= ($row1['StatusKeluarga']=='Belum Menikah') ? 'checked' : ''; ?>>Belum Menikah
<input type="radio" name="StatusKeluarga" value="Menikah" <?= ($row1['StatusKeluarga']=='Menikah') ? 'checked' : ''; ?>>Menikah
<br>

<?php
$hobi_dr_db = $row1['hobi'];
$hobi_array = explode(',', $hobi_dr_db);
$semua_hobi = ["Membaca", "Olahraga", "Musik", "Traveling"];
foreach ($semua_hobi as $hobi) {
$is_checked = in_array($hobi, $hobi_array) ? 'checked' : '';
echo "<input type='checkbox' name='hobi[]' value='$hobi' $is_checked>";
echo "<label>$hobi</label><br>";
}
?>

<br>
Email:
<input type="email" name="email" id="email" value="<?php echo $row1['email']?>">
<br>
<input type="Submit" id="Submit" value="Submit">
<input type="hidden" name="id" value ="<?php echo $id ?>">
</form>
</body>
</html>