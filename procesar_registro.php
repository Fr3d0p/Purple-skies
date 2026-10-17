<?php
session_start();
include_once "conexion.php";

if (!isset($_POST['user'], $_POST['password'], $_POST['nombre_completo'])) {
    header('Location: registrarse.php?error=true');
    exit();
}

$user = trim($_POST['user']);
$password = $_POST['password'];
$nombreCompleto = trim($_POST['nombre_completo']);

if ($user === '' || $password === '' || $nombreCompleto === '') {
    header('Location: registrarse.php?error=true');
    exit();
}

$checkUser = $conexion->prepare('SELECT id FROM usuarios WHERE user = ?');
if (!$checkUser) {
    error_log('No se pudo preparar la consulta para verificar el usuario: ' . $conexion->error);
    header('Location: registrarse.php?error=true');
    exit();
}

$checkUser->bind_param('s', $user);
if (!$checkUser->execute()) {
    error_log('No se pudo verificar el usuario: ' . $checkUser->error);
    $checkUser->close();
    header('Location: registrarse.php?error=true');
    exit();
}

$checkUser->store_result();
if ($checkUser->num_rows > 0) {
    $checkUser->close();
    header('Location: registrarse.php?error=true');
    exit();
}
$checkUser->close();

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$insertUser = $conexion->prepare(
    'INSERT INTO usuarios (user, password, nombre_completo) VALUES (?, ?, ?)'
);
if (!$insertUser) {
    error_log('No se pudo preparar el registro del usuario: ' . $conexion->error);
    header('Location: registrarse.php?error=true');
    exit();
}

$insertUser->bind_param('sss', $user, $passwordHash, $nombreCompleto);
if ($insertUser->execute()) {
    $insertUser->close();
    header('Location: login.php?confirmacion=true');
    exit();
}

error_log('No se pudo registrar el usuario: ' . $insertUser->error);
$insertUser->close();
header('Location: registrarse.php?error=true');
exit();
?>