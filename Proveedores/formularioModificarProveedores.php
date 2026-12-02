<?php
$IDProveedor= $_GET['IDProveedor'];

echo "<br>El ID a modificar es: ".$IDProveedor;


//CREAR LA CONEXION CON LA BASE DE DATOS

//sintaxis, formar de escribir la conexión
//$telefonoVariableConexion = new mysqli(telefonoServidor,telefonoUsuario,contraseña,telefonoBaseDatos);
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
$query = "SELECT IDProveedor, nombre, telefono, correo FROM proveedores WHERE IDProveedor= '$IDProveedor'";

//si hay un error salir de la ejecución
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos,$query) )
{
    //salir de la ejecución y mostrar el tipo de error
    exit( mysqli_error($conexionBaseDatos) );
}

//crear un arreglo para guardar los datos
// y crear un ciclo para leer cada registro=renglón
$DatosProveedores = array();

if( mysqli_num_rows($resultadoConsulta)>0 )//si hay 1 registro o más guardar los datos en el arreglo
{
                    //darle un telefono en específico a las columas
    while($renglon = mysqli_fetch_assoc($resultadoConsulta) )
    {
        // QUITAR LOS CORCHETES
        $DatosProveedores = array(
            //escribir las variables IGUALES como aparecen los campos en la tabla
            'IDProveedor'=>$renglon['IDProveedor'],
            'nombre'=>$renglon['nombre'],
            'telefono'=>$renglon['telefono'],
            'correo'=>$renglon['correo'] //EL ULTIMO NO LLEVA COMA 

        );//arreglo cerrado NO BORRAR
            //=> significa asignar el valor/dato que se encuenta en la celda
    }//fin while

}//fin condición

//mostrar la información de mi tabla
print_r($DatosProveedores);

?>

<h2>fomulario Modificar de Proveedores</h2>
<!-- Creación de un formulario --> 
<!-- para enviar información a la Base de datos --> 

<form name="formProveedores" id="formProveedores" action="Proveedores/updateProveedores.php" method="POST" >
	<label>IDProveedor*</label>
	<input type="text" name="txtIDProveedor" id="txtIDProveedor" value="<?=$DatosProveedores['IDProveedor']?>" required  />
    <input type="hiden" name="txtIDProveedor" id="txtIDProveedor" value="<?=$DatosProveedores['IDProveedor']?>" required  />
	</br>
	
	<label>nombre*</label>
	<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosProveedores['nombre']?>" required  />
	</br>
	
	<label>telefono*</label>
	<input type="text" name="txttelefono" id="txttelefono" value="<?=$DatosProveedores['telefono']?>" required  />
	</br>
	
	<label>correo*</label>
	<input type="text" name="txtcorreo" id="txtcorreo" value="<?=$DatosProveedores['correo']?>" required  />
	</br>
	
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
	
</form>