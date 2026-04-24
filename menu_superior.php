<?php
if (!isset($_SESSION["key_code"])) {
    //echo "no existe";
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), "", time() - 3600, "/; samesite=strict");
    }
    //limpiamos session de valores -> quitamos los valores globales.
    $_SESSION = array();
    //destruimos sesion
    session_destroy();
    //redirigimos
    header("Location: cerrar_sesion.php");
    exit();
}

if (!isset($_SESSION["tiempo_t"])) {
    $_SESSION["tiempo_t"] = 0;
}

$fotoPerfil = $_SESSION["fotoPerfil"];



$imagen = getimagesize($fotoPerfil);
$ancho = $imagen[0];
$alto = $imagen[1];

$redimensiona = 100;

if ($ancho > $alto) {
    $dif = $ancho - $alto;

    $redimensiona = $redimensiona + (($dif * 100) / $alto);
    $redimensiona = intval($redimensiona) + 1;
} else if ($alto > $ancho && $ancho < 50) {
    $dif = $alto - $ancho;

    $redimensiona = $redimensiona + (($dif * 100) / $ancho);
    $redimensiona = intval($redimensiona) + 1;
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="css/styles.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <style>
        #fotoPerfilSuperior {
            float: right;
            margin-top: 5px;
            margin-left: 25px;
            margin-right: 40px;
            cursor: pointer;

            height: 50px;
            width: 50px;
            background-repeat: no-repeat;
            background-position: 50%;
            border-radius: 50%;
            background-size: <?php echo $redimensiona ?>% auto;
        }


        #menu_perfil {
            background: #636365;
            color: #f0f1f1;
            margin-top: -110px;
            margin-left: calc(100% - 252px);
            width: 252px;
            height: 165px;
            position: fixed;
            z-index: 100;
        }

        #menu_superior_logo {
            float: left;
            margin-top: 16px;
            margin-left: 30px;
        }



        #mensaje_covid {
            font-size: 18px;
            margin-top: 20px;
            width: 75%;
        }




        #banner_telefono_atc {
            float: left;
            font-size: 16px;
            color: #FFF;
            margin-top: 20px;
            width: calc(100% - 485px);
            text-align: center;
            display: none;
        }




        @media screen and (max-width: 1850px) {
            #mensaje_covid {
                width: 70%;
            }
        }


        @media screen and (max-width: 1550px) {
            #mensaje_covid {
                font-size: 14px;
                width: 60%;
            }
        }


        @media screen and (max-width: 1400px) {
            #banner_telefono_atc {
                width: calc(100% - 700px);
                margin-top: 10px;
                margin-left: 10%;

            }
        }


        @media screen and (max-width: 1300px) {
            #mensaje_covid {
                width: 55%;
            }
        }


        @media screen and (max-width: 1210px) {
            #boton_menu_superior_nuevo_envio {
                display: none;
            }

            #mensaje_covid {
                display: none;
            }

            #menu_superior_logo {
                margin-left: calc(50% - 150px);
            }

            #banner_telefono_atc {
                display: none;
            }
        }
    </style>



    <script>
        var temporizador_session;
        var temporizador_mensajes;
        var temporizador_alertas;

        var ix = 0;

        function expand() {
            if (ix == 0) {
                document.getElementById("menu").style.transform = "scale(3)";
                //                        document.getElementById("plus").style.transform = "rotate(0deg)";
                ix = 1;
            } else {
                document.getElementById("menu").style.transform = "scale(0)";
                //                        document.getElementById("plus").style.transform = "rotate(45deg)";
                ix = 0;
            }
        }

        $(document).ready(function() {

            $(document).click(function(e) {

                //console.log('click mouse');
                reiniciar_sesion();

                if (document.getElementById('previsualizacion_alertas').style.display == "none") {} else {
                    if (e.target.id != 'previsualizacion_alertas')
                        $('#previsualizacion_alertas').fadeOut();
                }
            });


            $(document).keypress(function(e) {
                //console.log('pulsacion teclado');
                reiniciar_sesion();
            });

            $(document).scroll(function(e) {
                //console.log('scroll movido');
                reiniciar_sesion();
            });


        });





        function moverMenuPerfil() {
            var margen = document.getElementById("menu_perfil").style.marginTop;

            if (margen == "-130px") {
                $("#menu_perfil").animate({
                    marginTop: "60px"
                }, 500);
            } else if (margen == "60px") {
                $("#menu_perfil").animate({
                    marginTop: "-110px"
                }, 500);
            } else {
                $("#menu_perfil").animate({
                    marginTop: "60px"
                }, 500);
            }
        }




        $(document).click(function(e) {
            var margen = document.getElementById("menu_perfil").style.marginTop;

            if (margen == "60px") {
                $("#menu_perfil").animate({
                    marginTop: "-110px"
                }, 500);
            }
        });








        function comprobar_alertas() {

            $.ajax({
                url: 'comprobar_alertas.php',
                success: function(response) {

                    if (response == 0)
                        document.getElementById("menu_superior_alerta").innerHTML = '<img src="img/alerta2.png" width="33" height="30" />';
                    else
                        document.getElementById("menu_superior_alerta").innerHTML = '<div style="float:left; color:#FFF; position: absolute; font-size: 10px; width: 14px; text-align: center;">' + response + '</div><img src="img/alerta4.png" width="33" height="30" />';

                },
                dataType: "json"
            });

        }







        function comprobar_mensajes() {

            $.ajax({
                url: 'comprobar_mensajes.php',
                success: function(response) {

                    if (response[0] == 0) {
                        document.getElementById("menu_superior_buzon").innerHTML = '<img src="img/buzon.png" width="31" height="30" />';
                        document.getElementById("notificaciones").style.backgroundColor = "";
                        document.getElementById("notificaciones").style.color = "";

                        document.getElementById("icono_notificaciones").innerHTML = "&nbsp;";
                    } else {
                        document.getElementById("menu_superior_buzon").innerHTML = '<div style="float:left; color:#FFF; position: absolute; font-size: 10px; width: 14px; text-align: center;">' + response[0] + '</div><img src="img/buzon2.png" width="31" height="30" />';
                        document.getElementById("notificaciones").style.backgroundColor = "#1AC1F0";
                        document.getElementById("notificaciones").style.color = "#FFF";

                        var html = '';
                        html = '<div style="float:left; background:#D41C29; font-size:10px; padding-top:3px; padding-bottom:3px; padding-left:5px; padding-right:5px; margin-left:13px;">' + response[0] + '</div>'

                        document.getElementById("icono_notificaciones").innerHTML = html;
                    }

                },
                dataType: "json"
            });

        }







        function cargar_previsualizacion_mensajes() {
            if (document.getElementById("previsualizacion_mensajes").style.display == "none") {
                $('#previsualizacion_mensajes').fadeIn();
            } else {
                $('#previsualizacion_mensajes').fadeOut();
            }


            /*
             if(document.getElementById("previsualizacion_mensajes").style.display == "none")
             {
             var parametros = {"limite": "LIMIT 3"};
             
             $.ajax({
             data: parametros,
             url:   'cargar_mensajes.php',
             type: 'post',
             success:  function (response) {
             if(response.length>0)
             {
             var html = '<div style="float:left; margin-left: 228px;"><img src="img/triangulo5.png" width="27" height="13" /></div>';
             html = html + '<div style="float:left; width:100%; background:#f0f0f1">';
             
             for(i=0;i<response.length;i++)
             {
             html =  html + "<div style='float:left; margin-top:15px; font-family:\"negrita\"; margin-left:10px; width:175px; text-overflow: ellipsis;  white-space: nowrap; overflow:hidden; font-size:12px;'>"+ response[i][1] +"</div>";
             html =  html + "<div style='float:left; margin-top:18px; font-size:10px; color:#949599; margin-left:10px; width:60px; text-align:right'>"+ response[i][4] +"</div>";
             html =  html + "<div style='float:left; margin-top:5px; margin-left:10px; width:245px; text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;'>"+ response[i][2] +"</div>";
             html =  html + "<div style='float:left; margin-top:5px; margin-left:10px; width:245px; text-decoration:underline; font-size:12px; color:#1ac1f0; cursor:pointer;' onclick='window.location.href = \"mensajes.php?idMensaje="+ response[i][0] +"\"'>Ver más...</div>";
             
             if(i<response.length-1)
             {
             html =  html + "<div style='float:left;'><img src='img/separador.png' width='265' height='16' /></div>";
             }
             else
             {
             html =  html + "<div style='float:left; width:100%; background:#1ac1f0; color:#FFF; padding-top:4px; padding-bottom:7px; margin-top:15px; text-align:center; cursor:pointer' onclick='window.location.href = \"mensajes.php?idMensaje=0\"'>Ver todos</div>";
             }
             }
             
             html = html + '</div>';
             
             document.getElementById("previsualizacion_mensajes").innerHTML = html;
             $('#previsualizacion_mensajes').fadeIn();
             }
             
             }, dataType: "json"
             });
             }
             else
             {
             $('#previsualizacion_mensajes').fadeOut();
             }
             
             */
        }





        function cargar_previsualizacion_alertas() {
            if (document.getElementById("previsualizacion_alertas").style.display == "none") {

                $.ajax({
                    url: 'cargar_alertas.php',
                    success: function(response) {
                        if (response.length > 0) {
                            var html = '<div style="float:left; margin-left: 142px;"><img src="img/triangulo5.png" width="27" height="13" /></div>';
                            html = html + '<div style="float:left; width:100%; background:#f0f0f1">';

                            for (i = 0; i < response.length; i++) {
                                html = html + "<div style='float:left; margin-top:13px; margin-left:10px; width:245px;'>" + response[i] + "</div>";

                                if (i < response.length - 1) {
                                    html = html + "<div style='float:left;'><img src='img/separador.png' width='265' height='16' /></div>";
                                } else {
                                    html = html + "<div style='float:left; width:245px;'>&nbsp;</div>";
                                }
                            }

                            html = html + '</div>';

                            document.getElementById("previsualizacion_alertas").innerHTML = html;
                            $('#previsualizacion_alertas').fadeIn();
                        }

                    },
                    dataType: "json"
                });
            } else {
                $('#previsualizacion_alertas').fadeOut();
            }
        }




        function cambiar_usuario_oca(selec) {
            var parametros = {
                "selec": selec
            };
            $.ajax({
                data: parametros,
                url: 'cambiar_usuario_oca.php',
                type: 'post',
                success: function(response) {
                    //javascript:location.reload();
                    console.log(response);

                    if (response[0] == true)
                        window.location.href = "https://impackta.com/version3/index.php?u=" + response[1] + "&p=" + response[2];
                    else
                        Swal.fire({
                            text: "No tiene un usuario creado para esa cuenta, contacte con soporte"
                        });
                },
                dataType: "json"
            });
        }




        function cambiar_usuario_natura(selec) {
            var parametros = {
                "selec": selec
            };
            $.ajax({
                data: parametros,
                url: 'cambiar_usuario_natura.php',
                type: 'post',
                success: function(response) {
                    //javascript:location.reload();
                    console.log(response);

                    if (response[0] == true)
                        window.location.href = "https://impackta.com/version3/index.php?u=" + response[1] + "&p=" + response[2];
                    else
                        Swal.fire({
                            text: "No tiene un usuario creado para esa cuenta, contacte con soporte"
                        });
                },
                dataType: "json"
            });
        }





        function cambiar_usuario_widex(selec) {
            var parametros = {
                "selec": selec
            };
            $.ajax({
                data: parametros,
                url: 'cambiar_usuario_widex.php',
                type: 'post',
                success: function(response) {
                    //javascript:location.reload();
                    console.log(response);

                    if (response[0] == true)
                        window.location.href = "https://impackta.com/version3/index.php?u=" + response[1] + "&p=" + response[2];
                    else
                        Swal.fire({
                            text: "No tiene un usuario creado para esa cuenta, contacte con soporte"
                        });
                },
                dataType: "json"
            });
        }






        function cambiar_usuario_eurofins(selec) {
            var parametros = {
                "selec": selec
            };
            $.ajax({
                data: parametros,
                url: 'cambiar_usuario_eurofins.php',
                type: 'post',
                success: function(response) {
                    //javascript:location.reload();
                    console.log(response);

                    if (response[0] == true)
                        window.location.href = "https://impackta.com/version3/index.php?u=" + response[1] + "&p=" + response[2];
                    else
                        Swal.fire({
                            text: "No tiene un usuario creado para esa cuenta, contacte con soporte"
                        });
                },
                dataType: "json"
            });
        }





        function abrir_gestores_cliente() {
            $('#sombra').fadeIn(100);

            $.ajax({
                url: 'cargar_gestores_cliente.php',
                success: function(response) {
                    $("#mostrar_gestores_cliente").html(response);

                    $('#ventana_gestores_cliente').delay(100);
                    $('#ventana_gestores_cliente').fadeIn(300);
                }
            });
        }









        function abrir_alerta_nuevo_producto(id) {
            $('#sombra').fadeIn(100);


            var parametros = {
                "identificadorBulto": id
            };


            $.ajax({
                data: parametros,
                url: 'cargar_nuevo_producto.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_alerta_nuevo_producto").html(response);

                    $('#ventana_alerta_nuevo_producto').delay(100);
                    $('#ventana_alerta_nuevo_producto').fadeIn(300);
                }
            });
        }





        function crear_sesion() {
            temporizador_session = setTimeout(function() {
                $('#sombra').fadeIn(100);

                console.log("Cierro sesion");

                $.ajax({
                    url: 'cerrar_sesion_automatica.php',
                    success: function(response) {
                        console.log("finalizo temporizadores alerta y mensajes");
                        clearTimeout(temporizador_alertas);
                        clearTimeout(temporizador_mensajes);

                        console.log("muestro mensaje");
                        $('#ventana_cierre_session_automatica').delay(100);
                        $('#ventana_cierre_session_automatica').fadeIn(300);
                    }
                });
            }, 1800000);
        }





        function reiniciar_sesion() {
            clearTimeout(temporizador_session);
            crear_sesion();
        }
    </script>


