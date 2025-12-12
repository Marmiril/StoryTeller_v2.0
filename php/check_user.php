<?php
require_once "../includes/db_connection.php";

$username = trim($_GET['username'] ?? '');
$email    = trim($_GET['email']    ?? '');

if ($username) {
  $stmt = $pdo -> prepare("SELECT id FROM users WHERE username = :u LIMIT 1");
  $stmt -> execute([':u' => $username]);
  echo json_encode(['exists' => $stmt->fetch() ? true : false]);
  exit;
}

if ($email) {
    $stmt2 = $pdo -> prepare("SELECT id FROM users WHERE email = :e LIMIT 1");
    $stmt2->execute([':e' => $email]);
    echo json_encode(['exists' => $stmt2->fetch() ? true : false]);
    exit;
}

echo json_encode(['exists' => false]);
?>