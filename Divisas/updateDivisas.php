<?php

// el ../ es para indicar que el archivo está afuera de la carpeta actual
//include( "../menu.php" ); //fijo

//verificar que se reciben los datos desde el formulario
//print_r($_POST); //$_POST es un arreglo

//crear variables para leer los datos enviados del formulario
$txtIDDivisa = $_POST['txtIDDivisa'];
$txtmoneda_origen = $_POST['txtmoneda_origen'];
$txtmoneda_destino = $_POST['txtmoneda_destino'];
$txtvalor_cambio = $_POST['txtvalor_cambio'];
$txtfecha_cambio = $_POST['txtfecha_cambio'];


//crear el insert (query)
//sintaxis - como se escribe
//INSERT INTO moneda_origenTabla (moneda_origenCampo1,moneda_origenCampo2,moneda_origenCampo3,...) 
//                 VALUES (moneda_origenVariable1,moneda_origenVariable2,moneda_origenVariable3,...);

$query = "UPDATE divisas SET moneda_origen = '$txtmoneda_origen',
									moneda_destino = '$txtmoneda_destino',
									valor_cambio = '$txtvalor_cambio',
                                    fecha_cambio = '$txtfecha_cambio'
                           WHERE IDDivisa = '$txtIDDivisa'";

//Establecer la conexión con la base de datos
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar que no existan errores y ejecutar el query/sentencia
if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
{    
    //se insertaron los datos
?>
    <h2>Divisa MODIFICADA :D</h2>
    <a href="http://localhost/blooming/?accion=verDivisas"> Lista Divisas </a>
<?php
}else
{
    ?>
    <h2>Hubo un error T.T </h2>
    <a href="http://localhost/blooming/?accion=verDivisas"> Lista Divisas </a>

    <?php
}

include("../piedepagina.php");
?>