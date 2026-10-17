<?php
$host = getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: 'localhost');
$user = getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: 'root');
$password = getenv('DB_PASSWORD') ?: (getenv('MYSQLPASSWORD') ?: '');
$dbName = getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: 'app');
$port = getenv('DB_PORT') ?: (getenv('MYSQLPORT') ?: 3306);
$socket = getenv('DB_SOCKET') ?: null;

$conexion = new mysqli($host, $user, $password, $dbName, $port, $socket);

if ($conexion->connect_error) {
    if (php_sapi_name() === 'cli') {
        die('Error de conexión: ' . $conexion->connect_error);
    }

    http_response_code(500);
    die('No se pudo conectar a la base de datos. Verifica las variables DB_HOST, DB_USER, DB_PASSWORD y DB_NAME.');
}
?>