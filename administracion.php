<?php
include('connect.php');
include 'menu_izquierda.php';
include 'menu_superior.php';

if (!isset($_SESSION["idUsuario"])) {
    //echo "no existe";
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), "", time() - 3600, "/; samesite=strict");
    }
    //limpiamos session de valores -> quitamos los valores globales.
    $_SESSION = array();
    //destruimos sesion
    session_destroy();
    //redirigimos
    header("Location: index.php");
    exit();
}

$fechaActual = date("d/m/Y");
$fechaActualDesde = date("/m/Y");
$servicios = $_SESSION["servicios"];


$permisoConfiguracion = $_SESSION["permisoConfiguracion"];
$permisoServicios = $_SESSION["permisoServicios"];



if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I") {
    header("Location: perfil.php");
    exit();
}


$redireccion = '';

if (isset($_GET['tipo'])) {
    $redireccion = $_GET['tipo'];
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Impackta - Configuración</title>
    <style>
        .rectangulo_direccion_origen_1 {
            margin-right: 20px;
        }

        .rectangulo_direccion_origen_2 {
            margin-right: 20px;
        }

        .rectangulo_direccion_origen_3 {
            margin-right: 20px;
        }

        .rectangulo_direccion_origen_4 {
            margin-right: 0px;
        }

        #menu_facturacion_facturas_mensuales {
            width: 754px;
            margin-right: 40px;
            float: left;
        }

        #menu_facturacion_albaranes_curso {
            width: 754px;
            float: left;
        }

        #menu_tarifas_presupuesto {
            width: 1151px;
            margin-right: 40px;
            float: left;
        }

        #menu_tarifas_descargar {
            width: 357px;
            float: left;
        }

        #menu_tarifas_presupuesto_datos {
            float: left;
            width: 700px;
            margin-top: 20px;
        }

        #infoPlus {
            margin-left: 110px;
        }

        #div_chart_actividad_mes {
            width: 100%;
        }

        #legend {
            width: 100%;
        }

        #info_boton_ver_mas {
            display: none;
        }

        #mensaje_completa_tu_perfil {
            float: left;
            width: 200px;
            height: 150px;
            margin-top: 130px;
            position: absolute;
            margin-left: calc(50% - 600px);
            color: #FFF;
            display: none;
        }

        #info_oculta_ultima_conexion {
            float: left;
            position: absolute;
            margin-top: -45px;
            color: #FFF;
            width: 240px;
            margin-left: 195px;
            z-index: 1;
            display: none;
        }


        @media screen and (max-width: 1919px) {
            #cabecera_avatar {
                margin-left: calc(50% - 720px);
            }

            #cabecera_nombre_apellidos {
                margin-left: calc(50% - 370px);
                width: 700px;
            }

            #cabecera_cargo_departamento {
                margin-left: calc(50% - 370px);
                width: 700px;
            }

            #cabecera_codigo_boton {
                margin-left: calc(50% - 370px);
            }

            #mensaje_completa_tu_perfil {
                margin-left: calc(50% - 740px);
            }
        }

        @media screen and (max-width: 1615px) {
            #cabecera_avatar {
                margin-left: calc(50% - 500px);
            }

            #cabecera_nombre_apellidos {
                margin-left: calc(50% - 270px);
                width: 480px;
            }

            #cabecera_cargo_departamento {
                margin-left: calc(50% - 270px);
                width: 480px;
            }

            #cabecera_codigo_boton {
                margin-left: calc(50% - 40px);
            }

            #div_datos_cliente {
                display: none;
            }

            #div_entregas_hoy {
                width: 1151px;
            }

            #div_actividad_envios {
                width: 553px;
            }

            #div_actividad_recogidas {
                width: 553px;
            }

            #div_configuracion_administracion {
                width: 1151px;
            }

            .rectangulo_direccion_origen_3 {
                margin-right: 0px;
            }

            .rectangulo_direccion_origen_4 {
                margin-right: 20px;
            }

            #menu_facturacion_facturas_mensuales {
                width: 555px;
                margin-right: 40px;
            }

            #menu_facturacion_albaranes_curso {
                width: 555px;
            }

            #menu_tarifas_presupuesto {
                width: 752px;
                margin-bottom: 20px;
            }

            #menu_tarifas_presupuesto_datos {
                width: 353px;
            }

            #info_codigo_cliente {
                display: none;
            }

            #info_boton_ver_mas {
                display: block;
            }

            #mensaje_completa_tu_perfil {
                margin-left: calc(50% - 519px);
            }
        }

        @media screen and (max-width: 1210px) {
            #cabecera_avatar {
                margin-left: calc(50% - 300px);
            }

            #cabecera_nombre_apellidos {
                margin-left: calc(50% - 100px);
            }

            #cabecera_cargo_departamento {
                margin-left: calc(50% - 100px);
            }

            #cabecera_codigo_boton {
                margin-left: calc(50% - 30px);
            }

            #informacion_oculta_datos {
                width: 754px;
                margin-left: calc(50% - 377px);
            }

            #informacion_oculta_fiscales_oculto {
                width: 754px;
                margin-left: calc(50% - 377px);
            }

            #informacion_oculta_fiscales_visible {
                width: 754px;
                margin-left: calc(50% - 377px);
            }

            #div_configuracion_administracion {
                width: 754px;
            }

            #menu_configuracion_administracion_configuracion {
                display: none;
            }

            #menu_configuracion_administracion_servicio {
                display: none;
            }

            #menu_configuracion_administracion_facturacion {
                display: none;
            }

            #menu_configuracion_administracion_tarifas {
                display: none;
            }

            #menu_configuracion_administracion_configuracion_logo {
                margin-left: 80px;
            }

            #menu_configuracion_administracion_servicio_logo {
                margin-left: 55px;
            }

            #menu_configuracion_administracion_facturacion_logo {
                margin-left: 70px;
            }

            #menu_configuracion_administracion_tarifas_logo {
                margin-left: 55px;
            }

            .rectangulo_direccion_origen_1 {
                margin-right: 14px;
            }

            .rectangulo_direccion_origen_2 {
                margin-right: 0px;
            }

            .rectangulo_direccion_origen_3 {
                margin-right: 14px;
            }

            .rectangulo_direccion_origen_4 {
                margin-right: 0px;
            }

            #menu_facturacion_facturas_mensuales {
                width: 754px;
                margin-bottom: 20px;
            }

            #menu_facturacion_albaranes_curso {
                width: 754px;
            }

            #menu_tarifas_presupuesto {
                width: 754px;
            }

            #menu_tarifas_descargar {
                width: 754px;
            }
        }
    </style>



    <script>
        var etiquetas = new Array();
        var traficos_fijos = new Array();
        var direccionesOrigen = <?php echo json_encode($_SESSION['direccionesOrigen']); ?>;
        var poblaciones = new Array();
        var colores = ["9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a"];
        var fila_etiqueta = 0;
        var idEtiqueta = 0;
        var color_editar_etiqueta = "";
        var color_nueva_etiqueta = "b4d143";
        var permisoConfiguracion = "<?php echo $_SESSION["permisoConfiguracion"]; ?>";
        var permisoServicios = "<?php echo $_SESSION["permisoServicios"]; ?>";
        var redireccion = "<?php echo $redireccion; ?>";

        function menu_configuracion_scroll(margen) {
            document.getElementById('menu_configuracion_recogida_fija_si').style.display = "none";
            document.getElementById('menu_configuracion_opciones_envios_si').style.display = "none";
            document.getElementById('menu_configuracion_datos_etiquetas_si').style.display = "none";
            document.getElementById('menu_configuracion_datos_envios_si').style.display = "none";
            document.getElementById('menu_configuracion_datos_recogidas_si').style.display = "none";
            document.getElementById('menu_configuracion_datos_ecommerce_si').style.display = "none";
            document.getElementById('menu_configuracion_recogida_fija_no').style.display = "block";
            document.getElementById('menu_configuracion_opciones_envios_no').style.display = "block";
            document.getElementById('menu_configuracion_datos_etiquetas_no').style.display = "block";
            document.getElementById('menu_configuracion_datos_envios_no').style.display = "block";
            document.getElementById('menu_configuracion_datos_recogidas_no').style.display = "block";
            document.getElementById('menu_configuracion_datos_ecommerce_no').style.display = "block";
            if (margen == 0) {
                document.getElementById('menu_configuracion_recogida_fija_si').style.display = "block";
                document.getElementById('menu_configuracion_recogida_fija_no').style.display = "none";
                document.getElementById('menu_configuracion_configuracion_2').style.overflow = "";
                document.getElementById('menu_configuracion_configuracion_2').style.height = "";
            } else if (margen == -100) {

            } else if (margen == -200) {
                document.getElementById('menu_configuracion_opciones_envios_si').style.display = "block";
                document.getElementById('menu_configuracion_opciones_envios_no').style.display = "none";
                document.getElementById('menu_configuracion_configuracion_4').style.overflow = "";
                document.getElementById('menu_configuracion_configuracion_4').style.height = "";
            } else if (margen == -300) {

            } else if (margen == -400) {
                document.getElementById('menu_configuracion_datos_etiquetas_si').style.display = "block";
                document.getElementById('menu_configuracion_datos_etiquetas_no').style.display = "none";
                document.getElementById('menu_configuracion_configuracion_6').style.overflow = "";
                document.getElementById('menu_configuracion_configuracion_6').style.height = "";
            } else if (margen == -500) {
                document.getElementById('menu_configuracion_datos_envios_si').style.display = "block";
                document.getElementById('menu_configuracion_datos_envios_no').style.display = "none";
                document.getElementById('menu_configuracion_configuracion_7').style.overflow = "";
                document.getElementById('menu_configuracion_configuracion_7').style.height = "";
            } else if (margen == -600) {
                document.getElementById('menu_configuracion_datos_recogidas_si').style.display = "block";
                document.getElementById('menu_configuracion_datos_recogidas_no').style.display = "none";
                document.getElementById('menu_configuracion_configuracion_8').style.overflow = "";
                document.getElementById('menu_configuracion_configuracion_8').style.height = "";
            } else if (margen == -700) {
                document.getElementById('menu_configuracion_datos_ecommerce_si').style.display = "block";
                document.getElementById('menu_configuracion_datos_ecommerce_no').style.display = "none";
                document.getElementById('menu_configuracion_configuracion_9').style.overflow = "";
                document.getElementById('menu_configuracion_configuracion_9').style.height = "";
            }

            $("#menu_configuracion_configuracion").animate({
                marginLeft: margen + "%"
            }, 500);



            setTimeout(function() {
                if (margen == 0) {
                    document.getElementById('menu_configuracion_configuracion_3').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_4').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_5').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_6').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_7').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_8').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_9').style.overflow = "hidden";
                    $("#menu_configuracion_configuracion_3").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_4").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_5").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_6").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_7").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_8").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_9").animate({
                        height: "1px"
                    }, 500);
                    if ("<?php echo $_SESSION["permisoEnvios"] ?>" == "S") {
                        cargar_recogidas_fijas();
                    }
                } else if (margen == -100) {

                } else if (margen == -200) {
                    document.getElementById('menu_configuracion_configuracion_2').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_3').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_5').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_6').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_7').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_8').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_9').style.overflow = "hidden";
                    $("#menu_configuracion_configuracion_2").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_3").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_5").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_6").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_7").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_8").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_9").animate({
                        height: "1px"
                    }, 500);
                } else if (margen == -300) {

                } else if (margen == -400) {
                    document.getElementById('menu_configuracion_configuracion_2').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_3').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_4').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_5').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_7').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_8').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_9').style.overflow = "hidden";
                    $("#menu_configuracion_configuracion_2").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_3").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_4").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_5").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_7").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_8").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_9").animate({
                        height: "1px"
                    }, 500);
                } else if (margen == -500) {

                    if (permisoServicios == 1) {
                        cargar_servicios_envios();
                    }

                    document.getElementById('menu_configuracion_configuracion_2').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_3').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_4').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_5').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_6').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_8').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_9').style.overflow = "hidden";
                    $("#menu_configuracion_configuracion_2").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_3").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_4").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_5").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_6").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_8").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_9").animate({
                        height: "1px"
                    }, 500);
                } else if (margen == -600) {

                    if (permisoServicios == 1) {
                        cargar_servicios_recogidas();
                    }

                    document.getElementById('menu_configuracion_configuracion_2').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_3').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_4').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_5').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_6').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_7').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_9').style.overflow = "hidden";
                    $("#menu_configuracion_configuracion_2").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_3").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_4").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_5").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_6").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_7").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_9").animate({
                        height: "1px"
                    }, 500);
                } else if (margen == -700) {


                    if ("<?php echo $_SESSION["permisoEcommerce"]; ?>" == "1") {
                        cargar_tiendas();
                    } else {
                        var html = '<div style="float:left; width:100%; text-align:center; margin-top:20px;"><img src="img/banner_ecommerce.png"></div>';
                        html += '<div style="float:left; width:100%; text-align:center; margin-top:30px;"><button class="boton" onclick="abrir_ecommerce();">Empieza ahora</button></div>';
                        document.getElementById('div_tiendas').innerHTML = html;
                        document.getElementById('div_tiendas').style.display = "block";
                    }




                    document.getElementById('menu_configuracion_configuracion_2').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_3').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_4').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_5').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_6').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_8').style.overflow = "hidden";
                    document.getElementById('menu_configuracion_configuracion_7').style.overflow = "hidden";
                    $("#menu_configuracion_configuracion_2").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_3").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_4").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_5").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_6").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_7").animate({
                        height: "1px"
                    }, 500);
                    $("#menu_configuracion_configuracion_8").animate({
                        height: "1px"
                    }, 500);
                }
            }, 500);
        }


        /**************************************************************
         *					CARGAR ETIQUETAS
         ***************************************************************/
        function cargar_etiquetas(orden) {
            var parametros = {
                "orden": orden
            };
            $.ajax({
                data: parametros,
                url: 'cargar_etiquetas.php',
                type: 'post',
                success: function(response) {
                    etiquetas = response;
                    dibujar_etiquetas();
                },
                dataType: "json"
            });
        }

        function dibujar_etiquetas() {
            var maximo = $('#mostrar_etiquetas').innerWidth() - 20;
            var medidaActual = 0;
            var html2 = ""
            var num = 0;
            for (i = 0; i < etiquetas.length; i++) {
                var html = "";
                if (i == 0) {
                    html = '<div style="float:left; width:100%">';
                }
                html = html + '<div id="eti_' + i + '" class="etiqueta_grande" style="background:#' + etiquetas[i][2] + ';">';
                html = html + '<div style="float:left; padding-top: 3px; padding-bottom: 5px;" onclick="abrir_ventana_edicion_etiqueta(' + i + ', ' + num + ');">' + etiquetas[i][1] + '</div>';
                html = html + '<div style="float:left; margin-top:3px; margin-left:10px; cursor:pointer; margin-top: 8px;" onclick="borrar_etiqueta(' + i + ');"><img src="img/borrar.png" width="10" height="9" /></div>';
                html = html + '</div>';
                document.getElementById('mostrar_etiquetas').innerHTML = html;
                var medida = $('#eti_' + i).innerWidth() + 20;
                var total = medida + medidaActual;
                if (total > maximo) {
                    var html3 = crear_ventana_edicion_etiqueta(num);
                    num = num + 1;
                    html = "</div>" + html3 + '<div style="float:left; width:100%">';
                    html = html + '<div id="eti_' + i + '" class="etiqueta_grande" style="background:#' + etiquetas[i][2] + ';">';
                    html = html + '<div style="float:left; margin-top:3px;" onclick="abrir_ventana_edicion_etiqueta(' + i + ', ' + num + ');">' + etiquetas[i][1] + '</div>';
                    html = html + '<div style="float:left; margin-top:3px; margin-left:10px; cursor:pointer; margin-top: 8px;" onclick="borrar_etiqueta(' + i + ');"><img src="img/borrar.png" width="10" height="9" /></div>';
                    html = html + '</div>';
                    medidaActual = medida;
                } else {
                    medidaActual = medidaActual + medida;
                }
                if (i == etiquetas.length - 1) {
                    html = html + '</div>';
                    var html3 = crear_ventana_edicion_etiqueta(num);
                    html = html + html3;
                }
                html2 = html2 + html;
            }
            document.getElementById('mostrar_etiquetas').innerHTML = html2;
        }

        function crear_ventana_edicion_etiqueta(num) {
            var html = "";
            html = html + '<div id="editar_etiqueta_' + num + '" style="float:left; width:100%; margin-top:20px; display:none">';
            html = html + '<div style="float:left; width:100%; background:#c8c9cb; margin-top:20px; height:1px"></div>';
            html = html + '<div id="editar_etiqueta_nombre_titulo_' + num + '" style="float:left; width:50%; margin-top:15px; font-family:\'negrita\', \'negritaIE\'"></div>';
            html = html + '<div style="float:right; width:50%; margin-top:15px;"><img style="cursor:pointer; float: right;" onclick="dibujar_etiquetas(document.getElementById(\'etiqueta_filtro_tipo\').value);" src="img/close.png" width="20" height="20" /></div>';
            html = html + '<div style="float:left; width:352px; margin-top:13px; margin-right:20px;">';
            html = html + '<div style="float:left; width:100%; font-family:\'negrita\', \'negritaIE\'; font-size:12px;">Nombre</div>';
            html = html + '<input class="input" type="hidden" name="editar_etiqueta_id_etiqueta_' + num + '" id="editar_etiqueta_id_etiqueta_' + num + '"/>';
            html = html + '<input class="input" type="text" name="editar_etiqueta_nombre_' + num + '" id="editar_etiqueta_nombre_' + num + '" placeholder="Nombre" style="width:329px; float:left; margin-top:7px;"/>';
            html = html + '</div>';
            html = html + '<div style="float:left; width:306px; margin-top:13px;">';
            html = html + '<div style="float:left; width:100%; font-family:\'negrita\', \'negritaIE\'; font-size:12px;">Selecciona el color</div>';
            html = html + '<div style="float:left; width:100%; margin-top:7px;">';
            html = html + '<div id="editar_etiqueta_color_seleccionado_' + num + '" style="float:left; width:60px; height:60px; background:#000; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'seleccionado_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_1_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'1_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_2_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'2_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_3_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'3_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_4_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'4_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_5_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'5_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_6_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'6_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_7_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'7_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_8_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'8_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_9_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'9_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_10_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'10_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_11_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'11_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_12_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'12_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_13_' + num + '" style="float:left; width:25px; height:25px; background:#000; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'13_' + num + '\')"></div>';
            html = html + '<div id="editar_etiqueta_color_14_' + num + '" style="float:left; width:25px; height:25px; background:#000; cursor:pointer;" onclick="seleccionar_color_etiqueta(\'14_' + num + '\')"></div>';
            html = html + '</div>';
            html = html + '</div>';
            html = html + '<div style="float:right; width:100%; margin-top:30px;">';
            html = html + '<button class="boton" style="float:right; margin-right:1px; margin-left:20px;" onclick="editar_etiqueta();">Guardar</button>';
            html = html + '<button class="boton_rojo" style="float:right; margin-right:1px;" onclick="borrar_etiqueta();">Eliminar tag</button>';
            html = html + '</div>';
            html = html + '<div style="float:left; width:100%; background:#c8c9cb; margin-top:20px; height:1px"></div>';
            html = html + '</div>';
            return html;
        }

        function abrir_ventana_edicion_etiqueta(i, num) {
            idEtiqueta = i;
            for (x = 0; x < etiquetas.length; x++) {
                if (x != i) {
                    document.getElementById('eti_' + x).style.backgroundColor = "#c8c9cb";
                }
            }
            if (fila_etiqueta != -1) {
                document.getElementById('editar_etiqueta_' + fila_etiqueta).style.display = 'none';
            }
            fila_etiqueta = num;
            var id = etiquetas[i][0];
            var nombre = etiquetas[i][1];
            color_editar_etiqueta = etiquetas[i][2];
            document.getElementById('eti_' + i).style.backgroundColor = "#" + color_editar_etiqueta;
            document.getElementById('editar_etiqueta_nombre_titulo_' + num).innerHTML = "Editar tag: " + nombre;
            document.getElementById('editar_etiqueta_nombre_' + num).value = nombre;
            document.getElementById('editar_etiqueta_id_etiqueta_' + num).value = id;
            document.getElementById('editar_etiqueta_color_seleccionado_' + num).style.backgroundColor = "#" + color_editar_etiqueta;
            var b = 1;
            for (a = 0; a < colores.length - 1; a++) {
                if (colores[a] != color_editar_etiqueta) {
                    document.getElementById('editar_etiqueta_color_' + b + '_' + num).style.backgroundColor = "#" + colores[a];
                    b = b + 1;
                }
            }
            document.getElementById('editar_etiqueta_' + num).style.display = 'block';
        }

        function seleccionar_color_etiqueta(num) {
            document.getElementById('editar_etiqueta_color_seleccionado_' + fila_etiqueta).innerHTML = "";
            for (i = 1; i < 15; i++) {
                document.getElementById('editar_etiqueta_color_' + i + '_' + fila_etiqueta).innerHTML = "";
            }
            if (num.indexOf("seleccionado") != -1) {
                document.getElementById('editar_etiqueta_color_' + num).innerHTML = '<img style="margin-top: 10px; margin-left: 6px;" src="img/seleccionado2.png" width="49" height="38"/>';
            } else {
                document.getElementById('editar_etiqueta_color_' + num).innerHTML = '<img style="margin-top: 5px; margin-left: 3px;" src="img/seleccionado.png" width="19" height="15" />';
            }
            var color = document.getElementById('editar_etiqueta_color_' + num).style.backgroundColor;
            color = color.replace("rgb(", "");
            color = color.replace(")", "");
            var res = color.split(", ");
            color = rgbToHex(parseInt(res[0]), parseInt(res[1]), parseInt(res[2]));
            color = color.replace("#", "");
            color_editar_etiqueta = color;
        }

        function componentToHex(c) {
            var hex = c.toString(16);
            return hex.length == 1 ? "0" + hex : hex;
        }

        function rgbToHex(r, g, b) {
            return "#" + componentToHex(r) + componentToHex(g) + componentToHex(b);
        }

        function borrar_etiqueta(id) {
            if (id == null) {
                id = idEtiqueta;
            }
            if (confirm("¿Seguro que desea eliminar el tag " + etiquetas[id][1] + "?")) {
                var parametros = {
                    "idEtiqueta": etiquetas[id][0]
                };
                $.ajax({
                    data: parametros,
                    url: 'borrar_etiqueta.php',
                    type: 'post',
                    success: function(response) {
                        cargar_etiquetas(document.getElementById('etiqueta_filtro_tipo').value);
                    }
                });
            }
        }

        function editar_etiqueta() {
            var nombre = document.getElementById('editar_etiqueta_nombre_' + fila_etiqueta).value;
            var id = document.getElementById('editar_etiqueta_id_etiqueta_' + fila_etiqueta).value;
            var parametros = {
                "idEtiqueta": id,
                "nombre": nombre,
                "color": color_editar_etiqueta
            };
            $.ajax({
                data: parametros,
                url: 'editar_etiqueta.php',
                type: 'post',
                success: function(response) {
                    cargar_etiquetas(document.getElementById('etiqueta_filtro_tipo').value);
                }
            });
        }

        function abrir_nueva_etiqueta() {
            $('#sombra').fadeIn(100);
            $('#ventana_nueva_etiqueta').delay(100);
            $('#ventana_nueva_etiqueta').fadeIn(300);
        }

        function seleccionar_color_nueva_etiqueta(num) {
            for (i = 0; i < 15; i++) {
                document.getElementById('nueva_etiqueta_color_' + i).innerHTML = "";
            }
            if (num == 0) {
                document.getElementById('nueva_etiqueta_color_' + num).innerHTML = '<img style="margin-top: 10px; margin-left: 6px;" src="img/seleccionado2.png" width="49" height="38"/>';
            } else {
                document.getElementById('nueva_etiqueta_color_' + num).innerHTML = '<img style="margin-top: 5px; margin-left: 3px;" src="img/seleccionado.png" width="19" height="15" />';
            }
            var color = document.getElementById('nueva_etiqueta_color_' + num).style.backgroundColor;
            color = color.replace("rgb(", "");
            color = color.replace(")", "");
            var res = color.split(", ");
            color = rgbToHex(parseInt(res[0]), parseInt(res[1]), parseInt(res[2]));
            color = color.replace("#", "");
            color_nueva_etiqueta = color;
        }

        function nueva_etiqueta(nombre) {
            if (nombre.trim().length == 0) {
                Swal.fire({
                    text: "Debe indicar un nombre para el nuevo tag"
                });
            } else {
                var parametros = {
                    "nombre": nombre,
                    "color": color_nueva_etiqueta
                };
                $.ajax({
                    data: parametros,
                    url: 'nueva_etiqueta.php',
                    type: 'post',
                    success: function(response) {
                        document.getElementById('boton_nueva_etiqueta_cancelar').style.display = 'none';
                        document.getElementById('boton_nueva_etiqueta_guardar').style.display = 'none';
                        document.getElementById('nueva_etiqueta_mensaje_grabado').style.display = 'block';
                        setTimeout(function() {
                            cargar_etiquetas(document.getElementById('etiqueta_filtro_tipo').value);
                            $('#ventana_nueva_etiqueta').fadeOut(300);
                            $('#sombra').delay(300);
                            $('#sombra').fadeOut(100);
                            document.getElementById('nueva_etiqueta_nombre').value = "";
                            seleccionar_color_nueva_etiqueta(0);
                            document.getElementById('nueva_etiqueta_mensaje_grabado').style.display = 'none';
                            document.getElementById('boton_nueva_etiqueta_guardar').style.display = 'block';
                            document.getElementById('boton_nueva_etiqueta_cancelar').style.display = 'block';
                        }, 3000);
                    }
                });
            }
        }




        /**************************************************************
         *							SCROLL SERVICIOS
         ***************************************************************/
        function menu_servicios_scroll(margen) {
            document.getElementById('menu_servicios_envios_si').style.display = "none"
            document.getElementById('menu_servicios_recogidas_si').style.display = "none"
            document.getElementById('menu_servicios_envios_no').style.display = "block"
            document.getElementById('menu_servicios_recogidas_no').style.display = "block"
            if (margen == 0) {
                document.getElementById('menu_servicios_envios_si').style.display = "block";
                document.getElementById('menu_servicios_envios_no').style.display = "none"
            } else if (margen == -100) {
                document.getElementById('menu_servicios_recogidas_si').style.display = "block";
                document.getElementById('menu_servicios_recogidas_no').style.display = "none"
            }
            $("#menu_servicios").animate({
                marginLeft: margen + "%"
            }, 500);
        }

        /**************************************************************
         *					CARGAR SERVICIOS ENVIOS
         ***************************************************************/
        function cargar_servicios_envios() {
            $.ajax({
                url: 'cargar_servicios_envios.php',
                success: function(response) {
                    $("#menu_configuracion_configuracion_7_1").html(response);
                }
            });
        }

        /**************************************************************
         *					CARGAR SERVICIOS RECOGIDAS
         ***************************************************************/
        function cargar_servicios_recogidas() {
            $.ajax({
                url: 'cargar_servicios_recogidas.php',
                success: function(response) {
                    $("#menu_configuracion_configuracion_8_1").html(response);
                }
            });
        }


        /**************************************************************
         *				EDITAR OPCIONES ENVIOS
         ***************************************************************/
        function activar_desactivar_opciones_envio(opcion, estado) {
            var parametros = {
                "opcion": opcion,
                "estado": estado
            };
            $.ajax({
                data: parametros,
                url: 'editar_opciones_envio.php',
                type: 'post',
                success: function(response) {

                }
            });
        }

        /**************************************************************
         *				CARGAR RECOGIDAS FIJAS
         ***************************************************************/
        var nueva_recogida_origen = 0;
        var nueva_recogida_dias = new Array();
        var editar_recogida_origen = 0;
        var editar_recogida_dias = new Array();

        function cargar_recogidas_fijas() {
            traficos_fijos = new Array();
            $.ajax({
                url: 'cargar_recogidas_fijas.php',
                success: function(response) {
                    traficos_fijos = response;
                    dibujar_recogidas_fijas();
                },
                dataType: "json"
            });
        }

        function dibujar_recogidas_fijas() {
            nueva_recogida_origen = 0
            nueva_recogida_dias = new Array();
            var html = "";
            var num = 1;
            for (i = 0; i < traficos_fijos.length; i++) {
                var existe = false;
                var x = 0;
                var dias = "";
                var nombreDireccion = "";
                while (existe == false && x < direccionesOrigen.length) {
                    if (direccionesOrigen[x][0] == traficos_fijos[i][2]) {
                        nombreDireccion = direccionesOrigen[x][1];
                        if (traficos_fijos[i][3] == 1 || traficos_fijos[i][3] == "S") {
                            dias = "Lunes";
                        }
                        if (traficos_fijos[i][4] == 1 || traficos_fijos[i][4] == "S") {
                            if (dias.length == 0) {
                                dias = "Martes";
                            } else {
                                dias = dias + ", martes";
                            }
                        }
                        if (traficos_fijos[i][5] == 1 || traficos_fijos[i][5] == "S") {
                            if (dias.length == 0) {
                                dias = "Miercoles";
                            } else {
                                dias = dias + ", miercoles";
                            }
                        }
                        if (traficos_fijos[i][6] == 1 || traficos_fijos[i][6] == "S") {
                            if (dias.length == 0) {
                                dias = "Jueves";
                            } else {
                                dias = dias + ", jueves";
                            }
                        }
                        if (traficos_fijos[i][7] == 1 || traficos_fijos[i][7] == "S") {
                            if (dias.length == 0) {
                                dias = "Viernes";
                            } else if (dias == "Lunes, martes, miercoles, jueves") {
                                dias = "De lunes a viernes";
                            } else {
                                dias = dias + ", viernes";
                            }
                        }
                        existe = true;
                    }
                    x = x + 1;
                }
                html = html + '<div id="trafico_fijo_' + i + '" class="rectangulo_direccion_origen_' + num + '" style="width:370px; background:#f0f0f1; height: 105px; margin-bottom: 20px; float:left;">';
                html = html + '<div style="float:left; margin-left:18px; margin-top:12px;"><img src="img/fecha3.png" width="19" height="19" /></div>';
                html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 15px; margin-left: 10px; width: 250px; height: 16px; overflow: hidden;">' + dias + '</div>';
                html = html + '<div onmousemove="mostrar_title(\'Editar\', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; margin-top: 10px; margin-left: 13px; cursor:pointer;" onclick="abrir_editar_recogida_fija(' + i + ', ' + traficos_fijos[i][0] + ', ' + traficos_fijos[i][1] + '); ocultar_title();">';
                html = html + '<img src="img/editar2.png" width="19" height="19" />';
                html = html + '</div>';
                html = html + '<div onmousemove="mostrar_title(\'Eliminar\', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; margin-left:10px; margin-top: 10px; cursor:pointer;" onclick="borrar_recogida_fija(' + traficos_fijos[i][0] + ', ' + traficos_fijos[i][1] + ')"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 278px; overflow: hidden;">';
                html = html + '<div style="float:left;"><img src="img/reloj.png" width="20" height="20" /></div>';
                html = html + '<div style="float:left; margin-left: 8px; margin-top: 2px;">' + traficos_fijos[i][8] + ' - ' + traficos_fijos[i][9] + '</div>';
                html = html + '</div>';
                html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 278px; overflow: hidden;">';
                html = html + '<div style="float:left; margin-left: 3px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>';
                html = html + '<div style="float:left; margin-left: 13px; margin-top: 2px;">' + nombreDireccion + '</div>';
                html = html + '</div>';
                if (traficos_fijos[i][0] == false) {
                    html = html + '<div style="float:left; background:#ea7777; width: 100%; color:#FFF; margin-top: 11px; padding-top:5px; padding-bottom:5px; text-align:center; margin-bottom: 20px;">Pendiente de validar</div>';
                }
                html = html + '</div>';
                num = num + 1;
                if (num == 5)
                    num = 1;
            }
            html = html + '<div id="nuevo_trafico_fijo" style="width:366px; height: 101px; border: 2px dashed #c8c9cb; margin-bottom: 20px; float:left; cursor:pointer;" onclick="abrir_nueva_recogida_fija();">';
            html = html + '<div style="float:left; width: 100%; text-align: center; margin-top:18px"><img src="img/nuevo_5.png" width="44" height="44" /></div>';
            html = html + '<div style="float:left; width: 100%; text-align: center; font-size:12px; margin-top:8px;">Crea una nueva recogida fija</div>';
            html = html + '</div>';
            document.getElementById('mostrar_recogidas_fijas').innerHTML = html;
        }


        function abrir_nueva_recogida_fija() {
            dibujar_recogidas_fijas();
            document.getElementById('nuevo_trafico_fijo').style.background = "#f0f0f1";
            document.getElementById('nuevo_trafico_fijo').style.borderColor = "#f0f0f1";
            document.getElementById('nuevo_trafico_fijo').style.borderStyle = "solid";
            document.getElementById('nuevo_trafico_fijo').style.height = "135px";
            document.getElementById('nuevo_trafico_fijo').style.cursor = "default";
            document.getElementById('nuevo_trafico_fijo').removeAttribute("onclick");
            var html = "";
            html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; margin-top:18px;">Nueva recogida fija</div>';
            html = html + '<div style="float:right; margin-top:10px; margin-right:10px; cursor:pointer" onclick="dibujar_recogidas_fijas()"><img src="img/close.png" width="20" height="20" /></div>';
            if (direccionesOrigen.length == 0) {
                html = html + '<div style="float:left; margin-left:10px; margin-top:30px;">No puede solicitar recogidas fijas si no tiene direcciones de origen creadas, contacto con ATC</div>';
            } else {
                var altura = 395;
                if (direccionesOrigen.length > 1) {
                    altura = altura + ((direccionesOrigen.length - 1) * 104);
                }
                document.getElementById('nuevo_trafico_fijo').style.height = altura + "px";
                html = html + '<div style="float:left; margin-left:10px; margin-top:15px;">Selecciona una dirección de origen</div>';
                html = html + '<div style="float:left; margin-left:10px; margin-top:15px;">';
                for (i = 0; i < direccionesOrigen.length; i++) {
                    html = html + '<div id="nueva_recogida_origen_' + direccionesOrigen[i][0] + '" style="width:341px; background:#f0f0f1; height: 100px; float:left; cursor:pointer; border: solid 2px #f0f0f1;" onclick="nueva_recogida_seleccionar_origen(' + direccionesOrigen[i][0] + ')">';
                    html = html + '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>';
                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: 250px; height: 16px; overflow: hidden;">' + direccionesOrigen[i][1] + '</div>';
                    html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 278px; height: 35px; overflow: hidden;">' + direccionesOrigen[i][4] + ',' + direccionesOrigen[i][3] + '</div>';
                    html = html + '</div>';
                }
                html = html + '</div>';
                html = html + '<div style="float:left; margin-left:10px; margin-top:15px;">Selecciona los días y la franja horaria de la recogida</div>';
                html = html + '<div id="nueva_recogida_lunes" onclick="nueva_recogida_seleccionar_dia(\'lunes\');" class="boton_redondeado" style="float:left; width:55px; margin-top:15px ;margin-left:10px;">L</div>';
                html = html + '<div id="nueva_recogida_martes" onclick="nueva_recogida_seleccionar_dia(\'martes\');" class="boton_redondeado" style="float:left; width:55px; margin-top:15px; margin-left:13px;">M</div>';
                html = html + '<div id="nueva_recogida_miercoles" onclick="nueva_recogida_seleccionar_dia(\'miercoles\');" class="boton_redondeado" style="float:left; width:55px; margin-top:15px; margin-left:13px;">X</div>';
                html = html + '<div id="nueva_recogida_jueves" onclick="nueva_recogida_seleccionar_dia(\'jueves\');" class="boton_redondeado" style="float:left; width:55px; margin-top:15px; margin-left:13px;">J</div>';
                html = html + '<div id="nueva_recogida_viernes" onclick="nueva_recogida_seleccionar_dia(\'viernes\');" class="boton_redondeado" style="float:left; width:55px; margin-top:15px; margin-left:13px;">V</div>';
                html = html + '<div style="float:left; margin-left:57px; margin-top:20px;">';
                html = html + '<div style="float:left; border:1px solid #c8c9cb;">';
                html = html + '<div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>';
                html = html + '<input class="solo_numeros" type="text" name="nueva_recogida_desde1" id="nueva_recogida_desde1" maxlength="2" placeholder="HH" onkeyup="if(this.value.length==2){ document.getElementById(\'nueva_recogida_desde2\').focus(); }" style="width:19px; float:left; border: 0px"/>';
                html = html + '<div style="float:left; margin-top: 5px;">:</div>';
                html = html + '<input class="solo_numeros" type="text" name="nueva_recogida_desde2" id="nueva_recogida_desde2" maxlength="2" placeholder="mm" onkeyup="if(this.value.length==2){ document.getElementById(\'nueva_recogida_hasta1\').focus(); }" style="width:23px; float:left; border: 0px"/>';
                html = html + '</div>';
                html = html + '<div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>';
                html = html + '<div style="float:left; border:1px solid #c8c9cb;">';
                html = html + '<div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>';
                html = html + '<input class="solo_numeros" type="text" name="nueva_recogida_hasta1" id="nueva_recogida_hasta1" maxlength="2" placeholder="HH" onkeyup="if(this.value.length==2){ document.getElementById(\'nueva_recogida_hasta2\').focus(); }" style="width:19px; float:left; border: 0px"/>';
                html = html + '<div style="float:left; margin-top: 5px;">:</div>';
                html = html + '<input class="solo_numeros" type="text" name="nueva_recogida_hasta2" id="nueva_recogida_hasta2" maxlength="2" placeholder="mm" style="width:23px; float:left; border: 0px"/>';
                html = html + '</div>';
                html = html + '</div>';
                html = html + '<button class="boton" style="float:right; margin-top: 30px; margin-right:13px;" onclick="nueva_recogida_fija(document.getElementById(\'nueva_recogida_desde1\').value, document.getElementById(\'nueva_recogida_desde2\').value, document.getElementById(\'nueva_recogida_hasta1\').value, document.getElementById(\'nueva_recogida_hasta2\').value);">Guardar</button>';
            }
            document.getElementById('nuevo_trafico_fijo').innerHTML = html;
        }

        function nueva_recogida_seleccionar_origen(i) {
            if (nueva_recogida_origen != 0) {
                document.getElementById('nueva_recogida_origen_' + nueva_recogida_origen).style.borderColor = "#f0f0f1";
            }
            nueva_recogida_origen = i;
            document.getElementById('nueva_recogida_origen_' + nueva_recogida_origen).style.borderColor = "#1ac1f0";
        }

        function nueva_recogida_seleccionar_dia(dia) {
            var existe = false;
            var i = 0;
            while (existe == false && i < nueva_recogida_dias.length) {
                if (nueva_recogida_dias[i] == dia) {
                    existe = true;
                    nueva_recogida_dias.splice(i, 1);
                }
                i = i + 1;
            }
            if (existe == false) {
                nueva_recogida_dias.push(dia);
                document.getElementById('nueva_recogida_' + dia).classList.remove('boton_redondeado');
                document.getElementById('nueva_recogida_' + dia).className = 'boton_redondeado_activado';
            } else {
                document.getElementById('nueva_recogida_' + dia).classList.remove('boton_redondeado_activado');
                document.getElementById('nueva_recogida_' + dia).className = 'boton_redondeado';
            }
        }

        function abrir_editar_recogida_fija(num, tipo, id) {
            dibujar_recogidas_fijas();
            editar_recogida_dias = new Array();
            editar_recogida_origen = traficos_fijos[num][2];
            var desde = traficos_fijos[num][8].split(":");
            var hasta = traficos_fijos[num][9].split(":");
            document.getElementById('trafico_fijo_' + num).style.height = "135px";
            document.getElementById('trafico_fijo_' + num).style.cursor = "default";
            document.getElementById('trafico_fijo_' + num).removeAttribute("onclick");
            var html = "";
            html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; margin-top:18px;">Editar recogida fija</div>';
            html = html + '<div style="float:right; margin-top:10px; margin-right:10px; cursor:pointer" onclick="dibujar_recogidas_fijas()"><img src="img/close.png" width="20" height="20" /></div>';
            var altura = 395;
            if (direccionesOrigen.length > 1) {
                altura = altura + ((direccionesOrigen.length - 1) * 104);
            }
            document.getElementById('trafico_fijo_' + num).style.height = altura + "px";
            html = html + '<div style="float:left; margin-left:10px; margin-top:15px;">Selecciona una dirección de origen </div>';
            html = html + '<div style="float:left; margin-left:10px; margin-top:15px;">';
            for (i = 0; i < direccionesOrigen.length; i++) {
                html = html + '<div id="editar_recogida_origen_' + direccionesOrigen[i][0] + '" style="width:341px; background:#f0f0f1; height: 100px; float:left; cursor:pointer;';
                if (editar_recogida_origen == direccionesOrigen[i][0]) {
                    html = html + ' border: solid 2px #1ac1f0;"';
                } else {
                    html = html + ' border: solid 2px #f0f0f1;"';
                }
                html = html + ' onclick="editar_recogida_seleccionar_origen(' + direccionesOrigen[i][0] + ')">';
                html = html + '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>';
                html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: 250px; height: 16px; overflow: hidden;">' + direccionesOrigen[i][1] + '</div>';
                html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 278px; height: 35px; overflow: hidden;">' + direccionesOrigen[i][4] + ',' + direccionesOrigen[i][3] + '</div>';
                html = html + '</div>';
            }
            html = html + '</div>';
            html = html + '<div style="float:left; margin-left:10px; margin-top:15px;">Selecciona los días y la franja horaria de la recogida</div>';
            html = html + '<div id="editar_recogida_lunes" onclick="editar_recogida_seleccionar_dia(\'lunes\');" class="boton_redondeado" style="float:left; width:55px; margin-top:15px ;margin-left:10px;">L</div>';
            html = html + '<div id="editar_recogida_martes" onclick="editar_recogida_seleccionar_dia(\'martes\');" class="boton_redondeado" style="float:left; width:55px; margin-top:15px; margin-left:13px;">M</div>';
            html = html + '<div id="editar_recogida_miercoles" onclick="editar_recogida_seleccionar_dia(\'miercoles\');" class="boton_redondeado" style="float:left; width:55px; margin-top:15px; margin-left:13px;">X</div>';
            html = html + '<div id="editar_recogida_jueves" onclick="editar_recogida_seleccionar_dia(\'jueves\');" class="boton_redondeado" style="float:left; width:55px; margin-top:15px; margin-left:13px;">J</div>';
            html = html + '<div id="editar_recogida_viernes" onclick="editar_recogida_seleccionar_dia(\'viernes\');" class="boton_redondeado" style="float:left; width:55px; margin-top:15px; margin-left:13px;">V</div>';
            html = html + '<div style="float:left; margin-left:57px; margin-top:20px;">';
            html = html + '<div style="float:left; border:1px solid #c8c9cb;">';
            html = html + '<div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>';
            html = html + '<input class="solo_numeros" type="text" name="editar_recogida_desde1" id="editar_recogida_desde1" maxlength="2" placeholder="HH" value="' + desde[0] + '" onkeyup="if(this.value.length==2){ document.getElementById(\'editar_recogida_desde2\').focus(); }" style="width:19px; float:left; border: 0px"/>';
            html = html + '<div style="float:left; margin-top: 5px;">:</div>';
            html = html + '<input class="solo_numeros" type="text" name="editar_recogida_desde2" id="editar_recogida_desde2" maxlength="2" placeholder="mm" value="' + desde[1] + '" onkeyup="if(this.value.length==2){ document.getElementById(\'editar_recogida_hasta1\').focus(); }" style="width:23px; float:left; border: 0px"/>';
            html = html + '</div>';
            html = html + '<div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>';
            html = html + '<div style="float:left; border:1px solid #c8c9cb;">';
            html = html + '<div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>';
            html = html + '<input class="solo_numeros" type="text" name="editar_recogida_hasta1" id="editar_recogida_hasta1" maxlength="2" placeholder="HH" value="' + hasta[0] + '" onkeyup="if(this.value.length==2){ document.getElementById(\'editar_recogida_hasta2\').focus(); }" style="width:19px; float:left; border: 0px"/>';
            html = html + '<div style="float:left; margin-top: 5px;">:</div>';
            html = html + '<input class="solo_numeros" type="text" name="editar_recogida_hasta2" id="editar_recogida_hasta2" maxlength="2" placeholder="mm" value="' + hasta[1] + '" style="width:23px; float:left; border: 0px"/>';
            html = html + '</div>';
            html = html + '</div>';
            html = html + '<button class="boton" style="float:right; margin-top: 30px; margin-right:13px;" onclick="editar_recogida_fija(\'' + tipo + '\', ' + id + ',document.getElementById(\'editar_recogida_desde1\').value, document.getElementById(\'editar_recogida_desde2\').value, document.getElementById(\'editar_recogida_hasta1\').value, document.getElementById(\'editar_recogida_hasta2\').value);">Guardar</button>';
            document.getElementById('trafico_fijo_' + num).innerHTML = html;
            if (traficos_fijos[num][3] == "S" || traficos_fijos[num][3] == "1") {
                editar_recogida_seleccionar_dia("lunes");
            }
            if (traficos_fijos[num][4] == "S" || traficos_fijos[num][4] == "1") {
                editar_recogida_seleccionar_dia("martes");
            }
            if (traficos_fijos[num][5] == "S" || traficos_fijos[num][5] == "1") {
                editar_recogida_seleccionar_dia("miercoles");
            }
            if (traficos_fijos[num][6] == "S" || traficos_fijos[num][6] == "1") {
                editar_recogida_seleccionar_dia("jueves");
            }
            if (traficos_fijos[num][7] == "S" || traficos_fijos[num][7] == "1") {
                editar_recogida_seleccionar_dia("viernes");
            }
        }

        function editar_recogida_seleccionar_origen(i) {
            if (editar_recogida_origen != 0) {
                document.getElementById('editar_recogida_origen_' + editar_recogida_origen).style.borderColor = "#f0f0f1";
            }
            editar_recogida_origen = i;
            document.getElementById('editar_recogida_origen_' + editar_recogida_origen).style.borderColor = "#1ac1f0";
        }

        function editar_recogida_seleccionar_dia(dia) {
            var existe = false;
            var i = 0;
            while (existe == false && i < editar_recogida_dias.length) {
                if (editar_recogida_dias[i] == dia) {
                    existe = true;
                    editar_recogida_dias.splice(i, 1);
                }
                i = i + 1;
            }

            if (existe == false) {
                editar_recogida_dias.push(dia);
                document.getElementById('editar_recogida_' + dia).classList.remove('boton_redondeado');
                document.getElementById('editar_recogida_' + dia).className = 'boton_redondeado_activado';
            } else {
                document.getElementById('editar_recogida_' + dia).classList.remove('boton_redondeado_activado');
                document.getElementById('editar_recogida_' + dia).className = 'boton_redondeado';
            }
        }



        function editar_recogida_fija(tipo, id, desde1, desde2, hasta1, hasta2) {
            desde11 = parseInt(desde1);
            desde12 = parseInt(desde2);
            hasta11 = parseInt(hasta1);
            hasta12 = parseInt(hasta2);
            var grabar = true;
            if (isNaN(desde1) || isNaN(desde2) || isNaN(hasta1) || isNaN(hasta2)) {
                grabar = false;
                Swal.fire({
                    text: "Debe indicar un horario de recogida"
                });
            } else if ((hasta1 - desde1 < 1) || (hasta1 - desde1 == 0 && hasta2 - desde2 < 0)) {
                grabar = false;
                Swal.fire({
                    text: "Debe dejar un margen mínimo de 1 hora"
                });
            } else if (editar_recogida_origen == 0) {
                grabar = false;
                Swal.fire({
                    text: "Debe seleccionar una dirección de origen"
                });
            } else if (editar_recogida_dias.length == 0) {
                grabar = false;
                Swal.fire({
                    text: "Debe seleccionar mínimo un día"
                });
            }
            if (grabar == true) {
                var parametros = {
                    "idDireccion": editar_recogida_origen,
                    "desde1": desde1,
                    "desde2": desde2,
                    "hasta1": hasta1,
                    "hasta2": hasta2,
                    "dias": JSON.stringify(editar_recogida_dias),
                    "tipo": tipo,
                    "idTrafico": id
                }
                $.ajax({
                    data: parametros,
                    url: 'editar_recogida_fija.php',
                    type: 'post',
                    success: function(response) {
                        cargar_recogidas_fijas();
                    }
                });
            }
        }

        function nueva_recogida_fija(desde1, desde2, hasta1, hasta2) {
            desde11 = parseInt(desde1);
            desde12 = parseInt(desde2);
            hasta11 = parseInt(hasta1);
            hasta12 = parseInt(hasta2);
            var grabar = true;
            if (isNaN(desde1) || isNaN(desde2) || isNaN(hasta1) || isNaN(hasta2)) {
                grabar = false;
                Swal.fire({
                    text: "Debe indicar un horario de recogida"
                });
            } else if ((hasta1 - desde1 < 1) || (hasta1 - desde1 == 0 && hasta2 - desde2 < 0)) {
                grabar = false;
                Swal.fire({
                    text: "Debe dejar un margen mínimo de 1 hora"
                });
            } else if (nueva_recogida_origen == 0) {
                grabar = false;
                Swal.fire({
                    text: "Debe seleccionar una dirección de origen"
                });
            } else if (nueva_recogida_dias.length == 0) {
                grabar = false;
                Swal.fire({
                    text: "Debe seleccionar mínimo un día"
                });
            }

            if (grabar == true) {
                var parametros = {
                    "idDireccion": nueva_recogida_origen,
                    "desde1": desde1,
                    "desde2": desde2,
                    "hasta1": hasta1,
                    "hasta2": hasta2,
                    "dias": JSON.stringify(nueva_recogida_dias)
                }
                $.ajax({
                    data: parametros,
                    url: 'nueva_recogida_fija.php',
                    type: 'post',
                    success: function(response) {
                        cargar_recogidas_fijas();
                    }
                });
            }
        }

        function borrar_recogida_fija(tipo, id) {
            if (confirm("¿Seguro que desea eliminar la recogida fija?")) {
                var parametros = {
                    "tipo": tipo,
                    "idTrafico": id
                }
                $.ajax({
                    data: parametros,
                    url: 'borrar_recogida_fija.php',
                    type: 'post',
                    success: function(response) {
                        cargar_recogidas_fijas();
                    }
                });
            }
        }
    </script>
