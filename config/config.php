<?php
return [
  'db' => [
    'dsn' => 'mysql:host=localhost;dbname=crud_demo;charset=utf8mb4',
    'user' => 'root',
    'pass' => '',
    'options' => [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
  ],
  'upload' => [
    'dir' => __DIR__ . '/../public/uploads',
    'url_base' => 'uploads',
    'max_size' => 2 * 1024 * 1024,
    'allowed_ext' => ['jpg', 'jpeg', 'png'],
    'allowed_mime' => ['image/jpeg', 'image/png'],
  ],
];