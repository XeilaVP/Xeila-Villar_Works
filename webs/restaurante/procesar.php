    <?php
$nombre = $_GET['name'];
$email = $_GET['email'];
$tel = $_GET['phone'];
$subjet = $_GET['subjet'];
$mensaje = $_GET['message'];
$cantidad = $_GET['cantidad'];
$gen = $_GET['genero'];
$opciones = $_GET['opciones'];

echo "Nombre:$nombre <br> 
Correo:$email <br> 
Teléfono:$tel <br> 
Subjet:$subjet <br> 
Mensaje:$mensaje <br>
Cantidad:$cantidad <br>
Opciones:$opciones <br> 
Genero:$gen <br>";

?>