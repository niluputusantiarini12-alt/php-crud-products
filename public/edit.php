<?php
$config = require '../config/config.php';
require_once '../src/Database.php';

$db = new Database($config);
$id = (int)($_GET['id'] ?? 0);
$product = $db->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->update($_POST, $_FILES);
    header('Location: index.php');
    exit;
}
?>

<h2>Edit Produk</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <label>Nama Produk:</label>
    <input type="text" name="name" value="<?= $product['name'] ?>" required><br>
    <label>Kategori:</label>
    <input type="text" name="category" value="<?= $product['category'] ?>" required><br>
    <label>Harga:</label>
    <input type="number" name="price" value="<?= $product['price'] ?>" required><br>
    <label>Stok:</label>
    <input type="number" name="stock" value="<?= $product['stock'] ?>" required><br>
    <label>Gambar:</label>
    <input type="file" name="image"><br>
    <label>Status:</label>
    <select name="status">
        <option value="active" <?= $product['status'] === 'active' ? 'selected' : '' ?>>Aktif</option>
        <option value="inactive" <?= $product['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
    </select><br>
    <button type="submit">Update</button>
</form>