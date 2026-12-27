<?php
$esInicio = false;
$idPagina = "web-producto";
$titulo = "Diseño web, UX/UI y producto digital | Xeila Villar";

require __DIR__ . "/includes/head.php";
?>

    <!-- PRODUCTO Y WEB -->
    <main id="web-producto-portfolio" class="contenedor">

        <div class="contenido m-columna flex m-aic m-jcc">

            <!-- HERO -->
            <section class="producto-cabecera">

                <div class="producto-superior flex m-jcsb">
                    <span>01 / PRODUCTO &amp; WEB UX/UI</span>
                </div>

                <div class="producto-presentacion flex m-jcsb">

                    <h1>
                        Del diseño<br>
                        al código.
                    </h1>

                    <p>
                        Diseño y desarrollo productos digitales a partir de necesidades reales. Desde el análisis de procesos y la definición 
                        de la experiencia de usuario hasta la creación de interfaces y herramientas funcionales.
                    </p>

                </div>

                <div class="producto-categorias flex m-jcsb m-aic">

                    <div class="producto-categorias-lista flex m-aic">
                        <span>ESTRATEGIA</span>
                        <span>—</span>
                        <span>DISEÑO DE PRODUCTO</span>
                        <span>—</span>
                        <span>DESARROLLO</span>
                    </div>

                    <a href="#proyectos-producto" class="producto-bajar">
                        <i class="fa-solid fa-arrow-down"></i>
                        PROYECTOS
                    </a>
                </div>
            </section>


            <!-- PROYECTO DE PRODUCTO DESTACADO -->
            <section id="proyectos-producto" class="producto-proyectos flex m-wrap m-jcc m-aifs m-100">

                <!-- PROYECTO FREELANCE CONNECT -->
                <article class="producto-proyecto m-80 t-65 p-50" data-entrada="centro">

                    <a href="productos/freelanceConnect.php" class="producto-proyecto-imagen m-aic" aria-label="Ver Freelance Connect">
                        <img src="imagenes/producto/caso-freelances.png" alt="Freelance Connect">
                    </a>

                    <div class="producto-proyecto-info">
<a href="productos/freelanceConnect.php" class="producto-proyecto-cabecera flex m-jcsb m-aifs color-dark">
                            <p class="producto-proyecto-descripcion">Diseño y desarrollo de una plataforma para buscar y gestionar profesionales freelance.</p>
                            <div>
                                <h2>Freelance Connect</h2>
                                <span>2026</span>
                            </div>
                        </a>
                    </div>
                </article>

                <!-- PROYECTO EXOBRAIN
                <article class="producto-proyecto m-70 t-40 p-40">

                    <a href="productos/exobrain.php" class="producto-proyecto-imagen m-aic" aria-label="Ver Exobrain">
                        <img src="imagenes/producto/exobrain.png" alt="Exobrain">
                    </a>

                    <div class="producto-proyecto-info">
                        <div class="producto-proyecto-cabecera">
                            <h2><a href="productos/exobrain.php" data-proyecto aria-label="Ver Exobrain">Exobrain</a></h2>
                            <p class="producto-proyecto-descripcion">Producto. Diseño, desarrollo</p>
                        </div>
                    </div>
                </article>
                -->

                <!-- PROYECTO REPORT
                <article class="producto-proyecto m-70 t-40 p-40">

                    <a href="productos/customReport.php" class="producto-proyecto-imagen m-aic" data-proyecto aria-label="Ver Custom Report">
                        <img src="imagenes/producto/repo-edit.png" alt="Custom Report">
                    </a>

                    <div class="producto-proyecto-info">
                        <div class="producto-proyecto-cabecera">
                            <h2><a href="productos/customReport.php" data-proyecto aria-label="Ver Custom Report">Custom Report</a></h2>
                            <p class="producto-proyecto-descripcion">Producto. Diseño, desarrollo</p>
                        </div>
                    </div>
                </article>
                -->

            </section>

            <!-- PROYECTOS WEB UX/UI -->
            <section id="web" class="web-seccion">

                <div class="web-intro">

                    <div class="web-categorias flex m-aic">
                        <div class="web-categorias-lista flex m-aic">
                            <span>UX/UI</span>
                            <span>—</span>
                            <span>DISEÑO WEB</span>
                            <span>—</span>
                            <span>DESARROLLO WEB</span>
                        </div>
                    </div>
                </div>

                <div class="web-proyectos flex m-wrap m-jcsb m-aifs m-100">

                    <!-- PROYECTO KRAZ -->
                    <article class="web-proyecto m-75 t-45 p-40" data-entrada="izquierda">

                        <a href="https://www.figma.com/proto/6bjjznNu4Kc842qCWLGTAV/WEB-KRAZ---REDISE%C3%91O-25?node-id=10979-608&viewport=588%2C40%2C0.17&t=hm1WFDypSoEw66vY-1&scaling=min-zoom&content-scaling=fixed&page-id=10979%3A607" class="web-proyecto-imagen m-aifs" data-proyecto aria-label="Ver Kraz">
                            <img src="imagenes/WEB/caso-kraz.png" alt="Kraz">
                        </a>

                        <div class="web-proyecto-info">
