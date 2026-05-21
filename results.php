<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'config.php';

$sql = "
SELECT c.id_calon, c.nama, COUNT(h.id_calon) AS vote
FROM calon c
LEFT JOIN hasil_vote h ON h.id_calon = c.id_calon
GROUP BY c.id_calon
";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll();

$sqlAngkatan = "
SELECT 
    a.id_angkatan,
    a.angkatan_ke,
    COUNT(h.id_vote) AS jumlah_vote
FROM angkatan a
LEFT JOIN user u ON u.id_angkatan = a.id_angkatan
LEFT JOIN hasil_vote h ON h.id_user = u.id_user
GROUP BY a.id_angkatan, a.angkatan_ke
ORDER BY jumlah_vote DESC
";
$stmtAngkatan = $pdo->query($sqlAngkatan);
$rowsAngkatan = $stmtAngkatan->fetchAll();

$total = 0;
foreach ($rows as $r) $total += (int)$r['vote'];

$labels = [];
$values = [];
$colors = [];
$candidateData = [];

$specificColors = [
    'rgba(196, 158, 120, 0.7)',
    'rgba(90, 62, 54, 0.7)',
    'rgba(208, 200, 192, 0.7)',
    'rgba(28, 28, 28, 0.7)',
    'rgba(18, 18, 18, 0.7)',
    'rgba(166, 124, 89, 0.7)'
];

$specificImageFiles = [
    1 => 'assets/img/gibran.jpg',
    2 => 'assets/img/Deby.jpg',
    3 => 'assets/img/Abin.jpg',
];

foreach ($rows as $index => $r) {
    $labels[] = $r['nama'];
    $values[] = (int)$r['vote'];
    $color = $specificColors[$index % count($specificColors)];
    $colors[] = $color;

    $imagePath = isset($specificImageFiles[$r['id_calon']])
        ? $specificImageFiles[$r['id_calon']]
        : 'assets/img/default.png';

    $candidateData[] = [
        'nama'      => $r['nama'],
        'vote'      => (int)$r['vote'],
        'id'        => (int)$r['id_calon'],
        'imagePath' => $imagePath,
        'color'     => $color,
        'percent'   => $total ? round(((int)$r['vote'] / $total) * 100, 2) : 0
    ];
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Pemilihan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

    <link rel="stylesheet" href="style/style.css">

    <style>
        body {
            background-color: #121212;
            color: #d0c8c0;
            font-family: 'Times New Roman', Times, serif;
            min-height: 100vh;
        }

        .navbar {
            background-color: #1c1c1c !important;
            border-bottom: 2px solid #5a3e36;
        }

        .navbar-brand {
            font-weight: 600;
            color: #c49e78 !important;
            letter-spacing: 1.5px;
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

        .container h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
            color: #c49e78;
            text-align: center;
        }

        .card {
            background: #1f1f1f;
            border: 1.5px solid #5a3e36;
            box-shadow: 0 4px 8px rgba(90, 62, 54, 0.3);
        }

        .card-header {
            background-color: #5a3e36 !important;
            color: #d0c8c0 !important;
            border-bottom: 1px solid #c49e78;
        }

        .card-title,
        .card-text strong {
            color: #c49e78 !important;
        }

        .total-suara-text {
            color: #ffffff !important;
            font-weight: 600;
        }

        .table {
            color: #d0c8c0;
        }

        .table-dark th {
            background-color: #1c1c1c;
            color: #c49e78;
            border-color: #5a3e36;
        }

        .table-hover tbody tr:hover {
            background-color: #2a2a2a;
        }

        .table td {
            border-color: #3a3a3a;
        }

        .text-muted {
            color: #a0a0a0 !important;
        }

        .spinner-border {
            color: #c49e78 !important;
        }

        .chart-container {
            height: 500px;
            position: relative;
        }

        @media (max-width: 768px) {
            .chart-container {
                height: 350px;
            }
        }

        canvas {
            background-color: #1c1c1c;
        }

        .legend-item .candidate-image img {
            border: 1px solid #5a3e36;
            box-shadow: 0 0 10px rgba(196, 158, 120, 0.4);
            object-fit: cover;
            object-position: top center;
        }

        .legend-item:hover .candidate-image img {
            box-shadow: 0 0 20px rgba(196, 158, 120, 0.7);
        }

        .color-indicator {
            border: 2px solid #121212 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3) !important;
        }

        .candidate-legend-row {
            display: flex;
            flex-wrap: nowrap;
            justify-content: center;
            gap: 8px;
            width: 100%;
        }

        .candidate-legend-item {
            flex: 1 1 0;
            min-width: 0;
            max-width: 180px;
        }

        .candidate-photo {
            width: min(120px, 25vw);
            height: min(120px, 25vw);
            object-fit: cover;
            object-position: top center;
            border: 1px solid #5a3e36;
            box-shadow: 0 0 10px rgba(196, 158, 120, 0.4);
            display: block;
            margin: 0 auto;
        }

        .candidate-nama {
            color: #c49e78;
            font-size: clamp(0.65rem, 2vw, 0.95rem);
            overflow-wrap: break-word;
        }

        .candidate-legend-item small {
            font-size: clamp(0.6rem, 1.8vw, 0.8rem);
        }

        .header-with-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            flex-wrap: nowrap;
        }

        .header-with-logos h1 {
            font-size: clamp(1.2rem, 3vw, 4.5rem);
            margin: 0.5rem !important;
            flex: 1;
            text-align: center;
            white-space: nowrap;
        }

        .header-logo {
            flex-shrink: 0;
            height: 80px;
        }

        @media (max-width: 576px) {
            .header-logo {
                height: 50px;
            }
        }
    </style>
