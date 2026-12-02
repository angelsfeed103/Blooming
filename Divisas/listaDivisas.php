<h2>Lista de Divisas</h2>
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
$query = "SELECT IDDivisa, moneda_origen, moneda_destino, valor_cambio, fecha_cambio FROM divisas";
//En SQL de nuestra tabla copiamos SELECT

//Verificar si hay errores en la consulta
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query))
{
  exit (mysqli_error($conexionBaseDatos));
}
  
$ListaDivisas = array();
//Preguntar si hay mas de un registro al desplegar la informacion
if(mysqli_num_rows ($resultadoConsulta) >0)
{
  //La informacion se va a desplegar con un while
  //Con un arreglo para listas
While ($renglon = mysqli_fetch_assoc($resultadoConsulta))
{
 //Los corchetes son para varios registros
  $ListaDivisas[] = array (
   'IDDivisa' => $renglon ['IDDivisa'],'moneda_origen' => $renglon ['moneda_origen'] ,'moneda_destino' => $renglon ['moneda_destino'],'valor_cambio' => $renglon ['valor_cambio'], 'fecha_cambio' => $renglon ['fecha_cambio']
  ); //Fin array NO BORRAR
} //Fin de While NO BORRAR
} //Fin if NO BORRAR

//Mostrar datos del arreglo
//print_r($ListaDivisas);
?>

<table border="1">
     <!-- Agregar los encabezdos de la tabla -->
	 <tr> <!-- Este es un renglon -->
	      <td>IDDivisa </td> <!-- CELDA -->
		    <td>moneda_origen </td> <!-- CELDA -->
			  <td>moneda_destino </td> <!-- CELDA -->
			    <td>valor_cambio </td> <!-- CELDA -->
				<td>fecha_cambio </td> <!-- CELDA -->
				
				
</tr>
<?php
	 //ciclo para arreglos
	 //$renglon es para mostrar los datos de cada campo
	 foreach($ListaDivisas as $renglon)
	 {
	 ?>
	      <tr> <!-- renglon-->
		  <td><?=$renglon['IDDivisa']?></td>  <!-- CELDA -->
		  <td><?=$renglon['moneda_origen']?></td>  <!-- CELDA -->
		  <td><?=$renglon['moneda_destino']?></td>  <!-- CELDA -->
		  <td><?=$renglon['valor_cambio']?></td>  <!-- CELDA -->
		  <td><?=$renglon['fecha_cambio']?></td>  <!-- CELDA -->
		  <td><a href="http://localhost/blooming/?accion=ModificarDivisas&IDDivisa=<?=$renglon['IDDivisa']?>" > MODIFICAR </a> </td>
		  <td><a href="http://localhost/blooming/?accion=eliminarDivisas&IDDivisa=<?=$renglon['IDDivisa']?>" > ELIMINAR </a> </td>
        </tr>
	      <?php
	 
	      }// fin foreach, NO BORRAR
		?>  
</table>




