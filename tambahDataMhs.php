<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Mahasiswa</title>
</head>
<body>
<h2>Form Input Mahasiswa</h2>
<form action="simpanDataMhs.php" method="POST">
    NIM: <input type="text" name="nim" required><br><br>
    Nama: <input type="text" name="nama" required><br><br>
    Tempat Lahir: <input type="text" name="tempat_lahir" required><br><br>
    Tanggal Lahir: <input type="date" name="tanggal_lahir" required><br><br>
    Jumlah Saudara: <input type="number" name="jumlah_saudara" required><br><br>
    Alamat: <textarea rows="5" cols="50" name="alamat" required></textarea><br><br>
    
    Kota:
    <select name="kota" required>
        <option value="Semarang">Semarang</option>
        <option value="Solo">Solo</option>
        <option value="Brebes">Brebes</option>
        <option value="Kudus">Kudus</option>
        <option value="Demak">Demak</option>    
        <option value="Salatiga">Salatiga</option>
    </select>
    <br><br>
    Jenis Kelamin:
    <input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki
    <input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan
    <br><br>
    Status:
    <input type="radio" name="statuskeluarga" value="K" required> Kawin
    <input type="radio" name="statuskeluarga" value="BK" required> Belum Kawin
    <br><br>
    Hobi (boleh pilih lebih dari satu):<br>
    <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga<br>
    <input type="checkbox" name="hobi[]" value="Membaca"> Membaca<br>
    <input type="checkbox" name="hobi[]" value="Traveling"> Traveling<br>
    <input type="checkbox" name="hobi[]" value="Memasak"> Memasak<br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" value="Simpan Data">
</form>
</body>
</html>