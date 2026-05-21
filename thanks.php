<?php
session_start();
// Cek autentikasi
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
    <title>Terima Kasih</title>
    <link href="https://fonts.googleapis.com/css2?family=Special+Elite&display=swap" rel="stylesheet">
    <style>
        /* Gaya Sesuai Tema (Dipersingkat) */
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

        .message-box {
            background-color: var(--color-card-bg);
            border: 2px solid var(--color-border);
            border-radius: 8px;
            padding: 50px;
            text-align: center;
            box-shadow: 4px 4px 12px rgba(0, 0, 0, 0.7);
        }

        h1 {
            font-family: var(--font-special);
            color: var(--color-accent);
            text-shadow: 0 0 5px var(--color-border);
            margin-bottom: 20px;
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .btn-logout {
            background-color: var(--color-accent);
            color: var(--color-dark-bg);
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <h1>TERIMA KASIH TELAH BERPARTISIPASI!</h1>
        <p>Halo, <?php echo htmlspecialchars($nama_user); ?>!</p>
        <p>Hak suara Anda telah berhasil dicatat. <br>Anda hanya dapat memilih satu kali.</p>
        <a href="online_login.php" class="btn-logout">LANJUT KE HOMEPAGE</a>
    </div>
</body>
</html>