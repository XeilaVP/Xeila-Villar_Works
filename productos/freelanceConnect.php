<?php
$esInicio = false;
$idPagina = "freelance-connect";
$titulo = "Freelance Connect | Xeila Villar";

require __DIR__ . "/../includes/head.php";
?>

<main id="pagina-proyecto" class="contenedor">
    <div class="m-columna flex m-100 m-aic m-jcc">
        <article class="flex m-columna m-aic proyecto-detalle">

            <!-- CABECERA: reutiliza la existente en el portfolio -->
            <header class="proyecto-detalle-cabecera m-100 m-columna">
                <div class="flex m-jcsb">
                    <span>CASO DE ESTUDIO / 01</span>
                    <span>ELOGIA MEDIA · PRODUCTO INTERNO · 2026</span>
                </div>
                <h1 data-aos="fade-right" data-aos-duration="1600">
                    <span class="flex">FREELANCE</span>
                    <em>CONNECT</em>
                </h1>
                <p>
                    <span>Producto digital</span>
                    <span>Diseño UX/UI</span>
                    <span>Prototipado</span>
                    <span>Desarrollo asistido por IA</span>
                    <span>Testing</span>
                </p>
                <div class="proyecto-detalle-texto">
                    <h2>De una base de contactos dispersa a una memoria de trabajo compartida.</h2>
                    <p>Diseñé y desarrollé Freelance Connect con el objetivo de optimizar los procesos 
                        de externalización y facilitar la colaboración entre los distintos equipos de la compañía.</p>
                </div>
            </header>

            <!-- INFORMACIÓN DEL PROYECTO -->
            <div class="proyecto-detalle-info m-90">
                <hr aria-hidden="true" data-aos="linea-info" data-aos-anchor=".proyecto-detalle-info > div:first-of-type" data-aos-delay="500" data-aos-duration="1200" data-aos-easing="ease-in-out">
                <div data-aos="zoom-out" data-aos-duration="300" data-aos-delay="400">
                    <h4><i class="fa-solid fa-user"></i> Mi rol</h4>
                    <p>Diseñador de producto y desarrollo.</p>
                </div>
                <div data-aos="zoom-out" data-aos-duration="300" data-aos-delay="600">
                    <h4><i class="fa-solid fa-layer-group"></i> Alcance</h4>
                    <p>Estrategia de producto, investigación de usuarios, diseño UX/UI, arquitectura de datos, desarrollo asistido por IA, automatización de procesos y pruebas de usabilidad.</p>
                </div>
                <div data-aos="zoom-out" data-aos-duration="300" data-aos-delay="800">
                    <h4><i class="fa-solid fa-code"></i> Tecnologías</h4>
                    <p>React · TypeScript · PostgreSQL</p>
                </div>
                <div data-aos="zoom-out" data-aos-duration="300" data-aos-delay="1000">
                    <h4><i class="fa-solid fa-screwdriver-wrench"></i> Herramientas e integraciones</h4>
                    <p>Lovable · Supabase · pgAdmin · ClickUp · Gmail · Google Drive</p>
                </div>
                <hr aria-hidden="true" data-aos="linea-info" data-aos-anchor=".proyecto-detalle-info > div:first-of-type" data-aos-delay="500" data-aos-duration="1200" data-aos-easing="ease-in-out">
            </div>
            
            <section class="proyecto-detalle-imagen flex m-jcc m-columna t-fila" data-aos="fade-up" data-aos-duration="1800" data-aos-easing="ease-in-out-sine">
                <img src="/imagenes/producto/freelance-connect/freelance-connect-login.png"
                class="m-90 t-70"
                alt="Freelance Connect en un portátil" data-ampliar>
            </section>

            <!-- 01 · BRIEF: patrón de dos columnas existente -->
            <section class="proyecto-detalle-texto-2columnas flex m-columna m-jcsb m-90" data-aos="fade-up" data-aos-duration="1800" data-aos-easing="ease-in-out-sine">
                <div class="text proyecto-detalle-encabezado" id="encabezado-brief" data-aos="linea-seccion" data-aos-offset="120" data-aos-duration="1600">
                    <h2>02 / Brief · Elpunto de partida</h2>
                    <h3>Cuando externalizar deja de ahorrar tiempo.</h3>
                    <p>El creciente volumen de proyectos externalizados en Elogia puso de manifiesto la dificultad 
                        para recuperar materiales, localizar a los profesionales que habían participado en proyectos anteriores sin tener
                        que ir preguntando de compañero en compañero. En ocasiones, el tiempo dedicado a coordinar una externalización llegaba a superar el de la propia ejecución de la tarea.
                    </p>
                </div>
                <div class="flex m-jcsa t-fila m-columna">
                    <div class="column1">
                    <h3><i class="fa-solid fa-magnifying-glass"></i> Contexto</h3>
                            <h4>Un Excel de 24 pestañas y más de 200 contactos.</h4>
                            <p>Revisando el registro de profesionales descubrí que las propias anotaciones 
                                de los equipos reflejaban necesidades que la estructura del documento 
                                difícilmente podía resolver. Tarifas específicas por proyecto, periodos de 
                                disponibilidad, especialidades, clientes anteriores y valoraciones convivían 
                                entre registros duplicados y formatos inconsistentes.</p>
                    </div>
                    <div class="column2">
                    <h3><i class="fa-solid fa-file-circle-exclamation"></i> El reto</h3>
                        <h4>Una oportunidad para replantear el proceso.</h4>
                        <p>Como parte de uno de los equipos que experimentaba esta situación, comencé a desarrollar una herramienta 
                            para centralizar los materiales compartidos con profesionales externos.</p>
                        <p>Tras compartir la propuesta con los responsables de desarrollo y contrastar las necesidades de otros departamentos, amplié el alcance del proyecto para abordar el ciclo completo de externalización, 
                            desde la selección del profesional hasta el seguimiento de cada colaboración.</p>
                    </div>
                </div>
            </section>

             <!-- 02 · SOLUCIÓN: titular + carrusel con texto sincronizado -->
            <section class="proyecto-detalle-imagen-text proyecto-detalle-visor flex m-columna" data-carrusel-texto data-aos="fade-up" data-aos-duration="1800" data-aos-easing="ease-in-out-sine">
                <div class="text proyecto-detalle-encabezado" id="encabezado-solucion" data-aos="linea-seccion" data-aos-offset="120" data-aos-duration="1600">
                    <h2>02 / Estrategia de producto</h2>
                    <h3>Una herramienta común para equipos que trabajan de forma diferente.</h3>
                    <p>Un directorio único como puerta de entrada, 
                        pensado para reconocer perfiles relevantes 
                        antes de abrir la información completa.</p>
                </div>

                <div class="carrusel proyecto-detalle-visor-panel">
                    <div class="carrusel-pista">
                        <figure class="proyecto-carrusel-slide">
                            <img src="/imagenes/producto/freelance-connect/directorio.png" alt="Datos personales y contacto" loading="lazy" data-ampliar>
                        </figure>
                        <figure class="proyecto-carrusel-slide">
                            <img src="/imagenes/producto/freelance-connect/buscador.png" alt="Contratos, estados y documentación" loading="lazy" data-ampliar>
                        </figure>
                        <figure class="proyecto-carrusel-slide">
                            <img src="/imagenes/producto/freelance-connect/departamentos-especialidades.png" alt="Departamentos y especialidades" loading="lazy" data-ampliar>
                        </figure>
                        <figure class="proyecto-carrusel-slide">
                            <img src="/imagenes/producto/freelance-connect/filtrado-lateral.png" alt="Tarifas por tipo de servicio" loading="lazy" data-ampliar>
                        </figure>
                        <figure class="proyecto-carrusel-slide">
                            <img src="/imagenes/producto/freelance-connect/fichas-freelance.png" alt="Clientes, tareas y materiales" loading="lazy" data-ampliar>
                        </figure>
                        <figure class="proyecto-carrusel-slide">
                            <img src="/imagenes/producto/freelance-connect/admin.png" alt="Valoraciones y comentarios" loading="lazy" data-ampliar>
                        </figure>
                        <figure class="proyecto-carrusel-slide">
                            <img src="/imagenes/producto/freelance-connect/comunicaciones.png" alt="Valoraciones y comentarios" loading="lazy" data-ampliar>
                        </figure>
                        <figure class="proyecto-carrusel-slide">
                            <img src="/imagenes/producto/freelance-connect/feedback-product.png" alt="Valoraciones y comentarios" loading="lazy" data-ampliar>
                        </figure>
                    </div>

                    <div class="text proyecto-detalle-visor-contenido">
                        <div class="proyecto-carrusel-superior">
                            <span class="proyecto-carrusel-contador" aria-live="polite">01 / 06</span>
                            <span class="proyecto-carrusel-barra" aria-hidden="true"></span>
                        </div>

                        <div class="proyecto-carrusel-textos">
                            <div class="proyecto-carrusel-texto" data-slide-texto="0">
                                <h3>El panel.</h3>
                                <p>Un directorio único como puerta de entrada, pensado para reconocer 
                                    perfiles relevantes antes de abrir la información completa. (falta definir)</p>
                            </div>
                            <div class="proyecto-carrusel-texto" data-slide-texto="1" hidden>
                                <h3>Búsqueda avanzada.</h3>
                                <p>Localiza perfiles por nombre, cliente o tarea, incluso con variaciones de escritura.</p>
                            </div>
                            <div class="proyecto-carrusel-texto" data-slide-texto="2" hidden>
                                <h3>Menú y filtrado superior.</h3>
                                <p>Explora por equipo sin duplicar profesionales que colaboran con varias áreas.</p>
                            </div>
                            <div class="proyecto-carrusel-texto" data-slide-texto="3" hidden>
                                <h3>Filtrado lateral.</h3>
                                <p>Acota por estado, valoración y modalidad o rango de precio.</p>
                            </div>
                            <div class="proyecto-carrusel-texto" data-slide-texto="4" hidden>
                                <h3>Tarjetas resumen.</h3>
                                <p>Clientes, tareas y materiales se vinculan al profesional para conservar qué trabajo hizo, para quién y con qué recursos.</p>
                            </div>
                            <div class="proyecto-carrusel-texto" data-slide-texto="5" hidden>
                                <h3>Administracion y roles.</h3>
                                <p>Las puntuaciones ayudan a comparar perfiles, pero no explican el contexto. Por eso se añadieron comentarios con autoría y respuestas.</p>
                                <p>Esta mejora se incorporó tras las pruebas con distintos equipos.</p>
                            </div>
                            <div class="proyecto-carrusel-texto" data-slide-texto="6" hidden>
                                <h3>Registro de comunicaciones.</h3>
                                <p>Un apartado de contacto permite buscar el freelance con el que deseas contactar, 
                                    mostrando siempre tus favoritos para ahorrar tiempo de búsqueda, por otro lado, una bandeja 
                                    registra correos enviados desde la plataforma y permite abrir el hilo original en Gmail.</p>
                                <p>Mara mejorar la trazabilidad en la comunicación con un freelance, cada usuario autentificado ve sus conmunicaciones de manera que no necesita salir de la plataforma para revisar sus comunicaciones con los freelancers.</p>
                            </div>
                            <div class="proyecto-carrusel-texto" data-slide-texto="7" hidden>
                                <h3>Feedback con seguimiento y resolución.</h3>
                                <p>Los equipos pueden comunicar las incidencias y sugerencias desde la aplicación. Los administradores reciben avisos y marcan los tickets como pendientes o resueltos.</p>
                            </div>
                        </div>

                        <div class="carrusel-controles">
                            <div class="proyecto-carrusel-indicadores" aria-hidden="true">
                                <span></span><span></span><span></span><span></span><span></span><span></span>
                            </div>
                            <div class="proyecto-carrusel-flechas">
                                <button type="button" class="carrusel-btn" data-dir="-1" aria-label="Anterior">&#8592;</button>
                                <button type="button" class="carrusel-btn" data-dir="1" aria-label="Siguiente">&#8594;</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 03 · EL PRODUCTO: titular a ancho completo + imagen y lista debajo -->
            <section class="proyecto-detalle-numerado flex m-jcsb m-columna t-fila" data-puntos-grupo data-aos="fade-up" data-aos-duration="1800" data-aos-easing="ease-in-out-sine">
                <div class="text proyecto-detalle-encabezado" id="encabezado-producto" data-aos="linea-seccion" data-aos-offset="120" data-aos-duration="1600">
                    <h2>03 / El producto</h2>
                    <h3>Toda la colaboración <em>en unsa sola ficha.</em></h3>
                    <p>El directorio permite explorar. La ficha permite actuar: consultar condiciones, 
                        preparar presupuestos, recuperar documentos y conservar el historial compartido.</p>
                </div>
                <div class="proyecto-detalle-visual">
                    <div class="imagen-interactiva">
                        <img src="/imagenes/producto/freelance-connect/freelance-ficha.png" alt="Directorio de profesionales con buscador, filtros y tarjetas" data-ampliar>
                            <button type="button" class="punto-interactivo" style="left: 70%; top: 15%" data-punto="1" aria-label="1. Datos personales">1</button>
                            <button type="button" class="punto-interactivo" style="left: 35%; top: 25%" data-punto="2" aria-label="2. Contratos">2</button>
                            <button type="button" class="punto-interactivo" style="left: 70%; top: 35%" data-punto="3" aria-label="3. Departamentos y especialidades">3</button>
                            <button type="button" class="punto-interactivo" style="left: 15%; top: 50%" data-punto="4" aria-label="4. Tarifas">4</button>
                            <button type="button" class="punto-interactivo" style="left: 40%; bottom: 30%" data-punto="5" aria-label="5. Clientes / tareas / materiales">5</button>
                            <button type="button" class="punto-interactivo" style="left: 44%; bottom: 15%" data-punto="6" aria-label="6. Feedback / notas">6</button>
                    </div>
                </div>
                <div class="proyecto-detalle-puntos">
                    <div class="proyecto-punto">
                        <h4>
                            <button type="button" class="proyecto-punto-texto" data-punto="1" aria-expanded="false" aria-controls="detalle-punto-1">
                                <span class="proyecto-punto-numero">01</span>
                                La persona y sus datos clave.
                            </button>
                        </h4>
                        <div id="detalle-punto-1">
                            <p>Identificación, ubicación, contacto, enlaces profesionales y estado del perfil conviven en una ficha compartida. </p>
                            <p>Las acciones de contactar y compartir aparecen junto a los datos que necesitan. 
                                Un mismo registro sirve a distintos departamentos y mantiene el contexto para futuras colaboraciones.</p>
                        </div>
                    </div>
                    <div class="proyecto-punto">
                        <h4>
                            <button type="button" class="proyecto-punto-texto" data-punto="2" aria-expanded="false" aria-controls="detalle-punto-2">
                                <span class="proyecto-punto-numero">02</span>
                                Condiciones y contratos.
                            </button>
                        </h4>
                        <div id="detalle-punto-2">
                            <p>Cada contrato conserva su enlace, fecha, 
                                estado (firmado / pendiente de firma) y registro de envío, 
                                para saber qué documentación existe y dónde consultarla. </p>
                            <p>No sustituye una herramienta de firma electrónica pero organiza 
                                la documentación y su estado.</p>
                        </div>
                    </div>
                    <div class="proyecto-punto">
                        <h4>
                            <button type="button" class="proyecto-punto-texto" data-punto="3" aria-expanded="false" aria-controls="detalle-punto-3">
                                <span class="proyecto-punto-numero">03</span>
                                Competencias y especialidades.
                            </button>
                        </h4>
                        <div id="detalle-punto-3">
                            <p>Una misma persona puede realizar trabajos para varios departamentos 
                                (social media y diseño,por ejemplo) y dentro de cada departamento puede 
                                ofrecer distintas especialidades (edición de video, ilustración, etc). </p>
                            <p>Esto segundo es de especial relevancia para reducir tiempo en la búsqueda 
                                y filtrado de una lista de más de 200 contactos que sigue creciendo.</p>
                        </div>
                    </div>
                    <div class="proyecto-punto">
                        <h4>
                            <button type="button" class="proyecto-punto-texto" data-punto="4" aria-expanded="false" aria-controls="detalle-punto-4">
                                <span class="proyecto-punto-numero">04</span>
                                Tarifas adaptadas a cada servicio.
                            </button>
                        </h4>
                        <div id="detalle-punto-4">
                            <p>Revisando los registros nos dimos cuenta de que un mismo freelance
                                tenía distintas tarifas dependiendo del proyecto. 
                                En ocasiones tarifaba por hora, otras por mes y para servicios muy concretos como 
                                SEO, también por palabra o unidad (post, por ejemplo). Comprendimos la necesidad de 
                                incluir los distintos tipos de tarifas, pudiendo combinarlas en un mismo presupuesto. </p>
                            <p>
                                Incorporamos una calculadora que permite preparar presupuestos directamente desde la plataforma
                                seleccionando las tarifas de manera que de un vistazo se pueda ver el costo y valorar la contratación 
                                según la rentabilidad del cliente o proyecto. </p>
                        </div>
                    </div>
                    <div class="proyecto-punto">
                        <h4>
                            <button type="button" class="proyecto-punto-texto" data-punto="5" aria-expanded="false" aria-controls="detalle-punto-5">
                                <span class="proyecto-punto-numero">05</span>
                                El historial no termina en la contratación.
                            </button>
                        </h4>
                        <div id="detalle-punto-5">
                            <p>Una de las cosas más tediosas de trabajar con profesionales 
                                externos es recabar la información y materiales que se le comparten de cada 
                                cliente o proyecto. Decidimos incorporar un registro de los clientes, tareas y materiales 
                                que se le comparten a cada freelance conservando así qué trabajo hizo, para quién y con qué recursos.
                                </p>
                            <p>
                                Para evitar la sobrecarga por archivos editables de gran tamaño en la plataforma
                                se tomó la decisión de manter los archivos enDrive y ClickUp 
                                mientras que la ficha guarda sus enlaces para ahorrar tiempo enviando de nuevo 
                                el material en futuras tareas relacionadas.</p>
                        </div>
                    </div>
                    <div class="proyecto-punto">
                        <h4>
                            <button type="button" class="proyecto-punto-texto" data-punto="6" aria-expanded="false" aria-controls="detalle-punto-6">
                                <span class="proyecto-punto-numero">06</span>
                                La experiencia es un punto clave.
                            </button>
                        </h4>
                        <div id="detalle-punto-6">
                            <p>Después de la búsqueda y contratación de un profesional externo,
                                los equipos compartían la experiencia de trabajo de manera informal, 
                                en una llamada o en la oficina, sin ningún tipo de registro. 
                                Esto dificultaba recordar quíen trabajó con quién y cómo fue la experiencia. 
                            </p>
                            <p>Incorporar puntuaciones y comentarios con autoría ayuda a reducir tiempos de búsqueda
                                y contacto con profesionales que han trabajado eficientemente en proyectos similares.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 04- MAPA: bloque visual reutilizable a ancho completo -->
            <section class="proyecto-detalle-mapa" data-aos="fade-up" data-aos-duration="1800" data-aos-easing="ease-in-out-sine">
                <div class="text proyecto-detalle-encabezado" id="encabezado-mapa" data-aos="linea-seccion" data-aos-offset="120" data-aos-duration="1600">
                    <h2>03 / Arquitectura de la información y desarrollo</h2>
                    <h3>Mucho más que <em>un directorio.</em></h3>
                    <p>La búsqueda es el punto de entrada. Freelance Connect reúne ocho áreas funcionales que conectan perfiles, condiciones económicas, 
                        colaboraciones, comunicación, documentación y conocimiento compartido.</p>
                </div>
                <figure>
                    <img src="/imagenes/producto/freelance-connect/mapa-funcional.jpg" width="2048" height="1396" alt="Mapa funcional de Freelance Connect y sus ocho áreas" data-ampliar loading="lazy">
                </figure>
            </section>
            
            <!-- 05 · CASO DE USO: bloque oscuro existente, a ancho completo -->
            <section class="proyecto-detalle-oscuro contenedor flex m-columna m-jcc m-aic" data-aos="zoom-in" data-aos-offset="0" data-aos-duration="1800">   
                <div class="proyecto-detalle-flujo contenido">
                    <div class="text proyecto-detalle-encabezado" id="encabezado-clickup" data-aos="linea-seccion" data-aos-offset="120" data-aos-duration="1600">
                        <h2>05 / Integraciones y automatización</h2>
                        <h3>De una tarea en ClickUp a una colaboración.</h3>
                        <p>Incorporar una herramienta interna implica introducir nuevos hábitos en equipos 
                            que ya cuentan con sus propios procesos. Para reducir la curva de aprendizaje y evitar que el 
                            registro de las colaboraciones dependiese de una gestión adicional, 
                            desarrollé una integración con ClickUp, la herramienta de gestión de tareas utilizada en la empresa.</p>
                        <p>La automatización permite iniciar una externalización desde la propia tarea y registrar la asignación en ambas plataformas.</p>
                    </div>
                    <div class="proyecto-detalle-pasos" data-aos="linea-tiempo">
                        <div style="--espera: 0ms"><i class="fa-solid fa-tag"></i><h4>Etiquetar</h4><p>El responsable añade la etiqueta «Externalizada» a la tarea.</p></div>
                        <div style="--espera: 350ms"><i class="fa-solid fa-right-to-bracket"></i><h4>Automatizar</h4><p>Un webhook genera un comentario con acceso directo a la selección del profesional.</p></div>
                        <div style="--espera: 700ms"><i class="fa-solid fa-user-check"></i><h4>Asignar</h4><p>Freelance Connect recupera la información de la tarea y permite seleccionar al freelance.</p></div>
                        <div style="--espera: 1050ms"><i class="fa-solid fa-link"></i><h4>Vincular</h4><p>La colaboración se registra automáticamente en la ficha del profesional</p></div>
                        <div style="--espera: 1400ms"><i class="fa-solid fa-box-archive"></i><h4>Confirmar</h4><p>Por medio del webhook, se confirma la asignación con un comentario en la tarea.</p></div>
                    </div>
                    <div class="proyecto-detalle-evidencias">
                        <figure>
                            <img src="/imagenes/producto/freelance-connect/clickup-etiqueta.png" width="727" height="647" alt="Etiqueta Externalizada en ClickUp" loading="lazy" data-ampliar>
                            <figcaption><b>01</b> Etiqueta que inicia el flujo.</figcaption>
                        </figure>
                        <figure>
                            <img src="/imagenes/producto/freelance-connect/clickup-mensaje.png" width="737" height="492" alt="Comentario automático con enlace a Freelance Connect" loading="lazy" data-ampliar>
                            <figcaption><b>02</b> Enlace generado desde ClickUp.</figcaption>
                        </figure>
                        <figure>
                            <img src="/imagenes/producto/freelance-connect/clickup-asignar.png" width="1100" height="447" alt="Selección del freelance para la tarea" loading="lazy" data-ampliar>
                            <figcaption><b>03</b> Asignación confirmada por una persona.</figcaption>
                        </figure>
                    </div>
                </div>
            </section>
        
            <!-- 06 · TESTING Y EVOLUCIÓN -->
            <section class="proyecto-detalle-tarjetas proyecto-detalle-texto-2columnas proyecto-detalle-validacion flex m-columna m-90 t-70 p-90" data-validacion data-aos="fade-up" data-aos-duration="1800" data-aos-easing="ease-in-out-sine">
                <!-- Encabezado editorial común -->
                <div class="proyecto-detalle-encabezado" id="encabezado-testing" data-aos="linea-seccion" data-aos-offset="120" data-aos-duration="1600">
                    <h2>06 / Testing y evolución</h2>
                    <h3>No solo construir. <em>Probar y mejorar.</em></h3>
                    <p>Las pruebas con departamentos que necesitaban la herramienta 
                        permitieron identificar fricciones e incorporar mejoras concretas al producto.</p>
                </div>

                <!-- BLOQUE 1: TEST DE USABILIDAD -->
                <div class="proyecto-validacion-principal">
                    <div class="proyecto-detalle-galeria column1 flex m-columna m-jcc m-aic" data-galeria>
                        <img src="/imagenes/producto/freelance-connect/test-ejecucion.png" width="879" height="752"
                             alt="Realización del test de usabilidad"
                             data-galeria-imagen data-ampliar loading="lazy">
                        <div class="galeria-opciones flex m-jcc">
                            <button type="button" class="galeria-opcion"
                                    data-imagen="/imagenes/producto/freelance-connect/test-inicio.png"
                                    data-alt="Inicio del test">Inicio</button>
                            <button type="button" class="galeria-opcion"
                                    data-imagen="/imagenes/producto/freelance-connect/test-config.png"
                                    data-alt="Configuración del test">Configurar</button>
                            <button type="button" class="galeria-opcion"
                                    data-imagen="/imagenes/producto/freelance-connect/test-preguntas.png"
                                    data-alt="Preguntas del test">Preguntas</button>
                            <button type="button" class="galeria-opcion"
                                    data-imagen="/imagenes/producto/freelance-connect/test-ejecucion.png"
                                    data-alt="Realización del test"
                                    aria-current="true">Realizar test</button>
                            <button type="button" class="galeria-opcion"
                                    data-imagen="/imagenes/producto/freelance-connect/test-resultados.png"
                                    data-alt="Resultados del test">Resultados</button>
                        </div>
                    </div>

                    <div class="proyecto-validacion-panel column2">
                        <div>
                            <h3><i class="fa-solid fa-wrench"></i> INSTRUMENTO DE VALIDACIÓN</h3>
                            <h4>Evaluar la experiencia de uso dentro del propio producto.</h4>
                            <p>En la fase previa a la validación, era necesario conocer la experiencia y necesidades de mejora desde
                                el punto de vista de los usuarios, por eso completé el desarrollo con un módulo reutilizable para configurar tareas, recoger respuestas y observaciones y registrar el tiempo de ejecución sin interrumpir la navegación.</p>
                            <p>Estas pruebas de validación no se quedaron en una presentación de resultados, sino que dieron lugar a mejoras sobre qué funcionalidades necesitaban optimizarse según los responsables de la búsqueda, contratación y registro de los freelances.</p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- 07 · CONCLUSIONES -->
            <section class="proyecto-detalle-text contenedor bg-grey">
                <div class="text proyecto-detalle-encabezado contenido" id="encabezado-conclusiones" data-aos="linea-seccion" data-aos-offset="120" data-aos-duration="1600">
                    <h2>07 / Resultado</h2>
                    <h3>Cada nueva colaboración parte de la experiencia anterior.
                    </h3>
                    <p>Cuando un equipo necesita retomar un proyecto meses después, puede consultar 
                        quién participó, qué tareas realizó, qué condiciones se acordaron, qué materiales 
                        se compartieron y cómo fue la experiencia de trabajo.
                        Freelance Connect se encuentra actualmente en funcionamiento y continúa evolucionando 
                        a partir de las necesidades de los equipos que la utilizan.</p>
                </div>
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
