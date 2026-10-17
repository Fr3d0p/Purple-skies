<?php
include_once 'header.php';

$_GET['id'] = isset($_GET['id']) ? intval($_GET['id']) : 0;
$id_destino = $_GET['id'];

$consulta = mysqli_query($conexion, "SELECT * FROM destinos WHERE id = $id_destino");

if ($consulta && mysqli_num_rows($consulta) > 0) {
    $fila = mysqli_fetch_array($consulta);
    $nombre = $fila['nombre'];
    $descripcion = $fila['descripcion'];
    $departamento = $fila['departamento'];
    $imagen = !empty($fila['imagen_url']) ? $fila['imagen_url'] : 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1200&q=80';
    $categoria = $fila['categoria'];
    $clima_promedio = $fila['clima_promedio'];
    $precio_sugerido_usd = $fila['precio_sugerido_usd'];
    $link_ubicacion = $fila['link_ubicacion'];
    $calificacion = isset($fila['calificacion']) ? $fila['calificacion'] : 'Sin calificación';
    $busqueda_restaurantes = 'restaurantes cerca de ' . $nombre . ', ' . $departamento . ', El Salvador';

    $comentarios_query = mysqli_query($conexion, "
        SELECT c.id_calificacion AS id, c.calificacion, c.comentario, u.user AS usuario
        FROM calificaciones c
        LEFT JOIN usuarios u ON u.id = c.id_usuario
        WHERE c.id_destino = $id_destino
        ORDER BY c.id_calificacion DESC
    ");

    $comentarios = [];
    if ($comentarios_query) {
        while ($comentario = mysqli_fetch_assoc($comentarios_query)) {
            $comentarios[] = $comentario;
        }
    }
} else {
    echo "
    <main class='content-area'>
        <div class='container py-5'>
            <div class='alert alert-danger' role='alert'>
                Error 404: Destino no encontrado.
            </div>
        </div>
    </main>
    ";
    include_once 'footer.php';
    exit();
}
?>

<main class="content-area">
  <section class="destination-hero" style="background-image: linear-gradient(rgba(2, 24, 40, 0.62), rgba(2, 24, 40, 0.72)), url('<?php echo htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8'); ?>');">
    <div class="container py-5">
      <div class="row align-items-center min-vh-50">
        <div class="col-lg-8">
          <span class="eyebrow hero-eyebrow"><?php echo htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8'); ?></span>
          <h1 class="destination-title"><?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></h1>
          <p class="destination-subtitle"><?php echo htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8'); ?></p>

          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="<?php echo htmlspecialchars($link_ubicacion, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-warning destination-primary-btn" target="_blank" rel="noopener noreferrer">
              Ver ubicación
            </a>
            <a href="index.php" class="btn btn-outline-light destination-secondary-btn">
              Volver a destinos
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="container py-5">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="destination-card">
          <div class="card-header-top">
            <span class="eyebrow" style="color: #FBB02D !important;">Información general</span>
            <h2 class="destination-section-title">Detalles del destino</h2>
          </div>

          <div class="row g-3 mt-1">
            <div class="col-md-6">
              <div class="detail-item">
                <span class="detail-label">Departamento</span>
                <strong><?php echo htmlspecialchars($departamento, ENT_QUOTES, 'UTF-8'); ?></strong>
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-item">
                <span class="detail-label">Categoría</span>
                <strong><?php echo htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8'); ?></strong>
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-item">
                <span class="detail-label">Clima promedio</span>
                <strong><?php echo htmlspecialchars($clima_promedio, ENT_QUOTES, 'UTF-8'); ?></strong>
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-item">
                <span class="detail-label">Precio sugerido</span>
                <strong>$<?php echo htmlspecialchars($precio_sugerido_usd, ENT_QUOTES, 'UTF-8'); ?> USD</strong>
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-item">
                <span class="detail-label">Calificación</span>
                <strong><?php echo htmlspecialchars($calificacion, ENT_QUOTES, 'UTF-8'); ?> / 5</strong>
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-item">
                <span class="detail-label">Ubicación</span>
                <strong><?php echo htmlspecialchars($departamento, ENT_QUOTES, 'UTF-8'); ?></strong>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="destination-card sidebar-card">
          <div class="card-header-top">
            <span class="eyebrow" style="color: #FBB02D !important;">Mapa</span>
            <h2 class="destination-section-title">Ubicación</h2>
          </div>

          <div class="location-map">
            <iframe
              src="https://maps.google.com/maps?q=<?php echo urlencode($nombre . ', ' . $departamento . ', El Salvador'); ?>&output=embed"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              allowfullscreen>
            </iframe>
          </div>

          <div class="mt-3">
            <a href="<?php echo htmlspecialchars($link_ubicacion, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary w-100" target="_blank" rel="noopener noreferrer">
              Abrir en Google Maps
            </a>
          </div>
        </div>
      </div>
    </div>

    <section class="destination-card restaurants-section mt-5" aria-labelledby="restaurants-title">
      <div class="card-header-top">
        <span class="eyebrow" style="color: #FBB02D !important;">Sabores locales</span>
        <h2 class="destination-section-title" id="restaurants-title">Restaurantes cerca de <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></h2>
        <p class="restaurants-description">Explora restaurantes y lugares para comer en los alrededores de este destino.</p>
      </div>

      <div class="restaurants-map">
        <iframe
          src="https://maps.google.com/maps?q=<?php echo urlencode($busqueda_restaurantes); ?>&output=embed"
          title="Restaurantes cerca de <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen>
        </iframe>
      </div>

      <div class="mt-3">
        <a
          href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo urlencode($busqueda_restaurantes); ?>"
          class="btn btn-primary"
          target="_blank"
          rel="noopener noreferrer">
          Ver restaurantes en Google Maps
        </a>
      </div>
    </section>

    <div class="review-section mt-5">
      <div class="row g-4 align-items-stretch">
        <div class="col-lg-5">
          <div class="rating-form-card">
            <div class="card-header-top">
              <span class="eyebrow" style="color: #FBB02D !important;">Tu opinión</span>
              <h2 class="destination-section-title">Califica este lugar</h2>
            </div>

            <?php if (isset($_SESSION['usuario'])): ?>
              <form action="calificar.php" method="post" class="rating-form">
                <input type="hidden" name="destino_id" value="<?php echo htmlspecialchars($id_destino, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="mb-3">
                  <label class="form-label rating-label" for="calificacion">Calificación</label>
                  <select class="form-select rating-select" id="calificacion" name="calificacion" required>
                    <option value="" disabled selected>Selecciona una calificación</option>
                    <option value="1">1 - Muy malo</option>
                    <option value="2">2 - Malo</option>
                    <option value="3">3 - Regular</option>
                    <option value="4">4 - Bueno</option>
                    <option value="5">5 - Excelente</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label rating-label" for="comentario">Comentario</label>
                  <textarea class="form-control rating-textarea" id="comentario" name="comentario" rows="4" placeholder="Cuéntanos tu experiencia..."></textarea>
                </div>

                <button type="submit" class="btn btn-warning w-100 rating-submit-btn">Enviar calificación</button>
              </form>
            <?php else: ?>
              <div class="login-prompt">
                <p>Inicia sesión para compartir tu experiencia y dejar un comentario.</p>
                <a href="login.php" class="btn btn-primary">Iniciar sesión</a>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="comments-card">
            <div class="card-header-top">
              <span class="eyebrow" style="color: #FBB02D !important;">Reseñas</span>
              <h2 class="destination-section-title">Comentarios de viajeros</h2>
            </div>

            <?php if (!empty($comentarios)): ?>
              <div class="comments-list">
                <?php foreach ($comentarios as $comentario): ?>
                  <article class="comment-item">
                    <div class="comment-header-row">
                      <div class="comment-user">
                        <img
                          src="https://blobatar.dev/avatar/<?php echo urlencode($comentario['usuario'] ?? 'Usuario'); ?>?gen=2"
                          alt="Avatar de <?php echo htmlspecialchars($comentario['usuario'] ?? 'Usuario', ENT_QUOTES, 'UTF-8'); ?>"
                          class="comment-avatar"
                        >
                        <div>
                          <h4><?php echo htmlspecialchars($comentario['usuario'] ?? 'Usuario', ENT_QUOTES, 'UTF-8'); ?></h4>
                        </div>
                      </div>
                      <div class="comment-score" aria-label="Calificación <?php echo htmlspecialchars($comentario['calificacion'], ENT_QUOTES, 'UTF-8'); ?> de 5">
                        <?php echo str_repeat('★', (int) $comentario['calificacion']); ?>
                      </div>
                    </div>

                    <p><?php echo nl2br(htmlspecialchars($comentario['comentario'] ?? '', ENT_QUOTES, 'UTF-8')); ?></p>
                  </article>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="empty-comments">
                <p>Aún no hay comentarios para este destino. ¡Sé el primero en compartir tu experiencia!</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
include_once 'footer.php';
?>