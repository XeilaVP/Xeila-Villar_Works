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
