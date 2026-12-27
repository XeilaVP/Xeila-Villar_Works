<!-- CABECERA COMÚN DE LAS GALERÍAS -->
<section class="producto-cabecera">

    <div class="producto-superior flex m-jcsb">
        <span><?= htmlspecialchars($cabeceraGaleria["superior"], ENT_QUOTES, "UTF-8") ?></span>
    </div>

    <div class="producto-presentacion flex m-jcsb">

        <h1 class="m-100 t-45"><?= implode("<br>", array_map("htmlspecialchars", $cabeceraGaleria["titulo"])) ?></h1>

        <p class="m-100 t-50">
            <?= htmlspecialchars($cabeceraGaleria["descripcion"], ENT_QUOTES, "UTF-8") ?>
        </p>

    </div>

    <div class="producto-categorias flex m-jcsb m-aic">

        <div class="producto-categorias-lista flex m-aic">
            <?php foreach ($cabeceraGaleria["categorias"] as $i => $categoria): ?>
                <?php if ($i > 0): ?><span>—</span><?php endif; ?>
                <span><?= htmlspecialchars($categoria, ENT_QUOTES, "UTF-8") ?></span>
            <?php endforeach; ?>
        </div>

        <a href="<?= htmlspecialchars($cabeceraGaleria["proyectos"], ENT_QUOTES, "UTF-8") ?>" class="producto-bajar">
            <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
            PROYECTOS
        </a>
    </div>

</section>
