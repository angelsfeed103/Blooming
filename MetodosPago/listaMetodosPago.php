<h2>Lista de Metodos de Pago</h2>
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
$query = "SELECT IDMetodo_pago, nombre, estado FROM metodos_pago";
//En SQL de nuestra tabla copiamos SELECT

//Verificar si hay errores en la consulta
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query))
{
  exit (mysqli_error($conexionBaseDatos));
}
  
$ListaMetodosPago = array();
//Preguntar si hay mas de un registro al desplegar la informacion
if(mysqli_num_rows ($resultadoConsulta) >0)
{
  //La informacion se va a desplegar con un while
  //Con un arreglo para listas
While ($renglon = mysqli_fetch_assoc($resultadoConsulta))
{
 //Los corchetes son para varios registros
  $ListaMetodosPago[] = array (
   'IDMetodo_pago' => $renglon ['IDMetodo_pago'],'nombre' => $renglon ['nombre'] ,'estado' => $renglon ['estado']
  ); //Fin array NO BORRAR
} //Fin de While NO BORRAR
} //Fin if NO BORRAR

//Mostrar datos del arreglo
//print_r($ListaMetodosPago);
?>

<table border="1">
     <!-- Agregar los encabezdos de la tabla -->
	 <tr> <!-- Este es un renglon -->
	      <td>IDMetodo_pago </td> <!-- CELDA -->
		    <td>nombre </td> <!-- CELDA -->
			  <td>estado </td> <!-- CELDA -->
			    
				
</tr>
<?php
	 //ciclo para arreglos
	 //$renglon es para mostrar los datos de cada campo
	 foreach($ListaMetodosPago as $renglon)
	 {
	 ?>
	      <tr> <!-- renglon-->
		  <td><?=$renglon['IDMetodo_pago']?></td>  <!-- CELDA -->
		  <td><?=$renglon['nombre']?></td>  <!-- CELDA -->
		  <td><?=$renglon['estado']?></td>  <!-- CELDA -->
		  <td><a href="http://localhost/blooming/?accion=ModificarMetodosPago&IDMetodo_pago=<?=$renglon['IDMetodo_pago']?>" > MODIFICAR </a> </td>
		  <td><a href="http://localhost/blooming/?accion=eliminarMetodosPago&IDMetodo_pago=<?=$renglon['IDMetodo_pago']?>" > ELIMINAR </a> </td>
		  
        </tr>
	      <?php
	 
	      }// fin foreach, NO BORRAR
		?>  
</table>




