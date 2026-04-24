<?php
include('connect.php');

include 'menu_izquierda.php';
include 'menu_superior.php';

$fechaActual = date("d/m/Y");


$idUsuario = $_GET["idUsuario"];
$idCliente = $_SESSION["idCliente"];


$consulta = "SELECT fotoPerfil, tipo, nombre, apellidos, departamento, cargo, imagenPerfil, telefono, codigo FROM clientesusuarios WHERE idCliente='" . $_SESSION["idCliente"] . "' AND idUsuario='$idUsuario'";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir)) {
    $fotoPerfil = "https://www.impackta.com/myImpackta/img/fotoPerfil/" . $pos[0] . "?ver=" . rand();
    $imagenPerfil = $pos[6];

    $tipoUsuario = $pos[1];
    $nombreUsuario = $pos[2];
    $apellidosUsuario = $pos[3];
    $departamentoUsuario = $pos[4];
    $telefonoUsuario = $pos[7];
    $cargousuario = $pos[5];
    $codigoUsuario = $pos[8];
} else {
    ?>
    <script>
        window.location.href = 'perfil.php';
    </script>
    <?php
}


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

if (!empty($imagenPerfil))
    $porcentaje = $porcentaje + 11;


if (strpos($fotoPerfil, "foto_perfil_pred_") != 50)
    $porcentaje = $porcentaje + 11;


if (!empty($nombreUsuario))
    $porcentaje = $porcentaje + 11;


if (!empty($apellidosUsuario))
    $porcentaje = $porcentaje + 11;


if (!empty($telefonoUsuario))
    $porcentaje = $porcentaje + 11;


if (!empty($departamentoUsuario))
    $porcentaje = $porcentaje + 11;


if (!empty($cargousuario))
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

//AC-21 -> AC-24
//creamos variables que almacenan el texto correspondiente
$textoAviso_perfil;
$textoDescriptivo_perfil;
$porcentaje == 100 ? $textoAviso_perfil = "¡ENHORABUENA, TU PERFIL ESTÁ COMPLETO!" : $textoAviso_perfil = "¡TU PERFIL SIGUE INCOMPLETO!";
$porcentaje == 100 ? $textoDescriptivo_perfil = "" : $textoDescriptivo_perfil = "Acaba de introducir los datos<br/>para tener tu perfil al 100%";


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



$fechaConexion = "Usuario nunca activo";

