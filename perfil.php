<?php
include('connect.php');


include 'menu_izquierda.php';
include 'menu_superior.php';

if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I") {
    if ($_SESSION["calificacionCliente"] == "M") {
        ?>
        <script>
            Swal.fire({
                text: "Servicio inactivo, consulte con el departamento de administración de Impackta"});
            </script>
            <?php
        }
        ?>
        <script>
            window.location = "administracion.php";
        </script>
        <?php
    }

    $fechaActual = date("d/m/Y");

    $servicios = $_SESSION["servicios"];
    $fotoPerfil = $_SESSION["fotoPerfil"];
    $imagenPerfil = $_SESSION["imagenPerfil"];
    $imagen = getimagesize($fotoPerfil);
    $ancho = $imagen[0];
    $alto = $imagen[1];
    $redimensiona = 100;
    if ($ancho > $alto) {
        $dif = $ancho - $alto;
        $redimensiona = $redimensiona + (($dif * 100) / $alto);
        $redimensiona = intval($redimensiona) + 1;
    } else if ($alto > $ancho && $ancho < 140) {
        $dif = $alto - $ancho;
        $redimensiona = $redimensiona + (($dif * 100) / $ancho);
        $redimensiona = intval($redimensiona) + 1;
    }


    $porcentaje = 0;
    if (!empty($_SESSION["imagenPerfil"]))
        $porcentaje = $porcentaje + 11;

    if (strpos($_SESSION["fotoPerfil"], "foto_perfil_pred_") != 50)
        $porcentaje = $porcentaje + 11;

    if (!empty($_SESSION["nombreUsuario"]))
        $porcentaje = $porcentaje + 11;

    if (!empty($_SESSION["apellidos"]))
        $porcentaje = $porcentaje + 11;

    if (!empty($_SESSION["usuarioTelefono"]))
        $porcentaje = $porcentaje + 11;

    if (!empty($_SESSION["departamento"]))
        $porcentaje = $porcentaje + 11;

    if (!empty($_SESSION["cargo"]))
        $porcentaje = $porcentaje + 11;

    if (($_SESSION["sector"]) != 0)
        $porcentaje = $porcentaje + 11;

    if (!empty($_SESSION["web"]))
        $porcentaje = $porcentaje + 11;

    if ($porcentaje == 99)
        $porcentaje = 100;

    if ($porcentaje >= 0 && $porcentaje < 15)
        $porcentaje = 0;
    if ($porcentaje >= 15 && $porcentaje < 30)
        $porcentaje = 15;
    if ($porcentaje >= 30 && $porcentaje < 45)
        $porcentaje = 30;
    if ($porcentaje >= 45 && $porcentaje < 60)
        $porcentaje = 45;
    if ($porcentaje >= 60 && $porcentaje < 75)
        $porcentaje = 60;
    if ($porcentaje >= 75 && $porcentaje < 90)
        $porcentaje = 75;
    if ($porcentaje >= 90 && $porcentaje < 100)
        $porcentaje = 90;
    if ($porcentaje == 100)
        $porcentaje = 100;

    $imagenPorcentaje = "img/profile_" . $porcentaje . ".png";

    if (empty($imagenPerfil)) {
        $random = rand(0, 26);
        $imagenPerfil = "img/imagen_perfil_pred_" . $random . ".jpg";
    } else
    $imagenPerfil = "https://www.impackta.com/myImpackta/img/imagenPerfil/" . $imagenPerfil . "?ver=" . rand();

    if (!empty($_SESSION["sector"])) {
        $consulta = "SELECT nombre FROM clientessectores WHERE idSector='" . $_SESSION['sector'] . "'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result))
            $nombreSector = $pos[0];
    } else
    $nombreSector = "";

    $consulta = "SELECT fechaConexion FROM clientesusuariosconexion WHERE idUsuario='" . $_SESSION['idUsuario'] . "' ORDER BY fechaConexion DESC LIMIT 2";
    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result)) {
        $dia = substr($pos[0], 8, 2);
        $mes = substr($pos[0], 5, 2);
        $ano = substr($pos[0], 0, 4);
        $hora = substr($pos[0], 11, 5);

        $fechaConexion = $dia . "-" . $mes . "-" . $ano . " " . $hora;
    }
    ?>
    <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <!--mapbox-->
        <script src='https://api.tiles.mapbox.com/mapbox-gl-js/v0.49.0/mapbox-gl.js'></script>
        <script src='https://api.mapbox.com/mapbox.js/v3.0.1/mapbox.js'></script>
        <link href='https://api.tiles.mapbox.com/mapbox-gl-js/v0.49.0/mapbox-gl.css' rel='stylesheet' />
        <!--mapbox-->
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Perfil</title>
        <style>
            .marker {
                background-image: url('mapa.png');
                background-size: cover;
                width: 20px;
                height: 25px;
                cursor: pointer;
            }

            .marker_ENREPARTO {
                background-image: url('mapa_ENREPARTO.png');
                background-size: cover;
                width: 20px;
                height: 25px;
                cursor: pointer;
            }

            .marker_ENTREGADO {
                background-image: url('mapa_ENTREGADO.png');
                background-size: cover;
                width: 20px;
                height: 25px;
                cursor: pointer;
            }

            .marker_REALIZADA {
                background-image: url('mapa_REALIZADA.png');
                background-size: cover;
                width: 20px;
                height: 25px;
                cursor: pointer;
            }
            .contenido{
                padding-top: 500px;
            }

            #cabecera_avatar{
                float:left;
                margin-top:285px;
                position:absolute;
                margin-left:calc(50% - 580px);
                background-image:url(<?php echo $imagenPorcentaje ?>);
                width: 170px;
                height: 170px;
            }
            #cabecera_nombre_apellidos{
                float:left;
                width:1000px;
                margin-top: 310px;
                position:absolute;
                margin-left:calc(50% - 230px);
            }

            #cabecera_cargo_departamento{
                float:left;
                font-size:22px;
                color:#FFF;
                width:1000px;
                margin-top:345px;
                position:absolute;
                margin-left:calc(50% - 230px);
            }

            #cabecera_codigo_boton{
                float:left;
                width:300px;
                margin-top:390px;
                position:absolute;
                margin-left:calc(50% - 230px);
            }

            #informacion_oculta{
                margin-top:150px;
                float:left;
                width:100%;
                position:absolute;
                color:#FFF;
            }
            #informacion_oculta_datos{
                width: 1151px;
                margin-left: calc(50% - 575px);
            }
            #informacion_oculta_fiscales_oculto{
                width: 1151px;
                margin-left: calc(50% - 575px);
            }
            #informacion_oculta_fiscales_visible{
                width: 1151px;
                margin-left: calc(50% - 575px);
            }

            #informacion_oculta_codigo_cliente{
                margin-left:308px;
            }

            #fotoPerfil {
                height: 140px;
                width: 140px;
                background-repeat: no-repeat;
                background-position: 50%;
                border-radius: 50%;
                background-size: <?php echo $redimensiona ?>% auto;
            }

            #fotoPerfiles {
                height: 25px;
                width: 25px;
                background-repeat: no-repeat;
                background-position: 50%;
                border-radius: 50%;
                float:left;
                margin-right:-12px;
                border:solid;
                border-width:2px;
                border-color:#FFF;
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

            #infoPlus{
                margin-left:110px;
            }
            #div_chart_actividad_mes{
                width:100%
            }
            #legend{
                width:100%;
            }

            #info_boton_ver_mas{
                display:none;
            }

            #mensaje_completa_tu_perfil{
                float:left;
                width:200px;
                height:150px;
                margin-top:130px;
                position:absolute;
                margin-left:calc(50% - 600px);
                color:#FFF;
                display:none;
            }

            #info_oculta_ultima_conexion{
                float:left;
                position:absolute;
                margin-top:-45px;
                color:#FFF;
                width:240px;
                margin-left:195px;
                z-index:1;
                display:none;
            }
            #actividad_envios_2{
                margin-right: 40px;
            }
            #actividad_recogidas_2{
                margin-right: 40px;
            }

            @media screen and (max-width: 1919px){
                #actividad_envios_2{
                    margin-right: 40px;
                }
                #actividad_recogidas_2{
                    margin-right: 40px;
                }

                #cabecera_avatar{
                    margin-left:calc(50% - 720px);
                }

                #cabecera_nombre_apellidos{
                    margin-left:calc(50% - 370px);
                    width:700px;
                }

                #cabecera_cargo_departamento{
                    margin-left:calc(50% - 370px);
                    width:700px;
                }

                #cabecera_codigo_boton{
                    margin-left:calc(50% - 370px);
                }
                #mensaje_completa_tu_perfil{
                    margin-left:calc(50% - 740px);
                }
            }
            @media screen and (max-width: 1615px){
                #actividad_envios_2{
                    margin-right: 0px;
                }
                #actividad_recogidas_2{
                    margin-right: 0px;
                }
                #cabecera_avatar{
                    margin-left:calc(50% - 500px);
                }
                #cabecera_nombre_apellidos{
                    margin-left:calc(50% - 270px);
                    width:480px;
                }

                #cabecera_cargo_departamento{
                    margin-left:calc(50% - 270px);
                    width:480px;
                }

                #cabecera_codigo_boton{
                    margin-left:calc(50% - 40px);
                }
                #div_datos_cliente{
                    display:none;
                }
                #div_entregas_hoy{
                    width:1151px;
                }

                #div_actividad_envios{
                    width:754px;
                }
                #div_actividad_recogidas{
                    width:754px;
                }

                #info_codigo_cliente{
                    display:none;
                }

                #info_boton_ver_mas{
                    display:block;
                }
                #mensaje_completa_tu_perfil{
                    margin-left:calc(50% - 519px);
                }
            }

            @media screen and (max-width: 1210px){
                #actividad_envios_2{
                    margin-right: 0px;
                }
                #actividad_recogidas_2{
                    margin-right: 0px;
                }
                #cabecera_avatar{
                    margin-left:calc(50% - 300px);
                }
                #cabecera_nombre_apellidos{
                    margin-left:calc(50% - 100px);
                }

                #cabecera_cargo_departamento{
                    margin-left:calc(50% - 100px);
                }

                #cabecera_codigo_boton{
                    margin-left:calc(50% - 30px);
                }
                #informacion_oculta_datos{
                    width: 754px;
                    margin-left: calc(50% - 377px);
                }

                #informacion_oculta_fiscales_oculto{
                    width: 754px;
                    margin-left: calc(50% - 377px);
                }
                #informacion_oculta_fiscales_visible{
                    width: 754px;
                    margin-left: calc(50% - 377px);
                }

                #div_actividad_mes{
                    width:754px;
                }
                #div_chart_actividad_mes{
                    width:50%;
                }
                #infoPlus{
                    margin-left:120px;
                }
                #legend{
                    width:340px;
                }
                #div_entregas_hoy{
                    width:754px;
                }
                #div_actividad_envios{
                    width:754px;
                }
                #div_actividad_recogidas{
                    width:754px;
                }
                #info_codigo_cliente{
                    display:none;
                }

                #informacion_oculta_codigo_cliente{
                    margin-left:280px;
                }
                #mensaje_completa_tu_perfil{
                    margin-left:calc(50% - 320px);
                }
                #info_oculta_ultima_conexion{
                    margin-left:167px;
                }
            }
        </style>
        <script>
            
            function supportsWebGl() {
                var support = true;
                try {
                    var $canvas = $('<canvas />');
                    $('body').append($canvas);
                    var canvas = $canvas[0];
                    if (canvas.addEventListener) {
                        canvas.addEventListener("webglcontextcreationerror", function(event) {
                            console.log('webglcontextcreationerror');
                            support = false;
                        }, false);
                    }
                    var context = create3DContext(canvas);
                    if (!context) {
                        console.log('No webgl context');
                        if (!window.WebGLRenderingContext) {
                            console.log('No WebGLRenderingContext');
                        }
                        support = false;
                    }
                }
                catch (e) {
                    console.log(e);
                } finally {
                    $canvas.remove();
                }
                return support;
            }

            function create3DContext(canvas) {
                var names = ["webgl", "experimental-webgl", "webkit-3d", "moz-webgl"];
                var context = null;
                for (var ii = 0; ii < names.length; ++ii) {
                    try {
                        context = canvas.getContext(names[ii]);
                    } catch (e) {}
                    if (context) {
                        break;
                    }
                }
                return context;
            }

            var mapaOk = supportsWebGl();
            $(document).ready(function () {
        /*$(document).click(function (e) {
         if (document.getElementById('ayuda_entregas_hoy').style.display == "none") {
         } else {
         if (e.target.id != 'ayuda_entregas_hoy_i' && e.target.id != 'ayuda_entregas_hoy_cuadrado')
         $('#ayuda_entregas_hoy').fadeToggle();
         }
         
         if (document.getElementById('ayuda_actividad_envios').style.display == "none") {
         } else {
         if (e.target.id != 'ayuda_actividad_envios_i' && e.target.id != 'ayuda_actividad_envios_cuadrado')
         $('#ayuda_actividad_envios').fadeToggle();
         }
         if (document.getElementById('ayuda_actividad_recogidas').style.display == "none") {
         } else {
         if (e.target.id != 'ayuda_actividad_recogidas_i' && e.target.id != 'ayuda_actividad_recogidas_cuadrado')
         $('#ayuda_actividad_recogidas').fadeToggle();
         }
         
         if (document.getElementById('ayuda_actividad_reciente').style.display == "none") {
         } else {
         if (e.target.id != 'ayuda_actividad_reciente_i' && e.target.id != 'ayuda_actividad_reciente_cuadrado')
         $('#ayuda_actividad_reciente').fadeToggle();
         }
         
         if (document.getElementById('ayuda_actividad_mes').style.display == "none") {
         } else {
         if (e.target.id != 'ayuda_actividad_mes_i' && e.target.id != 'ayuda_actividad_mes_cuadrado')
         $('#ayuda_actividad_mes').fadeToggle();
         }
     });*/

     $(window).resize(function () {
        if (document.getElementById('div_actividad_mes').offsetWidth == 357 && document.getElementById('informacion_oculta').style.marginTop == "384px") {
            $("#informacion_oculta").animate({
                marginTop: "150px"
            }, 0);
            $(".contenido").animate({
                paddingTop: "500px"
            }, 0);
            $('#info_boton_ver_mas').fadeIn(0);
            $('#menu_perfil_usuarios').fadeIn(0);
            setTimeout(function () {
                document.getElementById('info_boton_ver_mas').style.display = "";
            }, 0);
            document.getElementById('informacion_oculta_fiscales_oculto').style.display = "none";
            document.getElementById('informacion_oculta_fiscales_visible').style.display = "block";
        }
    });
 });

    /**************************************************************
     *							ACTIVIDAD RECIENTE
     ***************************************************************/
     function cargar_actividad_reciente() {
         var parametros = {"idUsuario": "<?php echo $_SESSION["idUsuario"]; ?>"}
         $.ajax({
             data: parametros,
             url: 'cargar_actividad_reciente.php',
             type: 'post',
             timeout: 8000,
             success: function (response) {
                 $("#mostrar_actividad_reciente").html(response);
             },
             error: function () {
                 $("#mostrar_actividad_reciente").html("");
             },
             complete: function () {
                 comprobarQuitoCarga();
             }
         });
     }

    /**************************************************************
     *							ACTIVIDAD ENVIOS
     ***************************************************************/
     function cargar_actividad_envios() {
         $("#cargando").show();
         $.ajax({
             url: 'cargar_actividad_envios.php',
             timeout: 8000,
             success: function (response) {
                 $("#mostrar_actividad_envios").html(response);
             },
             error: function () {
                 $("#mostrar_actividad_envios").html("<div style='padding:10px;'>No se pudo cargar la actividad de envios.</div>");
             },
             complete: function () {
                 comprobarQuitoCarga();
             }
         });
     }

    /**************************************************************
     *							ACTIVIDAD RECOGIDAS
     ***************************************************************/
     function cargar_actividad_recogidas() {
         $.ajax({
             url: 'cargar_actividad_recogidas.php',
             timeout: 8000,
             success: function (response) {
                 $("#mostrar_actividad_recogidas").html(response);
             },
             error: function () {
                 $("#mostrar_actividad_recogidas").html("<div style='padding:10px;'>No se pudo cargar la actividad de recogidas.</div>");
             },
             complete: function () {
                 comprobarQuitoCarga();
             }
         });
     }

     var numQ = 0;
     function comprobarQuitoCarga() {
         numQ++;
         if (numQ == 3) {
             $("#cargando").hide();
         }
     }

    /**************************************************************
     *							ENTREGAS HOY
     ***************************************************************/
     function cargar_entregas_hoy() {
         $.ajax({
             url: 'cargar_entregas_hoy.php',
             timeout: 8000,
             success: function (response) {
                 console.log(response);
                 if (response.length == 0) {
                    var dir = {lat: 40, lng: -3};
                    //nuevo mapas FCO
                    mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
                    var map = new mapboxgl.Map({
                        container: 'mapa_entregas_hoy',
                        //style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                        style: 'mapbox://styles/srsole/ck71qsjsr05b51isb9x0cdbfc',
                        center: [-3, 40],
                        zoom: 3,
                        minZoom: 3,
                        interactive: true
                    });
                } else {
                    mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
                    var map = new mapboxgl.Map({
                        container: 'mapa_entregas_hoy',
                        style: 'mapbox://styles/srsole/ck71qsjsr05b51isb9x0cdbfc',
                        zoom: 3,
                        minZoom: 3,
                        center: [-3, 40],
                        interactive: true
                    });
                    for (i = 0; i < response.length; i++) {
                        var longitud = parseFloat(response[i][3]);
                        var latitud = parseFloat(response[i][2]);
                        // create the popup
                        var tipoo;
                        if (response[i][6] == "E") {
                            tipoo = "Envio";
                        } else {
                            tipoo = "Recogida";
                        }
                        var popup = new mapboxgl.Popup({offset: 25})
                        .setHTML("<div style='width:230px;font-family:negrita; margin-bottom:3px; font-size:14px;'><div style='width: 50%; float:left;'>" + tipoo + "</div><div style='float: right; border: 2px solid " + response[i][8] + "; color: " + response[i][8] + "'>" + response[i][7] + "</div><br/><br/>" + response[i][5] + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;' onclick='abrir_editar_albaran(" + response[i][0] + response[i][1] + ")'>Alb. " + response[i][0] + response[i][1] + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'>" + response[i][4] + "h</div>");
                        var geojson = {
                            type: 'FeatureCollection',
                            features: [{
                                type: 'Feature',
                                geometry: {
                                    type: 'Point',
                                    coordinates: [longitud, latitud]
                                },
                                properties: {
                                    title: 'Origen',
                                    description: 'Origen del envio'
                                }
                            }]
                        };
                        //nuevo mapas FCO
                        // add markers to map
                        geojson.features.forEach(function (marker) {
                            // create a HTML element for each feature
                            var el = document.createElement('div');
                            if (response[i][9] == "2" || response[i][9] == "R3") {
                                el.className = 'marker_ENREPARTO';
                            } else if (response[i][9] == "3") {
                                el.className = 'marker_ENTREGADO';
                            } else if (response[i][9] == "R4") {
                                el.className = 'marker_REALIZADA';
                            }
                            // make a marker for each feature and add to the map
                            new mapboxgl.Marker(el)
                            .setLngLat(marker.geometry.coordinates)
                            .setPopup(popup)
                            .addTo(map);
                        });
                    }
                }
                map.on('load', function () {
                    // Insert the layer beneath any symbol layer.
                    var layers = map.getStyle().layers;

                    var labelLayerId;
                    for (var i = 0; i < layers.length; i++) {
                        if (layers[i].type === 'symbol' && layers[i].layout['text-field']) {
                            labelLayerId = layers[i].id;
                            break;
                        }
                    }

                    map.addLayer(
                    {
                        'id': '3d-buildings',
                        'source': 'composite',
                        'source-layer': 'building',
                        'filter': ['==', 'extrude', 'true'],
                        'type': 'fill-extrusion',
                        'minzoom': 15,
                        'paint': {
                            'fill-extrusion-color': '#aaa',
                                    // use an 'interpolate' expression to add a smooth transition effect to the
                                    // buildings as the user zooms in
                                    'fill-extrusion-height': [
                                    'interpolate',
                                    ['linear'],
                                    ['zoom'],
                                    15,
                                    0,
                                    15.05,
                                    ['get', 'height']
                                    ],
                                    'fill-extrusion-base': [
                                    'interpolate',
                                    ['linear'],
                                    ['zoom'],
                                    15,
                                    0,
                                    15.05,
                                    ['get', 'min_height']
                                    ],
                                    'fill-extrusion-opacity': 0.6
                                }
                            },
                            labelLayerId
                            );
                    $(".mapboxgl-ctrl-logo").css("opacity", "0");
                    
                 
                     comprobarQuitoCarga();
                     
                 });
             },
             error: function () {
                 $("#mapa_entregas_hoy").html("<strong>No se pudo cargar el mapa.</strong>");
                 comprobarQuitoCarga();
             }, dataType: "json"
         });
     }



    /**************************************************************
     
     
     
     *				MOSTRAR MENU ADMNISTRADOR
     
     
     
     ***************************************************************/
     function mover_menu_administrador() {
        if (document.getElementById('menu_perfil_administrador').style.width == "40px") {
            $("#menu_perfil_administrador").animate({
                width: "250px"
            }, 500);
        } else {
            $("#menu_perfil_administrador").animate({
                width: "40px"
            }, 500);
        }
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
                    text: "Debe indicar un email y una contraseña para el nuevo usuario"
                });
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



    /**************************************************************
     
     
     
     *				MOSTRAR MENU USUARIOS
     
     
     
     ***************************************************************/
     function mover_menu_usuarios() {
        if (document.getElementById('menu_perfil_usuarios').style.width == "100px") {
            $.ajax({
                url: 'cargar_listado_usuarios.php',
                success: function (response) {
                    $("#mostrar_listado_usuarios").html(response);
//                        $("#menu_perfil_usuarios_boton").fadeOut(200);
$('#menu_perfil_usuarios').delay(200);
$("#menu_perfil_usuarios").animate({
    width: "400px"
}, 500);
}
});
        } else {
            $("#menu_perfil_usuarios").animate({
                width: "100px"
            }, 500);
//                $('#menu_perfil_usuarios_boton').delay(200);
//                $("#menu_perfil_usuarios_boton").fadeIn(200);
}
}


    /**************************************************************
     
     
     
     *				MENU DATOS CLIENTE OCULTO
     
     
     
     ***************************************************************/

     function mostrar_informacion_oculta() {
        $('#info_boton_ver_mas').fadeOut(200);
        $('#menu_perfil_usuarios').fadeOut(200);
        $("#informacion_oculta").animate({
            marginTop: "384px"
        }, 500);

        $(".contenido").animate({
            paddingTop: "684px"
        }, 500);
    }

    function ocultar_informacion_oculta() {
        document.getElementById('informacion_oculta_fiscales_oculto').style.display = "none";
        document.getElementById('informacion_oculta_fiscales_visible').style.display = "block";
        $("#informacion_oculta").animate({
            marginTop: "150px"
        }, 500);
        $(".contenido").animate({
            paddingTop: "500px"
        }, 500);
        $('#info_boton_ver_mas').delay(500);
        $('#info_boton_ver_mas').fadeIn(200);
        $('#menu_perfil_usuarios').delay(500);
        $('#menu_perfil_usuarios').fadeIn(200);
        setTimeout(function () {
            document.getElementById('info_boton_ver_mas').style.display = "";
        }, 500);
    }

    function informacion_oculta_mostrar_fiscales() {
        document.getElementById('informacion_oculta_fiscales_visible').style.display = "none";
        document.getElementById('informacion_oculta_fiscales_oculto').style.display = "block";
        $(".contenido").animate({
            paddingTop: "784px"
        }, 500);
    }

    function informacion_oculta_ocultar_fiscales() {
        document.getElementById('informacion_oculta_fiscales_oculto').style.display = "none";
        document.getElementById('informacion_oculta_fiscales_visible').style.display = "block";
        $(".contenido").animate({
            paddingTop: "684px"
        }, 500);
    }


    /**************************************************************
     
     
     
     *						CAMBIAR AVATAR
     
     
     
     ***************************************************************/
     function archivo_imagen_avatar(evt) {
        var files = evt.target.files;
        if (files.length == 1) {
            //Solo admitimos imágenes.
            if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg')) {
                if (files[0].size > 2000000) {
                    Swal.fire({
                        text: "La imagen debe de ocupar menos de 2Mb"});
                    document.getElementById('imagen_avatar').value = "";
                } else {
                    var formData = new FormData(document.getElementById("formulario_avatar"));
                    $.ajax({
                        url: "editar_avatar.php",
                        type: "post",
                        dataType: "html",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            if (response[0] == true) {
                                document.location.href = document.location.href;
                            } else {
                                Swal.fire({
                                    text: "No se ha podido subir la imagen seleccionada"});
                            }
                        }, dataType: "json"
                    });
                }
            } else {
                document.getElementById('imagen_avatar').value = "";
                Swal.fire({
                    text: "Solo puede seleccionar imágenes .png y .jpg"});
            }
        } else {
            document.getElementById('imagen_avatar').value = "";
        }
    }

    /**************************************************************
     
     
     
     *						CAMBIAR AVATAR
     
     
     
     ***************************************************************/
     function archivo_imagen_cabecera(evt) {
        var files = evt.target.files;
        if (files.length == 1) {
            //Solo admitimos imágenes.
            if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg')) {
                if (files[0].size > 2000000) {
                    Swal.fire({
                        text: "La imagen debe de ocupar menos de 2Mb"});
                    document.getElementById('imagen_cabecera').value = "";
                } else {
                    var formData = new FormData(document.getElementById("formulario_cabecera"));
                    $.ajax({
                        url: "editar_cabecera.php",
                        type: "post",
                        dataType: "html",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            if (response[0] == true) {
                                document.location.href = document.location.href;
                            } else {
                                Swal.fire({
                                    text: "No se ha podido subir la imagen seleccionada"});
                            }
                        }, dataType: "json"
                    });
                }
            } else {
                document.getElementById('imagen_cabecera').value = "";
                Swal.fire({
                    text: "Solo puede seleccionar imágenes .png y .jpg"});
            }
        } else {
            document.getElementById('imagen_cabecera').value = "";
        }
    }


    function desactivar_banner() {
        
        $('#ventana_banner').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);
                
                
                /*
        
        
        $.ajax({
            url: 'desactivar_banner.php',
            success: function (response) {
                $('#ventana_banner').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);
            }
        });
        */
    }


    /**************************************************************
     
     
     
     *							VER ALBARAN
     
     
     
     ***************************************************************/
     function abrir_editar_albaran(albaran) {
        $('#menu_individual_albaran').fadeOut();
        $('#sombra').fadeIn(100);
        $("html, body").animate({scrollTop: 0}, 600);
        var parametros = {"albaran": albaran};
        $.ajax({
            data: parametros,
            url: 'comprobar_albaran.php',
            type: 'post',
            success: function (response) {
                var parametros = {"remitente": response[10], "cpOrigen": response[11], "poblacionOrigen": response[12], "direccionOrigen": response[13], "destinatario": response[8], "cpDestino": response[2], "poblacionDestino": response[14], "direccionDestino": response[15]};
                //nuevo mapa FCO                    
                var cporigen = response[11];
                var poblacionOrigen = response[12];
                var direccionOrigen = response[13];
                var cpdestino = response[2];
                var poblacionDestino = response[14];
                var direccionDestino = response[15];
                $.ajax({
                    data: parametros,
                    url: 'cargar_coordenadas.php',
                    type: 'post',
                    success: function (response) {
                        var coordenadas = response;
                        var parametros = {"albaran": albaran};
                        $.ajax({
                            data: parametros,
                            url: 'cargar_albaran_ver.php',
                            type: 'post',
                            success: function (response) {
                                $("#datos_ver_albaran").html(response);
                                $('body').animate({scrollTop: 0}, 300);
                                $('#ventana_ver_albaran').delay(100);
                                $('#ventana_ver_albaran').fadeIn(300);
                                setTimeout(function () {
                                    if (coordenadas[0][0] == true) {
                                        var latitud = parseFloat(coordenadas[0][1]);
                                        var longitud = parseFloat(coordenadas[0][2]);
                                        var dir = {lat: latitud, lng: longitud};
                                        //nuevo mapas FCO
                                        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
                                        var map = new mapboxgl.Map({
                                            container: 'mapa_origen_ver',
                                            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                            center: [longitud, latitud],
                                            zoom: 17,
                                            interactive: true
                                        });
                                        // create the popup
//                                                    var popup = new mapboxgl.Popup({offset: 25})
//                                                            .setText('<div style="font-family:\'negrita\', \'negritaIE\'">' + response[i][0] + '</div><div>' + response[i][1] + ' | ' + response[i][2] + 'h</div>');
var geojson = {
    type: 'FeatureCollection',
    features: [{
        type: 'Feature',
        geometry: {
            type: 'Point',
            coordinates: [longitud, latitud]
        },
        properties: {
            title: 'Origen',
            description: 'Origen del envio'
        }
    }]
};
//                                        var map = new google.maps.Map(document.getElementById('mapa_origen_ver'), {
//                                            zoom: 17,
//                                            center: dir
//                                        });
if (coordenadas[0][3] == "ROOFTOP" || coordenadas[0][3] == "RANGE_INTERPOLATED") {
    document.getElementById('mapa_origen_ver').style.height = "190px";
    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
                                            //nuevo mapas FCO
                                            // add markers to map
                                            geojson.features.forEach(function (marker) {
                                                // create a HTML element for each feature
                                                var el = document.createElement('div');
                                                el.className = 'marker';
                                                // make a marker for each feature and add to the map
                                                new mapboxgl.Marker(el)
                                                .setLngLat(marker.geometry.coordinates)
                                                .addTo(map);
                                            });
                                            //fin nuevo mapas FCO
//                                            var marker = new google.maps.Marker({
//                                                map: map,
//                                                icon: 'https://impackta.com/areaCliente/img/mapa_marcador.png',
//                                                position: dir
//                                            });
} else {
    document.getElementById('mapa_origen_ver').style.height = "145px";
    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "block";
}
} else {
                                        //nuevo mapa FCO
                                        //segundo intento de coordenadas origen
                                        var actualizarCoordenada = coordenadas[0][1];
                                        direccionOrigen = direccionOrigen.replace(/[\/]+/g, "-");
                                        $.ajax({
                                            url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cporigen + ',' + poblacionOrigen + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
                                            success: function (response) {
                                                var coordenadas2 = response;
                                                //recorro el array
                                                var exit = false;
                                                var fallo = false;
                                                if (coordenadas2.features.length == 0) {
                                                    fallo = true;
                                                    exit = true;
                                                }
                                                var j = 0;
                                                while (!exit) {
                                                    //si la precision es mayor al 70% ya me vale
                                                    if (parseFloat(coordenadas2.features[j].relevance) > 0.7) {
                                                        //cojo los valores de longitud y latitud
                                                        latitud = coordenadas2.features[j].geometry.coordinates[1];
                                                        longitud = coordenadas2.features[j].geometry.coordinates[0];
                                                        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
                                                        var map = new mapboxgl.Map({
                                                            container: 'mapa_origen_ver',
                                                            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                                            center: [longitud, latitud],
                                                            zoom: 17,
                                                            interactive: true
                                                        });
                                                        var geojson = {
                                                            type: 'FeatureCollection',
                                                            features: [{
                                                                type: 'Feature',
                                                                geometry: {
                                                                    type: 'Point',
                                                                    coordinates: [longitud, latitud]
                                                                },
                                                                properties: {
                                                                    title: 'Origen',
                                                                    description: 'Origen del envio'
                                                                }
                                                            }]
                                                        };
                                                        // add markers to map
                                                        geojson.features.forEach(function (marker) {
                                                            // create a HTML element for each feature
                                                            var el = document.createElement('div');
                                                            el.className = 'marker';
                                                            // make a marker for each feature and add to the map
                                                            new mapboxgl.Marker(el)
                                                            .setLngLat(marker.geometry.coordinates)
                                                            .addTo(map);
                                                        });
                                                        exit = true;
                                                        if(parseInt(coordenadas2.features[j].relevance) == 1 && actualizarCoordenada == true){
                                                            guardarCoordenadas(direccionOrigen, cporigen, poblacionOrigen, longitud, latitud);
                                                        }
                                                    } else {
                                                        if (j >= coordenadas2.features.length - 1) {
                                                            fallo = true;
                                                            exit = true;
                                                        } else {
                                                            j++;
                                                        }
                                                    }
                                                    //si no se encontro ninguna loaclizacion valida.
                                                    if (fallo) {
                                                        document.getElementById('mapa_origen_ver').style.height = "190px";
                                                        document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
                                                        var html = "";
                                                        html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                                        html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                                        document.getElementById('mapa_origen_ver').innerHTML = html;
                                                    }
                                                }
                                                if (fallo) {
                                                    document.getElementById('mapa_origen_ver').style.height = "190px";
                                                    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
                                                    var html = "";
                                                    html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                                    html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                                    document.getElementById('mapa_origen_ver').innerHTML = html;
                                                }
                                            }, dataType: "json"
                                        });
//                                        document.getElementById('mapa_origen_ver').style.height = "190px";
//                                        document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
//                                        var html = "";
//                                        html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                        html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                        document.getElementById('mapa_origen_ver').innerHTML = html;
}
if (coordenadas[1][0] == true) {
    var latitud = parseFloat(coordenadas[1][1]);
    var longitud = parseFloat(coordenadas[1][2]);
    var dir = {lat: latitud, lng: longitud};
                                        //nuevo mapas FCO
                                        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
                                        var map = new mapboxgl.Map({
                                            container: 'mapa_destino_ver',
                                            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                            center: [longitud, latitud],
                                            zoom: 17,
                                            interactive: true
                                        });
                                        // create the popup
//                                                    var popup = new mapboxgl.Popup({offset: 25})
//                                                            .setText('<div style="font-family:\'negrita\', \'negritaIE\'">' + response[i][0] + '</div><div>' + response[i][1] + ' | ' + response[i][2] + 'h</div>');
var geojson = {
    type: 'FeatureCollection',
    features: [{
        type: 'Feature',
        geometry: {
            type: 'Point',
            coordinates: [longitud, latitud]
        },
        properties: {
            title: 'Origen',
            description: 'Origen del envio'
        }
    }]
};
//                                        var map = new google.maps.Map(document.getElementById('mapa_destino_ver'), {
//                                            zoom: 17,
//                                            center: dir
//                                        });
if (coordenadas[1][3] == "ROOFTOP" || coordenadas[1][3] == "RANGE_INTERPOLATED") {
    document.getElementById('mapa_destino_ver').style.height = "190px";
    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
                                            //nuevo mapas FCO
                                            // add markers to map
                                            geojson.features.forEach(function (marker) {
                                                // create a HTML element for each feature
                                                var el = document.createElement('div');
                                                el.className = 'marker';
                                                // make a marker for each feature and add to the map
                                                new mapboxgl.Marker(el)
                                                .setLngLat(marker.geometry.coordinates)
                                                .addTo(map);
                                            });
                                            //fin nuevo mapas FCO
//                                            var marker = new google.maps.Marker({
//                                                map: map,
//                                                icon: 'https://impackta.com/areaCliente/img/mapa_marcador.png',
//                                                position: dir
//                                            });
} else {
    document.getElementById('mapa_destino_ver').style.height = "145px";
    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "block";
}
} else {
                                        //nuevo mapa FCO
                                        //segundo intento de coordenadas destino
                                        var actualizarCoordenada = coordenadas[1][1];
                                        direccionDestino = direccionDestino.replace(/[\/]+/g, "-");
                                        var url = 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionDestino + ',' + cpdestino + ',' + poblacionDestino + ',España.json?access_token=MAPBOX_ACCESS_TOKEN';
                                        $.ajax({
                                            url: url,
                                            success: function (response) {
                                                var coordenadas2 = response;
                                                //recorro el array
                                                var exit = false;
                                                var fallo = false;
                                                if (coordenadas2.features.length == 0) {
                                                    fallo = true;
                                                    exit = true;
                                                }
                                                var j = 0;
                                                while (!exit) {
                                                    //si la precision es mayor al 70% ya me vale
                                                    if (parseFloat(coordenadas2.features[j].relevance) > 0.7) {
                                                        //cojo los valores de longitud y latitud
                                                        latitud = coordenadas2.features[j].geometry.coordinates[1];
                                                        longitud = coordenadas2.features[j].geometry.coordinates[0];
                                                        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
                                                        var map = new mapboxgl.Map({
                                                            container: 'mapa_destino_ver',
                                                            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                                            center: [longitud, latitud],
                                                            zoom: 17,
                                                            interactive: true
                                                        });
                                                        var geojson = {
                                                            type: 'FeatureCollection',
                                                            features: [{
                                                                type: 'Feature',
                                                                geometry: {
                                                                    type: 'Point',
                                                                    coordinates: [longitud, latitud]
                                                                },
                                                                properties: {
                                                                    title: 'Origen',
                                                                    description: 'Origen del envio'
                                                                }
                                                            }]
                                                        };
                                                        // add markers to map
                                                        geojson.features.forEach(function (marker) {
                                                            // create a HTML element for each feature
                                                            var el = document.createElement('div');
                                                            el.className = 'marker';
                                                            // make a marker for each feature and add to the map
                                                            new mapboxgl.Marker(el)
                                                            .setLngLat(marker.geometry.coordinates)
                                                            .addTo(map);
                                                        });
                                                        exit = true;
                                                        if(parseInt(coordenadas2.features[j].relevance) == 1 && actualizarCoordenada == true){
                                                            guardarCoordenadas(direccionDestino, cpdestino, poblacionDestino, longitud, latitud);
                                                        }
                                                    } else {
                                                        if (j >= coordenadas2.features.length - 1) {
                                                            fallo = true;
                                                            exit = true;
                                                        } else {
                                                            j++;
                                                        }
                                                    }
                                                    //si no se encontro ninguna loaclizacion valida.
                                                    if (fallo) {
                                                        document.getElementById('mapa_destino_ver').style.height = "190px";
                                                        document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
                                                        var html = "";
                                                        html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                                        html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                                        document.getElementById('mapa_destino_ver').innerHTML = html;
                                                    }
                                                }
                                            }, dataType: "json"
                                        });
//                                        document.getElementById('mapa_destino_ver').style.height = "190px";
//                                        document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                        var html = "";
//                                        html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                        html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                        document.getElementById('mapa_destino_ver').innerHTML = html;
}
}, 100);
}
});
}, dataType: "json"
});
}, dataType: "json"
});
}

    /**************************************************************
     *							VER RECOGIDA
     ***************************************************************/

     function abrir_ver_recogida(recogida) {
        $('#sombra').fadeIn(100);
        var direccionOrigen;
        var direccionDestino;
        var cporigen;
        var cpdestino;
        var poblacionDestino;
        var poblacionOrigen;
        $('#sombra').fadeIn(100);
        var parametros = {"recogida": recogida};
        $.ajax({
            data: parametros,
            url: 'comprobar_recogida.php',
            type: 'post',
            success: function (response) {
                direccionOrigen = response[8];
                direccionDestino = response[11];
                cporigen = response[6];
                cpDestino = response[9];
                poblacionOrigen = response[7];
                poblacionDestino = response[10];

                var parametros = {"remitente": response[5], "cpOrigen": response[6], "poblacionOrigen": response[7], "direccionOrigen": response[8], "destinatario": response[2], "cpDestino": response[9], "poblacionDestino": response[10], "direccionDestino": response[11]};
                $.ajax({
                    data: parametros,
                    url: 'cargar_coordenadas.php',
                    type: 'post',
                    success: function (response) {
                        var coordenadas = response;
                        var parametros = {"recogida": recogida};
                        $.ajax({
                            data: parametros,
                            url: 'cargar_recogida_ver.php',
                            type: 'post',
                            success: function (response) {
                                $("#datos_ver_recogida").html(response);
                                $('body').animate({scrollTop: 0}, 300);
                                $('#ventana_ver_recogida').delay(100);
                                $('#ventana_ver_recogida').fadeIn(300);
                                setTimeout(function () {
                                    if (coordenadas[0][0] == true) {
                                        var latitud = parseFloat(coordenadas[0][1]);
                                        var longitud = parseFloat(coordenadas[0][2]);
                                        var dir = {lat: latitud, lng: longitud};
//                                                var map = new google.maps.Map(document.getElementById('mapa_origen_ver'), {
//                                                    zoom: 17,
//                                                    center: dir
//                                                });
mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

var map = new mapboxgl.Map({
    container: 'mapa_origen_ver_r',
    style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
    center: [longitud, latitud],
    zoom: 17,
    interactive: true
});

var geojson = {
    type: 'FeatureCollection',
    features: [{
        type: 'Feature',
        geometry: {
            type: 'Point',
            coordinates: [longitud, latitud]
        },
        properties: {
            title: 'Origen',
            description: 'Origen del envio'
        }
    }]
};

if (coordenadas[0][3] == "ROOFTOP" || coordenadas[0][3] == "RANGE_INTERPOLATED") {
    document.getElementById('mapa_origen_ver').style.height = "190px";
    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
    geojson.features.forEach(function (marker) {
                                                // create a HTML element for each feature
                                                var el = document.createElement('div');
                                                el.className = 'marker';
                                                // make a marker for each feature and add to the map
                                                new mapboxgl.Marker(el)
                                                .setLngLat(marker.geometry.coordinates)
                                                .addTo(map);
                                            });
} else {
    document.getElementById('mapa_origen_ver_r').style.height = "145px";
    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "block";
}
} else {
//                                                document.getElementById('mapa_origen_ver').style.height = "190px";
//                                                document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
//                                                var html = "";
//                                                html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                document.getElementById('mapa_origen_ver').innerHTML = html;

                                        //nuevo mapa FCO
                                        //segundo intento de coordenadas origen
                                        var actualizarCoordenada = coordenadas[0][1];
                                        direccionOrigen = direccionOrigen.replace(/[\/]+/g, "-");
                                        $.ajax({
                                            url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cporigen + ',' + poblacionOrigen + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
                                            success: function (response) {
                                                var coordenadas2 = response;
                                                //recorro el array
                                                var exit = false;
                                                var fallo = false;
                                                if (coordenadas2.features.length == 0) {
                                                    fallo = true;
                                                    exit = true;
                                                }
                                                var j = 0;
                                                while (!exit) {
                                                    //si la precision es mayor al 70% ya me vale
                                                    //parseFloat(coordenadas2.features[j].relevance) > 0.7                                                
                                                    if (1) {
                                                        //cojo los valores de longitud y latitud
                                                        latitud = coordenadas2.features[j].geometry.coordinates[1];
                                                        longitud = coordenadas2.features[j].geometry.coordinates[0];
                                                        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

                                                        var map = new mapboxgl.Map({
                                                            container: 'mapa_origen_ver_r',
                                                            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                                            center: [longitud, latitud],
                                                            zoom: 17,
                                                            interactive: true
                                                        });

                                                        var geojson = {
                                                            type: 'FeatureCollection',
                                                            features: [{
                                                                type: 'Feature',
                                                                geometry: {
                                                                    type: 'Point',
                                                                    coordinates: [longitud, latitud]
                                                                },
                                                                properties: {
                                                                    title: 'Origen',
                                                                    description: 'Origen del envio'
                                                                }
                                                            }]
                                                        };

                                                        // add markers to map
                                                        geojson.features.forEach(function (marker) {

                                                            // create a HTML element for each feature
                                                            var el = document.createElement('div');
                                                            el.className = 'marker';

                                                            // make a marker for each feature and add to the map
                                                            new mapboxgl.Marker(el)
                                                            .setLngLat(marker.geometry.coordinates)
                                                            .addTo(map);
                                                        });
                                                        exit = true;
                                                        if(parseInt(coordenadas2.features[j].relevance) == 1 && actualizarCoordenada == true){
                                                            guardarCoordenadas(direccionOrigen, cporigen, poblacionOrigen, longitud, latitud);
                                                        }
                                                    } else {
                                                        if (j >= coordenadas2.features.length - 1) {
                                                            fallo = true;
                                                            exit = true;
                                                        } else {
                                                            j++;
                                                        }
                                                    }

                                                    //si no se encontro ninguna loaclizacion valida.
//                                                            if (fallo) {
//                                                                document.getElementById('mapa_origen_ver').style.height = "190px";
//                                                                document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
//                                                                var html = "";
//                                                                html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                                html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                                document.getElementById('mapa_origen_ver').innerHTML = html;
//                                                            }
}
//                                                        if (fallo) {
//                                                            document.getElementById('mapa_origen_ver').style.height = "190px";
//                                                            document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
//                                                            var html = "";
//                                                            html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                            html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                            document.getElementById('mapa_origen_ver').innerHTML = html;
//                                                        }
}, dataType: "json"
});
}
if (coordenadas[1][0] == true) {
//                                                var latitud = parseFloat(coordenadas[1][1]);
//                                                var longitud = parseFloat(coordenadas[1][2]);
//                                                var dir = {lat: latitud, lng: longitud};
//                                                var map = new google.maps.Map(document.getElementById('mapa_destino_ver'), {
//                                                    zoom: 17,
//                                                    center: dir
//                                                });
//                                                if (coordenadas[1][3] == "ROOFTOP" || coordenadas[1][3] == "RANGE_INTERPOLATED") {
//                                                    document.getElementById('mapa_destino_ver').style.height = "190px";
//                                                    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                    var marker = new google.maps.Marker({
//                                                        map: map,
//                                                        icon: 'https://impackta.com/areaCliente/img/mapa_marcador.png',
//                                                        position: dir
//                                                    });
//                                                } else {
//                                                    document.getElementById('mapa_destino_ver').style.height = "145px";
//                                                    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "block";
//                                                }
var latitud = parseFloat(coordenadas[1][1]);
var longitud = parseFloat(coordenadas[1][2]);
var dir = {lat: latitud, lng: longitud};

                                        //nuevo mapas FCO
                                        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

                                        var map = new mapboxgl.Map({
                                            container: 'mapa_destino_ver_r',
                                            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                            center: [longitud, latitud],
                                            zoom: 17,
                                            interactive: true
                                        });

                                        // create the popup
//                                                    var popup = new mapboxgl.Popup({offset: 25})
//                                                            .setText('<div style="font-family:\'negrita\', \'negritaIE\'">' + response[i][0] + '</div><div>' + response[i][1] + ' | ' + response[i][2] + 'h</div>');

var geojson = {
    type: 'FeatureCollection',
    features: [{
        type: 'Feature',
        geometry: {
            type: 'Point',
            coordinates: [longitud, latitud]
        },
        properties: {
            title: 'Origen',
            description: 'Origen del envio'
        }
    }]
};

//                                                    var map = new google.maps.Map(document.getElementById('mapa_destino_ver'), {
//                                                        zoom: 17,
//                                                        center: dir
//                                                    });

if (coordenadas[1][3] == "ROOFTOP" || coordenadas[1][3] == "RANGE_INTERPOLATED") {
    document.getElementById('mapa_destino_ver').style.height = "190px";
    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                          //nuevo mapas FCO
                                            // add markers to map
                                            geojson.features.forEach(function (marker) {

                                                // create a HTML element for each feature
                                                var el = document.createElement('div');
                                                el.className = 'marker';

                                                // make a marker for each feature and add to the map
                                                new mapboxgl.Marker(el)
                                                .setLngLat(marker.geometry.coordinates)
                                                .addTo(map);
                                            });
                                            //fin nuevo mapas FCO
//                                                        var marker = new google.maps.Marker({
//                                                            map: map,
//                                                            icon: 'http://impackta.com/areaCliente/img/mapa_marcador.png',
//                                                            position: dir
//                                                        });
} else {
    document.getElementById('mapa_destino_ver').style.height = "145px";
    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "block";
}
} else {
//                                                document.getElementById('mapa_destino_ver').style.height = "190px";
//                                                document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                var html = "";
//                                                html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                document.getElementById('mapa_destino_ver').innerHTML = html;
//nuevo mapa FCO
                                        //segundo intento de coordenadas destino
                                        var actualizarCoordenada = coordenadas[1][1];
                                        direccionDestino = direccionDestino.replace(/[\/]+/g, "-");

                                        $.ajax({
                                            url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionDestino + ',' + cpdestino + ',' + poblacionDestino + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
                                            success: function (response) {
                                                var coordenadas2 = response;
                                                //recorro el array
                                                var exit = false;
                                                var fallo = false;
                                                if (coordenadas2.features.length == 0) {
                                                    fallo = true;
                                                    exit = true;
                                                }
                                                var j = 0;
                                                while (!exit) {
                                                    //si la precision es mayor al 70% ya me vale
                                                    //parseFloat(coordenadas2.features[j].relevance) > 0.7                                                
                                                    if (1) {
                                                        //cojo los valores de longitud y latitud
                                                        latitud = coordenadas2.features[j].geometry.coordinates[1];
                                                        longitud = coordenadas2.features[j].geometry.coordinates[0];
                                                        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

                                                        var map = new mapboxgl.Map({
                                                            container: 'mapa_destino_ver_r',
                                                            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                                            center: [longitud, latitud],
                                                            zoom: 17,
                                                            interactive: true
                                                        });

                                                        var geojson = {
                                                            type: 'FeatureCollection',
                                                            features: [{
                                                                type: 'Feature',
                                                                geometry: {
                                                                    type: 'Point',
                                                                    coordinates: [longitud, latitud]
                                                                },
                                                                properties: {
                                                                    title: 'Origen',
                                                                    description: 'Origen del envio'
                                                                }
                                                            }]
                                                        };

                                                        // add markers to map
                                                        geojson.features.forEach(function (marker) {

                                                            // create a HTML element for each feature
                                                            var el = document.createElement('div');
                                                            el.className = 'marker';

                                                            // make a marker for each feature and add to the map
                                                            new mapboxgl.Marker(el)
                                                            .setLngLat(marker.geometry.coordinates)
                                                            .addTo(map);
                                                        });
                                                        exit = true;
                                                        if(parseInt(coordenadas2.features[j].relevance) == 1 && actualizarCoordenada == true){
                                                            guardarCoordenadas(direccionDestino, cpdestino, poblacionDestino, longitud, latitud);
                                                        }
                                                    } else {
                                                        if (j >= coordenadas2.features.length - 1) {
                                                            fallo = true;
                                                            exit = true;
                                                        } else {
                                                            j++;
                                                        }
                                                    }

                                                    //si no se encontro ninguna loaclizacion valida.
//                                                            if (fallo) {
//                                                                document.getElementById('mapa_destino_ver').style.height = "190px";
//                                                                document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                                var html = "";
//                                                                html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                                html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                                document.getElementById('mapa_destino_ver').innerHTML = html;
//                                                            }
}
//                                                        if (fallo) {
//                                                            document.getElementById('mapa_destino_ver').style.height = "190px";
//                                                            document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                            var html = "";
//                                                            html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                            html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                            document.getElementById('mapa_destino_ver').innerHTML = html;
//                                                        }
}, dataType: "json"
});
}
}, 100);
}
});
}, dataType: "json"
});
}, dataType: "json"
});
}


