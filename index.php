<?php
// este es un comentario
//Angel Navarro

//asi se leen variables de los links
//esta es una variable PHP, todas las variables PHP emiezan con $
$accion = $_GET['accion'] ?? '';

//aqui se muestra el valor de la variable accion
echo "El valor de la varible accion es: ".$accion;

//asi se incluyen archivos externos o se combinan varios archivos php
include("menu.php");//FIJO

//CONTENIDO DINAMICO
switch($accion)
{
	/////////////////////////////////////

	case"verDivisas":
	  include("Divisas/listaDivisas.php");
	break;

	case"verFormularioDivisas":
		include("Divisas/formularioDivisas.php");
	  break;
	
	case"eliminarDivisas":
		include("Divisas/deleteDivisas.php");
	break;
	  
	case"ModificarDivisas":
		include("Divisas/formularioModificarDivisas.php");
	break;

	/////////////////////////////////////

	case"verMetodosPago":
	  include("MetodosPago/listaMetodosPago.php");
	break;

	case"verFormularioMetodosPago":
		include("MetodosPago/formularioMetodospago.php");
	  break;

	  case"eliminarMetodosPago":
		include("MetodosPago/deleteMetodosPago.php");
	break;

	case"ModificarMetodosPago":
		include("MetodosPago/formularioModificarMetodosPago.php");
	break;

	/////////////////////////////////////

	case"verPuestos":
		include("Puestos/listaPuestos.php");
	  break;
	  
	case"verFormularioPuestos":
		  include("Puestos/formularioPuestos.php");
		break;

	case"eliminarPuestos":
		include("Puestos/deletePuestos.php");
	break;
	  
	case"ModificarPuestos":
		include("Puestos/formularioModificarPuestos.php");
	break;


	
		/////////////////////////////////////

	case"verEntregasDomicilio":
		include("EntregasDomicilio/listaEntregasDomicilio.php");
		break;
	  
	case"verFormularioEntregasDomicilio":
			include("EntregasDomicilio/formularioEntregasDomicilio.php");
		break;

		case"eliminarEntregasDomicilio":
			include("EntregasDomicilio/deleteEntregasDomicilio.php");
		break;

	case"ModificarEntregasDomicilio":
		include("EntregasDomicilio/formularioModificarEntregasDomicilio.php");
	break;
		  
		/////////////////////////////////////

	case"verProductos":
	  include("Productos/listaProductos.php");
	break;

	case"verFormularioProductos":
		include("Productos/FormularioProductos.php");
	  break;

	  case"eliminarProductos":
		include("Productos/deleteProductos.php");
	break;

	case"ModificarProductos":
		include("Productos/formularioModificarProductos.php");
	break;
	
		/////////////////////////////////////


		case"verTiposProductos":
			include("TiposProductos/listaTiposProductos.php");
		  break;
	  
		  case"verFormularioTiposProductos":
			  include("TiposProductos/FormularioTiposProductos.php");
			break;

			case"eliminarTiposProductos":
				include("TiposProductos/deleteTiposProductos.php");
			break;
		
		case"ModificarTiposProductos":
		include("TiposProductos/formularioModificarTiposProductos.php");
	break;

		
		/////////////////////////////////////
	case"verValoraciones":
	  include("Valoraciones/listaValoraciones.php");
	break;

	case"verFormularioValoraciones":
		include("Valoraciones/formularioValoraciones.php");
	  break;

	  case"eliminarValoraciones":
		include("Valoraciones/deleteValoraciones.php");
	break;

	case"ModificarValoraciones":
		include("Valoraciones/formularioModificarValoraciones.php");
	break;

	/////////////////////////////////////

case"verEnvoltorios":
	  include("Envoltorios/listaEnvoltorios.php");
	break;

	case"verFormularioEnvoltorios":
		include("Envoltorios/formularioEnvoltorios.php");
	  break;
	  
	  case"eliminarEnvoltorios":
		include("Envoltorios/deleteEnvoltorios.php");
	break;

	case"ModificarEnvoltorios":
		include("Envoltorios/formularioModificarEnvoltorios.php");
	break;

/////////////////////////////////////

	case"verDirecciones":
	  include("Direcciones/listaDirecciones.php");
	break;

	case"verFormularioDirecciones":
		include("Direcciones/formularioDirecciones.php");
	  break;

	  case"eliminarDirecciones":
		include("Direcciones/deleteDirecciones.php");
	break;

	case"ModificarDirecciones":
		include("Direcciones/formularioModificarDirecciones.php");
	break;


	/////////////////////////////////////

	case"verProveedores":
	  include("Proveedores/listaProveedores.php");
	break;

	case"verFormularioProveedores":
		include("Proveedores/formularioProveedores.php");
	  break;

	  case"eliminarProveedores":
		include("Proveedores/deleteProveedores.php");
	break;

	case"ModificarProveedores":
		include("Proveedores/formularioModificarProveedores.php");
	break;
	
	
		
	     
	default:
	  include("home.php");
	break;
	      
}




include("piedepagina.php");

?>	  



dsdjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjj