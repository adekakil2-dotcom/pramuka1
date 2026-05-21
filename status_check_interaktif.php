<?php
// Mulai sesi
session_start();

// Cek Autentikasi
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("location: online_login.php");
    exit;
}

$nama_user = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengecekan Status Vote</title>
    <link href="https://fonts.googleapis.com/css2?family=Special+Elite&display=swap" rel="stylesheet">
    <style>
        /* CSS Disesuaikan dengan Tema Special Elite/Gelap */
        :root {
            --color-dark-bg: #121212;
            --color-card-bg: #1f1f1f;
            --color-border: #5a3e36;
            --color-accent: #c49e78;
            --color-text: #d0c8c0;
            --font-main: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            --font-special: 'Special Elite', monospace;
        }

        body { 
            background-color: var(--color-dark-bg); 
            color: var(--color-text);
            font-family: var(--font-main);
            display: flex; 
            flex-direction: column;
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }

        .check-container {
            background-color: var(--color-card-bg);
            border: 2px solid var(--color-border);
            border-radius: 8px;
            padding: 50px;
            text-align: center;
            box-shadow: 4px 4px 12px rgba(0, 0, 0, 0.7);
            width: 450px;
        }

        h1 {
            font-family: var(--font-special);
            color: var(--color-accent);
            text-shadow: 0 0 5px var(--color-border);
            margin-bottom: 20px;
            font-size: 1.8rem;
        }

        p {
            font-size: 1.1rem;
            margin-bottom: 40px;
            line-height: 1.5;
        }

        .button-group {
            display: flex;
            justify-content: space-around;
            gap: 20px;
        }

        .btn-status {
            flex-grow: 1;
            padding: 15px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 1rem;
            transition: background-color 0.3s;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
        }

        .btn-belum {
            background-color: var(--color-accent);
            color: var(--color-dark-bg);
            border: 1px solid var(--color-accent);
        }
        .btn-belum:hover {
            background-color: #a67c59;
        }

        .btn-sudah {
            background-color: #3f3f3f; /* Warna abu-abu yang lebih pasif */
            color: var(--color-text);
            border: 1px solid #777;
        }
        .btn-sudah:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <div class="check-container">
        <h1>STATUS HAK SUARA</h1>
        <p>Selamat datang, <?php echo htmlspecialchars($nama_user); ?>.<br>Mohon konfirmasi status pemungutan suara Anda.</p>
        
        <div class="button-group">
            <a href="check_status.php" class="btn-status btn-sudah">Saya SUDAH Menggunakan Hak Suara</a>
            <a href="check_status.php" class="btn-status btn-belum">Saya BELUM Menggunakan Hak Suara</a>
        </div>
        
        <p style="margin-top: 30px; font-size: 0.9rem; color: #888;">*Sistem akan memverifikasi status Anda di database setelah tombol ditekan.</p>
    </div>
</body>
</html>

