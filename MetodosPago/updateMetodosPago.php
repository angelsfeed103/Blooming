<?php

// el ../ es para indicar que el archivo está afuera de la carpeta actual
//include( "../menu.php" ); //fijo

//verificar que se reciben los datos desde el formulario
//print_r($_POST); //$_POST es un arreglo

//crear variables para leer los datos enviados del formulario
$txtIDMetodo_pago = $_POST['txtIDMetodo_pago'];
$txtnombre = $_POST['txtnombre'];
$txtestado = $_POST['txtestado'];


//crear el insert (query)
//sintaxis - como se escribe
//INSERT INTO nombreTabla (nombreCampo1,nombreCampo2,nombreCampo3,...) 
//                 VALUES (nombreVariable1,nombreVariable2,nombreVariable3,...);

$query = "UPDATE metodos_pago SET nombre = '$txtnombre',
									estado = '$txtestado',
								
                           WHERE IDMetodo_pago = '$txtIDMetodo_pago'";

//Establecer la conexión con la base de datos
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar que no existan errores y ejecutar el query/sentencia
if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
{    
    //se insertaron los datos
?>
    <h2>Metodo de Pago MODIFICADO :D</h2>
    <a href="http://localhost/blooming/?accion=verMetodosPago"> Lista MetodosPago </a>
<?php
}else
{
    ?>
    <h2>Hubo un error T.T </h2>
    <a href="http://localhost/blooming/?accion=verMetodosPago"> Lista MetodosPago </a>

    <?php
}

include("../piedepagina.php");
?>