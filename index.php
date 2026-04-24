<?php
//**** GI-138 ACCESO DEMO ****//
$demo = false;

if (isset($_GET['demo'])) {
	$demo = $_GET['demo'];
}
//--------------------------
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="robots" content="noindex" />
	<meta name="googlebot" content="noindex" />
	<link rel="shortcut icon" type="image/png" href="icono_impackta-02.png" />
	<link rel="stylesheet" type="text/css" href="css/styles.css?ver=<?php echo rand(); ?>">
	<title>Impackta</title>
	<script type="text/javascript" src="js/jquery-3.1.1.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

	<script>
		function loginIntranet(usuario, password) {
			var parametros = {
				"usuario": usuario,
				"password": password,
				"demo": "<?php echo $demo; ?>"
			};

			$.ajax({
				data: parametros,
				url: 'comprobacion_login.php',
				type: 'post',
				timeout: 15000,
				success: function(response) {
					if (response[0] == true) {
						if (response[1] == "Cliente") {
							window.location = "https://impacktados.com/clientes/index.php?idUsuario=" + response[2] + "&key=" + response[3];
							//Cuando estamos en debug.
							//window.location="https://localhost/clientes/index.php?idUsuario=" + response[2] + "&key=" + response[3];
						} else {
							var redirect = findGetParameter("redirect");
							if (redirect != null) {
								if (redirect == "mensajesSiniestro") {
									window.location = "mensajes.php?siniestro=" + findGetParameter("siniestro");
								} else {
									window.location = redirect + ".php?id=" + findGetParameter("id");
								}
							} else {
								if (response[3] === '28a32c20769baa8373833005b125864b') {
									window.location = "envios_dogfy.php";
								} else {
									window.location = "perfil.php";
								}
							}
						}
					} else if (response[0] == -999) {
						Swal.fire({
							text: "Por tareas de mantenimiento, el servicio quedará suspendido durante el día de hoy de 8:00h a 14:00h.",
							icon: 'info',
						}).then(function() {

							window.location.href = 'https://www.impackta.com';
						});
					} else {
						Swal.fire({
							text: "Usuario o password incorrectos"
						});
					}
				},
				error: function(xhr, status, error) {
					console.error('Error en login:', status, error, xhr.responseText);
					Swal.fire({
						text: "No se ha podido completar el login. Revisa la conexion con la base de datos o la configuracion del servidor."
					});
				},
				dataType: "json"
			});
		}

		//AC-152
		function findGetParameter(parameterName) {
			var result = null,
				tmp = [];
			var items = location.search.substr(1).split("&");
			for (var index = 0; index < items.length; index++) {
				tmp = items[index].split("=");
				if (tmp[0] === parameterName) result = decodeURIComponent(tmp[1]);
			}
			return result;
		}

		function abrir_recordar_password() {
			$('#sombra').fadeIn(100);
			$('#ventana_recordar_password').delay(100);
			$('#ventana_recordar_password').fadeIn(300);
		}


		function enviar_recordar_password(email) {
			expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

			if ((!expr.test(email) && email.trim().length > 0) || (email.trim().length == 0)) {
				Swal.fire({
					text: "La dirección de email indicada es incorrecta"
				});
			} else {
				var parametros = {
					"email": email
				};

				$.ajax({
					data: parametros,
					url: 'enviar_recordar_password.php',
					type: 'post',
					success: function(response) {
						if (response[0] == true) {
							Swal.fire({
								text: "Te hemos enviado un email con tu nueva contraseña"
							});
							$('#ventana_recordar_password').fadeOut(300);
							$('#sombra').delay(300);
							$('#sombra').fadeOut(100);
						} else {
							Swal.fire({
								text: "La dirección de email indicada es incorrecta"
							});
						}
					},
					dataType: "json"
				});
			}
		}
	</script>

	<style>
		body {
			background-image: url(img/fondo.png);
			color: #FFF;
			margin: 0px;
		}

		a:link {
			color: #FFF;
			text-decoration: none;
		}

		a:visited {
			text-decoration: none;
			color: #FFF;
		}

		a:hover {
			text-decoration: none;
			color: #FFF;
		}

		a:active {
			text-decoration: none;
			color: #FFF;
		}


html, body {
    background: #0f1b31 !important;
    color: #e5e7eb !important;
}

		table {
    background: transparent !important;
    color: #e5e7eb !important;
    border: 1px solid #41526b;
    padding: 20px;
    border-radius: 20px;
}

td {
    background: #0f1b31 !important;
    color: #dbe4f0 !important;
    border-bottom: none!important;
}
	</style>
</head>

