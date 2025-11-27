<?php
$config = require '../config/config.php';
require_once '../src/Database.php';

$db = new Database($config);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->create($_POST, $_FILES);
    header('Location: index.php');
    exit;
}
?>

<h2>Tambah Produk</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Nama Produk:</label>
    <input type="text" name="name" required><br>
    <label>Kategori:</label>
    <input type="text" name="category" required><br>
    <label>Harga:</label>
    <input type="number" name="price" required><br>
    <label>Stok:</label>
    <input type="number" name="stock" required><br>
    <label>Gambar:</label>
    <input type="file" name="image"><br>
    <label>Status:</label>
    <select name="status">
        <option value="active">Aktif</option>
        <option value="inactive">Nonaktif</option>
    </select><br>
    <button type="submit">Simpan</button>
</form>