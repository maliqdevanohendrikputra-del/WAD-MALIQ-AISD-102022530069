<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    echo "Data tidak ditemukan!";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Edit Data Mahasiswa</h1>

    <form action="proses-edit.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <label>NIM:</label><br>
        <input type="text" name="nim" value="<?= htmlspecialchars($data['nim']); ?>" required><br><br>

        <label>Nama Mahasiswa:</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required><br><br>

        <label>Angkatan:</label><br>
        <input type="number" name="angkatan" value="<?= $data['angkatan']; ?>" required><br><br>

        <label>SKS Lulus:</label><br>
        <input type="number" name="sks_lulus" value="<?= $data['sks_lulus']; ?>" required><br><br>

        <label>Status Keaktifan:</label><br>
        <select name="status">
            <option value="Aktif" <?= $data['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
            <option value="Cuti"  <?= $data['status'] == 'Cuti'  ? 'selected' : ''; ?>>Cuti</option>
            <option value="Lulus" <?= $data['status'] == 'Lulus' ? 'selected' : ''; ?>>Lulus</option>
        </select><br><br>

        <input type="submit" value="Simpan Perubahan">
        <br><br>
        <a href="index.php">Batal</a>
    </form>

</body>
</html>
