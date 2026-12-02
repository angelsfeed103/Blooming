<?php
// el ../ es para indicar que el archivo está afuera de la carpeta actual
//include( "../menu.php" ); //fijo

//verificar que se reciben los datos desde el formulario
//print_r($_POST); //$_POST es un arreglo
//crear variables para leer los datos enviados del formulario
$txtIDEntrega_domicilio = $_POST['txtIDEntrega_domicilio'];
$txtfecha = $_POST['txtfecha'];
$txthora = $_POST['txthora'];
$txtestado = $_POST['txtestado'];

//crear el insert (query)
//sintaxis - como se escribe
//INSERT INTO horaTabla (horaCampo1,horaCampo2,horaCampo3,...) 
//                 VALUES (horaVariable1,horaVariable2,horaVariable3,...);

$query = "UPDATE entregas_domicilio SET fecha = '$txtfecha',
									hora = '$txthora',
									estado = '$txtestado'
                           WHERE IDEntrega_domicilio = '$txtIDEntrega_domicilio'";

//Establecer la conexión con la base de datos
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar que no existan errores y ejecutar el query/sentencia
if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
{    
    //se insertaron los datos
?>
    <h2>Entrega a domicilio MODIFICADO :D</h2>
    <a href="http://localhost/blooming/?accion=verEntregasDomicilio"> Lista EntregasDomicilio </a>
<?php
}else
{
    ?>
    <h2>Hubo un error T.T </h2>
    <a href="http://localhost/blooming/?accion=verEntregasDomicilio"> Lista EntregasDomicilio </a>

    <?php
}

include("../piedepagina.php");
?>