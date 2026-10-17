<?php
include_once 'conexion.php';
include_once 'header.php';
$destinosCalculadora = mysqli_query($conexion, "SELECT nombre, departamento, precio_sugerido_usd, link_ubicacion FROM destinos ORDER BY nombre");
?>
<main class="content-area">
  <section class="container budget-section">
    <div class="budget-heading text-center">
      <span class="eyebrow">Planea tu próxima aventura</span>
      <h1 class="display-5 fw-bold">Calcula tu presupuesto</h1>
      <p class="lead text-muted">Una estimación sencilla para saber cuánto llevar a tu viaje.</p>
    </div>

    <div class="budget-layout">
      <div class="budget-card">
        <div class="budget-step-heading">
          <span class="budget-step-number">1</span>
          <div>
            <h2>Tu viaje</h2>
            <p>Indica tu punto de partida y destino.</p>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label budget-label" for="budget-origin">¿Desde dónde sales?</label>
          <div class="input-group">
            <input class="form-control budget-input" id="budget-origin" type="text" placeholder="Ej. San Salvador" autocomplete="street-address">
            <button class="btn budget-location-button" type="button" id="budget-use-location">Usar mi ubicación</button>
          </div>
          <div class="form-text" id="budget-location-status">Tu ubicación solo se usará para calcular esta ruta.</div>
        </div>

        <div class="mb-4">
          <label class="form-label budget-label" for="budget-destination">¿A dónde quieres ir?</label>
          <select class="form-select budget-input" id="budget-destination" required>
            <option value="">Selecciona un destino</option>
            <?php if ($destinosCalculadora): ?>
              <?php while ($destino = mysqli_fetch_assoc($destinosCalculadora)): ?>
                <option
                  value="<?php echo htmlspecialchars($destino['nombre'] . ', ' . $destino['departamento'] . ', El Salvador', ENT_QUOTES, 'UTF-8'); ?>"
                  data-price="<?php echo htmlspecialchars((string) $destino['precio_sugerido_usd'], ENT_QUOTES, 'UTF-8'); ?>"
                  data-name="<?php echo htmlspecialchars($destino['nombre'], ENT_QUOTES, 'UTF-8'); ?>"
                  data-department="<?php echo htmlspecialchars($destino['departamento'], ENT_QUOTES, 'UTF-8'); ?>"
                  data-map-link="<?php echo htmlspecialchars($destino['link_ubicacion'], ENT_QUOTES, 'UTF-8'); ?>">
                  <?php echo htmlspecialchars($destino['nombre'] . ' — ' . $destino['departamento'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php endwhile; ?>
            <?php endif; ?>
          </select>
        </div>

        <div class="budget-step-heading budget-step-heading-spaced">
          <span class="budget-step-number">2</span>
          <div>
            <h2>Personaliza tus gastos</h2>
            <p>Ajusta los valores según tu plan.</p>
          </div>
        </div>

        <div class="budget-field-grid">
          <div>
            <label class="form-label budget-label" for="budget-people">Personas</label>
            <input class="form-control budget-input budget-live-input" id="budget-people" type="number" min="1" max="50" step="1" value="1">
          </div>
          <div>
            <label class="form-label budget-label" for="budget-entry">Entrada por persona <span class="budget-unit">(USD)</span></label>
            <input class="form-control budget-input budget-live-input" id="budget-entry" type="number" min="0" step="0.01" value="0">
            <div class="form-text">Se carga el precio sugerido del destino; puedes modificarlo.</div>
          </div>
          <div>
            <label class="form-label budget-label" for="budget-fuel-price">Gasolina por galón <span class="budget-unit">(USD)</span></label>
            <input class="form-control budget-input budget-live-input" id="budget-fuel-price" type="number" min="0" step="0.01" value="4.00">
            <div class="form-text">Precio de referencia editable.</div>
          </div>
          <div>
            <label class="form-label budget-label" for="budget-efficiency">Rendimiento del vehículo <span class="budget-unit">(km/L)</span></label>
            <input class="form-control budget-input budget-live-input" id="budget-efficiency" type="number" min="0.1" step="0.1" value="12">
          </div>
        </div>

        <label class="budget-option" for="budget-round-trip">
          <input class="form-check-input budget-live-input" id="budget-round-trip" type="checkbox" checked>
          <span><strong>Incluir viaje de regreso</strong><small>Calcula combustible para ida y vuelta.</small></span>
        </label>

        <div class="budget-option-card">
          <label class="budget-option budget-option-toggle" for="budget-food-enabled">
            <input class="form-check-input budget-live-input" id="budget-food-enabled" type="checkbox">
            <span><strong>Comida</strong><small>Estimado por persona para todo el viaje.</small></span>
          </label>
          <div class="budget-optional-field">
            <label class="visually-hidden" for="budget-food">Comida por persona en USD</label>
            <div class="input-group">
              <span class="input-group-text">$</span>
              <input class="form-control budget-input budget-live-input" id="budget-food" type="number" min="0" step="0.01" value="15" disabled>
            </div>
          </div>
        </div>

        <div class="budget-option-card budget-option-stay">
          <label class="budget-option budget-option-toggle" for="budget-stay-enabled">
            <input class="form-check-input budget-live-input" id="budget-stay-enabled" type="checkbox">
            <span><strong>Estadía</strong><small>Agrega hospedaje por noche.</small></span>
          </label>
          <div class="budget-optional-fields budget-stay-fields">
            <div>
              <label class="visually-hidden" for="budget-nights">Noches</label>
              <input class="form-control budget-input budget-live-input" id="budget-nights" type="number" min="1" max="30" step="1" value="1" disabled>
              <span class="budget-input-caption">Noches</span>
            </div>
            <div>
              <label class="visually-hidden" for="budget-rooms">Habitaciones</label>
              <input class="form-control budget-input budget-live-input" id="budget-rooms" type="number" min="1" max="20" step="1" value="1" disabled>
              <span class="budget-input-caption">Habitaciones</span>
            </div>
            <div>
              <label class="visually-hidden" for="budget-stay">Precio por noche y habitación</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input class="form-control budget-input budget-live-input" id="budget-stay" type="number" min="0" step="0.01" value="40" disabled>
              </div>
              <span class="budget-input-caption">Por habitación/noche</span>
            </div>
          </div>
        </div>

        <div class="budget-option-card">
          <label class="budget-option budget-option-toggle" for="budget-extras-enabled">
            <input class="form-check-input budget-live-input" id="budget-extras-enabled" type="checkbox">
            <span><strong>Parqueo y otros gastos</strong><small>Peajes, parqueo u otros gastos del viaje.</small></span>
          </label>
          <div class="budget-optional-field">
            <label class="visually-hidden" for="budget-extras">Otros gastos en USD</label>
            <div class="input-group">
              <span class="input-group-text">$</span>
              <input class="form-control budget-input budget-live-input" id="budget-extras" type="number" min="0" step="0.01" value="5" disabled>
            </div>
          </div>
        </div>

        <button class="btn budget-calculate-button w-100" type="button" id="budget-calculate">
          Calcular distancia y presupuesto
        </button>
        <p class="budget-privacy-note">La distancia se consulta en OpenStreetMap y OSRM para generar una ruta aproximada. Los precios son estimados y puedes modificarlos.</p>
        <div class="budget-error" id="budget-error" role="alert" hidden></div>
      </div>

      <aside class="budget-summary" aria-live="polite">
        <div class="budget-summary-top">
          <span class="budget-summary-icon" aria-hidden="true">✦</span>
          <span>RESUMEN DE TU VIAJE</span>
        </div>
        <p class="budget-destination-label" id="budget-summary-destination">Tu próxima aventura</p>
        <div class="budget-distance">
          <span>Distancia estimada</span>
          <strong id="budget-distance"><span>—</span> <small>km</small></strong>
          <small id="budget-route-type">Calcula la ruta para ver la distancia</small>
        </div>
        <div class="budget-cost-list">
          <div><span>Gasolina</span><strong id="budget-gas-total">$0.00</strong></div>
          <div><span>Entradas</span><strong id="budget-entry-total">$0.00</strong></div>
          <div id="budget-food-row" hidden><span>Comida</span><strong id="budget-food-total">$0.00</strong></div>
          <div id="budget-stay-row" hidden><span>Estadía</span><strong id="budget-stay-total">$0.00</strong></div>
          <div id="budget-extras-row" hidden><span>Parqueo y otros</span><strong id="budget-extras-total">$0.00</strong></div>
        </div>
        <div class="budget-total">
          <span>Presupuesto total</span>
          <strong id="budget-total">$0.00</strong>
          <small id="budget-per-person">Para 1 persona</small>
        </div>
        <p class="budget-summary-footnote">El costo de gasolina usa la distancia de ruta, el rendimiento indicado y el precio por galón.</p>
      </aside>
    </div>
  </section>
</main>
<script src="presupuesto.js"></script>
<?php include_once 'footer.php'; ?>
