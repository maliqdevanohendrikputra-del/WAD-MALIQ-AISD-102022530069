<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id        = $_POST['id'];
    $nim       = $_POST['nim'];
    $nama      = $_POST['nama'];
    $angkatan  = $_POST['angkatan'];
    $sks_lulus = $_POST['sks_lulus'];
    $status    = $_POST['status'];

    $stmt = mysqli_prepare($koneksi,
        "UPDATE mahasiswa SET nim = ?, nama = ?, angkatan = ?, sks_lulus = ?, status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssiisi", $nim, $nama, $angkatan, $sks_lulus, $status, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
        echo "<br><a href='index.php'>Kembali</a>";
    }
} else {
    header("Location: index.php");
}
?>