function guardarCoordenadas(dir, cp, poblacion, lon, lat) {
    var parametros = {"direccion": dir, "cp": cp, "poblacion": poblacion, "lon": lon, "lat": lat};
    $.ajax({
        data: parametros,
        url: 'actualizar_coordenadas.php',
        type: 'post',
        success: function (response) {
            console.info("Coordenadas actualizadas correctamente.");
        }
    });
}
</script>
</head>
<body>
    <div id="sombra5" style="position: fixed; top: 0px; bottom: 0px; left: 0px; right: 0px; background-color: rgba(0,0,0,0.4); z-index: 3; display:none;"></div>

    <!-- VER ALBARAN -->
    <div class="ventana" id="ventana_ver_albaran" style="width:750px; margin-left:-375px; margin-top:-260px; padding:15px; position: absolute;">
        <div style="float:left; width:100%"><div class="ventana_titulo">&nbsp;</div><div class="ventana_close" onClick="$('#ventana_ver_albaran').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
        <div id="datos_ver_albaran" style="float:left; width:100%"></div>
    </div>

    <!-- VER RECOGIDA -->
    <div class="ventana" id="ventana_ver_recogida" style="width:750px; margin-left:-375px; margin-top:-390px; padding:15px; position: absolute;">
        <div style="float:left; width:100%"><div class="ventana_titulo">&nbsp;</div><div class="ventana_close" onclick="$('#ventana_ver_recogida').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

        <div id="datos_ver_recogida" style="float:left; width:100%"></div>
    </div>



    <!-- BANNER -->
    <div id="ventana_banner" style="position:fixed; z-index:99999; width:450px; right:-450px; bottom:0;">
            <div class="boton_blanco" style="height: 28px; position: absolute; width: 100px; margin-top: 492px; margin-left: 174px;" onclick="$('#ventana_banner').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><div style="float:left;width:100%;text-align:center;margin-top: 6px;">Cerrar</div></div>
            <div style="float:left; width:100%;"><img src="img/banner aduanas Canarias_Andorra.png" /></div>  
            <!-- <div onclick="window.open('https://impackta.com/gestion-siniestros/');" style="float: left; position: absolute; bottom: 0; margin-bottom: 77px; width: 176px; height: 47px; margin-left: 137px; cursor: pointer;"></div>                                       -->
        </div>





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
                document.getElementById('nuevo_usuario_departamento').focus();
            }"/>
            <input class="input" type="text" name="nuevo_usuario_departamento" id="nuevo_usuario_departamento" placeholder="Departamento" style="width:517px; float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_usuario_cargo').focus();
        }"/>
        <input class="input" type="text" name="nuevo_usuario_cargo" id="nuevo_usuario_cargo" placeholder="Cargo" style="width:517px; float:left; margin-top:20px"/>
        <div class="boton" style="float:right; margin-top: 30px; margin-left:20px; height:36px" onClick="nuevo_usuario();"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Finalizar</div></div>
        <div class="boton" style="float:right; margin-top: 30px; height:36px" onClick="scroll_nuevo_usuario(0);"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Atras</div></div>
    </div>
