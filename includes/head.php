<?php
// Configuración de la página
$esInicio = $esInicio ?? false;
$titulo = $titulo ?? "Portfolio | Xeila Villar";
$idPagina = $idPagina ?? ($esInicio ? "inicio" : "web");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- TÍTULO DINÁMICO -->
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- ESTILOS -->
    <link rel="stylesheet" href="/css/reset.css">
    <link rel="stylesheet" href="/css/estructura.css">
    <link rel="stylesheet" href="/css/all.min.css">
    <link rel="stylesheet" href="/css/estilos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/photoswipe@5.4.4/dist/photoswipe.css">
    <link rel="stylesheet" href="/css/lightbox.css">
    <link rel="stylesheet" href="https://unpkg.com/tippy.js@6/dist/tippy.css">

    <!-- GOOGLE ICONS -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=east">

    <!-- TIPOGRAFÍAS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Noto+Serif+Display:ital,wght@0,100..900;1,100..900&display=swap"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700;800;900&display=swap"
          rel="stylesheet">

    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@1,2&amp;display=swap"
          rel="stylesheet">

    <!-- JAVASCRIPT -->
    <script src="/js/jquery-3.6.1.min.js"></script>
    <script src="/js/jquery.nav.js"></script>

    <!-- ANIMACIONES -->
    <link rel="stylesheet" href="/css/aos.css">
    <script src="/js/aos.js"></script>

</head>

<body id="<?= htmlspecialchars($idPagina, ENT_QUOTES, 'UTF-8') ?>"
      <?= $esInicio ? '' : 'class="seccion-pags"' ?>>

      <section class="viewport">
<div id="scroll-container" class="scroll-container">
<div class="content">

    <!-- BOTÓN VOLVER ARRIBA -->
    <div class="cta">
        <div id="btn-to-top" class="flex m-jcc m-aic">
            <a href="#<?= $idPagina ?>">
                <i class="fa-solid fa-chevron-up"></i>
            </a>
        </div>
    </div>

    <!-- HEADER / MENÚ -->
    <header class="contenedor <?= $esInicio ? '' : 'menu-header' ?> m-jcc">

        <div id="hero" class="contenido m-100 t-90 m-jcc m-aic m-columna">

            <!-- MENÚ SUPERIOR -->
            <div id="menu-top" class="flex m-jcsb m-aic">
                <a href="/web-producto.php">Producto</a>
                <a href="/marketing.php">Marketing</a>
            </div>

            <div class="title-pag flex m-jcc m-aic m-columna m-90 p-100">

                <?php if ($esInicio): ?>

                    <!-- HERO EXCLUSIVO DE LA HOME -->
                    <img id="logo-hero"
                         src="/imagenes/logo.png"
                         alt="logotipo-xeila-villar"
                         data-aos="fade-right"
                         data-aos-offset="50"
                         data-aos-delay="50"
                         data-aos-duration="800"
                         data-aos-easing="ease-in-out"
                         data-aos-mirror="true">

                    <div class="flex color-dark m-aic m-jcc m-100 mb-15"
                         data-aos="fade-left"
                         data-aos-offset="50"
                         data-aos-delay="50"
                         data-aos-duration="800"
                         data-aos-easing="ease-in-out"
                         data-aos-mirror="true">

                        <h1>Design &amp; &lt;Code&gt;</h1>

                    </div>

                <?php endif; ?>

                <!-- BOTÓN CENTRAL -->
                <div class="menu-button color-dark">

                    <a href="<?= $esInicio ? '#inicio' : '/index.php' ?>"
                       class="menu-logo"
                       aria-label="Volver al inicio">
                        <strong>XEILA</strong>VILLAR
                    </a>

                    <div class="abrir-menu cursor-pointer">
                        <i class="fa-solid fa-chevron-left"></i>
                        <i class="fa-solid fa-chevron-left"></i>
                        MENÚ
                        <i class="fa-solid fa-chevron-right"></i>
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>

                    <div class="cerrar-menu cursor-pointer">
                        <i class="fa-solid fa-chevron-right"></i>
                        <i class="fa-solid fa-chevron-right"></i>
                        MENÚ
                        <i class="fa-solid fa-chevron-left"></i>
                        <i class="fa-solid fa-chevron-left"></i>
                    </div>

                </div>

            </div>

            <!-- MENÚ INFERIOR -->
            <div id="menu-bottom" class="flex m-jcsb m-aic cursor-pointer">
                <a href="/web-producto.php#web">Web &amp; UX/UI</a>
                <a href="/grafico.php">Diseño gráfico</a>
            </div>

        </div>

    </header>