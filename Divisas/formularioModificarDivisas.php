<?php
$IDDivisa= $_GET['IDDivisa'];

echo "<br>El ID a modificar es: ".$IDDivisa;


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
$query = "SELECT IDDivisa, moneda_origen, moneda_destino, valor_cambio, fecha_cambio FROM divisas WHERE IDDivisa= '$IDDivisa'";

//si hay un error salir de la ejecución
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos,$query) )
{
    //salir de la ejecución y mostrar el tipo de error
    exit( mysqli_error($conexionBaseDatos) );
}

//crear un arreglo para guardar los datos
// y crear un ciclo para leer cada registro=renglón
$DatosDivisass = array();

if( mysqli_num_rows($resultadoConsulta)>0 )//si hay 1 registro o más guardar los datos en el arreglo
{
                    //darle un moneda_origen en específico a las columas
    while($renglon = mysqli_fetch_assoc($resultadoConsulta) )
    {
        // QUITAR LOS CORCHETES
        $DatosDivisas = array(
            //escribir las variables IGUALES como aparecen los campos en la tabla
            'IDDivisa'=>$renglon['IDDivisa'],
            'moneda_origen'=>$renglon['moneda_origen'],
            'moneda_destino'=>$renglon['moneda_destino'],
            'valor_cambio'=>$renglon['valor_cambio'],
            'fecha_cambio'=>$renglon['fecha_cambio'] //EL ULTIMO NO LLEVA COMA 

        );//arreglo cerrado NO BORRAR
            //=> significa asignar el valor/dato que se encuenta en la celda
    }//fin while

}//fin condición

//mostrar la información de mi tabla
print_r($DatosDivisas);


?>

<h2>fomulario Modificar de Divisas</h2>
<!-- Creación de un formulario --> 
<!-- para enviar información a la Base de datos --> 

<form name="formDivisas" id="formDivisas" action="Divisas/updateDivisas.php" method="POST" >
	<label>IDDivisa*</label>
	<input type="text" name="txtIDDivisa" id="txtIDDivisa" value="<?=$DatosDivisas['IDDivisa']?>" required  />
    <input type="hiden" name="txtIDDivisa" id="txtIDDivisa" value="<?=$DatosDivisas['IDDivisa']?>" required  />
	</br>
	
	
	<label>moneda_origen*</label>
	<input type="text" name="txtmoneda_origen" id="txtmoneda_origen" value="<?=$DatosDivisas['moneda_origen']?>" required  />
	</br>

    <label>moneda_destino*</label>
	<input type="text" name="txtmoneda_destino" id="txtmoneda_destino" value="<?=$DatosDivisas['moneda_destino']?>" required  />
	</br>
	
	<label>valor_cambio*</label>
	<input type="text" name="txtvalor_cambio" id="txtvalor_cambio" value="<?=$DatosDivisas['valor_cambio']?>" required  />
	</br>

    <label>fecha_cambio*</label>
	<input type="text" name="txtfecha_cambio" id="txtfecha_cambio" value="<?=$DatosDivisas['fecha_cambio']?>" required  />
	</br>
	
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
	
</form>