</div>
</div>
</form>
</div>


<div id="informacion_oculta">
    <div style="float:left; width:100%; background:#0d7491;">
        <div id="informacion_oculta_datos" style="float:left;">
            <div style="float:right; cursor:pointer; margin-top:10px;" onClick="ocultar_informacion_oculta();"><img src="img/eliminar3.png" width="19" height="19" /></div>

            <div style="float:left; width:calc(100% - 20px); margin-top:10px;">        
                <div onMouseMove="mostrar_title('Última conexión: <?php echo $fechaConexion; ?>', event.pageY, event.pageX)" onMouseOut="ocultar_title();" id="informacion_oculta_codigo_cliente" style="float:left; cursor:pointer;"><img src="img/info3.png" width="14" height="21" /></div>
                <div style="float:left; margin-top:3px; margin-left:10px;">Código de cliente: <?php echo $_SESSION["idCliente"]; ?></div>
            </div>

            <div style="float:left; width:50%; margin-top:50px; height:67px;">
                <div style="float:left; width:100%; margin-bottom:8px;">
                    <div style="float:left;"><img src="img/perfil_cliente2.png" width="21" height="23" /></div>
                    <div style="float:left; font-family:'negrita', 'negritaIE'; font-size:18px; margin-left:8px; margin-top:2px;"><?php echo $_SESSION["nombreCliente"]; ?></div>
                </div>
                <div style="float:left; width:100%; margin-bottom:2px;"><div style="float:left; margin-left:30px;"><?php echo $nombreSector; ?></div></div>
                <div style="float:left; width:100%"><div style="float:left; margin-left:30px;"><?php echo $_SESSION["web"]; ?></div></div>
                <div style="float:left; width:100%; margin-top:20px;">      
                    <div style="float:left; margin-left:3px;"><img src="img/ubicacion.png" width="12" height="17" /></div>
                    <div style="float:left; margin-left:12px; margin-top:2px;"><?php echo $_SESSION["direccion"] . ", " . $_SESSION["codigoPostal"] . ", " . $_SESSION["poblacion"]; ?></div>
                </div>
            </div>

            <div style="float:left; width:50%; margin-top:50px;">
                <div style="float:left; width:100%;">
                    <div style="float:left; width:100%"><div style="float:left;"><img src="img/email.png" width="21" height="13" /></div><div style="float:left; margin-left:14px;"><?php echo $_SESSION["codigo"]; ?></div></div>
                    <div style="float:left; margin-top:4px; font-size:12px; color:#c8c9cb; margin-left: 35px;"><?php echo $_SESSION["email"]; ?></div>
                </div>
                <div style="float:left; width:100%; margin-top:30px; margin-bottom:12px;">
                    <div style="float:left; width:100%"><div style="float:left;"><img src="img/telefono.png" width="21" height="21" /></div><div style="float:left; margin-left:14px;"><?php echo $_SESSION["usuarioTelefono"]; ?></div></div>
                    <div style="float:left; margin-top:3px; font-size:12px; color:#c8c9cb; margin-left: 35px;"><?php echo $_SESSION["telefono"]; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div style="float:left; width:100%; background:#636365;">
        <div id="informacion_oculta_fiscales_visible" style="float:left;">
            <div style="float:left; width:50%; margin-top:5px;">
                <div style="float:left"><img src="img/maletin2.png" width="20" height="20" /></div>
                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:17px; margin-bottom:10px; margin-top:3px;">Datos fiscales</div>
            </div>
            <div style="float:left; width:50%; margin-top:5px;">
                <div style="float:right; text-decoration:underline; margin-top:3px; text-align:right; cursor:pointer" onClick="informacion_oculta_mostrar_fiscales();">Ver más...</div>
            </div>
        </div>
        <div id="informacion_oculta_fiscales_oculto" style="float:left; display:none">
            <div style="float:left; width:50%; margin-top:5px;">
                <div style="float:left"><img src="img/maletin2.png" width="20" height="20" /></div>
                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:17px; margin-bottom:10px; margin-top:3px;">Datos fiscales</div>
            </div>
            <div style="float:left; width:50%; margin-top:5px;">
                <div style="float:right; text-decoration:underline; margin-top:3px; text-align:right; cursor:pointer" onClick="informacion_oculta_ocultar_fiscales();">Ver menos...</div>
            </div>
            <div style="float:left; width:calc(100% - 37px); margin-left:37px;">
                <div style="float:left; width:100%"><?php echo $_SESSION["razonSocial"]; ?></div>
                <div style="float:left; width:100%; margin-top:5px;"><?php echo $_SESSION["nifCif"]; ?></div>
                <div style="float:left; width:100%; margin-top:5px;"><?php echo $_SESSION["razonSocialDireccion"] . ". " . $_SESSION["razonSocialCodigoPostal"] . ", " . $_SESSION["razonSocialPoblacion"]; ?></div>
                <div style="float:left; width:100%; margin-top:5px; margin-bottom:10px;"><?php echo $_SESSION["razonSocialTelefono"]; ?></div>
            </div>
        </div>
    </div>
