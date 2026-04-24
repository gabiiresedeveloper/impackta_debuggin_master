<?php
session_start();
include('connect.php');

$idUsuario2 = $_POST["idUsuario"];
$consulta = "SELECT permisoConsultarAlbaran, permisoRecogidas, permisoIncidencias, permisoPedidos, permisoGestionStock, permisoNuevasEntradas, permisoNuevasSalidas, permisoFollowup, permisoFacturas, permisoTarifas, permisoPresupuesto, permisoAdministracion3, permisoContactos, permisoPedidosLogistica, contactosUsuario, tipo, enviosUsuario, recogidasUsuario, permisoNuevoAlbaran, idDireccionHabitual, permisoLlegadas, tagsMin, maxPedidosSemana, permisoLogisticaMasivo, permisoForzarRecogidaContacto, permisoConfiguracion, permisoServicios, permisoDevoluciones, permisodirectos, permisoconsultardirectos, permiso_ver_precio_detalle_directos, permisoMenuEcommerce, permisoNotificacionesGestiones, permisoNotificacionesSiniestros  FROM clientesusuarios WHERE idUsuario='" . $idUsuario2 . "'";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir)) {
    $permisoAdministacion = $pos[11];
    $permisoFacturas = $pos[8];
    $permisoTarifas = $pos[9];
    $permisoPresupuesto = $pos[10];
    $permisoContactos = $pos[12];
    $permisoNuevoAlbaran = $pos[18];
    $permisoConsultarAlbaran = $pos[0];
    $permisoRecogidas = $pos[1];
    $permisoIncidencias = $pos[2];
    $permisoPedidos = $pos[3];
    $permisoFollowup = $pos[7];
    $permisoGestionStock = $pos[4];
    $permisoNuevasEntradas = $pos[5];
    $permisoNuevasSalidas = $pos[6];
    $permisoPedidosLogistica = $pos[13];
    $contactosUsuario = $pos[14];

    if (!isset($tipoUsuario)) {
        $tipoUsuario = $pos[15];
    }

    $enviosUsuario = $pos[16];
    $recogidasUsuario = $pos[17];
    $permisoLlegadas = $pos[20];
    $tagsMin = $pos[21];
    $maxPedidosSemana = $pos[22];
    $permisoLogisticaMasivo = $pos[23];
    $permisoForzarRecogidaContacto = $pos[24];
    $permisoConfiguracion = $pos[25];
    $permisoServicios = $pos[26];
    $permisoDevoluciones = $pos[27];
    /* DIRECTO */
    $permisoDirecto = $pos[28];
    $permisoDirectoMan = $pos[29];
    $permisoDirectoPrecio = $pos[30];
    /* DIRECTO */
    //AC-156
    $permisoMenuEcommerce = $pos[31];
    $permisoNotificacionesGestiones = $pos[32];
    $permisoNotificacionesSiniestros = $pos[33];
}
$permisoFacturacionTarifas = $_SESSION["permisoFacturacionTarifas"];

$servicios = $_SESSION["servicios"];
$idUsuario = $_SESSION["idUsuario"];

if (isset($_POST["cliente"])) {

    if ($_POST["cliente"] == "cliente") {
        $esCliente = 1;
    } else {
        $esCliente = 0;
        if (isset($_POST["check"])) {
            if ($_POST["check"] == "permisos_administrador") {
                $tipoUsuario = "Administrador";
            } else {
                $tipoUsuario = "Usuario";
            }
        }
    }
} else {
    $esCliente = 0;
    if (isset($_POST["check"])) {
        if ($_POST["check"] == "permisos_administrador") {
            $tipoUsuario = "Administrador";
        } else {
            $tipoUsuario = "Usuario";
        }
    }
}
?>

<div class="titulo_menu" style="font-size: 20px;margin-top: 0px;">Asigna permisos por usuario</div>

<div id="datosUsuarioSeleccionadoEdicion" class="xl">
    <div id="divImagen_datosUsuarioSeleccionadoEdicion" style="height: 150px; width: 150px;float: left;">
        <div id="imgImagen_datosUsuarioSeleccionadoEdicion" style="width:100%; height: 100%; border-radius: 50%;background-position: center;background-size: cover;"></div>
    </div>
    <div id="divParteUno_datosUsuarioSeleccionadoEdicion">
        <input id="inputNombre_datosUsuarioSeleccionadoEdicion" style="width: calc(30% - 25px); margin-left: 3.3%;float: left;" type="text" class="input" placeholder="Nombre">
        <input id="inputApellido_datosUsuarioSeleccionadoEdicion" style="width: calc(30% - 25px); margin-left: 3.3%;float: left;" type="text" class="input" placeholder="Apellidos">
        <input id="inputEmail_datosUsuarioSeleccionadoEdicion" style="width: calc(30% - 25px); margin-left: 3.3%;float: left;" type="text" class="input" readonly="" placeholder="Email">
    </div>
    <div id="divParteDos_datosUsuarioSeleccionadoEdicion">
        <input id="inputTelefono_datosUsuarioSeleccionadoEdicion" style="width: calc(30% - 25px); margin-left: 3.3%;float: left;" type="text" class="input" placeholder="Telefono">
        <input id="inputDepartamento_datosUsuarioSeleccionadoEdicion" style="width: calc(30% - 25px); margin-left: 3.3%;float: left;" type="text" class="input" placeholder="Departamento, delegación...">
        <input id="inputCargo_datosUsuarioSeleccionadoEdicion" style="width: calc(30% - 25px); margin-left: 3.3%;float: left;" type="text" class="input" placeholder="cargo">
    </div>
    <div id="radiosTipoUserSeleccionado">
        <div style="float:left; margin-top:20px; width:155px;margin-left: 23px;">                        
            <input type="radio" id="permisos_administrador" name="permisos_tipo" value="Administrador" <?php if ($tipoUsuario == "Administrador") { ?> checked <?php } ?> onchange="if (this.checked == true) {
                        verPermisosNoCliente();
                    }">
            <label for="permisos_administrador">Administrador</label>
        </div>

        <div style="float:left; margin-top:20px; width:155px;">
            <input type="radio" id="permisos_usuario" name="permisos_tipo" value="Usuario" <?php if ($tipoUsuario == "Usuario") { ?> checked <?php } ?> onchange="if (this.checked == true) {
                        verPermisosNoCliente();
                    }">
            <label for="permisos_usuario">Usuario estándar</label>
        </div>


        <div style="float:left; margin-top:20px; width:155px;">
            <input type="radio" id="permisos_usuario_cliente" name="permisos_tipo" value="Cliente" <?php if ($tipoUsuario == "Cliente") { ?> checked <?php } ?> 
                   onchange="if (this.checked == true) {
                               verPermisosCliente();
                           }">
            <label for="permisos_usuario_cliente">Usuario cliente</label>
        </div>
        <button id="botonGuardarCambiosEdicionUsario" style="float:right; margin-top:20px;margin-right: 31px;" class="boton" onclick="guardarCambiosEdicionUsuario()">Guardar</button>
    </div>
</div>

<div id="divTipoUsuario_datosUsuarioSeleccionadoEdicion" class="xl">

