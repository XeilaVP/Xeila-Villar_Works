<?php
$esInicio = false;
$idPagina = "marketing";
$titulo = "Marketing digital | Xeila Villar";

$cabeceraGaleria = [
    "superior" => "03 / MARKETING DIGITAL",
    "titulo" => ["Comunicar para", "conectar."],
    "descripcion" => "Concepto creativo y dirección de arte, creatividades para redes sociales y diseño de newsletters.",
    "categorias" => ["CONCEPTO CREATIVO", "RRSS", "NEWSLETTERS"],
    "proyectos" => "#proyectos-marketing"
];

require __DIR__ . "/includes/head.php";
?>

    <!-- MARKETING DIGITAL -->
    <main class="galeria-editorial contenedor">
        <div class="contenido m-columna flex m-aic m-jcc">

            <?php require __DIR__ . "/includes/cabecera-galeria.php"; ?>

            <!-- CONCEPTO CREATIVO -->
            <section id="proyectos-marketing" class="galeria-seccion proyectos-inicio m-100">
                <?php
                $categoriasSeccion = ["CONCEPTO CREATIVO"];
                require __DIR__ . "/includes/categoria-galeria.php";
                ?>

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
                            <a href="imagenes/muestras/cuadrada.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark mt-15" data-galeria-abrir>
                                <p>Dirección de arte</p>
                                <h3>Proyecto / cliente <span aria-hidden="true"></span></h3>
                            </a>
                        </div>

                        <div class="galeria-lateral m-100 p-25">
                            <div class="galeria-texto">
                                <p>Texto breve sobre el concepto y desarrollo visual de la campaña.</p>
                                <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true"></span></button>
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
                        <a href="imagenes/muestras/horizontal.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                            <p>Concepto creativo. Dirección de arte</p>
                            <h3>Proyecto / cliente <span aria-hidden="true"></span></h3>
                        </a>
                    </article>

                </div>
            </section>

            <!-- RRSS (ORGÁNICO Y PAID MEDIA) -->
            <section class="galeria-seccion m-100">
                <?php
                $categoriasSeccion = ["RRSS"];
                require __DIR__ . "/includes/categoria-galeria.php";
                ?>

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
                            <a href="imagenes/muestras/video.mp4" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark mt-15" data-galeria-abrir>
                                <p>Campaña. Redes sociales</p>
                                <h3>Correos Express <span aria-hidden="true"></span></h3>
                            </a>
                        </div>

                        <div class="galeria-lateral m-100 p-25">
                            <div class="galeria-texto">
                                <p>Texto breve sobre las creatividades o el planteamiento de la campaña.</p>
                                <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true"></span></button>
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
                        <a href="imagenes/muestras/cuadrada.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                            <p>Paid media. Meta</p>
                            <h3>Revlon Professional <span aria-hidden="true"></span></h3>
                        </a>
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
                        <a href="imagenes/muestras/vertical.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                            <p>Redes sociales</p>
                            <h3>IML <span aria-hidden="true"></span></h3>
                        </a>
                    </article>

                </div>
            </section>

            <!-- NEWSLETTERS: completar data-figma con la URL de cada diseño. -->
            <section class="galeria-seccion galeria-newsletters m-100">
                <?php
                $categoriasSeccion = ["NEWSLETTERS"];
                require __DIR__ . "/includes/categoria-galeria.php";
                ?>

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
                            <a href="imagenes/muestras/newsletter.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark mt-15" data-galeria-abrir>
                                <p>CRM. Newsletters</p>
                                <h3>Blip <span aria-hidden="true"></span></h3>
                            </a>
                        </div>

                        <div class="galeria-lateral m-100 p-25">
                            <div class="galeria-texto galeria-sticky">
                                <p>Texto breve opcional sobre el diseño y los objetivos de las newsletters.</p>
                                <button class="galeria-cta" type="button" data-galeria-abrir>Ver más <span aria-hidden="true"></span></button>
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
                        <a href="imagenes/muestras/newsletter.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                            <p>CRM. Fidelización</p>
                            <h3>Yelmo Cines <span aria-hidden="true"></span></h3>
                        </a>
                    </article>

                    <article class="galeria-grupo flex m-columna m-100 t-45 p-45" data-galeria>
                        <div class="galeria-piezas">
                            <a class="galeria-imagen galeria-desplazada m-100 p-70" href="imagenes/muestras/newsletter.webp" data-galeria-item data-tipo="newsletter" data-figma="">
                                <img src="imagenes/muestras/newsletter.webp" alt="Muestra de newsletter de Boehringer Ingelheim" loading="lazy">
                            </a>
                        </div>
                        <a href="imagenes/muestras/newsletter.webp" class="galeria-texto galeria-pie flex m-wrap m-jcsb m-aifs color-dark" data-galeria-abrir>
                            <p>CRM. Newsletter</p>
                            <h3>Boehringer Ingelheim <span aria-hidden="true"></span></h3>
                        </a>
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
