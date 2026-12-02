<?php

// el ../ es para indicar que el archivo está afuera de la carpeta actual
//include( "../menu.php" ); //fijo

//verificar que se reciben los datos desde el formulario
//print_r($_POST); //$_POST es un arreglo

//crear variables para leer los datos enviados del formulario
$txtIDEnvoltorio = $_POST['txtIDEnvoltorio'];
$txtcolor = $_POST['txtcolor'];
$txtmaterial = $_POST['txtmaterial'];
$txtdescripcion = $_POST['txtdescripcion'];

//crear el insert (query)
//sintaxis - como se escribe
//INSERT INTO materialTabla (materialCampo1,materialCampo2,materialCampo3,...) 
//                 VALUES (materialVariable1,materialVariable2,materialVariable3,...);

$query = "UPDATE envoltorios SET color = '$txtcolor',
									material = '$txtmaterial',
									descripcion = '$txtdescripcion'
                           WHERE IDEnvoltorio = '$txtIDEnvoltorio'";

//Establecer la conexión con la base de datos
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar que no existan errores y ejecutar el query/sentencia
if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
{    
    //se insertaron los datos
?>
    <h2>Envoltorio MODIFICADO :D</h2>
    <a href="http://localhost/blooming/?accion=verEnvoltorios"> Lista Envoltorios </a>
<?php
}else
{
    ?>
    <h2>Hubo un error T.T </h2>
    <a href="http://localhost/blooming/?accion=verEnvoltorios"> Lista Envoltorios </a>

    <?php
}

include("../piedepagina.php");
?>