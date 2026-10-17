<?php
include 'koneksi.php';

$result = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modul C - Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Input Data Mahasiswa (Modul C)</h1>

    <form action="proses-tambah.php" method="POST">
        <label>NIM:</label><br>
        <input type="text" name="nim" placeholder="Masukkan NIM" required><br><br>

        <label>Nama Mahasiswa:</label><br>
        <input type="text" name="nama" placeholder="Masukkan Nama" required><br><br>

        <label>Angkatan:</label><br>
        <input type="number" name="angkatan" placeholder="2023" required><br><br>

        <label>SKS Lulus:</label><br>
        <input type="number" name="sks_lulus" placeholder="120" required><br><br>

        <label>Status Keaktifan:</label><br>
        <select name="status">
            <option value="Aktif">Aktif</option>
            <option value="Cuti">Cuti</option>
            <option value="Lulus">Lulus</option>
        </select><br><br>

        <input type="submit" value="Simpan Data">
    </form>

    <hr>

    <h2>Data Mahasiswa</h2>

    <table border="2">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Angkatan</th>
            <th>SKS Lulus</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1;while ($row = mysqli_fetch_assoc($result)) {?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nim']); ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= $row['angkatan']; ?></td>
            <td><?= $row['sks_lulus']; ?></td>
            <td><?= $row['status']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>" oneclick="return comfirm">Edit</a> |
                <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php }?>
    </table>

</body>
</html>