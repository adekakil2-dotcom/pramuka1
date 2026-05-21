<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("location: online_login.php");
    exit;
}

// Cek status ON
if ($_SESSION['status'] !== 'ON') {
    header("location: online_login.php");
    exit;
}

$id_user_login = $_SESSION['id_user'];
$pesan_notifikasi = '';
$sudah_vote = FALSE;

// Cek apakah sudah vote berdasarkan id_user
$stmt_cek = $koneksi->prepare("SELECT id_vote FROM hasil_vote WHERE id_user = ?");
$stmt_cek->bind_param("i", $id_user_login);
$stmt_cek->execute();
$result_cek = $stmt_cek->get_result();

if ($result_cek->num_rows > 0) {
    $sudah_vote = TRUE;
}
$stmt_cek->close();

// Proses voting
if ($_SERVER["REQUEST_METHOD"] == "POST" && !$sudah_vote) {
    if (isset($_POST['id_calon'])) {
        $id_calon_pilih = (int) $_POST['id_calon'];
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $stmt_insert = $koneksi->prepare("INSERT INTO hasil_vote (id_user, id_calon, ip_address) VALUES (?, ?, ?)");

        if (!$stmt_insert) {
            $pesan_notifikasi = "Error: " . $koneksi->error;
        } else {
            $stmt_insert->bind_param("iis", $id_user_login, $id_calon_pilih, $ip_address);

            if ($stmt_insert->execute()) {
                // Update keterangan di tabel user jadi SUDAH
                $stmt_update = $koneksi->prepare("UPDATE user SET keterangan = 'SUDAH' WHERE id_user = ?");
                $stmt_update->bind_param("i", $id_user_login);
                $stmt_update->execute();
                $stmt_update->close();

                $_SESSION['keterangan'] = 'SUDAH';
                $stmt_insert->close();
                header("location: thanks.php");
                exit;
            } else {
                $pesan_notifikasi = "Gagal menyimpan suara: " . $stmt_insert->error;
            }
            $stmt_insert->close();
        }
    } else {
        $pesan_notifikasi = "Terjadi kesalahan pengiriman suara.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Pemilihan Suara</title>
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
            min-height: 100vh; 
            margin: 0; 
            padding: 20px;
        }
        
        h1 {
            font-family: var(--font-special);
            color: var(--color-accent);
            text-shadow: 0 0 5px var(--color-border);
            margin-bottom: 40px;
            text-align: center; 
        }

        .container {
            width: 90%;
            max-width: 1100px;
        }

        .kandidat-pilihan {
            display: flex;
            justify-content: center; 
            gap: 30px; 
            margin-bottom: 40px;
        }

        /* Modifikasi Card */
        .card {
            background-color: var(--color-card-bg);
            border: 2px solid var(--color-border);
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            width: 320px; 
            cursor: pointer; 
            transition: all 0.3s ease;
            box-shadow: 4px 4px 12px rgba(0, 0, 0, 0.7);
            display: flex; 
            flex-direction: column;
            align-items: center;
        }
        .card:hover {
             box-shadow: 0 8px 16px rgba(90, 62, 54, 0.8);
             transform: translateY(-5px);
        }

        .card.selected {
            border-color: var(--color-accent);
            box-shadow: 0 0 15px var(--color-accent);
            transform: scale(1.02);
        }
        
        /* Gaya Gambar Calon */
        .calon-img {
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            border-radius: 6px;
            margin-bottom: 15px;
            border: 1px solid var(--color-border);
            box-shadow: 0 0 8px rgba(196, 158, 120, 0.4);
        }

        /* Gaya Lingkaran Nomor Calon */
        .card-number-circle {
            width: 50px;
            height: 50px;
            line-height: 50px;
            border: 3px solid var(--color-accent);
            border-radius: 50%;
            margin: 10px 0 15px 0;
            background-color: rgba(196, 158, 120, 0.1);
            box-shadow: 0 0 8px var(--color-accent);
        }

        .card-number {
            font-size: 1.5rem; 
            font-family: var(--font-special);
            color: var(--color-accent);
            margin: 0;
        }

        .card-name {
            font-size: 1.1rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Hanya untuk memastikan pesan error/notifikasi tetap terlihat */
        .status-message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
            width: 100%;
        }
        .warning { background-color: #4e3838; border: 1px solid #7c6c6c; color: #d0c8c0; }

        .logout-link {
            color: var(--color-accent);
            text-decoration: none;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="">PILIH PASANGAN CALON PRADANA ANDA</h1>
        
        <?php 
        // Tampilkan notifikasi error hanya jika ada
        if (!empty($pesan_notifikasi)) {
            echo '<div class="status-message warning">' . htmlspecialchars($pesan_notifikasi) . '</div>';
        }
        ?>

        <?php if (!$sudah_vote): ?>

        <form method="POST" action="Vote_online.php" id="voteForm">
            <div class="kandidat-pilihan">
                
                <div class="card" data-id="1">
                    <img src="assets/img/gibran.jpg" alt="Foto Paslon 01" class="calon-img">
                    <div class="card-number-circle">
                        <p class="card-number">01</p>
                    </div>
                    <div>
                        <p class="card-name">Muhammad Gibran Al-Albar</p>
                    </div>
                </div>

                <div class="card" data-id="2">
                    <img src="assets/img/Deby.jpg" alt="Foto Paslon 02" class="calon-img">
                    <div class="card-number-circle">
                        <p class="card-number">02</p>
                    </div>
                    <div>
                        <p class="card-name">Deby Eka Putri Winata</p>
                    </div> 
                </div>

                <div class="card" data-id="3">
                    <img src="assets/img/Abin.jpg" alt="Foto Paslon 03" class="calon-img">
                    <div class="card-number-circle">
                        <p class="card-number">03</p>
                    </div>
                    <div>
                        <p class="card-name">Abin Ilham Ramadani</p>
                    </div>
                </div>
                
            </div>

            <input type="hidden" name="id_calon" id="id_calon_input" required>
            
            </form>

        <?php else: ?>
            <p class="status-message warning">Anda sudah menggunakan hak suara Anda.</p>
            <a href="login.php" class="btn-vote">LOGOUT</a>
        <?php endif; ?>

    </div>


    <script>
        const cards = document.querySelectorAll('.card');
        const idCalonInput = document.getElementById('id_calon_input');
        const voteForm = document.getElementById('voteForm');

        cards.forEach(card => {
            card.addEventListener('click', () => {
                // 1. Tambahkan efek visual
                cards.forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');
                
                // 2. Set nilai input tersembunyi
                idCalonInput.value = card.getAttribute('data-id');
                
                // 3. Langsung kirim formulir
                voteForm.submit(); 
            });
        });
    </script>
</body>
</html>