</head>



<body>

    <!--        <div class="toggle" id="toggle" onclick="expand()">
                    <i class="fa" ><img id="plus" src="img/cross.png"/></i>
                </div>
                <div class="menu" id="menu">
                    <a id="linkAEnvios" class="sonDeMenu" href="envios.php">
                        <div class="fa">
                            <h1>
                                <span class="char1">N</span>
                                <span class="char2">u</span>
                                <span class="char3">e</span>
                                <span class="char4">v</span>
                                <span class="char5">o</span>
                                <span class="char6">&nbsp;</span>
                                <span class="char7">E</span>
                                <span class="char8">n</span>
                                <span class="char9">v</span>
                                <span class="char10">i</span>
                                <span class="char11">o</span>
                                <span id="spanNuevoEnvio">Nuevo envío</span>
                            </h1>
                        </div>
                    </a>
                    <a class="">
                        <div class="fa" id="separator" style="border-bottom: 1px solid silver; width: 50px; position: absolute; top:25px; "></div>
                    </a>
                    <a id="linkARecogidas" class="sonDeMenu" style="position: absolute; margin-top: -26px;top:52px;" href="recogidas.php">
                        <div class="fa ">
                            <h1>
                                <span id="spanNuevaRecogida" style="left: 10px;width: 35px;top: 10px;">Nueva recogida</span>
                            </h1>
                        </div>
                    </a>
                </div>-->




    <!-- CIERRE SESION AUTOMATICO -->
    <div class="ventana" id="ventana_cierre_session_automatica" style="width:480px; height:105px; margin-left:-240px; margin-top:-100px; padding:15px;">
        <div style="float: left;"><img src="img/sesion_expirada.fw.png" width="50"></div>
        <div style="float:left; font-size: 20px; font-weight: bold; margin-top: 10px; margin-left: 20px;">¡Uy! Parece que te dejaste la sesión abierta...</div>
        <button class="boton" style="float:left; margin-left:calc(50% - 120px); margin-top: 30px;" onclick="location.href ='./'">Volver a entrar</button>
    </div>



    <!-- GESTORES CLIENTE -->
    <div class="ventana" id="ventana_gestores_cliente" style="width:800px; height:345px; margin-left:-400px; margin-top:-170px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_close" onClick="$('#ventana_gestores_cliente').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div id="mostrar_gestores_cliente" style="float:left; width:100%; height: 350px; overflow:auto;"></div>
    </div>








    <!-- NUEVO PRODUCTO -->
    <div class="ventana" id="ventana_alerta_nuevo_producto" style="width:650px; height:335px; margin-left:-325px; margin-top:-170px; padding:15px;">
        <div id="mostrar_alerta_nuevo_producto" style="float:left; width:100%;"></div>
    </div>





    <div id="menu_superior" data-debug-source="menu_superior.php" style="z-index: 102;">

        <div id="boton_menu" onclick="moverMenu();"><img src="img/menu.png" width="23" height="23" /></div>

        <div id="menu_superior_logo" onclick="window.location.href = 'perfil.php'" style="cursor:pointer;">
            <?php
            if ($_SESSION["idCliente"] == "17170" || $_SESSION["idCliente"] == "9158") {
            ?><img style="margin-top: -5px;" src="img/logo-widex.png" height="40" border="0" /><?php
                                                                                            } else {
                                                                                                ?><img src="img/logo.png" width="148" height="30" border="0" /><?php
                                                                                                                                                            }
                                                                                                                                                                ?>
        </div>


        <div id="banner_telefono_atc">Para poder comunicarse con Impackta llame a:646477569, 646477821, 610751094 y 600558179.</div>


        <?php
        if ($_SESSION["permisoAdministracion"] == "1") {
        ?>
            <div id="menu_superior_config" style="float:right;margin-left:25px; margin-top:16px; cursor:pointer;margin-right: 10px;" onclick="location.href='administracion.php';"><img src="img/configuracion_2.png" width="33" height="30" /></div>
        <?php
        }
        ?>

        <div id="fotoPerfilSuperior" onclick="moverMenuPerfil();" style="background-image: url(<?php echo $fotoPerfil; ?>)"></div>

        <div id="menu_superior_alerta" style="float:right;margin-left:25px; margin-top:16px; cursor:pointer" onclick="cargar_previsualizacion_alertas();"><img src="img/alerta2.png" width="33" height="30" /></div>

        <div id="menu_superior_buzon" style="float:right; margin-left:25px; margin-top:16px; cursor:pointer;" onclick="cargar_previsualizacion_mensajes();"><img id="lala" src="img/buzon.png" width="31" height="30" /></div>

        <!--
            <div id="menu_superior_buzon" style="float:right; margin-left:53px; margin-top:16px; cursor:pointer;" onclick="
            if(document.getElementById('previsualizacion_soporte').style.display == 'none')
                        {
                                setTimeout(function(){  $('#previsualizacion_soporte').fadeIn(); }, 100);
                    
                   
                        }
                        else
                        {			
        
                                        $('#previsualizacion_soporte').fadeOut();
                        }"><img src="img/soporte.png" width="27" height="29" /></div>
            -->

        <?php
        if ($_SESSION["nombreUsuario"] == "Master" && $_SESSION["codigo"] == "oca") {
        ?>
            <select name="select" id="select" class="tb" style="height: 19px; font-size: 10px; margin-top: 20px; float: right;" onchange="cambiar_usuario_oca(this.value);">
                <option value="60008" <?php
                                        if ($_SESSION["idCliente"] == 60008) {
                                        ?> selected="selected" <?php } ?>>60008 - OCA CORPORATE SERVICIOS, S.L.</option>
                <option value="60029" <?php
                                        if ($_SESSION["idCliente"] == 60029) {
                                        ?> selected="selected" <?php } ?>>60029 - SEPROCADI, S.L.U</option>
                <option value="60063" <?php
                                        if ($_SESSION["idCliente"] == 60063) {
                                        ?> selected="selected" <?php } ?>>60063 - OCA ICP S.A.U.</option>
                <option value="60064" <?php
                                        if ($_SESSION["idCliente"] == 60064) {
                                        ?> selected="selected" <?php } ?>>60064 - OCA INSTITUTO DE CERTIFICACION</option>
                <option value="60065" <?php
                                        if ($_SESSION["idCliente"] == 60065) {
                                        ?> selected="selected" <?php } ?>>60065 - OCA INSPECCION, CONTROL Y PREVENCION, S.A.U</option>
                <option value="60066" <?php
                                        if ($_SESSION["idCliente"] == 60066) {
                                        ?> selected="selected" <?php } ?>>60066 - OCA INT. INSPECTION & CONTROL SOCIETY, S</option>
                <option value="60073" <?php
                                        if ($_SESSION["idCliente"] == 60073) {
                                        ?> selected="selected" <?php } ?>>60073 - EQOADVISORY MANAGEMENT AN TRAIMING</option> <!--Raquel 28/02/18-->
                <option value="60085" <?php
                                        if ($_SESSION["idCliente"] == 60085) {
                                        ?> selected="selected" <?php } ?>>60085 - SOCIEDAD DE PREVENCION AUTORIZADA S.A.U.</option>
                <option value="60093" <?php
                                        if ($_SESSION["idCliente"] == 60093) {
                                        ?> selected="selected" <?php } ?>>60093 - EQOADVISORY MANAGEMENT AN TRAIMING</option>
                <option value="50013" <?php
                                        if ($_SESSION["idCliente"] == 50013) {
                                        ?> selected="selected" <?php } ?>>50013 - OCA Global Corporate Services, S.A.</option>
            </select>
        <?php
        } else if ($_SESSION["codigo"] == "albertbonilla@eurofins.com") {
        ?>
            <select name="select" id="select" class="tb" style="height: 19px; font-size: 10px; margin-top: 20px; float: right;" onchange="cambiar_usuario_eurofins(this.value);">
                <option value="50041" <?php
                                        if ($_SESSION["idCliente"] == 50041) {
                                        ?> selected="selected" <?php } ?>>50041 - EUROFINS SAM SPAIN S.L.U.</option>
                <option value="50047" <?php
                                        if ($_SESSION["idCliente"] == 50047) {
                                        ?> selected="selected" <?php } ?>>50047 - EUROFINS ANALISIS ALIMENTARIO NORDESTE SL.</option>
                <option value="50048" <?php
                                        if ($_SESSION["idCliente"] == 50048) {
                                        ?> selected="selected" <?php } ?>>50048 - EUROFINS PRODUCT TESTING COSMETIC & PERSONAL CARE </option>
                <option value="50051" <?php
                                        if ($_SESSION["idCliente"] == 50051) {
                                        ?> selected="selected" <?php } ?>>50051 - EUROFINS NCS SPAIN S.L.</option>
                <option value="50058" <?php
                                        if ($_SESSION["idCliente"] == 50058) {
                                        ?> selected="selected" <?php } ?>>50058 - EUROFINS NDSC FOOD TESTING SPAIN S.L.</option>
                <option value="34219" <?php
                                        if ($_SESSION["idCliente"] == 34219) {
                                        ?> selected="selected" <?php } ?>>34219 - EUROFINS AGROSCIENCE SERVICE S.L. </option>
                <option value="50085" <?php
                                        if ($_SESSION["idCliente"] == 50085) {
                                        ?> selected="selected" <?php } ?>>50085 - EUROFINS AGROAMBIENTAL S.A.</option>
                <option value="50087" <?php
                                        if ($_SESSION["idCliente"] == 50087) {
                                        ?> selected="selected" <?php } ?>>50087 - EUROFINS NCS SPAIN S.L.U.</option>
            </select>
        <?php
        } else if ($_SESSION["codigo"] == "helpdesk@naturasiberica.es" || $_SESSION["codigo"] == "jordi.rodriguez@krous.es" || $_SESSION["codigo"] == "mar.fernandez@naturasiberica.es" || $_SESSION["codigo"] == "almacen@krous.es" || $_SESSION["codigo"] == "nuria.hortigosa@krous.es" || $_SESSION["codigo"] == "pedidos@krous.es" || $_SESSION["codigo"] == "nadia.prieto@krous.es") {
        ?>
            <select name="select" id="select" class="tb" style="height: 19px; font-size: 10px; margin-top: 20px; float: right;" onchange="cambiar_usuario_natura(this.value);">
                <option value="34227" <?php
                                        if ($_SESSION["idCliente"] == 34227) {
                                        ?> selected="selected" <?php } ?>>34227 - NATURA SIBERICA</option>
                <option value="34231" <?php
                                        if ($_SESSION["idCliente"] == 34231) {
                                        ?> selected="selected" <?php } ?>>34231 - KROUS EXPERT CARE, S.L.</option>
                <option value="34232" <?php
                                        if ($_SESSION["idCliente"] == 34232) {
                                        ?> selected="selected" <?php } ?>>34232 - SOYES EXPERT, S.L.</option>
                <option value="50216" <?php
                                        if ($_SESSION["idCliente"] == 50216) {
                                        ?> selected="selected" <?php } ?>>50216 - KROUS ATENDIMIENTO ESPECIALIZADO LDA</option>
            </select>
        <?php
        } else if ($_SESSION["codigo"] == "contabilidad@widex.es") {
        ?>
            <select name="select" id="select" class="tb" style="height: 19px; font-size: 10px; margin-top: 20px; float: right;" onchange="cambiar_usuario_widex(this.value);">
                <option value="17170" <?php
                                        if ($_SESSION["idCliente"] == 17170) {
                                        ?> selected="selected" <?php } ?>>17170 - WIDEX AUDIFONOS</option>
                <option value="17184" <?php
                                        if ($_SESSION["idCliente"] == 17184) {
                                        ?> selected="selected" <?php } ?>>17184 - CENTRO AUDITIVO AURAL VALENCIA S.L</option>
                <option value="34204" <?php
                                        if ($_SESSION["idCliente"] == 34204) {
                                        ?> selected="selected" <?php } ?>>34204 - AURAL ANDUJAR</option>
                <option value="34206" <?php
                                        if ($_SESSION["idCliente"] == 34206) {
                                        ?> selected="selected" <?php } ?>>34206 - AURAL VALLADOLID S.L</option>
                <option value="34210" <?php
                                        if ($_SESSION["idCliente"] == 34210) {
                                        ?> selected="selected" <?php } ?>>34210 - SORD-TRONIC S.L</option>
                <option value="34274" <?php
                                        if ($_SESSION["idCliente"] == 34274) {
                                        ?> selected="selected" <?php } ?>>34274 - AURAL SAN VICENTE</option>
                <option value="34285" <?php
                                        if ($_SESSION["idCliente"] == 34285) {
                                        ?> selected="selected" <?php } ?>>34285 - AURAL HOSPITALET</option>
                <option value="34286" <?php
                                        if ($_SESSION["idCliente"] == 34286) {
                                        ?> selected="selected" <?php } ?>>34286 - AURAL AVILÉS</option>
                <option value="34287" <?php
                                        if ($_SESSION["idCliente"] == 34287) {
                                        ?> selected="selected" <?php } ?>>34287 - AURAL CÁDIZ</option>
                <option value="34288" <?php
                                        if ($_SESSION["idCliente"] == 34288) {
                                        ?> selected="selected" <?php } ?>>34288 - AURAL GRANADA DR. BARRAQUER</option>
                <option value="34289" <?php
                                        if ($_SESSION["idCliente"] == 34289) {
                                        ?> selected="selected" <?php } ?>>34289 - AURAL TALAVERA SAN FRANCISCO</option>
                <option value="34290" <?php
                                        if ($_SESSION["idCliente"] == 34290) {
                                        ?> selected="selected" <?php } ?>>34290 - AURAL ALCALÁ DE HENARES</option>
                <option value="34296" <?php
                                        if ($_SESSION["idCliente"] == 34296) {
                                        ?> selected="selected" <?php } ?>>34296 - AURAL SANTA COLOMA</option>
                <option value="34297" <?php
                                        if ($_SESSION["idCliente"] == 34297) {
                                        ?> selected="selected" <?php } ?>>34297 - AURAL LEGANES</option>
                <option value="50021" <?php
                                        if ($_SESSION["idCliente"] == 50021) {
                                        ?> selected="selected" <?php } ?>>50021 - AURAL VILLAGARCIA</option>
                <option value="50029" <?php
                                        if ($_SESSION["idCliente"] == 50029) {
                                        ?> selected="selected" <?php } ?>>50029 - AURAL CENTROS AUDITIVOS, SL</option>
                <option value="34303" <?php
                                        if ($_SESSION["idCliente"] == 34303) {
                                        ?> selected="selected" <?php } ?>>34303 - AURAL VIVEROS VALENCIA</option>
                <option value="34291" <?php
                                        if ($_SESSION["idCliente"] == 34291) {
                                        ?> selected="selected" <?php } ?>>34291 - AURAL DEUSTO</option>
                <option value="34295" <?php
                                        if ($_SESSION["idCliente"] == 34295) {
                                        ?> selected="selected" <?php } ?>>34295 - AURAL IRUN</option>
                <option value="34312" <?php
                                        if ($_SESSION["idCliente"] == 34312) {
                                        ?> selected="selected" <?php } ?>>34312 - AURAL VAGUADA</option>
                <option value="34310" <?php
                                        if ($_SESSION["idCliente"] == 34310) {
                                        ?> selected="selected" <?php } ?>>34310 - AURAL HUELVA</option>

            </select>
        <?php
        }
        ?>




        <!--     <div id="mensaje_covid" style="float: left; text-align: center; color: #FFF;"><strong>COVID-19:</strong> Trabajamos para garantizar nuestros plazos de entrega habituales. <strong style="cursor: pointer;" onclick="window.open('https://impackta.com/comunicado-covid/');">+ Info</strong></div>
            -->

        <!--<div id="mensaje_covid" style="float: left; text-align: center; color: #FFF;"><strong>Novedades:</strong> Informes personalizados, fecha prevista de entrega y mensajería directa. <strong style="cursor: pointer;" onclick="window.open('https://impackta.com/novedades-2020/');">+ Info</strong></div>-->


        <div id="previsualizacion_mensajes" style="position:absolute; right:0; width:250px; margin-right:160px; margin-top: 47px; display:none">
            <div style="float:left; margin-left: 142px;"><img src="img/triangulo5.png" width="27" height="13" /></div>
            <div style="float:left; width:100%; background:#f0f0f1; margin-left: -50px;">
                <div style="float:left; width:100%; margin-top:10px; font-family: 'negrita', 'negritaIE'; font-size:14px; margin-bottom:10px; cursor:pointer;" onclick="abrir_gestores_cliente();">
                    <div style="float:left; width: 40px;">&nbsp;</div>
                    <div style="float:left;">Tu equipo</div>
                </div>

                <div id="notificaciones" style="float:left; width:100%; padding-top:10px; padding-bottom:10px; font-family: 'negrita', 'negritaIE'; font-size:14px; cursor:pointer;" onclick="window.location.href = 'mensajes.php?idMensaje=0'">
                    <div style="float:left; width: 40px;" id="icono_notificaciones">&nbsp;</div>
                    <div style="float:left;">Notificaciones</div>
                </div>

                <div style="float:left; width:100%; margin-top:10px; font-family: 'negrita', 'negritaIE'; font-size:14px; margin-bottom:10px; cursor:pointer;" onclick="window.open('https://impackta.com/ayuda/', '_blank');">
                    <div style="float:left; width: 40px;">&nbsp;</div>
                    <div style="float:left;">Centro de ayuda</div>
                </div>
            </div>
        </div>





        <div id="previsualizacion_alertas" style="position:absolute; right:0; width:265px; margin-right:106px; margin-top: 47px; display:none">



        </div>


        <!--
            <div id="previsualizacion_soporte" style="position:absolute; right:0; width:200px; margin-right:220px; margin-top: 47px; display:none">
        
                <div style="float:left; margin-left: 163px;"><img src="img/triangulo5.png" width="27" height="13"></div>
                
                <div style="float:left; width:100%; background:#f0f0f1">
                        <div style="float:left; width:100%; text-align:center; margin-top:10px; font-family: 'negrita', 'negritaIE'; font-size:14px; margin-bottom:10px; cursor:pointer;" onclick="abrir_gestores_comerciales();">Tu equipo comercial</div>
                    <div class="subrayado_titulo" style="margin-bottom:0px;"></div>
                    <div style="float:left; width:100%; text-align:center; margin-top:10px; font-family: 'negrita', 'negritaIE'; font-size:14px; margin-bottom:10px; cursor:pointer;" onclick="abrir_gestores_cliente();">Tu equipo operativo</div>
                </div>
                        
                </div>
            -->
        <!--<div id="notificaciones_push" style="position:fixed; float: left;display: none; margin-top: 0px;margin-left: 25%;background: #E97777;padding: 3px;width: 50%;color: white;font-size: 20px;text-align: center;">
