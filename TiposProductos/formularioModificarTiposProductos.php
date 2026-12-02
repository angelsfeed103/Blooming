<?php
$IDTipoProducto= $_GET['IDTipoProducto'];

echo "<br>El ID a modificar es: ".$IDTipoProducto;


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
$query = "SELECT IDTipoProducto, nombre FROM tipos_productos WHERE IDTipoProducto= '$IDTipoProducto'";

//si hay un error salir de la ejecución
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos,$query) )
{
    //salir de la ejecución y mostrar el tipo de error
    exit( mysqli_error($conexionBaseDatos) );
}

//crear un arreglo para guardar los datos
// y crear un ciclo para leer cada registro=renglón
$DatosTiposProductos = array();

if( mysqli_num_rows($resultadoConsulta)>0 )//si hay 1 registro o más guardar los datos en el arreglo
{
                    //darle un nombre en específico a las columas
    while($renglon = mysqli_fetch_assoc($resultadoConsulta) )
    {
        // QUITAR LOS CORCHETES
        $DatosTiposProductos = array(
            //escribir las variables IGUALES como aparecen los campos en la tabla
            'IDTipoProducto'=>$renglon['IDTipoProducto'],
            'nombre'=>$renglon['nombre']
           //EL ULTIMO NO LLEVA COMA 

        );//arreglo cerrado NO BORRAR
            //=> significa asignar el valor/dato que se encuenta en la celda
    }//fin while

}//fin condición

//mostrar la información de mi tabla
print_r($DatosTiposProductos);

?>

<h2>fomulario Modificar de TiposProductos</h2>
<!-- Creación de un formulario --> 
<!-- para enviar información a la Base de datos --> 

<form name="formTiposProductos" id="formTiposProductos" action="TiposProductos/updateTiposProductos.php" method="POST" >
	<label>IDTipoProducto*</label>
	<input type="text" name="txtIDTipoProducto" id="txtIDTipoProducto" value="<?=$DatosTiposProductos['IDTipoProducto']?>" required  />
    <input type="hiden" name="txtIDTipoProducto" id="txtIDTipoProducto" value="<?=$DatosTiposProductos['IDTipoProducto']?>" required  />
	</br>
	
	<label>nombre*</label>
	<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosTiposProductos['nombre']?>" required  />
	</br>
	
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
	
</form>