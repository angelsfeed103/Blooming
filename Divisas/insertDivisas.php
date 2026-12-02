?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Divisa registrada</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php

//Mostrar los datos capturados por el usuario
//Envio de datos de forma invidibale - POST
//Envio de datos de forma visible - GET

//print_r($_POST);

//Declarar variables para insertar los datos
$txtmoneda_origen = $_POST ['txtmoneda_origen'];
$txtmoneda_destino = $_POST ['txtmoneda_destino'];
$txtvalor_cambio = $_POST ['txtvalor_cambio'];
$txtfecha_cambio = $_POST ['txtfecha_cambio'];





//Crear el query/consulta/sentencia para insertar datos a la base de datos
$query = "INSERT INTO divisas (moneda_origen, moneda_destino, valor_cambio, fecha_cambio) 
                          VALUES ('$txtmoneda_origen' , '$txtmoneda_destino' , '$txtvalor_cambio' , '$txtfecha_cambio')";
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

    <h1>✅ Divisa registrada</h1>

    <p>El registro se guardó correctamente en la base de datos.</p>

    <a href="../index.php?accion=verDivisas">
    Ver Lista de Divisas
</a>

</div>
<?php
}else
{
?> 
   <h3>Hubo un error :C</h3>
   <?=mysql_error($conexionBaseDatos)?>
   <a href="http://localhost/blooming/?accion=verDivisas" >Lista Divisas</a>
   
<?php	
}
?>
</body>
</html>