<h2>Formulario Registrar Puestos<h/2>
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

<form name="formRegistrarPuestos" id="formRegistrarPuestos" action="Puestos/insertPuestos.php" method="POST" >
     <label>Nombre*</label>
	 <input type="text"  name="txtNombre" id="txtNombre" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>Salario*</label>
	 <input type="decimal"  name="txtSalario" id="txtSalario" required />
	 </br> <!-- salto de renglon -->
	 
	 <label>HorasLaborales*</label>
	 <input type="text"  name="txtHorasLaborales" id="txtHorasLaborales" required />
	 </br> <!-- salto de renglon -->
	 
	 <!-- Boton para enviar los datos -->
	 <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar/Enviar" />

</form>