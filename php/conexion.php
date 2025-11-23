<?php
// php/conexion.php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // en XAMPP usualmente 'root'
define('DB_PASS', '');           // en XAMPP por defecto vacío
define('DB_NAME', 'cris_web_db');
define('DB_CHAR', 'utf8mb4');

function getConnection() {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($mysqli->connect_errno) {
        die("Error de conexión a la BD: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
    }
    $mysqli->set_charset(DB_CHAR);
    return $mysqli;
}
?>
