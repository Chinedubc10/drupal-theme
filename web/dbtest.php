<?php
$dsn = 'mysql:host=127.0.0.1;port=3306;dbname=drupal11;charset=utf8mb4';
try {
  $pdo = new PDO($dsn, 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_TIMEOUT => 5,
  ]);
  echo "OK\n";
} catch (Throwable $e) {
  echo "ERR: " . $e->getMessage() . "\n";
}