</head>

<body>

    <div class="container my-5">

        <!-- Header Card -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="header-with-logos">
                    <img src="assets/img/logo_sekolah.png" alt="Logo Sekolah" class="header-logo">
                    <h1 class="card-title">Hasil Pemilihan</h1>
                    <img src="assets/img/psw.png" alt="Logo OSIS" class="header-logo">
                </div>
                <p class="card-text mb-0 total-suara-text">
                    <i class="fas fa-users me-1"></i>
                    Total Suara: <strong><?= number_format($total) ?></strong>
                </p>
            </div>
        </div>

        <!-- Tabel Kandidat -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Daftar Kandidat</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Kandidat</th>
                                <th>Suara</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($rows as $r): ?>
                                <?php $percent = $total ? round(((int)$r['vote'] / $total) * 100, 2) : 0; ?>
                                <tr>
                                    <td class="fw-bold"><?= $i++ ?></td>
                                    <td><?= htmlspecialchars($r['nama']) ?></td>
                                    <td><?= number_format($r['vote']) ?></td>
                                    <td><?= $percent ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Chart Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Visualisasi Suara</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-center mb-3">
                    <div class="spinner-border" role="status" id="chartLoader">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="chart"></canvas>
                </div>

                <!-- Legend Kandidat -->
                <div class="legend-container mt-4">
                    <h6 class="text-center mb-3 text-muted">
                        <i class="fas fa-user-circle me-1"></i>Kandidat
                    </h6>
                    <div class="candidate-legend-row">
                        <?php foreach ($candidateData as $cand): ?>
                            <div class="candidate-legend-item text-center">
                                <div class="color-indicator mb-2"
                                    style="background-color: <?= $cand['color'] ?>; width: 16px; height: 16px; border-radius: 50%; margin: 0 auto; border: 2px solid #121212;">
                                </div>
                                <div class="candidate-image mb-2">
                                    <img src="<?= htmlspecialchars($cand['imagePath']) ?>"
                                        alt="<?= htmlspecialchars($cand['nama']) ?>"
                                        class="candidate-photo rounded-circle"
                                        onerror="this.src='assets/img/default.png'; this.onerror=null;">
                                </div>
                                <div class="candidate-nama fw-semibold text-center"
                                    title="<?= htmlspecialchars($cand['nama']) ?>">
                                    <?= htmlspecialchars($cand['nama']) ?>
                                </div>
                                <small class="text-muted d-block">
                                    <?= number_format($cand['vote']) ?> suara (<?= $cand['percent'] ?>%)
                                </small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

       
    </div><!-- /container -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        Chart.register(ChartDataLabels);

        const labels = <?= json_encode($labels, JSON_HEX_TAG) ?>;
        const data = <?= json_encode($values, JSON_HEX_TAG) ?>;
        const colors = <?= json_encode($colors, JSON_HEX_TAG) ?>;
        const totalvote = <?= $total ?>;

        const borderColors = colors.map(c => c.replace('0.7', '1'));

        const ctx = document.getElementById('chart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Suara',
                    data: data,
                    backgroundColor: colors,
                    borderColor: borderColors,
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1500,
                    easing: 'easeOutQuart',
                    onComplete: () => {
                        document.getElementById('chartLoader').style.display = 'none';
                    }
                },
                layout: {
                    padding: { top: 40, bottom: 20 }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(90, 62, 54, 0.2)' },
                        ticks: {
                            color: '#d0c8c0',
                            font: { family: 'Segoe UI', size: 12 },
                            padding: 10
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(28, 28, 28, 0.9)',
                        titleColor: '#c49e78',
                        bodyColor: '#d0c8c0',
                        borderColor: '#5a3e36',
                        borderWidth: 1,
                        callbacks: {
                            title: ctx => ctx[0].label,
                            label: ctx => {
                                let val = new Intl.NumberFormat('id-ID').format(ctx.parsed.y) + ' suara';
                                if (totalvote > 0) val += ` (${((ctx.parsed.y / totalvote) * 100).toFixed(2)}%)`;
                                return val;
                            }
                        }
                    },
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        offset: 10,
                        formatter: v => new Intl.NumberFormat('id-ID').format(v),
                        font: { family: 'Segoe UI', weight: 'bold', size: 13 },
                        color: '#c49e78',
                        clamp: true
                    }
                }
            }
        });
    </script>

</body>
</html>