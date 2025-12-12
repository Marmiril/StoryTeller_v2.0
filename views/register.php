<?php session_start();

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']); // LIMPIA LOS ERRORES TRAS MOSTRARLOS.

$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

function showErrors($field) {
    global $errors;
    return $errors[$field] ?? '';
}
?>


<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register - StoryTeller v2.0</title>
        <link rel="stylesheet" href="../css/styles.css">
        <script src="../js/registerValidation.js" defer></script>
    </head>

    <body>
        <?php include '../includes/header.php'; ?>

        <div class="page-container">
            <section class="form-container">
                <h2>Create account</h2>

                <?php if(showErrors('general')): ?>
                    <div class="error-msg general-error">
                        <?= showErrors('general') ?>
                    </div>
                <?php endif; ?>

                <form action="../php/register_user.php" method="post">
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($_GET['return_to'] ?? '') ?>">                    

                    <div class="form-group">
                        <label for="username">Name</label>
                        <input type="text" id="username" name="username" required placeholder="Thou name"
                        value ="<?= htmlspecialchars($old['username'] ?? '') ?>">
                        <small class="error-msg"><?= showErrors('username') ?></small>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="Email address"
                        value="<?=  htmlspecialchars($old['email'] ?? '') ?>">
                        <small class="error-msg"><?= showErrors('email') ?></small>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                        <small class="error-msg"><?= showErrors('password') ?></small>
                    </div>

                    <button type="submit" class="btn-submit">Register</button>
                </form>
            </section>
        </div>
        <?php include '../includes/footer.php'; ?>
    </body>

</html>