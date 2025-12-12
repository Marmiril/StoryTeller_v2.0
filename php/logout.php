<?php 
session_start();

// Elimina las variables de sesión.
$_SESSION = [];

// Destruy la sesión.
session_destroy();

// Destruir cookie d sesión (+ seguridad).
if(ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Mensaje de cierre correcto.
session_start(); // Sesión para mensjae flash.
$_SESSION['success'] = "You have been logged out successfully.";
// Redirección.
header("Location:../index.php");
exit;
?>