<?php
$esInicio = false;
$idPagina = "grafico";
$titulo = "Diseño gráfico | Xeila Villar";

$cabeceraGaleria = [
    "superior" => "02 / DISEÑO GRÁFICO",
    "titulo" => ["Diseñar para", "comunicar."],
    "descripcion" => "Identidad visual, diseño editorial y comunicación gráfica aplicados a diferentes marcas y soportes.",
    "categorias" => ["IDENTIDAD VISUAL", "DISEÑO EDITORIAL", "COMUNICACIÓN GRÁFICA"],
    "proyectos" => "#proyectos-grafico"
];

require __DIR__ . "/includes/head.php";
?>

    <!-- DISEÑO GRÁFICO -->
    <main class="galeria-editorial contenedor">
        <div class="contenido m-columna flex m-aic m-jcc">

            <?php require __DIR__ . "/includes/cabecera-galeria.php"; ?>

            <div id="proyectos-grafico" class="proyectos-inicio flex m-wrap m-jcsb m-aifs m-100">

                <!-- PACKAGING E IDENTIDAD VISUAL -->
                <section class="galeria-seccion m-100">
                    <?php
                    $categoriasSeccion = ["PACKAGING", "IDENTIDAD VISUAL"];
                    require __DIR__ . "/includes/categoria-galeria.php";
                    ?>

                    <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                        <article class="galeria-grupo flex m-columna p-fila m-jcsb m-aifs m-100" data-galeria>

                            <div class="flex m-columna m-100 p-70">
                                <div class="galeria-piezas flex m-wrap m-jcsb m-aifs m-100">
                                    <a class="galeria-imagen m-100 t-50" href="imagenes/branding/verdadero-packaging-cafe-2.jpg.webp" data-galeria-item data-texto="Texto opcional de esta pieza.">
                                        <img src="imagenes/branding/verdadero-packaging-cafe-2.jpg.webp" alt="Packaging de Verdadero Café" loading="lazy">
                                    </a>

                                    <div class="flex m-columna m-100 t-45">
                                        <a class="galeria-imagen" href="imagenes/branding/verdadero-cafe-sostenible-diseno-bolsa-cafe-1.jpg" data-galeria-item>
                                            <img src="imagenes/branding/verdadero-cafe-sostenible-diseno-bolsa-cafe-1.jpg" alt="Bolsa de café Verdadero" loading="lazy">
                                        </a>
                                        <a class="galeria-imagen" href="imagenes/branding/verdadero-cafe-sostenible-diseno-packaging-1.jpg" data-galeria-item>
                                            <img src="imagenes/branding/verdadero-cafe-sostenible-diseno-packaging-1.jpg" alt="Aplicación del packaging de Verdadero Café" loading="lazy">
                                        </a>
                                    </div>
                                </div>
                                <a href="imagenes/branding/verdadero-packaging-cafe-2.jpg.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark mt-15" data-galeria-abrir>
                                    <p>Packaging. Identidad visual</p>
                                    <h2>Verdadero Café <span aria-hidden="true"></span></h2>
                                </a>
                            </div>

                            <div class="galeria-lateral m-100 p-25">
                                <div class="galeria-texto">
                                    <p>Texto breve sobre el proyecto, su planteamiento gráfico y las aplicaciones desarrolladas.</p>
                                    <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true"></span></button>
                                </div>
                            </div>

                        </article>

                    </div>

                    <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                        <article class="galeria-grupo flex m-columna m-100 t-45 p-25" data-galeria>
                            <a class="galeria-imagen" href="imagenes/branding/velsan-design-branding.jpg" data-galeria-item>
                                <img src="imagenes/branding/velsan-design-branding.jpg" alt="Identidad gráfica de Velsan Design" loading="lazy">
                            </a>
                            <a href="imagenes/branding/velsan-design-branding.jpg" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Identidad visual. Editorial</p>
                                <h2>Velsan Design <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                        <article class="galeria-grupo flex m-columna m-100 t-50 p-45" data-galeria>
                            <div class="galeria-piezas flex m-wrap m-jcsb m-aifs">
                                <a class="galeria-imagen m-100 t-50" href="imagenes/branding/4blocks-consultoria-innovadora-diseno-publicitario-flyer-1.jpg.webp" data-galeria-item>
                                    <img src="imagenes/branding/4blocks-consultoria-innovadora-diseno-publicitario-flyer-1.jpg.webp" alt="Flyer de 4Blocks" loading="lazy">
                                </a>
                                <div class="flex m-columna m-100 t-45">
                                    <a class="galeria-imagen" href="imagenes/branding/4blocks-consultoria-innovadora-papeleria-corporativa-1.jpg.webp" data-galeria-item>
                                        <img src="imagenes/branding/4blocks-consultoria-innovadora-papeleria-corporativa-1.jpg.webp" alt="Papelería corporativa de 4Blocks" loading="lazy">
                                    </a>
                                    <a class="galeria-imagen" href="imagenes/branding/4blocks-consultoria-innovadora-papeleria-corporativa-2.jpg.webp" data-galeria-item>
                                        <img src="imagenes/branding/4blocks-consultoria-innovadora-papeleria-corporativa-2.jpg.webp" alt="Aplicación de la identidad de 4Blocks" loading="lazy">
                                    </a>
                                </div>
                            </div>
                            <a href="imagenes/branding/4blocks-consultoria-innovadora-diseno-publicitario-flyer-1.jpg.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Identidad visual. Comunicación</p>
                                <h2>4Blocks <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                        <article class="galeria-grupo flex m-columna m-100 t-45 p-25" data-galeria>
                            <a class="galeria-imagen" href="imagenes/branding/de-meu-escola-educacion-sexual-branding-1.jpg.webp" data-galeria-item>
                                <img src="imagenes/branding/de-meu-escola-educacion-sexual-branding-1.jpg.webp" alt="Identidad visual de De Meu Escola" loading="lazy">
                            </a>
                            <a href="imagenes/branding/de-meu-escola-educacion-sexual-branding-1.jpg.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Identidad visual</p>
                                <h2>De Meu Escola <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                    </div>
                    <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                        <article class="galeria-grupo flex m-columna m-100 t-45 p-30" data-galeria>
                            <a class="galeria-imagen" href="imagenes/branding/BOLSA.jpg" data-galeria-item>
                                <img src="imagenes/branding/BOLSA.jpg" alt="Bolsa de Adega Ardán" loading="lazy">
                            </a>
                            <a href="imagenes/branding/BOLSA.jpg" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Identidad visual. Packaging</p>
                                <h2>Adega Ardán <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                        <article class="galeria-grupo flex m-columna m-100 t-45 p-30" data-galeria>
                            <a class="galeria-imagen" href="imagenes/branding/byos-diseno-papeleria-corporativa-carpetas-1.jpg" data-galeria-item>
                                <img src="imagenes/branding/byos-diseno-papeleria-corporativa-carpetas-1.jpg" alt="Carpetas corporativas de BYOS" loading="lazy">
                            </a>
                            <a href="imagenes/branding/byos-diseno-papeleria-corporativa-carpetas-1.jpg" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Identidad visual. Papelería</p>
                                <h2>BYOS <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                        <article class="galeria-grupo flex m-columna m-100 t-45 p-30" data-galeria>
                            <a class="galeria-imagen" href="imagenes/branding/pilares-belesar-papeleria-2.jpg" data-galeria-item>
                                <img src="imagenes/branding/pilares-belesar-papeleria-2.jpg" alt="Papelería de Pilares Belesar" loading="lazy">
                            </a>
                            <a href="imagenes/branding/pilares-belesar-papeleria-2.jpg" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Identidad visual. Papelería</p>
                                <h2>Pilares Belesar <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                    </div>

                </section>

                <!-- DISEÑO EDITORIAL -->
                <section class="galeria-seccion m-100 p-45">
                    <?php
                    $categoriasSeccion = ["DISEÑO EDITORIAL"];
                    require __DIR__ . "/includes/categoria-galeria.php";
                    ?>

                    <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                        <article class="galeria-grupo flex m-columna m-100" data-galeria>
                            <div class="galeria-piezas flex m-columna">
                                <a class="galeria-imagen" href="imagenes/branding/ourives-compostela-diseno-triptico-1.jpg.webp" data-galeria-item>
                                    <img src="imagenes/branding/ourives-compostela-diseno-triptico-1.jpg.webp" alt="Tríptico de Ourives Compostela" loading="lazy">
                                </a>
                                <a class="galeria-imagen" href="imagenes/branding/ourives-compostela-diseno-triptico-2.jpg.webp" data-galeria-item>
                                    <img src="imagenes/branding/ourives-compostela-diseno-triptico-2.jpg.webp" alt="Detalle del tríptico de Ourives Compostela" loading="lazy">
                                </a>
                            </div>
                            <a href="imagenes/branding/ourives-compostela-diseno-triptico-1.jpg.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Diseño editorial</p>
                                <h2>Ourives Compostela <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                    </div>
                </section>

                <!-- MOTION GRAPHICS -->
                <section class="galeria-seccion m-100 p-50">
                    <?php
                    $categoriasSeccion = ["MOTION GRAPHICS"];
                    require __DIR__ . "/includes/categoria-galeria.php";
                    ?>

                    <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                        <article class="galeria-grupo flex m-columna m-100" data-galeria>
                            <div class="galeria-piezas flex m-wrap m-jcsb m-aifs m-100">
                                <a class="galeria-imagen m-100" href="imagenes/motion/amboage-animacion-logo.mp4" data-galeria-item data-tipo="video" data-texto="Texto opcional sobre la animación del logotipo.">
                                    <video class="m-100" src="imagenes/motion/amboage-animacion-logo.mp4#t=0.1" muted playsinline preload="metadata" aria-label="Animación del logotipo de Amboage"></video>
                                    <span class="galeria-play" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
                                </a>
                                <a class="galeria-imagen m-100 t-45" href="imagenes/branding/catalogo-portada.jpg.webp" data-galeria-item>
                                    <img src="imagenes/branding/catalogo-portada.jpg.webp" alt="Portada del catálogo de Amboage" loading="lazy">
                                </a>
                                <a class="galeria-imagen m-100 t-45" href="imagenes/branding/catalogo-de-colecciones1024.jpg.webp" data-galeria-item>
                                    <img src="imagenes/branding/catalogo-de-colecciones1024.jpg.webp" alt="Interior del catálogo de Amboage" loading="lazy">
                                </a>
                            </div>
                            <a href="imagenes/motion/amboage-animacion-logo.mp4" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Editorial. Motion graphics</p>
                                <h2>Amboage <span aria-hidden="true"></span></h2>
                            </a>
                            <div class="galeria-texto">
                                <p>Texto breve opcional sobre el diseño editorial.</p>
                                <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true"></span></button>
                            </div>
                        </article>

                    </div>
                </section>

                <!-- COMUNICACIÓN GRÁFICA -->
                <section class="galeria-seccion m-100 p-70">
                    <?php
                    $categoriasSeccion = ["COMUNICACIÓN GRÁFICA"];
                    require __DIR__ . "/includes/categoria-galeria.php";
                    ?>

                    <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                        <article class="galeria-grupo flex m-columna m-100 t-45" data-galeria>
                            <a class="galeria-imagen" href="imagenes/branding/rivadulla-pollo-publicidad-roll-up-1.jpg.webp" data-galeria-item>
                                <img src="imagenes/branding/rivadulla-pollo-publicidad-roll-up-1.jpg.webp" alt="Roll-ups publicitarios de Rivadulla" loading="lazy">
                            </a>
                            <a href="imagenes/branding/rivadulla-pollo-publicidad-roll-up-1.jpg.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Comunicación visual</p>
                                <h2>Rivadulla <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                        <article class="galeria-grupo flex m-columna m-100 t-45" data-galeria>
                            <a class="galeria-imagen" href="imagenes/branding/credenciales-eventos-concalore-1.jpg" data-galeria-item>
                                <img src="imagenes/branding/credenciales-eventos-concalore-1.jpg" alt="Credenciales para eventos Con Calore" loading="lazy">
                            </a>
                            <a href="imagenes/branding/credenciales-eventos-concalore-1.jpg" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Gráfica para eventos</p>
                                <h2>Con Calore <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                    </div>
                    <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                        <article class="galeria-grupo flex m-columna m-100" data-galeria>
                            <div class="galeria-piezas flex m-wrap m-jcsb m-aifs m-100">
                                <a class="galeria-imagen m-100 t-60" href="imagenes/branding/pared-izquierda.png" data-galeria-item>
                                    <img src="imagenes/branding/pared-izquierda.png" alt="Gráfica expositiva de O Esplendor do Camiño" loading="lazy">
                                </a>
                                <a class="galeria-imagen m-100 t-30" href="imagenes/branding/catálogo4.jpg" data-galeria-item>
                                    <img src="imagenes/branding/catálogo4.jpg" alt="Catálogo de O Esplendor do Camiño" loading="lazy">
                                </a>
                            </div>
                            <a href="imagenes/branding/pared-izquierda.png" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Comunicación gráfica. Editorial</p>
                                <h2>O Esplendor do Camiño <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                    </div>

                </section>

            </div>

        </div>
    </main>

<?php
require __DIR__ . "/includes/galeria-popup.php";
require __DIR__ . "/includes/footer.php";
?>

</body>
</html>