$consulta = "SELECT fechaConexion FROM clientesusuariosconexion WHERE idUsuario='$idUsuario' ORDER BY fechaConexion DESC LIMIT 2";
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
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Perfil</title>
        <style>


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



            #boton_volver_perfil{
                float:left;
                position:absolute;
                margin-left:310px;
                color:#FFF;
                margin-top:35px;
                cursor:pointer;
            }


            @media screen and (max-width: 1919px){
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

                #boton_volver_perfil{
                    margin-left:30px;
                }
            }

            @media screen and (max-width: 1615px){	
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
                    width:553px;
                }

                #div_actividad_recogidas{
                    width:553px;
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
                    width:357px;
                }

                #div_actividad_recogidas{
                    width:357px;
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

            var poblaciones = new Array();


            $(document).ready(function () {
                $(document).click(function (e) {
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
                });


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

                /*
                 var top = jQuery('#menu_configuracion_administracion').offset().top;
                 top = top - 100;	
         
                 window.scrollBy(0, top);*/
            });



            /****************************************************************************
             CARGO TODAS LAS POBLACIONES Y LAS GUARDO EN UN ARRAY
             *****************************************************************************/
            function cargarTodasPoblaciones() {
                $.ajax({
                    url: 'cargar_todas_poblaciones.php',
                    success: function (response) {
                        poblaciones = response;
                    }, dataType: "json"
                });
            }



            /**************************************************************
             *							ACTIVIDAD RECIENTE
             ***************************************************************/

            function cargar_actividad_reciente() {
                var parametros = {"idUsuario": "<?php echo $idUsuario; ?>"}

                $.ajax({
                    data: parametros,
                    url: 'cargar_actividad_reciente.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_actividad_reciente").html(response);
                    }
                });
            }



            /**************************************************************
             *							ACTIVIDAD ENVIOS
             ***************************************************************/

            function cargar_actividad_envios() {
                $.ajax({
                    url: 'cargar_actividad_envios.php',
                    success: function (response) {
                        $("#mostrar_actividad_envios").html(response);
                    }
                });
            }



            /**************************************************************
             *							ACTIVIDAD RECOGIDAS
             ***************************************************************/

            function cargar_actividad_recogidas() {
                $.ajax({
                    url: 'cargar_actividad_recogidas.php',
                    success: function (response) {
                        $("#mostrar_actividad_recogidas").html(response);
                    }
                });
            }



            /**************************************************************
             *							ENTREGAS HOY
             ***************************************************************/

            function cargar_entregas_hoy() {
                $.ajax({
                    url: 'cargar_entregas_hoy.php',
                    success: function (response) {
                        if (response.length == 0) {
                            var dir = {lat: 40, lng: -3};

                            var map = new google.maps.Map(document.getElementById('mapa_entregas_hoy'), {
                                zoom: 5,
                                center: dir,
                                mapTypeId: google.maps.MapTypeId.ROADMAP
                            });
                        } else {
                            var map = new google.maps.Map(document.getElementById('mapa_entregas_hoy'), {
                                zoom: 5,
                                mapTypeId: google.maps.MapTypeId.ROADMAP
                            });
                        }

                        var limites = new google.maps.LatLngBounds();

                        for (i = 0; i < response.length; i++) {
                            var longitud = parseFloat(response[i][3]);
                            var latitud = parseFloat(response[i][2]);

                            var dir = {lat: latitud, lng: longitud};

                            var infowindow = new google.maps.InfoWindow();

                            var marker = new google.maps.Marker({
                                map: map,
                                icon: 'https://impackta.com/areaCliente/img/mapa_marcador.png',
                                position: dir
                            });

                            limites.extend(marker.position);

                            google.maps.event.addListener(marker, 'click', (function (marker, i) {
                                return function () {
                                    infowindow.setContent('<div style="font-family:\'negrita\', \'negritaIE\'">Alb. ' + response[i][0] + response[i][1] + '</div><div>' + response[i][4] + 'h</div>');
                                    infowindow.open(map, marker);
                                }
                            })(marker, i));
                        }

                        if (response.length > 0) {
                            map.fitBounds(limites);
                        }

                    }, dataType: "json"
                });
            }




            /**************************************************************
             *				BUSQUEDA POBLACIONES
             ***************************************************************/

            function buscar_poblacion(buscar, origen) {
                var n = buscar.trim().length;

                var html = "";

                if (n > 3) {
                    for (i = 0; i < poblaciones.length; i++) {
                        if (poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0) {
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_poblacion(" + i + ", '" + origen + "')\">" + poblaciones[i][2] + " - " + poblaciones[i][1] + "</div>"
                        }
                    }
                } else {
                    document.getElementById(origen).style.display = "none";
                }



                if (html == "") {
                    document.getElementById(origen).style.display = "none";
                } else {
                    document.getElementById(origen).style.display = "block";
                    document.getElementById(origen).innerHTML = html;
                }
            }



            function seleccionar_poblacion(num, origen) {
                var codigo = poblaciones[num][2];
                var nombre = poblaciones[num][1];


                if (origen == "listado_buscar_codigo_postal_origen") {
                    document.getElementById('nuevo_origen_cp').value = codigo;
                    document.getElementById('nuevo_origen_poblacion').value = nombre;

                    document.getElementById('nuevo_origen_direccion').focus();
                } else if (origen == "listado_nuevo_presupuesto_poblacion") {
                    document.getElementById('nuevo_presupuesto_cp').value = codigo;
                    document.getElementById('nuevo_presupuesto_poblacion').value = nombre;
                }

                buscar_poblacion("", origen);
            }





            function seleccionar_poblacion_intro(buscar, origen) {
                var n = buscar.trim().length;

                if (n > 3) {
                    var resultados = 0;
                    var i = 0;

                    var num = "";

                    while (i < poblaciones.length && resultados <= 1) {
                        if (poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0) {
                            num = i;

                            resultados = resultados + 1
                        }

                        i = i + 1;
                    }


                    if (resultados == 1) {
                        seleccionar_poblacion(num, origen);
                    }
                }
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
                            else {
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

                            $("#menu_perfil_usuarios_boton").fadeOut(200);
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

                    $('#menu_perfil_usuarios_boton').delay(200);
                    $("#menu_perfil_usuarios_boton").fadeIn(200);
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
             *					BORRAR USUARIO
             ***************************************************************/

            function borrar_usuario(usuario) {
                var parametros = {"idUsuario": usuario}

                $.ajax({
                    data: parametros,
                    url: 'borrar_usuario.php',
                    type: 'post',
                    success: function (response) {
                        window.location.href = 'perfil.php';
                    }
                });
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
                            <div style="float:left; width:470px">Estás a punto de crear un nuevo usuario. Éste tendrá un roll de usuario estandar, pero podrás concederle algunos permisos desde el menú de administración. ¡Empecemos!</div>

                            <input class="input" type="text" name="nuevo_usuario_email" id="nuevo_usuario_email" placeholder="E-mail" style="width:517px; float:left; margin-top:30px"/>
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

                            <input class="input" type="text" name="nuevo_usuario_nombre" id="nuevo_usuario_nombre" placeholder="Nombre" style="width:390px; float:left; margin-top:30px; margin-left:30px;"/>
                            <input class="input" type="text" name="nuevo_usuario_apellidos" id="nuevo_usuario_apellidos" placeholder="Apellidos" style="width:390px; float:left; margin-top:20px; margin-left:30px;"/>

                            <div style="float:left; margin-left:120px; margin-top:20px;">
                                <input type="radio" id="nuevo_usuario_estandar" name="nuevo_usuario_tipo" value="Usuario" checked><label for="nuevo_usuario_estandar">Usuario estandar</label>
                                    <input type="radio" id="nuevo_usuario_administrador" name="nuevo_usuario_tipo" value="Administrador"><label style="margin-left:85px;" for="nuevo_usuario_administrador">Usuario administrador</label>
                                        </div>

                                        <input class="input" type="text" name="nuevo_usuario_telefono" id="nuevo_usuario_telefono" placeholder="Teléfono" style="width:517px; float:left; margin-top:20px"/>
                                        <input class="input" type="text" name="nuevo_usuario_departamento" id="nuevo_usuario_departamento" placeholder="Departamento" style="width:517px; float:left; margin-top:20px"/>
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
                                                        <div id="info_oculta_ultima_conexion">
                                                            <div style="float:left; background:#1AC1F0; width:100%; padding:5px; text-align:center;">Última conexión: <?php echo $fechaConexion; ?></div>
                                                            <div style="float:left; width:100%; text-align:center"><img src="img/triangulo6.png" width="30" height="15" /></div>
                                                        </div>

                                                        <div id="informacion_oculta_codigo_cliente" style="float:left; cursor:pointer;" onMouseOver="$('#info_oculta_ultima_conexion').fadeIn(0);" onMouseOut="$('#info_oculta_ultima_conexion').fadeOut(0);"><img src="img/info3.png" width="14" height="21" /></div>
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
                                                            <div style="float:left; width:100%"><div style="float:left;"><img src="img/email.png" width="21" height="13" /></div><div style="float:left; margin-left:14px;"><?php echo $codigoUsuario; ?></div></div>
                                                            <div style="float:left; margin-top:4px; font-size:12px; color:#c8c9cb; margin-left: 35px;"><?php echo $_SESSION["email"]; ?></div>
                                                        </div>

                                                        <div style="float:left; width:100%; margin-top:30px; margin-bottom:12px;">
                                                            <div style="float:left; width:100%"><div style="float:left;"><img src="img/telefono.png" width="21" height="21" /></div><div style="float:left; margin-left:14px;"><?php echo $telefonoUsuario; ?></div></div>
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

                                            <div id="boton_volver_perfil" onClick="window.location.href = 'perfil.php'"><div style="float:left;"><img src="img/flecha4.png" width="20" height="16" /></div><div style="float:left; margin-left:20px;">Volver a mi perfil</div></div>

<?php
if ($_SESSION["tipoUsuario"] == "Administrador") {
    ?>

                                                <div id="menu_perfil_administrador" style="width:40px; height:340px; float:left; overflow:hidden; position:absolute; right:0;">
                                                    <div style="float:left; width:250px;">
                                                        <div style="float:left; background-color: #148AAD; width:40px; height:40px; margin-top:30px; cursor:pointer;" onClick="mover_menu_administrador();"><img style="margin-top:10px; margin-left: 10px;" src="img/llave.png" width="20" height="20" /></div>
                                                        <div style="float:left; width:210px; background-color: #148AAD; height:340px; color:#FFF">

                                                            <div style="background:#FFF; width:180px; height:2px; margin-top:30px; margin-left:20px; float:left;">&nbsp;</div>
                                                            <div style="float:left; margin-left:20px; margin-top:10px; cursor:pointer" onClick="abrir_nuevo_usuario();">
                                                                <div style="float:left;"><img src="img/nuevo_3.png" width="20" height="20" /></div>
                                                                <div style="float:left; margin-top:2px; margin-left:15px;">Nuevo Usuario</div>
                                                            </div>

                                                            <div style="background:#FFF; width:180px; height:2px; margin-top:10px; margin-left:20px; float:left;">&nbsp;</div>
                                                            <div style="float:left; margin-left:20px; margin-top:10px; cursor:pointer" onClick="window.location.href = 'perfil_permisos.php?idUsuario=<?php echo $idUsuario; ?>'">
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
                                        </div>


                                        <button class="boton_blanco" style="float:right; margin-top: 330px; margin-right:40px; right: 0; position:absolute" onClick="borrar_usuario('<?php echo $idUsuario; ?>');">Eliminar usuario</button>




                                        <div id="mensaje_completa_tu_perfil">
                                            <div style="float:left; background:#1AC1F0">
                                                <div style="float:left; font-size:36px; width:100%; text-align:center; margin-top:15px;"><?php echo $porcentaje . "%"; ?></div>
                                                <!-- AC-21 -> AC-24 -->
                                                <div style="float:left; width:100%; text-align:center; margin-top:10px; font-size:12px;"><?=$textoAviso_perfil?></div>
                                                <div style="float:left; width:100%; text-align:center; margin-top:10px; font-size:12px; margin-bottom:15px;"><?=$textoDescriptivo_perfil?></div>
                                                <!-- AC-21 -> AC-24 -->
                                            </div>
                                            <div style="float:left; width:100%; text-align:center"><img src="img/triangulo6.png" width="30" height="15" /></div>
                                        </div>



                                        <div id="cabecera_avatar" onMouseOver="$('#mensaje_completa_tu_perfil').fadeIn(0);" onMouseOut="$('#mensaje_completa_tu_perfil').fadeOut(0);">   
                                            <div id="fotoPerfil" style="background-image: url(<?php echo $fotoPerfil; ?>); margin-left:15px; margin-top:15px;"> </div> 
                                        </div>  


                                        <div id="cabecera_nombre_apellidos" onMouseOver="$('#camara_cambiar_cabecera').fadeIn(0);">
                                            <div style="float:left; margin-top: 6px;">
<?php
if ($tipoUsuario == "Administrador") {
    ?>
                                                    <div id="nombre_tipo_administrador" style="float:left; position:absolute; margin-top:-45px; color:#FFF; width:100px; margin-left:-40px; display:none">
                                                        <div style="float:left; background:#1AC1F0; width:100%; padding:5px; text-align:center;">Administrador</div>
                                                        <div style="float:left; width:100%; text-align:center"><img src="img/triangulo6.png" width="30" height="15" /></div>
                                                    </div>
                                                    <img style="cursor:pointer" onMouseOver="$('#nombre_tipo_administrador').fadeIn(0);" onMouseOut="$('#nombre_tipo_administrador').fadeOut(0);" src="img/administrador2.png" width="20" height="17" />
    <?php
} else {
    ?>
                                                    <div id="nombre_tipo_usuario" style="float:left; position:absolute; margin-top:-45px; color:#FFF; width:100px; margin-left:-40px; display:none">
                                                        <div style="float:left; background:#1AC1F0; width:100%; padding:5px; text-align:center;">Usuario</div>
                                                        <div style="float:left; width:100%; text-align:center"><img src="img/triangulo6.png" width="30" height="15" /></div>
                                                    </div>
                                                    <img style="cursor:pointer" onMouseOver="$('#nombre_tipo_usuario').fadeIn(0);" onMouseOut="$('#nombre_tipo_usuario').fadeOut(0);" src="img/user2.png" width="18" height="20" />
    <?php
}
?>
                                            </div>

                                            <div style="float:left; font-family:'negrita', 'negritaIE'; font-size:26px; color:#FFF; margin-left:5px;"><?php echo $nombreUsuario . " " . $apellidosUsuario; ?></div>
                                        </div>

                                        <div id="cabecera_cargo_departamento" onMouseOver="$('#camara_cambiar_cabecera').fadeIn(0);"><?php echo $cargousuario . " | " . $departamentoUsuario; ?></div>


                                        <div id="cabecera_codigo_boton">  
                                            <div id="info_codigo_cliente" style="float:left;">
                                                <div id="info_ultima_conexion" style="float:left; position:absolute; margin-top:-35px; color:#FFF; width:240px; margin-left:-110px; display:none">
                                                    <div style="float:left; background:#1AC1F0; width:100%; padding:5px; text-align:center;">Última conexión: <?php echo $fechaConexion; ?></div>
                                                    <div style="float:left; width:100%; text-align:center"><img src="img/triangulo6.png" width="30" height="15" /></div>
                                                </div>

                                                <div style="float:left; cursor:pointer; margin-top: 8px;" onMouseOver="$('#info_ultima_conexion').fadeIn(0);" onMouseOut="$('#info_ultima_conexion').fadeOut(0);"><img src="img/info4.png" width="14" height="21" /></div>                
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
            <?php
            $numUser = 1;

            $consulta = "SELECT fotoPerfil, idUsuario FROM clientesusuarios WHERE idCliente='" . $_SESSION['idCliente'] . "' AND idUsuario<>'" . $_SESSION['idUsuario'] . "' LIMIT 5";
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                if ($numUser < 5) {
                    if ($pos[0] == "") {
                        $random = rand(0, 1);
                        $imagen = "foto_perfil_pred_" . $random . ".png";

                        $consulta2 = "UPDATE clientesusuarios SET fotoPerfil='" . $imagen . "' WHERE idUsuario='" . $pos[1] . "'";
                        $result2 = mysqli_query($link, $consulta2);

                        $fotoPerfiles = "https://www.impackta.com/myImpackta/img/fotoPerfil/" . $imagen;
                    } else {
                        $fotoPerfiles = "https://www.impackta.com/myImpackta/img/fotoPerfil/" . $pos[0];
                    }




                    $imagen = getimagesize($fotoPerfiles);
                    $ancho = $imagen[0];
                    $alto = $imagen[1];

                    $redimensiona = 100;

                    if ($ancho > $alto) {
                        $dif = $ancho - $alto;

                        $redimensiona = $redimensiona + (($dif * 100) / $alto);
                        $redimensiona = intval($redimensiona) + 1;
                    } else if ($alto > $ancho && $ancho < 25) {
                        $dif = $alto - $ancho;

                        $redimensiona = $redimensiona + (($dif * 100) / $ancho);
                        $redimensiona = intval($redimensiona) + 1;
                    }
                    ?>
                                                                        <div id="fotoPerfiles" style="background-image: url(<?php echo $fotoPerfiles; ?>); background-size: <?php echo $redimensiona ?>% auto; cursor:pointer;" onClick="mover_menu_usuarios();"></div>
                                                                        <?php
                                                                    } else {
                                                                        $totalUsuario = $totalUsuario - 4;
                                                                        ?>
                                                                        <div id="fotoPerfiles" style="background:#9fddf8; cursor:pointer;" onClick="mover_menu_usuarios();">
                                                                            <div style="float:left; color:#FFF; font-size:10px; margin-top: 6px; width: 24px; text-align:center"><?php echo "+" . $totalUsuario; ?></div>
                                                                        </div>
                                                                        <?php
                                                                    }

                                                                    $numUser = $numUser + 1;
                                                                }
                                                                ?>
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

                                            <div id="div_datos_cliente" class="s" style="height:500px;">
                                                <div class="titulo"><div style="float:left; margin-bottom:8px;"><img src="img/perfil_cliente.png" width="21" height="23" /></div><div style="float:left; margin-left:20px; margin-top: 1px; width:315px;"><?php echo $_SESSION["nombreCliente"]; ?></div></div>
                                                <div style="float:left; width:100%; margin-bottom:2px;"><div style="float:left; margin-left:42px; width:315px;"><?php echo $nombreSector; ?></div></div>
                                                <div style="float:left; width:100%"><div style="float:left; margin-left:42px; width:315px;"><?php echo $_SESSION["web"]; ?></div></div>


                                                <div style="float:left; margin-top:30px; width:100%"><div style="float:left;"><img src="img/ubicacion2.png" width="20" height="20" /></div><div style="float:left; margin-left:20px; width:315px;"><?php echo $_SESSION["direccion"] . ", " . $_SESSION["codigoPostal"] . ", " . $_SESSION["poblacion"]; ?></div></div>

                                                <div style="float:left; margin-top:30px; width:100%"><div style="float:left;"><img src="img/email2.png" width="21" height="13" /></div><div style="float:left; margin-left:14px;"><?php echo $codigoUsuario; ?></div></div>
                                                <div style="float:left; margin-top:4px; font-size:12px; color:#949599; width:calc(100% - 35px); margin-left: 35px;"><?php echo $_SESSION["email"]; ?></div>

                                                <div style="float:left; margin-top:30px; width:100%"><div style="float:left;"><img src="img/telefono2.png" width="21" height="21" /></div><div style="float:left; margin-left:14px;"><?php echo $telefonoUsuario; ?></div></div>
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

                                                    <div style="float:left; margin-top:10px; width:100%; text-decoration:underline; color:#1ac1f0; cursor:pointer;" onClick="document.getElementById('menu_datos_fiscales').style.display = 'none'; document.getElementById('menu_datos_fiscales_mas').style.display = 'block';">Ver menos...</div>
                                                </div>
                                            </div>



                                            <div class="m" id="div_actividad_reciente" style="height:500px;">
                                                <div class="titulo">
                                                    <div style="float:left">Actividad reciente</div>        	
<!--                                                    <div style="float:right;">
                                                        <div style="float:left; cursor:pointer;" onClick="$('#ayuda_actividad_reciente').fadeToggle(200);"><img id="ayuda_actividad_reciente_i" src="img/info.png" width="20" height="20" /></div>

                                                        <div class="ayuda_videos" id="ayuda_actividad_reciente" style="display:none">
                                                            <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                            <div id="ayuda_actividad_reciente_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                                <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                                <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                            </div>
                                                        </div>

                                                    </div>-->


                                                </div>
                                                <div class="subrayado_titulo"></div>

                                                <div id="mostrar_actividad_reciente" style="float:left; width:100%; height: 450px; overflow:auto;"></div>
                                            </div>



                                            <div class="s" id="div_actividad_mes">
                                                <div class="titulo">
                                                    <div style="float:left">Actividad este mes</div>        	
<!--                                                    <div style="float:right;">
                                                        <div style="float:left; cursor:pointer;" onClick="$('#ayuda_actividad_mes').fadeToggle(200);"><img id="ayuda_actividad_mes_i" src="img/info.png" width="20" height="20" /></div>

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








                                            <div class="m" id="div_entregas_hoy" style="height:500px;">
                                                <div class="titulo">
                                                    <div style="float:left">Entregas hoy</div>        	
<!--                                                    <div style="float:right;">
                                                        <div style="float:left; cursor:pointer;" onClick="$('#ayuda_entregas_hoy').fadeToggle(200);"><img id="ayuda_entregas_hoy_i" src="img/info.png" width="20" height="20" /></div>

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

                                                <div id="mapa_entregas_hoy" style="float:left; width:100%; height: 450px; overflow:auto;"></div>
                                            </div>






                                            <div class="s" id="div_actividad_envios" style="height:500px;">
                                                <div class="titulo">
                                                    <div style="float:left">Actividad de envíos</div>        	
<!--                                                    <div style="float:right;">
                                                        <div style="float:left; cursor:pointer;" onClick="$('#ayuda_actividad_envios').fadeToggle(200);"><img id="ayuda_actividad_envios_i" src="img/info.png" width="20" height="20" /></div>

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

                                                <div id="mostrar_actividad_envios" style="float:left; width:100%; height: 450px; overflow:auto;"></div>
                                            </div>





                                            <div class="s" id="div_actividad_recogidas" style="height:500px;">
                                                <div class="titulo">
                                                    <div style="float:left">Actividad de recogidas</div>        	
<!--                                                    <div style="float:right;">
                                                        <div style="float:left; cursor:pointer;" onClick="$('#ayuda_actividad_recogidas').fadeToggle(200);"><img id="ayuda_actividad_recogidas_i" src="img/info.png" width="20" height="20" /></div>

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

                                                <div id="mostrar_actividad_recogidas" style="float:left; width:100%; height: 450px; overflow:auto;"></div>
                                            </div>
                                        </div>


                                        <div id="previsualizacion_nuevo_avatar" style="display:none"></div>



<?php include 'footer.php'; ?>
                                        </body>
                                        </html>
                                        <script>
                                            document.getElementById('nuevo_usuario_avatar').addEventListener('change', nuevo_usuario_imagen_avatar, false);

                                            cargar_actividad_envios();
                                            cargar_actividad_recogidas();
                                            cargar_entregas_hoy();
                                            cargar_actividad_reciente();

                                            cargarTodasPoblaciones();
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
                                                        totalAcciones += parseInt(response);
                                                        colors.push("#784a9a");
                                                        labels.push("Envios");
                                                        myChart.update();
                                                        $("#legend").html(myChart.generateLegend());
                                                        $("#infoPlus").html("<div style='font-family:\"negrita\"; font-size:36px; line-height: 17px;'>" + totalAcciones + "</div><br/>ACCIONES");
                                                    }, dataType: "json"
                                                });

                                                $.ajax({
                                                    url: 'carga_recogidas_mensuales.php',
                                                    success: function (response) {
                                                        data.push(response);
                                                        totalAcciones += parseInt(response);
                                                        colors.push("#b4d143");
                                                        labels.push("Recogidas");
                                                        myChart.update();
                                                        $("#legend").html(myChart.generateLegend());
                                                        $("#infoPlus").html("<div style='font-family:\"negrita\"; font-size:36px; line-height: 17px;'>" + totalAcciones + "</div><br/>ACCIONES");
                                                    }, dataType: "json"
                                                });

                                                $.ajax({
                                                    url: 'carga_almacen_mensuales.php',
                                                    success: function (response) {
                                                        data.push(response);
                                                        totalAcciones += parseInt(response);
                                                        colors.push("#ea7777");
                                                        labels.push("Salidas almacen");
                                                        myChart.update();
                                                        $("#legend").html(myChart.generateLegend());
                                                        $("#infoPlus").html("<div style='font-family:\"negrita\"; font-size:36px; line-height: 17px;'>" + totalAcciones + "</div><br/>ACCIONES");
                                                    }, dataType: "json"
                                                });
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