&#9888; El área cliente no permanecerá operativa el próximo Sábado día 01/05/2021 de 08:00 a 13:00 por tareas de mantenimiento. Disculpen las molestias. &#9888; 
            </div>-->
    </div>





    <div id="menu_perfil">

        <div style="font-family:'negrita', 'negritaIE'; margin-top:28px; margin-left:20px; width:215px; height: 16px; float:left; overflow:hidden;"><?php echo $_SESSION["nombreUsuario"]; ?></div>

        <div style="margin-top:3px; margin-left:20px; width:215px; height: 16px; font-size:12px; float:left"><?php echo $_SESSION["codigo"]; ?></div>



        <div style="margin-top:3px;margin-left:20px; width:215px; height: 16px; float:left; border-bottom: 1px solid #c8c9cb;"></div>



        <div style="float:left; width:100%">
            <div style="margin-top:18px; margin-left:20px; height: 16px; float:left; cursor:pointer" onclick="window.location.href = 'perfilNew.php'">Ver perfil</div>
        </div>

        <div style="float:left; width:100%">

            <div style="float:left; cursor:pointer" onclick="window.location.href = 'cerrar_sesion.php'">

                <div style="margin-top:10px; margin-left:20px; height: 16px; float:left;">Cerrar sesión</div>

                <div style="float:left; margin-top:15px; margin-left:13px;"><img src="img/salir.png" width="15" height="9" /></div>

            </div>

        </div>

    </div>

    <!-- hacemos un pop up en la parte baja a la derecha informado de la afectacion por la dana. -->
    <!-- <div id="popup_dana" style="position: fixed; bottom: 0; right: 0; font-size: 20px; text-align: center; display: block;z-index: 99999">
        <button style="float: right;background: transparent;border: none;font-size: 20px;cursor: pointer;left: -20px;z-index: 1;position: relative;top: 20px;margin-left: -25px;" onclick="document.getElementById('popup_dana').style.display = 'none';">X</button>
        <img src="img/dana.png" height="70%" style="cursor: pointer" onclick="window.location.href = 'codigos_postales_restringidos.php'" />
    </div> -->

    <!-- <div id="notifier" style="position: absolute; bottom: 0px; left: 0px; width: 300px; display: block; z-index: 9999;">
        <div id="notifier_content" style="background-color: #f0f0f1; padding: 10px; border-radius: 5px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);">
            <div id="notifier_message"></div>
            <!-- <button id="notifier_close" style="margin-top: 10px;">Cerrar</button> -->
    </div>
    -->
    </div>

