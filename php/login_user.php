<?php
session_start();
require_once  '../includes/db_connection.php';
require_once '../includes/validators.php';

$_SESSION['errors'] = []; // Inicializa errores.

// Recogida de datos.
$username = trim($_POST['username'] ?? "");
$password = trim($_POST['password'] ?? "");

// VALIDACIÓN.
$usernameErrors = validateUsername($username);
$passwordErrors = validatePassword($password);

if(!empty($usernameErrors)) { $_SESSION['errors']['username'] = $usernameErrors[0]; }
if(!empty($passwordErrors)) { $_SESSION['errors']['password'] = $passwordErrors[0]; }

// SI YA HAY ERRORES -> VOLVER.
if(!empty($_SESSION['errors'])) {
    $_SESSION['old'] = ['username' => $username ];
    $_SESSION['errors']['general'] ="Please, check the fields.";
    header("Location:../views/login.php");
    exit;
}

// COMPROBAR SI EXISTE EL USUARIO.
try {
    $stmt = $pdo->prepare(" SELECT id, username, email, password FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([ ':username' => $username ]);

    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION['errors']['general'] = "User does not exists.";
        $_SESSION['old'] = ['username' => $username ];
        header("Location:../views/login.php");
        exit;
    }
} catch (PDOException $e) { 
    $_SESSION['errors']['general'] = "Database error: " . $e->getMessage();
    header("Location:../views/login.php");
    exit;
}

// VERIFICAR CONTRASEÑA.
if (!password_verify($password, $user['password'])) {
    $_SESSION['old'] = ['username' => $username ];
    $_SESSION['errors']['password'] = "Incorrect password";
    $_SESSION['errors']['general'] = "Login failed";
    header("Location:../views/login.php");
    exit;
}

// LOGIN CORRECTO -> CREAR SESIÓN.
$_SESSION['user'] = [
    'id' => $user['id'],
    'username' => $user['username'],
    'email' => $user['email']
];

// REDIRECCIÓN AL PERFIL.
$returnTo = $_POST['return_to'] ?? null;
if ($returnTo === 'tale-form') {
    header("Location: ../views/tale-form.php");
    exit;
}
// Default redirection
header("Location:../views/profile.php");
exit;
?>