<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/validators.php' ;

$_SESSION['errors'] = []; // Inicializa el array de arrores.

// Recoger datos.
$username = trim($_POST['username'] ?? "");
$email = trim($_POST['email'] ?? "");
$password = trim($_POST['password'] ?? "");


// VALIDACIONES
$usernameErrors = validateUsername($username);
$emailErrors = validateEmail($email);
$passwordErrors = validatePassword($password);

if(!empty($usernameErrors)) { $_SESSION['errors']['username'] = $usernameErrors[0]; }
if(!empty($emailErrors)) {$_SESSION['errors']['email'] = $emailErrors[0]; }
if(!empty($passwordErrors)) {$_SESSION['errors']['password'] = $passwordErrors[0]; }

// SI HAY ERRORES SE VUELVE A REGISTER.
if(!empty($_SESSION['errors'])) { 
    // Guardar valores para el interfaz.
    $_SESSION['old'] = ['username' => $username, 'email' => $email];
    $_SESSION['errors']['general'] = "Please, check the fields"; header("Location: ../views/register.php"); exit();}

// COMPROBAR SI YA EXISTE EL EMAIL Y EL USERNAME.
try { 
    $stmt = $pdo->prepare(" SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1");
    $stmt->execute([':username' => $username,':email' => $email ]);

    if($stmt->rowCount() > 0) { $_SESSION['errors']['general'] = "Username or email already exists."; 
        $_SESSION['old'] = ['username' => $username, 'email' => $email];
        header("Location:../views/register.php");
        exit;
    }
} catch (PDOException $e) { $_SESSION['errors']['general'] = "Database error: " . $e->getMessage();
    header("Location: ../register.php");
    exit;
}

// HASH DE CONTRASEÑA.
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
if (!$hashedPassword) { $_SESSION['errors']['general'] = "Error hashig password."; header("Location:../views/register.php"); }

// INSERTAR USUARIO EN LA BBDD.
try {
    $stmt = $pdo->prepare(" INSERT INTO users (username, email, password) VALUES (:username, :email, :password) ");
    $stmt->execute([':username' => $username,':email' => $email,':password' => $hashedPassword,]);

    $_SESSION['user'] = [
        'id' => $pdo->lastInsertId(),
        'username' => $username,
        'email' => $email,        
    ];

    // USUARIO CREADO CON ÉXITO.
    $_SESSION['success'] = "Account created successfully";

    // REDIRECTION.
    $returnTo = $_POST['return_to'] ?? null;

    if($returnTo === 'tale-form') {
        header("Location: ../views/tale-form.php");
        exit;
    }
    // Default redirection.
    header("Location: ../views/profile.php");
    exit;

} catch (PDOException $e) { $_SESSION['errors']['general'] = "Database error:" . $e->getMessage();
    header("Location: ../views/register.php");
    exit;
}

?>