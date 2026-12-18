<?php
include 'koneksi.php';
include 'auth.php';

$data = mysqli_query($conn, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>📚 Perpustakaan Digital</h1>
        <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

<a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
    Logout
</a>
        <p>Sistem Informasi Pengelolaan Data Buku</p>

        <a href="tambah.php" class="tambah">+ Tambah Buku</a>

        <h2>Daftar Koleksi Buku</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Edisi</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php while ($buku = mysqli_fetch_assoc($data)) { ?>

                <tr>
                    <td><?php echo $buku['id_buku']; ?></td>
                    <td><?php echo htmlspecialchars($buku['kode_buku']); ?></td>
                    <td><?php echo htmlspecialchars($buku['judul_buku']); ?></td>
                    <td><?php echo htmlspecialchars($buku['penulis']); ?></td>
                    <td><?php echo htmlspecialchars($buku['penerbit']); ?></td>
                    <td><?php echo $buku['tahun_terbit']; ?></td>
                    <td><?php echo htmlspecialchars($buku['edisi']); ?></td>
                    <td><?php echo htmlspecialchars($buku['kategori']); ?></td>
                    <td><?php echo $buku['stok']; ?></td>

                    <td>
                        <a href="edit.php?id=<?php echo $buku['id_buku']; ?>"
                            class="edit">Edit</a>

                        <a href="delete.php?id=<?php echo $buku['id_buku']; ?>"
                            class="hapus"
                            onclick="return confirm('Yakin ingin menghapus buku ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</body>

</html>