<a href="https://www.figma.com/proto/6bjjznNu4Kc842qCWLGTAV/WEB-KRAZ---REDISE%C3%91O-25?node-id=10979-608&viewport=588%2C40%2C0.17&t=hm1WFDypSoEw66vY-1&scaling=min-zoom&content-scaling=fixed&page-id=10979%3A607" data-proyecto class="web-proyecto-cabecera flex m-jcsb m-aifs color-dark">
                                <p class="web-proyecto-descripcion">Rediseño de la web de una consultora para explicar sus servicios de análisis de datos.</p>
                                <div>
                                    <h2>KRAZ</h2>
                                    <span>2025</span>
                                </div>
                            </a>
                        </div>
                    </article>
    
                    <!-- PROYECTO AVON -->
                    <article class="web-proyecto m-75 t-45 p-40" data-entrada="derecha">

                        <a href="https://www.figma.com/proto/toL05uKKlJ9qWPCz4pJJAc/AVON-Landing-Page?node-id=2151-387&viewport=-138%2C165%2C0.15&t=gR38qrnMA2cbrpKZ-1&scaling=min-zoom&content-scaling=fixed&starting-point-node-id=2151%3A387&page-id=2151%3A386" class="web-proyecto-imagen m-aifs" data-proyecto aria-label="Ver Avon">
                            <img src="imagenes/WEB/caso-avon.png" alt="Avon">
                        </a>

                        <div class="web-proyecto-info">
<a href="https://www.figma.com/proto/toL05uKKlJ9qWPCz4pJJAc/AVON-Landing-Page?node-id=2151-387&viewport=-138%2C165%2C0.15&t=gR38qrnMA2cbrpKZ-1&scaling=min-zoom&content-scaling=fixed&starting-point-node-id=2151%3A387&page-id=2151%3A386" data-proyecto class="web-proyecto-cabecera flex m-jcsb m-aifs color-dark">
                                <p class="web-proyecto-descripcion">Diseño y maquetación de una landing para una marca de cosmética.</p>
                                <div>
                                    <h2>Avon</h2>
                                    <span>2025</span>
                                </div>
                            </a>
                        </div>
                    </article>

                    <!-- PROYECTO blip -->
                    <article class="web-proyecto m-75 t-45 p-40" data-entrada="derecha">

                        <a href="webs/bizumeria.php" class="web-proyecto-imagen m-aifs"  data-proyecto aria-label="Ver Bizumería">
                            <img src="imagenes/WEB/caso-bizumeria.png" alt="Bizumería">
                        </a>

                        <div class="web-proyecto-info">
<a href="webs/bizumeria.php" data-proyecto class="web-proyecto-cabecera flex m-jcsb m-aifs color-dark">
                                <p class="web-proyecto-descripcion">Diseño y maquetación de una web para una campaña de Bizum.</p>
                                <div>
                                    <h2>Bizumería</h2>
                                    <span>2026</span>
                                </div>
                            </a>
                        </div>
                    </article>

                    <!-- PROYECTO blip -->
                    <article class="web-proyecto m-75 t-45 p-40" data-entrada="izquierda">

                        <a href="https://digital.blip.ai/es/blip-meta-conversations-for-business/" class="web-proyecto-imagen m-aifs"  data-proyecto aria-label="Ver Blip">
                            <img src="imagenes/WEB/caso-blip.png" alt="Blip">
                        </a>

                        <div class="web-proyecto-info">
