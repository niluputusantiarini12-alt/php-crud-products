<?php
$config = require '../config/config.php';
require_once '../src/Database.php';

$db = new Database($config);
$products = $db->all();
?>

<h2>Daftar Produk</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($products as $product): ?>
    <tr>
        <td><?= $product['id'] ?></td>
        <td><?= $product['name'] ?></td>
        <td><?= $product['category'] ?></td>
        <td><?= $product['price'] ?></td>
        <td><?= $product['stock'] ?></td>
        <td><?= $product['status'] ?></td>
        <td>
            <a href="edit.php?id=<?= $product['id'] ?>">Edit</a>
            <a href="delete.php?id=<?= $product['id'] ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<a href="create.php">Tambah Produk</a>