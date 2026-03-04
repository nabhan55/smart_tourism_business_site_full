<?php
require_once __DIR__ . '/../config.php';

function db() : mysqli {
  static $conn = null;
  if ($conn instanceof mysqli) return $conn;

  $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
  if ($conn->connect_error) {
    die('Database connection failed: ' . htmlspecialchars($conn->connect_error));
  }
  $conn->set_charset('utf8mb4');
  return $conn;
}

function db_query(string $sql, array $params = []) {
  $conn = db();
  $stmt = $conn->prepare($sql);
  if (!$stmt) { die('SQL prepare failed: ' . htmlspecialchars($conn->error)); }

  if ($params) {
    // Infer types
    $types = '';
    $vals = [];
    foreach ($params as $v) {
      if (is_int($v)) $types .= 'i';
      elseif (is_float($v)) $types .= 'd';
      else $types .= 's';
      $vals[] = $v;
    }
    $stmt->bind_param($types, ...$vals);
  }
  if (!$stmt->execute()) { die('SQL execute failed: ' . htmlspecialchars($stmt->error)); }
  return $stmt;
}

function db_all(string $sql, array $params = []) : array {
  $stmt = db_query($sql, $params);
  $res = $stmt->get_result();
  return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

function db_one(string $sql, array $params = []) : ?array {
  $rows = db_all($sql, $params);
  return $rows[0] ?? null;
}
?>