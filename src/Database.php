<?php
use PDO;

class Database {
    private static ?PDO $pdo = null;
    private PDO $conn;

    public static function conn(array $config): PDO {
        if (self::$pdo === null) {
            $db = $config['db'];
            self::$pdo = new PDO($db['dsn'], $db['user'], $db['pass'], $db['options']);
        }
        return self::$pdo;
    }

    public function __construct(array $config) {
        $this->conn = self::conn($config);
    }

    public function all(): array {
        $stmt = $this->conn->query("SELECT * FROM products ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): array {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: [];
    }

    public function create(array $data, array $files): void {
        $imagePath = null;
        if (!empty($files['image']['name'])) {
            $filename = basename($files['image']['name']);
            $imagePath = 'uploads/' . $filename;
            $target = dirname(__DIR__) . '/public/' . $imagePath;
            move_uploaded_file($files['image']['tmp_name'], $target);
        }

        $stmt = $this->conn->prepare("INSERT INTO products (name, category, price, stock, status, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['category'],
            $data['price'],
            $data['stock'],
            $data['status'],
            $imagePath,
        ]);
    }

    public function update(array $data, array $files): void {
        $stmt = $this->conn->prepare("SELECT image_path FROM products WHERE id = ?");
        $stmt->execute([$data['id']]);
        $currentImage = $stmt->fetchColumn();

        $imagePath = $currentImage;
        if (!empty($files['image']['name'])) {
            $filename = basename($files['image']['name']);
            $imagePath = 'uploads/' . $filename;
            $target = dirname(__DIR__) . '/public/' . $imagePath;
            move_uploaded_file($files['image']['tmp_name'], $target);
        }

        $stmt = $this->conn->prepare("UPDATE products SET name=?, category=?, price=?, stock=?, status=?, image_path=?, updated_at=NOW() WHERE id=?");
        $stmt->execute([
            $data['name'],
            $data['category'],
            $data['price'],
            $data['stock'],
            $data['status'],
            $imagePath,
            $data['id'],
        ]);
    }

    public function delete(int $id): void {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }
}