<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function admin_user() : ?array {
  return $_SESSION['admin'] ?? null;
}

function require_admin() : void {
  if (!admin_user()) {
    header('Location: ' . url('admin/login.php'));
    exit;
  }
}

function admin_login(string $username, string $password) : bool {
  $u = db_one("SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1", [$username]);
  if (!$u) return false;
  if (!password_verify($password, $u['password_hash'])) return false;
  $_SESSION['admin'] = ['id' => (int)$u['id'], 'username' => $u['username']];
  return true;
}

function admin_logout() : void {
  unset($_SESSION['admin']);
  session_destroy();
}
?>