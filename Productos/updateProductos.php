<?php

// el ../ es para indicar que el archivo está afuera de la carpeta actual
//include( "../menu.php" ); //fijo

//verificar que se reciben los datos desde el formulario
//print_r($_POST); //$_POST es un arreglo

//crear variables para leer los datos enviados del formulario
$txtIDProducto = $_POST['txtIDProducto'];
$txtnombre = $_POST['txtnombre'];
$txtprecio_unitario = $_POST['txtprecio_unitario'];


//crear el insert (query)
//sintaxis - como se escribe
//INSERT INTO precio_unitarioTabla (precio_unitarioCampo1,precio_unitarioCampo2,precio_unitarioCampo3,...) 
//                 VALUES (precio_unitarioVariable1,precio_unitarioVariable2,precio_unitarioVariable3,...);

$query = "UPDATE productos SET nombre = '$txtnombre',
									precio_unitario = '$txtprecio_unitario'
									
                           WHERE IDProducto = '$txtIDProducto'";

//Establecer la conexión con la base de datos
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar que no existan errores y ejecutar el query/sentencia
if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
{    
    //se insertaron los datos
?>
    <h2>Producto MODIFICADO :D</h2>
    <a href="http://localhost/blooming/?accion=verProductos"> Lista Productos </a>
<?php
}else
{
    ?>
    <h2>Hubo un error T.T </h2>
    <a href="http://localhost/blooming/?accion=verProductos"> Lista Productos </a>

    <?php
}

include("../piedepagina.php");
?>