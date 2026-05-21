<?php
include 'koneksi.php';

$keyword = "";
$kondisi_search = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['search']);
    $kondisi_search = " AND u.username LIKE '%$keyword%'";
}

// JOIN ke tabel user untuk ambil username
$sql = "
    SELECT h.id_vote, h.id_user, u.username, h.id_calon, h.waktu 
    FROM hasil_vote h
    JOIN user u ON u.id_user = h.id_user
    WHERE 1=1 $kondisi_search
    ORDER BY h.waktu DESC
";

$result = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Vote</title>
    <style>
        body { font-family: Arial, sans-serif; background: #121212; color: #d0c8c0; }
        .container { max-width: 900px; margin: 20px auto; padding: 20px; border: 1px solid #5a3e36; border-radius: 8px; background: #1f1f1f; }
        h2 { color: #c49e78; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #5a3e36; padding: 10px; text-align: left; }
        th { background-color: #5a3e36; color: #d0c8c0; }
        tr:hover { background-color: #2a2a2a; }
        .search-form { margin-bottom: 20px; display: flex; gap: 10px; }
        .search-form input[type="text"] { flex-grow: 1; padding: 8px; border: 1px solid #5a3e36; background: #2a2a2a; color: #d0c8c0; border-radius: 4px; }
        .search-form button { padding: 8px 15px; background-color: #c49e78; color: #121212; border: none; cursor: pointer; border-radius: 4px; font-weight: bold; }
        .search-form button:hover { background-color: #a67c59; }
        .btn-del { background-color: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px; }
        .btn-del:hover { background-color: #c82333; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
<div class="container">
    <h2>Data Vote</h2>

    <form action="firsya.php" method="GET" class="search-form">
        <input type="text" name="search" placeholder="Cari username..." value="<?php echo htmlspecialchars($keyword); ?>">
        <button type="submit">Cari</button>
        <?php if ($keyword): ?>
            <a href="firsya.php" style="padding: 8px 15px; background: #5a3e36; color: #d0c8c0; border-radius: 4px; text-decoration: none;">Reset</a>
        <?php endif; ?>
    </form>

    <div id="alert-box" style="display:none;" class="alert"></div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>ID Vote</th>
                <th>Username</th>
                <th>ID Calon</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 1;
            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $i++ . "</td>";
                    echo "<td>" . htmlspecialchars($row["id_vote"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["username"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["id_calon"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["waktu"]) . "</td>";
                    echo "<td><button class='btn-del' onclick='hapusDataVote(" . $row["id_vote"] . ", " . $row["id_user"] . ")'>Hapus</button></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
function hapusDataVote(id_vote, id_user) {
    if (confirm("Yakin ingin menghapus vote ini?")) {
        fetch('hapus.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id_vote=' + id_vote + '&id_user=' + id_user
        })
        .then(r => r.json())
        .then(data => {
            const box = document.getElementById('alert-box');
            box.textContent = data.message;
            box.className = 'alert ' + (data.status === 'success' ? 'alert-success' : 'alert-error');
            box.style.display = 'block';
            if (data.status === 'success') {
                setTimeout(() => window.location.reload(), 1500);
            }
        })
        .catch(e => alert("Error: " + e));
    }
}
</script>
</body>
</html>