/* Visor global de capturas: también funciona con proyectos cargados dinámicamente. */
(() => {
    function iniciarLightbox() {
        const visor = document.createElement('dialog');
        visor.className = 'lightbox';
        visor.setAttribute('aria-label', 'Visor de imágenes del proyecto');
        visor.setAttribute('data-lenis-prevent', '');
        document.body.appendChild(visor);

        let instancia = null;
        let cargando = false;

        // Las dimensiones reales permiten a PhotoSwipe calcular el zoom y el arrastre.
        async function obtenerImagen(original) {
            const src = original.currentSrc || original.src;
            if (!src) return null;

            let imagen = original;
            if (!imagen.naturalWidth || !imagen.naturalHeight) {
                imagen = new Image();
                imagen.src = src;
                try {
                    await imagen.decode();
                } catch {
                    return null;
                }
            }

            return {
                src,
                width: imagen.naturalWidth,
                height: imagen.naturalHeight,
                alt: original.alt || 'Captura del proyecto'
            };
        }

        // La delegación detecta también las capturas insertadas mediante fetch().
        document.addEventListener('click', async evento => {
            const original = evento.target.closest('img');
            if (!original || !original.closest('.proyecto-detalle') || original.closest('a, button')) return;
            if (cargando || instancia) return;

            cargando = true;
            const focoAnterior = document.activeElement;
            const pista = original.closest('.carrusel-pista');
            const imagenes = pista ? [...pista.querySelectorAll('img')] : [original];

            let overflowBody;
            let overflowHtml;

            function cerrarVisor() {
                if (visor.open) visor.close();
                if (overflowBody !== undefined) document.body.style.overflow = overflowBody;
                if (overflowHtml !== undefined) document.documentElement.style.overflow = overflowHtml;
                instancia = null;
                focoAnterior?.focus({ preventScroll: true });
            }

            try {
                const [{ default: PhotoSwipe }, datos] = await Promise.all([
                    import('https://cdn.jsdelivr.net/npm/photoswipe@5.4.4/dist/photoswipe.esm.js'),
                    Promise.all(imagenes.map(obtenerImagen))
                ]);

                const seleccionada = datos[imagenes.indexOf(original)];
                const galeria = datos.filter(Boolean);
                if (!original.isConnected || !seleccionada || !galeria.length) return;

                const movil = window.matchMedia('(max-width: 700px), (pointer: coarse)').matches;

                overflowBody = document.body.style.overflow;
                overflowHtml = document.documentElement.style.overflow;
                document.body.style.overflow = 'hidden';
                document.documentElement.style.overflow = 'hidden';

                // Un segundo diálogo nativo queda por encima del modal de proyectos.
                visor.showModal();

                instancia = new PhotoSwipe({
                    dataSource: galeria,
                    index: galeria.indexOf(seleccionada),
                    appendToEl: visor,
                    bgOpacity: 1,
                    showHideAnimationType: 'fade',
                    zoom: !movil,
                    wheelToZoom: !movil,
                    maxZoomLevel: zoom => Math.max(1, zoom.fit * 4),
                    escKey: false,
                    returnFocus: false,
                    closeTitle: 'Cerrar visor',
                    zoomTitle: 'Ampliar imagen',
                    arrowPrevTitle: 'Imagen anterior',
                    arrowNextTitle: 'Imagen siguiente',
                    errorMsg: 'No se ha podido cargar la imagen'
                });

                instancia.on('destroy', cerrarVisor);
                instancia.init();
            } catch (error) {
                console.error('No se ha podido abrir PhotoSwipe:', error);
                instancia?.destroy();
                cerrarVisor();
            } finally {
                cargando = false;
            }
        });

        visor.addEventListener('cancel', evento => {
            evento.preventDefault();
            instancia?.close();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciarLightbox, { once: true });
    } else {
        iniciarLightbox();
    }
})();

// Galerías de Gráfico y Marketing: un diálogo nativo por página.
(() => {
    const popup = document.querySelector("#galeria-popup");
    if (!popup || !popup.showModal) return;

    const titulo = popup.querySelector("h2");
    const medio = popup.querySelector(".galeria-popup-medio");
    const texto = popup.querySelector(".galeria-popup-texto");
    const figma = popup.querySelector(".galeria-popup-figma");
    const miniaturas = popup.querySelector(".galeria-popup-miniaturas");
    const anterior = popup.querySelector("[data-anterior]");
    const siguiente = popup.querySelector("[data-siguiente]");

    let piezas = [], indice = 0, origen, overflowBody, overflowHtml;

    function mostrarPieza(posicion) {
        indice = (posicion + piezas.length) % piezas.length;
        const pieza = piezas[indice];
        const imagen = pieza.querySelector("img");
        const video = pieza.dataset.tipo === "video";
        const archivo = document.createElement(video ? "video" : "img");

        if (video) {
            archivo.controls = true;
            archivo.playsInline = true;
            archivo.preload = "metadata";
            if (imagen) archivo.poster = imagen.src;
        } else {
            archivo.alt = imagen.alt;
        }

        archivo.src = pieza.href;
        medio.querySelector("video")?.pause();
        medio.replaceChildren(archivo);

        const newsletter = pieza.dataset.tipo === "newsletter";
        medio.classList.toggle("galeria-popup-newsletter", newsletter);
        if (newsletter) {
            medio.tabIndex = 0;
            medio.setAttribute("aria-label", "Newsletter completa, desplazar para ver");
            medio.scrollTop = 0;
        } else {
            medio.removeAttribute("tabindex");
            medio.removeAttribute("aria-label");
        }

        texto.textContent = pieza.dataset.texto || "";
        texto.hidden = !texto.textContent;
        figma.hidden = !pieza.dataset.figma;
        if (pieza.dataset.figma) figma.href = pieza.dataset.figma;
        else figma.removeAttribute("href");

        [...miniaturas.children].forEach((boton, i) => {
            boton.setAttribute("aria-current", String(i === indice));
        });

        const seleccionada = miniaturas.children[indice];
        if (seleccionada && miniaturas.scrollWidth > miniaturas.clientWidth) {
            miniaturas.scrollLeft = seleccionada.offsetLeft - miniaturas.offsetLeft
                - (miniaturas.clientWidth - seleccionada.offsetWidth) / 2;
        }
    }

    document.querySelector(".galeria-editorial").addEventListener("click", evento => {
        const control = evento.target.closest("[data-galeria-item], [data-galeria-abrir]");
        if (!control || evento.ctrlKey || evento.metaKey || evento.shiftKey || evento.altKey) return;

        const grupo = control.closest("[data-galeria]");
        if (!grupo) return;
        piezas = [...grupo.querySelectorAll("[data-galeria-item]")];
        if (!piezas.length) return;
        evento.preventDefault();

        origen = control;
        titulo.textContent = grupo.querySelector("h2, h3").textContent.replace("↗", "").trim();
        miniaturas.replaceChildren();

        // Solo mostramos navegación si el proyecto tiene varias piezas.
        anterior.hidden = siguiente.hidden = miniaturas.hidden = piezas.length < 2;
        if (piezas.length > 1) {
            piezas.forEach((pieza, i) => {
                const boton = document.createElement("button");
                const vista = pieza.querySelector("img, video");
                const miniatura = vista.cloneNode(true);
                const etiqueta = vista.getAttribute("alt") || vista.getAttribute("aria-label") || "";
                boton.type = "button";
                boton.setAttribute("aria-label", `Ver pieza ${i + 1}: ${etiqueta}`);
                miniatura.setAttribute("aria-hidden", "true");
                if (miniatura.tagName === "IMG") miniatura.alt = "";
                else miniatura.removeAttribute("aria-label");
                boton.append(miniatura);

                if (pieza.dataset.tipo === "video") {
                    const icono = document.createElement("span");
                    icono.textContent = "▶";
                    icono.setAttribute("aria-hidden", "true");
                    boton.append(icono);
                }

                boton.addEventListener("click", () => mostrarPieza(i));
                miniaturas.append(boton);
            });
        }

        overflowBody = document.body.style.overflow;
        overflowHtml = document.documentElement.style.overflow;
        document.body.style.overflow = document.documentElement.style.overflow = "hidden";

        popup.showModal();
        mostrarPieza(Math.max(0, piezas.indexOf(control)));
    });

    anterior.addEventListener("click", () => mostrarPieza(indice - 1));
    siguiente.addEventListener("click", () => mostrarPieza(indice + 1));
    popup.querySelector("[data-cerrar]").addEventListener("click", () => popup.close());

    popup.addEventListener("click", evento => {
        if (evento.target !== popup) return;
        const rect = popup.getBoundingClientRect();
        if (evento.clientX < rect.left || evento.clientX > rect.right ||
            evento.clientY < rect.top || evento.clientY > rect.bottom) popup.close();
    });

    popup.addEventListener("keydown", evento => {
        if (piezas.length < 2 || evento.target.closest("video")) return;
        if (evento.key === "ArrowLeft" || evento.key === "ArrowRight") {
            evento.preventDefault();
            mostrarPieza(indice + (evento.key === "ArrowLeft" ? -1 : 1));
        }
    });

    popup.addEventListener("close", () => {
        medio.querySelector("video")?.pause();
        medio.replaceChildren();
        miniaturas.replaceChildren();
        document.body.style.overflow = overflowBody;
        document.documentElement.style.overflow = overflowHtml;
        origen?.focus({ preventScroll: true });
    });
})();