</head>

<body>
    <!-- SELECCIONAR HORARIO RECOGIDA -->
    <div class="ventana" id="ventana_seleccion_horario" style="width:400px; height:550px; margin-left:-200px; margin-top:-275px; padding:15px; ">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">¿Cuando recogemos?</div>
            <div class="ventana_close" onClick="$('#ventana_seleccion_horario').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <input type="hidden" name="nueva_recogida_origen" id="nueva_recogida_origen" />
        <div style="float:left; width:100%; margin-bottom:35px;">Indícanos fecha y franja horaria para recoger la mercancía</div>
        <div id="mostrar_calendario" style="float:left; width:100%; height: 280px;"></div>
        <div style="float:left; margin-left:10px; width:100%; margin-top:30px;">
            <div style="float:left; margin-top: 7px;">Horario</div>
            <div style="float:left; border:1px solid #c8c9cb; margin-left:85px;">
                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario1_desde1" id="nueva_recogida_horario1_desde1" maxlength="2" placeholder="HH" onKeyUp="if (this.value.length == 2) {
                                document.getElementById('nueva_recogida_horario1_desde2').focus();
                            }" style="width:19px; float:left; border: 0px" />
                <div style="float:left; margin-top: 5px;">:</div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario1_desde2" id="nueva_recogida_horario1_desde2" maxlength="2" placeholder="mm" onKeyUp="if (this.value.length == 2) {
                                document.getElementById('nueva_recogida_horario1_hasta1').focus();
                            }" style="width:23px; float:left; border: 0px" />
            </div>
            <div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>
            <div style="float:left; border:1px solid #c8c9cb;">
                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario1_hasta1" id="nueva_recogida_horario1_hasta1" maxlength="2" placeholder="HH" onKeyUp="if (this.value.length == 2) {
                                document.getElementById('nueva_recogida_horario1_hasta2').focus();
                            }" style="width:19px; float:left; border: 0px" />
                <div style="float:left; margin-top: 5px;">:</div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario1_hasta2" id="nueva_recogida_horario1_hasta2" maxlength="2" placeholder="mm" onKeyUp="if (this.value.length == 2) {
                                document.getElementById('nueva_recogida_horario2_desde1').focus();
                            }" style="width:23px; float:left; border: 0px" />
            </div>
        </div>

        <div style="float:left; margin-left:10px; width:100%; margin-top:20px;">
            <div style="float:left; margin-top: 7px;">Horario opcional</div>
            <div style="float:left; border:1px solid #c8c9cb; margin-left:28px;">
                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario2_desde1" id="nueva_recogida_horario2_desde1" placeholder="HH" maxlength="2" onKeyUp="if (this.value.length == 2) {
                                document.getElementById('nueva_recogida_horario2_desde2').focus();
                            }" style="width:19px; float:left; border: 0px" />
                <div style="float:left; margin-top: 5px;">:</div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario2_desde2" id="nueva_recogida_horario2_desde2" placeholder="mm" maxlength="2" onKeyUp="if (this.value.length == 2) {
                                document.getElementById('nueva_recogida_horario2_hasta1').focus();
                            }" style="width:23px; float:left; border: 0px" />
            </div>
            <div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>
            <div style="float:left; border:1px solid #c8c9cb;">
                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario2_hasta1" id="nueva_recogida_horario2_hasta1" placeholder="HH" maxlength="2" onKeyUp="if (this.value.length == 2) {
                                document.getElementById('nueva_recogida_horario2_hasta2').focus();
                            }" style="width:19px; float:left; border: 0px" />
                <div style="float:left; margin-top: 5px;">:</div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario2_hasta2" id="nueva_recogida_horario2_hasta2" placeholder="mm" maxlength="2" style="width:23px; float:left; border: 0px" />
            </div>
        </div>
        <button id="boton_confirmar_recogida" class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="seleccionaFechaHora();">Seleccionar</button>
    </div>




    <!-- POBLACIONES -->

    <div class="ventana" id="ventana_poblaciones" style="width:600px; height:450px; margin-left:-300px; margin-top:-225px; padding:15px; z-index:5">

        <div style="float:left; width:100%">
            <div class="ventana_titulo">Poblaciones</div>
            <div class="ventana_close" onclick="$('#ventana_poblaciones').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>



        <input class="input_buscar" type="text" name="buscar_poblacion_listado" id="buscar_poblacion_listado" placeholder="Población o código postal" style="width:580px; float:left; margin-bottom:20px;" onkeyup="if (event.keyCode == 13) {
                        buscar_poblaciones_listado(document.getElementById('buscar_poblacion_listado_origen').value, this.value);
                    }" />

        <input type="hidden" name="buscar_poblacion_listado_origen" id="buscar_poblacion_listado_origen" />



        <div id="mostrar_poblaciones" style="float:left; width:100%"></div>

    </div>









    <!-- NUEVA ETIQUETA -->

    <div class="ventana" id="ventana_nueva_etiqueta" style="width:412px; height:320px; margin-left:-270px; margin-top:-130px; padding:15px;">

        <div style="float:left; width:100%">
            <div class="ventana_titulo">Nuevo tag</div>
            <div class="ventana_close" onclick="$('#ventana_nueva_etiqueta').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div style="width:100%;">Puedes crear y configurar un nuevo tag</div>



        <div style="width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-top:12px; float:left">Nombre</div>

        <input class="input" type="text" name="nueva_etiqueta_nombre" id="nueva_etiqueta_nombre" placeholder="Nombre" style="width:390px; float:left; margin-top:7px;" />



        <div style="width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-top:25px; float:left">Selecciona el color</div>





        <div style="float:left; width:310px; margin-top:7px;">

            <div id="nueva_etiqueta_color_0" style="float:left; width:60px; height:60px; background:#b4d143; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(0)"><img style="margin-top: 10px; margin-left: 6px;" src="img/seleccionado2.png" width="49" height="38" /></div>

            <div id="nueva_etiqueta_color_1" style="float:left; width:25px; height:25px; background:#0d7491; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(1)"></div>

            <div id="nueva_etiqueta_color_2" style="float:left; width:25px; height:25px; background:#1ac1f0; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(2)"></div>

            <div id="nueva_etiqueta_color_3" style="float:left; width:25px; height:25px; background:#9fddf8; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(3)"></div>

            <div id="nueva_etiqueta_color_4" style="float:left; width:25px; height:25px; background:#947b13; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(4)"></div>

            <div id="nueva_etiqueta_color_5" style="float:left; width:25px; height:25px; background:#ffd32e; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(5)"></div>

            <div id="nueva_etiqueta_color_6" style="float:left; width:25px; height:25px; background:#ffe699; margin-right:10px; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(6)"></div>

            <div id="nueva_etiqueta_color_7" style="float:left; width:25px; height:25px; background:#657b22; margin-bottom:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(7)"></div>

            <div id="nueva_etiqueta_color_8" style="float:left; width:25px; height:25px; background:#d7e49f; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(8)"></div>

            <div id="nueva_etiqueta_color_9" style="float:left; width:25px; height:25px; background:#810307; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(9)"></div>

            <div id="nueva_etiqueta_color_10" style="float:left; width:25px; height:25px; background:#d41c28; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(10)"></div>

            <div id="nueva_etiqueta_color_11" style="float:left; width:25px; height:25px; background:#ea7777; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(11)"></div>

            <div id="nueva_etiqueta_color_12" style="float:left; width:25px; height:25px; background:#48225c; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(12)"></div>

            <div id="nueva_etiqueta_color_13" style="float:left; width:25px; height:25px; background:#784a9a; margin-right:10px; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(13)"></div>

            <div id="nueva_etiqueta_color_14" style="float:left; width:25px; height:25px; background:#ae97c6; cursor:pointer;" onclick="seleccionar_color_nueva_etiqueta(14)"></div>

        </div>



        <div id="nueva_etiqueta_mensaje_grabado" style="float:left; width: 100%; background:#b4d143; margin-top:48px; color:#FFF; display:none">

            <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>

            <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Tag creado con éxito</div>

        </div>



        <button id="boton_nueva_etiqueta_guardar" class="boton" style="float:right; margin-top: 50px; margin-left:20px;" onclick="nueva_etiqueta(document.getElementById('nueva_etiqueta_nombre').value);">Guardar</button>

        <button id="boton_nueva_etiqueta_cancelar" class="boton" style="float:right; margin-top: 50px;" onclick="$('#ventana_nueva_etiqueta').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);">Cancelar</button>

    </div>







    <!-- ECOMMERCE -->
    <div class="ventana" id="ventana_ecommerce" style="width:400px; height:560px; margin-left:-200px; margin-top:-280px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Empieza ahora</div>
            <div class="ventana_close" onclick="$('#ventana_ecommerce').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div style="float:left; width:100%; font-weight: bold;">¿Qué tipos de tiendas o marketplace desea integrar?</div>


        <div style="float:left; width:100%; margin-top: 10px;">

            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_shopify" id="contacto_shopify" style="float: left; display: block;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Shopify</div>
            </div>


            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_prestashop" id="contacto_prestashop" style="float: left; display: block;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Prestashop</div>
            </div>


            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_woocommerce" id="contacto_woocommerce" style="float: left; display: block;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Woocommerce</div>
            </div>

        </div>


        <div style="float:left; width:100%;">

            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_amazon" id="contacto_amazon" style="float: left; display: block;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Amazon</div>
            </div>


            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_aliexpress" id="contacto_aliexpress" style="float: left; display: block;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Aliexpress</div>
            </div>


            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_ebay" id="contacto_ebay" style="float: left; display: block;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Ebay</div>
            </div>

        </div>


        <div style="float:left; font-weight: bold; width:100%; margin-top: 10px;">Versión</div>
        <input class="input" type="text" name="contacto_version" id="contacto_version" style="width:calc(100% - 22px); float:left; margin-top:5px;" />


        <div style="float:left; font-weight: bold; width:100%; margin-top: 10px;">Nombre</div>
        <input class="input" type="text" name="contacto_nombre" id="contacto_nombre" style="width:calc(100% - 22px); float:left; margin-top:5px;" />

        <div style="float:left; font-weight: bold; width:100%; margin-top: 10px;">Teléfono</div>
        <input class="input" type="text" name="contacto_telefono" id="contacto_telefono" style="width:calc(100% - 22px); float:left; margin-top:5px;" />

        <div style="float:left; font-weight: bold; width:100%; margin-top: 10px;">Email</div>
        <input class="input" type="text" name="contacto_email" id="contacto_email" style="width:calc(100% - 22px); float:left; margin-top:5px;" />


        <div style="float:left; font-weight: bold; width:100%; margin-top: 10px;">Email informático</div>
        <input class="input" type="text" name="contacto_informatico" id="contacto_informatico" style="width:calc(100% - 22px); float:left; margin-top:5px;" />



        <div style="float:left; width:100%; margin-top: 10px;">
            <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 20px;">¿Sabes realizar copias de seguridad?</div>
            <div class="onoffswitch">
                <input type="checkbox" style="display: none;" name="onoffswitch" class="onoffswitch-checkbox" id="contacto_backup" />
                <label class="onoffswitch-label" for="contacto_backup">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>


        <div style="float:left; width:100%; margin-top: 10px;">
            <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 20px;">¿Sabes restaurar copias de seguridad?</div>
            <div class="onoffswitch">
                <input type="checkbox" style="display: none;" name="onoffswitch" class="onoffswitch-checkbox" id="contacto_restore" />
                <label class="onoffswitch-label" for="contacto_restore">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>


        <button class="boton" style="float: right; margin-top: 20px;" onclick="enviar_contacto_ecommerce();">Enviar</button>
    </div>







    <div class="contenido">

        <div class="titulo_menu">Configuración</div>



        <div class="xl" id="div_configuracion_administracion">


            <div style="float:left; width:100%; overflow:hidden; margin-top:20px;">



                <div id="menu_configuracion_administracion" style="float:left; width:100%">



                    <div id="menu_configuracion" style="width:100%; float:left;">




                        <?php
                        if ($permisoConfiguracion == "0") {
                        ?>
                            <div style="width:100%; float:left; text-align:center; margin-top:30px;"><img src="img/alerta3.png" width="79" height="79"></div>
                            <div style="width:100%; float:left; text-align:center; margin-top:25px; font-family:'negrita', 'negritaIE'; font-size: 18px">No tiene permisos para acceder a esta sección</div>
                        <?php
                        } else {
                        ?>






                            <div style="float:left; width:100%">

                                <div id="menu_configuracion_recogida_fija_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Recogida fija</div>

                                <div id="menu_configuracion_recogida_fija_no" onclick="menu_configuracion_scroll(0);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px; display:none">Recogida fija</div>



                                <div id="menu_configuracion_opciones_envios_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Opciones de envíos</div>

                                <div id="menu_configuracion_opciones_envios_no" onclick="menu_configuracion_scroll(-200);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Opciones de envíos</div>



                                <div id="menu_configuracion_datos_etiquetas_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Tags</div>

                                <div id="menu_configuracion_datos_etiquetas_no" onclick="menu_configuracion_scroll(-400);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Tags</div>



                                <div id="menu_configuracion_datos_envios_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Envios</div>

                                <div id="menu_configuracion_datos_envios_no" onclick="menu_configuracion_scroll(-500);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Envios</div>



                                <div id="menu_configuracion_datos_recogidas_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Recogidas</div>

                                <div id="menu_configuracion_datos_recogidas_no" onclick="menu_configuracion_scroll(-600);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Recogidas</div>



                                <div id="menu_configuracion_datos_ecommerce_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Ecommerce</div>
                                <div id="menu_configuracion_datos_ecommerce_no" onclick="menu_configuracion_scroll(-700);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Ecommerce</div>


                            </div>





                            <div style="width:100%; overflow:hidden; float:left; margin-top:20px;">

                                <div id="menu_configuracion_configuracion" style="float:left; width:800%;">

                                    <div id="menu_configuracion_configuracion_2" style="width:12.5%; float:left;">

                                        <?php
                                        if ($_SESSION["permisoEnvios"] == "N") {
                                        ?>



                                            <div style="width:100%; float:left; text-align:center; margin-top:30px;"><img src="img/alerta3.png" width="79" height="79" /></div>

                                            <div style="width:100%; float:left; text-align:center; margin-top:25px; font-family:'negrita', 'negritaIE'; font-size: 18px">No tiene permisos para acceder a esta sección</div>



                                        <?php
                                        } else {
                                        ?>

                                            <div style="float:left; width:100%">Puedes programar recogidas de mercancías fijas para agilizar el proceso del envío</div>

                                            <div id="mostrar_recogidas_fijas" style="float:left; width:100%; margin-top:20px;"></div>

                                        <?php
                                        }
                                        ?>

                                    </div>







                                    <div id="menu_configuracion_configuracion_3" style="width:12.5%; float:left;  height:1px; overflow:hidden;">
                                        -
                                    </div>









                                    <div id="menu_configuracion_configuracion_4" style="width:12.5%; float:left;  height:1px; overflow:hidden;">

                                        <?php
                                        if ($_SESSION["permisoEnvios"] == "N") {
                                        ?>



                                            <div style="width:100%; float:left; text-align:center; margin-top:30px;"><img src="img/alerta3.png" width="79" height="79" /></div>

                                            <div style="width:100%; float:left; text-align:center; margin-top:25px; font-family:'negrita', 'negritaIE'; font-size: 18px">No tiene permisos para acceder a esta sección</div>



                                        <?php
                                        } else {
                                        ?>

                                            <div style="float:left; width:100%; margin-bottom:30px;">Puedes predefinir algunas opciones de envíos y así te olvidas de ellas</div>



                                            <div class="onoffswitch">
                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="perfil_imprimir_etiqueta" <?php
                                                                                                                                                        if ($_SESSION["imprimirEtiqueta"] == "1") {
                                                                                                                                                        ?>checked<?php } ?> onchange="activar_desactivar_opciones_envio('imprimirEtiqueta', this.checked);">
                                                <label class="onoffswitch-label" for="perfil_imprimir_etiqueta">
                                                    <span class="onoffswitch-inner"></span>
                                                    <span class="onoffswitch-switch"></span>
                                                </label>
                                            </div>
                                            <div style="float:left; margin-top: 3px; margin-left:10px; width:calc(100% - 50px); margin-bottom: 20px;">Imprimir etiqueta al grabar albarán</div>




                                            <div class="onoffswitch">
                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="perfil_email_destino" <?php
                                                                                                                                                    if ($_SESSION["avisoEmailDestinoPredeterminado"] == "S") {
                                                                                                                                                    ?>checked<?php } ?> onchange="activar_desactivar_opciones_envio('permisoEmailDestino', this.checked);">
                                                <label class="onoffswitch-label" for="perfil_email_destino">
                                                    <span class="onoffswitch-inner"></span>
                                                    <span class="onoffswitch-switch"></span>
                                                </label>
                                            </div>
                                            <div style="float:left; margin-top: 3px; margin-left:10px; width:calc(100% - 50px); margin-bottom: 20px;">Enviar Follow Up EMAIL en tus envíos</div>



                                            <div class="onoffswitch">
                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="perfil_sms_destino" <?php
                                                                                                                                                if ($_SESSION["avisoSmsPredeterminado"] == "1") {
                                                                                                                                                ?>checked<?php } ?> onchange="activar_desactivar_opciones_envio('smsPredeterminado', this.checked);">
                                                <label class="onoffswitch-label" for="perfil_sms_destino">
                                                    <span class="onoffswitch-inner"></span>
                                                    <span class="onoffswitch-switch"></span>
                                                </label>
                                            </div>
                                            <div style="float:left; margin-top: 3px; margin-left:10px; width:calc(100% - 50px); margin-bottom: 20px;">Enviar Follow Up SMS en tus envíos</div>



                                            <div class="onoffswitch">
                                                <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="perfil_email_origen" <?php
                                                                                                                                                if ($_SESSION["avisoEmailOrigenPredeterminado"] == "1") {
                                                                                                                                                ?>checked<?php } ?> onchange="activar_desactivar_opciones_envio('avisoEmailOrigenPredeterminado', this.checked);">
                                                <label class="onoffswitch-label" for="perfil_email_origen">
                                                    <span class="onoffswitch-inner"></span>
                                                    <span class="onoffswitch-switch"></span>
                                                </label>
                                            </div>
                                            <div style="float:left; margin-top: 3px; margin-left:10px; width:calc(100% - 50px); margin-bottom: 20px;">Enviar e-mail al origen</div>


                                        <?php
                                        }
                                        ?>

                                    </div>













                                    <div id="menu_configuracion_configuracion_5" style="width:12.5%; float:left;  height:1px; overflow:hidden;">
                                        -
                                    </div>





















                                    <div id="menu_configuracion_configuracion_6" style="width:12.5%; float:left;  height:1px; overflow:hidden;">

                                        <div style="float:left; width:100%">Edita el nombre del tag, cámbialo de color o elimínalo si no la estás usando</div>

                                        <div style="float:left; width:100%; margin-left:1px;">

                                            <input class="input_buscar" type="text" name="etiqueta_filtro_buscar" id="etiqueta_filtro_buscar" placeholder="Buscar" style="width:350px; float:left; margin-top:30px;" onkeyup="buscarTagsAdmin(this);" />



                                            <select class="select" name="etiqueta_filtro_tipo" id="etiqueta_filtro_tipo" style="float:left; width:238px; margin-top:30px; margin-left:20px;" onchange="cargar_etiquetas(this.value);">

                                                <option selected="selected" style="background:#1ac1f0; color:#FFF" value="color">Ordenar por color</option>

                                                <option style="background:#1ac1f0; color:#FFF" value="fechaRegistro">Ordenar por antiguedad</option>

                                                <option style="background:#1ac1f0; color:#FFF" value="nombre">Ordenar alfabeticamente</option>

                                            </select>



                                            <button class="boton" style="float:right; margin-top: 23px;" onclick="abrir_nueva_etiqueta();">Nuevo tag</button>

                                        </div>





                                        <div id="mostrar_etiquetas" style="float:left; width:100%; margin-left:1px;"></div>

                                    </div>

                                    <div id="menu_configuracion_configuracion_7" style="width:12.5%; float:left;  height:1px; overflow:hidden;">
                                        <div id="menu_configuracion_configuracion_7_1" style="float:left; width:100%;"></div>
                                    </div>
                                    <div id="menu_configuracion_configuracion_8" style="width:12.5%; float:left;  height:1px; overflow:hidden;">
                                        <div id="menu_configuracion_configuracion_8_1" style="float:left; width:100%;"></div>
                                    </div>


                                    <div id="menu_configuracion_configuracion_9" style="width:12.5%; float:left;  height:1px; overflow:hidden;">
                                        <div id="div_tiendas" style="float: left; width: 100%; display: none"></div>
                                        <div id="div_tienda_nueva" style="float: left; width: 100%; display: none">
                                            <?php include("tienda_nueva.php"); ?>
                                        </div>
                                        <div id="div_tienda_editar" style="float: left; width: 100%; display: none">
                                            <?php include("tienda_editar.php"); ?>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        <?php
                        }
                        ?>
                    </div>

                </div>

            </div>

        </div>

    </div>





    <?php include 'footer.php'; ?>

