<?php

// el ../ es para indicar que el archivo está afuera de la carpeta actual
include( "../menu.php" ); //fijo

//verificar que se reciben los datos desde el formulario
print_r($_POST); //$_POST es un arreglo

//crear variables para leer los datos enviados del formulario
$txtIDPuesto = $_POST['txtIDPuesto'];
$txtnombre = $_POST['txtnombre'];
$txtsalario = $_POST['txtsalario'];
$txthoras_laborales = $_POST['txthoras_laborales'];

//crear el insert (query)
//sintaxis - como se escribe
//INSERT INTO nombreTabla (nombreCampo1,nombreCampo2,nombreCampo3,...) 
//                 VALUES (nombreVariable1,nombreVariable2,nombreVariable3,...);

$query = "UPDATE puestos SET nombre = '$txtnombre',
									salario = '$txtsalario',
									horas_laborales = '$txthoras_laborales'
                           WHERE IDPuesto = '$txtIDPuesto'";

//Establecer la conexión con la base de datos
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar que no existan errores y ejecutar el query/sentencia
if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
{    
    //se insertaron los datos
?>
    <h2>Puesto MODIFICADO :D</h2>
    <a href="http://localhost/blooming/?accion=verPuestos"> Lista Puestos </a>
<?php
}else
{
    ?>
    <h2>Hubo un error T.T </h2>
    <a href="http://localhost/blooming/?accion=verPuestos"> Lista Puestos </a>

    <?php
}

include("../piePagina.php");
?>