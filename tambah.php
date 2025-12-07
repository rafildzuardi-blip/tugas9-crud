<?php
require_once "db/Produk.php";
$produk = new Produk();

if (isset($_POST['submit'])) {
    $produk->insert($_POST['nama'], $_POST['harga'], $_POST['stok']);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Produk</h2>

<form method="POST">
    <label>Nama Produk</label>
    <input type="text" name="nama" required>

    <label>Harga</label>
    <input type="number" name="harga" required>

    <label>Stok</label>
    <input type="number" name="stok" required>

    <button class="btn tambah" type="submit" name="submit">Simpan</button>
</form>

</body>
</html>
