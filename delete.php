
<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "DELETE FROM buku WHERE id_buku='$id'");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus buku!";
}
?>
