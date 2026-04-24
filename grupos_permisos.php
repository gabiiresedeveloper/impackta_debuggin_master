<?php
include('connect.php');
include 'menu_izquierda.php';
include 'menu_superior.php';

$fechaActual = date("d/m/Y");
$idGrupo = $_GET["idGrupo"];
$servicios = $_SESSION["servicios"];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Perfil</title>
        <style>
            #tabla_usuarios_grupo_filter{
                width:474px;
                margin-bottom:10px;
            }
            @media screen and (max-width: 1615px){	
                #div_permisos{
                    width:1151px;
                }
                
                #input_tabla_usuarios_grupo_filter{
                    width: 300px;
                }
            }
            @media screen and (max-width: 1210px){	
                #div_permisos{
                    width:754px;
                }
            }

        </style>
        <script>
            var etiquetas = new Array();
            var usuarios = new Array();

            /**************************************************************
             *							SCROLL
             ***************************************************************/

            function scroll_menu(margen) {
                document.getElementById('boton_permisos_configuracion').style.background = "#1AC1F0";
                document.getElementById('boton_permisos_transporte').style.background = "#1AC1F0";
                document.getElementById('boton_permisos_logistica').style.background = "#1AC1F0";

                if (margen == 0) {
                    document.getElementById('boton_permisos_configuracion').style.background = "#148aad";
                } else if (margen == -100) {
                    document.getElementById('boton_permisos_transporte').style.background = "#148aad";
                } else if (margen == -200) {
                    document.getElementById('boton_permisos_logistica').style.background = "#148aad";
                }


                $("#menu_permisos").animate({
                    marginLeft: margen + "%"
                }, 500);
            }



            /**************************************************************
             *					LOGISTICA FILTRO ETIQUETAS
             ***************************************************************/


            function cargar_etiquetas() {
                $.ajax({
                    url: 'cargar_etiquetas.php',
                    success: function (response) {
                        etiquetas = response;
                    }, dataType: "json"
                });
            }



            function buscar_etiqueta(buscar) {
                var n = buscar.trim().length;

                var html = "";

                if (etiquetas.length > 0) {
                    if (n > 0) {
                        for (i = 0; i < etiquetas.length; i++) {
                            if (etiquetas[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                                var id = etiquetas[i][0];
                                var nombre = etiquetas[i][1];

                                html = html + "<div class='seleccion_lista' onclick=\"anadir_etiqueta('" + id + "')\"><div style='float: left'>" + nombre + "</div></div>"
                            }
                        }
                    } else {
                        document.getElementById('listado_permiso_logistica_etiquetas').style.display = "none";
                    }


                    if (html == "") {
                        document.getElementById('listado_permiso_logistica_etiquetas').style.display = "none";
                    } else {
                        document.getElementById('listado_permiso_logistica_etiquetas').style.display = "block";
                        document.getElementById('listado_permiso_logistica_etiquetas').innerHTML = html;
                    }
                }
            }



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



            function anadir_etiqueta(id) {
                var parametros = {"idEtiqueta": id, "idGrupo": "<?php echo $idGrupo; ?>"};

                $.ajax({
                    data: parametros,
                    url: 'anadir_etiqueta_grupo_logistica.php',
                    type: 'post',
                    success: function (response) {
                        filtro_logistica_etiquetas('<?php echo $idGrupo; ?>');

                        document.getElementById('permiso_logistica_etiquetas').value = "";

                        buscar_etiqueta('')
                    }
                });
            }


            function borrar_etiqueta(id) {
                if (confirm("¿Seguro que desea eliminar el tag?")) {
                    var parametros = {"idEtiqueta": id, "idGrupo": "<?php echo $idGrupo; ?>"};

                    $.ajax({
                        data: parametros,
                        url: 'borrar_etiqueta_grupo_logistica.php',
                        type: 'post',
                        success: function (response) {
                            filtro_logistica_etiquetas('<?php echo $idGrupo; ?>');
                        }
                    });
                }

            }



            /**************************************************************
             *					LIMITACIONES DE PEDIDOS
             ***************************************************************/

            function cargar_permisos_limtiaciones(grupo) {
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





            /**************************************************************
             *							GRUPOS
             ***************************************************************/

            function abrir_nuevo_grupo() {
                $('#sombra').fadeIn(100);
                $('#ventana_nuevo_grupo').delay(100);
                $('#ventana_nuevo_grupo').fadeIn(300);
            }



            /**************************************************************
             *						NUEVO GRUPO
             ***************************************************************/
            function nuevo_grupo(nombre) {
                if (nombre.trim().length == 0) {
                    Swal.fire({
  text: "Debe indicar un nombre para el nuevo grupo"});
                } else {
                    var parametros = {"nombre": nombre};

                    $.ajax({
                        data: parametros,
                        url: 'nuevo_grupo.php',
                        type: 'post',
                        success: function (response) {
                            window.location.href = 'grupos_permisos.php?idGrupo=' + response[0];
                        }, dataType: "json"
                    });
                }
            }



            /**************************************************************
             *						BORRAR GRUPO
             ***************************************************************/

            function borrar_grupo(grupo) {
                if (confirm("¿Seguro que desea eliminar el grupo?")) {
                    var parametros = {"idGrupo": grupo};

                    $.ajax({
                        data: parametros,
                        url: 'borrar_grupo.php',
                        type: 'post',
                        success: function (response) {
                            window.location.href = 'grupos_permisos.php?idGrupo=' + response[0];
                        }, dataType: "json"
                    });
                }
            }



            /**************************************************************
             *						EDITAR PERMISOS
             ***************************************************************/
            function editar_grupo(idGrupo, permisoEnvios, permisoRecogidas, permisoIncidencias, permisoPackaging, permisoGestionStock, permisoFollowup, permisoFacturacion, permisoTarifas, permisoPresupuesto, permisoAdministracion, permisoContactos, permisoPedidos, contactoUsuario, enviosUsuario, enviosGrupo, recogidasUsuario, recogidasGrupo, pedidosGrupo, permisoNuevoAlbaran, permisosLlegadas, tagsMin, pedidosSemana) {

                var parametros = {"idGrupo": idGrupo, "permisoEnvios": permisoEnvios, "permisoRecogidas": permisoRecogidas, "permisoIncidencias": permisoIncidencias, "permisoPackaging": permisoPackaging, "permisoGestionStock": permisoGestionStock, "permisoFollowup": permisoFollowup, "permisoFacturacion": permisoFacturacion, "permisoTarifas": permisoTarifas, "permisoPresupuesto": permisoPresupuesto, "permisoAdministracion": permisoAdministracion, "permisoContactos": permisoContactos, "permisoPedidos": permisoPedidos, "contactoUsuario": contactoUsuario, "enviosUsuario": enviosUsuario, "enviosGrupo": enviosGrupo, "recogidasUsuario": recogidasUsuario, "recogidasGrupo": recogidasGrupo, "pedidosGrupo": pedidosGrupo, "permisoNuevoAlbaran": permisoNuevoAlbaran, "permisosLlegadas": permisosLlegadas, "tagsMin": tagsMin, "pedidosSemana": pedidosSemana, "servicios": JSON.stringify(limitacionesServicios)};

                $.ajax({
                    data: parametros,
                    url: 'editar_grupo.php',
                    type: 'post',
                    success: function (response) {
                        document.getElementById('boton_eliminar_grupo').style.display = 'none';
                        document.getElementById('boton_cancelar').style.display = 'none';
                        document.getElementById('boton_guardar_cambios').style.display = 'none';

                        document.getElementById('editar_permisos_mensaje_grabado').style.display = 'block';


                        setTimeout(function () {
                            document.getElementById('editar_permisos_mensaje_grabado').style.display = 'none';

                            document.getElementById('boton_eliminar_grupo').style.display = 'block';
                            document.getElementById('boton_cancelar').style.display = 'block';
                            document.getElementById('boton_guardar_cambios').style.display = 'block';

                        }, 3000);
                    }
                });
            }



            /**************************************************************
             *							ABRIR USUARIOS
             ***************************************************************/

            function cargar_usuarios_grupo(grupo) {
                var parametros = {"idGrupo": grupo};

                $.ajax({
                    data: parametros,
                    url: 'cargar_usuarios_grupo.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_usuarios_grupo").html(response);
                    }
                });
            }


            function abrir_usuarios(grupo) {
                $('#sombra').fadeIn(100);

                var parametros = {"idGrupo": grupo};

                $.ajax({
                    data: parametros,
                    url: 'cargar_usuarios_tabla_grupo.php',
                    type: 'post',
                    success: function (response) {
                        $('#ventana_usuarios_grupo').delay(100);
                        $('#ventana_usuarios_grupo').fadeIn(300);

                        $("#mostrar_usuarios_editar_grupo").html(response);
                    }
                });
            }



            function seleccionar_usuario(user) {
                var existe = false;
                var i = 0;

                while (i < usuarios.length && existe == false) {
                    if (usuarios[i] == user) {
                        existe = true
                        usuarios.splice(i, 1);
                    }

                    i = i + 1
                }


                if (existe == true) {
                    document.getElementById('tabla_usuarios_fila_' + user).style.backgroundColor = "";
                    document.getElementById('tabla_usuarios_fila_' + user).style.color = "";
                } else {
                    document.getElementById('tabla_usuarios_fila_' + user).style.backgroundColor = "#1AC1F0";
                    document.getElementById('tabla_usuarios_fila_' + user).style.color = "#FFF";

                    usuarios.push(user);
                }
            }



            function anadir_usuarios_grupo(grupo) {
                if (usuarios.length == 0) {
                    Swal.fire({
  text: "Debe añadir mínimo un usuario al grupo"});
                } else {
                    var parametros = {"idGrupo": grupo, "usuarios": JSON.stringify(usuarios)};

                    $.ajax({
                        data: parametros,
                        url: 'anadir_usuarios_grupo.php',
                        type: 'post',
                        success: function (response) {

                            cargar_usuarios_grupo(grupo);

                            $('#ventana_usuarios_grupo').fadeOut(300);
                            $('#sombra').delay(300);
                            $('#sombra').fadeOut(100);
                        }
                    });
                }
            }
        </script>
    </head>

    <body>


        <!-- NUEVO GRUPO -->
        <div class="ventana" id="ventana_nuevo_grupo" style="width:365px; height:140px; margin-left:-180px; margin-top:-70px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Nuevo grupo</div><div class="ventana_close" onClick="$('#ventana_nuevo_grupo').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>  

            <input class="input" type="text" name="nuevo_grupo_nombre" id="nuevo_grupo_nombre" placeholder="Nombre" style="width:345px; float:left; margin-top:10px"/>

            <button class="boton" style="float:right; margin-top: 20px;" onClick="nuevo_grupo(document.getElementById('nuevo_grupo_nombre').value);">Guardar</button>
        </div>




        <!-- USUARIOS GRUPO -->
        <div class="ventana" id="ventana_usuarios_grupo" style="width:660px; height:470px; margin-left:-330px; margin-top:-235px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Usuarios</div><div class="ventana_close" onClick="$('#ventana_usuarios_grupo').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>  

            <div id="mostrar_usuarios_editar_grupo" style="float:left; width:100%;"></div>

            <button class="boton" style="float:right; margin-top: 20px;" onClick="anadir_usuarios_grupo('<?php echo $idGrupo; ?>');">Añadir</button>
        </div>



        <div class="contenido">
            <div class="titulo_menu">Perfil</div>


            <div class="xl" id="div_permisos">
                <div class="titulo">
                    <div style="float:left">Administrar permisos</div>        	


                </div>
                <div class="subrayado_titulo"></div>

                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:30px;" >
                    <div style="float:left; cursor:pointer;" onclick="window.location.href = 'perfil.php'">
                        <div style="float:left;"><img src="img/flecha2.png" width="20" height="16" /></div>
                        <div style="float:left; margin-left:10px;">Volver al perfil</div>
                    </div>
                </div>


                <div onclick="window.location.href = 'perfilNew.php'" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Usuarios</div>
                <div style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Grupos</div>

                <button class="boton" style="float:right;" onclick="abrir_nuevo_grupo();">Nuevo grupo</button>


                <?php
                if ($idGrupo != 0) {
                    ?>
                    <div style="width:100%; float:left; overflow-y: hidden; overflow-x: auto; height:150px; margin-bottom:20px; margin-top:30px;">
                        <?php
                        $consulta = "SELECT COUNT(*) FROM clientesgrupos WHERE idCliente='" . $_SESSION["idCliente"] . "'";
                        $resultDir = mysqli_query($link, $consulta);
                        if ($pos = mysqli_fetch_row($resultDir)) {
                            $anchura = ($pos[0] * 130);
                        }
                        ?>

                        <div style="float:left; width:<?php echo $anchura; ?>px;">
                            <?php
                            $encontrado = false;

                            $consulta = "SELECT idGrupo, nombre FROM clientesgrupos WHERE idCliente='" . $_SESSION["idCliente"] . "'";
                            $resultDir = mysqli_query($link, $consulta);
                            while ($pos = mysqli_fetch_row($resultDir)) {

                                $colores = array("9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a");

                                $random = rand(0, 14);
                                $color = $colores[$random];

                                $encontrado = true;
                                $cursor = "";

                                $colorTexto = "";
                                ?>
                                <div style="float:left; margin-right:40px; width:90px; height: 132px;">
                                    <?php
                                    if ($pos[0] != $idGrupo) {
                                        $color = "f0f0f1";
                                        $cursor = "cursor:pointer;";
                                    } else {
                                        $colorTexto = "color:#FFF;";
                                    }
                                    ?>
                                    <div style="width: 90px; height:75px;  font-family:'negrita', 'negritaIE'; font-size:50px; text-align:center; padding-top:15px; background:#<?php echo $color; ?>; <?php echo $cursor . $colorTexto; ?> -moz-border-radius:45px; -webkit-border-radius:45px; border-radius:45px;" onclick="window.location.href = 'grupos_permisos.php?idGrupo=<?php echo $pos[0]; ?>';"><?php echo strtoupper($pos[1][0]); ?></div>
                                    <div style="float:left; text-align:center; margin-top:10px; width:90px;"><?php echo $pos[1]; ?></div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>


                    <div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>   
                    <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; margin-top:20px;">Usuarios</div>

                    <button class="boton" style="float:right; margin-top: -40px;" onclick="abrir_usuarios('<?php echo $idGrupo; ?>');">Añadir usuario</button>


                    <div id="mostrar_usuarios_grupo" style="float:left; width:100%;"></div>




                    <div style="width:100%; height:1px; background:#c8c9cb; float:left;margin-top:20px;">&nbsp;</div>   
                    <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; margin-top:20px;">Permisos</div>


                    <?php
                    if ($encontrado == true) {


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
                        ?>        


                        <div id="boton_permisos_configuracion" style="float:left; width:calc(33.3% - 14px); cursor:pointer; background:#148AAD; color:#FFF; font-size: 22px; height: 70px;" onclick="scroll_menu(0)">
                            <div style="float:left; margin-top: 18px; margin-left: calc(50% - 97px);">
                                <div style="float:left;"><img src="img/configuracion.png" width="32" height="32" /></div>
                                <div style="float:left; margin-left: 15px; margin-top:3px;">Configuración</div>
                            </div>            
                        </div>



                        <div id="boton_permisos_transporte" style="float:left; width:calc(33.3% - 14px); cursor:pointer; background:#1AC1F0; color:#FFF; font-size: 22px; margin-left:20px; height: 70px;" onclick="scroll_menu(-100)">
                            <div style="float:left; margin-top: 18px; margin-left: calc(50% - 77px);">
                                <div style="float:left;"><img src="img/envios_0.png" width="30" height="31" /></div>
                                <div style="float:left; margin-left: 15px; margin-top:3px;">Transporte</div>
                            </div>            
                        </div>




                        <div id="boton_permisos_logistica" style="float:left; width:calc(33.3% - 14px); cursor:pointer; background:#1AC1F0; color:#FFF; font-size: 22px; margin-left:20px; height: 70px;" onclick="scroll_menu(-200)">
                            <div style="float:left; margin-top: 18px; margin-left: calc(50% - 68px);">
                                <div style="float:left;"><img src="img/logistica_0.png" width="30" height="30" /></div>
                                <div style="float:left; margin-left: 15px; margin-top:3px;">Logística</div>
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
                                        <div style="float:left; width:100%; margin-top:20px;display:none">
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

                        </div>



                        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>

                        <div id="editar_permisos_mensaje_grabado" style="float:left; width: 100%; background:#b4d143; margin-top:45px; color:#FFF; display:none">
                            <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                            <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Grupo editado con éxito</div>
                        </div>

                        <button id="boton_guardar_cambios" class="boton" style="float:right; margin-top: 50px; margin-left:20px;" onclick="editar_grupo(<?php echo $idGrupo; ?>, document.getElementById('permisos_consultar_envios').checked, document.getElementById('permisos_recogidas').checked, document.getElementById('permisos_incidencias').checked, document.getElementById('permisos_pedidos').checked, document.getElementById('permisos_stock').checked, document.getElementById('permisos_followup').checked, document.getElementById('permisos_facturacion').checked, document.getElementById('permisos_tarifas').checked, document.getElementById('permisos_presupuesto').checked, document.getElementById('permisos_administracion').checked, document.getElementById('permisos_contactos').checked, document.getElementById('permisos_pedidos_logistica').checked, document.getElementById('contactos_usuario').checked, document.getElementById('envios_usuario').checked, document.getElementById('envios_grupo').checked, document.getElementById('recogidas_usuario').checked, document.getElementById('recogidas_grupo').checked, document.getElementById('pedidos_grupo').checked, document.getElementById('permisos_nuevo_envio').checked, document.getElementById('permisos_llegadas').checked, document.getElementById('permiso_tags_minimo').value, document.getElementById('permiso_pedidos_semana').value);">Guardar cambios</button>


                        <button id="boton_cancelar" class="boton" style="float:right; margin-top: 50px;" onclick="window.location.href = 'perfil.php'">Cancelar</button>


                        <button id="boton_eliminar_grupo" class="boton_rojo" style="float:left; margin-top: 50px;" onclick="borrar_grupo(<?php echo $idGrupo; ?>);">Eliminar grupo</button>
                        <?php
                    }
                } else {
                    ?>
                    <div style="width:100%; float:left; margin-top:30px; text-align:center"><img src="img/alerta3.png" width="79" height="79" /></div>
                    <div style="width:100%; float:left; margin-top:30px; text-align:center; font-family: 'negrita', 'negritaIE'; font-size: 18px;">Aún no ha creado ningún grupo</div>
                    <?php
                }
                ?>


            </div>    
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>
<script>
    cargar_etiquetas();
    cargar_usuarios_grupo('<?php echo $idGrupo; ?>');
    filtro_logistica_etiquetas('<?php echo $idGrupo; ?>');
    cargar_permisos_limtiaciones('<?php echo $idGrupo; ?>');




    var limitacionesServicios = new Array();
    var servicios = <?php echo json_encode($_SESSION['servicios']); ?>;
    var colores = ["9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a"];







    function anadir_limitacion_servicio(id) {

        var existe = false;
        var i = 0;

        var codigo = id;
        var nombreServicio = '';



        while (i < servicios.length && existe == false) {
            if (id == servicios[i][0]) {
                nombreServicio = servicios[i][1];
                existe = true;

                var existe2 = false;
                var x = 0;


                while (x < limitacionesServicios.length && existe2 == false) {
                    if (id == limitacionesServicios[x][1]) {
                        existe2 = true;
                    }

                    x = x + 1;
                }


                if (existe2 == false) {
                    var serv = new Array();
                    var c = Math.floor(Math.random() * 15);

                    serv.push(colores[c]);
                    serv.push(id);
                    serv.push(nombreServicio);

                    limitacionesServicios.push(serv);
                }
            }

            i = i + 1;
        }




        dibujar_limitaciones_servcios();
    }


    function borrar_limitacion_etiqueta(num) {
        limitacionesServicios.splice(num, 1);

        dibujar_limitaciones_servcios();
    }




    function dibujar_limitaciones_servcios() {
        var html = '';

        for (i = limitacionesServicios.length - 1; i >= 0; i--) {
            html = html + '<div class="etiqueta" style="background:#' + limitacionesServicios[i][0] + '; cursor: default;">';
            html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + limitacionesServicios[i][2] + '</div>';
            html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_limitacion_etiqueta(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
            html = html + '</div>';
        }

        document.getElementById('mostrar_limitaciones_servicios').innerHTML = html;
    }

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
