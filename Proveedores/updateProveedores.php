<?php

// el ../ es para indicar que el archivo está afuera de la carpeta actual
//include( "../menu.php" ); //fijo

//verificar que se reciben los datos desde el formulario
//print_r($_POST); //$_POST es un arreglo

//crear variables para leer los datos enviados del formulario
$txtIDProveedor = $_POST['txtIDProveedor'];
$txtnombre = $_POST['txtnombre'];
$txttelefono = $_POST['txttelefono'];
$txtcorreo = $_POST['txtcorreo'];

//crear el insert (query)
//sintaxis - como se escribe
//INSERT INTO telefonoTabla (telefonoCampo1,telefonoCampo2,telefonoCampo3,...) 
//                 VALUES (telefonoVariable1,telefonoVariable2,telefonoVariable3,...);

$query = "UPDATE proveedores SET nombre = '$txtnombre',
									telefono = '$txttelefono',
									correo = '$txtcorreo'
                           WHERE IDProveedor = '$txtIDProveedor'";

//Establecer la conexión con la base de datos
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar que no existan errores y ejecutar el query/sentencia
if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
{    
    //se insertaron los datos
?>
    <h2>Proveedor MODIFICADO :D</h2>
    <a href="http://localhost/blooming/?accion=verProveedores"> Lista Proveedores </a>
<?php
}else
{
    ?>
    <h2>Hubo un error T.T </h2>
    <a href="http://localhost/blooming/?accion=verProveedores"> Lista Proveedores </a>

    <?php
}

include("../piedepagina.php");
?>