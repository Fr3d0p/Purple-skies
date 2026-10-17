(() => {
  const originInput = document.getElementById("budget-origin");
  const destinationInput = document.getElementById("budget-destination");
  const locationButton = document.getElementById("budget-use-location");
  const locationStatus = document.getElementById("budget-location-status");
  const calculateButton = document.getElementById("budget-calculate");
  const errorBox = document.getElementById("budget-error");
  const geocodeCache = new Map();
  let originCoordinates = null;
  let routeDistance = null;
  let lastGeocodeRequestAt = 0;

  const fields = {
    people: document.getElementById("budget-people"),
    entry: document.getElementById("budget-entry"),
    fuelPrice: document.getElementById("budget-fuel-price"),
    efficiency: document.getElementById("budget-efficiency"),
    roundTrip: document.getElementById("budget-round-trip"),
    foodEnabled: document.getElementById("budget-food-enabled"),
    food: document.getElementById("budget-food"),
    stayEnabled: document.getElementById("budget-stay-enabled"),
    nights: document.getElementById("budget-nights"),
    rooms: document.getElementById("budget-rooms"),
    stay: document.getElementById("budget-stay"),
    extrasEnabled: document.getElementById("budget-extras-enabled"),
    extras: document.getElementById("budget-extras")
  };

  const formatMoney = (amount) => new Intl.NumberFormat("es-SV", {
    style: "currency",
    currency: "USD"
  }).format(amount);

  const numberValue = (field) => {
    const value = Number(field.value);
    return Number.isFinite(value) && value >= 0 ? value : 0;
  };

  function updateSummary() {
    const people = Math.max(1, Math.floor(numberValue(fields.people)));
    const entryTotal = numberValue(fields.entry) * people;
    const foodTotal = fields.foodEnabled.checked ? numberValue(fields.food) * people : 0;
    const stayTotal = fields.stayEnabled.checked
      ? numberValue(fields.nights) * numberValue(fields.rooms) * numberValue(fields.stay)
      : 0;
    const extrasTotal = fields.extrasEnabled.checked ? numberValue(fields.extras) : 0;
    const tripDistance = routeDistance === null
      ? null
      : routeDistance * (fields.roundTrip.checked ? 2 : 1);
    const efficiency = numberValue(fields.efficiency);
    const gallons = tripDistance === null || efficiency <= 0
      ? null
      : tripDistance / (efficiency * 3.785411784);
    const gasTotal = gallons === null ? null : gallons * numberValue(fields.fuelPrice);
    const selectedDestination = destinationInput.selectedOptions[0];
    const destination = selectedDestination && selectedDestination.value
      ? selectedDestination.textContent.trim()
      : "";

    document.getElementById("budget-summary-destination").textContent = destination || "Tu próxima aventura";
    document.querySelector("#budget-distance span").textContent = routeDistance === null
      ? "—"
      : new Intl.NumberFormat("es-SV", { maximumFractionDigits: 1 }).format(routeDistance);
    document.getElementById("budget-route-type").textContent = routeDistance === null
      ? "Calcula la ruta para ver la distancia"
      : fields.roundTrip.checked ? "Solo ida · gasolina ida y vuelta" : "Solo ida";

    document.getElementById("budget-gas-total").textContent = gasTotal === null ? "—" : formatMoney(gasTotal);
    document.getElementById("budget-entry-total").textContent = formatMoney(entryTotal);
    document.getElementById("budget-food-total").textContent = formatMoney(foodTotal);
    document.getElementById("budget-stay-total").textContent = formatMoney(stayTotal);
    document.getElementById("budget-extras-total").textContent = formatMoney(extrasTotal);
    document.getElementById("budget-food-row").hidden = !fields.foodEnabled.checked;
    document.getElementById("budget-stay-row").hidden = !fields.stayEnabled.checked;
    document.getElementById("budget-extras-row").hidden = !fields.extrasEnabled.checked;
    document.getElementById("budget-total").textContent = gasTotal === null
      ? routeDistance === null ? "Calcula la ruta" : "Revisa el rendimiento"
      : formatMoney(gasTotal + entryTotal + foodTotal + stayTotal + extrasTotal);
    document.getElementById("budget-per-person").textContent = gasTotal === null
      ? routeDistance === null ? "El total aparecerá al calcular la ruta" : "Indica el rendimiento del vehículo"
      : `Para ${people} ${people === 1 ? "persona" : "personas"}`;
  }

  function clearRoute() {
    routeDistance = null;
    updateSummary();
  }

  function setError(message) {
    errorBox.textContent = message;
    errorBox.hidden = !message;
  }

  async function geocode(query, expectedDepartment = "") {
    const normalizedQuery = query.trim().toLocaleLowerCase();
    if (geocodeCache.has(normalizedQuery)) {
      const cached = geocodeCache.get(normalizedQuery);
      return expectedDepartment && !cached.displayName.includes(expectedDepartment.toLocaleLowerCase())
        ? null
        : cached.coordinates;
    }

    const params = new URLSearchParams({
      q: /,\s*El Salvador\s*$/i.test(query) ? query : `${query}, El Salvador`,
      format: "jsonv2",
      limit: "1",
      countrycodes: "sv"
    });
    const delay = Math.max(0, 1000 - (Date.now() - lastGeocodeRequestAt));
    if (delay) {
      await new Promise((resolve) => window.setTimeout(resolve, delay));
    }
    lastGeocodeRequestAt = Date.now();
    const response = await fetch(`https://nominatim.openstreetmap.org/search?${params}`);
    if (!response.ok) {
      throw new Error("No se pudo buscar una ubicación. Intenta nuevamente.");
    }

    const results = await response.json();
    if (!results.length) {
      return null;
    }

    const displayName = (results[0].display_name || "").toLocaleLowerCase();
    if (expectedDepartment && !displayName.includes(expectedDepartment.toLocaleLowerCase())) {
      return null;
    }

    const coordinates = {
      latitude: Number(results[0].lat),
      longitude: Number(results[0].lon)
    };
    geocodeCache.set(normalizedQuery, { coordinates, displayName });
    return coordinates;
  }

  async function geocodeDestination(option) {
    const mapLink = option.dataset.mapLink || "";
    const coordinatePatterns = [
      /@(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/,
      /!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/,
      /(?:[?&](?:q|query|ll|center)=)(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/i
    ];

    for (const pattern of coordinatePatterns) {
      const match = mapLink.match(pattern);
      if (match) {
        return {
          latitude: Number(match[1]),
          longitude: Number(match[2])
        };
      }
    }

    const name = option.dataset.name;
    const department = option.dataset.department;
    const queries = [
      `${name}, ${department}, El Salvador`,
      `${department}, ${name}, El Salvador`
    ];

    for (const query of queries) {
      const coordinates = await geocode(query, department);
      if (coordinates) {
        return coordinates;
      }
    }

    throw new Error(`No encontramos "${name}" en ${department}. Revisa el enlace de Google Maps del destino o intenta más tarde.`);
  }

  function getCurrentLocation() {
    setError("");
    if (!navigator.geolocation) {
      locationStatus.textContent = "Este navegador no permite obtener la ubicación.";
      return;
    }

    locationButton.disabled = true;
    locationButton.textContent = "Obteniendo ubicación...";
    locationStatus.textContent = "Acepta el permiso del navegador para usar tu ubicación.";

    navigator.geolocation.getCurrentPosition(
      (position) => {
        originCoordinates = {
          latitude: position.coords.latitude,
          longitude: position.coords.longitude
        };
        originInput.value = "Mi ubicación actual";
        locationStatus.textContent = "Ubicación actual lista para calcular la ruta.";
        locationButton.disabled = false;
        locationButton.textContent = "Usar mi ubicación";
        clearRoute();
      },
      (error) => {
        originCoordinates = null;
        locationStatus.textContent = error.code === error.PERMISSION_DENIED
          ? "No se autorizó el acceso. Escribe tu punto de partida manualmente."
          : "No pudimos obtener tu ubicación. Escribe tu punto de partida manualmente.";
        locationButton.disabled = false;
        locationButton.textContent = "Usar mi ubicación";
      },
      { enableHighAccuracy: false, timeout: 10000, maximumAge: 300000 }
    );
  }

  async function calculateRoute() {
    setError("");
    const originText = originInput.value.trim();
    const selectedDestination = destinationInput.selectedOptions[0];
    const destinationText = selectedDestination ? selectedDestination.value.trim() : "";
    const efficiency = numberValue(fields.efficiency);

    if (!originText) {
      setError("Escribe tu punto de partida o usa el botón de ubicación.");
      originInput.focus();
      return;
    }
    if (!destinationText) {
      setError("Escribe el destino al que quieres viajar.");
      destinationInput.focus();
      return;
    }
    if (efficiency <= 0) {
      setError("El rendimiento del vehículo debe ser mayor que cero.");
      fields.efficiency.focus();
      return;
    }

    calculateButton.disabled = true;
    calculateButton.textContent = "Calculando ruta...";

    try {
      let origin = originCoordinates;
      if (!origin) {
        origin = await geocode(originText);
        if (!origin) {
          throw new Error(`No encontramos el punto de partida "${originText}". Revisa el nombre e intenta otra vez.`);
        }
      }
      const destination = await geocodeDestination(selectedDestination);
      const routeUrl = `https://router.project-osrm.org/route/v1/driving/${origin.longitude},${origin.latitude};${destination.longitude},${destination.latitude}?overview=false`;
      const response = await fetch(routeUrl);
      if (!response.ok) {
        throw new Error("No se pudo consultar la ruta. Intenta nuevamente.");
      }

      const routeData = await response.json();
      if (routeData.code !== "Ok" || !routeData.routes || !routeData.routes.length) {
        throw new Error("No encontramos una ruta en vehículo entre esos lugares.");
      }

      routeDistance = routeData.routes[0].distance / 1000;
      updateSummary();
      locationStatus.textContent = "Ruta estimada calculada correctamente.";
    } catch (error) {
      setError(error instanceof Error ? error.message : "Ocurrió un error al calcular la ruta.");
    } finally {
      calculateButton.disabled = false;
      calculateButton.textContent = "Calcular distancia y presupuesto";
    }
  }

  locationButton.addEventListener("click", getCurrentLocation);
  calculateButton.addEventListener("click", calculateRoute);

  originInput.addEventListener("input", () => {
    originCoordinates = null;
    locationStatus.textContent = "Se usará el lugar escrito para calcular la ruta.";
    clearRoute();
  });
  destinationInput.addEventListener("input", () => {
    clearRoute();
  });
  destinationInput.addEventListener("change", () => {
    const selectedDestination = destinationInput.selectedOptions[0];
    const suggestedPrice = selectedDestination ? Number(selectedDestination.dataset.price) : 0;
    fields.entry.value = Number.isFinite(suggestedPrice) && suggestedPrice >= 0 ? suggestedPrice : 0;
    clearRoute();
  });

  document.querySelectorAll(".budget-live-input").forEach((field) => {
    field.addEventListener("input", updateSummary);
    field.addEventListener("change", updateSummary);
  });

  [
    [fields.foodEnabled, fields.food],
    [fields.stayEnabled, fields.nights],
    [fields.stayEnabled, fields.rooms],
    [fields.stayEnabled, fields.stay],
    [fields.extrasEnabled, fields.extras]
  ].forEach(([toggle, input]) => {
    toggle.addEventListener("change", () => {
      input.disabled = !toggle.checked;
    });
  });

  updateSummary();
})();
