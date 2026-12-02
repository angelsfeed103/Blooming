<?php
$IDProducto= $_GET['IDProducto'];

echo "<br>El ID a modificar es: ".$IDProducto;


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
$query = "SELECT IDProducto, nombre, precio_unitario FROM productos WHERE IDProducto= '$IDProducto'";

//si hay un error salir de la ejecución
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos,$query) )
{
    //salir de la ejecución y mostrar el tipo de error
    exit( mysqli_error($conexionBaseDatos) );
}

//crear un arreglo para guardar los datos
// y crear un ciclo para leer cada registro=renglón
$DatosProductos = array();

if( mysqli_num_rows($resultadoConsulta)>0 )//si hay 1 registro o más guardar los datos en el arreglo
{
                    //darle un precio_unitario en específico a las columas
    while($renglon = mysqli_fetch_assoc($resultadoConsulta) )
    {
        // QUITAR LOS CORCHETES
        $DatosProductos = array(
            //escribir las variables IGUALES como aparecen los campos en la tabla
            'IDProducto'=>$renglon['IDProducto'],
            'nombre'=>$renglon['nombre'],
            'precio_unitario'=>$renglon['precio_unitario']
            //EL ULTIMO NO LLEVA COMA 

        );//arreglo cerrado NO BORRAR
            //=> significa asignar el valor/dato que se encuenta en la celda
    }//fin while

}//fin condición

//mostrar la información de mi tabla
print_r($DatosProductos);

?>

<h2>fomulario Modificar de Productos</h2>
<!-- Creación de un formulario --> 
<!-- para enviar información a la Base de datos --> 

<form name="formProductos" id="formProductos" action="Productos/updateProductos.php" method="POST" >
	<label>IDProducto*</label>
	<input type="text" name="txtIDProducto" id="txtIDProducto" value="<?=$DatosProductos['IDProducto']?>" required  />
    <input type="hiden" name="txtIDProducto" id="txtIDProducto" value="<?=$DatosProductos['IDProducto']?>" required  />
	</br>
	
	<label>nombre*</label>
	<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosProductos['nombre']?>" required  />
	</br>
	
	<label>precio_unitario*</label>
	<input type="text" name="txtprecio_unitario" id="txtprecio_unitario" value="<?=$DatosProductos['precio_unitario']?>" required  />
	</br>

	
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
	
</form>