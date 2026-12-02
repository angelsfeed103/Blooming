<h2>Lista de Proveedores</h2>
<?php
//Establece la ocnexion con la base de datos
//REQUISITOS
//---1. Nombre del servicio
//---2. Nombre del usuario
//---3. Contrasena para inicio de sesion (no se establecio en la instalacion de XAMPP)
//---4. Nombre de la base de datos
//Funciones de mysqli(libreria para manejo y/o administracion sw consultas

//CONEXION
//Sintaxis(forma de escritura)
//Nombre variable = New mysqli('Nombreservidor', 'NombreUsuario', 'Contrasena', 'NombreBaseDatos');

$conexionBaseDatos = New mysqli('localhost', 'root', '', 'blooming');

//VERIFICAR LA CONEXION
if($conexionBaseDatos -> connect_error) //Verifica si hay error
{
//detener la ejecucion
  die("Conexion fallida :C ".$conexionBaseDatos-->connect_error);
  //El punto es para concatenar
}
else
{
  echo "Conexion exitosa :D ";
}
//probar en el navegador

//Escribir mi consulta/sentencia
//Sintaxix
//NombreVariable= "consulta/sentencia";
$query = "SELECT IDProveedor, nombre, telefono, correo FROM proveedores";
//En SQL de nuestra tabla copiamos SELECT

//Verificar si hay errores en la consulta
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query))
{
  exit (mysqli_error($conexionBaseDatos));
}
  
$ListaProveedores = array();
//Preguntar si hay mas de un registro al desplegar la informacion
if(mysqli_num_rows ($resultadoConsulta) >0)
{
  //La informacion se va a desplegar con un while
  //Con un arreglo para listas
While ($renglon = mysqli_fetch_assoc($resultadoConsulta))
{
 //Los corchetes son para varios registros
  $ListaProveedores[] = array (
   'IDProveedor' => $renglon ['IDProveedor'],'nombre' => $renglon ['nombre'] ,'telefono' => $renglon ['telefono'],'correo' => $renglon ['correo']
  ); //Fin array NO BORRAR
} //Fin de While NO BORRAR
} //Fin if NO BORRAR

//Mostrar datos del arreglo
//print_r($ListaProveedores);
?>

<table border="1">
     <!-- Agregar los encabezdos de la tabla -->
	 <tr> <!-- Este es un renglon -->
	      <td>IDProveedor </td> <!-- CELDA -->
		    <td>nombre </td> <!-- CELDA -->
			  <td>telefono </td> <!-- CELDA -->
			    <td>correo </td> <!-- CELDA -->
				
				
</tr>
<?php
	 //ciclo para arreglos
	 //$renglon es para mostrar los datos de cada campo
	 foreach($ListaProveedores as $renglon)
	 {
	 ?>
	      <tr> <!-- renglon-->
		  <td><?=$renglon['IDProveedor']?></td>  <!-- CELDA -->
		  <td><?=$renglon['nombre']?></td>  <!-- CELDA -->
		  <td><?=$renglon['telefono']?></td>  <!-- CELDA -->
		  <td><?=$renglon['correo']?></td>  <!-- CELDA -->
		  <td><a href="http://localhost/blooming/?accion=ModificarProveedores&IDProveedor=<?=$renglon['IDProveedor']?>" > MODIFICAR </a> </td>
		  <td><a href="http://localhost/blooming/?accion=eliminarProveedores&IDProveedor=<?=$renglon['IDProveedor']?>" > ELIMINAR </a> </td>
        </tr>
	      <?php
	 
	      }// fin foreach, NO BORRAR
		?>  
</table>




