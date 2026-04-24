<?php
include('connect.php');

include 'menu_izquierda.php';
include 'menu_superior.php';

$fechaActual = date("d/m/Y");

$idUsuario = $_GET["idUsuario"];
$idGrupo = 0;

$consulta = "SELECT idGrupo FROM clientesgrupos WHERE idCliente='" . $_SESSION["idCliente"] . "' LIMIT 1";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir)) {
    $idGrupo = $pos[0];
}



$servicios = $_SESSION["servicios"];



$tipoUsuario = "";

if (isset($_GET["tipoUsuario"])) {
    $tipoUsuario = $_GET["tipoUsuario"];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Perfil</title>
        <style>

            #fotoPerfil {
                height: 90px;
                width: 90px;
                background-repeat: no-repeat;
                background-position: 50%;
                border-radius: 50%;
            }



            #fotoPerfilNuevoUsuario {
                width: 90px;
                max-height: 90px;
            }

            #fotoPerfilNuevoUsuario img { 
                max-width: 100%;
                max-height:90px;
                -moz-border-radius:45px;
                -webkit-border-radius:45px;
                border-radius:45px;
            }


            @media screen and (max-width: 1615px){	
                #div_permisos{
                    width:1151px;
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
            var direccionesHabituales = new Array();
            var idDireccionHabitual = "";
            var limitacionesServicios = new Array();
            var servicios = <?php echo json_encode($_SESSION['servicios']); ?>;
            var colores = ["9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a"];



            $(document).ready(function () {
                $(document).click(function (e) {
                    if (document.getElementById('ayudar_permisos').style.display == "none") {
                    } else {
                        if (e.target.id != 'ayudar_permisos_i' && e.target.id != 'ayudar_permisos_cuadrado')
                            $('#ayudar_permisos').fadeToggle();
                    }
                });
            });



            /**************************************************************
             *							BORRAR USUARIO
             ***************************************************************/

            function borrar_usuario(usuario) {
                if (confirm("¿Seguro que desea eliminar el usuario?")) {
                    var parametros = {"idUsuario": usuario};

                    $.ajax({
                        data: parametros,
                        url: 'borrar_usuario.php',
                        type: 'post',
                        success: function (response) {
                            window.location.href = 'perfil_permisos.php?idUsuario=<?php echo $_SESSION["idUsuario"]; ?>';
                        }
                    });
                }
            }



            /**************************************************************
             *							EDITAR PERMISOS
             ***************************************************************/
            function editar_usuario(idUsuario, permisoEnvios, permisoRecogidas, permisoIncidencias, permisoPedidos, permisoGestionStock, permisoNuevasEntradas, permisoNuevasSalidas, permisoFollowup, permisoFacturas, permisoTarifas, permisoPresupuesto, permisoAdministracion, permisoContactos, permisoPedidosLogistica, contactosUsuario, tipoUsuario, enviosUsuario, recogidasUsuario, permisoNuevoAlbaran, permisoLlegadas, tagsMin, pedidosSemana, permisoLogisticaMasivo, permisoForzarRecogidaContacto, permisoConfiguracion, permisoServicios, permisoDevoluciones,permisoDirectos, permisoDirectosMan, permisoDirectosPrecio) {



                var parametros = {"idUsuario": idUsuario, "permisoEnvios": permisoEnvios, "permisoRecogidas": permisoRecogidas, "permisoIncidencias": permisoIncidencias, "permisoPedidos": permisoPedidos, "permisoGestionStock": permisoGestionStock, "permisoNuevasEntradas": permisoNuevasEntradas, "permisoNuevasSalidas": permisoNuevasSalidas, "permisoFollowup": permisoFollowup, "permisoFacturas": permisoFacturas, "permisoTarifas": permisoTarifas, "permisoPresupuesto": permisoPresupuesto, "permisoAdministracion": permisoAdministracion, "permisoContactos": permisoContactos, "permisoPedidosLogistica": permisoPedidosLogistica, "contactosUsuario": contactosUsuario, "tipoUsuario": tipoUsuario, "enviosUsuario": enviosUsuario, "recogidasUsuario": recogidasUsuario, "permisoNuevoAlbaran": permisoNuevoAlbaran, "idDireccionHabitual": idDireccionHabitual, "servicios": JSON.stringify(limitacionesServicios), "permisoLlegadas": permisoLlegadas, "tagsMin": tagsMin, "pedidosSemana": pedidosSemana, "permisoLogisticaMasivo": permisoLogisticaMasivo, "permisoForzarRecogidaContacto": permisoForzarRecogidaContacto, "permisoConfiguracion": permisoConfiguracion, "permisoServicios": permisoServicios, "permisoDevoluciones": permisoDevoluciones,"permisoDirectos":permisoDirectos, "permisoDirectosMan":permisoDirectosMan, "permisoDirectosPrecio":permisoDirectosPrecio};

                $.ajax({
                    data: parametros,
                    url: 'editar_usuario.php',
                    type: 'post',
                    success: function (response) {
                        document.getElementById('boton_eliminar_usuario').style.display = 'none';
                        document.getElementById('boton_cancelar').style.display = 'none';
                        document.getElementById('boton_guardar_cambios').style.display = 'none';

                        document.getElementById('editar_permisos_mensaje_grabado').style.display = 'block';


                        if (tipoUsuario == "Cliente") {
                            window.location.href = 'perfil_permisos_cliente.php?idUsuario=' + idUsuario;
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



            function filtro_logistica_etiquetas(usuario) {
                var parametros = {"usuario": usuario};

                $.ajax({
                    data: parametros,
                    url: 'cargar_etiquetas_usuario_logistica.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_etiquetas").html(response);
                    }
                });
            }



            function anadir_etiqueta(id) {
                var parametros = {"idEtiqueta": id, "idUsuario": "<?php echo $idUsuario; ?>"};

                $.ajax({
                    data: parametros,
                    url: 'anadir_etiqueta_usuario_logistica.php',
                    type: 'post',
                    success: function (response) {
                        filtro_logistica_etiquetas('<?php echo $idUsuario; ?>');

                        document.getElementById('permiso_logistica_etiquetas').value = "";

                        buscar_etiqueta('')
                    }
                });
            }


            function borrar_etiqueta(id) {
                if (confirm("¿Seguro que desea eliminar el tag?")) {
                    var parametros = {"idEtiqueta": id, "idUsuario": "<?php echo $idUsuario; ?>"};

                    $.ajax({
                        data: parametros,
                        url: 'borrar_etiqueta_usuario_logistica.php',
                        type: 'post',
                        success: function (response) {
                            filtro_logistica_etiquetas('<?php echo $idUsuario; ?>');
                        }
                    });
                }

            }





            function cargar_direcciones_habituales() {

                $.ajax({
                    url: 'cargar_direcciones_habituales.php',
                    success: function (response) {

                        direccionesHabituales = response;
                        cargar_vinculacion_direccion();

                    }, dataType: "json"

                });

            }



            /**************************************************************
             *					LIMITACIONES DE PEDIDOS
             ***************************************************************/

            function cargar_permisos_limtiaciones(usuario) {
                var parametros = {"usuario": usuario};

                $.ajax({
                    data: parametros,
                    url: 'cargar_limitaciones_pedidos.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_limitaciones").html(response);
                    }
                });
            }





            /**************************************************************
             *				ABRIR VENTANA NUEVO USUARIO
             ***************************************************************/

            function abrir_nuevo_usuario() {
                $('#sombra').fadeIn(100);

                $('#ventana_nuevo_usuario').delay(100);
                $('#ventana_nuevo_usuario').fadeIn(300);

            }


            function scroll_nuevo_usuario(margen) {

                if (margen == -540) {
                    var email = document.getElementById('nuevo_usuario_email').value;
                    var password = document.getElementById('nuevo_usuario_password').value;

                    if (email.trim().length == 0 || password.trim().length == 0) {
                        Swal.fire({
  text: "Debe indicar un email y una contraseña para el nuevo usuario"});
                    } else {
                        expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

                        if (!expr.test(email)) {
                            Swal.fire({
  text: "El email indicado es incorrecto"});
                        } else {
                            $("#ventana_nuevo_usuario").animate({
                                height: "440px",
                                marginTop: "-220px"
                            }, 500);

                            $("#nuevo_usuario_pasos").animate({
                                marginLeft: margen + "px",
                            }, 500);
                        }
                    }
                } else {
                    $("#ventana_nuevo_usuario").animate({
                        height: "270px",
                        marginTop: "-130px"
                    }, 500);

                    $("#nuevo_usuario_pasos").animate({
                        marginLeft: margen + "px",
                    }, 500);
                }
            }



            /**************************************************************
             *						NUEVO USUARIO
             ***************************************************************/

            function nuevo_usuario() {
                var formData = new FormData(document.getElementById("formularioNuevoUsuario"));
                $.ajax({
                    url: "nuevo_usuario.php",
                    type: "post",
                    dataType: "html",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if (response[0] == true) {
                            document.getElementById('nuevo_usuario_email').value = "";
                            document.getElementById('nuevo_usuario_password').value = "";

                            document.getElementById('nuevo_usuario_nombre').value = "";
                            document.getElementById('nuevo_usuario_apellidos').value = "";

                            document.getElementById('nuevo_usuario_telefono').value = "";
                            document.getElementById('nuevo_usuario_departamento').value = "";
                            document.getElementById('nuevo_usuario_cargo').value = "";

                            nuevo_usuario_borrar_avatar();

                            if (document.getElementById('nuevo_usuario_estandar').checked == true)
                                window.location.href = 'perfil_permisos.php?idUsuario=' + response[1];
                            else if (document.getElementById('nuevo_usuario_cliente').checked == true)
                                window.location.href = 'perfil_permisos_cliente.php?idUsuario=' + response[1];
                            else {
                                scroll_nuevo_usuario(0);

                                $('#ventana_nuevo_usuario').fadeOut(300);
                                $('#sombra').delay(300);
                                $('#sombra').fadeOut(100);
                            }
                        } else
                            Swal.fire({
  text: response[1]});

                    }, dataType: "json"
                });
            }



            /**************************************************************
             *						CAMBIO DE IMAGEN
             ***************************************************************/

            function nuevo_usuario_imagen_avatar(evt) {
                var files = evt.target.files;

                if (files.length == 1) {
                    //Solo admitimos imágenes.
                    if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg')) {
                        if (files[0].size > 2000000) {
                            Swal.fire({
  text: "La imagen debe de ocupar menos de 2Mb"});
                            nuevo_usuario_borrar_avatar();
                        } else {
                            var reader = new FileReader();

                            reader.onload = (function (theFile) {
                                return function (e) {
                                    document.getElementById("previsualizacion_nuevo_avatar").innerHTML = ['<img id="img_nuevo_avatar" src="', e.target.result, '" title="', escape(theFile.name), '"/>'].join('');

                                    setTimeout(function () {

                                        var anchura = document.getElementById('img_nuevo_avatar').width;
                                        var altura = document.getElementById('img_nuevo_avatar').height;

                                        var med = "width: 100%";

                                        if (anchura <= altura)
                                            med = "height: 90px";

                                        document.getElementById("fotoPerfilNuevoUsuario").innerHTML = ['<img src="', e.target.result, '" title="', escape(theFile.name), '" style="' + med + '"/>'].join('');

                                    }, 500);
                                };
                            })(files[0]);

                            reader.readAsDataURL(files[0]);

                        }
                    } else {
                        Swal.fire({
  text: "Solo puede seleccionar imágenes .png y .jpg"});
                        nuevo_usuario_borrar_avatar();
                    }
                } else {
                    nuevo_usuario_borrar_avatar();
                }
            }


            function nuevo_usuario_borrar_avatar() {
                document.getElementById('nuevo_usuario_avatar').value = "";

                document.getElementById('fotoPerfilNuevoUsuario').innerHTML = '<img src="img/foto_perfil_pred_0.png"/>';
            }
        </script>
    </head>

    <body>


        <!-- NUEVO USUARIO -->
        <div class="ventana" id="ventana_nuevo_usuario" style="width:542px; height:270px; margin-left:-270px; margin-top:-130px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Nuevo usuario</div><div class="ventana_close" onClick="$('#ventana_nuevo_usuario').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
            <form enctype="multipart/form-data" id="formularioNuevoUsuario" method="post">    
                <div style="float:left; width:540px; overflow:hidden;">
                    <div id="nuevo_usuario_pasos" style="float:left; width:1080px;">
                        <div style="float:left; width:540px;">
                            <div style="float:left; width:470px">Estás a punto de crear un nuevo usuario. Éste tendrá un rol de usuario estándar, pero podrás concederle algunos permisos desde el menú de administración. ¡Empecemos!</div>

                            <input class="input" type="text" name="nuevo_usuario_email" id="nuevo_usuario_email" placeholder="E-mail" style="width:517px; float:left; margin-top:30px" onKeyUp="if (event.keyCode == 13) {
                                document.getElementById('nuevo_usuario_password').focus();
                            }"/>
                            <input class="input" type="text" name="nuevo_usuario_password" id="nuevo_usuario_password" placeholder="Contraseña" style="width:517px; float:left; margin-top:20px"/>

                            <div class="boton" style="float:right; margin-top: 30px; margin-left:20px; height:36px" onClick="scroll_nuevo_usuario(-540);"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Siguiente</div></div>
                            <div class="boton" style="float:right; margin-top: 30px; height:36px" onClick="$('#ventana_nuevo_usuario').fadeOut(300);
                            $('#sombra').delay(300);
                            $('#sombra').fadeOut(100);"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Cancelar</div></div>
                        </div>

                        <div style="float:left; width:540px;">
                            <div style="float:left; width:520px">Algunos datos más…</div>

                            <div style="float:left; width:90px; height:90px; margin-top:30px; margin-left:5px;" onMouseOver="document.getElementById('nuevo_usuario_editar_avatar').style.display = 'block'" onMouseOut="document.getElementById('nuevo_usuario_editar_avatar').style.display = 'none'">
                                <div id="nuevo_usuario_editar_avatar" style="background-color: rgba(0,0,0,0.4); position:absolute; width: 90px; height:90px; -moz-border-radius:45px; -webkit-border-radius:45px; border-radius:45px; float:left; display:none; cursor:pointer" onClick="$('#nuevo_usuario_avatar').click();"><img style="margin-left:35px; margin-top:33px;" src="img/editar.png" width="19" height="19" /></div>
                                <div id="fotoPerfilNuevoUsuario"><img src="img/foto_perfil_pred_0.png"/></div>
                            </div>
                            <input type="file" name="nuevo_usuario_avatar" id="nuevo_usuario_avatar" style="display:none;"/>

                            <input class="input" type="text" name="nuevo_usuario_nombre" id="nuevo_usuario_nombre" placeholder="Nombre" style="width:390px; float:left; margin-top:30px; margin-left:30px;" onKeyUp="if (event.keyCode == 13) {
                                document.getElementById('nuevo_usuario_apellidos').focus();
                            }"/>
                            <input class="input" type="text" name="nuevo_usuario_apellidos" id="nuevo_usuario_apellidos" placeholder="Apellidos" style="width:390px; float:left; margin-top:20px; margin-left:30px;" onKeyUp="if (event.keyCode == 13) {
                                document.getElementById('nuevo_usuario_telefono').focus();
                            }"/>

                            <div style="float:left; margin-left:120px; margin-top:20px;">
                                <input type="radio" id="nuevo_usuario_administrador" name="nuevo_usuario_tipo" value="Administrador"><label for="nuevo_usuario_administrador">Administrador</label>
                                    <input type="radio" id="nuevo_usuario_estandar" name="nuevo_usuario_tipo" value="Usuario" checked><label style="margin-left:20px;" for="nuevo_usuario_estandar">Usuario estándar</label>
                                        <input type="radio" id="nuevo_usuario_cliente" name="nuevo_usuario_tipo" value="Cliente" checked><label style="margin-left:20px;" for="nuevo_usuario_cliente">Usuario cliente</label>
                                            </div>

                                            <input class="input" type="text" name="nuevo_usuario_telefono" id="nuevo_usuario_telefono" placeholder="Teléfono" style="width:517px; float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                                document.getElementById('nuevo_usuario_departamento').focus(); }"/>
                                            <input class="input" type="text" name="nuevo_usuario_departamento" id="nuevo_usuario_departamento" placeholder="Departamento" style="width:517px; float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                                document.getElementById('nuevo_usuario_cargo').focus(); }"/>
                                            <input class="input" type="text" name="nuevo_usuario_cargo" id="nuevo_usuario_cargo" placeholder="Cargo" style="width:517px; float:left; margin-top:20px"/>

                                            <div class="boton" style="float:right; margin-top: 30px; margin-left:20px; height:36px" onClick="nuevo_usuario();"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Finalizar</div></div>
                                            <div class="boton" style="float:right; margin-top: 30px; height:36px" onClick="scroll_nuevo_usuario(0);"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Atras</div></div>
                                            </div>
                                            </div>
                                            </div>
                                            </form>
                                            </div>

                                            <div class="contenido">
                                                <div class="titulo_menu">Perfil</div>


                                                <div class="xl" id="div_permisos">
                                                    <div class="titulo">
                                                        <div style="float:left">Administrar permisos</div>        	
