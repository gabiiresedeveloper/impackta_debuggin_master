<?php
include('connect.php');

include 'menu_izquierda.php';
include 'menu_superior.php';

$fechaActual = date("d/m/Y");

$idUsuario = $_GET["idUsuario"];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Perfil</title>
        <style>


            tr.border_bottom td {
                border-bottom:1px solid #c8c9cb;
            }


            tr.border_bottom2 td {
                border-bottom:1px solid #636365;
            }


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

            var direccionesHabitualesUsuario = new Array();
            var etiquetasUsuario = new Array();

            var colores = ["9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a"];

            var idUser = "<?php echo $idUsuario; ?>";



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
                            <input class="input" type="password" name="nuevo_usuario_password" id="nuevo_usuario_password" placeholder="Contraseña" style="width:517px; float:left; margin-top:20px"/>

                            <div class="boton" style="float:right; margin-top: 30px; margin-left:20px; height:36px" onClick="scroll_nuevo_usuario(-540);"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Siguiente</div></div>
                            <div class="boton" style="float:right; margin-top: 30px; height:36px" onClick="$('#ventana_nuevo_usuario').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Cancelar</div></div>
                        </div>

                        <div style="float:left; width:540px;">
                            <div style="float:left; width:520px">Algunos datos más…</div>

                            <div style="float:left; width:90px; height:90px; margin-top:30px; margin-left:5px;" onMouseOver="document.getElementById('nuevo_usuario_editar_avatar').style.display = 'block'" onMouseOut="document.getElementById('nuevo_usuario_editar_avatar').style.display = 'none'">
                                <div id="nuevo_usuario_editar_avatar" style="background-color: rgba(0,0,0,0.4); position:absolute; width: 90px; height:90px; -moz-border-radius:45px; -webkit-border-radius:45px; border-radius:45px; float:left; display:none; cursor:pointer" onClick="$('#nuevo_usuario_avatar').click();"><img style="margin-left:35px; margin-top:33px;" src="img/editar.png" width="19" height="19" /></div>
                                <div id="fotoPerfilNuevoUsuario"><img src="img/foto_perfil_pred_0.png"/></div>
                            </div>
                            <input type="file" name="nuevo_usuario_avatar" id="nuevo_usuario_avatar" style="display:none;"/>

                            <input class="input" type="text" name="nuevo_usuario_nombre" id="nuevo_usuario_nombre" placeholder="Nombre" style="width:390px; float:left; margin-top:30px; margin-left:30px;" onKeyUp="if (event.keyCode == 13) {
                                document.getElementById('nuevo_usuario_apellidos').focus(); }"/>
                            <input class="input" type="text" name="nuevo_usuario_apellidos" id="nuevo_usuario_apellidos" placeholder="Apellidos" style="width:390px; float:left; margin-top:20px; margin-left:30px;" onKeyUp="if (event.keyCode == 13) {
                                document.getElementById('nuevo_usuario_telefono').focus(); }"/>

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

                                                    <?php
                                                    $consulta = "SELECT permisoConsultarAlbaran, permisoRecogidas, tipo FROM clientesusuarios WHERE idUsuario='" . $idUsuario . "'";
                                                    $resultDir = mysqli_query($link, $consulta);
                                                    if ($pos = mysqli_fetch_row($resultDir)) {
                                                        $permisoConsultarAlbaran = $pos[0];
                                                        $permisoRecogidas = $pos[1];
                                                        $tipoUsuario = $pos[2];
                                                    }
                                                    ?>     



                                                    <div id="menu_permisos_configuracion" style="width:100%; float:left;">

                                                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 20px;">Tipo de usuario</div>

                                                        <div style="float:left; margin-top:15px; width:100%;">                        
                                                            <input type="radio" id="permisos_administrador" name="permisos_tipo" value="Administrador" 
                                                                   onchange="if (this.checked == true) {
                            window.location.href = 'perfil_permisos.php?idUsuario=<?php echo $idUsuario; ?>&tipoUsuario=Administrador'; }"><label for="permisos_administrador">Administrador</label>
                                                        </div>

                                                        <div style="float:left; margin-top:20px; width:100%;">
                                                            <input type="radio" id="permisos_usuario" name="permisos_tipo" value="Usuario" 
                                                                   onchange="if (this.checked == true) {
                            window.location.href = 'perfil_permisos.php?idUsuario=<?php echo $idUsuario; ?>&tipoUsuario=Usuario'; }"><label for="permisos_usuario">Usuario estándar</label>
                                                        </div>


                                                        <div style="float:left; margin-top:20px; width:100%;">
                                                            <input type="radio" id="permisos_usuario_cliente" name="permisos_tipo" value="Cliente" checked><label for="permisos_usuario_cliente">Usuario cliente</label>
                                                        </div>




                                                        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>

                                                    </div>



                                                    <div style="float:left; width:100%; font-family:'negrita', 'negritaIE';">Permisos</div>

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



                                                    <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>

                                                    <div id="editar_permisos_mensaje_grabado" style="float:left; width: 100%; background:#b4d143; margin-top:45px; color:#FFF; display:none">
                                                        <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                                                        <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Usuario editado con éxito</div>
                                                    </div>

                                                    <button id="boton_guardar_cambios" class="boton" style="float:right; margin-top: 50px; margin-left:20px;" onclick="editar_usuario('<?php echo $idUsuario; ?>', document.getElementById('permisos_envios').checked, document.getElementById('permisos_recogidas').checked, $('input[name=\'permisos_tipo\']:checked').val());">Guardar cambios</button>


                                                    <button id="boton_cancelar" class="boton" style="float:right; margin-top: 50px;" onclick="window.location.href = 'perfil.php'">Cancelar</button>


                                                    <button id="boton_eliminar_usuario" class="boton_rojo" style="float:left; margin-top: 50px;" onclick="borrar_usuario(<?php echo $idUsuario; ?>);">Eliminar usuario</button>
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









                                                /**************************************************************
                                                 *					CARGAR ETIQUETAS
                                                 ***************************************************************/

                                                function cargar_etiquetas() {
                                                    $.ajax({
                                                        url: 'cargar_etiquetas.php',
                                                        success: function (response) {
                                                            etiquetas = response;

                                                            var parametros = {"idUsuario": idUser};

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




                                                /**************************************************************
                                                 *					BUSCAR ETIQUETAS
                                                 ***************************************************************/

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



                                                /**************************************************************
                                                 *					SELECCIONAR ETIQUETA
                                                 ***************************************************************/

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





                                                /**************************************************************
                                                 *					DIBUJAR ETIQUETA
                                                 ***************************************************************/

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



                                                /**************************************************************
                                                 *					BORRAR ETIQUETA
                                                 ***************************************************************/

                                                function borrar_etiqueta(num) {
                                                    etiquetasUsuario.splice(num, 1);

                                                    dibujar_etiqueta();
                                                }























                                                function cargar_direcciones_habituales() {

                                                    $.ajax({
                                                        url: 'cargar_direcciones_habituales.php',
                                                        success: function (response) {
                                                            direccionesHabituales = response;



                                                            var parametros = {"idUsuario": idUser};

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



                                                            html = html + nombre;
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
                                            </script>