(() => {
  const toggle = document.getElementById("travel-chat-toggle");
  const panel = document.getElementById("travel-chat-panel");
  const closeButton = document.getElementById("travel-chat-close");
  const form = document.getElementById("travel-chat-form");
  const input = document.getElementById("travel-chat-input");
  const sendButton = document.getElementById("travel-chat-send");
  const messagesContainer = document.getElementById("travel-chat-messages");
  const status = document.getElementById("travel-chat-status");
  const conversation = [];

  function setOpen(isOpen) {
    panel.hidden = !isOpen;
    toggle.setAttribute("aria-expanded", String(isOpen));
    toggle.setAttribute(
      "aria-label",
      isOpen ? "Cerrar chat de ayuda sobre destinos" : "Abrir chat de ayuda sobre destinos"
    );
    if (isOpen) {
      input.focus();
    } else {
      toggle.focus();
    }
  }

  function addMessage(content, role) {
    const message = document.createElement("p");
    message.className = `travel-chat-message travel-chat-${role}`;
    message.textContent = content;
    messagesContainer.appendChild(message);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
    return message;
  }

  async function sendMessage(event) {
    event.preventDefault();
    const question = input.value.trim();
    if (!question || sendButton.disabled) {
      return;
    }

    addMessage(question, "user");
    conversation.push({ role: "user", content: question });
    input.value = "";
    input.style.height = "auto";
    sendButton.disabled = true;
    status.textContent = "Consultando los destinos. Ollama puede tardar un poco...";

    try {
      const response = await fetch("chatbot_api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ messages: conversation.slice(-10) })
      });
      const responseBody = await response.text();
      let result;
      try {
        result = JSON.parse(responseBody);
      } catch {
        throw new Error(response.ok
          ? "El servidor devolvió una respuesta no válida. Revisa los registros de PHP."
          : `El servidor devolvió un error (HTTP ${response.status}).`);
      }
      if (!response.ok) {
        throw new Error(result.error || "No se pudo obtener una respuesta.");
      }

      const answer = typeof result.answer === "string" ? result.answer.trim() : "";
      if (!answer) {
        throw new Error("El asistente devolvió una respuesta vacía.");
      }

      conversation.push({ role: "assistant", content: answer });
      addMessage(answer, "assistant");
      status.textContent = "";
    } catch (error) {
      conversation.pop();
      status.textContent = error instanceof Error
        ? error.message
        : "Ocurrió un error al consultar el asistente.";
    } finally {
      sendButton.disabled = false;
      input.focus();
    }
  }

  toggle.addEventListener("click", () => setOpen(panel.hidden));
  closeButton.addEventListener("click", () => setOpen(false));
  form.addEventListener("submit", sendMessage);
  input.addEventListener("input", () => {
    input.style.height = "auto";
    input.style.height = `${Math.min(input.scrollHeight, 100)}px`;
  });
  input.addEventListener("keydown", (event) => {
    if (event.key === "Enter" && !event.shiftKey) {
      event.preventDefault();
      form.requestSubmit();
    }
  });
})();