<body>
	<div id="sombra" style="position: fixed; top: 0px; bottom: 0px; left: 0px; right: 0px; background-color: rgba(0,0,0,0.4); z-index: 3; display:none;"></div>



	<!-- RECORDAR PASSWORD -->
	<div class="ventana" id="ventana_recordar_password" style="width:450px; height:185px; margin-left:-225px; margin-top:-92px; padding:15px;">
		<div style="float:left; width:100%">
			<div class="ventana_titulo" style="color:#636365;">Recordar contraseña</div>
			<div class="ventana_close" onclick="$('#ventana_recordar_password').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
		</div>

		<div style="float:left; width:100%; margin-bottom:20px; color:#636365;">Para restablecer tu contraseña, introduce tu dirección de email asociada a tu cuenta con impackta y te enviaremos una nueva contraseña.</div>

		<input class="input" type="text" name="recordar_email" id="recordar_email" style="width:425px;" placeholder="Dirección de email" data-db-table="clientesusuarios" data-db-field="codigo" data-db-action="READ" data-db-endpoint="enviar_recordar_password.php" data-db-source="index.php" data-db-notes="Email para recuperar contrasena"/>

		<button class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onclick="enviar_recordar_password(document.getElementById('recordar_email').value);" data-db-table="clientesusuarios" data-db-field="password" data-db-action="UPDATE" data-db-endpoint="enviar_recordar_password.php" data-db-source="index.php" data-db-notes="Envia nueva contrasena por email">Recordar</button>
	</div>



	<div style="float:left; margin-top:20px; margin-left:30px;"><a href="https://impackta.com"><img src="img/logo.png" width="148" height="30" border="0" /></a></div>

	<div style="top:40%; position:fixed; margin-left:-225px; margin-top:-135px; left:50%;  width:273px; height:273px;">
		<table width="450" border="0" align="center" cellpadding="0" cellspacing="0">
			<tr>
				<td colspan="5" style="font-size:36px; font-family:'negrita', 'negritaIE'">¡Hola de nuevo!</td>
			</tr>
			<tr>
				<td colspan="5">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5" style="font-size:20px;">Introduce tu usuario y contraseña para acceder al área cliente</td>
			</tr>
			<tr>
				<td colspan="5">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5"><input class="input_blanco" type="text" name="usuario" id="usuario" style="width:425px;" placeholder="Dirección de email o código de usuario" data-db-table="clientesusuarios" data-db-field="codigo" data-db-action="READ" data-db-endpoint="comprobacion_login.php" data-db-source="index.php" data-db-notes="Email o codigo de usuario para login" onkeyup="javascript:if(event.keyCode==13){document.getElementById('password').focus();}" /></td>
			</tr>
			<tr>
				<td colspan="5">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5"><input class="input_blanco" type="password" name="password" id="password" style="width:425px" placeholder="Contraseña" data-db-table="clientesusuarios" data-db-field="password" data-db-action="VALIDATE" data-db-endpoint="comprobacion_login.php" data-db-source="index.php" data-db-notes="Contrasena para login" onkeyup="javascript:if(event.keyCode==13){loginIntranet(document.getElementById('usuario').value, document.getElementById('password').value);}" /></td>
			</tr>
			<tr>
				<td colspan="5" align="right">
					<div style="margin-top:7px; text-decoration:underline; cursor:pointer;" onclick="abrir_recordar_password();">¿Has olvidado tu contraseña?</div>
				</td>
			</tr>
			<tr>
				<td colspan="5" align="center">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5" align="center">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5" align="right"><button class="boton_blanco" onclick="loginIntranet(document.getElementById('usuario').value, document.getElementById('password').value);" data-db-table="clientesusuarios" data-db-field="codigo,password" data-db-action="VALIDATE" data-db-endpoint="comprobacion_login.php" data-db-source="index.php" data-db-notes="Boton login - valida credenciales y redirige">Entrar</button></td>
			</tr>
			<tr>
				<td colspan="5" align="right">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5" align="right">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5" align="right">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5" align="right">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5" align="right">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="5" align="center">&nbsp;</td>
			</tr>
			<tr>
				<td width="146" align="center"><a href="https://www.impackta.com">www.impackta.com</a></td>
				<td width="5" align="center">|</td>
				<td width="147" align="center"><a href="https://impackta.com/ayuda/">Centro de ayuda</a></td>
				<td width="5" align="center">|</td>
				<td width="146" align="center"><a href="https://impackta.com/aviso-legal-y-de-privacidad/">Información legal</a></td>
			</tr>
		</table>

		<div id="resultLogin"></div>
	</div>


</body>

</html>
<script src="js/debug_ui_map_config.js"></script>
<script src="js/debug_ui_map.js"></script>
<?php
$num = 0;
if (isset($_GET["u"])) {
	$user = $_GET["u"];
	$num++;
}
if (isset($_GET["p"])) {
	$pass = $_GET["p"];
	$num++;
}

if ($num == 2) {
?>
	<script>
		var u = "<?php echo $user ?>";
		var p = "<?php echo $pass ?>";
		loginIntranet(u, p);
	</script>
<?php
}
?>
