document.addEventListener("DOMContentLoaded", () => {
  const buscar = document.getElementById("buscar");
  const estado = document.getElementById("filtroEstado");
  const prioridad = document.getElementById("filtroPrioridad");

  const filas = document.querySelectorAll(".ticket-row");

  const contador = document.getElementById("contadorTickets");
  const sinResultados = document.getElementById("sinResultados");

  if (!buscar || !estado || !prioridad) return;

  function normalizar(texto) {
    return texto
      .toLowerCase()
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "");
  }

  function filtrarTickets() {
    const texto = normalizar(buscar.value.trim());
    const estadoSeleccionado = estado.value;
    const prioridadSeleccionada = prioridad.value;

    let visibles = 0;

    filas.forEach((fila) => {
      const contenido = normalizar(fila.textContent);

      const coincideTexto = contenido.includes(texto);

      const coincideEstado =
        !estadoSeleccionado || fila.dataset.estado === estadoSeleccionado;

      const coincidePrioridad =
        !prioridadSeleccionada ||
        fila.dataset.prioridad === prioridadSeleccionada;

      const mostrar = coincideTexto && coincideEstado && coincidePrioridad;

      fila.hidden = !mostrar;

      if (mostrar) visibles++;
    });

    contador.textContent = `${visibles} de ${filas.length} tickets`;

    sinResultados.hidden = visibles !== 0;
  }

  buscar.addEventListener("input", filtrarTickets);
  estado.addEventListener("change", filtrarTickets);
  prioridad.addEventListener("change", filtrarTickets);

  filtrarTickets();
});
