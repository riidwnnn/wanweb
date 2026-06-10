<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tugas cek kategori usia</title>
</head>
<body>

<h3>Cek Kategori Usia Mahasiswa</h3>

<form method="POST">
    Nama : <input type="text" name="nama" placeholder="Masukkan Nama" required><br><br>
    Umur : <input type="number" name="umur" placeholder="Masukkan umur" required><br><br>
    <button type="submit" name="submit">Cek</button>
</form>

<hr>

<?php
// post input
if (isset($_POST['submit'])) {

    // data input
    $nama = $_POST['nama'];
    $umur = (int) $_POST['umur'];

    // cek kategori 
    if ($umur < 13) {
        $kategori = "Anak-anak";
    } elseif ($umur >= 13 && $umur <= 17) {
        $kategori = "Remaja";
    } elseif ($umur >= 18 && $umur <= 59) {
        $kategori = "Dewasa";
    } else {
        $kategori = "Lansia";
    }

    //  hasil cek
    echo "<p>Nama : $nama</p>";
    echo "<p>Umur : $umur tahun</p>";
    echo "<p>Kategori Usia : <strong>$kategori</strong></p>";
}
?>

</body>
</html>