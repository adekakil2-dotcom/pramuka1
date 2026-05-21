<?php
// Mulai sesi
session_start();

// Import koneksi
include 'koneksi.php'; 

// 1. Cek Autentikasi
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("location: login.php");
    exit;
}

// Data pengguna yang sedang login
$nama_user_login = $_SESSION['nama'];

// 2. Cek Status Voting di Database
// Perintah untuk mencari apakah user sudah ada di tabel 'vote'
$cek_vote_query = "SELECT id_vote FROM vote WHERE nama_user = '$nama_user_login'";
$result_cek = mysqli_query($koneksi, $cek_vote_query);

if (mysqli_num_rows($result_cek) > 0) {
    
    // User SUDAH VOTE, arahkan ke halaman terima kasih
    header("location: thanks.php");
    exit;
    
} else {
    
    // User BELUM VOTE, arahkan ke halaman voting
    header("location: vote.php");
    exit;
}

?>