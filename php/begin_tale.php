<?php

session_start();
header("Content-Type: application/json");

require_once "../includes/db_connection.php";

// ONLY POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

// MUST LOGGED IN.
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'User must be logged in.']);
    exit;
}

// REQUIRED DATA.
$title    = trim($_POST  ['title']    ?? '');
$steps    = intval($_POST['steps']    ??  5);
$theme    = trim($_POST  ['theme']    ?? '');
$keyword  = trim($_POST  ['keyword']  ?? '');
$fragment = trim($_POST  ['fragment'] ?? '');
$author   = $_SESSION['user']['id'];

if (!$title || !$fragment || !$theme) {
    echo json_encode(['success' => false, 'error' => 'All fields are required.']);
    exit;
}


try {

    $pdo->beginTransaction();

    // INSERT TALE.
    $stmt = $pdo->prepare("
        INSERT INTO tales (title, author, steps, theme, keyword)
        VALUES (:title, :author, :steps, :theme, :keyword)
    ");

    $stmt->execute([
        ':title' => $title,
        ':author' => $author,
        ':steps' => $steps,
        ':theme' => $theme,
        ':keyword' => $keyword
    ]);

    $tale_id = $pdo->lastInsertId();

    // INSERT FIRST FRAGMENT.
    $stmt2 = $pdo->prepare("
        INSERT INTO collaborations (tale_id, author, fragment, step_number)
        VALUES (:tale_id, :author, :fragment, 1)
    ");

    $stmt2->execute([
        ':tale_id' => $tale_id,
        ':author' => $author,
        ':fragment' => $fragment
    ]);

    $pdo->commit();

    echo json_encode(['success' => true, 'tale_id' => $tale_id]);
    exit;

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    exit;
}
?>