<?php
include_once 'conexion.php';
include_once 'header.php';
$rol = $_SESSION['rol'];

$paginaActual = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$resultadosPorPagina = 6;

$departamento = isset($_SESSION['departamento']) ? $_SESSION['departamento'] : "todos";
$categoria = isset($_SESSION['categoria']) ? $_SESSION['categoria'] : "todos";
$buscar = isset($_SESSION['buscar']) ? $_SESSION['buscar'] : "";

$condiciones = [];

if ($departamento != 'todos') {
    $condiciones[] = "departamento = '" . mysqli_real_escape_string($conexion, $departamento) . "'";
}

if ($categoria != 'todos') {
    $condiciones[] = "categoria = '" . mysqli_real_escape_string($conexion, $categoria) . "'";
}

if (!empty($buscar)) {
    $buscarEscaped = mysqli_real_escape_string($conexion, $buscar);
    $condiciones[] = "(nombre LIKE '%$buscarEscaped%' OR descripcion LIKE '%$buscarEscaped%' OR departamento LIKE '%$buscarEscaped%' OR categoria LIKE '%$buscarEscaped%' OR clima_promedio LIKE '%$buscarEscaped%' OR precio_sugerido_usd LIKE '%$buscarEscaped%')";
}

$whereSql = $condiciones ? " WHERE " . implode(" AND ", $condiciones) : "";

$totalResultado = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM destinos $whereSql");
$totalData = mysqli_fetch_assoc($totalResultado);
$totalRegistros = (int) $totalData['total'];
$totalPaginas = $totalRegistros > 0 ? (int) ceil($totalRegistros / $resultadosPorPagina) : 1;

$paginaActual = min($paginaActual, $totalPaginas);
$offset = ($paginaActual - 1) * $resultadosPorPagina;

$consulta = mysqli_query($conexion, "SELECT * FROM destinos $whereSql ORDER BY id DESC LIMIT $offset, $resultadosPorPagina");
?>
<main class="content-area">
  <section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content text-center">
      <div class="hero-brand">
        <img src="logo_ps.svg" alt="Logo de Purple Skies">
        <span>Purple Skies</span>
      </div>
      <h1 class="hero-title">Descubre El Salvador</h1>
      <p class="hero-subtitle">Descubre los mejores destinos turísticos de El Salvador.</p>
    </div>
  </section>

  <div class="container py-5" id="destinos">
    <div class="text-center mb-5">
      <span class="eyebrow" style="color: #FBB02D !important;">Destinos destacados</span>
      <h2 class="display-5 fw-bold">Destinos a visitar</h2>
      <p class="lead text-muted">Explora lugares únicos con clima, precio y ubicación en un solo sitio.</p>
    </div>

    <div class="row g-4">
<?php
if ($consulta && mysqli_num_rows($consulta) > 0) {
    while ($fila = mysqli_fetch_array($consulta)) {
        echo "
        <div class='col-12 col-md-6 col-lg-4'>
        <a href='lugar.php?id=" . $fila['id'] . "' class='text-decoration-none text-dark'>
            <div class='card h-100 border-0 shadow-bg' style='border-radius: 15px;'>
              <div class='card-body d-flex flex-column'>
                <div class='mb-3'>
                  <span class='badge me-1' style='background-color: #FBB02D; color: #03071E;'> " . $fila['categoria'] . "</span>
                </div>
                <img src='" . $fila['imagen_url'] . "' class='card-img-top mb-3' height='100' width='100' style='object-fit: cover;' alt='" . $fila['nombre'] . "'>
                <h5 class='card-title mb-3'>" . $fila['nombre'] . "</h5>
                <p class='card-text text-secondary mb-4'>" . $fila['descripcion'] . "</p>
                <a href='" . $fila['link_ubicacion'] . "' class='mt-auto btn btn-sm btn-warning' style='border-color: #FBB02D; color: #03071E;' target='_blank'>Ver ubicación</a>
              </div>
            </div>
          </a>
          </div>";
    }
} else {
    echo "
    <div class='col-12'>
      <div class='alert alert-info text-center'>No se encontraron destinos.</div>
    </div>";
}
?>
    </div>

<?php if ($totalPaginas > 1): ?>
    <div class="pagination-nav">
      <a href="?page=<?php echo max(1, $paginaActual - 1); ?>#destinos" class="pagination-btn <?php echo $paginaActual <= 1 ? 'disabled' : ''; ?>">Anterior</a>
      <span class="page-indicator">Página <?php echo $paginaActual; ?> de <?php echo $totalPaginas; ?></span>
      <a href="?page=<?php echo min($totalPaginas, $paginaActual + 1); ?>#destinos" class="pagination-btn <?php echo $paginaActual >= $totalPaginas ? 'disabled' : ''; ?>">Siguiente</a>
    </div>
<?php endif; ?>
  </div>
</main>
<?php
include_once 'footer.php';
?>