</div>



<div style="float:left; width:100%; height:340px;  background-repeat: no-repeat; background-position: 50%; background-color:#000; background-size: 100% auto; background-image: url(<?php echo $imagenPerfil; ?>); margin-top:44px; position:absolute;" onMouseOver="$('#camara_cambiar_cabecera').fadeIn(0);" onMouseOut="$('#camara_cambiar_cabecera').fadeOut(0);">
    <div style="float:left; background: linear-gradient(transparent 50%, black 250%); width:100%; height:340px; position:absolute;"></div>
    <?php
    if ($_SESSION["tipoUsuario"] == "Administrador") {
        ?>
        <div id="menu_perfil_administrador" style="width:40px; height:340px; float:left; overflow:hidden; position:absolute; right:0;display: none">
            <div style="float:left; width:250px;">
                <div style="float:left; background-color: #148AAD; width:40px; height:40px; margin-top:30px; cursor:pointer;" onClick="mover_menu_administrador();"><img style="margin-top:10px; margin-left: 10px;" src="img/llave.png" width="20" height="20" /></div>
                <div style="float:left; width:210px; background-color: #148AAD; height:340px; color:#FFF">
                    <div style="background:#FFF; width:180px; height:2px; margin-top:30px; margin-left:20px; float:left;">&nbsp;</div>
                    <div style="float:left; margin-left:20px; margin-top:10px; cursor:pointer" onClick="abrir_nuevo_usuario();">
                        <div style="float:left;"><img src="img/nuevo_3.png" width="20" height="20" /></div>
                        <div style="float:left; margin-top:2px; margin-left:15px;">Nuevo Usuario</div>
                    </div>
                    <div style="background:#FFF; width:180px; height:2px; margin-top:10px; margin-left:20px; float:left;">&nbsp;</div>
                    <div style="float:left; margin-left:20px; margin-top:10px; cursor:pointer" onClick="window.location.href = 'perfil_permisos.php?idUsuario=<?php echo $_SESSION["idUsuario"]; ?>'">
                        <div style="float:left;"><img src="img/candado.png" width="20" height="20" /></div>
                        <div style="float:left; margin-top:2px; margin-left:15px;">Administrar permisos</div>
                    </div>
                    <div style="background:#FFF; width:180px; height:2px; margin-top:10px; margin-left:20px; float:left;">&nbsp;</div>
                    <div style="float:left; margin-left:20px; margin-top:10px; cursor:pointer" onClick="window.location.href = 'perfil_actividad.php'">
                        <div style="float:left;"><img src="img/actividad.png" width="20" height="20" /></div>
                        <div style="float:left; margin-top:2px; margin-left:15px;">Actividad reciente</div>
                    </div>
                    <div style="background:#FFF; width:180px; height:2px; margin-top:10px; margin-left:20px; float:left;">&nbsp;</div>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
    <div id="camara_cambiar_cabecera" style="right:0; position:absolute; margin-right:10px; margin-top: 310px; color:#FFF; display:none; cursor:pointer;" onMouseOver="$('#camara_cambiar_cabecera').fadeIn(0);" onClick="$('#imagen_cabecera').click();"><img src="img/camara.png" width="25" height="21" /></div>
    <form enctype="multipart/form-data" id="formulario_cabecera" method="post">    
        <input type="file" name="imagen_cabecera" id="imagen_cabecera" style="display:none;"/>
    </form>
</div>


<div id="mensaje_completa_tu_perfil">
    <div style="float:left; background:#1AC1F0">
        <div style="float:left; font-size:36px; width:100%; text-align:center; margin-top:15px;"><?php echo $porcentaje . "%"; ?></div>
        <div style="float:left; width:100%; text-align:center; margin-top:10px; font-size:12px;">¡TU PERFIL SIGUE INCOMPLETO!</div>
        <div style="float:left; width:100%; text-align:center; margin-top:10px; font-size:12px; margin-bottom:15px;">Acaba de introducir los datos<br />para tener tu perfil al 100%</div>
    </div>
    <div style="float:left; width:100%; text-align:center"><img src="img/triangulo6.png" width="30" height="15" /></div>
</div>

<div id="cabecera_avatar" onMouseOver="$('#mensaje_completa_tu_perfil').fadeIn(0);" onMouseOut="$('#mensaje_completa_tu_perfil').fadeOut(0);">   
    <div id="fotoPerfil" onMouseOver="$('#camara_cambiar_avatar').fadeIn(0);
    $('#fondo_cambiar_avatar').fadeIn(0);" onMouseOut="$('#camara_cambiar_avatar').fadeOut(0);
    $('#fondo_cambiar_avatar').fadeOut(0);" style="background-image: url(<?php echo $fotoPerfil; ?>); margin-left:15px; margin-top:15px;">
    <div id="fondo_cambiar_avatar" style="background-color: rgba(0,0,0,0.4); position:absolute; width: 140px; height:140px; border-radius: 50%; float:left; display:none"></div>
    <div id="camara_cambiar_avatar" style="float:left; position:absolute; margin-left: 58px; margin-top:110px; color:#FFF; display:none; cursor:pointer;" onMouseOver="$('#camara_cambiar_avatar').fadeIn(0);
    $('#fondo_cambiar_avatar').fadeIn(0);" onClick="$('#imagen_avatar').click();"><img src="img/camara.png" width="25" height="21" /></div>
</div> 
<form enctype="multipart/form-data" id="formulario_avatar" method="post">    
    <input type="file" name="imagen_avatar" id="imagen_avatar" style="display:none;"/>
</form>
</div>  

<div id="cabecera_nombre_apellidos" onMouseOver="$('#camara_cambiar_cabecera').fadeIn(0);">
    <div style="float:left; margin-top: 6px;">
        <?php
        if ($_SESSION["tipoUsuario"] == "Administrador") {
            ?>
            <img onMouseMove="mostrar_title('Administrador', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="cursor:pointer" src="img/administrador2.png" width="20" height="17" />
            <?php
        } else {
            ?>
            <img onMouseMove="mostrar_title('Usuario', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="cursor:pointer" src="img/user2.png" width="18" height="20" />
            <?php
        }
        ?>
    </div>
    <div style="float:left; font-family:'negrita', 'negritaIE'; font-size:26px; color:#FFF; margin-left:5px;"><?php echo $_SESSION["nombreUsuario"] . " " . $_SESSION["apellidos"]; ?></div>
</div>
<div id="cabecera_cargo_departamento" onMouseOver="$('#camara_cambiar_cabecera').fadeIn(0);"><?php echo $_SESSION["cargo"] . " | " . $_SESSION["departamento"]; ?></div>

<div id="cabecera_codigo_boton">  
    <div id="info_codigo_cliente" style="float:left;">        
        <div onMouseMove="mostrar_title('Última conexión: <?php echo $fechaConexion; ?>', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; cursor:pointer; margin-top: 8px;"><img src="img/info4.png" width="14" height="21" /></div>                
        <div style="float:left; color:#1AC1F0; margin-top:10px; margin-left:25px">Código de cliente: <?php echo $_SESSION["idCliente"]; ?></div>
    </div>

    <div id="info_boton_ver_mas" style="float:left; background:#0d7491; padding-bottom:10px; padding-top:10px; padding-left:25px; padding-right:25px; color:#FFF; cursor:pointer; margin-top: -6px;" onClick="mostrar_informacion_oculta();">
        <div style="float:left; margin-top:2px;"><img src="img/flecha5.png" width="16" height="14" /></div><div style="float:left; margin-left:10px;">Ver datos</div>
    </div>
</div>

<?php
if ($_SESSION["tipoUsuario"] == "Administrador") {
    $consulta = "SELECT COUNT(*) FROM clientesusuarios WHERE idCliente='" . $_SESSION['idCliente'] . "' AND idUsuario<>'" . $_SESSION['idUsuario'] . "'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $totalUsuario = $pos[0];
        if ($totalUsuario > 0) {
            ?>
            <div id="menu_perfil_usuarios" style="width:100px; height:340px; float:left; overflow:hidden; position:absolute; right:0; z-index:1; margin-top:384px;">
                <div style="float:left; width:500px;">
                    <div id="menu_perfil_usuarios_boton" style="float:left; width:100px; margin-top:5px;">

                    </div>
                    <div id="mostrar_listado_usuarios" style="float:left; width:360px; background-color: #f0f0f1; padding:20px;"></div>
                </div>
            </div>
            <?php
        }
    }
}
?>

