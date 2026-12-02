<?php
$IDValoracion= $_GET['IDValoracion'];

echo "<br>El ID a modificar es: ".$IDValoracion;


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
$query = "SELECT IDValoracion, calificacion FROM valoraciones WHERE IDValoracion= '$IDValoracion'";

//si hay un error salir de la ejecución
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos,$query) )
{
    //salir de la ejecución y mostrar el tipo de error
    exit( mysqli_error($conexionBaseDatos) );
}

//crear un arreglo para guardar los datos
// y crear un ciclo para leer cada registro=renglón
$DatosValoraciones = array();

if( mysqli_num_rows($resultadoConsulta)>0 )//si hay 1 registro o más guardar los datos en el arreglo
{
                    //darle un nombre en específico a las columas
    while($renglon = mysqli_fetch_assoc($resultadoConsulta) )
    {
        // QUITAR LOS CORCHETES
        $DatosValoraciones = array(
            //escribir las variables IGUALES como aparecen los campos en la tabla
            'IDValoracion'=>$renglon['IDValoracion'],
            'calificacion'=>$renglon['calificacion']
            //EL ULTIMO NO LLEVA COMA 

        );//arreglo cerrado NO BORRAR
            //=> significa asignar el valor/dato que se encuenta en la celda
    }//fin while

}//fin condición

//mostrar la información de mi tabla
print_r($DatosValoraciones);

?>

<h2>fomulario Modificar de Valoraciones</h2>
<!-- Creación de un formulario --> 
<!-- para enviar información a la Base de datos --> 

<form name="formValoraciones" id="formValoraciones" action="Valoraciones/updateValoraciones.php" method="POST" >
	<label>IDValoracion*</label>
	<input type="text" name="txtIDValoracion" id="txtIDValoracion" value="<?=$DatosValoraciones['IDValoracion']?>" required  />
    <input type="hiden" name="txtIDValoracion" id="txtIDValoracion" value="<?=$DatosValoraciones['IDValoracion']?>" required  />
	</br>
	
	<label>calificacion*</label>
	<input type="text" name="txtcalificacion" id="txtcalificacion" value="<?=$DatosValoraciones['calificacion']?>" required  />
	</br>
	
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
	
</form>