<!--                                                        <div style="float:right; display:none;">
                                                            <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onclick="$('#ayudar_permisos').fadeToggle(200);"><img id="ayudar_permisos_i" src="img/info.png" width="20" height="20" /></div>

                                                            <div class="ayuda_videos" id="ayudar_permisos" style="display:none">
                                                                <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                                <div id="ayudar_permisos_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                                    <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                                    <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                                </div>
                                                            </div>

                                                        </div>-->


                                                    </div>
                                                    <div class="subrayado_titulo"></div>

                                                    <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:30px;" >
                                                        <div style="float:left; cursor:pointer;" onclick="window.location.href = 'perfil.php'">
                                                            <div style="float:left;"><img src="img/flecha2.png" width="20" height="16" /></div>
                                                            <div style="float:left; margin-left:10px;">Volver al perfil</div>
                                                        </div>
                                                    </div>

                                                    <div style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Usuarios</div>
                                                    <div onclick="window.location.href = 'grupos_permisos.php?idGrupo=<?php echo $idGrupo; ?>'" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Grupos</div>

                                                    <button class="boton" style="float:right;" onclick="abrir_nuevo_usuario();">Nuevo usuario</button>


                                                    <div style="float:left; width:100%; margin-top:5px;"><input class="input_buscar" type="text" name="buscar_usuario" id="buscar_usuario" placeholder="Buscar usuario" style="width:474px; float:left; margin-top: 20px;" onkeyup="dibujar_usuarios(this.value)"></div>
                                                    <div id="listado_usuarios" style="width:100%; float:left; overflow-y: hidden; overflow-x: auto; height:170px; margin-bottom:20px; margin-top:20px; font-size:12px;"></div>


                                                    <div style="width:100%; height:1px; background:#c8c9cb; float:left;">&nbsp;</div>    
                                                    <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px; margin-top:20px;">Permisos</div>