</body>

</html>

<script>
    comprobar_mensajes();
    comprobar_alertas();
    crear_sesion();

    temporizador_mensajes = setInterval(function() {
        comprobar_mensajes()
    }, 600000); // cada 10 min

    temporizador_alertas = setInterval(function() {
        comprobar_alertas()
    }, 3600000); // cada hora



    var wsUri = "";
    var websocket = "";
    var idcliente = "";
    var idusuario = "";
    var recivedKey_code = undefined;
    $(document).ready(function() {
        key_code = "<?php echo $_SESSION["key_code"]; ?>";
        fechaInicio = "<?php echo $_SESSION["fecha_inicio"] ?>";
        idcliente = "<?php echo $_SESSION["idCliente"] ?>";
        idusuario = "<?php echo $_SESSION["idUsuario"] ?>";
        nomCli = "<?php echo $_SESSION["nombreCliente"] ?>";

        /*
        var wsUri = "wss://solucionessole.duckdns.org:8080/";
        websocket = new WebSocket(wsUri);

        websocket.onopen = function (ev) {

            console.log("conexion establecida...");
            var msg = {
                't': 'give_you',
                'key_code': key_code,
                'idU': idusuario,
                'idC': idcliente,
                'i': fechaInicio,
                'nom': nomCli
            };
            websocket.send(JSON.stringify(msg));
        };

        //aqui recibe datos, todos, incluso los que viene por send(xcccccc)
        websocket.onmessage = function (ev) {
            console.log(ev.data);
            var msg = JSON.parse(ev.data);
            var type = msg.t;

            if (type == "BYE") {
                recivedKey_code = msg.key_code;
                //solo si es del mismo user.
                if (recivedKey_code == key_code) {
                    window.location.href = "cerrar_sesion.php";
                }
            } else if (type == "GET_INFO") {
                var msg = {
                    't': 'give_you',
                    'key_code': key_code,
                    'idU': idusuario,
                    'idC': idcliente,
                    'i': fechaInicio,
                    'nom': nomCli
                };
                websocket.send(JSON.stringify(msg));
            } else if (type == "EXIT") {
                window.location.href = "cerrar_sesion.php";
            } else if (type == "REPORT") {
                var msg = {
                    't': 'report_you',
                    'key_code': key_code,
                    'idU': idusuario,
                    'idC': idcliente,
                    'i': fechaInicio,
                    'nom': nomCli
                };
                websocket.send(JSON.stringify(msg));
            }
        };

        //Intentamos linkar el id con el nombre de usuario.


        websocket.onerror = function (ev) {
            $('#message_box').append("<div class=\"system_error\">Error Occurred - " + ev.data + "</div>");
        };
        websocket.onclose = function (ev) {
            $('#message_box').append("<div class=\"system_msg\">Connection Closed</div>");
        };

        */
    });




    if ("<?php echo $_SESSION["idCliente"]; ?>" == "17170" || "<?php echo $_SESSION["idCliente"]; ?>" == "9158") {
        document.getElementById("menu_superior").style.background = "#adbbc4";
        document.getElementById("menu_izquierda").style.background = "#004165";




        var cols = document.getElementsByClassName('subrayado_menu');
        for (i = 0; i < cols.length; i++) {
            cols[i].style.backgroundColor = '#FFF';
        }


        var childDivs = document.getElementById('menu_izquierda').getElementsByTagName('div');
        for (i = 0; i < childDivs.length; i++) {
            var childDiv = childDivs[i];

            $(childDiv).css('color', '#FFF');

            //console.log(childDiv);
        }

    }

    //IACI-16 (limite fecha consulta)
    //funcion que devuleve true o false, si las fecha estan en el intervalo que toca.
    function compruebaIntervaloFechas(fDesde, fHasta, formatoAmericano) {
        var intervaloMaximo = 200;
        //comprobamos si vien en formato americano o no, si hace falta lo transformo.
        if (!formatoAmericano) {
            var fTemp = fDesde.split("/");
            fDesde = fTemp[2] + "/" + fTemp[1] + "/" + fTemp[0];
            fTemp = fHasta.split("/");
            fHasta = fTemp[2] + "/" + fTemp[1] + "/" + fTemp[0];
        }

        //convertimos a objeto fecha.
        var dateDesde = new Date(fDesde);
        var dateHasta = new Date(fHasta);

        var resta = dateHasta.getTime() - dateDesde.getTime()
        var resultado = Math.round(resta / (1000 * 60 * 60 * 24));
        console.log("dias", resultado);
        if (resultado <= intervaloMaximo) {
            return true;
        } else {
            return false;
        }
    }
</script>
