<?php
$IDEntrega_domicilio= $_GET['IDEntrega_domicilio'];

echo "<br>El ID a modificar es: ".$IDEntrega_domicilio;


//CREAR LA CONEXION CON LA BASE DE DATOS

//sintaxis, formar de escribir la conexión
//$horaVariableConexion = new mysqli(horaServidor,horaUsuario,contraseña,horaBaseDatos);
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
$query = "SELECT IDEntrega_domicilio, fecha, hora, estado FROM entregas_domicilio WHERE IDEntrega_domicilio= '$IDEntrega_domicilio'";

//si hay un error salir de la ejecución
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos,$query) )
{
    //salir de la ejecución y mostrar el tipo de error
    exit( mysqli_error($conexionBaseDatos) );
}

//crear un arreglo para guardar los datos
// y crear un ciclo para leer cada registro=renglón
$DatosEntregasDomicilio = array();

if( mysqli_num_rows($resultadoConsulta)>0 )//si hay 1 registro o más guardar los datos en el arreglo
{
                    //darle un hora en específico a las columas
    while($renglon = mysqli_fetch_assoc($resultadoConsulta) )
    {
        // QUITAR LOS CORCHETES
        $DatosEntregasDomicilio = array(
            //escribir las variables IGUALES como aparecen los campos en la tabla
            'IDEntrega_domicilio'=>$renglon['IDEntrega_domicilio'],
            'fecha'=>$renglon['fecha'],
            'hora'=>$renglon['hora'],
            'estado'=>$renglon['estado'] //EL ULTIMO NO LLEVA COMA 

        );//arreglo cerrado NO BORRAR
            //=> significa asignar el valor/dato que se encuenta en la celda
    }//fin while

}//fin condición

//mostrar la información de mi tabla
print_r($DatosEntregasDomicilio);

?>

<h2>fomulario Modificar de EntregasDomicilio</h2>
<!-- Creación de un formulario --> 
<!-- para enviar información a la Base de datos --> 

<form name="formEntregasDomicilio" id="formEntregasDomicilio" action="EntregasDomicilio/updateEntregasDomicilio.php" method="POST" >
	<label>IDEntrega_domicilio*</label>
	<input type="text" name="txtIDEntrega_domicilio" id="txtIDEntrega_domicilio" value="<?=$DatosEntregasDomicilio['IDEntrega_domicilio']?>" required  />
    <input type="hiden" name="txtIDEntrega_domicilio" id="txtIDEntrega_domicilio" value="<?=$DatosEntregasDomicilio['IDEntrega_domicilio']?>" required  />
	</br>
	
	<label>fecha*</label>
	<input type="text" name="txtfecha" id="txtfecha" value="<?=$DatosEntregasDomicilio['fecha']?>" required  />
	</br>
	
	<label>hora*</label>
	<input type="text" name="txthora" id="txthora" value="<?=$DatosEntregasDomicilio['hora']?>" required  />
	</br>
	
	<label>estado*</label>
	<input type="text" name="txtestado" id="txtestado" value="<?=$DatosEntregasDomicilio['estado']?>" required  />
	</br>
	
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
	
</form>