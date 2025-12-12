<?php
require_once __DIR__ . '/../config/config.php';

function connectDB() {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
     $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
     ];
try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    return $pdo;
} catch (PDOException $e) {
    if (ENVIRONMENT === 'development') {
        die("Error de conexión (PDO):" . $e ->getMessage());
    } else {
        error_log("PDO connection error:") .$e->getMessage();
        die("Error de conexión con la BBDD.");
    }
}

}
?>