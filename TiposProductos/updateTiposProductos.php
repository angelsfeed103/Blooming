<?php

// el ../ es para indicar que el archivo está afuera de la carpeta actual
//include( "../menu.php" ); //fijo

//verificar que se reciben los datos desde el formulario
//print_r($_POST); //$_POST es un arreglo

//crear variables para leer los datos enviados del formulario
$txtIDTipoProducto = $_POST['txtIDTipoProducto'];
$txtnombre = $_POST['txtnombre'];

//crear el insert (query)
//sintaxis - como se escribe
//INSERT INTO nombreTabla (nombreCampo1,nombreCampo2,nombreCampo3,...) 
//                 VALUES (nombreVariable1,nombreVariable2,nombreVariable3,...);

$query = "UPDATE tipos_productos SET nombre = '$txtnombre'
									
                           WHERE IDTipoProducto = '$txtIDTipoProducto'";

//Establecer la conexión con la base de datos
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar que no existan errores y ejecutar el query/sentencia
if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
{    
    //se insertaron los datos
?>
    <h2>Tipo de Producto MODIFICADO :D</h2>
    <a href="http://localhost/blooming/?accion=verTiposProductos"> Lista Tipos de Productos </a>
<?php
}else
{
    ?>
    <h2>Hubo un error T.T </h2>
    <a href="http://localhost/blooming/?accion=verTiposProductos"> Lista Tipos de Productos </a>

    <?php
}

include("../piedepagina.php");
?>