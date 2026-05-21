<?php
$host = "localhost";
$user = "root";
$pass = "adiek";
$database = "db_evoting";

// Gunakan OOP style agar kompatibel dengan kode login
$koneksi = new mysqli($host, $user, $pass, $database);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Gagal koneksi ke MySQL: " . $koneksi->connect_error);
}
?>