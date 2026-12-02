?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Metodo de Pago registrada</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php

//Mostrar los datos capturados por el usuario
//Envio de datos de forma invidibale - POST
//Envio de datos de forma visible - GET

//print_r($_POST);

//Declarar variables para insertar los datos
$txtnombre = $_POST ['txtnombre'];
$txtestado = $_POST ['txtestado'];

//Crear el query/consulta/sentencia para insertar datos a la base de datos
$query = "INSERT INTO metodos_pago (nombre, estado) 
                          VALUES ('$txtnombre' , '$txtestado')";
						  //NO incluir la llave primaria
//INSERT INTO `clientes`(`Nombre`, `Telefono`, `Correo_e`) VALUES ('[value-1]','[value-2]','[value-3]')

//Insertar en la base de datos
//Hacer la conexion con la base de datos
$conexionBaseDatos = New mysqli('localhost', 'root', '', 'blooming');

//Ejecutar la sentencia
$resultadoSentencia = mysqli_query($conexionBaseDatos, $query);

//Verificar si se insertaron los datos
if($resultadoSentencia) //Preguntando si se insertaron los datos
{
?>
<div class="mensaje-exito">

    <h1>✅ Metodo de Pago registrada</h1>

    <p>El registro se guardó correctamente en la base de datos.</p>

    <a href="../index.php?accion=verMetodosPago">
    Ver Lista de Metodos de Pago
</a>

</div>
<?php
}else
{
?> 
   <h3>Hubo un error :C</h3>
   <?=mysql_error($conexionBaseDatos)?>
   <a href="http://localhost/blooming/?accion=verMetodosPago" >Lista Metodos de Pago</a>
   
<?php	
}
?>
</body>
</html>