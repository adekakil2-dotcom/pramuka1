<?php
include 'koneksi.php';
header('Content-Type: application/json');

if (isset($_POST['id_vote']) && isset($_POST['id_user'])) {
    $id_vote = (int)$_POST['id_vote'];
    $id_user = (int)$_POST['id_user'];

    $sql = "DELETE FROM hasil_vote WHERE id_vote = $id_vote";

    if (mysqli_query($koneksi, $sql)) {
        // Reset keterangan user jadi BELUM supaya bisa vote lagi
        mysqli_query($koneksi, "UPDATE user SET keterangan = 'BELUM' WHERE id_user = $id_user");

        echo json_encode([
            'status'  => 'success',
            'message' => 'Vote ID ' . $id_vote . ' berhasil dihapus.'
        ]);
    } else {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Gagal menghapus: ' . mysqli_error($koneksi)
        ]);
    }
    mysqli_close($koneksi);
} else {
    echo json_encode([
        'status'  => 'error',
        'message' => 'ID tidak ditemukan.'
    ]);
}
?>