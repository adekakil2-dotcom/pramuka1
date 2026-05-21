<?php
// Mulai sesi

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();



// Import file koneksi database
include 'koneksi.php'; 

$error = ''; 


// Cek apakah formulir telah dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['nama'] ?? '';  // ambil dari input name="nama"
    $password = $_POST['password'] ?? '';

    if ($koneksi->connect_error) {
        $error = "Koneksi database gagal: " . $koneksi->connect_error;
    } else {
        
        $query = "SELECT id_user, username, password, keterangan, status FROM user WHERE username = ? AND password = ?";
        $stmt = $koneksi->prepare($query);
        
        if ($stmt) {
            $stmt->bind_param("ss", $username, $password); // pakai $username bukan $nama
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows == 1) {
                $data_user = $result->fetch_assoc();
                $db_status = $data_user['status'];
                
                if ($db_status === 'ON') {
                    $_SESSION['loggedin'] = TRUE;
                    $_SESSION['nama'] = $data_user['username'];
                    $_SESSION['id_user'] = $data_user['id_user'];
                    $_SESSION['keterangan'] = $data_user['keterangan'];
                    $_SESSION['status'] = $db_status;
                    header("location: Vote_online.php"); 
                    exit;
                } else {
                    $error = "Akses Ditolak. Akun Anda terdaftar untuk Voting OFFLINE.";
                }
            } else {
                $error = "Username atau Password salah. Silakan coba lagi.";
            }
            $stmt->close();
        } else {
            $error = "Error: " . $koneksi->error;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem E-Voting</title>
    <link href="https://fonts.googleapis.com/css2?family=Special+Elite&display=swap" rel="stylesheet">
    <style>
        /* [Style CSS Anda di sini] */
        :root {
            --color-dark-bg: #121212;
            --color-card-bg: #1f1f1f;
            --color-border: #5a3e36;
            --color-accent: #c49e78;
            --color-text: #d0c8c0;
            --font-main: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            --font-special: 'Special Elite', monospace;
        }

        .poster-message-wrapper {
            width: 90%;
            max-width: 460px;
            margin-bottom: 25px; 
            text-align: center;
        }
        
        .poster-message {
            border: 3px double var(--color-accent); 
            padding: 20px 15px; 
            background-color: #2b2b2b; 
            box-shadow: 0 0 15px rgba(196, 158, 120, 0.6); 
            border-radius: 10px;
        }

        .poster-line {
            font-family: var(--font-special); 
            color: var(--color-text);
            font-size: 1.2rem; 
            line-height: 1.5;
            margin: 0;
            text-transform: uppercase;
        }

        .poster-tagline {
            font-family: var(--font-main);
            color: #a67c59; 
            font-size: 1rem; 
            font-weight: bold;
            margin-top: 15px;
        }

        body { 
            background-color: var(--color-dark-bg); 
            background-size: cover; 
            background-attachment: fixed;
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

        .login-container { 
            background-color: var(--color-card-bg); 
            border: 2px solid var(--color-border); 
            padding: 40px; 
            border-radius: 8px; 
            box-shadow: 4px 4px 12px rgba(0, 0, 0, 0.7), 0 0 10px var(--color-border);
            width: 380px; 
            position: relative;
            overflow: hidden;
            z-index: 10;
        }

        .login-container::before {
            content: "SECURE ACCESS";
            position: absolute;
            top: 7%;
            left: -4%;
            font-size: 1.8rem;
            font-weight: 700;
            color: rgba(196, 158, 120, 0.1); 
            transform: rotate(-25deg);
            letter-spacing: 3px;
            font-family: var(--font-special);
            pointer-events: none;
        }

        h2 { 
            font-family: var(--font-special);
            font-size: 2rem;
            font-weight: 700;
            text-align: center; 
            color: var(--color-accent); 
            margin-bottom: 25px;
            letter-spacing: 2px;
            text-shadow: 0 0 5px var(--color-border);
        }

        .form-group { 
            margin-bottom: 20px; 
            text-align: left;
        }

        label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: var(--color-text);
        }

        input[type="text"], input[type="password"] { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid var(--color-border); 
            border-radius: 4px; 
            box-sizing: border-box; 
            background-color: #2a2a2a; 
            color: var(--color-text);
            font-family: var(--font-special); 
        }
        input[type="text"]:focus, input[type="password"]:focus {
            border-color: var(--color-accent); 
            outline: none;
            box-shadow: 0 0 8px rgba(196, 158, 120, 0.5);
        }
        
        .btn-login { 
            background-color: var(--color-accent); 
            border-color: var(--color-accent); 
            color: var(--color-dark-bg); 
            padding: 12px 15px; 
            border-radius: 6px; 
            cursor: pointer; 
            width: 100%; 
            font-size: 1rem; 
            font-weight: 600;
            transition: background-color 0.3s, transform 0.1s;
            font-family: var(--font-main);
            letter-spacing: 1px;
        }
        .btn-login:hover {
            background-color: #a67c59; 
            border-color: #a67c59;
        }
        
        .error-message { 
            color: #ff6b6b; 
            text-align: center; 
            margin-bottom: 20px; 
            font-weight: bold;
            text-shadow: 0 0 4px rgba(255, 107, 107, 0.5);
            background-color: #440000;
            border: 1px solid red;
            padding: 10px;
        }
    </style>
</head>
<body>
    
    <div class="poster-message-wrapper">
        <div class="poster-message">
            <p class="poster-line">"Gunakan Hak Suara Anda,</p>
            <p class="poster-line">Tapi Jangan Gunakan Hak Suara</p>
            <p class="poster-line">yang Bukan Milik Anda"</p>
            <p class="poster-tagline">(Mari Berlatih Jujur)</p>
        </div>
    </div>
    <div class="login-container">
        <h2>ACCESS REQUIRED</h2>
        
        <?php 
        // Tampilkan pesan error jika ada
        if (!empty($error)) {
            echo '<p class="error-message">' . $error . '</p>';
        }
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            
            <div class="form-group">
                <label for="nama">NAMA PENGGUNA</label>
                <input type="text" id="nama" name="nama" required placeholder="USERNAME">
            </div>
            
            <div class="form-group">
                <label for="password">PASSWORD</label>
                <input type="password" id="password" name="password" required placeholder="KODE AKSES">
            </div>
            
            <button type="submit" class="btn-login">LOGIN</button>
        </form>
    </div>
</body>
</html>