<?php
include('connect.php');
$idGrupo = $_POST["idGrupo"];
$consulta = "SELECT permisoEnvios, permisoRecogidas, permisoIncidencias, permisoPackaging, permisoGestionStock, permisoFollowup, permisoFacturacion, permisoVerTarifas, permisoPresupuesto, permisoAdministracion, permisoContactos, permisoPedidos, contactosUsuario, enviosUsuario, recogidasUsuario, enviosGrupo, recogidasGrupo, pedidosGrupo, permisoNuevoAlbaran, permisoLlegadas, tagsMin, maxPedidosSemana FROM clientesgrupos WHERE idGrupo='" . $idGrupo . "'";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir)) {
	$permisoAdministacion = $pos[9];
	$permisoFacturacion = $pos[6];
	$permisoTarifas = $pos[7];
	$permisoPresupuesto = $pos[8];
	$permisoContactos = $pos[10];
	$permisoNuevoAlbaran = $pos[18];
	$permisoEnvios = $pos[0];
	$permisoRecogidas = $pos[1];
	$permisoIncidencias = $pos[2];
	$permisoPackaging = $pos[3];
	$permisoFollowup = $pos[5];
	$permisoGestionStock = $pos[4];
	$permisoPedidos = $pos[11];
	$contactosUsuario = $pos[12];
	$enviosUsuario = $pos[13];
	$recogidasUsuario = $pos[14];
	$enviosGrupo = $pos[15];
	$recogidasGrupo = $pos[16];
	$pedidosGrupo = $pos[17];
	$permisoLlegadas = $pos[19];
	$tagsMin = $pos[20];
	$maxPedidosSemana = $pos[21];
}

$servicios = $_SESSION["servicios"];
$idUsuario = $_SESSION["idUsuario"];

?>

<div class="titulo_menu" style="font-size: 20px;margin-top: 0px;">Usuarios</div>

<div id="contenedor_tab_permisos" class="xl">
	<button class="boton" id="nuevo_g_user" style="float: left;margin-top: -40px;margin-left: 586px;position: relative;top: 30px;z-index: 1" onclick="abrir_usuarios('<?php echo $idGrupo; ?>');">Añadir usuario</button>
	<div id="mostrar_usuarios_grupo" style="float:left; width:100%;"></div>
</div>
</div>
<div class="titulo_menu" style="font-size: 20px;margin-top: 0px;">Asigna permisos por grupo</div>



