<?php
require_once __DIR__ . '/lib/helpers.php';

header('Content-Type: application/json; charset=utf-8');

try {
  // Accept JSON or normal POST
  $raw = file_get_contents('php://input');
  $data = json_decode($raw, true);

  $name    = trim($data['name'] ?? ($_POST['name'] ?? ''));
  $phone   = trim($data['phone'] ?? ($_POST['phone'] ?? ''));
  $message = trim($data['message'] ?? ($_POST['message'] ?? ''));

  if ($name === '' || $message === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Name and message are required']);
    exit;
  }

  // ✅ assumes helpers.php has db() returning PDO
  $pdo = db();

  // Create table if not exists
  $pdo->exec("
    CREATE TABLE IF NOT EXISTS messages (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(120) NOT NULL,
      phone VARCHAR(60) NULL,
      message TEXT NOT NULL,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
  ");

  $stmt = $pdo->prepare("INSERT INTO messages (name, phone, message) VALUES (?, ?, ?)");
  $stmt->execute([$name, $phone, $message]);

  echo json_encode(['ok' => true]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'Server error', 'detail' => $e->getMessage()]);
}