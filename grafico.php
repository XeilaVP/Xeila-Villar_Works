<?php
$esInicio = false;
$idPagina = "grafico";
$titulo = "Diseño gráfico | Xeila Villar";

require __DIR__ . "/includes/head.php";
?>

    <!-- DISEÑO GRÁFICO -->
    <main class="galeria-editorial contenedor">
        <div class="contenido m-columna">

            <div class="galeria-cabecera flex m-jcsb m-aife">
                <h1>Diseño gráfico.</h1>
                <p>Identidad visual, diseño editorial y comunicación gráfica aplicados a diferentes marcas y soportes.</p>
            </div>

            <!-- PROYECTO: IMÁGENES Y TEXTO LATERAL -->
            <section class="galeria-fila flex m-wrap m-jcsb m-aifs">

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
                        <div class="galeria-texto mt-15">
                            <h2><button type="button" data-galeria-abrir>Verdadero Café <span aria-hidden="true">↗</span></button></h2>
                            <p>Packaging. Identidad visual</p>
                        </div>
                    </div>

                    <div class="galeria-lateral m-100 p-25">
                        <div class="galeria-texto">
                            <p>Texto breve sobre el proyecto, su planteamiento gráfico y las aplicaciones desarrolladas.</p>
                            <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true">↗</span></button>
                        </div>
                    </div>

                </article>

            </section>

            <!-- PROYECTOS INDEPENDIENTES EN LA MISMA LÍNEA -->
            <section class="galeria-fila flex m-wrap m-jcsb m-aifs">

                <article class="galeria-grupo flex m-columna m-100 t-45 p-30" data-galeria>
                    <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                        <img src="imagenes/muestras/horizontal.webp" alt="Muestra de Velsan Design" loading="lazy">
                    </a>
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>Velsan Design <span aria-hidden="true">↗</span></button></h2>
                        <p>Identidad visual. Editorial</p>
                    </div>
                </article>

                <article class="galeria-grupo flex m-columna m-100 t-45 p-30" data-galeria>
                    <a class="galeria-imagen" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                        <img src="imagenes/muestras/cuadrada.webp" alt="Muestra de Con Calore" loading="lazy">
                    </a>
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>Con Calore <span aria-hidden="true">↗</span></button></h2>
                        <p>Gráfica para eventos</p>
                    </div>
                </article>

                <article class="galeria-grupo flex m-columna m-100 t-45 p-30" data-galeria>
                    <div class="galeria-piezas flex m-columna">
                        <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                            <img src="imagenes/muestras/horizontal.webp" alt="Muestra editorial de Ourives Compostela" loading="lazy">
                        </a>
                        <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                            <img src="imagenes/muestras/horizontal.webp" alt="Detalle editorial de Ourives Compostela" loading="lazy">
                        </a>
                    </div>
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>Ourives Compostela <span aria-hidden="true">↗</span></button></h2>
                        <p>Diseño editorial</p>
                    </div>
                </article>

            </section>

            <!-- PROYECTO: IMAGEN PRINCIPAL Y DETALLES -->
            <section class="galeria-fila flex m-wrap m-jcsb m-aifs">

                <article class="galeria-grupo flex m-columna p-fila m-jcsb m-aifs m-100" data-galeria>

                    <div class="galeria-lateral m-100 p-25">
                        <div class="galeria-texto">
                            <p>Texto breve opcional sobre el diseño editorial.</p>
                            <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true">↗</span></button>
                        </div>
                    </div>

                    <div class="flex m-columna m-100 p-70">
                        <div class="galeria-piezas flex m-wrap m-jcsb m-aifs m-100">
                            <a class="galeria-imagen m-100 t-60" href="imagenes/muestras/horizontal.webp" data-galeria-item data-texto="Texto opcional sobre el diseño editorial.">
                                <img src="imagenes/muestras/horizontal.webp" alt="Muestra de Amboage" loading="lazy">
                            </a>
                            <div class="flex m-columna m-100 t-30">
                                <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                    <img src="imagenes/muestras/horizontal.webp" alt="Detalle de Amboage" loading="lazy">
                                </a>
                                <a class="galeria-imagen" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                                    <img src="imagenes/muestras/cuadrada.webp" alt="Otra pieza de Amboage" loading="lazy">
                                </a>
                            </div>
                        </div>
                        <div class="galeria-texto mt-15">
                            <h2><button type="button" data-galeria-abrir>Amboage <span aria-hidden="true">↗</span></button></h2>
                            <p>Editorial. Motion graphics</p>
                        </div>
                    </div>

                </article>

            </section>

            <!-- CUATRO COLUMNAS DE IMÁGENES COMO MÁXIMO -->
            <section class="galeria-fila flex m-wrap m-jcsb m-aifs">

                <article class="galeria-grupo flex m-columna m-100 p-50" data-galeria>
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
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>4Blocks <span aria-hidden="true">↗</span></button></h2>
                        <p>Identidad visual. Comunicación</p>
                    </div>
                </article>

                <article class="galeria-grupo flex m-columna m-100 t-45 p-22" data-galeria>
                    <a class="galeria-imagen" href="imagenes/muestras/vertical.webp" data-galeria-item>
                        <img src="imagenes/muestras/vertical.webp" alt="Muestra de Rivadulla" loading="lazy">
                    </a>
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>Rivadulla <span aria-hidden="true">↗</span></button></h2>
                        <p>Comunicación visual</p>
                    </div>
                </article>

                <article class="galeria-grupo flex m-columna m-100 t-45 p-22" data-galeria>
                    <a class="galeria-imagen" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                        <img src="imagenes/muestras/cuadrada.webp" alt="Muestra de De Meu Escola" loading="lazy">
                    </a>
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>De Meu Escola <span aria-hidden="true">↗</span></button></h2>
                        <p>Identidad visual</p>
                    </div>
                </article>

            </section>

        </div>
    </main>

<?php
require __DIR__ . "/includes/galeria-popup.php";
require __DIR__ . "/includes/footer.php";
?>

</body>
</html>
