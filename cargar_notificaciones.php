<?php

include('connect.php');



if ($_SESSION["idUsuario"] == false) {

	header("Location: index.php");
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />



	<script>
		//IS-20
		//Agregamos condiciones nuevas
		function editar_aviso(aviso, estado, id) {

			if (estado == 0 && (aviso != 'permisoSiniestrosEmail' && aviso != 'avisoEstadoEmail' && aviso != 'avisoLogisticaEmail' && aviso != 'avisoLlegadasNotasEmail' && aviso != 'avisoEnviosPendientesEmail' && aviso != 'avisoRecogidasPendientesEmail' && aviso != 'avisoDevolucionesEmail' && aviso != 'avisoGestionIncidenciaEmail' && aviso != 'permisoNotificacionesAduanasEmail')) {
				document.getElementById(id).style.background = "url(img/info.png) no-repeat 97% center";
				document.getElementById(id).style.color = "#1ac1f0";
			} else if (estado == 1 && (aviso != 'permisoSiniestrosEmail' && aviso != 'avisoEstadoEmail' && aviso != 'avisoLogisticaEmail' && aviso != 'avisoLlegadasNotasEmail' && aviso != 'avisoEnviosPendientesEmail' && aviso != 'avisoRecogidasPendientesEmail' && aviso != 'avisoDevolucionesEmail' && aviso != 'avisoGestionIncidenciaEmail' && aviso != 'permisoNotificacionesAduanasEmail')) {
				document.getElementById(id).classList.remove('boton_redondeado2');
				document.getElementById(id).classList.add('boton_redondeado2_activado');
			}

			if (estado == true) {
				estado = 1;
			} else if (estado == false) {
				estado = 0;
			}

			var parametros = {
				"aviso": aviso,
				"estado": estado
			}

			$.ajax({
				data: parametros,
				url: 'editar_aviso.php',
				type: 'post',
				success: function(response) {
					cargar_notificaciones();
				}
			});
		}
	</script>





	<?php

	$idUsuario = $_SESSION["idUsuario"];




	// IS-20
	//Agregamos nuevso permisos a la query (33 y 34)
	$consulta = "SELECT avisoIncidencia, 
						avisoPendiente, 
						avisoEnTransito, 
						avisoEnAduana, 
						avisoEnReparto, 
						avisoEntregaParcial, 
						avisoPuntoRecogida, 
						avisoEntregado, 
						avisoDevolucion, 
						avisoRecogidaAgencia, 
						avisoRecanalizado, 
						avisoRecanalizadoSiniestro, 
						avisoNoRecanalizado, 
						avisoRetorno, 
						avisoAnulado, 
						avisoExpedicionIncompleta, 
						avisoFactura, 
						avisoStockMinimo, 
						avisoStockMaximo, 
						avisoAprobacion, 
						avisoIncidenciaEmail, 
						avisoEstadoEmail, 
						avisoLogisticaEmail, 
						avisoLlegadasNotas, 
						avisoLlegadasNotasEmail, 
						avisoEnviosPendientes, 
						avisoEnviosPendientesEmail, 
						avisoRecogidasPendientes, 
						avisoRecogidasPendientesEmail, 
						avisoDevoluciones, 
						avisoDevolucionesEmail, 
						avisoGestionIncidencia, 
						avisoGestionIncidenciaEmail,
						permisoSiniestros,
						permisoSiniestrosEmail,
						permisoNotificacionesAduanas,
						permisoNotificacionesAduanasEmail
					FROM clientesusuarios 
					WHERE idUsuario='$idUsuario'";

	$result = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($result)) {
		if ($_SESSION["permisoEnvios"] == "N" && $_SESSION["permisoFacturacion"] == "N" && $_SESSION["permisoControlStock"] == "N") {

	?>



			<div style="width:100%; float:left; text-align:center; margin-top:30px;"><img src="img/alerta3.png" width="79" height="79" /></div>

			<div style="width:100%; float:left; text-align:center; margin-top:25px; font-family:'negrita', 'negritaIE'; font-size: 18px">No tiene permisos para acceder a esta sección</div>



		<?php

		} else {

		?>

			<div style="float:left; width:100%;">No queremos ser pesados, así que te damos la opción de activar y desactivar las diferentes notificaciones que solemos enviar. Activa las notificaciones que quieres recibir en el área cliente clicando encima de la casilla. También podrás recibir las notificaciones por email.</div>

		<?php

		}









		if ($_SESSION["permisoEnvios"] == "S" && $_SESSION["permisoNuevoAlbaran"] == "S") {

		?>



			<div style="width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; float:left; margin-top:25px;">Estados de envíos</div>

			<?php



			if ($pos[1] == 1) {

			?>

				<div id="notificacion_pendiente_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoPendiente', '0', 'notificacion_pendiente_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendiente</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_pendiente_activo').style.display = 'none'; document.getElementById('notificacion_pendiente_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_pendiente_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendiente</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_pendiente_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_pendiente_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el envío ha sido registrado en el sistema ​y se encuentra pendiente de activación.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_pendiente" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoPendiente', '1', 'notificacion_pendiente')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendiente</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_pendiente').style.display = 'none'; document.getElementById('notificacion_pendiente_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_pendiente_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendiente</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_pendiente_descripcion').style.display = 'none'; document.getElementById('notificacion_pendiente').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el envío ha sido registrado en el sistema ​y se encuentra pendiente de activación.</div>

				</div>

			<?php

			}



			if ($pos[2] == 1) {

			?>

				<div id="notificacion_transito_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoEnTransito', '0', 'notificacion_transito_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En tránsito</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_transito_activo').style.display = 'none'; document.getElementById('notificacion_transito_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_transito_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En tránsito</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_transito_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_transito_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete está viajando desde la oficina de origen a la de destino.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_transito" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoEnTransito', '1', 'notificacion_transito')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En tránsito</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_transito').style.display = 'none'; document.getElementById('notificacion_transito_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_transito_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En tránsito</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_transito_descripcion').style.display = 'none'; document.getElementById('notificacion_transito').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete está viajando desde la oficina de origen a la de destino.</div>

				</div>

			<?php

			}





			if ($pos[3] == 1) {

			?>

				<div id="notificacion_aduana_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoEnAduana', '0', 'notificacion_aduana_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En aduana</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_aduana_activo').style.display = 'none'; document.getElementById('notificacion_aduana_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_aduana_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En aduana</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_aduana_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_aduana_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos esta notificación cuando un envío requiere adjuntar documentación en el portal de aduanas.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_aduana" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoEnAduana', '1', 'notificacion_aduana')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En aduana</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_aduana').style.display = 'none'; document.getElementById('notificacion_aduana_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_aduana_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En aduana</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_aduana_descripcion').style.display = 'none'; document.getElementById('notificacion_aduana').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos esta notificación cuando un envío requiere adjuntar documentación en el portal de aduanas.</div>

				</div>

			<?php

			}





			if ($pos[4] == 1) {

			?>

				<div id="notificacion_reparto_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoEnReparto', '0', 'notificacion_reparto_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En reparto</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_reparto_activo').style.display = 'none'; document.getElementById('notificacion_reparto_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_reparto_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En reparto</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_reparto_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_reparto_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete ya ha salido de la oficina y será entregado durante el día.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_reparto" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoEnReparto', '1', 'notificacion_reparto')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En reparto</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_reparto').style.display = 'none'; document.getElementById('notificacion_reparto_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_reparto_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En reparto</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_reparto_descripcion').style.display = 'none'; document.getElementById('notificacion_reparto').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete ya ha salido de la oficina y será entregado durante el día.</div>

				</div>

			<?php

			}





			if ($pos[5] == 1) {

			?>

				<div id="notificacion_parcial_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoEntregaParcial', '0', 'notificacion_parcial_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Entrega parcial</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_parcial_activo').style.display = 'none'; document.getElementById('notificacion_parcial_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_parcial_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Entrega parcial</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_parcial_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_parcial_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete entregado forma parte de un pedido con múltiples entregas</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_parcial" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoEntregaParcial', '1', 'notificacion_parcial')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Entrega parcial</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_parcial').style.display = 'none'; document.getElementById('notificacion_parcial_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_parcial_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Entrega parcial</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_parcial_descripcion').style.display = 'none'; document.getElementById('notificacion_parcial').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete entregado forma parte de un pedido con múltiples entregas</div>

				</div>

			<?php

			}





			if ($pos[6] == 1) {

			?>

				<div id="notificacion_punto_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoPuntoRecogida', '0', 'notificacion_punto_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En punto de recogida</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_punto_activo').style.display = 'none'; document.getElementById('notificacion_punto_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_punto_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En punto de recogida</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_punto_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_punto_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete se encuentra disponible en el punto de recogida acordado.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_punto" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoPuntoRecogida', '1', 'notificacion_punto')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En punto de recogida</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_punto').style.display = 'none'; document.getElementById('notificacion_punto_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_punto_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">En punto de recogida</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_punto_descripcion').style.display = 'none'; document.getElementById('notificacion_punto').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete se encuentra disponible en el punto de recogida acordado.</div>

				</div>

			<?php

			}















			if ($pos[7] == 1) {

			?>

				<div id="notificacion_entrega_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoEntregado', '0', 'notificacion_entrega_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Entregado</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_entrega_activo').style.display = 'none'; document.getElementById('notificacion_entrega_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_entrega_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Entregado</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_entrega_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_entrega_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete ha sido entregado en su destino.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_entrega" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoEntregado', '1', 'notificacion_entrega')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Entregado</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_entrega').style.display = 'none'; document.getElementById('notificacion_entrega_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_entrega_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Entregado</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_entrega_descripcion').style.display = 'none'; document.getElementById('notificacion_entrega').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete ha sido entregado en su destino.</div>

				</div>

			<?php

			}



			if ($pos[8] == 1) {

			?>

				<div id="notificacion_devolucion_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoDevolucion', '0', 'notificacion_devolucion_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Devolución</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_devolucion_activo').style.display = 'none'; document.getElementById('notificacion_devolucion_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_devolucion_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Devolución</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_devolucion_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_devolucion_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete se encuentra de vuelta a su origen.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_devolucion" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoDevolucion', '1', 'notificacion_devolucion')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Devolución</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_devolucion').style.display = 'none'; document.getElementById('notificacion_devolucion_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_devolucion_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Devolución</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_devolucion_descripcion').style.display = 'none'; document.getElementById('notificacion_devolucion').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete se encuentra de vuelta a su origen.</div>

				</div>

			<?php

			}





			if ($pos[9] == 1) {

			?>

				<div id="notificacion_agencia_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoRecogidaAgencia', '0', 'notificacion_agencia_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recogida en agencia</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_agencia_activo').style.display = 'none'; document.getElementById('notificacion_agencia_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_agencia_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recogida en agencia</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_agencia_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_agencia_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete se puede pasar a recoger en la agencia más cercana.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_agencia" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoRecogidaAgencia', '1', 'notificacion_agencia')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recogida en agencia</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_agencia').style.display = 'none'; document.getElementById('notificacion_agencia_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_agencia_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recogida en agencia</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_agencia_descripcion').style.display = 'none'; document.getElementById('notificacion_agencia').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete se puede pasar a recoger en la agencia más cercana.</div>

				</div>

			<?php

			}





			if ($pos[10] == 1) {

			?>

				<div id="notificacion_recanalizado_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoRecanalizado', '0', 'notificacion_recanalizado_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recanalizado</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_recanalizado_activo').style.display = 'none'; document.getElementById('notificacion_recanalizado_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_recanalizado_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recanalizado</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_recanalizado_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_recanalizado_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete ha sufrido una incidencia y se encuentra reprogramado y pendiente de ser entregado nuevamente.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_recanalizado" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoRecanalizado', '1', 'notificacion_recanalizado')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recanalizado</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_recanalizado').style.display = 'none'; document.getElementById('notificacion_recanalizado_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_recanalizado_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recanalizado</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_recanalizado_descripcion').style.display = 'none'; document.getElementById('notificacion_recanalizado').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete ha sufrido una incidencia y se encuentra reprogramado y pendiente de ser entregado nuevamente.</div>

				</div>

			<?php

			}





			if ($pos[11] == 1) {

			?>

				<div id="notificacion_recanalizado_siniestro_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoRecanalizadoSiniestro', '0', 'notificacion_recanalizado_siniestro_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recanalizado por siniestro</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_recanalizado_siniestro_activo').style.display = 'none'; document.getElementById('notificacion_recanalizado_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_recanalizado_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recanalizado por siniestro</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_recanalizado_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_recanalizado_siniestro_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete sufrió un siniestro durante el envío (rotura, robo, extravío..) y se encuentra reprogramado para su devolución al origen.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_recanalizado_siniestro" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoRecanalizadoSiniestro', '1', 'notificacion_recanalizado_siniestro')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recanalizado por siniestro</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_recanalizado_siniestro').style.display = 'none'; document.getElementById('notificacion_recanalizado_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_recanalizado_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recanalizado por siniestro</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_recanalizado_descripcion').style.display = 'none'; document.getElementById('notificacion_recanalizado_siniestro').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete sufrió un siniestro durante el envío (rotura, robo, extravío..) y se encuentra reprogramado para su devolución al origen.</div>

				</div>

			<?php

			}





			if ($pos[12] == 1) {

			?>

				<div id="notificacion_no_recanalizado_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoNoRecanalizado', '0', 'notificacion_no_recanalizado_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">No realizado</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_no_recanalizado_activo').style.display = 'none'; document.getElementById('notificacion_no_recanalizado_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_no_recanalizado_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">No recanalizado</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_no_recanalizado_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_no_recanalizado_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete se encuentra a la espera de reprogramación para un nuevo envío después de haber sufrido incidencia.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_no_recanalizado" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoNoRecanalizado', '1', 'notificacion_no_recanalizado')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">No realizado</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_no_recanalizado').style.display = 'none'; document.getElementById('notificacion_no_recanalizado_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_no_recanalizado_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">No recanalizado</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_no_recanalizado_descripcion').style.display = 'none'; document.getElementById('notificacion_no_recanalizado').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete se encuentra a la espera de reprogramación para un nuevo envío después de haber sufrido incidencia.</div>

				</div>

			<?php

			}













			if ($pos[13] == 1) {

			?>

				<div id="notificacion_retorno_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoRetorno', '0', 'notificacion_retorno_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Retornado</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_retorno_activo').style.display = 'none'; document.getElementById('notificacion_retorno_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_retorno_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Retornado</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_retorno_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_retorno_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete se encuentra viajando de nuevo a su origen.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_retorno" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoRetorno', '1', 'notificacion_retorno')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Retornado</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_retorno').style.display = 'none'; document.getElementById('notificacion_retorno_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_retorno_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Retornado</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_retorno_descripcion').style.display = 'none'; document.getElementById('notificacion_retorno').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el paquete se encuentra viajando de nuevo a su origen.</div>

				</div>

			<?php

			}





			if ($pos[14] == 1) {

			?>

				<div id="notificacion_anulado_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoAnulado', '0', 'notificacion_anulado_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Anulado</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_anulado_activo').style.display = 'none'; document.getElementById('notificacion_anulado_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_anulado_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Anulado</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_anulado_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_anulado_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el envío ha sido eliminado del sistema.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_anulado" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoAnulado', '1', 'notificacion_anulado')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Anulado</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_anulado').style.display = 'none'; document.getElementById('notificacion_anulado_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_anulado_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Anulado</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_anulado_descripcion').style.display = 'none'; document.getElementById('notificacion_anulado').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el envío ha sido eliminado del sistema.</div>

				</div>

			<?php

			}





			if ($pos[15] == 1) {

			?>

				<div id="notificacion_incompleta_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoExpedicionIncompleta', '0', 'notificacion_incompleta_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Expedición incompleta</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_incompleta_activo').style.display = 'none'; document.getElementById('notificacion_incompleta_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_incompleta_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Expedición incompleta</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_incompleta_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_incompleta_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el envío está formado por varios bultos de los cuáles ​alguno ​de ellos no ha llegado a destino.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_incompleta" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoExpedicionIncompleta', '1', 'notificacion_incompleta')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Expedición incompleta</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_incompleta').style.display = 'none'; document.getElementById('notificacion_incompleta_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_incompleta_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Expedición incompleta</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_incompleta_descripcion').style.display = 'none'; document.getElementById('notificacion_incompleta').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el envío está formado por varios bultos de los cuáles ​alguno ​de ellos no ha llegado a destino.</div>

				</div>

			<?php

			}





			?>

			<div style="float:left; width:100%; margin-bottom:20px;"><input type="checkbox" <?php if ($pos[21] == "1") { ?> checked="checked" <?php } ?> name="notificacion_estados_email" id="notificacion_estados_email" onchange="editar_aviso('avisoEstadoEmail', document.getElementById('notificacion_estados_email').checked, '')" /><label class="label" style="width:190px;" for="notificacion_estados_email">Recibir también por email</label></div>

















			<div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>


			<div style="width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; float:left; margin-top:25px;">Envíos</div>

			<?php
			if ($pos[25] == 1) {

			?>

				<div id="notificacion_envios_pendientes" class="boton_redondeado2_activado" style="cursor:pointer">
					<div onclick="editar_aviso('avisoEnviosPendientes', '0', 'notificacion_envios_pendientes')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>
					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_envios_pendientes').style.display = 'none'; document.getElementById('notificacion_envios_pendientes_descripcion').style.display = 'block';">&nbsp;</div>
				</div>



				<div id="notificacion_envios_pendientes_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_envios_pendientes_descripcion').style.display = 'none'; document.getElementById('notificacion_envios_pendientes').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos esta notificación cuando un usuario realice un envío utilizando un tipo de servicio con restricción, deberemos aceptar o denegar el envío.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_envios_pendientes" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoEnviosPendientes', '1', 'notificacion_envios_pendientes')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_envios_pendientes').style.display = 'none'; document.getElementById('notificacion_envios_pendientes_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_envios_pendientes_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_envios_pendientes_descripcion').style.display = 'none'; document.getElementById('notificacion_envios_pendientes').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos esta notificación cuando un usuario realice un envío utilizando un tipo de servicio con restricción, deberemos aceptar o denegar el envío.</div>

				</div>

			<?php

			}


			if ($pos[35] == 1) {

			?>

				<div id="notificacion_aduana_pendientes" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('permisoNotificacionesAduanas', '0', 'notificacion_aduana_pendientes')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Aduana pendiente</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_aduana_pendientes_descripcion').style.display = 'block';document.getElementById('notificacion_aduana_pendientes').style.display = 'none';">&nbsp;</div>

				</div>



				<div id="notificacion_aduana_pendientes_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Aduana pendiente</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_aduana_pendientes_descripcion').style.display = 'none'; document.getElementById('notificacion_aduana_pendientes').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos esta notificación cuando un envío este pendiente de documentar en la sección de aduanas.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_aduana_pendientes" class="boton_redondeado2">

					<div onclick="editar_aviso('permisoNotificacionesAduanas', '1', 'notificacion_aduana_pendientes')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Aduana pendiente</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_aduana_pendientes').style.display = 'none'; document.getElementById('notificacion_aduana_pendientes_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_aduana_pendientes_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Aduana pendiente</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_aduana_pendientes_descripcion').style.display = 'none'; document.getElementById('notificacion_aduana_pendientes').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos esta notificación cuando un envío este pendiente de documentar en la sección de aduanas.</div>

				</div>

			<?php

			}
			?>



			<div style="float:left; width:100%; margin-bottom:20px;">
				<input type="checkbox" <?php if ($pos[26] == "1" || $pos[36] == "1") { ?> checked="checked" <?php } ?> name="notificacion_envios_pendientes_email" id="notificacion_envios_pendientes_email" onchange="editar_aviso('avisoEnviosPendientesEmail', document.getElementById('notificacion_envios_pendientes_email').checked, ''); 
								setTimeout(() => {
									editar_aviso('permisoNotificacionesAduanasEmail', document.getElementById('notificacion_envios_pendientes_email').checked, '')
								}, 200); " />
				<label class="label" style="width:190px;" for="notificacion_envios_pendientes_email">Recibir también por email</label>
			</div>



			<div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>
		<?php

		}






		if ($_SESSION["permisoRecogidas"] == "S") {
		?>


			<div style="width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; float:left; margin-top:25px;">Recogidas</div>

			<?php


			if ($pos[27] == 1) {

			?>

				<div id="notificacion_recogidas_pendientes" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoRecogidasPendientes', '0', 'notificacion_recogidas_pendientes')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_recogidas_pendientes').style.display = 'none'; document.getElementById('notificacion_recogidas_pendientes_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_recogidas_pendientes_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_recogidas_pendientes_descripcion').style.display = 'none'; document.getElementById('notificacion_recogidas_pendientes').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos esta notificación cuando un usuario realice una recogida utilizando un tipo de servicio con restricción, deberemos aceptar o denegar la recogida.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_recogidas_pendientes" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoRecogidasPendientes', '1', 'notificacion_recogidas_pendientes')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_recogidas_pendientes').style.display = 'none'; document.getElementById('notificacion_recogidas_pendientes_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_recogidas_pendientes_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_recogidas_pendientes_descripcion').style.display = 'none'; document.getElementById('notificacion_recogidas_pendientes').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos esta notificación cuando un usuario realice una recogida utilizando un tipo de servicio con restricción, deberemos aceptar o denegar la recogida.</div>

				</div>

			<?php

			}
			?>



			<div style="float:left; width:100%; margin-bottom:20px;"><input type="checkbox" <?php if ($pos[28] == "1") { ?> checked="checked" <?php } ?> name="notificacion_recogidas_pendientes_email" id="notificacion_recogidas_pendientes_email" onchange="editar_aviso('avisoRecogidasPendientesEmail', document.getElementById('notificacion_recogidas_pendientes_email').checked, '')" /><label class="label" style="width:190px;" for="notificacion_recogidas_pendientes_email">Recibir también por email</label></div>



			<div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>
		<?php
		}

		?>

		<?php

		if ($_SESSION["permisoDevoluciones"] == 1) {
		?>
			<div style="width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; float:left; margin-top:25px;">Devoluciones</div>

			<?php


			if ($pos[29] == 1) {

			?>

				<div id="notificacion_devoluciones_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoDevoluciones', '0', 'notificacion_devoluciones_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva devolución</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_devoluciones_activo').style.display = 'none'; document.getElementById('notificacion_devoluciones_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_devoluciones_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva devolución</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_devoluciones_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_devoluciones_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos una notificación cada vez que un cliente solicite una devolución.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_devoluciones" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoDevoluciones', '1', 'notificacion_devoluciones')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva devolución</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_devoluciones').style.display = 'none'; document.getElementById('notificacion_devoluciones_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_devoluciones_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva devolución</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_devoluciones_descripcion').style.display = 'none'; document.getElementById('notificacion_devoluciones').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos una notificación cada vez que un cliente solicite una devolución.</div>

				</div>

			<?php

			}
			?>



			<div style="float:left; width:100%; margin-bottom:20px;"><input type="checkbox" <?php if ($pos[30] == "1") { ?> checked="checked" <?php } ?> name="notificacion_devoluciones_email" id="notificacion_devoluciones_email" onchange="editar_aviso('avisoDevolucionesEmail', document.getElementById('notificacion_devoluciones_email').checked, '')" /><label class="label" style="width:190px;" for="notificacion_devoluciones_email">Recibir también por email</label></div>
		<?php
		}
		?>

		<div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>
		<?php














		if ($_SESSION["tipoUsuario"] == "Administrador" || $_SESSION["permisoLlegadas"] == 1) {
		?>

			<div style="width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; float:left; margin-top:25px;">Llegadas</div>

			<?php


			if ($pos[23] == 1) {

			?>

				<div id="notificacion_llegadas_notas_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoLlegadasNotas', '0', 'notificacion_llegadas_notas_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Notas</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_llegadas_notas_activo').style.display = 'none'; document.getElementById('notificacion_llegadas_notas_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_llegadas_notas_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Notas</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_llegadas_notas_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_llegadas_notas_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos una notificación cada vez que un usuario cree una nota en una llegada.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_llegadas_notas" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoLlegadasNotas', '1', 'notificacion_llegadas_notas')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Notas</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_llegadas_notas').style.display = 'none'; document.getElementById('notificacion_llegadas_notas_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_llegadas_notas_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Notas</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_llegadas_notas_descripcion').style.display = 'none'; document.getElementById('notificacion_llegadas_notas').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos una notificación cada vez que un usuario cree una nota en una llegada.</div>

				</div>

			<?php

			}
			?>



			<div style="float:left; width:100%; margin-bottom:20px;"><input type="checkbox" <?php if ($pos[24] == "1") { ?> checked="checked" <?php } ?> name="notificacion_llegadas_notas_email" id="notificacion_llegadas_notas_email" onchange="editar_aviso('avisoLlegadasNotasEmail', document.getElementById('notificacion_llegadas_notas_email').checked, '')" /><label class="label" style="width:190px;" for="notificacion_llegadas_notas_email">Recibir también por email</label></div>



			<div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>
		<?php
		}











		if ($_SESSION["permisoControlStock"] == "S") {



		?>

			<div style="width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; float:left; margin-top:25px;">Logística</div>

			<?php



			if ($_SESSION["tipoUsuario"] == "Administrador") {



				if ($pos[17] == 1) {

			?>

					<div id="notificacion_stock_minimo_activo" class="boton_redondeado2_activado" style="cursor:pointer">

						<div onclick="editar_aviso('avisoStockMinimo', '0', 'notificacion_stock_minimo_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Stock mínimo</div>

						<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_stock_minimo_activo').style.display = 'none'; document.getElementById('notificacion_stock_minimo_activo_descripcion').style.display = 'block';">&nbsp;</div>

					</div>



					<div id="notificacion_stock_minimo_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

						<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Stock mínimo</div>

						<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_stock_minimo_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_stock_minimo_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

						<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el producto esta por debajo del stock mínimo indicado.</div>

					</div>

				<?php

				} else {

				?>

					<div id="notificacion_stock_minimo" class="boton_redondeado2">

						<div onclick="editar_aviso('avisoStockMinimo', '1', 'notificacion_stock_minimo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Stock mínimo</div>

						<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_stock_minimo').style.display = 'none'; document.getElementById('notificacion_stock_minimo_descripcion').style.display = 'block';">&nbsp;</div>

					</div>



					<div id="notificacion_stock_minimo_descripcion" class="boton_redondeado2_descripcion">

						<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Stock mínimo</div>

						<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_stock_minimo_descripcion').style.display = 'none'; document.getElementById('notificacion_stock_minimo').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

						<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el producto esta por debajo del stock mínimo indicado.</div>

					</div>

				<?php

				}







				if ($pos[18] == 1) {

				?>

					<div id="notificacion_stock_maximo_activo" class="boton_redondeado2_activado" style="cursor:pointer">

						<div onclick="editar_aviso('avisoStockMaximo', '0', 'notificacion_stock_maximo_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Sobre stock</div>

						<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_stock_maximo_activo').style.display = 'none'; document.getElementById('notificacion_stock_maximo_activo_descripcion').style.display = 'block';">&nbsp;</div>

					</div>



					<div id="notificacion_stock_maximo_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

						<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Sobre stock</div>

						<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_stock_maximo_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_stock_maximo_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

						<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el producto tiene una cantidad superior almacenada del stock maximo indicado.</div>

					</div>

				<?php

				} else {

				?>

					<div id="notificacion_stock_maximo" class="boton_redondeado2">

						<div onclick="editar_aviso('avisoStockMaximo', '1', 'notificacion_stock_maximo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Sobre stock</div>

						<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_stock_maximo').style.display = 'none'; document.getElementById('notificacion_stock_maximo_descripcion').style.display = 'block';">&nbsp;</div>

					</div>



					<div id="notificacion_stock_maximo_descripcion" class="boton_redondeado2_descripcion">

						<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Sobre stock</div>

						<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_stock_maximo_descripcion').style.display = 'none'; document.getElementById('notificacion_stock_maximo').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

						<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que el producto tiene una cantidad superior almacenada del stock maximo indicado.</div>

					</div>

				<?php

				}
			}









			if ($pos[19] == 1) {

				?>

				<div id="notificacion_aprobacion_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoAprobacion', '0', 'notificacion_aprobacion_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_aprobacion_activo').style.display = 'none'; document.getElementById('notificacion_aprobacion_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_aprobacion_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_aprobacion_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_aprobacion_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos esta notificación cuando un usuario realice un pedido demandando más material del que tiene marcado por un limite antes configurado, deberemos aceptar o denegar el pedido.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_aprobacion" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoAprobacion', '1', 'notificacion_aprobacion')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_aprobacion').style.display = 'none'; document.getElementById('notificacion_aprobacion_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_aprobacion_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Pendientes de aprobación</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_aprobacion_descripcion').style.display = 'none'; document.getElementById('notificacion_aprobacion').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Recibiremos esta notificación cuando un usuario realice un pedido demandando más material del que tiene marcado por un limite antes configurado, deberemos aceptar o denegar el pedido.</div>

				</div>

			<?php

			}





			?>

			<div style="float:left; width:100%; margin-bottom:20px;"><input type="checkbox" <?php if ($pos[22] == "1") { ?> checked="checked" <?php } ?> name="notificacion_logistica_email" id="notificacion_logistica_email" onchange="editar_aviso('avisoLogisticaEmail', document.getElementById('notificacion_logistica_email').checked, '')" /><label class="label" style="width:190px;" for="notificacion_logistica_email">Recibir también por email</label></div>



			<div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>



		<?php

		}















		if ($_SESSION["permisoFacturacion"] == "S") {

		?>





			<div style="width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; float:left; margin-top:25px;">Facturación</div>

			<?php



			if ($pos[16] == 1) {

			?>

				<div id="notificacion_factura_activo" class="boton_redondeado2_activado" style="cursor:pointer">

					<div onclick="editar_aviso('avisoFactura', '0', 'notificacion_factura_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva factura disponible</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_factura_activo').style.display = 'none'; document.getElementById('notificacion_factura_activo_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_factura_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva factura disponible</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_factura_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_factura_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que la última factura ya está disponible en el perfil del área cliente.</div>

				</div>

			<?php

			} else {

			?>

				<div id="notificacion_factura" class="boton_redondeado2">

					<div onclick="editar_aviso('avisoFactura', '1', 'notificacion_factura')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva factura disponible</div>

					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_factura').style.display = 'none'; document.getElementById('notificacion_factura_descripcion').style.display = 'block';">&nbsp;</div>

				</div>



				<div id="notificacion_factura_descripcion" class="boton_redondeado2_descripcion">

					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva factura disponible</div>

					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_factura_descripcion').style.display = 'none'; document.getElementById('notificacion_factura').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>

					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Indica que la última factura ya está disponible en el perfil del área cliente.</div>

				</div>

		<?php

			}
		} ?>
		<div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>

		<?php
		if ($_SESSION['permisoNotificacionesGestiones'] == 1) {
		?>
			<div style="width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; float:left; margin-top:25px;">Gestiones</div>
			<?php
			if ($pos[31] == 1) {
			?>
				<div id="notificacion_gestionIncidencia_activo" class="boton_redondeado2_activado" style="cursor:pointer">
					<div onclick="editar_aviso('avisoGestionIncidencia', '0', 'notificacion_gestionIncidencia_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva gestión</div>
					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_gestionIncidencia_activo').style.display = 'none'; document.getElementById('notificacion_gestionIncidencia_activo_descripcion').style.display = 'block';">&nbsp;</div>
				</div>

				<div id="notificacion_gestionIncidencia_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">
					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva gestión</div>
					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_gestionIncidencia_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_gestionIncidencia_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>
					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Crearemos una nueva gestión en el apartado notificaciones referente a tus envíos</div>
				</div>
			<?php
			} else {
			?>
				<div id="notificacion_gestionIncidencia" class="boton_redondeado2">
					<div onclick="editar_aviso('avisoGestionIncidencia', '1', 'notificacion_gestionIncidencia')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva gestión</div>
					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_gestionIncidencia').style.display = 'none'; document.getElementById('notificacion_gestionIncidencia_descripcion').style.display = 'block';">&nbsp;</div>
				</div>

				<div id="notificacion_gestionIncidencia_descripcion" class="boton_redondeado2_descripcion">
					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nueva gestión</div>
					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_gestionIncidencia_descripcion').style.display = 'none'; document.getElementById('notificacion_gestionIncidencia').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>
					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Crearemos una nueva gestión en el apartado notificaciones referente a tus envíos.</div>
				</div>
			<?php
			}
			?>
			<div style="float:left; width:100%; margin-bottom:20px;"><input type="checkbox" <?php if ($pos[32] == 1) { ?> checked="checked" <?php } ?> name="notificacion_gestionIncidencia_email" id="notificacion_gestionIncidencia_email" onchange="editar_aviso('avisoGestionIncidenciaEmail', document.getElementById('notificacion_gestionIncidencia_email').checked, '')" /><label class="label" style="width:190px;" for="notificacion_gestionIncidencia_email">Recibir también por email</label></div>
		<?php
		}
		?>
		<div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>
		<?php
		if ($_SESSION['permisoNotificacionesSiniestros']) {
		?>
			<div style="width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; float:left; margin-top:25px;">Siniestros</div>
			<?php
			if ($pos[33] == 1) {
			?>
				<div id="notificacion_siniestro_activo" class="boton_redondeado2_activado" style="cursor:pointer">
					<div onclick="editar_aviso('permisoSiniestros', '0', 'notificacion_siniestro_activo')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nuevo siniestro</div>
					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_siniestro_activo').style.display = 'none'; document.getElementById('notificacion_siniestro_activo_descripcion').style.display = 'block';">&nbsp;</div>
				</div>

				<div id="notificacion_siniestro_activo_descripcion" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">
					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nuevo siniestro</div>
					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_siniestro_activo_descripcion').style.display = 'none'; document.getElementById('notificacion_siniestro_activo').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>
					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Crearemos un nuevo siniestro en el apartado notificaciones referente a tus envíos</div>
				</div>
			<?php
			} else {
			?>
				<div id="notificacion_siniestro" class="boton_redondeado2">
					<div onclick="editar_aviso('permisoSiniestros', '1', 'notificacion_siniestro')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nuevo siniestro</div>
					<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('notificacion_siniestro').style.display = 'none'; document.getElementById('notificacion_siniestro_descripcion').style.display = 'block';">&nbsp;</div>
				</div>
				<div id="notificacion_siniestro_descripcion" class="boton_redondeado2_descripcion">
					<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Nuevo siniestro</div>
					<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('notificacion_siniestro_descripcion').style.display = 'none'; document.getElementById('notificacion_siniestro').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>
					<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;">Crearemos un nuevo siniestro en el apartado notificaciones referente a tus envíos</div>
				</div>
			<?php
			}
			?>
			<div style="float:left; width:100%; margin-bottom:20px;">
				<input type="checkbox" <?php if ($pos[34] == "1") { ?> checked="checked" <?php } ?> name="notificacion_siniestro_email" id="notificacion_siniestro_email" onchange="editar_aviso('permisoSiniestrosEmail', document.getElementById('notificacion_siniestro_email').checked, '')" />
				<label class="label" style="width:190px;" for="notificacion_siniestro_email">Recibir también por email</label>
			</div>
			<div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>
	<?php
		}
	}
