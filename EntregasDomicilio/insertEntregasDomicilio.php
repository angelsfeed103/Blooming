?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Entrega a Domicilio registrada</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php

//Mostrar los datos capturados por el usuario
//Envio de datos de forma invidibale - POST
//Envio de datos de forma visible - GET

//print_r($_POST);

//Declarar variables para insertar los datos
$txtfecha = $_POST ['txtfecha'];
$txthora = $_POST ['txthora'];
$txtestado = $_POST ['txtestado'];

//Crear el query/consulta/sentencia para insertar datos a la base de datos
$query = "INSERT INTO entregas_domicilio (fecha, hora, estado) 
                          VALUES ('$txtfecha' , '$txthora' , '$txtestado')";
						  //NO incluir la llave primaria
//INSERT INTO `clientes`(`hora`, `Telefono`, `Correo_e`) VALUES ('[value-1]','[value-2]','[value-3]')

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

    <h1>✅ Entrega a Domicilio registrada</h1>

    <p>El registro se guardó correctamente en la base de datos.</p>

    <a href="../index.php?accion=verEntregasDomicilio">
    Ver Lista de Entregas a Domicilio
</a>

</div>
<?php
}else
{
?> 
   <h3>Hubo un error :C</h3>
   <?=mysql_error($conexionBaseDatos)?>
   <a href="http://localhost/blooming/?accion=verEntregasDomicilio" >Lista Entregas a Domicilio</a>
   
<?php	
}
?>
</body>
</html>