<?php
$consulta = "SELECT cg.nombre FROM clientesusuariosgrupos cug JOIN clientesgrupos cg ON cg.idGrupo=cug.idGrupo WHERE idUsuario='" . $idUsuario . "'";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir)) {
    ?>            
                                                        <div style="float:left; width:100%; margin-bottom:20px;">Este usuarios pertenece al grupo <?php echo $pos[0]; ?></div>
                                                        <?php
                                                    } else {

                                                        $consulta = "SELECT permisoConsultarAlbaran, permisoRecogidas, permisoIncidencias, permisoPedidos, permisoGestionStock, permisoNuevasEntradas, permisoNuevasSalidas, permisoFollowup, permisoFacturas, permisoTarifas, permisoPresupuesto, permisoAdministracion3, permisoContactos, permisoPedidosLogistica, contactosUsuario, tipo, enviosUsuario, recogidasUsuario, permisoNuevoAlbaran, idDireccionHabitual, permisoLlegadas, tagsMin, maxPedidosSemana, permisoLogisticaMasivo, permisoForzarRecogidaContacto, permisoConfiguracion, permisoServicios, permisoDevoluciones FROM clientesusuarios WHERE idUsuario='" . $idUsuario . "'";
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



                                                            if ($tipoUsuario == "")
                                                                $tipoUsuario = $pos[15];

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
                                                            ?>
                                                            <script>
                                                                idDireccionHabitual = '<?php echo $pos[19]; ?>';
                                                            </script>
                                                            <?php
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

                                                                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 20px;">Tipo de usuario</div>

                                                                    <div style="float:left; margin-top:15px; width:100%;">                        
                                                                        <input type="radio" id="permisos_administrador" name="permisos_tipo" value="Administrador" <?php if ($tipoUsuario == "Administrador") { ?> checked <?php } ?>><label for="permisos_administrador">Administrador</label>
                                                                    </div>

                                                                    <div style="float:left; margin-top:20px; width:100%;">
                                                                        <input type="radio" id="permisos_usuario" name="permisos_tipo" value="Usuario" <?php if ($tipoUsuario == "Usuario") { ?> checked <?php } ?>><label for="permisos_usuario">Usuario estándar</label>
                                                                    </div>


                                                                    <div style="float:left; margin-top:20px; width:100%;">
                                                                        <input type="radio" id="permisos_usuario_cliente" name="permisos_tipo" value="Cliente" <?php if ($tipoUsuario == "Cliente") { ?> checked <?php } ?> 
                                                                               onchange="if (this.checked == true) {
                                            window.location.href = 'perfil_permisos_cliente.php?idUsuario=<?php echo $idUsuario; ?>'; }"><label for="permisos_usuario_cliente">Usuario cliente</label>
                                                                    </div>




                                                                    <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>

                                                                    <div style="float:left; width:100%; margin-top:10px;">
                                                                        <div class="onoffswitch">
                                                                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_administracion" <?php if ($permisoAdministacion == "1") { ?>checked  <?php } ?> onchange="comprobacion_administracion('administracion');">
                                                                                <label class="onoffswitch-label" for="permisos_administracion">
                                                                                    <span class="onoffswitch-inner"></span>
                                                                                    <span class="onoffswitch-switch"></span>
                                                                                </label>
                                                                        </div>

                                                                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Administración</div>
                                                                        <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá acceder a la facturación y podrá recibir notificaciones cuando haya disponible una nueva factura.</div>
                                                                    </div>




                                                                    <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                                                                        <div class="onoffswitch">
                                                                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_configuracion" <?php if ($permisoConfiguracion == "1") { ?>checked  <?php } ?> onchange="comprobacion_administracion('otro');">
                                                                                <label class="onoffswitch-label" for="permisos_configuracion">
                                                                                    <span class="onoffswitch-inner"></span>
                                                                                    <span class="onoffswitch-switch"></span>
                                                                                </label>
                                                                        </div>

                                                                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Configuración</div>
                                                                        <div style="float:left; margin-top: 10px; margin-left:10px; width:calc(100% - 110px)">El usuario podrá acceder a la configuración de la cuenta.</div>
                                                                    </div>





                                                                    <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                                                                        <div class="onoffswitch">
                                                                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_servicios" <?php if ($permisoServicios == "1") { ?>checked  <?php } ?> onchange="comprobacion_administracion('otro');">
                                                                                <label class="onoffswitch-label" for="permisos_servicios">
                                                                                    <span class="onoffswitch-inner"></span>
                                                                                    <span class="onoffswitch-switch"></span>
                                                                                </label>
                                                                        </div>

                                                                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Servicios</div>
                                                                        <div style="float:left; margin-top: 10px; margin-left:10px; width:calc(100% - 110px)">El usuario podrá seleccionar los servicios predeterminados para envíos y recogidas.</div>
                                                                    </div>






                                                                    <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                                                                        <div class="onoffswitch">
                                                                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_facturacion" <?php if ($permisoFacturas == "S") { ?>checked  <?php } ?> onchange="comprobacion_administracion('otro');">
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
                                                                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_tarifas" <?php if ($permisoTarifas == "S") { ?>checked  <?php } ?> onchange="comprobacion_administracion('otro');">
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
                                                                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_presupuesto" <?php if ($permisoPresupuesto == "S") { ?>checked  <?php } ?> onchange="comprobacion_administracion('otro');">
                                                                                <label class="onoffswitch-label" for="permisos_presupuesto">
                                                                                    <span class="onoffswitch-inner"></span>
                                                                                    <span class="onoffswitch-switch"></span>
                                                                                </label>
                                                                        </div>

                                                                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Ver precio del envío</div>
                                                                        <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podra calcular el precio de los envíos.</div>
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
                                                                        <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá crear y gestionar los contactos.</div>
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
                                                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_envios" <?php if ($permisoConsultarAlbaran == "S" || $permisoNuevoAlbaran == "S") { ?>checked  <?php } ?> onchange="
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
                                                                                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_nuevo_envio" <?php if ($permisoNuevoAlbaran == "S") { ?>checked  <?php } ?> onchange="if (document.getElementById('permisos_consultar_envios').checked == false && this.checked == false) {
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

                                                                            <div style="float:left; margin-top: 10px; margin-left:100px; width:calc(100% - 50px)">El usuario podrá documentar envíos.</div>


                                                                            <div style="float:left; width:100%; margin-top:20px; margin-left:50px;">
                                                                                <div class="onoffswitch">
                                                                                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_consultar_envios" <?php if ($permisoConsultarAlbaran == "S") { ?>checked  <?php } ?> onchange="if (document.getElementById('permisos_nuevo_envio').checked == false && this.checked == false) {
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

                                                                            <div style="float:left; margin-top: 10px; margin-left:100px; width:calc(100% - 50px)">El usuario podrá gestionar los envíos.</div>


                                                                            <div style="float:left; width:calc(100% - 50px); margin-top:20px; margin-left:50px;">
                                                                                <input type="checkbox" <?php if ($enviosUsuario == "1") { ?> checked="checked" <?php } ?> name="envios_usuario" id="envios_usuario"/>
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
                                                                                <input type="checkbox" <?php if ($recogidasUsuario == "1") { ?> checked="checked" <?php } ?> name="recogidas_usuario" id="recogidas_usuario"/>
                                                                                <label class="label" style="width:380px;" for="recogidas_usuario">El usuario solo visualizará las recogidas grabadas por él.</label>
                                                                            </div>


                                                                            <div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
                                                                                <input type="checkbox" <?php if ($permisoForzarRecogidaContacto == "1") { ?> checked="checked" <?php } ?> name="recogidas_forzar_origen" id="recogidas_forzar_origen"/>
                                                                                <label class="label" style="width:460px;" for="recogidas_forzar_origen">El usuario solo podrá emitir recogidas con el contacto que tiene vinculado.</label>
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









                                                                        <div style="float:left; width:100%; margin-top:20px;">
                                                                            <div class="onoffswitch">
                                                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_devoluciones" <?php if ($permisoDevoluciones == "1") { ?>checked  <?php } ?> >
                                                                                    <label class="onoffswitch-label" for="permisos_devoluciones">
                                                                                        <span class="onoffswitch-inner"></span>
                                                                                        <span class="onoffswitch-switch"></span>
                                                                                    </label>
                                                                            </div>

                                                                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Devoluciones</div>
                                                                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá visualizar las devoluciones que debe recibir.</div>
                                                                        </div>







                                                                        <!-- se oculta por que afecta a varia partes del codigo, pero no se tiene que mostrar. -->
                                                                        <div style="float:left; width:100%; margin-top:20px; display: none">
                                                                            <div class="onoffswitch">
                                                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_incidencias" <?php if ($permisoIncidencias == "S") { ?>checked  <?php } ?> >
                                                                                    <label class="onoffswitch-label" for="permisos_incidencias">
                                                                                        <span class="onoffswitch-inner"></span>
                                                                                        <span class="onoffswitch-switch"></span>
                                                                                    </label>
                                                                            </div>

                                                                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Incidencias</div>
                                                                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá ver y resolver las incidencias derivadas de los servicios de envíos.</div>
                                                                        </div>



                                                                        <div style="float:left; width:100%; margin-top:20px;">
                                                                            <div class="onoffswitch">
                                                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_pedidos" <?php if ($permisoPedidos == "S") { ?>checked  <?php } ?> >
                                                                                    <label class="onoffswitch-label" for="permisos_pedidos">
                                                                                        <span class="onoffswitch-inner"></span>
                                                                                        <span class="onoffswitch-switch"></span>
                                                                                    </label>
                                                                            </div>

                                                                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Packaging</div>
                                                                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá ver y documentar sus pedidos de material.</div>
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
                                                                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá crear y gestionar notificaciones de follow-up.</div>
                                                                        </div>




                                                                        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>


                                                                        <div style="float:left; width:100%;">
                                                                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px;">Limitación número tags</div>
                                                                            <div style="float:left; margin-top: 10px; width:calc(100% - 50px)">Número mínimo de tags que debe de incluir el usuario a la hora de crear un envío o una recogida.</div>


                                                                            <input class="input solo_numeros_decimales" type="number" name="permiso_tags_minimo" id="permiso_tags_minimo" min="0" style="width:55px; float:left; margin-top:20px;" value="<?php echo $tagsMin; ?>"/>
                                                                        </div>





                                                                        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>



                                                                        <div style="float:left; width:100%;">
                                                                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px;">Vincular contacto</div>
                                                                            <div style="float:left; margin-top: 10px; width:calc(100% - 50px)">Vinculando un contacto con el usuario este podrá saber que envíos debe recibir o emitir recogidas solo con esa dirección de origen.</div>


                                                                            <input class="input_buscar" type="text" name="permiso_direccion_habitual" id="permiso_direccion_habitual" placeholder="Contacto" style="width:474px; float:left; margin-top: 20px;" 
                                                                                   onkeyup="if (event.keyCode == 13) {
                                                seleccionar_destinatario_intro(this.value); } else {
                                                buscar_destinatario(this.value) }">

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




                                                                <div id="menu_permisos_logistica" style="width:33.3%; float:left;">
                                                                    <div style="float:left; margin-left:5px;">
                                                                        <div style="float:left; width:100%; margin-top:20px;">
                                                                            <div class="onoffswitch">
                                                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_stock" <?php if ($permisoGestionStock == "S") { ?>checked  <?php } ?> >
                                                                                    <label class="onoffswitch-label" for="permisos_stock">
                                                                                        <span class="onoffswitch-inner"></span>
                                                                                        <span class="onoffswitch-switch"></span>
                                                                                    </label>
                                                                            </div>

                                                                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Gestión de stock</div>
                                                                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El usuario podrá realizar pedidos de material. Además el administrador podrá crear y editar packs y editar la información de los productos.</div>


                                                                            <div style="float:left; width:calc(100% - 50px); margin-top:15px; margin-left:50px;">
                                                                                <input type="checkbox" <?php if ($permisoLogisticaMasivo == "1") { ?> checked="checked" <?php } ?> name="permisos_masivos_logistica" id="permisos_masivos_logistica"/>
                                                                                <label class="label" style="width:380px;" for="permisos_masivos_logistica">El usuario podrá crear pedidos masivos de logística.</label>
                                                                            </div>
                                                                        </div>


                                                                        <div style="float:left; width:100%; margin-top:20px;">
                                                                            <div class="onoffswitch">
                                                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_entradas" <?php if ($permisoNuevasEntradas == "S") { ?>checked  <?php } ?> >
                                                                                    <label class="onoffswitch-label" for="permisos_entradas">
                                                                                        <span class="onoffswitch-inner"></span>
                                                                                        <span class="onoffswitch-switch"></span>
                                                                                    </label>
                                                                            </div>

                                                                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Entradas</div>
                                                                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El administrador podrá hacer un seguimiento de las entradas a almacén. <em>(opción solo válida para administradores)</em></div>
                                                                        </div>



                                                                        <div style="float:left; width:100%; margin-top:20px;">
                                                                            <div class="onoffswitch">
                                                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_salidas" <?php if ($permisoNuevasSalidas == "S") { ?>checked  <?php } ?> >
                                                                                    <label class="onoffswitch-label" for="permisos_salidas">
                                                                                        <span class="onoffswitch-inner"></span>
                                                                                        <span class="onoffswitch-switch"></span>
                                                                                    </label>
                                                                            </div>

                                                                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px;">Salidas</div>
                                                                            <div style="float:left; margin-top: 10px; margin-left:50px; width:calc(100% - 50px)">El administrador podrá gestionar el stock y las salidas. <em>(opción solo válida para administradores)</em></div>
                                                                        </div>


                                                                        <div style="float:left; width:100%; margin-top:20px;">
                                                                            <div class="onoffswitch">
                                                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="permisos_pedidos_logistica" <?php if ($permisoPedidosLogistica == "1") { ?>checked  <?php } ?> >
                                                                                    <label class="onoffswitch-label" for="permisos_pedidos_logistica">
                                                                                        <span class="onoffswitch-inner"></span>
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
                                                            <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Usuario editado con éxito</div>
                                                        </div>

                                                        <button id="boton_guardar_cambios" class="boton" style="float:right; margin-top: 50px; margin-left:20px;" onclick="editar_usuario(<?php echo $idUsuario; ?>, document.getElementById('permisos_consultar_envios').checked, document.getElementById('permisos_recogidas').checked, document.getElementById('permisos_incidencias').checked, document.getElementById('permisos_pedidos').checked, document.getElementById('permisos_stock').checked, document.getElementById('permisos_entradas').checked, document.getElementById('permisos_salidas').checked, document.getElementById('permisos_followup').checked, document.getElementById('permisos_facturacion').checked, document.getElementById('permisos_tarifas').checked, document.getElementById('permisos_presupuesto').checked, document.getElementById('permisos_administracion').checked, document.getElementById('permisos_contactos').checked, document.getElementById('permisos_pedidos_logistica').checked, document.getElementById('contactos_usuario').checked, $('input[name=\'permisos_tipo\']:checked').val(), document.getElementById('envios_usuario').checked, document.getElementById('recogidas_usuario').checked, document.getElementById('permisos_nuevo_envio').checked, document.getElementById('permisos_llegadas').checked, document.getElementById('permiso_tags_minimo').value, document.getElementById('permiso_pedidos_semana').value, document.getElementById('permisos_masivos_logistica').checked, document.getElementById('recogidas_forzar_origen').checked, document.getElementById('permisos_configuracion').checked, document.getElementById('permisos_servicios').checked, document.getElementById('permisos_devoluciones').checked);">Guardar cambios</button>


                                                        <button id="boton_cancelar" class="boton" style="float:right; margin-top: 50px;" onclick="window.location.href = 'perfil.php'">Cancelar</button>


                                                        <button id="boton_eliminar_usuario" class="boton_rojo" style="float:left; margin-top: 50px;" onclick="borrar_usuario(<?php echo $idUsuario; ?>);">Eliminar usuario</button>
    <?php
}
?>
                                                </div>    
                                            </div>


                                            <div id="previsualizacion_nuevo_avatar" style="display:none"></div>

                                                    <?php include 'footer.php'; ?>
                                            </body>
                                            </html>
                                            <script>
                                                document.getElementById('nuevo_usuario_avatar').addEventListener('change', nuevo_usuario_imagen_avatar, false);

                                                cargar_etiquetas();
                                                cargar_direcciones_habituales();
                                                cargar_usuarios();
                                                filtro_logistica_etiquetas('<?php echo $idUsuario; ?>');
                                                cargar_permisos_limtiaciones('<?php echo $idUsuario; ?>');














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
                                                            document.getElementById('listado_buscar_destinatario').style.display = "none";
                                                        }



                                                        if (html == "") {
                                                            document.getElementById('listado_buscar_destinatario').style.display = "none";
                                                        } else {
                                                            document.getElementById('listado_buscar_destinatario').style.display = "block";
                                                            document.getElementById('listado_buscar_destinatario').innerHTML = html;
                                                        }
                                                    }
                                                }





                                                function seleccionar_destinatario_intro(buscar) {
                                                    var n = buscar.trim().length;
                                                    if (n > 1) {
                                                        var resultados = 0;
                                                        var i = 0;
                                                        var num = "";
                                                        while (i < direccionesHabituales.length && resultados <= 1) {
                                                            if (direccionesHabituales[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || direccionesHabituales[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                                                                num = i;
                                                                resultados = resultados + 1
                                                            }

                                                            i = i + 1;
                                                        }


                                                        if (resultados == 1) {
                                                            seleccionar_destinatario(num);
                                                        }
                                                    }
                                                }





                                                function seleccionar_destinatario(num) {
                                                    idDireccionHabitual = direccionesHabituales[num][0];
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
                                                    html = html + '<div style="float: right; margin-top: 10px; margin-right: 10px; cursor:pointer;" onclick="idDireccionHabitual=\'\'; document.getElementById(\'datos_destinatario\').innerHTML=\'\'"><img src="img/close.png" width="20" height="20"></div>';
                                                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + codigo + '</div>';
                                                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + direccion + '</div>';
                                                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + codigoPostal + '&nbsp;' + poblacion + '</div>';
                                                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + pais.toUpperCase() + '</div>';
                                                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + telefono + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Móvil: ' + movil + '</div>';
                                                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:20px;">Email: ' + email + '</div>';
                                                    document.getElementById('datos_destinatario').innerHTML = html;

                                                    document.getElementById('permiso_direccion_habitual').value = "";

                                                    buscar_destinatario("");
                                                }



                                                function cargar_vinculacion_direccion() {

                                                    var i = 0;
                                                    var encontrado = false;
                                                    while (i < direccionesHabituales.length && encontrado == false) {
                                                        if (direccionesHabituales[i][0] == idDireccionHabitual) {
                                                            seleccionar_destinatario(i);
                                                            encontrado = true;
                                                        }

                                                        i++;
                                                    }

                                                }
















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














                                                var usuarios = new Array();


                                                function cargar_usuarios() {

                                                    $.ajax({
                                                        url: 'cargar_usuarios.php',
                                                        success: function (response) {

                                                            usuarios = response;
                                                            dibujar_usuarios("");

                                                        }, dataType: "json"
                                                    });
                                                }




                                                function dibujar_usuarios(buscar) {
                                                    var anchura = 130 * usuarios.length;

                                                    var html = '<div style="float:left; width:' + anchura + 'px;">';

                                                    var num = 0;

                                                    for (i = 0; i < usuarios.length; i++) {
                                                        var idUsuario = usuarios[i][0];
                                                        var codigo = usuarios[i][1];
                                                        var nombre = usuarios[i][2];
                                                        var tipo = usuarios[i][3];
                                                        var fotoPerfil = usuarios[i][4];
                                                        var departamento = usuarios[i][5];
                                                        var apellidos = usuarios[i][6];

                                                        var dibujar = false;



                                                        if (buscar.trim == "")
                                                            dibujar = true;
                                                        else {
                                                            var n = nombre.toUpperCase().search(buscar.toUpperCase());

                                                            if (n > -1) {
                                                                dibujar = true;
                                                                num = num + 1
                                                            }
                                                        }



                                                        if (dibujar == true) {
                                                            var tipoNombre = "Administrador";

                                                            if (tipo == "Usuario")
                                                                tipoNombre = "Usuario estandar";
                                                            else if (tipo == "Cliente")
                                                                tipoNombre = "Usuario cliente";


                                                            var rand = Math.floor((Math.random() * 1000) + 1);



                                                            if (fotoPerfil == "") {
                                                                var pred = Math.floor((Math.random() * 1) + 1);
                                                                var imagen = "foto_perfil_pred_" + pred + ".png";


                                                                fotoPerfil = "https://www.impackta.com/myImpackta/img/fotoPerfil/" + imagen + "?ver=" + rand;
                                                            } else {
                                                                fotoPerfil = "https://www.impackta.com/myImpackta/img/fotoPerfil/" + fotoPerfil + "?ver=" + rand;
                                                            }




                                                            html = html + '<div style="float:left; margin-right:40px; width:90px; height: 132px;">';

                                                            html = html + '<div onmousemove="mostrar_title(\'' + tipoNombre + '<br/>' + codigo;


                                                            if (departamento != "" && departamento != null)
                                                                html = html + '<br/>Dpt: ' + departamento;



                                                            html = html + '\', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="';


                                                            if ("<?php echo $idUsuario; ?>" != idUsuario)
                                                                html = html + 'background-color: rgba(255,255,255,0.5);';


                                                            html = html + 'width: 90px; height:90px; -moz-border-radius:45px; -webkit-border-radius:45px; border-radius:45px; float:left; cursor:pointer" ';




                                                            if (tipo == "Administrador" || tipo == "Usuario") {
                                                                html = html + ' onclick="window.location.href =\'perfil_permisos.php?idUsuario=' + idUsuario + '\'"></div>';
                                                            } else if (tipo == "Cliente") {
                                                                html = html + ' onclick="window.location.href =\'perfil_permisos_cliente.php?idUsuario=' + idUsuario + '\'"></div>';
                                                            }



                                                            html = html + '<div id="fotoPerfil" style="background-image: url(' + fotoPerfil + '); background-size:100% auto;"></div>';





                                                            html = html + '<div style="float:left; text-align:center; margin-top:10px; width:90px;">';


                                                            if (tipo == "Administrador") {
                                                                html = html + '<img src="img/administrador.png" width="20" height="17" />&nbsp;';
                                                            } else if (tipo == "Usuario") {
                                                                html = html + '<img src="img/user.png" width="18" height="20" />&nbsp;';
                                                            } else if (tipo == "Cliente") {
                                                                html = html + '<img src="img/client.png" width="18" height="20" />&nbsp;';
                                                            }



                                                            html = html + nombre + " " + apellidos;
                                                            html = html + '</div>';






                                                            html = html + '</div>';
                                                        }
                                                    }



                                                    if (num == 0) {
                                                        html = '<div style="float:left; width:100%">';
                                                        html = html + '<div style="float:left; width:100%; margin-top:20px; text-align: center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                                        html = html + '<div style="float:left; width:100%; margin-top:20px; text-align: center; font-size:16px;"><strong>No se ha encontrado ningún registro.</strong></div>'
                                                    }


                                                    html = html + '</div>';
                                                    document.getElementById('listado_usuarios').innerHTML = html;
                                                }





                                                function comprobacion_administracion(origen) {



                                                    var permisoConfiguracion = document.getElementById('permisos_configuracion').checked;
                                                    var permisoServicios = document.getElementById('permisos_servicios').checked;
                                                    var permisosFacturacion = document.getElementById('permisos_facturacion').checked;
                                                    var permisosTarifas = document.getElementById('permisos_tarifas').checked;
                                                    var permisosPresupuesto = document.getElementById('permisos_presupuesto').checked;
                                                    var permisosAdministracion = document.getElementById('permisos_administracion').checked;


                                                    if (origen == "administracion") {
                                                        if (permisosAdministracion == true) {
                                                            document.getElementById('permisos_configuracion').checked = true;
                                                            document.getElementById('permisos_servicios').checked = true;
                                                            document.getElementById('permisos_facturacion').checked = true;
                                                            document.getElementById('permisos_tarifas').checked = true;
                                                            document.getElementById('permisos_presupuesto').checked = true;
                                                        } else {
                                                            document.getElementById('permisos_configuracion').checked = false;
                                                            document.getElementById('permisos_servicios').checked = false;
                                                            document.getElementById('permisos_facturacion').checked = false;
                                                            document.getElementById('permisos_tarifas').checked = false;
                                                            document.getElementById('permisos_presupuesto').checked = false;
                                                        }
                                                    } else {
                                                        if (permisoConfiguracion == false && permisoServicios == false && permisosFacturacion == false && permisosTarifas == false && permisosPresupuesto == false) {
                                                            document.getElementById('permisos_administracion').checked = false;
                                                        } else if (permisoConfiguracion == true || permisoServicios == true || permisosFacturacion == true || permisosTarifas == true || permisosPresupuesto == true) {
                                                            document.getElementById('permisos_administracion').checked = true;
                                                        }
                                                    }
                                                }

                                            </script>

<?php
$consulta = "SELECT idServicio FROM clientesusuariosservicios WHERE idUsuario='$idUsuario'";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    ?>
                                                <script>
                                                    anadir_limitacion_servicio('<?php echo $pos[0]; ?>');
                                                </script>
                                                <?php
                                            }
                                            ?>