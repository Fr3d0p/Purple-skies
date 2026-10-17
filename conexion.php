<?php
$host = getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: 'localhost');
$user = getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: 'root');
$password = getenv('DB_PASSWORD') ?: (getenv('MYSQLPASSWORD') ?: '');
$dbName = getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: 'app');
$port = getenv('DB_PORT') ?: (getenv('MYSQLPORT') ?: 3306);
$socket = getenv('DB_SOCKET') ?: null;

try {
    $conexion = new mysqli($host, $user, $password, $dbName, $port, $socket);
} catch (mysqli_sql_exception $error) {
    error_log('Error de conexión a MySQL: ' . $error->getMessage());

    if (php_sapi_name() === 'cli') {
        die('Error de conexión a MySQL. Revisa las variables de entorno de la base de datos.');
    }

    http_response_code(500);
    die('No se pudo conectar a la base de datos. Revisa la configuración del servicio.');
}

if ($conexion->connect_error) {
    if (php_sapi_name() === 'cli') {
        error_log('Error de conexión a MySQL: ' . $conexion->connect_error);
        die('Error de conexión a MySQL. Revisa las variables de entorno de la base de datos.');
    }

    http_response_code(500);
    error_log('Error de conexión a MySQL: ' . $conexion->connect_error);
    die('No se pudo conectar a la base de datos. Revisa la configuración del servicio.');
}
?>