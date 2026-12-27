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

            <!-- Cada artículo agrupa las piezas que se abren en el mismo popup. -->
            <section class="galeria-fila flex m-wrap m-jcsb m-aifs">

                <article class="galeria-grupo m-100 p-50" data-galeria>

                    <div class="galeria-piezas flex m-wrap m-jcsb m-aifs">
                        <a class="galeria-imagen m-45" href="imagenes/muestras/horizontal.webp" data-galeria-item data-texto="Texto opcional de esta pieza.">
                            <img src="imagenes/muestras/horizontal.webp" alt="Muestra de packaging de Verdadero Café" loading="lazy">
                        </a>

                        <div class="flex m-columna m-25">
                            <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                <img src="imagenes/muestras/horizontal.webp" alt="Detalle de packaging" loading="lazy">
                            </a>
                            <div class="galeria-texto">
                                <h2><button type="button" data-galeria-abrir>Verdadero Café <span aria-hidden="true">↗</span></button></h2>
                                <p>Packaging. Identidad visual</p>
                            </div>
                        </div>

                        <a class="galeria-imagen m-25" href="imagenes/muestras/vertical.webp" data-galeria-item>
                            <img src="imagenes/muestras/vertical.webp" alt="Otra pieza de Verdadero Café" loading="lazy">
                        </a>
                    </div>

                </article>

                <article class="galeria-grupo m-45 p-20" data-galeria>
                    <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                        <img src="imagenes/muestras/horizontal.webp" alt="Muestra de Velsan Design" loading="lazy">
                    </a>
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>Velsan Design <span aria-hidden="true">↗</span></button></h2>
                        <p>Identidad visual. Editorial</p>
                    </div>
                </article>

                <article class="galeria-grupo m-45 p-25" data-galeria>
                    <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                        <img src="imagenes/muestras/horizontal.webp" alt="Muestra de Con Calore" loading="lazy">
                    </a>
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>Con Calore <span aria-hidden="true">↗</span></button></h2>
                        <p>Gráfica para eventos</p>
                    </div>
                </article>

            </section>

            <section class="galeria-fila flex m-wrap m-jcsb m-aifs">

                <article class="galeria-grupo m-100 p-30" data-galeria>
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>Ourives Compostela <span aria-hidden="true">↗</span></button></h2>
                        <p>Diseño editorial</p>
                    </div>
                    <div class="galeria-piezas flex m-jcsb m-aifs">
                        <a class="galeria-imagen m-60" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                            <img src="imagenes/muestras/horizontal.webp" alt="Muestra editorial de Ourives Compostela" loading="lazy">
                        </a>
                        <a class="galeria-imagen m-33" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                            <img src="imagenes/muestras/cuadrada.webp" alt="Detalle editorial de Ourives Compostela" loading="lazy">
                        </a>
                    </div>
                </article>

                <article class="galeria-grupo m-100 p-60" data-galeria>
                    <div class="galeria-piezas flex m-wrap m-jcsb m-aifs">
                        <a class="galeria-imagen m-45" href="imagenes/muestras/horizontal.webp" data-galeria-item data-texto="Texto opcional sobre el diseño editorial.">
                            <img src="imagenes/muestras/horizontal.webp" alt="Muestra de Amboage" loading="lazy">
                        </a>
                        <div class="flex m-columna m-45 p-20">
                            <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                <img src="imagenes/muestras/horizontal.webp" alt="Detalle de Amboage" loading="lazy">
                            </a>
                            <div class="galeria-texto">
                                <h2><button type="button" data-galeria-abrir>Amboage <span aria-hidden="true">↗</span></button></h2>
                                <p>Editorial. Motion graphics</p>
                            </div>
                        </div>
                        <div class="m-45 p-30">
                            <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                <img src="imagenes/muestras/horizontal.webp" alt="Otra pieza de Amboage" loading="lazy">
                            </a>
                            <div class="galeria-texto">
                                <p>Texto breve opcional debajo de la imagen.</p>
                                <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true">↗</span></button>
                            </div>
                        </div>
                    </div>
                </article>

            </section>

            <section class="galeria-fila flex m-wrap m-jcsb m-aifs">

                <article class="galeria-grupo m-100 p-45" data-galeria>
                    <div class="galeria-piezas flex m-jcsb m-aifs">
                        <a class="galeria-imagen m-45" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                            <img src="imagenes/muestras/horizontal.webp" alt="Muestra de 4Blocks" loading="lazy">
                        </a>
                        <a class="galeria-imagen m-25" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                            <img src="imagenes/muestras/horizontal.webp" alt="Detalle de 4Blocks" loading="lazy">
                        </a>
                        <a class="galeria-imagen m-25" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                            <img src="imagenes/muestras/cuadrada.webp" alt="Otra pieza de 4Blocks" loading="lazy">
                        </a>
                    </div>
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>4Blocks <span aria-hidden="true">↗</span></button></h2>
                        <p>Identidad visual. Comunicación</p>
                    </div>
                </article>

                <article class="galeria-grupo m-45 p-22" data-galeria>
                    <div class="galeria-texto">
                        <h2><button type="button" data-galeria-abrir>Rivadulla <span aria-hidden="true">↗</span></button></h2>
                        <p>Comunicación visual</p>
                    </div>
                    <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                        <img src="imagenes/muestras/horizontal.webp" alt="Muestra de Rivadulla" loading="lazy">
                    </a>
                </article>

                <article class="galeria-grupo m-45 p-30" data-galeria>
                    <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                        <img src="imagenes/muestras/horizontal.webp" alt="Muestra de De Meu Escola" loading="lazy">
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
