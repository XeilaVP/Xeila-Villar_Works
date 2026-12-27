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
                                    <a class="galeria-imagen m-100 t-50" href="imagenes/muestras/vertical.webp" data-galeria-item data-texto="Texto opcional de esta pieza.">
                                        <img src="imagenes/muestras/vertical.webp" alt="Muestra de packaging de Verdadero Café" loading="lazy">
                                    </a>

                                    <div class="flex m-columna m-100 t-45">
                                        <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                            <img src="imagenes/muestras/horizontal.webp" alt="Detalle de packaging" loading="lazy">
                                        </a>
                                        <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                            <img src="imagenes/muestras/horizontal.webp" alt="Otra pieza de Verdadero Café" loading="lazy">
                                        </a>
                                    </div>
                                </div>
                                <a href="imagenes/muestras/vertical.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark mt-15" data-galeria-abrir>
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
                            <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                <img src="imagenes/muestras/horizontal.webp" alt="Muestra de Velsan Design" loading="lazy">
                            </a>
                            <a href="imagenes/muestras/horizontal.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Identidad visual. Editorial</p>
                                <h2>Velsan Design <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                        <article class="galeria-grupo flex m-columna m-100 t-50 p-45" data-galeria>
                            <div class="galeria-piezas flex m-wrap m-jcsb m-aifs">
                                <a class="galeria-imagen m-100 t-50" href="imagenes/muestras/vertical.webp" data-galeria-item>
                                    <img src="imagenes/muestras/vertical.webp" alt="Muestra de 4Blocks" loading="lazy">
                                </a>
                                <div class="flex m-columna m-100 t-45">
                                    <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                        <img src="imagenes/muestras/horizontal.webp" alt="Detalle de 4Blocks" loading="lazy">
                                    </a>
                                    <a class="galeria-imagen" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                                        <img src="imagenes/muestras/cuadrada.webp" alt="Otra pieza de 4Blocks" loading="lazy">
                                    </a>
                                </div>
                            </div>
                            <a href="imagenes/muestras/vertical.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Identidad visual. Comunicación</p>
                                <h2>4Blocks <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                        <article class="galeria-grupo flex m-columna m-100 t-45 p-25" data-galeria>
                            <a class="galeria-imagen" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                                <img src="imagenes/muestras/cuadrada.webp" alt="Muestra de De Meu Escola" loading="lazy">
                            </a>
                            <a href="imagenes/muestras/cuadrada.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Identidad visual</p>
                                <h2>De Meu Escola <span aria-hidden="true"></span></h2>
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
                                <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                    <img src="imagenes/muestras/horizontal.webp" alt="Muestra editorial de Ourives Compostela" loading="lazy">
                                </a>
                                <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                    <img src="imagenes/muestras/horizontal.webp" alt="Detalle editorial de Ourives Compostela" loading="lazy">
                                </a>
                            </div>
                            <a href="imagenes/muestras/horizontal.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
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
                                <a class="galeria-imagen m-100" href="imagenes/muestras/horizontal.webp" data-galeria-item data-texto="Texto opcional sobre el diseño editorial.">
                                    <img src="imagenes/muestras/horizontal.webp" alt="Muestra de Amboage" loading="lazy">
                                </a>
                                <a class="galeria-imagen m-100 t-45" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                    <img src="imagenes/muestras/horizontal.webp" alt="Detalle de Amboage" loading="lazy">
                                </a>
                                <a class="galeria-imagen m-100 t-45" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                                    <img src="imagenes/muestras/cuadrada.webp" alt="Otra pieza de Amboage" loading="lazy">
                                </a>
                            </div>
                            <a href="imagenes/muestras/horizontal.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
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
                            <a class="galeria-imagen" href="imagenes/muestras/vertical.webp" data-galeria-item>
                                <img src="imagenes/muestras/vertical.webp" alt="Muestra de Rivadulla" loading="lazy">
                            </a>
                            <a href="imagenes/muestras/vertical.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Comunicación visual</p>
                                <h2>Rivadulla <span aria-hidden="true"></span></h2>
                            </a>
                        </article>

                        <article class="galeria-grupo flex m-columna m-100 t-45" data-galeria>
                            <a class="galeria-imagen" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                                <img src="imagenes/muestras/cuadrada.webp" alt="Muestra de Con Calore" loading="lazy">
                            </a>
                            <a href="imagenes/muestras/cuadrada.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                                <p>Gráfica para eventos</p>
                                <h2>Con Calore <span aria-hidden="true"></span></h2>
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
