<?php

//REQUISITOS PARA ELIMINAR UN REGISTRO O RENGLON
//conocer el ID, recomendado

//POST ES EL METODO INVISIBLE, NO SE VEN LOS DATOS
//verificar el ID A ELIMINAR, CON METODO GET (VISIBLE) SE VEN LOS DATOS

$IDTipoProducto= $_GET['IDTipoProducto'];
$respuesta = (isset($_GET['respuesta']))?$_GET['respuesta']:null;

echo "<br>El ID a eliminar es: ".$IDTipoProducto;


	// el signo de ! es la negación
	// sino existe la respuesta
	if(!$respuesta)
	{ 
?>
	<center>
		<h3>¿Estás seguro de eliminar el registro?</h3>
		<input type="button" value="si" onclick=self.location="http://localhost/blooming/?accion=eliminarTiposProductos&IDTipoProducto=<?=$IDTipoProducto?>&respuesta=si" />
		<input type="button" value="no" onclick=self.location="http://localhost/blooming/?accion=verTiposProductos" />
	</center>	
	
<?php } 


if($respuesta=="si")
	{
					//SINTAXIS para eliminar
					//DELETE FROM nombreTabla WHERE campoID = variableID

					$query = "DELETE FROM tipos_productos WHERE IDTipoProducto ='$IDTipoProducto' ";

					//Establecer la conexión con la base de datos
					$conexionBaseDatos = new mysqli('localhost','root','','blooming');

					//verificar que no existan errores y ejecutar el query/sentencia
					if($resultadoConsulta= mysqli_query($conexionBaseDatos,$query ) )
					{    
						//se insertaron los datos
					?>
						<h2>Tipo de Producto eliminado T.T</h2>
						<a href="http://localhost/blooming/?accion=verTiposProductos"> Lista TiposProductos </a>
					<?php
					}else
					{
						?>
						<h2>Hubo un error T.T </h2>
						<a href="http://localhost/blooming/?accion=verTiposProductos"> Lista TiposProductos </a>

						<?php
					}
	}

include("piedepagina.php");
?>