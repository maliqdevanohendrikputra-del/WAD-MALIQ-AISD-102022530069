<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim       = $_POST['nim'];
    $nama      = $_POST['nama'];
    $angkatan  = $_POST['angkatan'];
    $sks_lulus = $_POST['sks_lulus'];
    $status    = $_POST['status'];

    
    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO mahasiswa (nim, nama, angkatan, sks_lulus, status) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssiis", $nim, $nama, $angkatan, $sks_lulus, $status);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
        echo "<br><a href='index.php'>Kembali</a>";
    }
} else {
    header("Location: index.php");
}
?>
