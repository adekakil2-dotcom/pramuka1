<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
// Mulai sesi (diperlukan jika Anda menggunakan sesi untuk identifikasi pengguna)
// Import file koneksi database
include 'koneksi.php'; 

// Data pengguna yang sedang login (ambil dari sesi atau tetapkan nilai default 'OFFLINE')
// Sesuaikan bagian ini dengan cara Anda mengidentifikasi TPS/Pemilih.
$nama_user_login = "ONLINE"; // Menggunakan nilai default 'OFFLINE'

// Pastikan permintaan adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Pastikan data 'id_calon' dikirimkan
    if (isset($_POST['id_calon'])) {
        
        $id_calon_pilih = (int) $_POST['id_calon']; 

        // Query untuk menyimpan suara ke tabel 'vote'
        // PENTING: Untuk keamanan, gunakan prepared statements, 
        // tapi untuk tujuan ini, kita asumsikan input sudah di-sanitize (intval).
        $insert_query = "INSERT INTO vote (nama_user, id_calon) VALUES ('$nama_user_login', $id_calon_pilih)";
        
        // Atur header untuk merespons dalam format JSON
        header('Content-Type: application/json');

        if (mysqli_query($koneksi, $insert_query)) {
            // Beri respons sukses
            echo json_encode(['status' => 'success', 'message' => 'Suara berhasil disimpan!']);
        } else {
            // Beri respons error jika gagal menyimpan ke database
            http_response_code(500); // Kode status 500: Internal Server Error
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan suara ke database. ' . mysqli_error($koneksi)]);
        }
        
    } else {
        // Beri respons error jika data tidak lengkap
        http_response_code(400); // Kode status 400: Bad Request
        echo json_encode(['status' => 'error', 'message' => 'ID Kandidat tidak ditemukan.']);
    }
    
} else {
    // Beri respons error jika bukan POST request
    http_response_code(405); // Kode status 405: Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Metode permintaan tidak diizinkan.']);
}

exit; // Hentikan semua proses PHP setelah merespons
?>