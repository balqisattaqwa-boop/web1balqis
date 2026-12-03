<?php
require 'auth.php';
include 'koneksi.php';

$query = "SELECT p.id_produk, p.nama_produk, k.nama_kategori, p.harga, p.stok 
          FROM produk AS p 
          INNER JOIN kategori AS k ON p.id_kategori = k.id_kategori 
          ORDER BY p.id_produk ASC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk - Praktikum Web</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn-tambah { background-color: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 15px; }
        .btn-logout { background-color: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 15px; margin-left: 10px; }
        .btn-edit { background-color: #ffc107; color: black; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .btn-hapus { background-color: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
    </style>
</head>
<body>

    <h2>Daftar Produk & Kategori</h2>

    <!-- Tombol Aksi Utama -->
    <a href="form_produk.php" class="btn-tambah">+ Tambah Produk Baru</a>
    <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin keluar dari akun?')">Logout</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?= $row['id_produk']; ?></td>
                <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                <td>Rp <?= number_format($row['harga'], 2, ',', '.'); ?></td>
                <td><?= $row['stok']; ?></td>
                <td>
                    <a href="form_produk.php?id=<?= $row['id_produk']; ?>" class="btn-edit">Edit</a>
                    <a href="hapus_produk.php?id=<?= $row['id_produk']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>