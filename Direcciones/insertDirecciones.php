?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Direccion registrada</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php

//Mostrar los datos capturados por el usuario
//Envio de datos de forma invidibale - POST
//Envio de datos de forma visible - GET

//print_r($_POST);

//Declarar variables para insertar los datos
$txtcalle = $_POST ['txtcalle'];
$txtnumero = $_POST ['txtnumero'];
$txtcolonia = $_POST ['txtcolonia'];
$txtciudad = $_POST ['txtciudad'];
$txtestado = $_POST ['txtestado'];
$txtcodigo_postal = $_POST ['txtcodigo_postal'];


//Crear el query/consulta/sentencia para insertar datos a la base de datos
$query = "INSERT INTO direcciones (calle, numero, colonia, ciudad, estado, codigo_postal) 
                          VALUES ('$txtcalle' , '$txtnumero' , '$txtcolonia' , '$txtciudad' , '$txtestado' , '$txtcodigo_postal')";
						  //NO incluir la llave primaria
//INSERT INTO `clientes`(`numero`, `Telefono`, `Correo_e`) VALUES ('[value-1]','[value-2]','[value-3]')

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

    <h1>✅ Direccion registrada</h1>

    <p>El registro se guardó correctamente en la base de datos.</p>

    <a href="../index.php?accion=verDirecciones">
    Ver Lista de Direcciones
</a>

</div>
<?php
}else
{
?> 
   <h3>Hubo un error :C</h3>
   <?=mysql_error($conexionBaseDatos)?>
   <a href="http://localhost/blooming/?accion=verDirecciones" >Lista Direcciones</a>
   
<?php	
}
?>
</body>
</html>