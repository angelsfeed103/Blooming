<?php
$IDDireccion= $_GET['IDDireccion'];

echo "<br>El ID a modificar es: ".$IDDireccion;


//CREAR LA CONEXION CON LA BASE DE DATOS

//sintaxis, formar de escribir la conexión
//$numeroVariableConexion = new mysqli(numeroServidor,numeroUsuario,contraseña,numeroBaseDatos);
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
$query = "SELECT IDDireccion, calle, numero, colonia, ciudad, estado, codigo_postal FROM direcciones WHERE IDDireccion= '$IDDireccion'";

//si hay un error salir de la ejecución
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos,$query) )
{
    //salir de la ejecución y mostrar el tipo de error
    exit( mysqli_error($conexionBaseDatos) );
}

//crear un arreglo para guardar los datos
// y crear un ciclo para leer cada registro=renglón
$DatosDirecciones = array();

if( mysqli_num_rows($resultadoConsulta)>0 )//si hay 1 registro o más guardar los datos en el arreglo
{
                    //darle un numero en específico a las columas
    while($renglon = mysqli_fetch_assoc($resultadoConsulta) )
    {
        // QUITAR LOS CORCHETES
        $DatosDirecciones = array(
            //escribir las variables IGUALES como aparecen los campos en la tabla
            'IDDireccion'=>$renglon['IDDireccion'],
            'calle'=>$renglon['calle'],
            'numero'=>$renglon['numero'],
            'colonia'=>$renglon['colonia'],
            'ciudad'=>$renglon['ciudad'],
            'estado'=>$renglon['estado'],
            'codigo_postal'=>$renglon['codigo_postal'] //EL ULTIMO NO LLEVA COMA 

        );//arreglo cerrado NO BORRAR
            //=> significa asignar el valor/dato que se encuenta en la celda
    }//fin while

}//fin condición

//mostrar la información de mi tabla
print_r($DatosDirecciones);

?>

<h2>fomulario Modificar de Direcciones</h2>
<!-- Creación de un formulario --> 
<!-- para enviar información a la Base de datos --> 

<form name="formDirecciones" id="formDirecciones" action="Direcciones/updateDirecciones.php" method="POST" >
	<label>IDDireccion*</label>
	<input type="text" name="txtIDDireccion" id="txtIDDireccion" value="<?=$DatosDirecciones['IDDireccion']?>" required  />
    <input type="hiden" name="txtIDDireccion" id="txtIDDireccion" value="<?=$DatosDirecciones['IDDireccion']?>" required  />
	</br>
	
	<label>calle*</label>
	<input type="text" name="txtcalle" id="txtcalle" value="<?=$DatosDirecciones['calle']?>" required  />
	</br>
	
	<label>numero*</label>
	<input type="text" name="txtnumero" id="txtnumero" value="<?=$DatosDirecciones['numero']?>" required  />
	</br>
	
	<label>colonia*</label>
	<input type="text" name="txtcolonia" id="txtcolonia" value="<?=$DatosDirecciones['colonia']?>" required  />
	</br>

    <label>ciudad*</label>
	<input type="text" name="txtciudad" id="txtciudad" value="<?=$DatosDirecciones['ciudad']?>" required  />
	</br>

     <label>estado*</label>
	<input type="text" name="txtestado" id="txtestado" value="<?=$DatosDirecciones['estado']?>" required  />
	</br>

     <label>codigo_postal*</label>
	<input type="text" name="txtcodigo_postal" id="txtcodigo_postal" value="<?=$DatosDirecciones['codigo_postal']?>" required  />
	</br>
	
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
	
</form>