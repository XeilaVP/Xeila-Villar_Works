<?php
$esInicio = false;
$idPagina = "marketing";
$titulo = "Marketing digital | Xeila Villar";

require __DIR__ . "/includes/head.php";
?>

    <!-- MARKETING DIGITAL -->
    <main class="galeria-editorial contenedor">
        <div class="contenido m-columna">

            <div class="galeria-cabecera flex m-jcsb m-aife">
                <h1>Marketing digital.</h1>
                <p>Concepto creativo y dirección de arte, creatividades para redes sociales y diseño de newsletters.</p>
            </div>

            <!-- CONCEPTO CREATIVO -->
            <section class="galeria-seccion">
                <h2>Concepto creativo</h2>

                <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                    <article class="galeria-grupo flex m-columna p-fila m-jcsb m-aifs m-100" data-galeria>
                        <div class="flex m-columna m-100 p-70">
                            <div class="galeria-piezas flex m-wrap m-jcsb m-aifs m-100">
                                <a class="galeria-imagen m-100 t-50" href="imagenes/muestras/cuadrada.webp" data-galeria-item data-texto="Texto opcional sobre el concepto de campaña.">
                                    <img src="imagenes/muestras/cuadrada.webp" alt="Muestra de concepto creativo" loading="lazy">
                                </a>
                                <div class="flex m-columna m-100 t-45">
                                    <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                        <img src="imagenes/muestras/horizontal.webp" alt="Detalle del concepto creativo" loading="lazy">
                                    </a>
                                    <a class="galeria-imagen" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                        <img src="imagenes/muestras/horizontal.webp" alt="Otra aplicación del concepto" loading="lazy">
                                    </a>
                                </div>
                            </div>
                            <div class="galeria-texto mt-15">
                                <h3><button type="button" data-galeria-abrir>Proyecto / cliente <span aria-hidden="true">↗</span></button></h3>
                                <p>Dirección de arte</p>
                            </div>
                        </div>

                        <div class="galeria-lateral m-100 p-25">
                            <div class="galeria-texto">
                                <p>Texto breve sobre el concepto y desarrollo visual de la campaña.</p>
                                <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true">↗</span></button>
                            </div>
                        </div>
                    </article>

                </div>

                <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                    <article class="galeria-grupo flex m-columna m-100 p-70" data-galeria>
                        <div class="galeria-piezas flex m-wrap m-jcsb m-aifs m-100">
                            <a class="galeria-imagen m-100 t-60" href="imagenes/muestras/horizontal.webp" data-galeria-item>
                                <img src="imagenes/muestras/horizontal.webp" alt="Muestra de campaña creativa" loading="lazy">
                            </a>
                            <a class="galeria-imagen m-100 t-30" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                                <img src="imagenes/muestras/cuadrada.webp" alt="Detalle de campaña creativa" loading="lazy">
                            </a>
                        </div>
                        <div class="galeria-texto">
                            <h3><button type="button" data-galeria-abrir>Proyecto / cliente <span aria-hidden="true">↗</span></button></h3>
                            <p>Concepto creativo. Dirección de arte</p>
                        </div>
                    </article>

                </div>
            </section>

            <!-- RRSS (ORGÁNICO Y PAID MEDIA) -->
            <section class="galeria-seccion">
                <h2>RRSS</h2>

                <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                    <article class="galeria-grupo flex m-columna p-fila m-jcsb m-aifs m-100" data-galeria>
                        <div class="flex m-columna m-100 p-70">
                            <div class="galeria-piezas flex m-wrap m-jcsb m-aifs m-100">
                                <a class="galeria-imagen m-100 t-60" href="imagenes/muestras/video.mp4" data-galeria-item data-tipo="video" data-texto="Texto opcional del vídeo.">
                                    <img src="imagenes/muestras/horizontal.webp" alt="Muestra de vídeo de Correos Express" loading="lazy">
                                    <span class="galeria-play" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
                                </a>
                                <a class="galeria-imagen m-100 t-30" href="imagenes/muestras/vertical.webp" data-galeria-item>
                                    <img src="imagenes/muestras/vertical.webp" alt="Muestra de creatividad de Correos Express" loading="lazy">
                                </a>
                            </div>
                            <div class="galeria-texto mt-15">
                                <h3><button type="button" data-galeria-abrir>Correos Express <span aria-hidden="true">↗</span></button></h3>
                                <p>Campaña. Redes sociales</p>
                            </div>
                        </div>

                        <div class="galeria-lateral m-100 p-25">
                            <div class="galeria-texto">
                                <p>Texto breve sobre las creatividades o el planteamiento de la campaña.</p>
                                <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true">↗</span></button>
                            </div>
                        </div>
                    </article>

                </div>

                <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                    <article class="galeria-grupo flex m-columna m-100 p-45" data-galeria>
                        <div class="galeria-piezas flex m-wrap m-jcsb m-aifs">
                            <a class="galeria-imagen m-100 t-50" href="imagenes/muestras/cuadrada.webp" data-galeria-item>
                                <img src="imagenes/muestras/cuadrada.webp" alt="Muestra de creatividad de Revlon Professional" loading="lazy">
                            </a>
                            <a class="galeria-imagen m-100 t-45" href="imagenes/muestras/vertical.webp" data-galeria-item>
                                <img src="imagenes/muestras/vertical.webp" alt="Otra creatividad de Revlon Professional" loading="lazy">
                            </a>
                        </div>
                        <div class="galeria-texto">
                            <h3><button type="button" data-galeria-abrir>Revlon Professional <span aria-hidden="true">↗</span></button></h3>
                            <p>Paid media. Meta</p>
                        </div>
                    </article>

                    <article class="galeria-grupo flex m-columna m-100 p-45" data-galeria>
                        <div class="galeria-piezas flex m-wrap m-jcsb m-aifs">
                            <div class="m-100 t-50">
                                <a class="galeria-imagen" href="imagenes/muestras/vertical.webp" data-galeria-item>
                                    <img src="imagenes/muestras/vertical.webp" alt="Muestra de creatividad de IML" loading="lazy">
                                </a>
                                <div class="galeria-texto">
                                    <p>Texto opcional debajo de la imagen.</p>
                                </div>
                            </div>
                            <a class="galeria-imagen m-100 t-45" href="imagenes/muestras/vertical.webp" data-galeria-item>
                                <img src="imagenes/muestras/vertical.webp" alt="Otra creatividad de IML" loading="lazy">
                            </a>
                        </div>
                        <div class="galeria-texto">
                            <h3><button type="button" data-galeria-abrir>IML <span aria-hidden="true">↗</span></button></h3>
                            <p>Redes sociales</p>
                        </div>
                    </article>

                </div>
            </section>

            <!-- NEWSLETTERS: completar data-figma con la URL de cada diseño. -->
            <section class="galeria-seccion galeria-newsletters">
                <h2>Newsletters</h2>

                <!-- Ejemplo de imágenes largas con texto lateral sticky. -->
                <div class="galeria-fila flex m-wrap m-jcsb m-aifs">

                    <article class="galeria-grupo flex m-columna p-fila m-jcsb m-aifs m-100" data-galeria>
                        <div class="flex m-columna m-100 p-70">
                            <div class="galeria-piezas flex m-wrap m-jcsb m-aifs m-100">
                                <a class="galeria-imagen m-100 t-50" href="imagenes/muestras/newsletter.webp" data-galeria-item data-tipo="newsletter" data-figma="">
                                    <img src="imagenes/muestras/newsletter.webp" alt="Muestra de newsletter de Blip" loading="lazy">
                                </a>
                                <a class="galeria-imagen m-100 t-45" href="imagenes/muestras/newsletter.webp" data-galeria-item data-tipo="newsletter" data-figma="">
                                    <img src="imagenes/muestras/newsletter.webp" alt="Otra newsletter de Blip" loading="lazy">
                                </a>
                            </div>
                            <div class="galeria-texto mt-15">
                                <h3><button type="button" data-galeria-abrir>Blip <span aria-hidden="true">↗</span></button></h3>
                                <p>CRM. Newsletters</p>
                            </div>
                        </div>

                        <div class="galeria-lateral m-100 p-25">
                            <div class="galeria-texto galeria-sticky">
                                <p>Texto breve opcional sobre el diseño y los objetivos de las newsletters.</p>
                                <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true">↗</span></button>
                            </div>
                        </div>
                    </article>

                </div>

                <!-- Alternativa: previsualizaciones largas recortadas por una línea. -->
                <div class="galeria-fila galeria-recorte flex m-wrap m-jcsb m-aifs">

                    <article class="galeria-grupo flex m-columna m-100 t-45 p-45" data-galeria>
                        <div class="galeria-piezas">
                            <a class="galeria-imagen m-100 p-70" href="imagenes/muestras/newsletter.webp" data-galeria-item data-tipo="newsletter" data-figma="">
                                <img src="imagenes/muestras/newsletter.webp" alt="Muestra de newsletter de Yelmo Cines" loading="lazy">
                            </a>
                        </div>
                        <div class="galeria-texto">
                            <h3><button type="button" data-galeria-abrir>Yelmo Cines <span aria-hidden="true">↗</span></button></h3>
                            <p>CRM. Fidelización</p>
                        </div>
                    </article>

                    <article class="galeria-grupo flex m-columna m-100 t-45 p-45" data-galeria>
                        <div class="galeria-piezas">
                            <a class="galeria-imagen galeria-desplazada m-100 p-70" href="imagenes/muestras/newsletter.webp" data-galeria-item data-tipo="newsletter" data-figma="">
                                <img src="imagenes/muestras/newsletter.webp" alt="Muestra de newsletter de Boehringer Ingelheim" loading="lazy">
                            </a>
                        </div>
                        <div class="galeria-texto">
                            <h3><button type="button" data-galeria-abrir>Boehringer Ingelheim <span aria-hidden="true">↗</span></button></h3>
                            <p>CRM. Newsletter</p>
                        </div>
                    </article>

                </div>
            </section>

        </div>
    </main>

<?php
require __DIR__ . "/includes/galeria-popup.php";
require __DIR__ . "/includes/footer.php";
?>

</body>
</html>
