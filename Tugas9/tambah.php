<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $kode = $_POST['kode_buku'];
    $judul = $_POST['judul_buku'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun_terbit'];
    $edisi = $_POST['edisi'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];

    $query = "INSERT INTO buku
    (kode_buku, judul_buku, penulis, penerbit,
    tahun_terbit, edisi, kategori, stok)
    VALUES
    ('$kode', '$judul', '$penulis', '$penerbit',
    '$tahun', '$edisi', '$kategori', '$stok')";

    mysqli_query($conn, $query);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Tambah Buku Baru</h1>

        <form method="POST">

            <label>Kode Buku</label>
            <input type="text" name="kode_buku" placeholder="Contoh: BK004" required>

            <label>Judul Buku</label>
            <input type="text" name="judul_buku" placeholder="Masukkan judul buku" required>

            <label>Penulis</label>
            <input type="text" name="penulis" placeholder="Nama penulis" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit" placeholder="Nama penerbit" required>

            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit" placeholder="Contoh: 2024" min="1901" max="2155" required>

            <label>Edisi</label>
            <input type="text" name="edisi" placeholder="Contoh: Edisi 1" required>

            <label>Kategori</label>
            <input type="text" name="kategori" placeholder="Contoh: Novel" required>

            <label>Stok</label>
            <input type="number" name="stok" placeholder="Jumlah stok" min="0" required>

            <button type="submit" name="simpan">Simpan Buku</button>

        </form>

        <a href="index.php">Kembali</a>

    </div>

</body>

</html>
