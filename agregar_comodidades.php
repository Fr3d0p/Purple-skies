<?php
include_once 'header.php';
?>
<main class="content-area">
  <div class="container py-5">
    <div class="text-center mb-5">
      <span class="eyebrow" style="color: #FBB02D;">Administra las comodidades</span>
      <h1 class="display-5 fw-bold">Agregar comodidades</h1>
      <p class="lead text-muted">Completa el formulario para añadir una nueva comodidad a la plataforma.</p>
    </div>
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <form action="procesar_agregar_comodidades.php" method="POST" class="card p-4 shadow-sm border-0">
          <div class="mb-3">
            <label for="servicio" class="form-label">Servicio</label>
            <select name="servicio" id="servicio" class="form-control" required>
              <option value="">Seleccionar servicio</option>
              <option value="alojamiento">Alojamiento</option>
              <option value="transporte">Transporte</option>
              <option value="actividades">Actividades</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" name="titulo" id="titulo" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" rows="4" class="form-control" required></textarea>
          </div>

          <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" name="precio" id="precio" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="contacto" class="form-label">Contacto</label>
            <input type="text" name="contacto" id="contacto" class="form-control" required>
          </div>

          <input type="submit" value="Agregar comodidad" class="btn mt-4 w-100" style="background-color: #FBB02D; border-color: #FBB02D; color: #03071E;">
        </form>
      </div>
    </div>
  </div>
</main>
<?php
include_once 'footer.php';
?>
