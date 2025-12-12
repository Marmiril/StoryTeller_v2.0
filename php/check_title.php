<?php
session_start();
require_once "../includes/db_connection.php";

$title = trim($_GET['title'] ?? "");

if (!$title) { echo json_encode(['available' => false, 'error' => 'Empty title']); exit; }

$stmt = $pdo -> prepare("SELECT id FROM tales WHERE title = :title LIMIT 1");
$stmt -> execute(['title' => $title]);

$exists = $stmt -> fetch() ? true : false;

echo json_encode(['available' => !$exists]);

?>