<!-- Popup compartido de las galerías de Gráfico y Marketing -->
<dialog id="galeria-popup" class="galeria-popup" aria-labelledby="galeria-popup-titulo">
    <div class="galeria-popup-contenido">

        <div class="flex m-jcsb m-aic galeria-popup-cabecera">
            <h2 id="galeria-popup-titulo"></h2>
            <button type="button" data-cerrar aria-label="Cerrar popup" autofocus>×</button>
        </div>

        <div class="galeria-popup-visor flex m-jcsb m-aic">
            <button type="button" data-anterior aria-label="Pieza anterior">‹</button>
            <div class="galeria-popup-medio flex m-jcc m-aic"></div>
            <button type="button" data-siguiente aria-label="Pieza siguiente">›</button>
        </div>

        <p class="galeria-popup-texto" hidden></p>
        <a class="galeria-popup-figma" target="_blank" rel="noopener noreferrer" hidden>Ver en Figma ↗</a>

        <div class="galeria-popup-miniaturas flex m-aic" aria-label="Piezas del proyecto"></div>

    </div>
</dialog>
