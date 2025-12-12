<?php
session_start();

require_once "../includes/db_connection.php";

// DATA.
$stmt = $pdo->prepare("
    SELECT id, title, steps, current_step, theme, keyword
    FROM tales
    WHERE id = :id
    ");
$stmt->execute([':id' => $id]);
$tale = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt2 = $pdo->prepare("
    SELECT id, tale_id, author, fragment, created_at
    FROM collaborations
    WHERE tale_id = :id
    AND step_number = :current_step
   ");
$stmt2->execute([
    ':id'           => $tale_id,    
    ':current_step' => $step_number
]);
$collaboration = $stmt2->fetch(PDO::FETCH_ASSOC);

$stmt3 = $pdo->prepare("
    SELECT username 
    FROM users
    WHERE id = :author
");
$stmt3->execute();
$author = $stmt3->fetch(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tale-Fragment - StoryTeller_v2.0</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <div class="fragment-form">
        <?php include '../includes/header.php'; ?>
        <h2><?= htmlspecialchars($tale['title']); ?>



    </div>



</body>

</html>