<a href="https://digital.blip.ai/es/blip-meta-conversations-for-business/" data-proyecto class="web-proyecto-cabecera flex m-jcsb m-aifs color-dark">
                                <p class="web-proyecto-descripcion">Maquetación de una landing sobre mensajería para empresas.</p>
                                <div>
                                    <h2>Blip</h2>
                                    <span>2025</span>
                                </div>
                            </a>
                        </div>
                    </article>
    
                    <!-- PROYECTO esue 
                    <article class="web-proyecto m-75 t-45 p-40" data-entrada="centro">

                        <a href="webs/esue.php" class="web-proyecto-imagen m-aic" data-proyecto  aria-label="Ver Esue">
                            <img src="imagenes/WEB/caso-esue.png" alt="Esue">
                        </a>

                        <div class="web-proyecto-info">
<a href="webs/esue.php" data-proyecto class="web-proyecto-cabecera flex m-jcsb m-aifs color-dark">
                                <p class="web-proyecto-descripcion">Maquetación de la web de una escuela universitaria.</p>
                                <div>
                                    <h2>ESUE</h2>
                                    <span>2025</span>
                                </div>
                            </a>
                        </div>
                    </article>-->
    
                    <!-- PROYECTO gorlomi -->
                    <article class="web-proyecto m-75 t-45 p-40" data-entrada="derecha">

                        <a href="https://gorlomipizza.com" class="web-proyecto-imagen m-aifs" data-proyecto aria-label="Ver GORLOMI">
                            <img src="imagenes/WEB/caso-gorlomi.png" alt="GORLOMI">
                        </a>

                        <div class="web-proyecto-info">
<a href="https://gorlomipizza.com" data-proyecto class="web-proyecto-cabecera flex m-jcsb m-aifs color-dark">
                                <p class="web-proyecto-descripcion">Diseño y desarrollo de la web de una pizzería.</p>
                                <div>
                                    <h2>Gorlomi</h2>
                                    <span>2024</span>
                                </div>
                            </a>
                        </div>
                    </article>
    
                    <!-- PROYECTO fotografía -->
                    <article class="web-proyecto m-75 t-45 p-40" data-entrada="izquierda">

                        <a href="webs/fotografia/index.html" class="web-proyecto-imagen m-aic" data-proyecto aria-label="Ver FOTOGRAFÍA">
                            <video autoplay muted loop playsinline preload="metadata"
                                   poster="imagenes/WEB/caso-fotografia-poster.jpg"
                                   aria-label="Demostración de la web de Fotografía">
                                <source src="imagenes/WEB/caso-fotografia-optimizado.mp4" type="video/mp4">
                            </video>
                        </a>

                        <div class="web-proyecto-info">
<a href="webs/fotografia/index.html" data-proyecto class="web-proyecto-cabecera flex m-jcsb m-aifs color-dark">
                                <p class="web-proyecto-descripcion">Desarrollo de un portfolio de fotografía.</p>
                                <div>
                                    <h2>Fotografía</h2>
                                    <span>2023</span>
                                </div>
                            </a>
                        </div>
                    </article>
    
                    <!-- PROYECTO restaurante -->
                    <article class="web-proyecto m-75 t-45 p-40" data-entrada="derecha">

                        <a href="/webs/restaurante/Index.html" target="_blank" class="web-proyecto-imagen m-aifs" rel="noopener" aria-label="Ver RESTAURANTE">
                            <img src="imagenes/WEB/caso-restaurante.png" alt="RESTAURANTE">
                        </a>

                        <div class="web-proyecto-info">
<a href="webs/restaurante/index.php" data-proyecto class="web-proyecto-cabecera flex m-jcsb m-aifs color-dark">
                                <p class="web-proyecto-descripcion">Desarrollo de la web de un restaurante.</p>
                                <div>
                                    <h2>Restaurante</h2>
                                    <span>2023</span>
                                </div>
                            </a>
                        </div>
                    </article>

                </div>

            </section>

        </div>

    </main>

    <dialog id="modal-proyecto" class="modal-proyecto" aria-label="Detalle del proyecto">
        <aside class="modal-lateral">
            <div class="modal-referencia">
                <h2>Web &amp; UX/UI</h2>
                <p class="modal-caso"></p>
                <p class="modal-empresa"></p>
            </div>
        </aside>
        <div class="modal-panel">
            <div class="modal-superior">
                <button type="button" class="modal-cerrar" aria-label="Volver a proyectos" autofocus>Volver</button>
            </div>
            <div class="modal-contenido"></div>
        </div>
    </dialog>

<script src="https://unpkg.com/lenis@1.3.26/dist/lenis.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>

<?php
require __DIR__ . "/includes/footer.php";
?>

<script src="js/proyectos-modal.js"></script>

</body>
</html>
