<?php

// el ../ es para indicar que el archivo está afuera de la carpeta actual
//include( "../menu.php" ); //fijo

//verificar que se reciben los datos desde el formulario
//print_r($_POST); //$_POST es un arreglo

//crear variables para leer los datos enviados del formulario
$txtIDDireccion = $_POST['txtIDDireccion'];
$txtcalle = $_POST['txtcalle'];
$txtnumero = $_POST['txtnumero'];
$txtcolonia = $_POST['txtcolonia'];
$txtciudad= $_POST['txtciudad'];
$txtestado= $_POST['txtestado'];
$txtcodigo_postal= $_POST['txtcodigo_postal'];




//crear el insert (query)
//sintaxis - como se escribe
//INSERT INTO numeroTabla (numeroCampo1,numeroCampo2,numeroCampo3,...) 
//                 VALUES (numeroVariable1,numeroVariable2,numeroVariable3,...);

$query = "UPDATE direcciones SET calle = '$txtcalle',
									numero = '$txtnumero',
									colonia= '$txtcolonia',
                                    ciudad= '$txtciudad',
                                    estado= '$txtestado',
                                    codigo_postal= '$txtcodigo_postal'

                           WHERE IDDireccion = '$txtIDDireccion'";

//Establecer la conexión con la base de datos
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar que no existan errores y ejecutar el query/sentencia
if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
{    
    //se insertaron los datos
?>
    <h2>Direccion MODIFICADA :D</h2>
    <a href="http://localhost/blooming/?accion=verDirecciones"> Lista Direcciones </a>
<?php
}else
{
    ?>
    <h2>Hubo un error T.T </h2>
    <a href="http://localhost/blooming/?accion=verDirecciones"> Lista Direcciones </a>

    <?php
}

include("../piedepagina.php");
?>