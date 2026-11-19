<?php
include 'koneksi.php';

$id = $_GET['id'];
$produk_query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id'");
$data = mysqli_fetch_assoc($produk_query);

$kategori_query = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if (isset($_POST['update'])) {
    $id_kategori = $_POST['id_kategori'];
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];

    $sql = "UPDATE produk SET 
            id_kategori = '$id_kategori', 
            nama_produk = '$nama_produk', 
            harga = '$harga', 
            stok = '$stok' 
            WHERE id_produk = '$id'";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 400px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 15px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Edit Data Produk</h2>
    <form method="POST" action="">
        <label>Kategori Produk</label>
        <select name="id_kategori" required>
            <?php while ($kat = mysqli_fetch_assoc($kategori_query)) : ?>
                <option value="<?= $kat['id_kategori']; ?>" <?= ($kat['id_kategori'] == $data['id_kategori']) ? 'selected' : ''; ?>>
                    <?= $kat['nama_kategori']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="<?= htmlspecialchars($data['nama_produk']); ?>" required>

        <label>Harga (Rp)</label>
        <input type="number" step="0.01" name="harga" value="<?= $data['harga']; ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" value="<?= $data['stok']; ?>" required>

        <button type="submit" name="update">Update Produk</button>
        <a href="index.php" style="margin-left: 10px;">Batal</a>
    </form>

</body>
</html>