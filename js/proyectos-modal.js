
document.addEventListener("DOMContentLoaded", () => {

    const modal = document.querySelector("#modal-proyecto");
    if (!modal) return;

    const contenido = modal.querySelector(".modal-contenido");
    const cerrar = modal.querySelector(".modal-cerrar");
    const panel = modal.querySelector(".modal-panel");
    const lateral = modal.querySelector(".modal-lateral");
    const caso = modal.querySelector(".modal-caso");
    const empresa = modal.querySelector(".modal-empresa");

    let tooltips = [];
    let limpiarComponentes = null;
    let peticion = null;
    let enlaceActivo = null;
    let overflowBody = "";
    let overflowHtml = "";

    // ABRIR PROYECTOS
    document.querySelectorAll("[data-proyecto]").forEach(enlace => {

        enlace.addEventListener("click", async (e) => {
            if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button !== 0) return;
            e.preventDefault();
            if (modal.open) return;

            peticion?.abort();
            const controlador = new AbortController();
            peticion = controlador;
            const ruta = enlace.getAttribute("href");

            try {
                const respuesta = await fetch(ruta, { signal: controlador.signal });
                if (!respuesta.ok) throw new Error("Error al cargar el proyecto");
                const html = await respuesta.text();
                if (controlador.signal.aborted) return;

                contenido.innerHTML = html;
                const referencia = contenido.querySelectorAll(".proyecto-detalle-cabecera > div:first-child > span");
                caso.textContent = referencia[0]?.textContent.trim() || "";
                empresa.textContent = referencia[1]?.textContent.trim() || "";
                enlaceActivo = enlace;
                overflowBody = document.body.style.overflow;
                overflowHtml = document.documentElement.style.overflow;
                modal.showModal();
                document.body.style.overflow = "hidden";
                document.documentElement.style.overflow = "hidden";
                contenido.scrollTop = 0;
                limpiarComponentes = window.inicializarComponentesProyecto?.(contenido);
                contenido.querySelectorAll("a, button").forEach(elemento => elemento.classList.add("cursor-pointer"));

                const puntos = contenido.querySelectorAll(".punto-interactivo[data-tippy-content]");
                if (puntos.length && typeof window.tippy === "function") {
                    tooltips = window.tippy(puntos, {
                        appendTo: () => modal,
                        placement: "top",
                        trigger: "mouseenter focus click",
                        maxWidth: 280,
                        interactive: false
                    });
                }
                cerrar.focus({ preventScroll: true });

            } catch (error) {
                if (error.name !== "AbortError") {
                    console.error(error);
                    if (!modal.open) window.location.href = ruta;
                }
            } finally {
                if (peticion === controlador) peticion = null;
            }
        });
    });

    // CERRAR MODAL: botón, Escape o clic en el fondo.
    async function cerrarModal() {
        if (!modal.open || modal.classList.contains("cerrando")) return;
        modal.classList.add("cerrando");
        const animaciones = panel.getAnimations();
        await Promise.allSettled(animaciones.map(animacion => animacion.finished));
        modal.close();
    }

    cerrar.addEventListener("click", cerrarModal);

    modal.addEventListener("cancel", e => {
        e.preventDefault();
        cerrarModal();
    });

    modal.addEventListener("click", e => {
        if (e.target === modal || e.target === lateral) cerrarModal();
    });

    // LIMPIAR AL CERRAR
    modal.addEventListener("close", () => {
        tooltips.forEach(instance => instance.destroy());
        tooltips = [];
        limpiarComponentes?.();
        limpiarComponentes = null;
        modal.classList.remove("cerrando");
        document.body.style.overflow = overflowBody;
        document.documentElement.style.overflow = overflowHtml;
        contenido.innerHTML = "";
        enlaceActivo?.focus({ preventScroll: true });
        enlaceActivo = null;
    });

});
