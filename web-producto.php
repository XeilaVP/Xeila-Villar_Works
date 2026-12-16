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
                        DEL DISEÑO<br>
                        AL CÓDIGO.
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
            <section id="proyectos-producto" class="producto-proyectos">

                <!-- PROYECTO FREELANCE CONNECT -->
                <article class="producto-proyecto" data-entrada="centro">

                    <a href="productos/freelanceConnect.php" class="producto-proyecto-imagen" aria-label="Ver Freelance Connect">
                        <img src="imagenes/producto/caso-freelances.png" alt="Freelance Connect">
                    </a>

                    <div class="producto-proyecto-info flex m-jcsb m-aic">
                        <div class="producto-proyecto-cabecera">
                            <h2>Freelance Connect</h2>
                            <p class="producto-proyecto-tecnologias">Lovable, React, CSS, TypeScript</p>
                            <p class="producto-proyecto-descripcion">Diseño y desarrollo de una plataforma para centralizar la gestión de profesionales freelance.</p>
                        </div>
                        <a href="productos/freelanceConnect.php" aria-label="Ver Freelance Connect">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <!-- PROYECTO EXOBRAIN
                <article class="producto-proyecto t-40">

                    <a href="productos/exobrain.php" class="producto-proyecto-imagen" aria-label="Ver Exobrain">
                        <img src="imagenes/producto/exobrain.png" alt="Exobrain">
                    </a>

                    <div class="producto-proyecto-info flex m-jcsb m-aic">
                        <div class="producto-proyecto-cabecera">
                            <h2>Exobrain</h2>
                            <p class="producto-proyecto-tecnologias">HTML, CSS, JS</p>
                            <p class="producto-proyecto-descripcion">Diseño y desarrollo de producto digital.</p>
                        </div>
                        <a href="productos/exobrain.php" data-proyecto aria-label="Ver Exobrain">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
                -->

                <!-- PROYECTO REPORT
                <article class="producto-proyecto t-40">

                    <a href="productos/customReport.php" class="producto-proyecto-imagen" data-proyecto aria-label="Ver Custom Report">
                        <img src="imagenes/producto/repo-edit.png" alt="Custom Report">
                    </a>

                    <div class="producto-proyecto-info flex m-jcsb m-aic">
                        <div class="producto-proyecto-cabecera">
                            <h2>Custom Report</h2>
                            <p class="producto-proyecto-tecnologias">Lovable, React, CSS, TypeScript</p>
                            <p class="producto-proyecto-descripcion">Diseño y desarrollo de producto digital.</p>
                        </div>
                        <a href="productos/customReport.php" data-proyecto aria-label="Ver Custom Report">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
                -->

            </section>

            <!-- PROYECTOS WEB UX/UI -->
            <section id="web" class="web-seccion">

                <div class="web-intro">
                    <h2 class="web-superior">02 / WEB &amp; UX/UI</h2>

                    <p>
                        Diseño y desarrollo experiencias web que combinan identidad visual, 
                        usabilidad y funcionalidad. Desde la creación de interfaces orientadas 
                        a reforzar la identidad de marca, captar leads o generar conversiones, 
                        hasta su implementación y adaptación a distintos dispositivos.
                    </p>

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

                <div class="web-proyectos">

                    <!-- PROYECTO KRAZ -->
                    <article class="web-proyecto" data-entrada="izquierda">

                        <a href="webs/kraz.php" class="web-proyecto-imagen" data-proyecto aria-label="Ver Kraz">
                            <img src="imagenes/WEB/caso-kraz.png" alt="Kraz">
                        </a>

                        <div class="web-proyecto-info flex m-jcsb m-aic">
                            <div class="web-proyecto-cabecera">
                                <h2>KRAZ. Ai Solutions</h2>
                                <p class="web-proyecto-tecnologias">React, CSS, TypeScript</p>
                                <p class="web-proyecto-descripcion">Rediseño y maquetación web.</p>
                            </div>
                            <a href="webs/kraz.php" data-proyecto aria-label="Ver Kraz">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
    
                    <!-- PROYECTO AVON -->
                    <article class="web-proyecto" data-entrada="derecha">

                        <a href="webs/avon.php" class="web-proyecto-imagen" data-proyecto aria-label="Ver Avon">
                            <img src="imagenes/WEB/caso-avon.png" alt="Avon">
                        </a>

                        <div class="web-proyecto-info flex m-jcsb m-aic">
                            <div class="web-proyecto-cabecera">
                                <h2>Avon</h2>
                                <p class="web-proyecto-tecnologias">WordPress, CSS</p>
                                <p class="web-proyecto-descripcion">Diseño y maquetación de landing page en CMS.</p>
                            </div>
                            <a href="webs/avon.php" data-proyecto aria-label="Ver Avon">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
    
                    <!-- PROYECTO blip -->
                    <article class="web-proyecto" data-entrada="izquierda">

                        <a href="webs/blip.php" class="web-proyecto-imagen"  data-proyecto aria-label="Ver Blip">
                            <img src="imagenes/WEB/caso-blip.png" alt="Blip">
                        </a>

                        <div class="web-proyecto-info flex m-jcsb m-aic">
                            <div class="web-proyecto-cabecera">
                                <h2>Blip</h2>
                                <p class="web-proyecto-tecnologias">WordPress, HTML, CSS, Figma</p>
                                <p class="web-proyecto-descripcion">Diseño y desarrollo de una landing page para la campaña de paid media de Blip.</p>
                            </div>
                            <a href="webs/blip.php" data-proyecto aria-label="Ver Blip">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
    
                    <!-- PROYECTO esue -->
                    <article class="web-proyecto" data-entrada="centro">

                        <a href="webs/esue.php" class="web-proyecto-imagen" data-proyecto  aria-label="Ver Esue">
                            <img src="imagenes/WEB/caso-esue.png" alt="Esue">
                        </a>

                        <div class="web-proyecto-info flex m-jcsb m-aic">
                            <div class="web-proyecto-cabecera">
                                <h2>ESUE</h2>
                                <p class="web-proyecto-tecnologias">React, CSS, TypeScript</p>
                                <p class="web-proyecto-descripcion">Diseño y desarrollo.</p>
                            </div>
                            <a href="webs/esue.php" data-proyecto aria-label="Ver Esue">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
    
                    <!-- PROYECTO gorlomi -->
                    <article class="web-proyecto" data-entrada="derecha">

                        <a href="webs/gorlomi.php" class="web-proyecto-imagen" data-proyecto aria-label="Ver GORLOMI">
                            <img src="imagenes/WEB/caso-gorlomi.png" alt="GORLOMI">
                        </a>

                        <div class="web-proyecto-info flex m-jcsb m-aic">
                            <div class="web-proyecto-cabecera">
                                <h2>Gorlomi</h2>
                                <p class="web-proyecto-tecnologias">React, CSS, TypeScript</p>
                                <p class="web-proyecto-descripcion">Diseño y desarrollo.</p>
                            </div>
                            <a href="webs/gorlomi.php" data-proyecto aria-label="Ver GORLOMI">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
    
                    <!-- PROYECTO fotografía -->
                    <article class="web-proyecto" data-entrada="izquierda">

                        <a href="webs/fotografia.php" class="web-proyecto-imagen" data-proyecto aria-label="Ver FOTOGRAFÍA">
                            <img src="imagenes/web/caso-fotografia.png" alt="FOTOGRAFIA">
                        </a>

                        <div class="web-proyecto-info flex m-jcsb m-aic">
                            <div class="web-proyecto-cabecera">
                                <h2>Fotografía</h2>
                                <p class="web-proyecto-tecnologias">HTML, CSS, JS</p>
                                <p class="web-proyecto-descripcion">Diseño y desarrollo.</p>
                            </div>
                            <a href="webs/fotografia.php" data-proyecto aria-label="Ver FOTOGRAFÍA">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
    
                    <!-- PROYECTO restaurante -->
                    <article class="web-proyecto" data-entrada="derecha">

                        <a href="/webs/restaurante/Index.html" target="_blank" class="web-proyecto-imagen" rel="noopener" aria-label="Ver RESTAURANTE">
                            <img src="imagenes/WEB/caso-restaurante.png" alt="RESTAURANTE">
                        </a>

                        <div class="web-proyecto-info flex m-jcsb m-aic">
                            <div class="web-proyecto-cabecera">
                                <h2>Restaurante</h2>
                                <p class="web-proyecto-tecnologias">HTML, CSS, JS</p>
                                <p class="web-proyecto-descripcion">Diseño y desarrollo.</p>
                            </div>
                            <a href="webs/restaurante.php" data-proyecto aria-label="Ver RESTAURANTE">
                                <i class="fa-solid fa-arrow-right"></i>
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
