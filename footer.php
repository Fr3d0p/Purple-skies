<?php
if (basename($_SERVER['PHP_SELF']) !== 'presupuesto.php') {
  echo '<a class="budget-floating-button" href="presupuesto.php" aria-label="Abrir calculadora de presupuesto">
    <span class="budget-floating-icon" aria-hidden="true">＄</span>
    <span>Calcula tu presupuesto</span>
  </a>';
}
?>
  <section class="travel-chat" aria-label="Asistente de destinos">
    <div class="travel-chat-panel" id="travel-chat-panel" hidden>
      <header class="travel-chat-header">
        <div>
          <strong>Asistente de destinos</strong>
          <span>Respuestas sobre los lugares de Purple Skies</span>
        </div>
        <button class="travel-chat-close" id="travel-chat-close" type="button" aria-label="Cerrar chat">×</button>
      </header>
      <div class="travel-chat-messages" id="travel-chat-messages" role="log" aria-live="polite">
        <p class="travel-chat-message travel-chat-assistant">¡Hola! Soy Tobias, puedo ayudarte con dudas sobre nuestros destinos, ubicación, clima y precios. ¿Qué te gustaría saber?</p>
      </div>
      <form class="travel-chat-form" id="travel-chat-form">
        <label class="visually-hidden" for="travel-chat-input">Escribe tu pregunta sobre destinos</label>
        <textarea id="travel-chat-input" rows="1" maxlength="1000" placeholder="Pregunta sobre un destino..." required></textarea>
        <button type="submit" id="travel-chat-send" aria-label="Enviar pregunta">Enviar</button>
      </form>
      <p class="travel-chat-status" id="travel-chat-status" role="status"></p>
    </div>
  </section>
  <button class="mascota-chat-toggle" id="travel-chat-toggle" type="button" aria-label="Abrir chat de ayuda sobre destinos" aria-expanded="false" aria-controls="travel-chat-panel" title="Pregúntame sobre los destinos">
    <img src="https://blobatar.dev/avatar/tobias?gen=2&tone=0.71&hue=276.48" alt="" class="mascota">
  </button>
  <footer class="footer py-4 border-top" style="background-color: #03071E !important;">
    <div class="container text-center">
      <p class="mb-0" style="color: #FFFFFF;">© 2026 Purple Skies. Inspirando viajes con estilo.</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  <script src="chatbot.js"></script>
  </body>
</html>   
