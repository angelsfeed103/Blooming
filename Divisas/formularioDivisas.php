<h2>Formulario Registrar Divisas<h/2>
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

<form name="formRegistrarDivisas" id="formRegistrarDivisas" action="Divisas/insertDivisas.php" method="POST" >
     <label>Moneda Origen*</label>
	 <input type="text"  name="txtmoneda_origen" id="txtmoneda_origen" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>Moneda Destino*</label>
	 <input type="text"  name="txtmoneda_destino" id="txtmoneda_destino" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>Valor Cambio*</label>
	 <input type="decimal"  name="txtvalor_cambio" id="txtvalor_cambio" required />
	 </br> <!-- salto de renglon -->

	 <label>Fecha Cambio*</label>
	 <input type="date"  name="txtfecha_cambio" id="txtfecha_cambio" required />
	 </br> <!-- salto de renglon -->
	 
	 <!-- Boton para enviar los datos -->
	 <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar/Enviar" />

</form>