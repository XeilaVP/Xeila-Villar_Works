<!-- SEPARADOR DE CATEGORÍA -->
<div class="web-categorias flex m-aic">
    <h2 class="web-categorias-lista flex m-aic">
        <?php foreach ($categoriasSeccion as $i => $categoria): ?>
            <?php if ($i > 0): ?><span>—</span><?php endif; ?>
            <span><?= htmlspecialchars($categoria, ENT_QUOTES, "UTF-8") ?></span>
        <?php endforeach; ?>
    </h2>
</div>
