<h2>Formulario Registrar Envoltorios<h/2>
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

<form name="formRegistrarEnvoltorios" id="formRegistrarEnvoltorios" action="Envoltorios/insertEnvoltorios.php" method="POST" >
     <label>Color*</label>
	 <input type="text"  name="txtcolor" id="txtcolor" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>Material*</label>
	 <input type="text"  name="txtmaterial" id="txtmaterial" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>Descripcion*</label>
	 <input type="text"  name="txtdescripcion" id="txtdescripcion" required />
	 </br> <!-- salto de renglon -->
	 
	 <!-- Boton para enviar los datos -->
	 <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar/Enviar" />

</form>