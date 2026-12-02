<?php

// el ../ es para indicar que el archivo está afuera de la carpeta actual
//include( "../menu.php" ); //fijo

//verificar que se reciben los datos desde el formulario
//print_r($_POST); //$_POST es un arreglo

//crear variables para leer los datos enviados del formulario
$txtIDValoracion = $_POST['txtIDValoracion'];
$txtcalificacion = $_POST['txtcalificacion'];

//crear el insert (query)
//sintaxis - como se escribe
//INSERT INTO nombreTabla (nombreCampo1,nombreCampo2,nombreCampo3,...) 
//                 VALUES (nombreVariable1,nombreVariable2,nombreVariable3,...);

$query = "UPDATE Valoraciones SET calificacion = '$txtcalificacion'
									
                           WHERE IDValoracion = '$txtIDValoracion'";

//Establecer la conexión con la base de datos
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar que no existan errores y ejecutar el query/sentencia
if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
{    
    //se insertaron los datos
?>
    <h2>Valoracion MODIFICADA :D</h2>
    <a href="http://localhost/blooming/?accion=verValoraciones"> Lista Valoraciones </a>
<?php
}else
{
    ?>
    <h2>Hubo un error T.T </h2>
    <a href="http://localhost/blooming/?accion=verValoraciones"> Lista Valoraciones </a>

    <?php
}

include("../piedepagina.php");
?>