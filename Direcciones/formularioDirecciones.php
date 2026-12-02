<h2>Formulario Registrar Direcciones<h/2>
<!-- Creae un formulario para enviar informacion -->
<!-- a la base de datos-->
<!-- Requisitos
    1.- Nombre del Formulario
    2.- Identificador de Formulario
    3.- Accion, el archivo PHP que ejecuta el INSERT
    4.- Metodo,  la forma de enviar la informacion, visible o invisible
    5.- Etiquetas para informar al ususario que se va a capturar
	6.- Cajas de texto, para capturar informacion
	7.- Boton de envio de datos
 -->

<form name="formRegistrarDirecciones" id="formRegistrarDirecciones" action="Direcciones/insertDirecciones.php" method="POST" >
     <label>Calle*</label>
	 <input type="text"  name="txtcalle" id="txtcalle" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>Numero*</label>
	 <input type="number"  name="txtnumero" id="txtnumero" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>Colonia*</label>
	 <input type="text"  name="txtcolonia" id="txtcolonia" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>Ciudad*</label>
	 <input type="text"  name="txtciudad" id="txtciudad" required />
	 </br> <!-- salto de renglon -->

	 <label>Estado*</label>
	 <input type="text"  name="txtestado" id="txtestado" required />
	 </br> <!-- salto de renglon -->

	 <label>Codigo Postal*</label>
	 <input type="number"  name="txtcodigo_postal" id="txtcodigo_postal" required />
	 </br> <!-- salto de renglon -->
	 
	
	 
	 
	 <!-- Boton para enviar los datos -->
	 <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar/Enviar" />

</form>
