<?php
include_once 'header.php';

$paginaActual = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$resultadosPorPagina = 6;

$totalResultado = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM comodidades");
$totalData = mysqli_fetch_assoc($totalResultado);
$totalRegistros = (int) $totalData['total'];
$totalPaginas = $totalRegistros > 0 ? (int) ceil($totalRegistros / $resultadosPorPagina) : 1;

$paginaActual = min($paginaActual, $totalPaginas);
$offset = ($paginaActual - 1) * $resultadosPorPagina;

$consulta = mysqli_query($conexion, "SELECT c.*, u.nombre_completo 
    FROM comodidades c 
    LEFT JOIN usuarios u ON c.id_usuario = u.id 
    ORDER BY c.id DESC
    LIMIT $offset, $resultadosPorPagina");
?>
<main class="content-area">
  <div class="container py-5">
    <div class="text-center mb-5">
      <span class="eyebrow" style="color: #FBB02D !important;">¡Todo para tu odisea!</span>
      <h1 class="display-5 fw-bold">Comodidades</h1>
      <p class="lead text-muted">Todo lo necesario para que tu aventura sea inolvidable.</p>
    </div>

    <div class="d-flex justify-content-center justify-content-md-end mb-4">
      <a href="agregar_comodidades.php" class="btn btn-sm" style="background-color: #FBB02D; border-color: #FBB02D; color: #03071E;">Publica tus servicios</a>
    </div>

    <div class="row g-4">
<?php
if ($consulta && mysqli_num_rows($consulta) > 0) {
    while ($fila = mysqli_fetch_array($consulta)) {
        $nombreUsuario = !empty($fila['nombre_completo']) ? $fila['nombre_completo'] : 'Usuario desconocido';

        echo "
        <div class='col-12 col-md-6 col-lg-4'>
            <div class='card h-100 border-0 shadow-bg' style='border-radius: 15px;'>
              <div class='card-body d-flex flex-column'>
                <div class='mb-3'>
                  <span class='badge me-1' style='background-color: #FBB02D; color: #03071E;'>" . htmlspecialchars($fila['servicio'], ENT_QUOTES) . "</span>
                </div>
                <h5 class='card-title mb-3'>" . htmlspecialchars($fila['titulo'], ENT_QUOTES) . "</h5>
                <p class='card-text text-secondary mb-4'>" . nl2br(htmlspecialchars($fila['descripcion'], ENT_QUOTES)) . "</p>
                <ul class='list-unstyled mb-4 small text-muted'>
                  <li><strong>Precio:</strong> $" . htmlspecialchars($fila['precio'], ENT_QUOTES) . "/Dia</li>
                  <li><strong>Contacto:</strong> " . htmlspecialchars($fila['contacto'], ENT_QUOTES) . "</li>
                  <li><strong>Publicado por:</strong> " . htmlspecialchars($nombreUsuario, ENT_QUOTES) . "</li>
                </ul>
              </div>
            </div>
          </div>";
    }
} else {
    echo "
    <div class='col-12'>
      <div class='alert alert-info text-center'>No hay comodidades registradas aún.</div>
    </div>";
}
?>
    </div>

<?php if ($totalPaginas > 1): ?>
    <div class="pagination-nav">
      <a href="?page=<?php echo max(1, $paginaActual - 1); ?>" class="pagination-btn <?php echo $paginaActual <= 1 ? 'disabled' : ''; ?>">Anterior</a>
      <span class="page-indicator">Página <?php echo $paginaActual; ?> de <?php echo $totalPaginas; ?></span>
      <a href="?page=<?php echo min($totalPaginas, $paginaActual + 1); ?>" class="pagination-btn <?php echo $paginaActual >= $totalPaginas ? 'disabled' : ''; ?>">Siguiente</a>
    </div>
<?php endif; ?>
  </div>
</main>

<?php
include_once 'footer.php';
?>