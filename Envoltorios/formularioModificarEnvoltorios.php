<?php
$IDEnvoltorio= $_GET['IDEnvoltorio'];

echo "<br>El ID a modificar es: ".$IDEnvoltorio;


//CREAR LA CONEXION CON LA BASE DE DATOS

//sintaxis, formar de escribir la conexión
//$nombreVariableConexion = new mysqli(nombreServidor,nombreUsuario,contraseña,nombreBaseDatos);
$conexionBaseDatos = new mysqli('localhost','root','','blooming');

//verificar si hay error en la conexión
if($conexionBaseDatos->error)
{
    die(" conexion fallida T.T ");
}
else
{
    echo " conexión exitosa :D ";
}

//escribir mi sentencia de consulta
//variable para guardar la sentencia
$query = "SELECT IDEnvoltorio, color, material, descripcion FROM envoltorios WHERE IDEnvoltorio= '$IDEnvoltorio'";

//si hay un error salir de la ejecución
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos,$query) )
{
    //salir de la ejecución y mostrar el tipo de error
    exit( mysqli_error($conexionBaseDatos) );
}

//crear un arreglo para guardar los datos
// y crear un ciclo para leer cada registro=renglón
$DatosEnvoltorios = array();

if( mysqli_num_rows($resultadoConsulta)>0 )//si hay 1 registro o más guardar los datos en el arreglo
{
                    //darle un nombre en específico a las columas
    while($renglon = mysqli_fetch_assoc($resultadoConsulta) )
    {
        // QUITAR LOS CORCHETES
        $DatosEnvoltorios = array(
            //escribir las variables IGUALES como aparecen los campos en la tabla
            'IDEnvoltorio'=>$renglon['IDEnvoltorio'],
            'color'=>$renglon['color'],
            'material'=>$renglon['material'],
            'descripcion'=>$renglon['descripcion'] //EL ULTIMO NO LLEVA COMA 

        );//arreglo cerrado NO BORRAR
            //=> significa asignar el valor/dato que se encuenta en la celda
    }//fin while

}//fin condición

//mostrar la información de mi tabla
print_r($DatosEnvoltorios);

?>

<h2>fomulario Modificar de Envoltorios</h2>
<!-- Creación de un formulario --> 
<!-- para enviar información a la Base de datos --> 

<form name="formEnvoltorios" id="formEnvoltorios" action="Envoltorios/updateEnvoltorios.php" method="POST" >
	<label>IDEnvoltorio*</label>
	<input type="text" name="txtIDEnvoltorio" id="txtIDEnvoltorio" value="<?=$DatosEnvoltorios['IDEnvoltorio']?>" required  />
    <input type="hiden" name="txtIDEnvoltorio" id="txtIDEnvoltorio" value="<?=$DatosEnvoltorios['IDEnvoltorio']?>" required  />
	</br>
	
	<label>color*</label>
	<input type="text" name="txtcolor" id="txtcolor" value="<?=$DatosEnvoltorios['color']?>" required  />
	</br>
	
	<label>material*</label>
	<input type="text" name="txtmaterial" id="txtmaterial" value="<?=$DatosEnvoltorios['material']?>" required  />
	</br>
	
	<label>descripcion*</label>
	<input type="text" name="txtdescripcion" id="txtdescripcion" value="<?=$DatosEnvoltorios['descripcion']?>" required  />
	</br>
	
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
	
</form>