</body>

</html>

<script>
    function buscarTagsAdmin(t) {
        var find = $(t).val();
        $("div[id^=eti_]").each(function(index, el) {
            txtValue = $(el).children("div").html();
            if (txtValue.toUpperCase().indexOf(find.toUpperCase()) > -1) {
                $(el).show();
            } else {
                $(el).hide();
            }
        });
    }


    if ("<?php echo $_SESSION["permisoEnvios"] ?>" == "S") {
        cargar_recogidas_fijas();
    }

    cargar_etiquetas('color');




    function cargar_tiendas() {
        $('#cargando').fadeIn(100);

        document.getElementById("div_tiendas").style.display = 'none';
        document.getElementById("div_tienda_nueva").style.display = 'none';
        document.getElementById("div_tienda_editar").style.display = 'none';
        document.getElementById("configuracion_nueva_tienda").style.display = 'none';
        document.getElementById("selector_tienda").style.display = 'block';

        $.ajax({
            url: 'config_ecommerce.php?tipo=json_tiendas',
            success: function(response) {

                var html = '';
                console.log(response);

                for (i = 0; i < response.length; i++) {
                    html += '<div style="float:left; width:350px; margin-top:50px; margin-right:30px;">';



                    if (response[i][2] == 'shopify') {
                        html += '<div style="float:left; width:100%; text-align:center; margin-top:50px; height:120px;">';
                        html += '<img src="img/shopify.png" border="0" width="200px">';
                    } else if (response[i][2] == 'prestashop') {
                        html += '<div style="float:left; width:100%; text-align:center; height:170px;">';
                        html += '<img src="img/prestashop.png" border="0" width="200px">';
                    } else if (response[i][2] == 'woocommerce') {
                        html += '<div style="float:left; width:100%; text-align:center; margin-top:60px; height:110px;">';
                        html += '<img src="img/woocommerce.png" border="0" width="200px">';
                    } else if (response[i][2] == 'amazon') {
                        html += '<div style="float:left; width:100%; text-align:center; margin-top:60px; height:110px;">';
                        html += '<img src="img/amazon.png" border="0" width="200px">';
                    } else if (response[i][2] == 'aliexpress') {
                        html += '<div style="float:left; width:100%; text-align:center; margin-top:60px; height:110px;">';
                        html += '<img src="img/aliexpress.png" border="0" width="200px">';
                    } else if (response[i][2] == 'ebay') {
                        html += '<div style="float:left; width:100%; text-align:center; margin-top:60px; height:110px;">';
                        html += '<img src="img/ebay.png" border="0" width="200px">';
                    }

                    html += '</div>';


                    html += '<div style="float:left; width:100%; text-align:center; margin-top:20px; font-size:16px;">' + response[i][1] + '</div>';


                    if (response[i][2] == 'shopify' || response[i][2] == 'prestashop' || response[i][2] == 'woocommerce' || (response[i][2] == 'amazon' && response[i][3] != '' && response[i][4] != '') || (response[i][2] == 'aliexpress' && response[i][4] != '') || (response[i][2] == 'ebay' && response[i][4] != '')) {
                        html += '<button class="boton" style="float: right; margin-top: 20px;" onclick="cargar_tienda(' + response[i][0] + ')">Editar</button>';
                        html += '<button class="boton_rojo" style="float: right; margin-top: 20px; margin-right: 20px;" onclick="eliminar_tienda(' + response[i][0] + ');">Eliminar</button>';
                    } else {
                        if (response[i][2] == 'amazon') {
                            //IGDI-208->IGDI-210
                            //Si el idEcommerce actual, es diferente al idEcommerce a autorizar Y no tiene refresh, mensja de esperar.
                            //Añadimos mensaje.
                            if ((response[i][0] != response[i][6]) && response[i][4] == '') {
                                html += '<div style="float:left; width:100%; text-align:center; margin-top:20px; font-size:16px;">Verificando credenciales...</div>';
                            }
                            //IGDI-208->IGDI-210
                            //Si el idEcommerce actual, es igual al idEcommerce a autorizar Y no tiene refresh, mostramos el boton.
                            //Añadimos mensaje.
                            else if ((response[i][0] == response[i][6]) && response[i][4] == '') {
                                html += '<button class="boton" style="float: left; width:100%; margin-top: 20px;" onclick="window.open(\'' + response[i][5] + '\');">Autorizar integración</button><div style="float:left;margin-left: 25px;">Autorice la integración en las próximas 24 horas.</div>';
                            }
                        } else if (response[i][2] == 'aliexpress') {
                            html += '<button class="boton" style="float: left; width:100%; margin-top: 20px;" onclick="window.open(\'' + response[i][5] + '\');">Autorizar integración</button>';
                        } else if (response[i][2] == 'ebay') {
                            if (response[i][4] == '' && response[i][5] == '') {
                                html += '<div style="float:left; width:100%; text-align:center; margin-top:20px; font-size:16px;">Verificando credenciales...</div>';
                            } else if (response[i][5] != '' && response[i][4] == '') {

                                var url_ebay = 'https://auth.ebay.com/oauth2/authorize?client_id=' + response[i][3] + '&redirect_uri=' + response[i][5] + '&response_type=code&scope=https%3A%2F%2Fapi.ebay.com%2Foauth%2Fapi_scope%2Fsell.fulfillment&prompt=login';

                                html += '<button class="boton" style="float: left; width:100%; margin-top: 20px;" onclick="window.open(\'' + url_ebay + '\');">Autorizar integración</button>';
                            }
                        }
                    }


                    html += '</div>';
                }


                if (html == '') {
                    document.getElementById("div_tienda_nueva").style.display = 'block';
                    document.getElementById("selector_tienda").style.display = 'block';
                    document.getElementById("configuracion_nueva_tienda").style.display = 'none';
                } else {

                    html = '<div style="float:left; width:100%"><button class="boton" style="float: right;" onclick="document.getElementById(\'div_tiendas\').style.display = \'none\'; document.getElementById(\'div_tienda_nueva\').style.display = \'block\';">Nueva</button></div>' + html;;

                    document.getElementById("div_tiendas").style.display = 'block';
                    document.getElementById("div_tiendas").innerHTML = html;
                }


                $('#cargando').fadeOut(100);

            },
            dataType: "json"
        });
    }


    function eliminar_tienda(id) {
        if (confirm("¿Seguro que desea eliminar la tienda seleccionada?")) {

            var parametros = {
                "id": id
            };

            $.ajax({
                data: parametros,
                url: 'config_ecommerce.php?tipo=borrar_tienda',
                type: 'post',
                success: function(response) {

                    cargar_tiendas();

                }
            });
        }
    }


    var idEcommerce = '';

    function cargar_tienda(id) {
        document.getElementById("div_tiendas").style.display = 'none';
        document.getElementById("div_tienda_nueva").style.display = 'none';
        document.getElementById("div_tienda_editar").style.display = 'block';
        idEcommerce = id;

        $('#cargando').fadeIn(100);
        var parametros = {
            "idEcommerce": idEcommerce
        };

        $.ajax({
            data: parametros,
            url: 'config_ecommerce.php?tipo=json_configuracion',
            type: 'post',
            success: function(response) {
                console.log(response);
                function setValue(id, value) {
                    var element = document.getElementById(id);
                    if (element) {
                        element.value = value == null ? '' : value;
                    }
                }

                function setChecked(id, checked) {
                    var element = document.getElementById(id);
                    if (element) {
                        element.checked = checked;
                    }
                }

                function setDisplay(id, value) {
                    var element = document.getElementById(id);
                    if (element) {
                        element.style.display = value;
                    }
                }

                response = response || [];

                setValue("api_editar", response[0]);
                setValue("idCliente_editar", response[1]);
                setValue("password_editar", response[2]);
                setValue("url_editar", response[3]);
                setValue("secret_editar", response[4]);
                setValue("carrier_10_editar", response[5]);
                setValue("carrier_14_editar", response[6]);
                setValue("carrier_19_editar", response[7]);
                setValue("carrier_48C_editar", response[8]);
                setValue("carrier_3400_editar", response[9]);
                setValue("peso_editar", response[10]);
                setValue("bultos_editar", response[11]);
                setValue("nombre_editar", response[16]);
                setValue("contraarembolso_editar", response[17]);
                setValue("albaran_seguimiento_editar", response[18]);
                setValue("carrier_024_editar", response[20]);

                setChecked("followup_email_editar", response[12] != 0);
                setChecked("followup_sms_editar", response[13] != 0);
                setChecked("imprimir_editar", response[14] != 0);

                var tipo_tienda = response[15] || '';

                console.log(tipo_tienda);

                setDisplay('div_secret_editar', 'none');
                setDisplay('div_password_editar', 'none');
                setDisplay('boton_secreto_editar', 'none');
                setDisplay('imagen_shopify_editar', 'none');
                setDisplay('imagen_prestashop_editar', 'none');
                setDisplay('imagen_woocommerce_editar', 'none');
                setDisplay('imagen_amazon_editar', 'none');
                setDisplay('imagen_ebay_editar', 'none');
                //AC-22/AC-90
                setDisplay('imagen_aliexpress_editar', 'none');
                setDisplay('seguimiento_prestashop_editar', 'none');
                setDisplay('div_idcliente_editar', 'none');
                if (tipo_tienda != '') {
                    setDisplay('imagen_' + tipo_tienda + '_editar', 'block');
                }
                setDisplay("datos_tiendas_editar", 'block');
                setDisplay("mapeo_servicios_editar", 'block');

                if (tipo_tienda == 'prestashop') {
                    setDisplay('div_password_editar', 'none');
                    setDisplay('div_idcliente_editar', 'block');
                    setDisplay('seguimiento_prestashop_editar', 'block');
                    var urlEditar = document.getElementById('url_editar');
                    if (urlEditar) {
                        urlEditar.placeholder = "https://mitienda.com/index.php?fc=module&module=impackta&controller=api";
                    }
                } else if (tipo_tienda == 'woocommerce') {
                    setDisplay('div_password_editar', 'none');
                } else if (tipo_tienda == 'shopify') {
                    setDisplay('div_secret_editar', 'block');
                    setDisplay('boton_secreto_editar', 'block');
                } else if (tipo_tienda == 'amazon') {
                    setDisplay("datos_tiendas_editar", 'none');
                    setDisplay("mapeo_servicios_editar", 'none');
                } else if (tipo_tienda == 'ebay') {
                    setDisplay("datos_tiendas_editar", 'none');
                }

                $('#cargando').fadeOut(100);
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                $('#cargando').fadeOut(100);
            },
            dataType: "json"
        });
    }

    function abrir_ecommerce() {
        document.getElementById('contacto_nombre').value = '';
        document.getElementById('contacto_telefono').value = '';
        document.getElementById('contacto_email').value = '';

        $('#sombra').fadeIn(100);
        $('#ventana_ecommerce').delay(100);
        $('#ventana_ecommerce').fadeIn(300);
    }


    function enviar_contacto_ecommerce() {
        var shopify = document.getElementById('contacto_shopify').checked;
        var prestashop = document.getElementById('contacto_prestashop').checked;
        var woocommerce = document.getElementById('contacto_woocommerce').checked;

        var amazon = document.getElementById('contacto_amazon').checked;
        var aliexpress = document.getElementById('contacto_aliexpress').checked;
        var ebay = document.getElementById('contacto_ebay').checked;

        var version = document.getElementById('contacto_version').value;
        var nombre = document.getElementById('contacto_nombre').value;
        var telefono = document.getElementById('contacto_telefono').value;
        var email = document.getElementById('contacto_email').value;
        var email_informatico = document.getElementById('contacto_informatico').value;
        var backups = document.getElementById('contacto_backup').checked;
        var restores = document.getElementById('contacto_restore').checked;


        if (email.trim().length == 0 || nombre.trim().length == 0 || telefono.trim().length == 0) {
            Swal.fire({
                text: 'Rellene todos los campos del formulario por favor.'
            });
        } else if (shopify == false && prestashop == false && woocommerce == false && amazon == false && aliexpress == false && ebay == false) {
            Swal.fire({
                text: 'Seleccione una tienda o marketplace.'
            });
        } else {
            expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
            if (!expr.test(email)) {
                Swal.fire({
                    text: 'El email es invalido.'
                });
            } else {
                var parametros = {
                    "shopify": shopify,
                    "prestashop": prestashop,
                    "woocommerce": woocommerce,
                    "amazon": amazon,
                    "aliexpress": aliexpress,
                    "ebay": ebay,
                    "version": version,
                    "nombre": nombre,
                    "telefono": telefono,
                    "email": email,
                    "email_informatico": email_informatico,
                    "backups": backups,
                    "restores": restores
                };

                $.ajax({
                    data: parametros,
                    url: 'config_ecommerce.php?tipo=email_contacto',
                    type: 'post',
                    async: false,
                    success: function(response) {

                        Swal.fire({
                            text: 'En breve se pondrá en contacto contigo el equipo comercial de impackta'
                        });
                        $('#ventana_ecommerce').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);

                    }
                });
            }
        }


    }


    if (redireccion == 'ecommerce') {
        menu_configuracion_scroll(-700);
    } else if (redireccion == 'nuevo_shopify') {
        menu_configuracion_scroll(-700);

        setTimeout(function() {

            document.getElementById('div_tiendas').style.display = 'none';
            document.getElementById('div_tienda_nueva').style.display = 'block';
            seleccionar_tienda('shopify');

        }, 2000);
    } else if (redireccion == 'nuevo_prestashop') {
        menu_configuracion_scroll(-700);

        setTimeout(function() {

            document.getElementById('div_tiendas').style.display = 'none';
            document.getElementById('div_tienda_nueva').style.display = 'block';
            seleccionar_tienda('prestashop');

        }, 2000);
    } else if (redireccion == 'nuevo_woocommerce') {
        menu_configuracion_scroll(-700);

        setTimeout(function() {

            document.getElementById('div_tiendas').style.display = 'none';
            document.getElementById('div_tienda_nueva').style.display = 'block';
            seleccionar_tienda('woocommerce');

        }, 2000);
    } else if (redireccion == 'nuevo_amazon') {
        menu_configuracion_scroll(-700);

        setTimeout(function() {

            document.getElementById('div_tiendas').style.display = 'none';
            document.getElementById('div_tienda_nueva').style.display = 'block';
            seleccionar_tienda('amazon');

        }, 2000);
    } else if (redireccion == 'nuevo_aliexpress') {
        menu_configuracion_scroll(-700);

        setTimeout(function() {

            document.getElementById('div_tiendas').style.display = 'none';
            document.getElementById('div_tienda_nueva').style.display = 'block';
            seleccionar_tienda('aliexpress');

        }, 2000);
    } else if (redireccion == 'nuevo_ebay') {
        menu_configuracion_scroll(-700);

        setTimeout(function() {

            document.getElementById('div_tiendas').style.display = 'none';
            document.getElementById('div_tienda_nueva').style.display = 'block';
            seleccionar_tienda('ebay');

        }, 2000);
    }
</script>
