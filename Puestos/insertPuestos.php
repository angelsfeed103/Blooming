?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Puesto registrada</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php

//Mostrar los datos capturados por el usuario
//Envio de datos de forma invidibale - POST
//Envio de datos de forma visible - GET

//print_r($_POST);

//Declarar variables para insertar los datos
$txtNombre = $_POST ['txtNombre'];
$txtSalario = $_POST ['txtSalario'];
$txtHorasLaborales = $_POST ['txtHorasLaborales'];

//Crear el query/consulta/sentencia para insertar datos a la base de datos
$query = "INSERT INTO puestos (nombre, salario, horas_laborales) 
                          VALUES ('$txtNombre' , '$txtSalario' , '$txtHorasLaborales')";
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

    <h1>✅ Puesto registrada</h1>

    <p>El registro se guardó correctamente en la base de datos.</p>

    <a href="../index.php?accion=verPuestos">
    Ver Lista de Puestos
</a>

</div>
<?php
}else
{
?> 
   <h3>Hubo un error :C</h3>
   <?=mysql_error($conexionBaseDatos)?>
   <a href="http://localhost/blooming/?accion=verPuestos" >Lista Puestos</a>
   
<?php	
}
?>
</body>
</html>