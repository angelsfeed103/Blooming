<?php
$IDPuesto= $_GET['IDPuesto'];

echo "<br>El ID a modificar es: ".$IDPuesto;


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
$query = "SELECT IDPuesto, nombre, salario, horas_laborales FROM puestos WHERE IDPuesto= '$IDPuesto'";

//si hay un error salir de la ejecución
if(!$resultadoConsulta = mysqli_query($conexionBaseDatos,$query) )
{
    //salir de la ejecución y mostrar el tipo de error
    exit( mysqli_error($conexionBaseDatos) );
}

//crear un arreglo para guardar los datos
// y crear un ciclo para leer cada registro=renglón
$DatosPuestos = array();

if( mysqli_num_rows($resultadoConsulta)>0 )//si hay 1 registro o más guardar los datos en el arreglo
{
                    //darle un nombre en específico a las columas
    while($renglon = mysqli_fetch_assoc($resultadoConsulta) )
    {
        // QUITAR LOS CORCHETES
        $DatosPuestos = array(
            //escribir las variables IGUALES como aparecen los campos en la tabla
            'IDPuesto'=>$renglon['IDPuesto'],
            'nombre'=>$renglon['nombre'],
            'salario'=>$renglon['salario'],
            'horas_laborales'=>$renglon['horas_laborales'] //EL ULTIMO NO LLEVA COMA 

        );//arreglo cerrado NO BORRAR
            //=> significa asignar el valor/dato que se encuenta en la celda
    }//fin while

}//fin condición

//mostrar la información de mi tabla
print_r($DatosPuestos);


?>

<h2>fomulario Modificar de Puestos</h2>
<!-- Creación de un formulario --> 
<!-- para enviar información a la Base de datos --> 

<form name="formPuestos" id="formPuestos" action="Puestos/updatePuestos.php" method="POST" >
	<label>IDPuesto*</label>
	<input type="text" name="txtIDPuesto" id="txtIDPuesto" value="<?=$DatosPuestos['IDPuesto']?>" required  />
    <input type="hiden" name="txtIDPuesto" id="txtIDPuesto" value="<?=$DatosPuestos['IDPuesto']?>" required  />
	</br>
	
	<label>nombre*</label>
	<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosPuestos['nombre']?>" required  />
	</br>

    <label>salario*</label>
	<input type="text" name="txtsalario" id="txtsalario" value="<?=$DatosPuestos['salario']?>" required  />
	</br>
	
	<label>horas_laborales*</label>
	<input type="text" name="txthoras_laborales" id="txthoras_laborales" value="<?=$DatosPuestos['horas_laborales']?>" required  />
	</br>
	
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
	
</form>