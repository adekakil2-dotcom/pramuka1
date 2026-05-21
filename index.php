<?php
include "koneksi.php";

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT * FROM calon";
$result = mysqli_query($koneksi, $sql);

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MUSPEN PANJI SATRIA WIBAWA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Special+Elite&display=swap" rel="stylesheet" />
  <style>
    body {
      position: relative;
      background-color: #121212;
      background-image: url("logo.png");
      background-size: cover;
      background-attachment: fixed;
      color: #d0c8c0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      z-index: 1;
      overflow: hidden;
    }
    body::before {
      content: "";
      position: fixed;
      top: 50%;
      left: 48%;
      transform: translate(-50%, -50%);
      width: 1000px;
      height: 1000px;
      background: url('assets/img/logopsw.png') no-repeat center center;
      background-size: contain;
      opacity: 0.15;
      pointer-events: none;
      z-index: 0;
      filter: drop-shadow(0 0 2px #c49e78) drop-shadow(0 0 4px #c49e78);
      mix-blend-mode: screen;
    }

    .navbar {
      background-color: #1c1c1c !important;
      border-bottom: 2px solid #5a3e36;
    }
    .navbar-brand {
      font-weight: 600;
      color: #c49e78 !important;
      letter-spacing: 1.5px;
      font-family: 'Special Elite', monospace;
    }
    .nav-link {
      color: #d0c8c0 !important;
      font-weight: 500;
      transition: color 0.3s ease;
    }
    .nav-link:hover,
    .nav-link.active {
      color: #c49e78 !important;
      text-shadow: 0 0 5px #5a3e36;
    }
    h1 {
      font-family: 'Special Elite', monospace;
      font-size: 2.3rem;
      font-weight: 700;
      margin-bottom: 1rem;
      color: #c49e78;
      text-align: center;
      letter-spacing: 2px;
    }
    .logo-section {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 3rem;
      margin-bottom: 3rem;
      flex-wrap: wrap;
    }
    .logo-wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .logo-wrapper-osis {
      width: 150px;
      height: 150px;
    }
    .logo-wrapper-mpk {
      width: 105px;
      height: 105px;
    }
    .detective-logo {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
      filter: drop-shadow(0 0 8px rgba(196, 158, 120, 0.5));
      transition: transform 0.3s ease, filter 0.3s ease;
      cursor: default;
    }
    .detective-logo:hover {
      transform: scale(1.15);
      filter: drop-shadow(0 0 12px rgba(196, 158, 120, 0.8));
    }
    @media (max-width: 768px) {
      .logo-wrapper-osis { width: 90px; height: 90px; }
      .logo-wrapper-mpk { width: 115px; height: 115px; }
      .logo-section { gap: 2rem; }
    }
    .calon-card {
      background: #1f1f1f;
      border: 2px solid #5a3e36;
      border-radius: 8px;
      padding: 1rem;
      position: relative;
      overflow: hidden;
      box-shadow: 4px 4px 12px rgba(0, 0, 0, 0.7);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: center;
      width: 100%;
      max-width: 320px;
      margin: 0 auto;
    }
    .calon-card::before {
      content: "PANJI SATRIA WIBAWA";
      position: absolute;
      top: 20px;
      left: -40px;
      font-size: 2rem;
      font-weight: 700;
      color: rgba(196, 158, 120, 0.15);
      transform: rotate(-25deg);
      letter-spacing: 3px;
      font-family: 'Special Elite', monospace;
      pointer-events: none;
    }
    .calon-card:hover {
      transform: rotate(-1deg) scale(1.03);
      box-shadow: 0 8px 16px rgba(90, 62, 54, 0.8);
    }
    .calon-img {
      border-radius: 6px;
      object-fit: cover;
      width: 100%;
      height: auto;
      margin-bottom: 1rem;
      border: 1px solid #5a3e36;
      box-shadow: 0 0 8px rgba(196, 158, 120, 0.4);
    }
    .calon-card h5 {
      font-family: 'Special Elite', monospace;
      font-size: 1.2rem;
      text-transform: uppercase;
      text-align: center;
      color: #c49e78;
      margin: 0;
      width: 100%;
    }
    .modal-content {
      background-color: #1c1c1c;
      color: #d0c8c0;
      border: 2px solid #5a3e36;
    }
    .modal-header,
    .modal-footer {
      border-color: #5a3e36;
    }
    .modal-title {
      font-weight: 700;
      color: #c49e78;
      font-family: 'Special Elite', monospace;
    }
    .btn-primary {
      background-color: #c49e78;
      border-color: #c49e78;
      color: #121212;
      font-weight: 600;
    }
    .btn-primary:hover {
      background-color: #a67c59;
      border-color: #a67c59;
    }

    /* ===== EAGLE LOADER ===== */
    #preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-color: #121212;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      color: #c49e78;
      font-family: 'Special Elite', monospace;
      gap: 16px;
      opacity: 1;
      transition: opacity 0.8s ease-out;
    }

    .eagle-loader svg {
      width: 220px;
      height: 130px;
      filter: drop-shadow(0 0 6px #c49e78);
    }

    .wing-l {
      transform-origin: 340px 210px;
      animation: flap-l 0.9s ease-in-out infinite;
    }
    .wing-r {
      transform-origin: 340px 210px;
      animation: flap-r 0.9s ease-in-out infinite;
    }
    @keyframes flap-l {
      0%, 100% { transform: rotate(0deg); }
      50%       { transform: rotate(18deg); }
    }
    @keyframes flap-r {
      0%, 100% { transform: rotate(0deg); }
      50%       { transform: rotate(-18deg); }
    }

    .body-float {
      transform-origin: 340px 210px;
      animation: float 0.9s ease-in-out infinite;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50%       { transform: translateY(6px); }
    }

    .dot { animation: blink 0.9s ease-in-out infinite; }
    .d2  { animation-delay: 0.3s; }
    .d3  { animation-delay: 0.6s; }
    @keyframes blink {
      0%, 100% { opacity: 0.15; }
      50%       { opacity: 1; }
    }

    .loading-text {
      font-size: 1.1rem;
      font-weight: 600;
      letter-spacing: 2px;
      text-shadow: 0 0 6px #a67c59;
      animation: glow 2s ease-in-out infinite alternate;
    }
    @keyframes glow {
      0%   { text-shadow: 0 0 6px #a67c59; }
      100% { text-shadow: 0 0 12px #c49e78; }
    }

    @media (max-width: 768px) {
      .eagle-loader svg { width: 160px; height: 95px; }
      .loading-text { font-size: 0.95rem; }
    }
    /* ===== END EAGLE LOADER ===== */
  </style>
</head>
<body>

  <!-- Preloader -->
  <div id="preloader">
    <div class="eagle-loader">
      <svg viewBox="0 0 680 400" xmlns="http://www.w3.org/2000/svg">
        <!-- Sayap kiri -->
        <g class="wing-l">
          <path d="M340 210 C310 195, 265 178, 215 185 C240 192, 268 196, 290 200 C265 200, 238 208, 218 220 C242 215, 270 210, 295 208 C275 215, 260 225, 258 234 C272 225, 300 214, 320 208 L340 210Z"
            fill="#c49e78"/>
        </g>
        <!-- Sayap kanan -->
        <g class="wing-r">
          <path d="M340 210 C370 195, 415 178, 465 185 C440 192, 412 196, 390 200 C415 200, 442 208, 462 220 C438 215, 410 210, 385 208 C405 215, 420 225, 422 234 C408 225, 380 214, 360 208 L340 210Z"
            fill="#c49e78"/>
        </g>
        <!-- Badan + kepala -->
        <g class="body-float">
          <ellipse cx="340" cy="213" rx="20" ry="10" fill="#c49e78"/>
          <ellipse cx="340" cy="198" rx="10" ry="10" fill="#c49e78"/>
          <path d="M348 200 L357 203 L349 206Z" fill="#5a3e36"/>
        </g>
        <!-- Dots -->
        <circle cx="323" cy="268" r="4" fill="#c49e78" class="dot"/>
        <circle cx="340" cy="268" r="4" fill="#c49e78" class="dot d2"/>
        <circle cx="357" cy="268" r="4" fill="#c49e78" class="dot d3"/>
      </svg>
    </div>
  </div>

  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="assets/img/logo.png" alt="Logo SMK" style="width:45px; height:45px; object-fit:contain;" class="me-2" />
        SMKN 1 PANJI
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="online_login.php">Vote</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-5">
    <h1>BERKAS MUSYAWARA PENEGAK 2026/2027</h1>

    <div class="logo-section">
      <div class="logo-wrapper logo-wrapper-osis">
        <img src="assets/img/el.png" class="detective-logo" alt="Logo Detektif Variasi 1" />
      </div>
      <div class="logo-wrapper logo-wrapper-mpk">
        <img src="assets/img/eli.png" class="detective-logo" alt="Logo Detektif Variasi 2" />
      </div>
    </div>

    <div class="row g-4 justify-content-center">
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <div class="col-md-4 d-flex justify-content-center">
            <div class="calon-card" data-bs-toggle="modal" data-bs-target="#modal<?php echo (int)$row['id_calon']; ?>">
              <img src="assets/img/<?php echo htmlspecialchars($row['foto']); ?>" class="calon-img" alt="Foto calon <?php echo htmlspecialchars($row['nama']); ?>" />
              <h5><?php echo htmlspecialchars($row['nama']); ?></h5>
            </div>
          </div>

          <!-- Modal -->
          <div class="modal fade" id="modal<?php echo (int)$row['id_calon']; ?>" tabindex="-1" aria-labelledby="modalLabel<?php echo (int)$row['id_calon']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalLabel<?php echo (int)$row['id_calon']; ?>"><?php echo htmlspecialchars($row['nama']); ?></h5>
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <img src="assets/img/<?php echo htmlspecialchars($row['foto']); ?>" class="img-fluid rounded mb-3" alt="Foto <?php echo htmlspecialchars($row['nama']); ?>" />
                  <h4>Visi</h4>
                  <p><?php echo nl2br(htmlspecialchars($row['visi'])); ?></p>
                  <h4>Misi</h4>
                  <p><?php echo nl2br(htmlspecialchars($row['misi'])); ?></p>
                  <?php if (!empty($row['video'])): ?>
                    <h4>Video Kampanye</h4>
                    <video width="100%" controls>
                      <source src="assets/vid/<?php echo htmlspecialchars($row['video']); ?>" type="video/mp4" />
                      Browser Anda tidak mendukung pemutar video.
                    </video>
                  <?php endif; ?>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center">Belum ada data calon.</p>
      <?php endif; ?>
    </div>
  </div>

    <script>
      window.addEventListener("load", () => {
  const preloader = document.getElementById("preloader");
  setTimeout(() => {
    preloader.style.opacity = "0";
    setTimeout(() => {
      preloader.style.display = "none";
      document.body.style.overflow = "auto";
    }, 800);
  }, 5000); // <-- 15 detik
});

      document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('hidden.bs.modal', () => {
          modal.querySelectorAll('video').forEach(video => {
            video.pause();
            video.currentTime = 0;
          });
        });
      });
    </script>

</body>
</html>