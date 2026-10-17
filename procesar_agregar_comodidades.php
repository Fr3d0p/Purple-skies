<?php
session_start();
include_once 'conexion.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit();
}


if (
    isset($_POST['servicio']) &&
    isset($_POST['titulo']) &&
    isset($_POST['descripcion']) &&
    isset($_POST['precio']) &&
    isset($_POST['contacto'])
) {
    $id_usuario = isset($_SESSION['id']) ? intval($_SESSION['id']) : 0;
    $servicio = mysqli_real_escape_string($conexion, trim($_POST['servicio']));
    $titulo = mysqli_real_escape_string($conexion, trim($_POST['titulo']));
    $descripcion = mysqli_real_escape_string($conexion, trim($_POST['descripcion']));
    $precio = mysqli_real_escape_string($conexion, trim($_POST['precio']));
    $contacto = mysqli_real_escape_string($conexion, trim($_POST['contacto']));

    $insertar = mysqli_query(
        $conexion,
        "INSERT INTO comodidades (id_usuario, servicio, titulo, descripcion, precio, contacto) VALUES ('$id_usuario', '$servicio', '$titulo', '$descripcion', '$precio', '$contacto')"
    );

    if ($insertar) {
        header('location: comodidades.php');
        exit();
    } else {
        echo "Error al agregar la comodidad: " . mysqli_error($conexion);
    }
} else {
    echo "Todos los campos son obligatorios.";
}
?>
