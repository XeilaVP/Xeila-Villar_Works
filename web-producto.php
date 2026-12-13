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
                <article class="producto-proyecto" data-aos="fade-up" data-aos-duration="1800" data-aos-easing="ease-out-cubic" data-aos-offset="50" data-aos-once="false">

                    <div class="producto-proyecto-cabecera flex m-jcsb m-aic">
                        <h2>FREELANCE CONNECT</h2>
                        <span>Elogia Media</span>
                    </div>

                    <a href="productos/freelanceConnect.php" class="producto-proyecto-imagen" aria-label="Ver Freelance Connect">
                        <img src="imagenes/producto/freelance-connect/freelance-connect-mockup.png" alt="Freelance Connect">
                    </a>

                    <div class="producto-proyecto-info">

                        <div class="producto-proyecto-etiquetas flex m-jcsb m-aic">
                            <p>
                                <b class="accent-orange">PRODUCTO</b>
                                · DISEÑO · DESARROLLO VIBE-CODING
                            </p>
                            <a href="productos/freelanceConnect.php" aria-label="Ver Freelance Connect">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                        <p class="producto-proyecto-descripcion">
                            Diseño y desarrollo de una plataforma operativa
                            para la centralización de los contactos de
                            freelance que trabajan con la empresa ...
                        </p>

                        <p class="producto-proyecto-tecnologias">
                            Lovable / React / CSS / Typescript
                        </p>

                    </div>
                </article>

                <!-- PROYECTO EXOBRAIN
                <article class="producto-proyecto t-40">

                    <div class="producto-proyecto-cabecera flex m-jcsb m-aic">
                        <h2>EXOBRAIN</h2>
                        <span>Proyecto personal</span>
                    </div>
                    <a href="productos/exobrain.php" class="producto-proyecto-imagen" aria-label="Ver Exobrain">
                        <img src="imagenes/producto/exobrain.png" alt="Exobrain">
                    </a>

                    <div class="producto-proyecto-info">

                        <div class="producto-proyecto-etiquetas flex m-jcsb m-aic">
                            <p>
                                <b class="accent-blue">PRODUCTO</b>
                                · DISEÑO · DESARROLLO
                            </p>
                            <a href="productos/exobrain.php" data-proyecto aria-label="Ver Exobrain">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                        <p class="producto-proyecto-descripcion">
                            Lorem ipsum
                        </p>

                        <p class="producto-proyecto-tecnologias">
                            HTML / CSS / JS
                        </p>

                    </div>
                </article>
                -->

                <!-- PROYECTO REPORT
                <article class="producto-proyecto t-40">

                    <div class="producto-proyecto-cabecera flex m-jcsb m-aic">
                        <h2>CUSTOM REPORT</h2>
                        <span>Proyecto personal</span>
                    </div>

                    <a href="productos/customReport.php" class="producto-proyecto-imagen" data-proyecto aria-label="Ver Custom Report">
                        <img src="imagenes/producto/repo-edit.png" alt="Custom Report">
                    </a>

                    <div class="producto-proyecto-info">

                        <div class="producto-proyecto-etiquetas flex m-jcsb m-aic">
                            <p>
                                <b class="accent-orange">PRODUCTO</b>
                                · DISEÑO · DESARROLLO VIBE-CODING
                            </p>
                            <a href="productos/customReport.php" data-proyecto aria-label="Ver Custom Report">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                        <p class="producto-proyecto-descripcion">
                            Lorem ipsum
                        </p>

                        <p class="producto-proyecto-tecnologias">
                            Lovable / React / CSS / Typescript
                        </p>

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
                    <article class="web-proyecto" data-aos="fade-up-right" data-aos-duration="1800" data-aos-easing="ease-out-cubic" data-aos-offset="50" data-aos-once="false">
    
                        <div class="web-proyecto-cabecera flex m-jcsb m-aic">
                            <h2>KRAZ</h2>
                            <span>Viko Group</span>
                        </div>
    
                        <a href="webs/kraz.php" class="web-proyecto-imagen" data-proyecto aria-label="Ver Kraz">
                            <img src="imagenes/WEB/KRAZ/mockup-kraz.png" alt="Kraz">
                        </a>
    
                        <div class="web-proyecto-info">
    
                            <div class="web-proyecto-etiquetas flex m-jcsb m-aic">
                                <p>
                                    <b class="accent-blue">PRODUCTO</b>
                                    · DISEÑO · DESARROLLO
                                </p>
                                <a href="webs/kraz.php" data-proyecto aria-label="Ver Kraz">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
    
                            <p class="web-proyecto-descripcion">
                                Lorem ipsum
                            </p>
    
                            <p class="web-proyecto-tecnologias">
                                React / CSS / Typescript
                            </p>
    
                        </div>
                    </article>
    
                    <!-- PROYECTO AVON -->
                    <article class="web-proyecto" data-aos="fade-up-left" data-aos-duration="1800" data-aos-easing="ease-out-cubic" data-aos-offset="50" data-aos-once="false">
    
                        <div class="web-proyecto-cabecera flex m-jcsb m-aic">
                            <h2>AVON</h2>
                            <span>Elogia Media</span>
                        </div>
    
                        <a href="webs/avon.php" class="web-proyecto-imagen" data-proyecto aria-label="Ver Avon">
                            <img src="imagenes/WEB/AVON/avon.png" alt="Avon">
                        </a>
    
                        <div class="web-proyecto-info">
    
                            <div class="web-proyecto-etiquetas flex m-jcsb m-aic">
                                <p>
                                    <b class="accent-blue">LANDING PAGE</b>
                                    · DISEÑO · MAQUETACIÓN CMS
                                </p>
                                <a href="webs/avon.php" data-proyecto aria-label="Ver Avon">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
    
                            <p class="web-proyecto-descripcion">
                                Lorem ipsum
                            </p>
    
                            <p class="web-proyecto-tecnologias">
                                Wordpress / CSS
                            </p>
    
                        </div>
                    </article>
    
                    <!-- PROYECTO blip -->
                    <article class="web-proyecto" data-aos="fade-up-right" data-aos-duration="1800" data-aos-easing="ease-out-cubic" data-aos-offset="50" data-aos-once="false">
    
                        <div class="web-proyecto-cabecera flex m-jcsb m-aic">
                            <h2>BLIP</h2>
                            <span>Elogia Media</span>
                        </div>
    
                        <a href="webs/blip.php" class="web-proyecto-imagen"  data-proyecto aria-label="Ver Blip">
                            <img src="imagenes/WEB/BLIP/blip-mockup.png" alt="Blip">
                        </a>
    
                        <div class="web-proyecto-info">
    
                            <div class="web-proyecto-etiquetas flex m-jcsb m-aic">
                                <p>
                                    <b class="accent-blue">LANDING PAGE</b>
                                    · DISEÑO · MAQUETACIÓN
                                </p>
                                <a href="webs/blip.php" data-proyecto aria-label="Ver Blip">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
    
                            <p class="web-proyecto-descripcion">
                                Diseño y desarrollo de una landing page para 
                                la campaña de paid media de Blip.</br>
                                <a href="https://digital.blip.ai/es/blip-meta-conversations-for-business/" target="_blank" rel="noopener noreferrer">Blip & Meta: Conversations for business</a>
                            </p>
    
                            <p class="web-proyecto-tecnologias">
                                Wordpress / HTML / CSS / Figma
                            </p>
    
                        </div>
                    </article>
    
                    <!-- PROYECTO esue -->
                    <article class="web-proyecto" data-aos="fade-up" data-aos-duration="1800" data-aos-easing="ease-out-cubic" data-aos-offset="50" data-aos-once="false">
    
                        <div class="web-proyecto-cabecera flex m-jcsb m-aic">
                            <h2>ESUE</h2>
                            <span>Viko Group</span>
                        </div>
    
                        <a href="webs/esue.php" class="web-proyecto-imagen" data-proyecto  aria-label="Ver Esue">
                            <img src="imagenes/WEB/ESUE_EBS/esue-mockup.png" alt="Esue">
                        </a>
    
                        <div class="web-proyecto-info">
    
                            <div class="web-proyecto-etiquetas flex m-jcsb m-aic">
                                <p>
                                    <b class="accent-blue">PRODUCTO</b>
                                    · DISEÑO · DESARROLLO
                                </p>
                                <a href="webs/esue.php" data-proyecto aria-label="Ver Esue">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
    
                            <p class="web-proyecto-descripcion">
                                Lorem ipsum
                            </p>
    
                            <p class="web-proyecto-tecnologias">
                                React / CSS / Typescript
                            </p>
    
                        </div>
                    </article>
    
                    <!-- PROYECTO gorlomi -->
                    <article class="web-proyecto" data-aos="fade-up-left" data-aos-duration="1800" data-aos-easing="ease-out-cubic" data-aos-offset="50" data-aos-once="false">
    
                        <div class="web-proyecto-cabecera flex m-jcsb m-aic">
                            <h2>GORLOMI</h2>
                            <span>Freelance</span>
                        </div>
    
                        <a href="webs/gorlomi.php" class="web-proyecto-imagen" data-proyecto aria-label="Ver GORLOMI">
                            <img src="imagenes/WEB/GORLOMI/gorlomi-home.png" alt="GORLOMI">
                        </a>
    
                        <div class="web-proyecto-info">
    
                            <div class="web-proyecto-etiquetas flex m-jcsb m-aic">
                                <p>
                                    <b class="accent-blue">PRODUCTO</b>
                                    · DISEÑO · DESARROLLO
                                </p>
                                <a href="webs/gorlomi.php" data-proyecto aria-label="Ver GORLOMI">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
    
                            <p class="web-proyecto-descripcion">
                                Lorem ipsum
                            </p>
    
                            <p class="web-proyecto-tecnologias">
                                React / CSS / Typescript
                            </p>
    
                        </div>
                    </article>
    
                    <!-- PROYECTO fotografía -->
                    <article class="web-proyecto" data-aos="fade-up-right" data-aos-duration="1800" data-aos-easing="ease-out-cubic" data-aos-offset="50" data-aos-once="false">
    
                        <div class="web-proyecto-cabecera flex m-jcsb m-aic">
                            <h2>FOTOGRAFIA</h2>
                            <span>Freelance</span>
                        </div>
    
                        <a href="webs/fotografia.php" class="web-proyecto-imagen" data-proyecto aria-label="Ver FOTOGRAFÍA">
                            <img src="imagenes/WEB/FOTOGRAFIA/fotografia-mockup.png" alt="FOTOGRAFIA">
                        </a>
    
                        <div class="web-proyecto-info">
    
                            <div class="web-proyecto-etiquetas flex m-jcsb m-aic">
                                <p>
                                    <b class="accent-blue">PRODUCTO</b>
                                    · DISEÑO · DESARROLLO
                                </p>
                                <a href="webs/fotografia.php" data-proyecto aria-label="Ver FOTOGRAFÍA">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
    
                            <p class="web-proyecto-descripcion">
                                Lorem ipsum
                            </p>
    
                            <p class="web-proyecto-tecnologias">
                                React / CSS / Typescript
                            </p>
    
                        </div>
                    </article>
    
                    <!-- PROYECTO restaurante -->
                    <article class="web-proyecto" data-aos="fade-up-left" data-aos-duration="1800" data-aos-easing="ease-out-cubic" data-aos-offset="50" data-aos-once="false">
    
                        <div class="web-proyecto-cabecera flex m-jcsb m-aic">
                            <h2>RESTAURANTE</h2>
                            <span>Freelance</span>
                        </div>
    
                        <a href="webs/restaurante.php" class="web-proyecto-imagen" data-proyecto aria-label="Ver RESTAURANTE">
                            <img src="imagenes/WEB/RESTAURANTE/restaurante-mockup.png" alt="RESTAURANTE">
                        </a>
    
                        <div class="web-proyecto-info">
    
                            <div class="web-proyecto-etiquetas flex m-jcsb m-aic">
                                <p>
                                    <b class="accent-blue">PRODUCTO</b>
                                    · DISEÑO · DESARROLLO
                                </p>
                                <a href="webs/restaurante.php" data-proyecto aria-label="Ver RESTAURANTE">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
    
                            <p class="web-proyecto-descripcion">
                                Lorem ipsum
                            </p>
    
                            <p class="web-proyecto-tecnologias">
                                React / CSS / Typescript
                            </p>
    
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
                <button type="button" class="modal-cerrar" aria-label="Volver a proyectos">Volver</button>
            </div>
            <div class="modal-contenido"></div>
        </div>
    </dialog>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>

<?php
require __DIR__ . "/includes/footer.php";
?>

<script src="js/proyectos-modal.js"></script>

</body>
</html>