<div class="contenido">      
                                                <!--                                                <div id="div_datos_cliente" class="s" style="height:500px;">
                                                                                                    <div class="titulo"><div style="float:left; margin-bottom:8px;"><img src="img/perfil_cliente.png" width="21" height="23" /></div><div style="float:left; margin-left:20px; margin-top: 1px; width:315px;"><?php echo $_SESSION["nombreCliente"]; ?></div></div>
                                                                                                    <div style="float:left; width:100%; margin-bottom:2px;"><div style="float:left; margin-left:42px; width:315px;"><?php echo $nombreSector; ?></div></div>
                                                                                                    <div style="float:left; width:100%"><div style="float:left; margin-left:42px; width:315px;"><?php echo $_SESSION["web"]; ?></div></div>
                                                
                                                                                                    <div style="float:left; margin-top:30px; width:100%"><div style="float:left;"><img src="img/ubicacion2.png" width="20" height="20" /></div><div style="float:left; margin-left:20px; width:315px;"><?php echo $_SESSION["direccion"] . ", " . $_SESSION["codigoPostal"] . ", " . $_SESSION["poblacion"]; ?></div></div>
                                                                                                    <div style="float:left; margin-top:30px; width:100%"><div style="float:left;"><img src="img/email2.png" width="21" height="13" /></div><div style="float:left; margin-left:14px;"><?php echo $_SESSION["codigo"]; ?></div></div>
                                                                                                    <div style="float:left; margin-top:4px; font-size:12px; color:#949599; width:calc(100% - 35px); margin-left: 35px;"><?php echo $_SESSION["email"]; ?></div>
                                                                                                    <div style="float:left; margin-top:30px; width:100%"><div style="float:left;"><img src="img/telefono2.png" width="21" height="21" /></div><div style="float:left; margin-left:14px;"><?php echo $_SESSION["usuarioTelefono"]; ?></div></div>
                                                                                                    <div style="float:left; margin-top:3px; font-size:12px; color:#949599; width:calc(100% - 35px); margin-left: 35px;"><?php echo $_SESSION["telefono"]; ?></div>
                                                                                                    <div style="float:left; margin-top:30px; width:100%"><div style="float:left;"><img src="img/maletin.png" width="20" height="20" /></div><div style="float:left; margin-left:15px; font-family:'negrita', 'negritaIE'; margin-top:2px;">Datos fiscales</div></div>
                                                                                                    <div id="menu_datos_fiscales_mas" style="float:left; margin-top:4px; width:calc(100% - 35px); margin-left: 35px; text-decoration:underline; color:#1ac1f0; cursor:pointer;" onClick="document.getElementById('menu_datos_fiscales_mas').style.display = 'none';
                                                                                                            document.getElementById('menu_datos_fiscales').style.display = 'block';">Ver más...</div>
                                                                                                    <div id="menu_datos_fiscales" style="float:left; margin-top:10px; width:calc(100% - 35px); margin-left: 35px; display:none;">
                                                                                                        <div style="float:left; width:100%"><?php echo $_SESSION["razonSocial"]; ?></div>
                                                                                                        <div style="float:left; width:100%; margin-top:10px;"><?php echo $_SESSION["nifCif"]; ?></div>
                                                                                                        <div style="float:left; width:100%; margin-top:10px;"><?php echo $_SESSION["razonSocialDireccion"]; ?></div>
                                                                                                        <div style="float:left; width:100%"><?php echo $_SESSION["razonSocialCodigoPostal"] . ", " . $_SESSION["razonSocialPoblacion"]; ?></div>
                                                                                                        <div style="float:left; width:100%; margin-top:10px;"><?php echo $_SESSION["razonSocialTelefono"]; ?></div>
                                                                                                        <div style="float:left; margin-top:10px; width:100%; text-decoration:underline; color:#1ac1f0; cursor:pointer;" onClick="document.getElementById('menu_datos_fiscales').style.display = 'none';
                                                                                                                document.getElementById('menu_datos_fiscales_mas').style.display = 'block';">Ver menos...</div>
                                                                                                    </div>
                                                                                                </div>-->

                                                                                                <div class="l" id="div_entregas_hoy" style="height:500px;">
                                                                                                    <div class="titulo">
                                                                                                        <div style="float:left">Actividad hoy</div>        	
                                                        <!--                                                        <div style="float:right; display:none;">
                                                                                                                    <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_entregas_hoy').fadeToggle(200);"><img id="ayuda_entregas_hoy_i" src="img/info.png" width="20" height="20" /></div>
                                                                                                                    <div class="ayuda_videos" id="ayuda_entregas_hoy" style="display:none">
                                                                                                                        <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                                                                                        <div id="ayuda_entregas_hoy_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                                                                                            <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                                                                                            <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>-->

                                                                                                            </div>
                                                                                                            <div class="subrayado_titulo"></div>
                                                                                                            <div id="mapa_entregas_hoy" style="float:left; width:100%; height: 450px; overflow:hidden;"></div>
                                                                                                        </div>

                                                                                                        <div class="s" id="div_actividad_mes" style="height: 500px;">
                                                                                                            <div class="titulo">
                                                                                                                <div style="float:left">Actividad este mes</div>        	
                                                        <!--                                                        <div style="float:right; display:none;">
                                                                                                                    <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_actividad_mes').fadeToggle(200);"><img id="ayuda_actividad_mes_i" src="img/info.png" width="20" height="20" /></div>
                                                                                                                    <div class="ayuda_videos" id="ayuda_actividad_mes" style="display:none">
                                                                                                                        <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                                                                                        <div id="ayuda_actividad_mes_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                                                                                            <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                                                                                            <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>-->

                                                                                                            </div>
                                                                                                            <div class="subrayado_titulo"></div>
                                                                                                            <div id="div_chart_actividad_mes" style="float: left;">
                                                                                                                <div id="infoPlus" style="float: left; position: absolute; margin-top: 97px; text-align: center; width: 135px;"></div>
                                                                                                                <canvas id="pieActividadMes" style="margin-top: 30px; width:200px; height:180px; margin-left:calc(50% - 100px)"></canvas>
                                                                                                            </div>
                                                                                                            <div id="legend" style="float: left; margin-top: 30px;" class="legend"></div>
                                                                                                        </div>







                                                                                                        
                                                                                                        <div class="xl" id="div_actividad_envios" style="height:auto; <?php if ($_SESSION["permisoEnvios"] == "N" && $_SESSION["permisoNuevoAlbaran"] == "N") { ?> display:none; <?php } ?>">
                                                                                                            <div class="titulo">
                                                                                                                <div style="float:left">Actividad de envíos</div>        	
                                                        <!--                                                        <div style="float:right; display:none;">
                                                                                                                    <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_actividad_envios').fadeToggle(200);"><img id="ayuda_actividad_envios_i" src="img/info.png" width="20" height="20" /></div>
                                                                                                                    <div class="ayuda_videos" id="ayuda_actividad_envios" style="display:none">
                                                                                                                        <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                                                                                        <div id="ayuda_actividad_envios_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                                                                                            <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                                                                                            <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>-->

                                                                                                            </div>
                                                                                                            <div class="subrayado_titulo"></div>
                                                                                                            <div id="mostrar_actividad_envios" style="float:left; width:100%; height: auto; overflow:hidden;"></div>
                                                                                                        </div>


                                                                                                        <div class="xl" id="div_actividad_recogidas" style="height:auto; <?php if ($_SESSION["permisoRecogidas"] == "N") { ?> display:none; <?php } ?>">
                                                                                                            <div class="titulo">
                                                                                                                <div style="float:left">Actividad de recogidas</div>        	
                                                        <!--                                                        <div style="float:right; display:none;">
                                                                                                                    <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_actividad_recogidas').fadeToggle(200);"><img id="ayuda_actividad_recogidas_i" src="img/info.png" width="20" height="20" /></div>
                                                                                                                    <div class="ayuda_videos" id="ayuda_actividad_recogidas" style="display:none">
                                                                                                                        <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                                                                                        <div id="ayuda_actividad_recogidas_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                                                                                            <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                                                                                            <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>-->

                                                                                                            </div>
                                                                                                            <div class="subrayado_titulo"></div>
                                                                                                            <div id="mostrar_actividad_recogidas" style="float:left; width:100%; height: auto; overflow:hidden;"></div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div id="previsualizacion_nuevo_avatar" style="display:none"></div>

                                                                                                    <?php include 'footer.php'; ?>
                                                                                                </body>
                                                                                                </html>
                                                                                                <script>
                                                                                                    document.getElementById('nuevo_usuario_avatar').addEventListener('change', nuevo_usuario_imagen_avatar, false);
                                                                                                    document.getElementById('imagen_avatar').addEventListener('change', archivo_imagen_avatar, false);
                                                                                                    document.getElementById('imagen_cabecera').addEventListener('change', archivo_imagen_cabecera, false);
                                                                                                    cargar_actividad_envios();
                                                                                                    cargar_actividad_recogidas();
                                                                                                    if(mapaOk == true){
                                                                                                        cargar_entregas_hoy();
                                                                                                    }else{
                                                                                                        comprobarQuitoCarga();
                                                                                                        $("#mapa_entregas_hoy").html("<strong>No tiene el componente WebGL activo.<br/>El mapa no cargara.</strong>");
                                                                                                    }
                                                                                                    //cargar_actividad_reciente();

                                                                                                    
                                                                                                    
                                                 
                                                 
                                                //  $('#sombra').fadeIn(100);                                                 
                                                //  $('#ventana_banner').delay(100);
                                                //  $('#ventana_banner').fadeIn(300);
                                                 
                                                 
                                                //  $('#ventana_banner').animate({'right':'0px'});
                                                 
                                                 
                                                 
                                             </script>

                                             <!-- codigo FRANCISCO -->
                                             <script type="text/javascript" src="js/Chart.js"></script>
                                             <script type="text/javascript">
                                                cargarGraficoMesual();
                                                /*
                                                 
                                                 
                                                 
                                                 @Nombre: cargarGraficoMesual()
                                                 
                                                 
                                                 
                                                 @Param: - 
                                                 
                                                 
                                                 
                                                 @Descripcion: funcion que cargara informacion y pintara el grafico.
                                                 
                                                 
                                                 
                                                 @Return: -
                                                 
                                                 
                                                 
                                                 @Fecha: 03/10/2017
                                                 
                                                 
                                                 
                                                 */
                                                 var myChart;
                                                 var totalAcciones = 0;
                                                 function cargarGraficoMesual() {
                                                    var data = [];
                                                    var colors = [];
                                                    var labels = [];
                                                    var config = {
                                                        type: 'doughnut',
                                                        data: {
                                                            datasets: [{
                                                                data: data,
                                                                backgroundColor: colors,
                                                            }],
                                                            labels: labels
                                                        },
                                                        options: {
                                                            legend: {
                                                                display: false,
                                                            },
                                                            maintainAspectRatio: false,
                                                            responsive: false,
                                                            cutoutPercentage: 80
                                                        }
                                                    };
                                                    var ctx = document.getElementById('pieActividadMes').getContext('2d');
                                                    myChart = new Chart(ctx, config);
                                                    $.ajax({
                                                        url: 'carga_envios_mensuales.php',
                                                        success: function (response) {
                                                            data.push(response);
                                                            if (parseInt(response) >= 0) {
                                                                totalAcciones += parseInt(response);
                                                                colors.push("#784a9a");
                                                                labels.push("Envíos");
                                                                myChart.update();
                                                                $("#legend").html(myChart.generateLegend());
                                                                $("#infoPlus").html("<div style='font-family:\"negrita\"; font-size:36px; line-height: 17px;'>" + totalAcciones + "</div><br/>ACCIONES");
                                                            }

                                                            $.ajax({
                                                                url: 'carga_recogidas_mensuales.php',
                                                                success: function (response) {
                                                                    data.push(response);
                                                                    if (parseInt(response) >= 0) {
                                                                        totalAcciones += parseInt(response);
                                                                        colors.push("#b4d143");
                                                                        labels.push("Recogidas");
                                                                        myChart.update();
                                                                        $("#legend").html(myChart.generateLegend());
                                                                        $("#infoPlus").html("<div style='font-family:\"negrita\"; font-size:36px; line-height: 17px;'>" + totalAcciones + "</div><br/>ACCIONES");
                                                                    }

                                                                    $.ajax({
                                                                        url: 'carga_almacen_mensuales.php',
                                                                        success: function (response) {
                                                                            data.push(response);
                                                                            if (parseInt(response) >= 0) {
                                                                                totalAcciones += parseInt(response);
                                                                                colors.push("#ea7777");
                                                                                labels.push("Salidas almacén");
                                                                                myChart.update();
                                                                                $("#legend").html(myChart.generateLegend());
                                                                                $("#infoPlus").html("<div style='font-family:\"negrita\"; font-size:36px; line-height: 17px;'>" + totalAcciones + "</div><br/>ACCIONES");
                                                                            }
                                                                        }, dataType: "json"
                                                                    });

                                                                }, dataType: "json"
                                                            });

                                                        }, dataType: "json"
                                                    });
                                                 }
                                                 $(document).ready(function () {
                                                    setTimeout(quitapopup, 2000);
                                                });
                                                 function quitapopup() {
                                                    var sspan = $("span").filter(function () {
                                                        return ($(this).text().indexOf('Esta página no puede cargar Google') > -1)
                                                    });
                                                    var ddiv1 = $(sspan).parent("div");
                                                    var estesi = $(ddiv1).parent("div");
                                                    $(estesi).hide();
                                                    console.log($("span").filter(function () {
                                                        return ($(this).text().indexOf('Esta página no puede cargar Google') > -1)
                                                    }));
                                                }
                                            </script>

                                            <style type="text/css">
                                                .legend {
                                                    list-style:none;
                                                    font-size: 10pt;
                                                    margin-left: 25px;
                                                    cursor: default;
                                                }
                                                .legend ul li{
                                                    list-style:none;
                                                    margin-bottom: 20px;
                                                    text-indent: -25px;
                                                }
                                                .legend ul li span{ 
                                                    width:20px; 
                                                    height:8px;
                                                    display:inline-block; 
                                                    margin-right:5px; 
                                                    border-radius: 15px;
                                                }
                                            </style>
