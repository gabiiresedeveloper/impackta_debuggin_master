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

	<script type="text/javascript" charset="utf-8">
		$(document).ready(function() {
			$('#tabla_direcciones').DataTable({
				paging: true,
				scrollX: true,
				"order": [
					[0, "desc"]
				], //ordena la busqueda por la fecha
				columnDefs: [{
					targets: 7,
					"orderable": false
				}]
			});


			$(document).ready(function() {
				$('#tabla_editar_usuarios').DataTable({
					paging: false,
					scrollX: false,
					scrollY: "305px",
					"order": [
						[0, "desc"]
					]
				});
			});


			$(document).click(function(e) {
				if (document.getElementById('menu_individual_direccion').style.display == "none") {} else {
					if (e.target.id != 'boton_mostrar_menu_individual_direccion' && e.target.id != 'menu_individual_direccion' && e.target.id != 'menu_individual_direccion_opciones' && e.target.id != 'menu_individual_direccion_editar' && e.target.id != 'menu_individual_direccion_eliminar') {
						$('#menu_individual_direccion').fadeOut();
						recogidaOld = 0;
					}
				}
			});
		});


		/**************************************************************
		 *							MENU DIRECCION
		 ***************************************************************/

		var direccionOld = 0
		var editarDireccionUsuarios = new Array();

		function mostrar_menu_direccion(direccion, top, left) {
			if (direccion != direccionOld) {
				var html = '';
				html = html + '<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
				html = html + '<div id="menu_individual_direccion_opciones" style="float:left; width:100%; background:#FFF">';
				html = html + '<div onclick="abrir_editar_direccion(\'' + direccion + '\')" id="menu_individual_direccion_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px;">Editar</div></div>';
				html = html + '<div onclick="borrar_direccion(\'' + direccion + '\')" id="menu_individual_direccion_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px;">Eliminar</div></div>';
				html = html + '</div>';


				top = top + 15;
				left = left - 165;


				document.getElementById('menu_individual_direccion').innerHTML = html;
				document.getElementById('menu_individual_direccion').style.top = top + "px";
				document.getElementById('menu_individual_direccion').style.left = left + "px";

				$('#menu_individual_direccion').fadeOut(0);
				$('#menu_individual_direccion').fadeIn();

				direccionOld = direccion;
			} else {
				$('#menu_individual_direccion').fadeOut();
				direccionOld = 0;
			}
		}



		/**************************************************************
		 *							BORRAR RECOGIDA
		 ***************************************************************/

		function borrar_direccion(direccion) {
			$('#menu_individual_direccion').fadeOut(0);

			if (confirm("¿Seguro que desea eliminar la direccion?")) {
				var parametros = {
					"idDireccion": direccion
				};

				$.ajax({
					data: parametros,
					url: 'borrar_direccion.php',
					type: 'post',
					success: function(response) {
						cargar_direcciones();
					}
				});
			}
		}



		/**************************************************************
		 *							ABRIR EDITAR DIRECCION
		 ***************************************************************/

		var editarDireccionEmail = "N";
		var editarDireccionSms = "N";

		function abrir_editar_direccion(direccion) {
			scroll_editar_direccion(0);

			$('#sombra').fadeIn(100);

			var parametros = {
				"idDireccion": direccion
			};

			$.ajax({
				data: parametros,
				url: 'cargar_direccion.php',
				type: 'post',
				success: function(response) {

					console.log(response);
					document.getElementById('editar_direccion_aviso_email').classList.remove('boton_redondeado_activado');
					document.getElementById('editar_direccion_aviso_email').className = 'boton_redondeado';

					document.getElementById('editar_direccion_aviso_sms').classList.remove('boton_redondeado_activado');
					document.getElementById('editar_direccion_aviso_sms').className = 'boton_redondeado';

					editarDireccionEtiqueta = new Array();

					document.getElementById('editar_id_direccion').value = direccion;
					document.getElementById('editar_direccion_pais').value = response[13].toUpperCase();
					document.getElementById('editar_direccion_destinatario').value = response[0];
					document.getElementById('editar_direccion_codigo').value = response[1];
					document.getElementById('editar_direccion_contacto').value = response[11];
					document.getElementById('editar_direccion_cp').value = response[2];
					document.getElementById('editar_direccion_poblacion').value = response[3];
					document.getElementById('editar_direccion_direccion').value = response[4];
					document.getElementById('editar_direccion_telefono').value = response[5];
					document.getElementById('editar_direccion_movil').value = response[6];
					document.getElementById('editar_direccion_email').value = response[7];
					document.getElementById('editar_direccion_observaciones').value = response[8];
					document.getElementById('editar_direccion_etiquetas').value = "";


					editarDireccionEmail = response[10];
					editarDireccionSms = response[9];

					if (editarDireccionEmail == "S")
						document.getElementById('editar_direccion_aviso_email').className = 'boton_redondeado_activado';

					if (editarDireccionSms == "S")
						document.getElementById('editar_direccion_aviso_sms').className = 'boton_redondeado_activado';


					editarDireccionEtiqueta = response[12];


					if (response[13].toUpperCase() != "ESPAÑA" && response[13].toUpperCase() != "PORTUGAL" && response[13].toUpperCase() != "ANDORRA")
						document.getElementById('editar_direccion_poblacion').readOnly = false;
					else
						document.getElementById('editar_direccion_poblacion').readOnly = true;



					dibujar_etiqueta('listado_editar_direccion_etiqueta');

					$.ajax({
						data: parametros,
						url: 'cargar_usuarios_tabla2.php',
						type: 'post',
						success: function(response) {
							$("#mostrar_usuarios_editar_direccion").html(response);

							$.ajax({
								data: parametros,
								url: 'marcar_usuarios_editar_direccion.php',
								type: 'post',
								success: function(response) {
									for (i = 0; i < response.length; i++) {
										document.getElementById('tabla_editar_usuarios_fila_' + response[i]).style.backgroundColor = "#1AC1F0";
										document.getElementById('tabla_editar_usuarios_fila_' + response[i]).style.color = "#FFF";

										editarDireccionUsuarios.push(response[i]);
									}

									$('#ventana_editar_direccion').delay(100);
									$('#ventana_editar_direccion').fadeIn(300);
								},
								dataType: "json"
							});
						}
					});


				},
				dataType: "json"
			});
		}



		/**************************************************************
		 *				EDITAR DIRECCION HABITUAL
		 ***************************************************************/

		function guardar_editar_direccion(idDireccion, destinatario, codigo, contacto, cp, poblacion, direccion, telefono, movil, email, observaciones, pais) {
			var paisCorrecto = false;

			var i = 0;

			while (i < paises.length && paisCorrecto == false) {
				if (paises[i][0].toUpperCase() == pais.toUpperCase()) {
					paisCorrecto = true;
				}

				i = i + 1;
			}


			if (destinatario.trim().length == 0 || cp.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0 || pais.trim().length == 0) {
				Swal.fire({
					text: "Debe indicar un país, destinatario, código postal, población y dirección"
				});
			} else if (paisCorrecto == false) {
				Swal.fire({
					text: "El país indicado es incorrecto"
				});
			} else {
				var parametros = {
					"idDireccion": idDireccion,
					"pais": pais,
					"destinatario": destinatario,
					"codigo": codigo,
					"contacto": contacto,
					"cp": cp,
					"poblacion": poblacion,
					"direccion": direccion,
					"telefono": telefono,
					"movil": movil,
					"email": email,
					"observaciones": observaciones,
					"aviso_email": editarDireccionEmail,
					"aviso_sms": editarDireccionSms,
					"etiquetas": JSON.stringify(editarDireccionEtiqueta),
					"usuarios": JSON.stringify(editarDireccionUsuarios)
				};

				$.ajax({
					data: parametros,
					url: 'editar_direccion_habitual.php',
					type: 'post',
					success: function(response) {
						cargar_etiquetas();
						cargar_estadisticas_direcciones();

						document.getElementById('editar_direccion_pais').value = "ESPAÑA";
						document.getElementById('editar_direccion_destinatario').value = "";
						document.getElementById('editar_direccion_codigo').value = "";
						document.getElementById('editar_direccion_contacto').value = "";
						document.getElementById('editar_direccion_cp').value = "";
						document.getElementById('editar_direccion_poblacion').value = "";
						document.getElementById('editar_direccion_direccion').value = "";
						document.getElementById('editar_direccion_telefono').value = "";
						document.getElementById('editar_direccion_movil').value = "";
						document.getElementById('editar_direccion_email').value = "";
						document.getElementById('editar_direccion_observaciones').value = "";
						document.getElementById('editar_direccion_etiquetas').value = "";

						editarDireccionEmail = "N";
						editarDireccionSms = "N";
						editarDireccionEtiqueta = new Array();

						document.getElementById('editar_direccion_aviso_email').classList.remove('boton_redondeado_activado');
						document.getElementById('editar_direccion_aviso_email').className = 'boton_redondeado';

						document.getElementById('editar_direccion_aviso_sms').classList.remove('boton_redondeado_activado');
						document.getElementById('editar_direccion_aviso_sms').className = 'boton_redondeado';

						dibujar_etiqueta('listado_editar_direccion_etiqueta');

						$('#ventana_editar_direccion').fadeOut(300);
						$('#sombra').delay(300);
						$('#sombra').fadeOut(100);

						scroll_editar_direccion(0);
					}
				});
			}
		}


		/****************************************************************************
						SCROLL EDITAR DIRECCION HABITUAL
		*****************************************************************************/

		function scroll_editar_direccion(margen) {
			$("#editar_direccion_scroll").animate({
				marginLeft: margen + "%"
			}, 500);
		}



		function seleccionar_editar_usuario(user) {
			var existe = false;
			var i = 0;

			while (i < editarDireccionUsuarios.length && existe == false) {
				if (editarDireccionUsuarios[i] == user) {
					existe = true
					editarDireccionUsuarios.splice(i, 1);
				}

				i = i + 1
			}


			if (existe == true) {
				document.getElementById('tabla_editar_usuarios_fila_' + user).style.backgroundColor = "";
				document.getElementById('tabla_editar_usuarios_fila_' + user).style.color = "";
			} else {
				document.getElementById('tabla_editar_usuarios_fila_' + user).style.backgroundColor = "#1AC1F0";
				document.getElementById('tabla_editar_usuarios_fila_' + user).style.color = "#FFF";

				editarDireccionUsuarios.push(user);
			}
		}
	</script>
	<style>
		#tabla_editar_usuarios_filter {
			display: none;
		}
	</style>

	<?php
	$idCliente = $_SESSION["idCliente"];

	$etiquetas = json_decode($_POST["etiquetas"], true);
	?>


	<!-- EDITAR DIRECCION -->
	<div class="ventana" id="ventana_editar_direccion" style="width:754px; height:577px; margin-left:-380px; margin-top:-290px; padding:15px;">
		<div style="float:left; width:100%">
			<div class="ventana_titulo">Dirección habitual</div>
			<div class="ventana_close" onclick="$('#ventana_editar_direccion').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100); scroll_editar_direccion(0);"><img src="img/close.png" width="20" height="20" /></div>
		</div>


		<div style="float:left; width:755px; overflow:hidden;">
			<div id="editar_direccion_scroll" style="float:left; width:200%">
				<div style="float:left; width:50%">
					<div style="float:left; width:500px; overflow:hidden;">
						<div style="float:left; width:100%; font-family:'negrita', 'negritaIE'">Datos del destintario</div>

						<input class="input" type="hidden" name="editar_id_direccion" id="editar_id_direccion" />


						<input class="input" type="text" name="editar_direccion_pais" id="editar_direccion_pais" placeholder="País" style="float:left; margin-top:20px; width:476px;" value="ESPAÑA" onKeyUp="if (event.keyCode == 13){                       seleccionar_pais_intro(this.value, 'listado_editar_direccion_buscar_pais') } else { buscar_paises(this.value, 'listado_editar_direccion_buscar_pais'); }" />
						<div id="listado_editar_direccion_buscar_pais" class="listado_busquedas" style="float:left; margin-top: 66px; width:496px; max-height: 256px; overflow: auto;"></div>


						<input class="input" type="text" name="editar_direccion_destinatario" id="editar_direccion_destinatario" placeholder="Destinatario" style="width:324px; float:left; margin-top:20px" onkeyup="if(event.keyCode == 13){ document.getElementById('editar_direccion_codigo').focus(); }" />
						<input class="input" type="text" name="editar_direccion_codigo" id="editar_direccion_codigo" placeholder="Cód. Dest." style="width:110px; float:left; margin-left:20px; margin-top:20px" onkeyup="if(event.keyCode == 13){ document.getElementById('editar_direccion_contacto').focus(); }" />

						<input class="input" type="text" name="editar_direccion_contacto" id="editar_direccion_contacto" placeholder="Persona de contacto" style="width:476px; float:left; margin-top:20px" onkeyup="if(event.keyCode == 13){ document.getElementById('editar_direccion_cp').focus(); }" />

						<input class="input_buscar" type="text" name="editar_direccion_cp" id="editar_direccion_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px" onkeyup="
                    
                    if(document.getElementById('editar_direccion_pais').value=='ESPAÑA' || document.getElementById('editar_direccion_pais').value=='PORTUGAL' || document.getElementById('editar_direccion_pais').value=='ANDORRA')
                    {
                    	if(event.keyCode == 8){ document.getElementById('editar_direccion_poblacion').value = ''; buscar_poblacion(this.value, 'listado_editar_direccion_poblacion'); } else if(event.keyCode == 13){ seleccionar_poblacion_intro(this.value, 'listado_editar_direccion_poblacion') } else{ buscar_poblacion(this.value, 'listado_editar_direccion_poblacion') }
                    }" onblur="if(document.getElementById('editar_direccion_cp').value==''){ document.getElementById('editar_direccion_poblacion').value=''; }" />
						<input class="input" type="text" name="editar_direccion_poblacion" id="editar_direccion_poblacion" placeholder="Poblacion" style="width:324px; float:left; margin-left:20px; margin-top:20px" readonly="readonly" />
						<div id="listado_editar_direccion_poblacion" class="listado_busquedas" style="float:left; width: 496px; margin-top: 216px; max-height: 315px; overflow:auto;"></div>

						<input class="input" type="text" name="editar_direccion_direccion" id="editar_direccion_direccion" placeholder="Dirección" style="width:476px; float:left; margin-top:20px" onkeyup="if(event.keyCode == 13){ document.getElementById('editar_direccion_telefono').focus(); }" />

						<input class="input" type="text" name="editar_direccion_telefono" id="editar_direccion_telefono" placeholder="Teléfono" style="width:217px; float:left; margin-top:20px" onkeyup="if(event.keyCode == 13){ document.getElementById('editar_direccion_movil').focus(); }" />
						<input class="input" type="text" name="editar_direccion_movil" id="editar_direccion_movil" placeholder="Móvil" style="width:217px; float:left; margin-left:20px; margin-top:20px" onkeyup="if(event.keyCode == 13){ document.getElementById('editar_direccion_email').focus(); }" />

						<input class="input" type="text" name="editar_direccion_email" id="editar_direccion_email" placeholder="E-mail" style="width:476px; float:left; margin-top:20px" onkeyup="if(event.keyCode == 13){ document.getElementById('editar_direccion_observaciones').focus(); }" />

						<input class="input" type="text" name="editar_direccion_observaciones" id="editar_direccion_observaciones" placeholder="Observaciones" style="width:476px; float:left; margin-top:20px" />

					</div>




					<div style="float:left; width:233px; margin-left:20px;">
						<div style="float:left; width:100%;  font-family:'negrita', 'negritaIE'">Servicios activos</div>

						<div id="editar_direccion_aviso_email" class="boton_redondeado" style="float:left; margin-top:20px; width:180px;" onclick="if(editarDireccionEmail=='N'){ editarDireccionEmail='S'; document.getElementById('editar_direccion_aviso_email').className='boton_redondeado_activado'; }else{ editarDireccionEmail='N'; document.getElementById('editar_direccion_aviso_email').classList.remove('boton_redondeado_activado'); document.getElementById('editar_direccion_aviso_email').className='boton_redondeado'; }">Follow Up</div>
						<div id="editar_direccion_aviso_sms" class="boton_redondeado" style="float:left; margin-top:20px; width:180px;" onclick="if(editarDireccionSms=='N'){ editarDireccionSms='S'; document.getElementById('editar_direccion_aviso_sms').className='boton_redondeado_activado'; }else{ editarDireccionSms='N'; document.getElementById('editar_direccion_aviso_sms').classList.remove('boton_redondeado_activado'); document.getElementById('editar_direccion_aviso_sms').className='boton_redondeado'; }">SMS en destino</div>

						<div style="float:left; width:100%;  font-family:'negrita', 'negritaIE'; margin-top:72px;">Info complementaria</div>
						<input class="input_nuevo" type="text" name="editar_direccion_etiquetas" id="editar_direccion_etiquetas" placeholder="Tags" style="width:211px; float:left; margin-top:20px" onkeyup="if(event.keyCode == 13){ nueva_etiqueta(this.value, 'listado_editar_direccion_etiqueta') } else{ buscar_etiqueta(this.value, 'listado_editar_direccion_etiqueta') }" />
						<div id="listado_editar_direccion_etiqueta" class="listado_busquedas" style="float:left; width: 231px; margin-top: 266px;"></div>

						<div id="editar_direccion_etiquetas_listado" style="float:left; width:100%; height:144px; overflow:auto; margin-top:20px;"></div>

						<?php
						if ($_SESSION["contactosUsuarios"] == "0") {
						?>
							<div style="float:right; margin-top:15px; cursor:pointer;" onclick="scroll_editar_direccion(-100);">
								<div style="float:left;"><img src="img/user.png" width="18" height="20" /></div>
								<div style="float:left; margin-left:5px; margin-top:3px; text-decoration: underline; color: #1ac1f0;">Administrar permisos</div>
							</div>
						<?php
						}
						?>
					</div>
				</div>

				<div style="float:left; width:50%">
					<div style="float:left; cursor:pointer;" onclick="scroll_editar_direccion(0);">
						<div style="float:left;"><img src="img/flecha7.png" width="20" height="16" /></div>
						<div style="float:left; margin-left:10px; text-decoration: underline; color: #1ac1f0;">Datos dirección habitual</div>
					</div>

					<div id="mostrar_usuarios_editar_direccion" style="float:left; width:100%; margin-top:20px;"></div>
				</div>
			</div>
		</div>


		<button class="boton" style="float:right; margin-top: 30px;" onclick="guardar_editar_direccion(document.getElementById('editar_id_direccion').value, document.getElementById('editar_direccion_destinatario').value, document.getElementById('editar_direccion_codigo').value, document.getElementById('editar_direccion_contacto').value, document.getElementById('editar_direccion_cp').value, document.getElementById('editar_direccion_poblacion').value, document.getElementById('editar_direccion_direccion').value, document.getElementById('editar_direccion_telefono').value, document.getElementById('editar_direccion_movil').value, document.getElementById('editar_direccion_email').value, document.getElementById('editar_direccion_observaciones').value, document.getElementById('editar_direccion_pais').value);">Guardar cambios</button>

	</div>






	<table id="tabla_direcciones" cellspacing="0" cellpadding="0" width="100%">
		<thead>
			<tr class="header" style="text-align:left">
				<th id="tabla_direcciones_codigo">Código</th>
				<th id="tabla_direcciones_destinatario">Destinatario</th>
				<th id="tabla_direcciones_direccion">Dirección</th>
				<th id="tabla_direcciones_poblacion">Población</th>
				<th id="tabla_direcciones_cp">Código postal</th>
				<th id="tabla_direcciones_telefono">Teléfono</th>
				<th id="tabla_direcciones_etiquetas">Tags</th>
				<th id="tabla_direcciones_menu"></th>
			</tr>
		</thead>
		<tbody>

			<?php

			$filtro_etiquetas = false;
			$desactivadas = 0;

			for ($i = 0; $i < count($etiquetas); $i++) {
				if ($etiquetas[$i][3] == false) {
					$filtro_etiquetas = true;
					$desactivadas = $desactivadas + 1;
				}
			}


			$consulta = "SELECT dh.idDireccionHabitual, dh.codigo, dh.destinatario, dh.direccion, dh.poblacion, dh.codigoPostal, dh.telefono, dhe.idEtiqueta FROM direccioneshabituales dh ";


			if ($_SESSION["contactosUsuarios"] == "1")
				$consulta = $consulta . " JOIN direccioneshabitualesusuarios dhu ON dhu.idDireccionHabitual=dh.idDireccionHabitual ";


			if ($filtro_etiquetas == false || $desactivadas == count($etiquetas))
				$consulta = $consulta . " LEFT ";


			$consulta = $consulta . " JOIN direccioneshabitualesetiquetas dhe ON dh.idDireccionHabitual=dhe.idDireccionHabitual ";

			$consulta = $consulta . " WHERE dh.idCliente = '$idCliente' AND dh.anulado = '0' ";


			if ($filtro_etiquetas == true) {
				$num = 0;

				for ($i = 0; $i < count($etiquetas); $i++) {
					if ($etiquetas[$i][3] == true) {
						if ($num == 0)
							$consulta = $consulta . " AND (dhe.idEtiqueta='" . $etiquetas[$i][0] . "' ";
						else
							$consulta = $consulta . " OR dhe.idEtiqueta='" . $etiquetas[$i][0] . "' ";

						$num = $num + 1;
					}
				}

				if ($num > 0)
					$consulta = $consulta . ")";
			}


			if ($_SESSION["contactosUsuarios"] == "1")
				$consulta = $consulta . " AND dhu.idUsuario='" . $_SESSION["idUsuario"] . "' ";


			$consulta = $consulta . " GROUP BY dh.idDireccionHabitual";




			$result = mysqli_query($link, $consulta);
			while ($pos = mysqli_fetch_array($result)) {
				$mostrar = true;

				if ($desactivadas == count($etiquetas) && $pos[7] != "")
					$mostrar = false;


				if ($mostrar == true) {
			?>
					<tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;" id="<?php echo 'tabla_direcciones_fila_' . $pos[0]; ?>">
						<td><?php echo $pos[1]; ?></td>
						<td><?php echo $pos[2]; ?></td>
						<td><?php echo $pos[3]; ?></td>
						<td><?php echo $pos[4]; ?></td>
						<td><?php echo $pos[5]; ?></td>
						<td><?php echo $pos[6]; ?></td>
						<td>

							<?php
							if ($pos[7] != "") {
								$idDireccionHabitual = $pos[0];

								$consulta2 = "SELECT ce.nombre, ce.color FROM clientesetiquetas ce JOIN direccioneshabitualesetiquetas dhe ON ce.idEtiqueta=dhe.idEtiqueta WHERE dhe.idDireccionHabitual='$idDireccionHabitual' ORDER BY ce.idEtiqueta";
								$result2 = mysqli_query($link, $consulta2);
								while ($eti = mysqli_fetch_array($result2)) {
							?>
									<div class="etiqueta" style="cursor:default; background:#<?php echo $eti[1]; ?>">
										<div style="float:left; margin-top:3px; white-space: nowrap;"><?php echo $eti[0]; ?></div>
									</div>
									<?php
								}
							} else {
									?>&nbsp;<?php
										}
											?>

						</td>
						<td align="right"><img id="boton_mostrar_menu_individual_direccion" style="cursor:pointer;" onclick="mostrar_menu_direccion(<?php echo $pos[0]; ?>, event.pageY, event.pageX);" src="img/menu2.png" width="5" height="20" /></td>
					</tr>
			<?php
				}
			}
			?>
		</tbody>
	</table>


	<div id="menu_individual_direccion" style="float:left; position:absolute; z-index:1; width:180px; color:#FFF; display:none;"></div>