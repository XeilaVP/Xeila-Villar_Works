
document.addEventListener("DOMContentLoaded", () => {

    const modal = document.querySelector("#modal-proyecto");
    if (!modal) return;

    const contenido = modal.querySelector(".modal-contenido");
    const cerrar = modal.querySelector(".modal-cerrar");
    const panel = modal.querySelector(".modal-panel");
    const lateral = modal.querySelector(".modal-lateral");
    const caso = modal.querySelector(".modal-caso");
    const empresa = modal.querySelector(".modal-empresa");

    let observadores = [];

    function iniciarAnimaciones() {
        const elementos = [...contenido.querySelectorAll("[data-aos]")];
        const reducido = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        elementos.forEach(elemento => elemento.classList.add("aos-init"));

        if (reducido || !("IntersectionObserver" in window)) {
            elementos.forEach(elemento => elemento.classList.add("aos-animate"));
            return;
        }

        const grupos = new Map();
        elementos.forEach(elemento => {
            const selector = elemento.dataset.aosAnchor;
            const ancla = (selector && contenido.querySelector(selector)) || elemento;
            const offset = Math.min(Number(elemento.dataset.aosOffset || 120), contenido.clientHeight / 3);
            if (!grupos.has(offset)) grupos.set(offset, new Map());
            const objetivos = grupos.get(offset);
            if (!objetivos.has(ancla)) objetivos.set(ancla, []);
            objetivos.get(ancla).push(elemento);
        });

        grupos.forEach((objetivos, offset) => {
            const observador = new IntersectionObserver(entradas => {
                entradas.forEach(entrada => {
                    if (!entrada.isIntersecting) return;
                    objetivos.get(entrada.target).forEach(elemento => elemento.classList.add("aos-animate"));
                    observador.unobserve(entrada.target);
                });
            }, { root: contenido, rootMargin: `0px 0px -${offset}px 0px` });

            objetivos.forEach((_, objetivo) => observador.observe(objetivo));
            observadores.push(observador);
        });
    }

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
                document.dispatchEvent(new Event("proyecto:abrir"));
                document.body.style.overflow = "hidden";
                document.documentElement.style.overflow = "hidden";
                try {
                    modal.showModal();
                } catch (error) {
                    document.body.style.overflow = overflowBody;
                    document.documentElement.style.overflow = overflowHtml;
                    document.dispatchEvent(new Event("proyecto:cerrar"));
                    throw error;
                }
                contenido.scrollTop = 0;
                cerrar.focus({ preventScroll: true });

                // Las animaciones del caso comienzan cuando el panel ha llegado a su posición.
                await Promise.allSettled(panel.getAnimations().map(animacion => animacion.finished));
                if (!modal.open || modal.classList.contains("cerrando") || enlaceActivo !== enlace) return;
                iniciarAnimaciones();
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
        observadores.forEach(observador => observador.disconnect());
        observadores = [];
        modal.classList.remove("cerrando");
        document.body.style.overflow = overflowBody;
        document.documentElement.style.overflow = overflowHtml;
        document.dispatchEvent(new Event("proyecto:cerrar"));
        contenido.innerHTML = "";
        enlaceActivo?.focus({ preventScroll: true });
        enlaceActivo = null;
    });

});
