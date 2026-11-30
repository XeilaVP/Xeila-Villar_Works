<?php
$esInicio = false;
$idPagina = "freelance-connect";
$titulo = "Freelance Connect | Xeila Villar";

require __DIR__ . "/../includes/head.php";
?>

<main id="pagina-proyecto" class="contenedor">
    <div class="contenido m-columna">
        <article class="proyecto-detalle">

            <!-- CABECERA: reutiliza la existente en el portfolio -->
            <header class="proyecto-detalle-cabecera flex m-columna">
                <div class="flex m-jcsb">
                    <span>CASO DE ESTUDIO / 01</span>
                    <span>ELOGIA MEDIA · PRODUCTO INTERNO · 2026</span>
                </div>
                <h1>FREELANCE <em>CONNECT</em></h1>
                <p>
                    <span>Diseño UX/UI</span>
                    <span>Producto digital</span>
                    <span>React</span>
                    <span>TypeScript</span>
                    <span>Lovable</span>
                    <span>Supabase</span>
                </p>
            </header>

            <section class="proyecto-detalle-texto flex m-columna m-jcsb m-90">
                <h2>De una base de contactos dispersa a una herramienta que conecta profesionales,
                    condiciones y experiencias de colaboración.</h2>
                <p>Diseñé y desarrollé Freelance Connect para facilitar la búsqueda, selección y gestión
                    de talento externo, conservando el conocimiento compartido entre los equipos.</p>
            </section>

            <section class="proyecto-detalle-imagen flex m-jcsb m-columna t-fila">
                <img src="/imagenes/producto/freelance-connect/hero.png" class="m-90" alt="Freelance Connect en un portátil" data-ampliar>
            </section>

            <!-- 01 · BRIEF: patrón de dos columnas existente -->
            <section class="proyecto-detalle-texto flex m-columna m-jcsb m-90">
                <h2>01 · El punto de partida</h2>
                <div class="flex m-jcsb t-fila m-columna">
                    <div class="column1">
                        <h3>Contexto</h3>
                        <h4>Cuando un Excel deja de ser suficiente.</h4>
                        <p>El registro de freelancers reunía datos de contacto, departamentos,
                            especialidades, tareas y precios en un libro de 24 pestañas.
                            Con el aumento de las colaboraciones, aparecieron duplicados,
                            formatos heterogéneos y datos difíciles de consultar.</p>
                        <p>El reto no era copiar el archivo en una interfaz, sino ordenar
                            la información para que pudiera compartirse y mantenerse.</p>
                    </div>
                    <div class="column2">
                        <h3>El problema</h3>
                        <h4>¿Con quién trabajamos y qué sabemos de esa colaboración?</h4>
                        <p>Localizar a un profesional suponía consultar distintas pestañas,
                            recuperar documentación y preguntar a compañeros por trabajos anteriores,
                            tarifas o disponibilidad.</p>
                        <p>Hacía falta un punto común donde encontrar, comparar,
                            presupuestar y registrar la experiencia de cada colaboración.</p>
                    </div>
                </div>
            </section>

            <!-- 02 · SOLUCIÓN: reutiliza imagen + texto y puntos interactivos -->
            <section class="proyecto-detalle-imagen-text proyecto-detalle-numerado flex m-jcsb m-columna t-fila" data-puntos-grupo>
                <div class="flex m-jcsb m-columna m-aic">
                    <div class="text">
                        <h2>02 · La solución</h2>
                        <h3>Encontrar, filtrar y <em>decidir mejor.</em></h3>
                        <p>El directorio organiza la exploración: permite identificar perfiles
                            útiles antes de consultar en profundidad las fichas profesionales.</p>
                    </div>
                    <div class="imagen-interactiva">
                        <img src="/imagenes/producto/freelance-connect/directorio.png" alt="Directorio de profesionales con buscador, filtros y tarjetas" data-ampliar>
                        <button type="button" class="punto-interactivo" style="left: 67%; top: 3%" data-punto="1" aria-label="1. Búsqueda contextual">1</button>
                        <button type="button" class="punto-interactivo" style="left: 35%; top: 11%" data-punto="2" aria-label="2. Departamentos">2</button>
                        <button type="button" class="punto-interactivo" style="left: 9%; top: 40%" data-punto="3" aria-label="3. Filtros combinables">3</button>
                        <button type="button" class="punto-interactivo" style="left: 46%; top: 34%" data-punto="4" aria-label="4. Especialidades">4</button>
                        <button type="button" class="punto-interactivo" style="left: 89%; top: 41%" data-punto="5" aria-label="5. Favoritos">5</button>
                        <button type="button" class="punto-interactivo" style="left: 44%; top: 61%" data-punto="6" aria-label="6. Tarjetas comparables">6</button>
                        <button type="button" class="punto-interactivo" style="left: 96%; top: 3%" data-punto="7" aria-label="7. Administración">7</button>
                    </div>
                </div>
                <div class="text">
                    <div class="proyecto-detalle-puntos flex m-columna">
                        <button type="button" class="proyecto-punto-texto" data-punto="1">
                            <span class="proyecto-punto-numero">01</span>
                            <span><strong>Búsqueda contextual</strong><small>Localiza perfiles por nombre, cliente o tarea, incluso con variaciones de escritura.</small></span>
                        </button>
                        <button type="button" class="proyecto-punto-texto" data-punto="2">
                            <span class="proyecto-punto-numero">02</span>
                            <span><strong>Departamentos</strong><small>Explora por equipo sin duplicar profesionales que colaboran con varias áreas.</small></span>
                        </button>
                        <button type="button" class="proyecto-punto-texto" data-punto="3">
                            <span class="proyecto-punto-numero">03</span>
                            <span><strong>Filtros combinables</strong><small>Acota por estado, valoración y modalidad o rango de precio.</small></span>
                        </button>
                        <button type="button" class="proyecto-punto-texto" data-punto="4">
                            <span class="proyecto-punto-numero">04</span>
                            <span><strong>Especialidades</strong><small>Identifica competencias concretas sin confundirlas con las tarifas.</small></span>
                        </button>
                        <button type="button" class="proyecto-punto-texto" data-punto="5">
                            <span class="proyecto-punto-numero">05</span>
                            <span><strong>Favoritos</strong><small>Guarda perfiles de referencia para consultarlos en futuras colaboraciones.</small></span>
                        </button>
                        <button type="button" class="proyecto-punto-texto" data-punto="6">
                            <span class="proyecto-punto-numero">06</span>
                            <span><strong>Tarjetas comparables</strong><small>Consulta información clave antes de abrir la ficha de cada profesional.</small></span>
                        </button>
                        <button type="button" class="proyecto-punto-texto" data-punto="7">
                            <span class="proyecto-punto-numero">07</span>
                            <span><strong>Administración</strong><small>Gestiona usuarios, departamentos y funciones de seguimiento del producto.</small></span>
                        </button>
                    </div>
                </div>
            </section>

            <!-- MAPA: bloque visual reutilizable a ancho completo -->
            <section class="proyecto-detalle-texto proyecto-detalle-mapa flex m-columna m-jcsb m-90">
                <h2>02 · Arquitectura funcional</h2>
                <h3>Mucho más que <em>un directorio.</em></h3>
                <p>La búsqueda es la puerta de entrada a ocho áreas que conectan perfiles,
                    economía, colaboraciones, comunicaciones, documentación y conocimiento compartido.</p>
                <figure class="proyecto-detalle-imagen">
                    <img src="/imagenes/producto/freelance-connect/mapa-funcional.jpg" alt="Mapa funcional de Freelance Connect y sus ocho áreas" data-ampliar loading="lazy">
                    <figcaption>Ocho áreas funcionales · Pulsa para ampliar</figcaption>
                </figure>
            </section>

            <!-- 03 · PRODUCTO: carrusel existente + bloque de texto sincronizado -->
            <section class="proyecto-detalle-imagen-text proyecto-detalle-visor flex m-jcsb m-columna" data-carrusel-texto>
                <div class="text m-50">
                    <h2>03 · El producto</h2>
                    <h3>Toda la colaboración, <em>en una ficha.</em></h3>
                    <p>La tarjeta ayuda a explorar; la ficha reúne lo necesario para actuar.</p>
                </div>
                <div class="flex m-jcsb">
                    <div class="carrusel m-60">
                        <div class="carrusel-pista">
                            <figure class="proyecto-carrusel-slide">
                                <img src="/imagenes/producto/freelance-connect/ficha-persona.png" alt="Datos personales y contacto" loading="lazy" data-ampliar>
                            </figure>
                            <figure class="proyecto-carrusel-slide">
                                <img src="/imagenes/producto/freelance-connect/ficha-contratos.png" alt="Contratos, estados y documentación" loading="lazy" data-ampliar>
                            </figure>
                            <figure class="proyecto-carrusel-slide">
                                <img src="/imagenes/producto/freelance-connect/ficha-especialidades.png" alt="Departamentos y especialidades" loading="lazy" data-ampliar>
                            </figure>
                            <figure class="proyecto-carrusel-slide">
                                <img src="/imagenes/producto/freelance-connect/ficha-tarifas.png" alt="Tarifas por tipo de servicio" loading="lazy" data-ampliar>
                            </figure>
                            <figure class="proyecto-carrusel-slide">
                                <img src="/imagenes/producto/freelance-connect/ficha-tareas.png" alt="Clientes tareas y materiales" loading="lazy" data-ampliar>
                            </figure>
                            <figure class="proyecto-carrusel-slide">
                                <img src="/imagenes/producto/freelance-connect/ficha-comentarios.png" alt="Valoraciones y comentarios" loading="lazy" data-ampliar>
                            </figure>
                        </div>
                        <div class="carrusel-controles">
                            <button type="button" class="carrusel-btn" data-dir="-1" aria-label="Anterior">&#8592;</button>
                            <span class="proyecto-carrusel-contador" aria-live="polite">01 / 06</span>
                            <button type="button" class="carrusel-btn" data-dir="1" aria-label="Siguiente">&#8594;</button>
                        </div>
                    </div>
                    <div class="text m-40">
                        <div class="proyecto-carrusel-texto" data-slide-texto="0">
                        <h3>La persona y sus <em>datos clave.</em></h3>
                        <p>Nombre, ubicación, contacto y enlaces profesionales conviven en una ficha común. Las acciones para contactar o compartir están junto a la información que necesitan.</p>
                        <p>Una única referencia para distintos departamentos y futuras colaboraciones.</p>
                        </div>
                        <div class="proyecto-carrusel-texto" data-slide-texto="1" hidden>
                        <h3>Condiciones y <em>contratos.</em></h3>
                        <p>Cada contrato conserva su enlace, fecha, estado de firma y registro de envío, para saber qué documentación existe y dónde consultarla.</p>
                        <p>No sustituye una herramienta de firma electrónica: organiza la documentación y su estado.</p>
                        </div>
                        <div class="proyecto-carrusel-texto" data-slide-texto="2" hidden>
                        <h3>Competencias y <em>especialidades.</em></h3>
                        <p>Una misma persona puede trabajar con varios departamentos y ofrecer distintas especialidades. Estas se organizan por separado de las tarifas.</p>
                        <p>La clasificación no depende de que una competencia tenga un precio asignado.</p>
                        </div>
                        <div class="proyecto-carrusel-texto" data-slide-texto="3" hidden>
                        <h3>Tarifas y <em>presupuestos.</em></h3>
                        <p>Hora, mes, palabra, unidad y bolsa/pack pueden combinarse en un mismo perfil. Una calculadora permite preparar presupuestos con cantidades e IVA opcional.</p>
                        <p>La captura muestra las tarifas y el acceso a la calculadora.</p>
                        </div>
                        <div class="proyecto-carrusel-texto" data-slide-texto="4" hidden>
                        <h3>El historial de <em>cada colaboración.</em></h3>
                        <p>Clientes, tareas y materiales se vinculan al profesional para conservar qué trabajo hizo, para quién y con qué resources .</p>
                        <p>Drive y ClickUp siguen alojando los archivos y tareas: la ficha guarda sus referencias.</p>
                        </div>
                        <div class="proyecto-carrusel-texto" data-slide-texto="5" hidden>
                        <h3>Conocimiento que <em>se comparte.</em></h3>
                        <p>Las puntuaciones ayudan a comparar perfiles, pero no explican el contexto. Por eso se añadieron comentarios con autoría y respuestas.</p>
                        <p>Esta mejora se incorporó tras las pruebas con distintos equipos.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 04 · CASO DE USO: bloque oscuro existente, a ancho completo -->
            <section class="proyecto-detalle-imagen-text proyecto-detalle-oscuro proyecto-detalle-flujo flex m-columna m-jcsb">
                <div class="text">
                    <h2>04 · Un caso de uso real</h2>
                    <h3>De una tarea en ClickUp <em>a una colaboración.</em></h3>
                    <p>Cuando una tarea se marca como externalizada, Freelance Connect permite
                        asignar conscientemente un profesional y conservar la referencia del trabajo.</p>
                </div>
                <div class="proyecto-detalle-pasos">
                    <div><strong>01</strong><h4>Marcar tarea</h4><p>Se añade la etiqueta «Externalizada» en ClickUp.</p></div>
                    <div><strong>02</strong><h4>Acceder</h4><p>El webhook publica un comentario con el enlace.</p></div>
                    <div><strong>03</strong><h4>Seleccionar</h4><p>El usuario elige al profesional adecuado.</p></div>
                    <div><strong>04</strong><h4>Vincular</h4><p>La tarea queda registrada en su ficha.</p></div>
                    <div><strong>05</strong><h4>Documentar</h4><p>Se vinculan materiales, comunicaciones e historial.</p></div>
                </div>
                <div class="proyecto-detalle-evidencias">
                    <figure>
                        <img src="/imagenes/producto/freelance-connect/clickup-etiqueta-recorte.png" alt="Etiqueta Externalizada en ClickUp" loading="lazy" data-ampliar>
                        <figcaption><b>01</b> Etiqueta que inicia el flujo.</figcaption>
                    </figure>
                    <figure>
                        <img src="/imagenes/producto/freelance-connect/clickup-mensaje.png" alt="Comentario automático con enlace a Freelance Connect" loading="lazy" data-ampliar>
                        <figcaption><b>02</b> Enlace generado desde ClickUp.</figcaption>
                    </figure>
                    <figure>
                        <img src="/imagenes/producto/freelance-connect/clickup-asignar.png" alt="Selección del freelance para la tarea" loading="lazy" data-ampliar>
                        <figcaption><b>03</b> Asignación confirmada por una persona.</figcaption>
                    </figure>
                </div>
                <p class="proyecto-detalle-nota">ClickUp sigue gestionando el trabajo; Drive conserva los archivos y Gmail las conversaciones.
                    Freelance Connect conecta sus referencias con la ficha de cada colaborador.</p>
            </section>

            <!-- 05 · DESARROLLO: reutiliza patrón imagen + texto -->
            <section class="proyecto-detalle-imagen-text flex m-jcsb m-columna t-fila">
                <div class="text">
                    <h2>05 · Diseño y desarrollo</h2>
                    <h3>Ordenar los datos también era <em>diseñar el producto.</em></h3>
                    <p>Desarrollé la aplicación con React y TypeScript, utilizando Lovable como apoyo,
                        y mantuve la base de datos PostgreSQL en un proyecto Supabase independiente.</p>
                    <img class="m-60" src="/imagenes/producto/freelance-connect/datos.png" alt="Modelo de datos de Freelance Connect en pgAdmin" data-ampliar loading="lazy">
                </div>
                <div class="text">
                    <div class="proyecto-detalle-decisiones">
                        <div><h4>01 · Una ficha, múltiples relaciones</h4><p>Departamentos, tarifas, clientes, tareas, materiales y contratos se relacionan sin duplicar al profesional.</p></div>
                        <div><h4>02 · Migración con revisión humana</h4><p>La auditoría de CSV permite comparar campos y resolver discrepancias antes de aplicar cambios.</p></div>
                        <div><h4>03 · Integraciones sin copiar archivos</h4><p>Drive, Gmail y ClickUp siguen siendo los entornos originales; la plataforma registra los vínculos relevantes.</p></div>
                    </div>
                </div>
            </section>

            <!-- 06 · TESTING: patrón de tarjetas reutilizado -->
            <section class="proyecto-detalle-texto proyecto-detalle-tarjetas flex m-columna m-jcsb m-90">
                <h2>06 · Testing y evolución</h2>
                <h3>Construir, probar y <em>mejorar.</em></h3>
                <p>Las pruebas con departamentos que iban utilizando la herramienta dieron lugar
                    a mejoras en la navegación, las comunicaciones y los comentarios sobre colaboraciones.</p>
                <div class="flex m-jcsb m-columna t-fila">
                    <div>
                        <div class="proyecto-detalle-imagen proyecto-detalle-galeria" data-galeria>
                            <img src="/imagenes/producto/freelance-connect/test-inicio.png" alt="Módulo de test · Inicio" data-galeria-imagen data-ampliar loading="lazy">
                            <div class="galeria-opciones flex m-wrap">
                            <button type="button" class="galeria-opcion" data-imagen="/imagenes/producto/freelance-connect/test-inicio.png" data-alt="Módulo de test · Inicio" aria-current="true">Inicio</button>
                            <button type="button" class="galeria-opcion" data-imagen="/imagenes/producto/freelance-connect/test-config.png" data-alt="Módulo de test · Configuración">Configuración</button>
                            <button type="button" class="galeria-opcion" data-imagen="/imagenes/producto/freelance-connect/test-preguntas.png" data-alt="Módulo de test · Preguntas">Preguntas</button>
                            <button type="button" class="galeria-opcion" data-imagen="/imagenes/producto/freelance-connect/test-ejecucion.png" data-alt="Módulo de test · Prueba">Prueba</button>
                            <button type="button" class="galeria-opcion" data-imagen="/imagenes/producto/freelance-connect/test-resultados.png" data-alt="Módulo de test · Resultados">Resultados</button>
                            </div>
                        </div>
                        <div class="text">
                            <h4>Test de usabilidad integrado</h4>
                            <p>Creé un módulo independiente y reutilizable para configurar tareas,
                                recoger respuestas, observaciones y tiempos sin interrumpir la navegación.
                                Se utilizó durante las pruebas y permanece disponible en el código.</p>
                        </div>
                    </div>
                    <div>
                        <div class="proyecto-detalle-imagen">
                            <img src="/imagenes/producto/freelance-connect/comunicaciones.png" alt="Bandeja de correos enviados desde Freelance Connect" data-ampliar loading="lazy">
                        </div>
                        <div class="text">
                            <h4>Comunicaciones y conocimiento compartido</h4>
                            <p>Se incorporó una bandeja con el registro de correos enviados desde la aplicación
                                y acceso al hilo original en Gmail. También evolucionaron los comentarios
                                con autoría y respuestas para compartir mejor el contexto.</p>
                        </div>
                    </div>
                    <div>
                        <div class="proyecto-detalle-imagen">
                            <img src="/imagenes/producto/freelance-connect/feedback.png" alt="Solicitudes de feedback y estados pendiente y resuelto" data-ampliar loading="lazy">
                        </div>
                        <div class="text">
                            <h4>Feedback y gestión de incidencias</h4>
                            <p>Los equipos pueden registrar sugerencias e incidencias. Los administradores
                                reciben notificaciones, consultan los tickets y actualizan su estado
                                entre pendiente y resuelto.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 07 · CIERRE: patrón editorial existente -->
            <section class="proyecto-detalle-texto flex m-columna m-jcsb m-90">
                <h2>De un listado de contactos a una <em>memoria operativa.</em></h2>
                <p>Este proyecto me permitió trabajar desde el análisis de necesidades y el diseño UX/UI
                    hasta el desarrollo, la estructura de datos y la mejora continua de una aplicación real.
                    La herramienta está en funcionamiento; todavía no hay métricas de impacto contrastadas.</p>
            </section>
        </article>
    </div>
</main>

<?php
require __DIR__ . "/../includes/footer.php";
?>

<script src="/js/componentes-proyecto.js"></script>
</body>
</html>
