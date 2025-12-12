<?php

session_start();
header("Content-Type: application/json");

require_once "../includes/db_connection.php";

// Only POST
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

// MUST LOGGED.
if(!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'User is not logged in.']);
    exit;
}

// REQUIRED DATA.
$tale_id  = $_POST['tale_id'] ?? null;
$fragment = $_POST['fragment'] ?? null;
$author   = $_SESSION['user']['id'];

// VALIDATE REQUIRED FIELDS.
if(!$tale_id || !$fragment) {
    echo json_encode(['success' => false, 'error' => 'All fields are required.']);
    exit;
}

// DETERMINE CURRENT STEP.
$stmt = $pdo->prepare("SELECT current_step FROM tales WHERE id = :id;");
$stmt->execute([':id' => $tale_id]);
$current_step = $stmt->fetchColumn();

if (!$current_step) {
    echo json_encode(['success' => false, 'error'=>'Invalid tale_id.']);
    exit;
}

$next_step = $current_step + 1;

// UPDATE TALE CURRENT_STEP.
$stmt_update = $pdo -> prepare("UPDATE tales SET current_step = :step WHERE id = :id");
$stmt_update -> execute([
    ':step' => $next_step,
    'id' => $tale_id
]);

// INSERT FRAGMENT.
try {

    $stmt_insert = $pdo -> prepare("
        INSERT INTO collaborations (tale_id, author, fragment, step_number)
        VALUES (:tale_id, :author, :fragment, :step)
    ");

    $stmt_insert -> execute([
        ':tale_id' =>  $tale_id,
        ':author' => $author,
        ':fragment' => $fragment,
        ':step' => $next_step
    ]);

    echo json_encode(['succes' => true]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error'=> $e->getMessage()]);
}

?>