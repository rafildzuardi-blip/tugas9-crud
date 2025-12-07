<?php
require_once "db/Produk.php";
$produk = new Produk();
$data = $produk->getAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk Toko</title>
    <link rel="stylesheet" href="style.css">
    <script src="js.js"></script>
</head>
<body>

<h2>Data Produk Toko</h2>

<a class="btn tambah" href="tambah.php">+ Tambah Produk</a>

<table>
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php 
    $no = 1;
    while($row = $data->fetch_assoc()) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama_produk'] ?></td>
        <td>Rp <?= number_format($row['harga']) ?></td>
        <td><?= $row['stok'] ?></td>
        <td>
            <a class="btn edit" href="edit.php?id=<?= $row['id'] ?>">Ubah</a>
            <a class="btn hapus" href="#" onclick="konfirmasiHapus(<?= $row['id'] ?>)">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
