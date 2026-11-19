<?php
include 'koneksi.php';

$kategori_query = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if (isset($_POST['simpan'])) {
    $id_kategori = $_POST['id_kategori'];
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];

    $sql = "INSERT INTO produk (id_kategori, nama_produk, harga, stok) 
            VALUES ('$id_kategori', '$nama_produk', '$harga', '$stok')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambah data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 400px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 15px; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Tambah Produk Baru</h2>
    <form method="POST" action="">
        <label>Kategori Produk</label>
        <select name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while ($kat = mysqli_fetch_assoc($kategori_query)) : ?>
                <option value="<?= $kat['id_kategori']; ?>"><?= $kat['nama_kategori']; ?></option>
            <?php endwhile; ?>
        </select>

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required>

        <label>Harga (Rp)</label>
        <input type="number" step="0.01" name="harga" required>

        <label>Stok</label>
        <input type="number" name="stok" required>

        <button type="submit" name="simpan">Simpan Produk</button>
        <a href="index.php" style="margin-left: 10px;">Batal</a>
    </form>

</body>
</html>