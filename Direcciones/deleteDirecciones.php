<?php

//REQUISITOS PARA ELIMINAR UN REGISTRO O RENGLON
//conocer el ID, recomendado

//POST ES EL METODO INVISIBLE, NO SE VEN LOS DATOS
//verificar el ID A ELIMINAR, CON METODO GET (VISIBLE) SE VEN LOS DATOS

$IDDireccion= $_GET['IDDireccion'];
$respuesta = (isset($_GET['respuesta']))?$_GET['respuesta']:null;

echo "<br>El ID a eliminar es: ".$IDDireccion;


	// el signo de ! es la negación
	// sino existe la respuesta
	if(!$respuesta)
	{ 
?>
	<center>
		<h3>¿Estás seguro de eliminar el registro?</h3>
		<input type="button" value="si" onclick=self.location="http://localhost/blooming/?accion=eliminarDirecciones&IDDireccion=<?=$IDDireccion?>&respuesta=si" />
		<input type="button" value="no" onclick=self.location="http://localhost/blooming/?accion=verDirecciones" />
	</center>	
	
<?php } 


if($respuesta=="si")
	{
					//SINTAXIS para eliminar
					//DELETE FROM nombreTabla WHERE campoID = variableID

					$query = "DELETE FROM direcciones WHERE IDDireccion ='$IDDireccion' ";

					//Establecer la conexión con la base de datos
					$conexionBaseDatos = new mysqli('localhost','root','','blooming');

					//verificar que no existan errores y ejecutar el query/sentencia
					if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
					{    
						//se insertaron los datos
					?>
						<h2>Direccion eliminada T.T</h2>
						<a href="http://localhost/blooming/?accion=verDirecciones"> Lista Direcciones </a>
					<?php
					}else
					{
						?>
						<h2>Hubo un error T.T </h2>
						<a href="http://localhost/blooming/?accion=verDirecciones"> Lista Direcciones </a>

						<?php
					}
	}

include("piedepagina.php");
?>