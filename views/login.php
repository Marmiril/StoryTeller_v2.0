<?php
session_start();

// Recuperar errores y borrarlos después.
$errors = $_SESSION['errors'] ?? [];


unset($_SESSION['errors']);


$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

function showErrors($field)
{
    global $errors;
    return $errors[$field] ?? '';
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StoryTeller v2.0</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <?php include '../includes/header.php'; ?>

    <div class="page-container">
        <section class="form-container">
            <h2>Login to your account</h2>

            <!-- ERROR GENERAL -->
            <?php if(showErrors('general')): ?>
                <div class="error-msg general-error">
                    <?= showErrors('general') ?>
                </div>
            <?php endif ?>

            <form action="../php/login_user.php" method="post">
            <input type="hidden" name="return_to" value="<?= htmlspecialchars($_GET['return_to'] ?? '') ?>">


                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" requiered placeholder="Username"
                    value="<?= htmlspecialchars($old['username'] ?? '') ?>">
                    <small class="error-msg"><?= showErrors('username') ?></small>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Password">
                    <small class="error-msg"><?= showErrors('password') ?></small>
                </div>

                <button type="submit" class="btn-submit">Login</button>
            </form>
        </section>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>

</html>