</div>
<?php
if ($esCliente == 0) {
    ?>
    <script>
        $("#boton_guardar_cambios").attr("onclick", "editar_usuario2('" + idds + "', document.getElementById('permisos_consultar_envios').checked, document.getElementById('permisos_recogidas').checked, document.getElementById('permisos_incidencias').checked, document.getElementById('permisos_pedidos').checked, document.getElementById('permisos_stock').checked, document.getElementById('permisos_entradas').checked, document.getElementById('permisos_salidas').checked, document.getElementById('permisos_followup').checked, document.getElementById('permisos_facturacion').checked, document.getElementById('permisos_tarifas').checked, document.getElementById('permisos_presupuesto').checked, document.getElementById('permisos_administracion').checked, document.getElementById('permisos_contactos').checked, document.getElementById('permisos_pedidos_logistica').checked, document.getElementById('contactos_usuario').checked, $('input[name=permisos_tipo]:checked').val(), document.getElementById('envios_usuario').checked, document.getElementById('recogidas_usuario').checked, document.getElementById('permisos_nuevo_envio').checked, document.getElementById('permisos_llegadas').checked, document.getElementById('permiso_tags_minimo').value, document.getElementById('permiso_pedidos_semana').value, document.getElementById('permisos_masivos_logistica').checked, document.getElementById('recogidas_forzar_origen').checked, document.getElementById('permisos_configuracion').checked, document.getElementById('permisos_servicios').checked, document.getElementById('permisos_devoluciones').checked, document.getElementById('permisos_nuevo_directo').checked, document.getElementById('permisos_consultar_directos').checked, document.getElementById('permisos_precio_directos').checked,document.getElementById('permisos_notificaciones_gestiones').checked, document.getElementById('permisos_notificaciones_siniestros').checked);");
    </script>
    <div id="contenedor_tab_permisos" class="xl">

        <div id="boton_permisos_transporte" style="position:relative;float:left; width:calc(12.5% - 30px); cursor:pointer; background:#29C1F0; color:#FFF; font-size: 18px; height: 60px;border:solid 2px #29C1F0;" onclick="scroll_menu(0)">
            <div class="tabText" style="float:left; margin-top: 15px; width: 100%;">
                <div style="float:left; text-align: center; margin-top:3px;width: 100%;">Transporte</div>
            </div>
            <img class="tabImage imageTransporte" src='./img/envios_0.png' style="position: absolute;left: 50%;top: 50%;transform: translate(-50%, -50%);"/>    
        </div>

        <div id="boton_permisos_menu_ecommerce" style="position:relative;float:left; width:calc(12.5% - 30px); cursor:pointer; background:white; color:#29C1F0; font-size: 18px; margin-left:20px; height: 60px;border:solid 2px #29C1F0;" onclick="scroll_menu(-100)">
            <div class="tabText" style="float:left; margin-top: 15px; width: 100%;">
                <div style="float:left; text-align: center; margin-top:3px;width: 100%;">Ecommerce</div>
            </div> 
            <img class="tabImage imageEcommerce" src='./img/ecommerce.png' style="position: absolute;left: 50%;top: 50%;transform: translate(-50%, -50%);"/>    
           
        </div>


        <div id="boton_permisos_directo" style="position:relative;float:left; width:calc(12.5% - 30px); cursor:pointer; background:white; color:#29C1F0; font-size: 18px; margin-left:20px; height: 60px;border:solid 2px #29C1F0;" onclick="scroll_menu(-200)">
            <div class="tabText" style="float:left; margin-top: 15px; width: 100%;">
                <div class="tabTextSpecial" style="float:left; text-align: center; margin-top:3px;width: 100%;">Mensajería directa</div>
            </div>     
            <img class="tabImage imageDirectos" src='./img/directo_1.png' style="position: absolute;left: 50%;top: 50%;transform: translate(-50%, -50%);"/>    
       
        </div>



        <div id="boton_permisos_follow" style="position:relative;float:left; width:calc(12.5% - 30px); cursor:pointer; background:white; color:#29C1F0; font-size: 18px; margin-left:20px; height: 60px;border:solid 2px #29C1F0;" onclick="scroll_menu(-300)">
            <div class="tabText" style="float:left; margin-top: 15px; width: 100%;">
                <div style="float:left; text-align: center; margin-top:3px;width: 100%;">Follow up</div>
            </div>    
            <img class="tabImage imageFollowUp" src='./img/follow.png' style="position: absolute;left: 50%;top: 50%;transform: translate(-50%, -50%);"/>    
        
        </div>

        <div id="boton_permisos_packaging" style="position:relative;float:left; width:calc(12.5% - 30px); cursor:pointer; background:white; color:#29C1F0; font-size: 18px; margin-left:20px; height: 60px;border:solid 2px #29C1F0;" onclick="scroll_menu(-400)">
            <div class="tabText" style="float:left; margin-top: 15px; width: 100%;">
                <div style="float:left; text-align: center; margin-top:3px;width: 100%;">Packaging</div>
            </div> 
            <img class="tabImage imagePackaging" src='./img/packaging_1.png' style="position: absolute;left: 50%;top: 50%;transform: translate(-50%, -50%);"/>    
           
        </div>

        <div id="boton_permisos_logistica" style="position:relative;float:left; width:calc(12.5% - 30px); cursor:pointer; background:white; color:#29C1F0; font-size: 18px; margin-left:20px; height: 60px;border:solid 2px #29C1F0;" onclick="scroll_menu(-500)">
            <div class="tabText" style="float:left; margin-top: 15px; width: 100%;">
                <div style="float:left; text-align: center; margin-top:3px;width: 100%;">Logística</div>
            </div>   
            <img class="tabImage imageLogistica" src='./img/logistica_1.png' style="position: absolute;left: 50%;top: 50%;transform: translate(-50%, -50%);"/>    
         
        </div>

        <div id="boton_permisos_configuracion" style="position:relative;float:left; width:calc(12.5% - 30px); cursor:pointer; background:white; color:#29C1F0; font-size: 18px; margin-left:20px; height: 60px;border:solid 2px #29C1F0;" onclick="scroll_menu(-600)">
            <div class="tabText" style="float:left; margin-top: 15px; width: 100%;">
                <div style="float:left; text-align: center; margin-top:3px;width: 100%;">Mi cuenta</div>
            </div> 
            <img class="tabImage imageConfiguracion" src='./img/perfil_configuracion_1.png' style="position: absolute;left: 50%;top: 50%;transform: translate(-50%, -50%);"/>    
           
        </div>

        <div id="boton_permisos_notificaciones" style="position:relative;float:left; width:calc(12.5% - 30px); cursor:pointer; background:white; color:#29C1F0; font-size: 18px; margin-left:20px; height: 60px;border:solid 2px #29C1F0;" onclick="scroll_menu(-700)">
            <div class="tabText" style="float:left; margin-top: 15px; width: 100%;">
                <div style="float:left; text-align: center; margin-top:3px;width: 100%;">Notificaciones</div>
            </div>   
            <img class="tabImage imageNotificaciones" src='./img/notificaciones.png' style="position: absolute;left: 50%;top: 50%;transform: translate(-50%, -50%);"/>    
         
        </div>


        <div style="float:left; width:100%; overflow:hidden;">

            <div id="menu_permisos" style="float:left; width:800%">
                <div id="menu_permisos_transporte" style="width:calc(12.5% + 9.2px); float:left;">
                    <div style="float:left; margin-left:5px;">
                        <div style="float:left; width:100%; margin-top:20px; <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> color:#AAA; <?php }?>">
                            <div class="onoffswitch">                                                               
                                <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_envios" data-db-table="clientesusuarios" data-db-field="permisoConsultarAlbaran,permisoNuevoAlbaran" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Toggle maestro Envios (activa/desactiva nuevo envio y consultar envios)" <?php if ($permisoConsultarAlbaran == "S" || $permisoNuevoAlbaran == "S") { ?>checked  <?php } ?> onchange="
                                            if (this.checked) {
                                                document.getElementById('permisos_nuevo_envio').checked = true;
                                                document.getElementById('permisos_consultar_envios').checked = true;
                                            } else {
                                                document.getElementById('permisos_nuevo_envio').checked = false;
                                                document.getElementById('permisos_consultar_envios').checked = false;
                                            }">
                                <label class="onoffswitch-label" for="permisos_envios">
                                    <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Envíos</div>



                            <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                                <div class="onoffswitch">
                                    <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_nuevo_envio" data-db-table="clientesusuarios" data-db-field="permisoNuevoAlbaran" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso para documentar nuevos envios" <?php if ($permisoNuevoAlbaran == "S") { ?>checked  <?php } ?> onchange="if (document.getElementById('permisos_consultar_envios').checked == false && this.checked == false) {
                                                    document.getElementById('permisos_envios').checked = false;
                                                } else if (this.checked) {
                                                    document.getElementById('permisos_envios').checked = true;
                                                }
                                           " >
                                    <label class="onoffswitch-label" for="permisos_nuevo_envio">
                                        <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                        <span class="onoffswitch-switch"></span>
                                    </label>
                                </div>

                                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Nuevo envío</div>
                            </div>

                            <div style="float:left; margin-top: 10px; margin-left:100px; width:calc(100% - 50px)">El usuario podrá documentar envíos.</div>


                            <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                                <div class="onoffswitch">
                                    <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_consultar_envios" data-db-table="clientesusuarios" data-db-field="permisoConsultarAlbaran" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso para consultar/gestionar envios" <?php if ($permisoConsultarAlbaran == "S") { ?>checked  <?php } ?> onchange="if (document.getElementById('permisos_nuevo_envio').checked == false && this.checked == false) {
                                                    document.getElementById('permisos_envios').checked = false;
                                                } else if (this.checked) {
                                                    document.getElementById('permisos_envios').checked = true;
                                                }
                                           ">
                                    <label class="onoffswitch-label" for="permisos_consultar_envios">
                                        <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                        <span class="onoffswitch-switch"></span>
                                    </label>
                                </div>

                                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Mantenimiento de envíos</div>
                            </div>

                            <div style="float:left; margin-top: 10px; margin-left:100px; width:calc(100% - 50px)">El usuario podrá gestionar los envíos.</div>


                            <div style="float:left; width:calc(100% - 50px); margin-top:20px; margin-left:50px;">
                                <input type="checkbox" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> <?php if ($enviosUsuario == "1") { ?> checked="checked" <?php } ?> name="envios_usuario" id="envios_usuario" data-db-table="clientesusuarios" data-db-field="enviosUsuario" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Solo visualiza envios grabados por el"/>
                                <label class="label" style="width:380px;" for="envios_usuario">El usuario solo visualizará los envíos grabados por él.</label>
                            </div>
                        </div>

                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_recogidas" <?php if ($permisoRecogidas == "S") { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_recogidas">
                                    <span class="onoffswitch-inner"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Recogidas</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá documentar y gestionar recogidas.</div>

                            <div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
                                <input type="checkbox" <?php if ($recogidasUsuario == "1") { ?> checked="checked" <?php } ?> name="recogidas_usuario" id="recogidas_usuario" data-db-table="clientesusuarios" data-db-field="recogidasUsuario" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Solo visualiza recogidas grabadas por el"/>
                                <label class="label" style="width:380px;" for="recogidas_usuario">El usuario solo visualizará las recogidas grabadas por él.</label>
                            </div>

                            <div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
                                <input type="checkbox" <?php if ($permisoForzarRecogidaContacto == "1") { ?> checked="checked" <?php } ?> name="recogidas_forzar_origen" id="recogidas_forzar_origen" data-db-table="clientesusuarios" data-db-field="permisoForzarRecogidaContacto" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Forzar recogida solo con contacto vinculado"/>
                                <label class="label" style="width:460px;" for="recogidas_forzar_origen">El usuario solo podrá emitir recogidas con el contacto que tiene vinculado.</label>
                            </div>
                        </div>

                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_llegadas" data-db-table="clientesusuarios" data-db-field="permisoLlegadas" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso visualizar llegadas" <?php if ($permisoLlegadas == "1") { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_llegadas">
                                    <span class="onoffswitch-inner"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Llegadas</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá visualizar los envíos propios que debe recibir.</div>
                        </div>

                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_devoluciones" data-db-table="clientesusuarios" data-db-field="permisoDevoluciones" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso visualizar devoluciones" <?php if ($permisoDevoluciones == "1") { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_devoluciones">
                                    <span class="onoffswitch-inner"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Devoluciones</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá visualizar las devoluciones que debe recibir.</div>
                        </div>

                        <!-- se oculta por que afecta a varia partes del codigo, pero no se tiene que mostrar. -->
                        <div style="float:left; width:100%; margin-top:20px;display: none;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_incidencias" data-db-table="clientesusuarios" data-db-field="permisoIncidencias" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso incidencias (oculto)" <?php if ($permisoIncidencias == "S") { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_incidencias">
                                    <span class="onoffswitch-inner"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Incidencias</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá ver y resolver las incidencias derivadas de los servicios de envíos.</div>
                        </div>

                        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>

                        <div style="float:left; width:100%;">
                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px;">Limitación número tags</div>
                            <div style="float:left; margin-top: 10px; width:calc(100% - 50px)">Número mínimo de tags que debe de incluir el usuario a la hora de crear un envío o una recogida.</div>
                            <input class="input solo_numeros_decimales" type="number" name="permiso_tags_minimo" id="permiso_tags_minimo" min="0" style="width:55px; float:left; margin-top:20px;" value="<?php echo $tagsMin; ?>" data-db-table="clientesusuarios" data-db-field="tagsMin" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Numero minimo de tags obligatorios al crear envio/recogida"/>
                        </div>

                        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>

                        <div style="float:left; width:100%;">
                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px;">Vincular contacto</div>
                            <div style="float:left; margin-top: 10px; width:calc(100% - 50px)">Vinculando un contacto con el usuario este podrá saber que envíos debe recibir o emitir recogidas solo con esa dirección de origen.</div>
                            <input class="input_buscar" type="text" name="permiso_direccion_habitual" id="permiso_direccion_habitual" placeholder="Contacto" style="width:474px; float:left; margin-top: 20px;" 
                                   onkeyup="if (event.keyCode == 13) {
                                                   seleccionar_destinatario_intro(this.value);
                                               } else {
                                                   buscar_destinatario(this.value)
                                               }">

                            <div id="listado_buscar_destinatario" class="listado_busquedas" style="float: left; width: 494px; margin-top: 95px; max-height: 350px; overflow: auto; display: none;"></div>
                            <div style="float:left; width:100%">
                                <div id="datos_destinatario" style="float:left; margin-top:10px; width:495px; background:#f0f0f1"></div>
                            </div>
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




                <!--Menu ecommerce-->
                <div id="menu_permisos_menu_ecommerce" style="width:calc(12.5% + 9.2px); float:left;">
                    <div style="float:left; width:100%; margin-top:20px; <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> color:#AAA; <?php }?>">
                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_menu_ecommerce" data-db-table="clientesusuarios" data-db-field="permisoMenuEcommerce" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso acceso menu ecommerce" <?php if (intval($permisoMenuEcommerce) == 1) { ?>checked  <?php } ?>>
                                <label class="onoffswitch-label" for="permisos_menu_ecommerce">
                                    <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Ecommerce</div>
                        </div>

                        <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá crear nuevas integraciones con tiendas y marketplace.</div>
                    </div>
                </div>








                <!--drecto-->
                <div id="menu_permisos_directo" style="width:calc(12.5% + 9.2px); float:left;">
                    <div style="float:left; width:100%; margin-top:20px; <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> color:#AAA; <?php }?>">
                        <div class="onoffswitch">
                            <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_directos" data-db-table="clientesusuarios" data-db-field="permisodirectos,permisoconsultardirectos,permiso_ver_precio_detalle_directos" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Toggle maestro Directos" <?php if (intval($permisoDirecto) == 1 || intval($permisoDirectoMan) == 1 || intval($permisoDirectoPrecio) == 1) { ?>checked  <?php } ?> onchange="
                                        if (this.checked) {
                                            document.getElementById('permisos_nuevo_directo').checked = true;
                                            document.getElementById('permisos_consultar_directos').checked = true;
                                            document.getElementById('permisos_precio_directos').checked = true;
                                        } else {
                                            document.getElementById('permisos_nuevo_directo').checked = false;
                                            document.getElementById('permisos_consultar_directos').checked = false;
                                            document.getElementById('permisos_precio_directos').checked = false;

                                        }">
                            <label class="onoffswitch-label" for="permisos_directos">
                                <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                <span class="onoffswitch-switch"></span>
                            </label>
                        </div>

                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Directos</div>

                        <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_nuevo_directo" data-db-table="clientesusuarios" data-db-field="permisodirectos" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso documentar directos" <?php if (intval($permisoDirecto) == 1) { ?>checked  <?php } ?> onchange="if (document.getElementById('permisos_consultar_directos').checked == false && this.checked == false && document.getElementById('permisos_precio_directos').checked == false) {
                                                document.getElementById('permisos_directos').checked = false;
                                            } else if (this.checked) {
                                                document.getElementById('permisos_directos').checked = true;
                                            }
                                       " >
                                <label class="onoffswitch-label" for="permisos_nuevo_directo">
                                    <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Nuevo directo</div>
                        </div>

                        <div style="float:left; margin-top: 10px; margin-left:100px; width:calc(100% - 50px)">El usuario podrá documentar directos.</div>


                        <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_consultar_directos" data-db-table="clientesusuarios" data-db-field="permisoconsultardirectos" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso gestionar directos" <?php if (intval($permisoDirectoMan) == 1) { ?>checked  <?php } ?> onchange="if (document.getElementById('permisos_nuevo_directo').checked == false && this.checked == false && document.getElementById('permisos_precio_directos').checked == false) {
                                                document.getElementById('permisos_directos').checked = false;
                                            } else if (this.checked) {
                                                document.getElementById('permisos_directos').checked = true;
                                            }
                                       ">
                                <label class="onoffswitch-label" for="permisos_consultar_directos">
                                    <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Mantenimiento de directos</div>
                        </div>

                        <div style="float:left; margin-top: 10px; margin-left:100px; width:calc(100% - 50px)">El usuario podrá gestionar los directos.</div>

                        <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_precio_directos" data-db-table="clientesusuarios" data-db-field="permiso_ver_precio_detalle_directos" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso ver precio de directos" <?php if (intval($permisoDirectoPrecio) == 1) { ?>checked  <?php } ?> onchange="if (document.getElementById('permisos_nuevo_directo').checked == false && this.checked == false && document.getElementById('permisos_consultar_directos').checked == false) {
                                                document.getElementById('permisos_directos').checked = false;
                                            } else if (this.checked) {
                                                document.getElementById('permisos_directos').checked = true;
                                            }
                                       ">
                                <label class="onoffswitch-label" for="permisos_precio_directos">
                                    <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Ver precio de directos</div>
                        </div>

                        <div style="float:left; margin-top: 10px; margin-left:100px; width:calc(100% - 50px)">El usuario podrá ver el precio de un directo.</div>

                    </div>
                </div>
                <!--drecto-->


                <div id="menu_permisos_follow" style="width:calc(12.5% + 9.2px); float:left;">
                    <div style="float:left; margin-left:5px; <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> color:#AAA; <?php }?>">
                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> id="permisos_followup" data-db-table="clientesusuarios" data-db-field="permisoFollowup" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso follow-up" <?php if ($permisoFollowup == 1) { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_followup">
                                    <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Follow-up</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá crear y gestionar notificaciones de follow-up.</div>
                        </div>
                    </div>
                </div>

                <div id="menu_permisos_packaging" style="width:calc(12.5% + 9.2px); float:left;">
                    <div style="float:left; margin-left:5px;">
                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_pedidos" data-db-table="clientesusuarios" data-db-field="permisoPedidos" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso packaging/pedidos material" <?php if ($permisoPedidos == "S") { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_pedidos">
                                    <span class="onoffswitch-inner"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Packaging</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá ver y documentar sus pedidos de material.</div>
                        </div>
                    </div>
                </div>

                <div id="menu_permisos_logistica" style="width:calc(12.5% + 9.2px); float:left;">
                    <div style="float:left; margin-left:5px; <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> color:#AAA; <?php }?>">
                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_stock" data-db-table="clientesusuarios" data-db-field="permisoGestionStock" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso gestion de stock" <?php if ($permisoGestionStock == "S") { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_stock">
                                    <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Gestión de stock</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá realizar pedidos de material. Además el administrador podrá crear y editar packs y editar la información de los productos.</div>


                            <div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
                                <input type="checkbox" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> <?php if ($permisoLogisticaMasivo == "1") { ?> checked="checked" <?php } ?> name="permisos_masivos_logistica" id="permisos_masivos_logistica" data-db-table="clientesusuarios" data-db-field="permisoLogisticaMasivo" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso pedidos masivos logistica"/>
                                <label class="label" style="width:380px;" for="permisos_masivos_logistica">El usuario podrá crear pedidos masivos de logística.</label>
                            </div>
                        </div>

                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_entradas" data-db-table="clientesusuarios" data-db-field="permisoNuevasEntradas" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso entradas almacen (admin)" <?php if ($permisoNuevasEntradas == "S") { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_entradas">
                                    <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Entradas</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El administrador podrá hacer un seguimiento de las entradas a almacén. <em>(opción solo válida para administradores)</em></div>
                        </div>

                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_salidas" data-db-table="clientesusuarios" data-db-field="permisoNuevasSalidas" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso salidas almacen (admin)" <?php if ($permisoNuevasSalidas == "S") { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_salidas">
                                    <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Salidas</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El administrador podrá gestionar el stock y las salidas. <em>(opción solo válida para administradores)</em></div>
                        </div>

                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> class="onoffswitch-checkbox" id="permisos_pedidos_logistica" data-db-table="clientesusuarios" data-db-field="permisoPedidosLogistica" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso ver pedidos logistica (usuario)" <?php if ($permisoPedidosLogistica == "1") { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_pedidos_logistica">
                                    <span class="<?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> onoffswitch-inner-desactivado <?php }else{?> onoffswitch-inner <?php }?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Pedidos</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá ver sus pedidos. <em>(opción solo válida para usuarios)</em></div>
                        </div>

                        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>

                        <div style="float:left; width:100%;">
                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px;">Número pedidos semana</div>
                            <div style="float:left; margin-top: 10px; width:calc(100% - 50px)">Número máximo de pedidos que podrá realizar el usuario a la semana sin tener que ser aprobados por un administrador.</div>
                            <input class="input solo_numeros_decimales" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> type="number" name="permiso_pedidos_semana" id="permiso_pedidos_semana" min="0" style="width:55px; float:left; margin-top:20px;" value="<?php echo $maxPedidosSemana; ?>" data-db-table="clientesusuarios" data-db-field="maxPedidosSemana" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Max pedidos por semana sin aprobacion admin">
                        </div>

                        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>
                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'">Filtrar productos por tags</div>
                        <div style="float:left; margin-top: 10px; width:100%">Opción solo disponible para usuarios</div>
                        <input class="input_buscar" type="text" name="permiso_logistica_etiquetas" <?php if($_SESSION["tipoCliente"] == 'Externo'){ ?> disabled="true" <?php }?> id="permiso_logistica_etiquetas" placeholder="Tags" style="width:728px; float:left; margin-top:20px" onkeyup="buscar_etiqueta(this.value)"/>
                        <div id="listado_permiso_logistica_etiquetas" class="listado_busquedas" style="float:left; width: 748px; margin-top: 574px; z-index:1;"></div>
                        <div id="mostrar_etiquetas" style="float:left; width:100%;"></div>
                        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>
                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'">Limitaciones de pedidos</div>
                        <div style="float:left; margin-top: 10px; width:100%">Opción solo disponible para usuarios</div>
                        <div id="mostrar_limitaciones" style="float:left; width:100%; margin-top:20px;"></div>
                    </div>

                </div>


                <div id="menu_permisos_configuracion" style="width:calc(12.5% + 9.2px); float:left;">
                    <div style="float:left; width:100%; margin-top:20px; display: none">
                        <div class="onoffswitch">
                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_administracion" data-db-table="clientesusuarios" data-db-field="permisoAdministracion3" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso administracion (oculto)" <?php if ($permisoAdministacion == "1") { ?>checked  <?php } ?> onchange="comprobacion_administracion('administracion');">
                            <label class="onoffswitch-label" for="permisos_administracion">
                                <span class="onoffswitch-inner"></span>
                                <span class="onoffswitch-switch"></span>
                            </label>
                        </div>

                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Administración</div>
                        <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá acceder a la facturación y podrá recibir notificaciones cuando haya disponible una nueva factura.</div>
                    </div>

                    <div style="float:left; width:100%; margin-top:20px;">
                        <div class="onoffswitch">
                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_configuracion" data-db-table="clientesusuarios" data-db-field="permisoConfiguracion" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso acceso configuracion cuenta" <?php if ($permisoConfiguracion == "1") { ?>checked  <?php } ?> onchange="comprobacion_administracion('otro');">
                            <label class="onoffswitch-label" for="permisos_configuracion">
                                <span class="onoffswitch-inner"></span>
                                <span class="onoffswitch-switch"></span>
                            </label>
                        </div>

                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Configuración</div>
                        <div style="float:left; margin-top: 10px; margin-left:10px; width:calc(100% - 110px)">El usuario podrá acceder a la configuración de la cuenta.</div>
                    </div>

                    <div style="float:left; width:100%; margin-top:20px; margin-left:50px; display: none;">
                        <div class="onoffswitch">
                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_servicios" data-db-table="clientesusuarios" data-db-field="permisoServicios" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso servicios predeterminados (oculto)" <?php if ($permisoServicios == "1") { ?>checked  <?php } ?> onchange="comprobacion_administracion('otro');">
                            <label class="onoffswitch-label" for="permisos_servicios">
                                <span class="onoffswitch-inner"></span>
                                <span class="onoffswitch-switch"></span>
                            </label>
                        </div>

                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Servicios</div>
                        <div style="float:left; margin-top: 10px; margin-left:10px; width:calc(100% - 110px)">El usuario podrá seleccionar los servicios predeterminados para envíos y recogidas.</div>
                    </div>

                    <div style="float:left; width:100%; margin-top:20px;">
                        <div class="onoffswitch">
                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_contactos" data-db-table="clientesusuarios" data-db-field="permisoContactos" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso crear/gestionar contactos" <?php if ($permisoContactos == "1") { ?>checked  <?php } ?> >
                            <label class="onoffswitch-label" for="permisos_contactos">
                                <span class="onoffswitch-inner"></span>
                                <span class="onoffswitch-switch"></span>
                            </label>
                        </div>

                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Contactos</div>
                        <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá crear y gestionar los contactos.</div>
                    </div>

                    <div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
                        <input type="checkbox" <?php if ($contactosUsuario == "1") { ?> checked="checked" <?php } ?> name="contactos_usuario" id="contactos_usuario" data-db-table="clientesusuarios" data-db-field="contactosUsuario" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Solo ve direcciones habituales asignadas"/>
                        <label class="label" style="width:475px;" for="contactos_usuario">El usuario solo visualizará las direcciones habituales que tenga asignadas.</label>
                    </div>  
                    <div style="float:left; width:100%; margin-top:20px;">
                        <div class="onoffswitch">
                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_fyt" data-db-table="clientesusuarios" data-db-field="permisoFacturacionTarifas" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Toggle maestro facturacion/tarifas/presupuesto" <?php if ($permisoFacturacionTarifas == "1") { ?>checked  <?php } ?> onchange="comprobacion_permisos_fyt();">
                            <label class="onoffswitch-label" for="permisos_fyt">
                                <span class="onoffswitch-inner"></span>
                                <span class="onoffswitch-switch"></span>
                            </label>
                        </div>

                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Facturación</div>
                        <div style="float:left; margin-top: 10px; margin-left:10px; width:calc(100% - 110px)">El usuario podrá acceder a la facturación, ver la tarifas y calcular el precio de los envíos.</div>
                    </div>

                    <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                        <div class="onoffswitch">
                            <input s="myGroup" type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_facturacion" data-db-table="clientesusuarios" data-db-field="permisoFacturas" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso acceso facturacion" <?php if ($permisoFacturas == "S") { ?>checked  <?php } ?> onchange="comprobacion_permisos_fytA('otro');">
                            <label class="onoffswitch-label" for="permisos_facturacion">
                                <span class="onoffswitch-inner"></span>
                                <span class="onoffswitch-switch"></span>
                            </label>
                        </div>

                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Facturación</div>
                        <div style="float:left; margin-top: 10px; margin-left:10px; width:calc(100% - 110px)">El usuario podrá acceder a la facturación y podrá recibir notificaciones cuando haya disponible una nueva factura.</div>
                    </div>


                    <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                        <div class="onoffswitch">
                            <input s="myGroup" type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_tarifas" data-db-table="clientesusuarios" data-db-field="permisoTarifas" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso ver tarifas" <?php if ($permisoTarifas == "S") { ?>checked  <?php } ?> onchange="comprobacion_permisos_fytA('otro');">
                            <label class="onoffswitch-label" for="permisos_tarifas">
                                <span class="onoffswitch-inner"></span>
                                <span class="onoffswitch-switch"></span>
                            </label>
                        </div>

                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Ver tarifas</div>
                        <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá acceder a las tarifas y descargarlas.</div>
                    </div>


                    <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                        <div class="onoffswitch">
                            <input s="myGroup" type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_presupuesto" data-db-table="clientesusuarios" data-db-field="permisoPresupuesto" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso ver precio envios" <?php if ($permisoPresupuesto == "S") { ?>checked  <?php } ?> onchange="comprobacion_permisos_fytA('otro');">
                            <label class="onoffswitch-label" for="permisos_presupuesto">
                                <span class="onoffswitch-inner"></span>
                                <span class="onoffswitch-switch"></span>
                            </label>
                        </div>

                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Ver precio del envío</div>
                        <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podra calcular el precio de los envíos.</div>
                    </div>
                </div>

                <div id="menu_permisos_notificaciones" style="width:calc(10% + 9.2px); float:left;">
                    <div style="float:left; margin-left:5px;">
                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_notificaciones_gestiones" data-db-table="clientesusuarios" data-db-field="permisoNotificacionesGestiones" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso ver gestiones transporte" <?php if ($permisoNotificacionesGestiones == 1) { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_notificaciones_gestiones">
                                    <span class="onoffswitch-inner"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Gestiones</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá visualizar las gestiones de transporte.</div>
                        </div>
                        <div style="float:left; width:100%; margin-top:20px;">
                            <div class="onoffswitch">
                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_notificaciones_siniestros" data-db-table="clientesusuarios" data-db-field="permisoNotificacionesSiniestros" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="cargar_permisos_por_usuarios.php" data-db-notes="Permiso ver siniestros envios" <?php if ($permisoNotificacionesSiniestros == 1) { ?>checked  <?php } ?> >
                                <label class="onoffswitch-label" for="permisos_notificaciones_siniestros">
                                    <span class="onoffswitch-inner"></span>
                                    <span class="onoffswitch-switch"></span>
                                </label>
                            </div>

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Siniestros</div>
                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá visualizar los siniestros de los envíos.</div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    <?php
} else {
    ?>
    <script>
        $("#permisos_usuario_cliente").attr("checked", "true");
        function buscar_etiqueta(buscar) {
            var n = buscar.trim().length;

            var html = "";

            if (etiquetas.length > 0) {
                if (n > 0) {
                    for (i = 0; i < etiquetas.length; i++) {
                        if (etiquetas[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                            var nombre = etiquetas[i][1];

                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_etiqueta('" + i + "')\"><div style='float: left'>" + nombre + "</div></div>"
                        }
                    }
                } else {
                    document.getElementById('listado_permiso_etiquetas').style.display = "none";
                }


                if (html == "") {
                    document.getElementById('listado_permiso_etiquetas').style.display = "none";
                } else {
                    document.getElementById('listado_permiso_etiquetas').style.display = "block";
                    document.getElementById('listado_permiso_etiquetas').innerHTML = html;
                }
            }
        }

        function seleccionar_etiqueta(buscar) {
            var idEtiqueta = etiquetas[buscar][0];
            var nombre = etiquetas[buscar][1];
            var color = etiquetas[buscar][2];

            var existe = false;

            for (i = 0; i < etiquetasUsuario.length; i++) {
                if (etiquetasUsuario[i][0] == idEtiqueta)
                    existe = true;
            }


            if (existe == false) {
                var etiqueta = new Array();

                etiqueta.push(idEtiqueta);
                etiqueta.push(nombre);
                etiqueta.push(color);

                etiquetasUsuario.push(etiqueta);
                document.getElementById('permiso_etiquetas').value = '';
            }


            buscar_etiqueta("");


            dibujar_etiqueta();
        }

        function dibujar_etiqueta() {
            var html = '';

            for (i = etiquetasUsuario.length - 1; i >= 0; i--) {
                html = html + '<div class="etiqueta" style="background:#' + etiquetasUsuario[i][2] + '; cursor: default;">';
                html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + etiquetasUsuario[i][1] + '</div>';
                html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_etiqueta(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                html = html + '</div>';
            }

            document.getElementById('mostrar_etiquetas').innerHTML = html;
        }

        function borrar_etiqueta(num) {
            etiquetasUsuario.splice(num, 1);

            dibujar_etiqueta();
        }

        var etiquetasUsuario = new Array();
        function cargar_etiquetas() {
            $.ajax({
                url: 'cargar_etiquetas.php',
                success: function (response) {
                    etiquetas = response;

                    var parametros = {"idUsuario": <?php echo $idUsuario2; ?>};

                    $.ajax({
                        data: parametros,
                        url: 'cargar_etiquetas_usuario_cliente.php',
                        type: 'post',
                        success: function (response) {

                            for (i = 0; i < response.length; i++) {
                                var etiqueta = new Array();

                                etiqueta.push(response[i][0]);
                                etiqueta.push(response[i][1]);
                                etiqueta.push(response[i][2]);

                                etiquetasUsuario.push(etiqueta);
                            }

                            dibujar_etiqueta();

                        }, dataType: "json"
                    });



                }, dataType: "json"
            });
        }
        function buscar_destinatario(buscar) {
            var n = buscar.trim().length;
            var html = "";
            if (direccionesHabituales.length > 0) {
                if (n > 1) {
                    var i = 0;
                    var contador = 0;
                    while (i < direccionesHabituales.length && contador < 50) {
                        if (direccionesHabituales[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || direccionesHabituales[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                            var codigo = direccionesHabituales[i][1];
                            var nombre = direccionesHabituales[i][2];
                            var direccion = direccionesHabituales[i][3];
                            var poblacion = direccionesHabituales[i][4];
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_destinatario('" + i + "')\"><div style='float: left'>" + codigo + " - " + nombre + "</div><div style='float: left; font-size: 12px; margin-left: 15px; margin-top: 1px;'>(" + direccion + ", " + poblacion + ")</div></div>"

                            contador++;
                        }

                        i++;
                    }
                } else {
                    document.getElementById('listado_permiso_contactos').style.display = "none";
                }



                if (html == "") {
                    document.getElementById('listado_permiso_contactos').style.display = "none";
                } else {
                    document.getElementById('listado_permiso_contactos').style.display = "block";
                    document.getElementById('listado_permiso_contactos').innerHTML = html;
                }
            }
        }





        function seleccionar_destinatario(num) {
            var codigo = direccionesHabituales[num][1];
            var destinatario = direccionesHabituales[num][2];
            var direccion = direccionesHabituales[num][3];
            var poblacion = direccionesHabituales[num][4];
            var codigoPostal = direccionesHabituales[num][5];
            var telefono = direccionesHabituales[num][6];
            var email = direccionesHabituales[num][7];
            var movil = direccionesHabituales[num][8];
            var pais = direccionesHabituales[num][13];



            var html = "";

            html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 425px; overflow: hidden; height: 16px;">' + destinatario + '</div>';
            html = html + '<div style="float: right; margin-top: 10px; margin-right: 10px; cursor:pointer;" onclick="document.getElementById(\'datos_destinatario\').innerHTML=\'\'"><img src="img/close.png" width="20" height="20"></div>';
            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + codigo + '</div>';
            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + direccion + '</div>';
            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + codigoPostal + '&nbsp;' + poblacion + '</div>';
            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + pais.toUpperCase() + '</div>';
            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + telefono + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Móvil: ' + movil + '</div>';
            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Email: ' + email + '</div>';
            html = html + '<button class="boton" style="float:right; margin-top: 10px; margin-bottom:10px; margin-right:10px;" onclick="anadir_destinatario(' + num + ');">Añadir</button>';
            document.getElementById('datos_destinatario').innerHTML = html;

            document.getElementById('permiso_contactos').value = "";

            buscar_destinatario("");
        }



        function anadir_destinatario(num) {
            var idDireccionHabitual = direccionesHabituales[num][0];


            var existe = false;

            for (i = 0; i < direccionesHabitualesUsuario.length; i++) {
                if (direccionesHabitualesUsuario[i][0] == idDireccionHabitual)
                    existe = true;
            }




            if (existe == false) {
                var dir = new Array();

                dir.push(idDireccionHabitual);
                dir.push(num);

                direccionesHabitualesUsuario.push(dir);

                dibujar_direcciones();
            }


            document.getElementById('datos_destinatario').innerHTML = '';

        }


        function dibujar_direcciones() {

            var html = '';

            if (direccionesHabitualesUsuario.length > 0) {
                html = html + '<table width="100%" border="0" cellspacing="0" cellpadding="10">';
                html = html + '<tr class="border_bottom2">';
                html = html + '<td><strong>Código</strong></td>';
                html = html + '<td><strong>Nombre</strong></td>';
                html = html + '<td><strong>C.P.</strong></td>';
                html = html + '<td><strong>Población</strong></td>';
                html = html + '<td><strong>Dirección</strong></td>';
                html = html + '<td>&nbsp;</td>';
                html = html + '</tr>';


                for (i = 0; i < direccionesHabitualesUsuario.length; i++) {
                    var num = direccionesHabitualesUsuario[i][1];


                    var codigo = direccionesHabituales[num][1];
                    var destinatario = direccionesHabituales[num][2];
                    var direccion = direccionesHabituales[num][3];
                    var poblacion = direccionesHabituales[num][4];
                    var codigoPostal = direccionesHabituales[num][5];


                    html = html + '<tr class="border_bottom">';
                    html = html + '<td>' + codigo + '</td>';
                    html = html + '<td>' + destinatario + '</td>';
                    html = html + '<td>' + codigoPostal + '</td>';
                    html = html + '<td>' + poblacion + '</td>';
                    html = html + '<td>' + direccion + '</td>';
                    html = html + '<td><div style="cursor:pointer;" onclick="borrar_direccion(' + i + ')"><img src="img/eliminar2.png" width="20" height="20" /></div></td>';
                    html = html + '</tr>';

                }

                html = html + '</table>';
            }

            document.getElementById('mostrar_contactos').innerHTML = html;
        }



        function borrar_direccion(num) {
            direccionesHabitualesUsuario.splice(num, 1);

            dibujar_direcciones();
        }
        var direccionesHabitualesUsuario = new Array();

        function editar_usuario(idUsuario, permisoEnvios, permisoRecogidas, tipoUsuario) {
            var parametros = {"idUsuario": idUsuario, "permisoEnvios": permisoEnvios, "permisoRecogidas": permisoRecogidas, "tipoUsuario": tipoUsuario, "etiquetas": JSON.stringify(etiquetasUsuario), "direccioneshabituales": JSON.stringify(direccionesHabitualesUsuario)};

            $.ajax({
                data: parametros,
                url: 'editar_usuario_cliente.php',
                type: 'post',
                success: function (response) {
                    document.getElementById('boton_eliminar_usuario').style.display = 'none';
                    document.getElementById('boton_cancelar').style.display = 'none';
                    document.getElementById('boton_guardar_cambios').style.display = 'none';

                    document.getElementById('editar_permisos_mensaje_grabado').style.display = 'block';

                    if (tipoUsuario == "Administrador" || tipoUsuario == "Usuario") {
                        window.location.href = 'perfil_permisos.php?idUsuario=' + idUsuario;
                    }


                    setTimeout(function () {
                        document.getElementById('editar_permisos_mensaje_grabado').style.display = 'none';

                        document.getElementById('boton_eliminar_usuario').style.display = 'block';
                        document.getElementById('boton_cancelar').style.display = 'block';
                        document.getElementById('boton_guardar_cambios').style.display = 'block';

                    }, 3000);

                }
            });

        }

        function cargar_direcciones_habituales() {

            $.ajax({
                url: 'cargar_direcciones_habituales.php',
                success: function (response) {
                    direccionesHabituales = response;



                    var parametros = {"idUsuario": <?php echo $idUsuario2; ?>};

                    $.ajax({
                        data: parametros,
                        url: 'cargar_direcciones_usuario_cliente.php',
                        type: 'post',
                        success: function (response) {

                            for (y = 0; y < response.length; y++) {
                                var idDireccionHabitual = response[y];

                                var encontrada = false;
                                var x = 0;

                                while (encontrada == false && x < direccionesHabituales.length) {
                                    if (idDireccionHabitual == direccionesHabituales[x][0]) {
                                        encontrada = true;
                                        anadir_destinatario(x);
                                    }

                                    x = x + 1;
                                }


                            }

                            dibujar_direcciones();

                        }, dataType: "json"
                    });



                }, dataType: "json"

            });

        }
        cargar_etiquetas();
        cargar_direcciones_habituales();
        $("#boton_guardar_cambios").attr("onclick", "editar_usuario('" + <?php echo $idUsuario2; ?> + "', document.getElementById('permisos_envios').checked, document.getElementById('permisos_recogidas').checked, $('input[name=permisos_tipo]:checked').val());")
    </script>
    <div style="float:left; margin-top:10px;" class="xl">
        <div id="boton_permisos_configuracion" style="float:left; width:calc(33.3% - 18px); cursor:pointer; background:#29C1F0; color:#FFF; font-size: 22px; height: 70px;border:solid 2px #29C1F0;margin-top: -10px; margin-bottom: -9px;">
            <div style="float:left; margin-top: 18px; width: 100%;">
                <div style="float:left; text-align: center; margin-top:3px;width: 100%;">Configuración</div>
            </div>            
        </div>
        <!-- <div style="float:left; width:100%; font-family:'negrita', 'negritaIE';">Permisos</div> -->
        <div id="menu_permisos_transporte" style="width:100%; float:left;">
            <div style="float:left; margin-left:5px;">
                <div style="float:left; width:100%; margin-top:20px;">
                    <div class="onoffswitch">
                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_envios" <?php if ($permisoConsultarAlbaran == "S") { ?>checked  <?php } ?> >
                        <label class="onoffswitch-label" for="permisos_envios">
                            <span class="onoffswitch-inner"></span>
                            <span class="onoffswitch-switch"></span>
                        </label>
                    </div>

                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Envíos</div>
                    <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá ver los envios donde el destinatario sea un contacto vinculada a él o envios con tags asignados a él.</div>
                </div>






                <div style="float:left; width:100%; margin-top:20px;">
                    <div class="onoffswitch">
                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_recogidas" <?php if ($permisoRecogidas == "S") { ?>checked  <?php } ?> >
                        <label class="onoffswitch-label" for="permisos_recogidas">
                            <span class="onoffswitch-inner"></span>
                            <span class="onoffswitch-switch"></span>
                        </label>
                    </div>

                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Recogidas</div>
                    <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá ver las recogidas donde el origen sea un contacto vinculada a él o recogidas con tags asignados a él.</div>
                </div>


                <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>


                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'">Tags vinculados</div>
                <div style="float:left; margin-top: 10px; width:100%">Añada los tags que desee vincular al usuario para que este solo pueda ver envíos y recogidas con los tags indicados.</div>

                <input class="input_buscar" type="text" name="permiso_etiquetas" id="permiso_etiquetas" placeholder="Tags" style="width:728px; float:left; margin-top:20px" onkeyup="buscar_etiqueta(this.value)"/>
                <div id="listado_permiso_etiquetas" class="listado_busquedas" style="float:left; width: 748px; margin-top: 273px; z-index:1;"></div>

                <div id="mostrar_etiquetas" style="float:left; width:100%; margin-top:20px;"></div>



                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:10px;">Contactos vinculados</div>
                <div style="float:left; margin-top: 10px; width:100%">Añada que contactos desea vincular con el usuario.</div>

                <input class="input_buscar" type="text" name="permiso_contactos" id="permiso_contactos" placeholder="Contactos" style="width:728px; float:left; margin-top:20px" onkeyup="buscar_destinatario(this.value)"/>
                <div id="listado_permiso_contactos" class="listado_busquedas" style="float:left; width: 748px; margin-top: 395px; z-index:1;"></div>

                <div style="float:left; width:100%;">
                    <div id="datos_destinatario" style="float:left; margin-top:10px; width:495px; background:#f0f0f1"></div>
                </div>

                <div id="mostrar_contactos" style="float:left; width:100%; margin-top:20px;"></div>

            </div>
        </div>
    </div>
    <?php
}
?>
<script>
    var idUsuario = <?php echo $idUsuario2; ?>;
    var foto = $("#celda_" + idUsuario).attr("foto");
    if (foto.length == 0) {
        foto = "foto_perfil_pred_1.png";
    }

    $("#imgImagen_datosUsuarioSeleccionadoEdicion").css("background-image", "url('../myImpackta/img/fotoPerfil/" + foto + "')");
    var nombre = $("#celda_" + idUsuario).attr("nombre");
    var apellido = $("#celda_" + idUsuario).attr("apellido");
    var email = $("#celda_" + idUsuario).attr("email");
    var telefono = $("#celda_" + idUsuario).attr("telefono");
    var departamento = $("#celda_" + idUsuario).attr("departamento");
    var cargo = $("#celda_" + idUsuario).attr("cargo");
    if (cargo == "undefined") {
        cargo = "";
    }
    if (telefono == "undefined") {
        telefono = "";
    }
    if (departamento == "Sin departamento") {
        departamento = "";
    }
    
    console.log("inicio");

    $("#inputNombre_datosUsuarioSeleccionadoEdicion").val(nombre);
    $("#inputApellido_datosUsuarioSeleccionadoEdicion").val(apellido);
    $("#inputEmail_datosUsuarioSeleccionadoEdicion").val(email);
    $("#inputTelefono_datosUsuarioSeleccionadoEdicion").val(telefono);
    $("#inputDepartamento_datosUsuarioSeleccionadoEdicion").val(departamento);
    $("#inputCargo_datosUsuarioSeleccionadoEdicion").val(cargo);
    
    
    console.log(nombre);
    console.log(apellido);
    console.log(email);
    console.log(telefono);
    console.log(departamento);
    console.log(cargo);
    
    console.log("fin");

    function guardarCambiosEdicionUsuario() {

        var nombre = $("#inputNombre_datosUsuarioSeleccionadoEdicion").val();
        var apellido = $("#inputApellido_datosUsuarioSeleccionadoEdicion").val();
        var email = $("#inputEmail_datosUsuarioSeleccionadoEdicion").val(); //el email no se actualizara nunca, pues es el login y existen HC con respecto a esto.
        var telefono = $("#inputTelefono_datosUsuarioSeleccionadoEdicion").val();
        var departamentoInformativo = $("#inputDepartamento_datosUsuarioSeleccionadoEdicion").val();
        var cargo = $("#inputCargo_datosUsuarioSeleccionadoEdicion").val();
        var tipo = $("input[name='permisos_tipo']:checked").attr("id");
        var param = {
            "nombre": nombre,
            "apellido": apellido,
            "telefono": telefono,
            "departamentoInformativo": departamentoInformativo,
            "cargo": cargo,
            "tipo": tipo,
            "idUsuario": idUsuario
        }
        $.ajax({
            data: param,
            url: 'modificar_usuario.php',
            type: 'post',
            success: function (response) {
                Swal.fire({
                    text: "Cambios realizados con éxito."});
            }
        });
    }
    function comprobacion_permisos_fyt() {
        var permiso = <?php echo $_SESSION["permisoFacturacionTarifas"]; ?>;
        console.log(permiso);
        if (parseInt(permiso) == 1) {
            var check = $("#permisos_fyt").is(":checked");
            if (check) {
                $("#permisos_facturacion").prop("checked", "cheked");
                $("#permisos_tarifas").prop("checked", "cheked");
                $("#permisos_presupuesto").prop("checked", "cheked");
            } else {
                $("#permisos_facturacion").removeProp("checked");
                $("#permisos_tarifas").removeProp("checked");
                $("#permisos_presupuesto").removeProp("checked");
            }
        } else {
            //$("#permisos_fyt").removeProp("checked");
            $("#permisos_facturacion").removeProp("checked");
            $("#permisos_tarifas").removeProp("checked");
            $("#permisos_presupuesto").removeProp("checked");
        }

    }

    function comprobacion_permisos_fytA() {
        //var check = $("#permisos_fyt").is(":checked");
        var status = 0;
        $("input[s=myGroup]").each(function (el, n) {
            if ($(n).is(":checked")) {
                status++;
            }
        });

        if (status == 0) {
            $("#permisos_fyt").removeProp("checked");
        } else {
            $("#permisos_fyt").prop("checked", "cheked");
        }
        //return false;

//        if (check) {
//            $("#permisos_facturacion").prop("checked", "cheked");
//            $("#permisos_tarifas").prop("checked", "cheked");
//            $("#permisos_presupuesto").prop("checked", "cheked");
//        } else {
//            $("#permisos_facturacion").removeProp("checked");
//            $("#permisos_tarifas").removeProp("checked");
//            $("#permisos_presupuesto").removeProp("checked");
//        }
    }

</script>
<?php
$consulta = "SELECT idServicio FROM clientesusuariosservicios WHERE idUsuario='$idUsuario2'";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    ?>
    <script>
        anadir_limitacion_servicio('<?php echo $pos[0]; ?>');
    </script>
    <?php
}
?>
<script>
