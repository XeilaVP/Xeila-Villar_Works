
<?php
$esInicio = false;
$idPagina = "freelance-connect";
$titulo = "Freelance Connect | Xeila Villar";

require __DIR__ . "/../includes/head.php";
?>

<main id="pagina-proyecto" class="contenedor">
    <div class="contenido m-columna">
        <article class="proyecto-detalle">

        <header class="proyecto-detalle-cabecera flex m-columna">
        <div class="flex m-jcsb">
            <span>CASO DE ESTUDIO / 01</span>
            <span>ELOGIA MEDIA · PRODUCTO INTERNO</span>
        </div>
        <h1>FREELANCE <em>CONNECT</em></h1>
        <p>
            <span>Diseño &amp; desarrollo de producto</span>
            <span>React</span>
            <span>TypeScript</span>
            <span>Lovable</span>
            <span>Supabase</span>
            <span>PgAdmin</span>
        </p>
        </header>

        <section class="proyecto-detalle-texto flex m-columna m-jcsb m-90">
        <h2>Una herramienta interna 
        desarrollada para centralizar la información 
        de de los colaboradores externos que van en aumento, 
        en la empresa Elogia Media, facilitando su búsqueda, 
        selección y gestión.</h2>
        <p>El proyecto abarca desde el análisis de las necesidades y 
            el diseño de la experiencia de usuario hasta el desarrollo 
            de la plataforma</p>
        </section>

        <section class="proyecto-detalle-imagen flex m-jcsb m-columna t-fila">
        <img src="/imagenes/producto/freelance-connect-mockup.png" class="m-90" alt="">
        </section>

        <section class="proyecto-detalle-texto flex m-columna m-jcsb m-90">
        <h2>01 · Brief</h2>
        <div class="flex m-jcsb t-fila m-columna">
            <div class="column1">
                <h3>Contexto</h3>
                <h4>Cuando un Excel deja de ser suficiente.</h4>
                <p>A medida que aumentaba el número de colaboradores freelance, también lo hacía la 
                    dificultad para gestionar su información.</p>
                <p>Los datos se almacenaban en hojas de Excel utilizadas por diferentes departamentos, 
                    sin una estructura común. Los registros podían estar incompletos, duplicados o 
                    contener información que no estaba disponible para el resto del equipo.</p>
                <p>Localizar a un profesional con una especialidad concreta no siempre era sencillo, 
                    pero el problema iba más allá de encontrar un contacto.</p>
            </div>
            <div class="column2">
                    <h3>El Problema</h3>
                    <h4>Información dispersa y difícil de gestionar</h4>
                    <p>¿Con qué clientes había trabajado? ¿Quién había colaborado con él? 
                        ¿Qué tareas había realizado? ¿Dónde estaban los materiales que había entregado?</p>
                    <p>Responder a estas preguntas suponía buscar información en distintos lugares 
                    o consultar directamente a otros compañeros.</p>
                    <p>El objetivo era dejar de depender de esa información dispersa y hacerla 
                    accesible para todos los equipos implicados.</p>
            </div>
        </div>
        </section>

        <section class="proyecto-detalle-imagen-text flex m-jcsb m-columna t-fila">
        
        <div class="text m-50 t-100">
            <h2>02 · Solución</h2>
            <h3>Del problema al <em>producto</em></h3>
            <p>La primera decisión fue ampliar el alcance del proyecto: no bastaba con sustituir el 
            Excel por un directorio digital.</p>
        <p>La plataforma debía reunir la información necesaria para encontrar, evaluar y trabajar 
                    con un profesional, conservando además el historial de las colaboraciones.</p>
        <p>Para ello, organicé la información en torno a tres elementos principales: profesionales, 
                    especialidades y trabajos realizados.</p>
        <p>Uno de los retos fue definir una estructura suficientemente flexible para adaptarse a 
                    las necesidades de distintos departamentos.</p>
        <p>Un mismo profesional puede trabajar en varias disciplinas, tener diferentes tarifas o 
            colaborar con múltiples clientes. La organización de los datos debía contemplar estas 
            situaciones sin duplicar registros ni complicar la navegación.</p>
        </div>
        </section>

        <section class="proyecto-detalle-imagen-text flex m-jcsb m-columna t-fila">
       <div class="text m-50 t-100">
            <h2>03 · El resultado</h2>
            <h3>Información accesible, cetralizada y conectada.</h3>
            <p>Freelance Connect reúne las herramientas necesarias para gestionar las 
                colaboraciones desde una misma plataforma.
            </p>
            <div class="imagen-interactiva">
                <img src="/imagenes/producto/freelance-connect-mockup-alta-calidad.png"
                     alt="Vista general de Freelance Connect">
    
                <button class="punto-interactivo"
                        style="left: 65%; top: 16%"
                        data-tippy-content="Busca profesionales directamente por su nombre.">
                    1
                </button>
                <button class="punto-interactivo"
                        style="left: 45%; top: 21%"
                        data-tippy-content="Organización por departamentos para localizar profesionales según las necesidades de cada equipo.">
                    2
                </button>
                <button class="punto-interactivo"
                        style="left: 20%; top: 48%"
                        data-tippy-content="Filtros combinables por valoración, estado, modalidad de tarifa y rango de precios.">
                    3
                </button>
                <button class="punto-interactivo"
                        style="left: 50%; top: 38%"
                        data-tippy-content="Filtrado por especialidades para encontrar las competencias concretas que requiere cada proyecto.">
                    4
                </button>
                <button class="punto-interactivo"
                        style="left: 79%; top: 47%"
                        data-tippy-content="Acceso rápido a los profesionales guardados como favoritos.">
                    5
                </button>
                <button class="punto-interactivo"
                        style="left: 50%; top: 65%"
                        data-tippy-content="Tarjetas con información relevante para comparar profesionales sin abrir sus fichas.">
                    6
                </button>
                <button class="punto-interactivo"
                        style="left: 85%; top: 16%"
                        data-tippy-content="Administración de usuarios, roles y departamentos de la plataforma.">
                    7
                </button>
            </div>
            <ul class="flex m-jcsb m-wrap m-aic">
                <li><h4>Búsqueda y selección</h4>
                    <p>Un directorio con filtros permite localizar profesionales por nombre, 
                        especialidad, departamento y otros criterios, consultar sus perfiles 
                        y comparar opciones antes de seleccionar a un colaborador.</p>
                </li>
                <li><h4>Perfiles profesionales</h4>
                    <p>Cada ficha reúne información de contacto, especialidades, tarifas, 
                        documentación y valoraciones internas. 
                        También permite guardar profesionales 
                        favoritos y compartir su información con otros compañeros.</p>
                </li>
                <li><h4>Tarifas y presupuestos</h4>
                    <p>La plataforma contempla distintas modalidades de contratación: 
                        precios por hora, mes, palabra, unidad o paquete.
                        Incluye una calculadora para elaborar presupuestos a partir de las 
                        tarifas registradas, sin necesidad de realizar los cálculos por separado.</p>
                </li>
                <li><h4>Historial de colaboraciones</h4>
                    <p>Los clientes, tareas y materiales se vinculan a cada profesional 
                        para conservar un registro de sus trabajos anteriores.</p>
                    <p>Los materiales pueden incorporarse mediante enlaces o 
                        seleccionarse desde Google Drive, evitando duplicar archivos.</p>
                </li>
                <li><h4>Valoraciones y conocimiento compartido</h4>
                    <p>Los equipos pueden registrar puntuaciones, comentarios 
                        y feedback sobre sus experiencias con cada colaborador, 
                        facilitando futuras decisiones de contratación.</p>
                </li>
            </ul>
        </div>
        </section>
                        
        <section class="proyecto-detalle-texto proyecto-detalle-tarjetas flex m-columna m-jcsb m-90">
        <h2>04 · Desarrollo y pruebas</h2>
        <h3>Construir, probar y ajustar.</h3>
        <div class="flex m-jcsb m-columna t-fila">
            <div>
                <div class="proyecto-detalle-imagen">
                    <img src="/imagenes/producto/freelanceConnect_bd.png" class="m-100" alt="Vista de desarrollo y datos de Freelance Connect">
                </div>
                <div class="text">
                    <h4>Desarrollo y datos</h4>
                    <p>Para agilizar el desarrollo de Freelance Connect utilicé Lovable como herramienta de programación asistida por IA, 
                        trabajando con React y TypeScript.
                        Sin embargo, al tratarse de una plataforma en constante evolución, 
                        decidí utilizar un proyecto independiente de Supabase 
                        para mantener el control directo sobre la base de datos 
                        y su mantenimiento, sin depender del entorno de desarrollo de Lovable.
                        Mediante pgAdmin gestioné la estructura PostgreSQL y las
                         relaciones entre profesionales, especialidades, tarifas y 
                         trabajos realizados, definiendo un modelo de datos flexible 
                         que pudiera adaptarse a nuevas funcionalidades.
                        Este proceso también implicó revisar y unificar la información 
                        procedente de los Excel originales, identificando duplicidades y 
                        reorganizando registros antes de incorporarlos a la plataforma.</p>
                </div>
            </div>
        <!-- TARJETA 02 · TESTEO -->
        <div>
            <div class="proyecto-detalle-imagen carrusel">
                <div class="carrusel-pista">
                    <img src="/imagenes/producto/freelance_pannel.png" alt="Introducción del test">
                    <img src="/imagenes/producto/test1.png" alt="Configuración del test">
                    <img src="/imagenes/producto/test2.png" alt="Configuración del test">
                    <img src="/imagenes/producto/test3.png" alt="Creación de preguntas">
                    <img src="/imagenes/producto/test_prueba.png" alt="Realización del test">
                    <img src="/imagenes/producto/test_resultados.png" alt="Resultados del test">
                </div>
                <div class="carrusel-controles">
                    <button type="button" class="carrusel-btn" data-dir="-1" aria-label="Anterior">
                        &#8592;
                    </button>
                    <button type="button" class="carrusel-btn" data-dir="1" aria-label="Siguiente">
                        &#8594;
                    </button>
                </div>
            </div>
             <div class="text">
            <h4>Herramienta de testeo integrada</h4>

            <p>Para evaluar la usabilidad y detectar problemas durante el desarrollo, 
                creé un módulo de testeo integrado en la propia aplicación, 
                que permite realizar pruebas sin interrumpir la navegación.</p>

            <p>La herramienta permite configurar tareas guiadas, preguntas y 
                distintos tipos de respuesta. Durante la prueba, 
                los participantes interactúan con la plataforma mientras 
                registran sus dificultades y observaciones.</p>

            <p>El sistema recoge las respuestas, el tiempo empleado y los comentarios de cada participante, 
                facilitando el análisis de los flujos y la identificación de mejoras.</p>

            <p>Además, desarrollé el módulo como un componente independiente, 
                pensado para poder reutilizarlo en otros proyectos.</p>
        </div>
        </div>
        <!-- TARJETA 03 · FEEDBACK -->
        <div>
            <div class="proyecto-detalle-imagen">
                <img src="/imagenes/producto/feedback-product.png"
                     class="m-100"
                     alt="Vista de feedback y gestión de incidencias">
            </div>

            <div class="text">
                <h4>Feedback y gestión de incidencias</h4>

                <p>Incorporé un sistema interno para que los usuarios puedan comunicar
                errores, incidencias o sugerencias directamente desde la aplicación.</p>

                <p>Cada comunicación queda registrada como un ticket que los
                administradores pueden consultar y gestionar, cambiando su estado
                entre pendiente y resuelto.</p>

                <p>Este sistema permite recoger problemas detectados durante el uso
                y mantener un seguimiento básico de su resolución,
                sin depender de herramientas externas.</p>
            </div>
        </div>
        </section>

        <section class="proyecto-detalle-imagen-text proyecto-detalle-oscuro flex m-jcsb m-columna t-fila">
        <img src="/imagenes/producto/freelance-connect-mockup.png" class="m-100 t-50" alt="">
        <div class="text m-50 t-100">
            <h2>05 · Evolución</h2>
            <h3>Conectar herramientas.</h3>
            <p>Una de las siguientes líneas de desarrollo es la integración con ClickUp, 
            la herramienta utilizada para gestionar las tareas y proyectos.</p>
        <p>El objetivo no es reproducir sus funcionalidades, sino aprovechar la 
                    información ya existente para vincular profesionales, clientes 
                    y tareas con Freelance Connect.</p>
        <p>Se ha definido un sistema para detectar colaboraciones, evitar registros 
                    duplicados y conservar su historial, manteniendo el control sobre qué 
                    información se incorpora.</p>
        <p>De esta forma, ClickUp continúa gestionando el trabajo mientras
            Freelance Connect conserva el conocimiento sobre las tareas asignadas
            a qué colaborador interno, en qué fecha y todos los comentarios 
            e interacciones en dicho proyecto o tarea.</p>
        </div>
        </section>
        <section class="proyecto-detalle-texto flex m-columna m-jcsb m-90">
        <h2>Freelance Connect ha evolucionado de un directorio de contactos 
            a una herramienta interna que relaciona profesionales, especialidades, 
            tarifas, clientes y trabajos realizados.</h2>
        <p>Este proyecto que me ha permitido trabajar en las distintas fases
            del desarrollo de producto: identificar necesidades, 
            organizar información compleja, diseñar una experiencia 
            de usuario y convertirla en una aplicación funcional.
        </p>
        </section>
        </article>
    </div>
</main>

<?php
require __DIR__ . "/../includes/footer.php";
?>

<script>
document.addEventListener("DOMContentLoaded", () => {
    if (typeof window.tippy === "function") {
        tippy(".punto-interactivo", {
            placement: "top",
            trigger: "mouseenter focus click",
            maxWidth: 280
        });
    }
});
</script>

</body>
</html>