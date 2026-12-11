<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id'");
$buku = mysqli_fetch_assoc($data);

if (!$buku) {
    die("Data buku tidak ditemukan.");
}

if (isset($_POST['update'])) {

    $kode = $_POST['kode_buku'];
    $judul = $_POST['judul_buku'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun_terbit'];
    $edisi = $_POST['edisi'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];

    $query = "UPDATE buku SET
    kode_buku='$kode',
    judul_buku='$judul',
    penulis='$penulis',
    penerbit='$penerbit',
    tahun_terbit='$tahun',
    edisi='$edisi',
    kategori='$kategori',
    stok='$stok'
    WHERE id_buku='$id'";

    mysqli_query($conn, $query);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Edit Data Buku</h1>

        <form method="POST">

            <label>Kode Buku</label>
            <input type="text" name="kode_buku"
                value="<?php echo htmlspecialchars($buku['kode_buku']); ?>" required>

            <label>Judul Buku</label>
            <input type="text" name="judul_buku"
                value="<?php echo htmlspecialchars($buku['judul_buku']); ?>" required>

            <label>Penulis</label>
            <input type="text" name="penulis"
                value="<?php echo htmlspecialchars($buku['penulis']); ?>" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit"
                value="<?php echo htmlspecialchars($buku['penerbit']); ?>" required>

            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit"
                value="<?php echo $buku['tahun_terbit']; ?>" min="1901" max="2155" required>

            <label>Edisi</label>
            <input type="text" name="edisi"
                value="<?php echo htmlspecialchars($buku['edisi']); ?>" required>

            <label>Kategori</label>
            <input type="text" name="kategori"
                value="<?php echo htmlspecialchars($buku['kategori']); ?>" required>

            <label>Stok</label>
            <input type="number" name="stok"
                value="<?php echo $buku['stok']; ?>" min="0" required>

            <button type="submit" name="update">Update Buku</button>

        </form>

        <a href="index.php">Kembali</a>

    </div>

</body>

</html>
