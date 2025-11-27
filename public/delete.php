<?php
$config = require '../config/config.php';
require_once '../src/Database.php';

$db = new Database($config);
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $db->delete($id);
}
header('Location: index.php');
exit;