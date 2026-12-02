<h2>Formulario Registrar Entregas a Domicilio<h/2>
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

<form name="formRegistrarEntregas" id="formRegistrarEntregasDomicilio" action="EntregasDomicilio/insertEntregasDomicilio.php" method="POST" >
     <label>Fecha*</label>
	 <input type="date"  name="txtfecha" id="txtfecha" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>hora*</label>
	 <input type="time"  name="txthora" id="txthora" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>estado*</label>
	 <input type="text"  name="txtestado" id="txtestado" required />
	 </br> <!-- salto de renglon -->
	 
	 <!-- Boton para enviar los datos -->
	 <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar/Enviar" />

</form>