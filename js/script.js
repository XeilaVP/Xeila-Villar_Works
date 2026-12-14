document.addEventListener("DOMContentLoaded", () => {

    // =========================================
    // MENÚ
    // =========================================

    const esPaginaInterior = $("body").hasClass("seccion-pags");
    const esHome = $("body").attr("id") === "inicio";
    const esMovil = () => window.matchMedia("(max-width: 700px)").matches;

    const menu = $("#menu-top, #menu-bottom");
    const menuBottom = $("#menu-bottom");
    const menuButton = $(".menu-button");
    const btnToTop = $("#btn-to-top");

    let scrollAnterior = $(window).scrollTop();
    let movilAnterior = esMovil();

    // Las páginas interiores comienzan con el menú abierto
    if (esPaginaInterior) {
        menu.addClass("menu-abierto");
    }

    function actualizarBotones() {
        const abierto = menu.hasClass("menu-abierto");

        $(".abrir-menu").toggle(!abierto);
        $(".cerrar-menu").toggle(abierto);
    }

    function actualizarMenu(desdeScroll = false) {

        const scrollActual = $(window).scrollTop();
        const hayScroll = scrollActual > 10;
        const movil = esMovil();

        const desplazado = esPaginaInterior || hayScroll;

        menuBottom.toggleClass("desplazamiento", desplazado);
        menuButton.toggleClass("desplazamiento", desplazado);
        btnToTop.toggleClass("btn-entrando", hayScroll);

        // Contraste del logotipo en la home
        if (esHome) {
            const alturaHero = $("header").first().outerHeight() || 0;

            $("body").toggleClass(
                "menu-sobre-oscuro",
                scrollActual >= alturaHero
            );
        }

        if (!movil) {
            // Desktop: navegación visible fuera del hero
            if (esPaginaInterior || hayScroll) {
                menu.addClass("menu-abierto");
            }
        } else {
            // Móvil: cerrar al desplazarse
            if (
                (desdeScroll && hayScroll && scrollActual !== scrollAnterior) ||
                (!movilAnterior && hayScroll)
            ) {
                menu.removeClass("menu-abierto");
            }
        }

        // Recuperar estado inicial de la home
        if (esHome && !hayScroll && scrollAnterior > 10) {
            menu.removeClass("menu-abierto");
        }

        actualizarBotones();

        scrollAnterior = scrollActual;
        movilAnterior = movil;
    }

    actualizarMenu();

    $(window).on("scroll", () => actualizarMenu(true));

    $(window).on("resize", () => actualizarMenu());

    $(".abrir-menu, .cerrar-menu").on("click", () => {
        menu.toggleClass("menu-abierto");
        actualizarBotones();
    });

    // Parallax de la galería: desplazamiento vertical de fichas e imágenes.
    const galeria = document.querySelector("#web-producto-portfolio");

    if (galeria && window.gsap && window.ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);
        const galeriaMedia = gsap.matchMedia();

        galeriaMedia.add({
            escritorio: "(min-width: 1001px)",
            tablet: "(min-width: 701px) and (max-width: 1000px)",
            movil: "(max-width: 700px)",
            reducido: "(prefers-reduced-motion: reduce)"
        }, contexto => {
            const { escritorio, tablet, reducido } = contexto.conditions;
            if (reducido) return;

            const puntero = window.matchMedia("(pointer: fine)").matches;
            const lenis = window.Lenis ? new Lenis({
                lerp: puntero ? .057 : .075,
                smoothWheel: true,
                syncTouch: true,
                wheelMultiplier: puntero ? .9 : .7,
                touchMultiplier: puntero ? 1.1 : .65,
                infinite: false,
                autoResize: true,
                overscroll: false,
                prevent: nodo => !!nodo.closest?.("#modal-proyecto")
            }) : null;

            const actualizarLenis = tiempo => lenis.raf(tiempo * 1000);
            if (lenis) {
                lenis.on("scroll", ScrollTrigger.update);
                gsap.ticker.add(actualizarLenis);
            }

            const movimiento = escritorio ? 500 : tablet ? 240 : 180;
            const desplazamiento = escritorio ? 120 : tablet ? 64 : 32;
            const velocidades = [.95, -.65, -1, .6, -1, 1, -1];
            const profundidad = .25;
            const contenedores = [];
            const imagenes = [];

            // Las fichas comparten el recorrido de su sección, como en la referencia.
            galeria.querySelectorAll(".producto-proyectos, .web-proyectos").forEach(seccion => {
                seccion.querySelectorAll("article[data-entrada]").forEach((proyecto, i) => {
                    const velocidad = velocidades[i % velocidades.length];

                    // Limita el recorrido exterior para conservar la separación del grid.
                    const distancia = desplazamiento * velocidad;

                    gsap.fromTo(proyecto, {
                        y: -distancia / 2
                    }, {
                        y: distancia / 2,
                        ease: "none",
                        scrollTrigger: {
                            trigger: seccion,
                            start: "top bottom",
                            end: "bottom top",
                            scrub: 2.4
                        }
                    });

                    const contenedor = proyecto.querySelector(".web-proyecto-imagen, .producto-proyecto-imagen");
                    const imagen = contenedor?.querySelector("img");
                    if (!imagen) return;

                    // Entrada de la imagen independiente del parallax de la ficha y su contenido.
                    gsap.fromTo(contenedor, {
                        y: 20,
                        opacity: 0
                    }, {
                        y: 0,
                        opacity: 1,
                        duration: 1.4,
                        ease: "power2.out",
                        scrollTrigger: {
                            trigger: proyecto,
                            start: "top 95%",
                            once: true
                        }
                    });

                    function prepararImagen() {
                        if (!imagen.naturalWidth || !imagen.naturalHeight) return;
                        const altura = contenedor.clientWidth * imagen.naturalHeight / imagen.naturalWidth;
                        const recorrido = Math.min(altura * .30, Math.abs(movimiento * velocidad * profundidad));
                        if (!altura || !recorrido) return;
                        contenedor.style.setProperty("--proporcion-parallax", imagen.naturalWidth / (imagen.naturalHeight * (1 - recorrido / altura)));
                        contenedor.classList.add("parallax-imagen");
                    }

                    prepararImagen();
                    contenedores.push(contenedor);
                    const observador = new ResizeObserver(prepararImagen);
                    observador.observe(contenedor);
                    imagen.addEventListener("load", prepararImagen);
                    imagenes.push(() => {
                        observador.disconnect();
                        imagen.removeEventListener("load", prepararImagen);
                    });

                    const recorrido = () => Math.max(0, imagen.offsetHeight - contenedor.clientHeight);
                    gsap.fromTo(imagen, {
                        y: 0
                    }, {
                        y: () => -recorrido(),
                        ease: "none",
                        scrollTrigger: {
                            trigger: proyecto,
                            start: "top bottom",
                            end: "bottom top",
                            scrub: 1.8,
                            invalidateOnRefresh: true
                        }
                    });
                });
            });

            return () => {
                imagenes.forEach(limpiar => limpiar());
                contenedores.forEach(contenedor => {
                    contenedor.classList.remove("parallax-imagen");
                    contenedor.style.removeProperty("--proporcion-parallax");
                });
                if (lenis) {
                    gsap.ticker.remove(actualizarLenis);
                    lenis.destroy();
                }
            };
        });

        if (document.readyState !== "complete") {
            window.addEventListener("load", () => ScrollTrigger.refresh(), { once: true });
        }
    }

// ======================================
// CARRUSEL GLOBAL
// ======================================

document.addEventListener("click", (e) => {

    const boton = e.target.closest(".carrusel-btn");
    if (!boton) return;

    const carrusel = boton.closest(".carrusel");
    if (!carrusel) return;

    const pista = carrusel.querySelector(".carrusel-pista");
    if (!pista) return;

    const total = pista.children.length;
    if (total < 2) return;

    const actual = Math.round(pista.scrollLeft / pista.clientWidth);
    const direccion = Number(boton.dataset.dir);

    const siguiente = (actual + direccion + total) % total;

    pista.scrollTo({
        left: siguiente * pista.clientWidth,
        behavior: "smooth"
    });
});

    // =========================================
    // COMPONENTES REUTILIZABLES DE PROYECTOS
    // =========================================

    const movimientoReducido = window.matchMedia("(prefers-reduced-motion: reduce)");
    function animar(elemento, efectos, duracion, retraso = 0) {
        if (movimientoReducido.matches || !elemento?.animate) return;
        return elemento.animate(efectos, {
            duration: duracion, delay: retraso, easing: "ease-out", fill: "backwards"
        });
    }

    // Inicialización compartida: páginas completas y contenido cargado en el modal.
    function inicializarComponentesProyecto(raiz = document) {
        const limpiezas = [];

        // Números vinculados a una explicación en cualquier proyecto.
        raiz.querySelectorAll("[data-puntos-grupo]").forEach(grupo => {
        
            const controles = [...grupo.querySelectorAll("[data-punto]")];
        
            if (!controles.length) return;
        
            const puntos = [...grupo.querySelectorAll(".punto-interactivo")];
            if (puntos.length && "IntersectionObserver" in window) {
                const observador = new IntersectionObserver(entradas => {
                    if (!entradas.some(entrada => entrada.isIntersecting)) return;
                    puntos.forEach((punto, i) => {
                        animar(punto, { opacity: [0, 1], scale: [.85, 1] }, 400, i * 100);
                    });
                    observador.disconnect();
                });
                observador.observe(puntos[0]);
                limpiezas.push(() => observador.disconnect());
            }

            function activar(numero) {
                controles.forEach(control => {
                
                    const activo = control.dataset.punto === numero;
                
                    control.classList.toggle("activo", activo);
                
                    if (control.classList.contains("proyecto-punto-texto")) {
                        control.setAttribute("aria-expanded", String(activo));
                    } else {
                        control.setAttribute("aria-pressed", String(activo));
                        if (activo) animar(control, {
                            boxShadow: ["0 0 0 0 rgb(242 183 104 / 80%)", "0 0 0 18px rgb(242 183 104 / 0%)"]
                        }, 700);
                    }
                });
            }
        
            controles.forEach(control => {
                control.addEventListener("click", () => {
                
                    const numero = control.dataset.punto;
                    const abierto = control.classList.contains("activo");
                
                    activar(abierto ? null : numero);
                });
            });

        });

        // Sincroniza el texto con el carrusel global existente.
        raiz.querySelectorAll("[data-carrusel-texto]").forEach(bloque => {
            const pista = bloque.querySelector(".carrusel-pista");
            const textos = [...bloque.querySelectorAll("[data-slide-texto]")];
            const contador = bloque.querySelector(".proyecto-carrusel-contador");
            if (!pista || !textos.length) return;

            let pendiente = false;
            let anterior = null;

            function actualizar() {
                pendiente = false;
                const total = pista.children.length;
                if (!total || !pista.clientWidth) return;

                const actual = Math.max(0, Math.min(total - 1,
                    Math.round(pista.scrollLeft / pista.clientWidth)
                ));

                if (actual === anterior) return;
                textos.forEach(texto => {
                    texto.hidden = Number(texto.dataset.slideTexto) !== actual;
                    if (!texto.hidden && anterior !== null) animar(texto, { opacity: [0, 1] }, 400);
                });
                if (anterior !== null) {
                    animar(pista.children[actual].querySelector("img"), { opacity: [.55, 1] }, 400);
                }
                anterior = actual;

                if (contador) {
                    contador.textContent = `${String(actual + 1).padStart(2, "0")} / ${String(total).padStart(2, "0")}`;
                }
            }

            pista.addEventListener("scroll", () => {
                if (!pendiente) {
                    pendiente = true;
                    requestAnimationFrame(actualizar);
                }
            }, { passive: true });

            window.addEventListener("resize", actualizar);
            limpiezas.push(() => window.removeEventListener("resize", actualizar));
            actualizar();
        });

        // Galería con pestañas reutilizable (por ejemplo, capturas del test).
        raiz.querySelectorAll("[data-galeria]").forEach(galeria => {
            const imagen = galeria.querySelector("[data-galeria-imagen]");
            const botones = [...galeria.querySelectorAll("[data-imagen]")];
            if (!imagen) return;

            let seleccion = 0;
            botones.forEach(boton => {
                boton.addEventListener("click", async () => {
                    const actual = ++seleccion;
                    if (boton.getAttribute("aria-current") === "true") return;
                    const captura = new Image();
                    captura.src = boton.dataset.imagen;
                    try {
                        await captura.decode();
                    } catch {
                        return;
                    }
                    if (actual !== seleccion) return;
                    imagen.src = captura.src;
                    imagen.alt = boton.dataset.alt || "Imagen de la galería";
                    animar(imagen, { opacity: [.25, 1], scale: [.98, 1] }, 450);
                    botones.forEach(opcion => {
                        if (opcion === boton) opcion.setAttribute("aria-current", "true");
                        else opcion.removeAttribute("aria-current");
                    });
                });
            });
        });

        return () => limpiezas.forEach(limpiar => limpiar());
    }

    inicializarComponentesProyecto();
    window.inicializarComponentesProyecto = inicializarComponentesProyecto;

    // Ampliación reutilizable para imágenes marcadas con data-ampliar.
    /* let dialogo;

    function ampliar(imagen) {
        if (!dialogo) {
            dialogo = document.createElement("dialog");
            dialogo.className = "imagen-ampliada";
            dialogo.innerHTML = `
                <button type="button" class="imagen-ampliada-cerrar" aria-label="Cerrar imagen">×</button>
                <img alt="">
            `;
            document.body.appendChild(dialogo);
            dialogo.querySelector(".imagen-ampliada-cerrar").addEventListener("click", () => dialogo.close());
            dialogo.addEventListener("click", evento => {
                if (evento.target === dialogo) dialogo.close();
            });
        }

        const ampliada = dialogo.querySelector("img");
        ampliada.src = imagen.src;
        ampliada.alt = imagen.alt;
        dialogo.showModal();
    }

    document.querySelectorAll("img[data-ampliar]").forEach(imagen => {
        imagen.tabIndex = 0;
        imagen.setAttribute("role", "button");
        imagen.setAttribute("aria-label", `Ampliar imagen: ${imagen.alt || "captura"}`);
        imagen.addEventListener("click", () => ampliar(imagen));
        imagen.addEventListener("keydown", evento => {
            if (evento.key === "Enter" || evento.key === " ") {
                evento.preventDefault();
                ampliar(imagen);
            }
        });
    });
    */
    // =========================================
    // CURSOR PERSONALIZADO
    // =========================================

    const cursor = document.querySelector(".cursor-background");

    if (!cursor) return;

    document.querySelectorAll("a, button, .cta").forEach(element => {
        element.classList.add("cursor-pointer");
    });

    document.addEventListener("mousemove", event => {

        const actualizarCursor = () => {

            const x = event.clientX;
            const y = event.clientY;

            cursor.style.left = `${x - cursor.offsetWidth / 2}px`;
            cursor.style.top = `${y - cursor.offsetHeight / 2}px`;

            const elemento = document.elementFromPoint(x, y);

            if (esHome) {

                // Comportamiento original de la home
                const interactivo = !!elemento &&
                    elemento.classList.contains("cursor-pointer");

                cursor.classList.toggle("pointer", interactivo);

                cursor.style.transform = interactivo
                    ? "scale(1.2)"
                    : "scale(0.2)";

            } else {

                // Comportamiento original de las páginas interiores
                const interactivo = !!elemento &&
                    !!elemento.closest(".cursor-pointer");

                cursor.classList.toggle("pointer", interactivo);
            }
        };

        if (esHome) {
            setTimeout(actualizarCursor, 40);
        } else {
            actualizarCursor();
        }

    });

});
