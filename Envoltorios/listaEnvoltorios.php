<h2>Lista de Envoltorios</h2>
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
$query = "SELECT IDEnvoltorio, color, material, descripcion FROM envoltorios";
//En SQL de nuestra tabla copiamos SELECT

//Verificar si hay errores en la consulta
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query))
{
  exit (mysqli_error($conexionBaseDatos));
}
  
$ListaEnvoltorios = array();
//Preguntar si hay mas de un registro al desplegar la informacion
if(mysqli_num_rows ($resultadoConsulta) >0)
{
  //La informacion se va a desplegar con un while
  //Con un arreglo para listas
While ($renglon = mysqli_fetch_assoc($resultadoConsulta))
{
 //Los corchetes son para varios registros
  $ListaEnvoltorios[] = array (
   'IDEnvoltorio' => $renglon ['IDEnvoltorio'],'color' => $renglon ['color'] ,'material' => $renglon ['material'],'descripcion' => $renglon ['descripcion']
  ); //Fin array NO BORRAR
} //Fin de While NO BORRAR
} //Fin if NO BORRAR

//Mostrar datos del arreglo
//print_r($ListaEnvoltorios);
?>

<table border="1">
     <!-- Agregar los encabezdos de la tabla -->
	 <tr> <!-- Este es un renglon -->
	      <td>IDEnvoltorio </td> <!-- CELDA -->
		    <td>color </td> <!-- CELDA -->
			  <td>material </td> <!-- CELDA -->
			    <td>descripcion </td> <!-- CELDA -->
				
				
				
</tr>
<?php
	 //ciclo para arreglos
	 //$renglon es para mostrar los datos de cada campo
	 foreach($ListaEnvoltorios as $renglon)
	 {
	 ?>
	      <tr> <!-- renglon-->
		  <td><?=$renglon['IDEnvoltorio']?></td>  <!-- CELDA -->
		  <td><?=$renglon['color']?></td>  <!-- CELDA -->
		  <td><?=$renglon['material']?></td>  <!-- CELDA -->
		  <td><?=$renglon['descripcion']?></td>  <!-- CELDA -->
		 
		  <td><a href="http://localhost/blooming/?accion=ModificarEnvoltorios&IDEnvoltorio=<?=$renglon['IDEnvoltorio']?>" > MODIFICAR </a> </td>
		  <td><a href="http://localhost/blooming/?accion=eliminarEnvoltorios&IDEnvoltorio=<?=$renglon['IDEnvoltorio']?>" > ELIMINAR </a> </td>
        </tr>
	      <?php
	 
	      }// fin foreach, NO BORRAR
		?>  
</table>