<div id="contenedor_tab_permisos" class="xl">
	<div id="boton_permisos_configuracion" style="float:left; width:calc(33.3% - 18px); cursor:pointer; background:#29C1F0; color:#FFF; font-size: 22px; height: 70px;border:solid 2px #29C1F0;" onclick="scroll_menu(0)">
		<div style="float:left; margin-top: 18px; width: 100%;">
			<div style="float:left; text-align: center; margin-top:3px;width: 100%;">Configuración</div>
		</div>            
	</div>



	<div id="boton_permisos_transporte" style="float:left; width:calc(33.3% - 18px); cursor:pointer; background:white; color:#29C1F0; font-size: 22px; margin-left:20px; height: 70px;border:solid 2px #29C1F0;" onclick="scroll_menu(-100)">
		<div style="float:left; margin-top: 18px; width: 100%;">
			<div style="float:left; text-align: center; margin-top:3px;width: 100%;">Transporte</div>
		</div>            
	</div>

	<div id="boton_permisos_logistica" style="float:left; width:calc(33.3% - 18px); cursor:pointer; background:white; color:#29C1F0; font-size: 22px; margin-left:20px; height: 70px;border:solid 2px #29C1F0;" onclick="scroll_menu(-200)">
		<div style="float:left; margin-top: 18px; width: 100%;">
			<div style="float:left; text-align: center; margin-top:3px;width: 100%;">Logística</div>
		</div>            
	</div>
	<div style="float:left; width:100%; overflow:hidden;">
		<div id="menu_permisos" style="float:left; width:300%">

			<div id="menu_permisos_configuracion" style="width:33.3%; float:left;">

				<div style="float:left; width:100%; margin-top:20px;">
					<div class="onoffswitch">
						<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_administracion" <?php if ($permisoAdministacion == "1") { ?>checked  <?php } ?> >
						<label class="onoffswitch-label" for="permisos_administracion">
							<span class="onoffswitch-inner"></span>
							<span class="onoffswitch-switch"></span>
						</label>
					</div>

					<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Administración</div>
					<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El grupo podrá acceder a la facturación y podrá recibir notificaciones cuando haya disponible una nueva factura.</div>
				</div>



				<div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
					<div class="onoffswitch">
						<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_facturacion" <?php if ($permisoFacturacion == "1") { ?>checked  <?php } ?> >
						<label class="onoffswitch-label" for="permisos_facturacion">
							<span class="onoffswitch-inner"></span>
							<span class="onoffswitch-switch"></span>
						</label>
					</div>

					<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Facturación</div>
					<div style="float:left; margin-top: 10px; margin-left:10px; width:calc(100% - 110px)">El grupo podrá acceder a la facturación y podrá recibir notificaciones cuando haya disponible una nueva factura.</div>
				</div>


				<div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
					<div class="onoffswitch">
						<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_tarifas" <?php if ($permisoTarifas == "1") { ?>checked  <?php } ?> >
						<label class="onoffswitch-label" for="permisos_tarifas">
							<span class="onoffswitch-inner"></span>
							<span class="onoffswitch-switch"></span>
						</label>
					</div>

					<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Ver tarifas</div>
					<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El grupo podrá acceder a las tarifas y descargarlas.</div>
				</div>


				<div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
					<div class="onoffswitch">
						<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_presupuesto" <?php if ($permisoPresupuesto == "1") { ?>checked  <?php } ?> >
						<label class="onoffswitch-label" for="permisos_presupuesto">
							<span class="onoffswitch-inner"></span>
							<span class="onoffswitch-switch"></span>
						</label>
					</div>

					<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Ver precio del envío</div>
					<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El grupo podra calcular el precio de los envíos.</div>
				</div>


				<div style="float:left; width:100%; margin-top:20px;">
					<div class="onoffswitch">
						<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_contactos" <?php if ($permisoContactos == "1") { ?>checked  <?php } ?> >
						<label class="onoffswitch-label" for="permisos_contactos">
							<span class="onoffswitch-inner"></span>
							<span class="onoffswitch-switch"></span>
						</label>
					</div>

					<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Contactos</div>
					<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El grupo podrá crear y gestionar los contactos.</div>
				</div>	


				<div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
					<input type="checkbox" <?php if ($contactosUsuario == "1") { ?> checked="checked" <?php } ?> name="contactos_usuario" id="contactos_usuario"/>
					<label class="label" style="width:475px;" for="contactos_usuario">El usuario solo visualizará las direcciones habituales que tenga asignadas.</label>
				</div>								
			</div>





			<div id="menu_permisos_transporte" style="width:33.3%; float:left;">
				<div style="float:left; margin-left:5px;">
					<div style="float:left; width:100%; margin-top:20px;">
						<div class="onoffswitch">
							<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_envios" <?php if ($permisoEnvios == "1" || $permisoNuevoAlbaran == "1") { ?>checked  <?php } ?> onchange="
							if (this.checked) {
								document.getElementById('permisos_nuevo_envio').checked = true;
								document.getElementById('permisos_consultar_envios').checked = true;
							} else {
								document.getElementById('permisos_nuevo_envio').checked = false;
								document.getElementById('permisos_consultar_envios').checked = false;
							}">
							<label class="onoffswitch-label" for="permisos_envios">
								<span class="onoffswitch-inner"></span>
								<span class="onoffswitch-switch"></span>
							</label>
						</div>

						<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Envíos</div>



						<div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
							<div class="onoffswitch">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_nuevo_envio" <?php if ($permisoNuevoAlbaran == "1") { ?>checked  <?php } ?> onchange="if (document.getElementById('permisos_consultar_envios').checked == false && this.checked == false) {
									document.getElementById('permisos_envios').checked = false;
								} else if (this.checked) {
									document.getElementById('permisos_envios').checked = true;
								}
								" >
								<label class="onoffswitch-label" for="permisos_nuevo_envio">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>

							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Nuevo envío</div>
						</div>

						<div style="float:left; margin-top: 10px; margin-left:100px; width:calc(100% - 50px)">El grupo podrá documentar envíos.</div>


						<div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
							<div class="onoffswitch">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_consultar_envios" <?php if ($permisoEnvios == "1") { ?>checked  <?php } ?> onchange="if (document.getElementById('permisos_nuevo_envio').checked == false && this.checked == false) {
									document.getElementById('permisos_envios').checked = false;
								} else if (this.checked) {
									document.getElementById('permisos_envios').checked = true;
								}
								">
								<label class="onoffswitch-label" for="permisos_consultar_envios">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>

							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Mantenimiento de envíos</div>
						</div>

						<div style="float:left; margin-top: 10px; margin-left:100px; width:calc(100% - 50px)">El grupo podrá gestionar los envíos.</div>


						<div style="float:left; width:calc(100% - 50px); margin-top:20px; margin-left:50px;">
							<input type="checkbox" <?php if ($enviosUsuario == "1") { ?> checked="checked" <?php } ?> name="envios_usuario" id="envios_usuario" onchange="if (document.getElementById('envios_grupo').checked) {
								document.getElementById('envios_grupo').checked = false }"/>
								<label class="label" style="width:380px;" for="envios_usuario">El usuario solo visualizará los envíos grabados por él.</label>
							</div>


							<div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
								<input type="checkbox" <?php if ($enviosGrupo == "1") { ?> checked="checked" <?php } ?> name="envios_grupo" id="envios_grupo" onchange="if (document.getElementById('envios_usuario').checked) {
									document.getElementById('envios_usuario').checked = false
								}"/>
								<label class="label" style="width:500px;" for="envios_grupo">El usuario visualizará los envíos grabados por todos los usuarios del grupo.</label>
							</div>
						</div>


						<div style="float:left; width:100%; margin-top:20px;">
							<div class="onoffswitch">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_recogidas" <?php if ($permisoRecogidas == "1") { ?>checked  <?php } ?> >
								<label class="onoffswitch-label" for="permisos_recogidas">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>

							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Recogidas</div>
							<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El grupo podrá documentar y gestionar recogidas.</div>

							<div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
								<input type="checkbox" <?php if ($recogidasUsuario == "1") { ?> checked="checked" <?php } ?> name="recogidas_usuario" id="recogidas_usuario" onchange="if (document.getElementById('recogidas_grupo').checked) {
									document.getElementById('recogidas_grupo').checked = false
								}"/>
								<label class="label" style="width:380px;" for="recogidas_usuario">El usuario solo visualizará las recogidas grabadas por él.</label>
							</div>

							<div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
								<input type="checkbox" <?php if ($recogidasGrupo == "1") { ?> checked="checked" <?php } ?> name="recogidas_grupo" id="recogidas_grupo" onchange="if (document.getElementById('recogidas_usuario').checked) {
									document.getElementById('recogidas_usuario').checked = false
								}"/>
								<label class="label" style="width:520px;" for="recogidas_grupo">El usuario visualizará las recogidas grabadas por todos los usuarios del grupo.</label>
							</div>
						</div>








						<div style="float:left; width:100%; margin-top:20px;">
							<div class="onoffswitch">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_llegadas" <?php if ($permisoLlegadas == "1") { ?>checked  <?php } ?> >
								<label class="onoffswitch-label" for="permisos_llegadas">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>

							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Llegadas</div>
							<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá visualizar los envíos propios que debe recibir.</div>
						</div>









						<!-- se oculta por que afecta a varia partes del codigo, pero no se tiene que mostrar. -->
						<div style="float:left; width:100%; margin-top:20px;display: none">
							<div class="onoffswitch">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_incidencias" <?php if ($permisoIncidencias == "1") { ?>checked  <?php } ?> >
								<label class="onoffswitch-label" for="permisos_incidencias">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>

							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Incidencias</div>
							<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El grupo podrá ver y resolver las incidencias derivadas de los servicios de envíos.</div>
						</div>



						<div style="float:left; width:100%; margin-top:20px;">
							<div class="onoffswitch">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_pedidos" <?php if ($permisoPackaging == "1") { ?>checked  <?php } ?> >
								<label class="onoffswitch-label" for="permisos_pedidos">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>

							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Packaging</div>
							<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El grupo podrá ver y documentar sus pedidos de material.</div>
						</div>



						<div style="float:left; width:100%; margin-top:20px;">
							<div class="onoffswitch">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_followup" <?php if ($permisoFollowup == 1) { ?>checked  <?php } ?> >
								<label class="onoffswitch-label" for="permisos_followup">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>

							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Follow-up</div>
							<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El grupo podrá crear y gestionar notificaciones de follow-up.</div>
						</div>






						<div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>


						<div style="float:left; width:100%;">
							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px;">Limitación número tags</div>
							<div style="float:left; margin-top: 10px; width:calc(100% - 50px)">Número mínimo de tags que debe de incluir el usuario a la hora de crear un envío o una recogida.</div>


							<input class="input solo_numeros_decimales" type="number" name="permiso_tags_minimo" id="permiso_tags_minimo" min="0" style="width:55px; float:left; margin-top:20px;" value="<?php echo $tagsMin; ?>"/>
						</div>







						<div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>


						<div style="float:left; width:100%; font-family:'negrita', 'negritaIE'">Limitaciones de servicios</div>
						<div style="float:left; margin-top: 10px; width:100%">Los servicios mostrados serán visibles para el usuario pero el administrador deberá aprobar los envíos que contengan estos servicios.</div>


						<select class="select" name="limitaciones_servicios"  id="limitaciones_servicios" style="float:left; width:474px; margin-top:16px">
							<?php
							for ($i = 0; $i < count($servicios); $i++) {
								?><option style="background:#1ac1f0; color:#FFF" value="<?php echo $servicios[$i][0]; ?>"><?php echo $servicios[$i][1]; ?></option><?php
							}
							?>
						</select>


						<button class="boton" style="float:left; margin-top: 10px; margin-left: 20px;" onclick="anadir_limitacion_servicio(document.getElementById('limitaciones_servicios').value)">Añadir</button>


						<div id="mostrar_limitaciones_servicios" style="float:left; width:100%; margin-top:20px;"></div>



					</div>
				</div>




				<div id="menu_permisos_logistica" style="width:33.3%; float:left;">
					<div style="float:left; margin-left:5px;">
						<div style="float:left; width:100%; margin-top:20px;">
							<div class="onoffswitch">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_stock" <?php if ($permisoGestionStock == "1") { ?>checked  <?php } ?> >
								<label class="onoffswitch-label" for="permisos_stock">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>

							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Gestión de stock</div>
							<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El grupo podrá realizar pedidos de material.</div>
						</div>																				


						<div style="float:left; width:100%; margin-top:20px;">
							<div class="onoffswitch">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_pedidos_logistica" <?php if ($permisoPedidos == "1") { ?>checked  <?php } ?> >
								<label class="onoffswitch-label" for="permisos_pedidos_logistica">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>

							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Pedidos</div>
							<div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">Los usuarios del grupo verán sus pedidos de material.</div>


							<div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
								<input type="checkbox" <?php if ($pedidosGrupo == "1") { ?> checked="checked" <?php } ?> name="pedidos_grupo" id="pedidos_grupo"/>
								<label class="label" style="width:500px;" for="pedidos_grupo">El usuario visualizará los pedidos grabados por todos los usuarios del grupo.</label>
							</div>	
						</div>






						<div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>


						<div style="float:left; width:100%;">
							<div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px;">Número pedidos semana</div>
							<div style="float:left; margin-top: 10px; width:calc(100% - 50px)">Número máximo de pedidos que podrá realizar el usuario a la semana sin tener que ser aprobados por un administrador.</div>


							<input class="input solo_numeros_decimales" type="number" name="permiso_pedidos_semana" id="permiso_pedidos_semana" min="0" style="width:55px; float:left; margin-top:20px;" value="<?php echo $maxPedidosSemana; ?>">
						</div>






						<div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>

						<div style="float:left; width:100%; font-family:'negrita', 'negritaIE'">Filtrar productos por tags</div>
						<div style="float:left; margin-top: 10px; width:100%">Opción solo disponible para usuarios</div>

						<input class="input_buscar" type="text" name="permiso_logistica_etiquetas" id="permiso_logistica_etiquetas" placeholder="Tags" style="width:728px; float:left; margin-top:20px" onkeyup="buscar_etiqueta(this.value)"/>
						<div id="listado_permiso_logistica_etiquetas" class="listado_busquedas" style="float:left; width: 748px; margin-top: 409px; z-index:1;"></div>

						<div id="mostrar_etiquetas" style="float:left; width:100%;"></div>

						<div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>


						<div style="float:left; width:100%; font-family:'negrita', 'negritaIE'">Limitaciones de pedidos</div>
						<div style="float:left; margin-top: 10px; width:100%">Opción solo disponible para usuarios</div>

						<div id="mostrar_limitaciones" style="float:left; width:100%; margin-top:20px;"></div>
					</div>
				</div>
			</div>


			<script>
				var idUsuario = <?php echo $idGrupo; ?>;
				function filtro_logistica_etiquetas(grupo) {
					var parametros = {"idGrupo": grupo};

					$.ajax({
						data: parametros,
						url: 'cargar_etiquetas_grupo_logistica.php',
						type: 'post',
						success: function (response) {
							$("#mostrar_etiquetas").html(response);
						}
					});
				}

				function cargar_permisos_limtiaciones_g(grupo) {
					var parametros = {"idGrupo": grupo};

					$.ajax({
						data: parametros,
						url: 'cargar_limitaciones_pedidos_grupo.php',
						type: 'post',
						success: function (response) {
							$("#mostrar_limitaciones").html(response);
						}
					});
				}

				filtro_logistica_etiquetas(idUsuario);
				//cargar_permisos_limtiaciones_g(idUsuario);
				cargar_usuarios_grupo(idUsuario);
			</script>
			<?php
			$consulta = "SELECT idServicio FROM clientesgruposservicios WHERE idGrupo='$idGrupo'";
			$result = mysqli_query($link, $consulta);
			while ($pos = mysqli_fetch_array($result)) {
				?>
				<script>
					anadir_limitacion_servicio('<?php echo $pos[0]; ?>');
				</script>
				<?php
			}
			?>