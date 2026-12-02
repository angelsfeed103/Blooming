<?php
$IDMetodo_pago= $_GET['IDMetodo_pago'];

echo "<br>El ID a modificar es: ".$IDMetodo_pago;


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
$query = "SELECT IDMetodo_pago, nombre, estado FROM metodos_pago WHERE IDMetodo_pago= '$IDMetodo_pago'";

//si hay un error salir de la ejecución
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos,$query) )
{
    //salir de la ejecución y mostrar el tipo de error
    exit( mysqli_error($conexionBaseDatos) );
}

//crear un arreglo para guardar los datos
// y crear un ciclo para leer cada registro=renglón
$DatosMetodosPago = array();

if( mysqli_num_rows($resultadoConsulta)>0 )//si hay 1 registro o más guardar los datos en el arreglo
{
                    //darle un nombre en específico a las columas
    while($renglon = mysqli_fetch_assoc($resultadoConsulta) )
    {
        // QUITAR LOS CORCHETES
        $DatosMetodosPago = array(
            //escribir las variables IGUALES como aparecen los campos en la tabla
            'IDMetodo_pago'=>$renglon['IDMetodo_pago'],
            'nombre'=>$renglon['nombre'],
            'estado'=>$renglon['estado']
            //EL ULTIMO NO LLEVA COMA 

        );//arreglo cerrado NO BORRAR
            //=> significa asignar el valor/dato que se encuenta en la celda
    }//fin while

}//fin condición

//mostrar la información de mi tabla
print_r($DatosMetodosPago);


?>

<h2>fomulario Modificar de MetodosPago</h2>
<!-- Creación de un formulario --> 
<!-- para enviar información a la Base de datos --> 

<form name="formMetodosPago" id="formMetodosPago" action="MetodosPago/updateMetodosPago.php" method="POST" >
	<label>metodos pago*</label>
	<input type="text" name="txtIDMetodo_pago" id="txtIDMetodo_pago" value="<?=$DatosMetodosPago['IDMetodo_pago']?>" required  />
    <input type="hiden" name="txtIDMetodo_pago" id="txtIDMetodo_pago" value="<?=$DatosMetodosPago['IDMetodo_pago']?>" required  />
	</br>
	
	<label>nombre*</label>
	<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosMetodosPago['nombre']?>" required  />
	</br>

    <label>estado*</label>
	<input type="text" name="txtestado" id="txtestado" value="<?=$DatosMetodosPago['estado']?>" required  />
	</br>
	
	
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
	
</form>