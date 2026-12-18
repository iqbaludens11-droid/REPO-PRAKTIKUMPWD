<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_perpus";

$conn = mysqli_connect("localhost", "root", "", "db_perpustakaan");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
