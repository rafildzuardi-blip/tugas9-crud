<?php
require_once "db/Produk.php";
$produk = new Produk();

$id = $_GET['id'];
$detail = $produk->getById($id)->fetch_assoc();

if (isset($_POST['submit'])) {
    $produk->update($id, $_POST['nama'], $_POST['harga'], $_POST['stok']);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Ubah Produk</h2>

<form method="POST">
    <label>Nama Produk</label>
    <input type="text" name="nama" value="<?= $detail['nama'] ?>" required>

    <label>Harga</label>
    <input type="number" name="harga" value="<?= $detail['harga'] ?>" required>

    <label>Stok</label>
    <input type="number" name="stok" value="<?= $detail['stok'] ?>" required>

    <button class="btn edit" type="submit" name="submit">Update</button>
</form>

</body>
</html>
