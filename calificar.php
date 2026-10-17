<?php
session_start();
include_once 'conexion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y sanitizar entrada
    $destino_id = isset($_POST['destino_id']) ? intval($_POST['destino_id']) : 0;
    $calificacion = isset($_POST['calificacion']) ? intval($_POST['calificacion']) : 0;
    $id_usuario = isset($_SESSION['id']) ? intval($_SESSION['id']) : 0;
    $comentario = isset($_POST['comentario']) ? mysqli_real_escape_string($conexion, trim($_POST['comentario'])) : '';

    if ($id_usuario <= 0) {
        die('Debes iniciar sesión para enviar una calificación.');
    }

    // Validar rango de calificación
    if ($calificacion < 1 || $calificacion > 5) {
        die("Calificación inválida");
    }

    if ($destino_id <= 0) {
        die("ID de destino inválido");
    }

    // Obtener datos actuales del destino
    $consulta = mysqli_query($conexion, "SELECT calificacion_total, num_calificaciones FROM destinos WHERE id=$destino_id");
    
    if (!$consulta) {
        die("Error en la consulta: " . mysqli_error($conexion));
    }

    $fila = mysqli_fetch_array($consulta);
    
    if (!$fila) {
        die("Destino no encontrado");
    }

    $calificacion_total = $fila['calificacion_total'];
    $num_calificaciones = $fila['num_calificaciones'];

    // Calcular la nueva calificación promedio
    $nueva_calificacion = ($calificacion_total + $calificacion) / ($num_calificaciones + 1);

    // Actualizar la base de datos con los nuevos valores
    $actualizar = mysqli_query($conexion, "UPDATE destinos SET calificacion_total = calificacion_total + $calificacion, num_calificaciones = num_calificaciones + 1, calificacion = $nueva_calificacion WHERE id = $destino_id");

    // Insertar el comentario en la base de datos
    if (!empty($comentario)) {
        $insertar_comentario = mysqli_query($conexion, "INSERT INTO calificaciones (id_destino,id_usuario, calificacion, comentario) VALUES ($destino_id, $id_usuario, $calificacion, '$comentario')");
        if (!$insertar_comentario) {
            die("Error al guardar el comentario: " . mysqli_error($conexion));
        }
    }

    if (!$actualizar) {
        die("Error al guardar la calificación: " . mysqli_error($conexion));
    }

    // Redirigir de vuelta a la página principal
    header('Location: index.php');
    exit();
}

?>