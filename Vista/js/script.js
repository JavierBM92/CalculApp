//Abrimos y cerramos las listas.
// ── Abrir/cerrar desplegables ──────────────────────────────────────────
document.querySelectorAll(".desplegable-btn").forEach(function(boton) {
    boton.addEventListener("click", function() {
        boton.nextElementSibling.classList.toggle("open");
    });
});

// ── Estado seleccionado ────────────────────────────────────────────────
let productoSeleccionadoId   = null;

let porcentajeSeleccionadoId = null;
let porcentajeSeleccionadoValor = null;

// ── Selección de producto carga porcentajes por AJAX ───────────────
document.querySelectorAll("#lista-productos li").forEach(function(item) {
    item.addEventListener("click", function() {
        productoSeleccionadoId = this.dataset.id;
        

        // Actualizar texto del botón
        this.closest(".desplegable").querySelector(".desplegable-btn").textContent = this.textContent;
        this.closest(".desplegable-lista").classList.remove("open");

        // Resetear porcentaje
        porcentajeSeleccionadoId    = null;
        porcentajeSeleccionadoValor = null;

        // Cargar porcentajes asociados al producto
        fetch('index.php?accion=porcentajes_ajax&producto_id=' + productoSeleccionadoId)
            .then(r => r.json())
            .then(function(porcentajes) {
                const lista = document.getElementById("lista-porcentajes");
                lista.innerHTML = "";
                porcentajes.forEach(function(p) {
                    const li = document.createElement("li");
                    li.textContent = p.valor + "%";
                    li.dataset.id  = p.id;
                    li.addEventListener("click", function() {
                        porcentajeSeleccionadoId    = this.dataset.id;
                        porcentajeSeleccionadoValor = parseFloat(p.valor); // se usa el valor para calcular
                        // guardamos el valor numérico aparte
                        li.dataset.valor = p.valor;

                        lista.closest(".desplegable").querySelector(".desplegable-btn").textContent = this.textContent;
                        lista.classList.remove("open");
                    });
                    lista.appendChild(li);
                });
            });
    });
});

// ── Calcular ───────────────────────────────────────────────────────────
document.querySelector(".btn-calcular").addEventListener("click", function() {
    const cantidad = parseFloat(document.querySelector(".input-cantidad").value);

    if (!productoSeleccionadoId) {
        alert("Selecciona un producto primero.");
        return;
    }
    // Obtener el valor del porcentaje del li seleccionado
    const liSeleccionado = document.querySelector("#lista-porcentajes li.seleccionado");
    if (!porcentajeSeleccionadoId) {
        alert("Selecciona un porcentaje primero.");
        return;
    }
    if (isNaN(cantidad) || cantidad <= 0) {
        alert("Introduce una cantidad válida.");
        return;
    }

    // El valor está en el texto del botón de porcentaje (ej: "15%")
    const textoPorcentaje = document.querySelectorAll(".desplegable-btn")[1].textContent;
    const valorPorcentaje = parseFloat(textoPorcentaje);
    const resultado = (cantidad * valorPorcentaje) / 100;

    document.querySelector(".label-cantidad").textContent = resultado.toFixed(2);
});

// ── Guardar resultado ──────────────────────────────────────────────────
document.querySelector(".btn-guardar").addEventListener("click", function(e) {
    e.preventDefault();
    const resultado = document.querySelector(".label-cantidad").textContent;

    if (!productoSeleccionadoId || !porcentajeSeleccionadoId || resultado === "Cantidad a usar") {
        alert("Calcula un resultado antes de guardar.");
        return;
    }

    const form = document.querySelector("#form-guardar");
    

    form.querySelector("[name='producto_id']").value   = productoSeleccionadoId;
    form.querySelector("[name='porcentaje_id']").value = porcentajeSeleccionadoId;
    form.querySelector("[name='resultado']").value     = resultado;

    
    form.submit();
});

// ── Mostrar/ocultar resultados ─────────────────────────────────────────
document.querySelector(".caja-resultados").style.display = "none";

document.querySelector(".btn-mostrar").addEventListener("click", function() {
    const caja = document.querySelector(".caja-resultados");
    caja.style.display = caja.style.display === "none" ? "block" : "none";
});