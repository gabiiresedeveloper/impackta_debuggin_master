<?php
include 'menu_izquierda.php';
include 'menu_superior.php';
require_once './Enrutamiento.php';
$miRuta = new Enrutamiento($_SESSION["idCliente"], 1, 1, 1, 1);
if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I") {
    if ($_SESSION["calificacionCliente"] == "M") {
        ?>
        <script>
            Swal.fire({
                text: "Servicio inactivo, consulte con el departamento de administración de Impackta"
            });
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
$servicioPredeterminado = $_SESSION["servicioRecogidaPredeterminado"];
$servicios = $_SESSION["serviciosRecogidas"];
$centro_coste_obligatorio = $_SESSION["centro_coste_obligatorio"];
?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Impackta - Recogidas</title>
    <style>
        #cabecera_incidencias {
            padding: 10px;
        }

        .gestionInfoContainer {
            width: auto;
            border: solid 3px #1AC1F0;
            border-radius: 20px;
            margin: 10px 0;
            padding: 0 10px;
            cursor: pointer;
            position: relative;
        }

        .gestionInfoContainer p {
            width: max-content;
            margin: 10px 0;
            font-size: 14px;
            font-weight: 400;
        }

        /* .gestionInfoDropdown{display:none;}*/

        .bold {
            font-weight: bold;
        }

        .arrowIcon {
            position: absolute;
            right: 12px;
            top: 12px;
        }

        .textarea {
            border: solid 1px #ccc;
            display: inline-block;
            width: 100%;
            overflow: hidden;
            resize: both;
            min-height: 40px;
            line-height: 20px;
            max-height: 100px;
            overflow-y: scroll;
        }

        .textarea[contenteditable]:empty::before {
            content: "Escribe aquí tu mensaje";
            color: gray;
        }

        .textarea:focus-visible {
            border: solid 1px #ccc;
        }

        .marker {
            background-image: url('mapa.png');
            background-size: cover;
            width: 20px;
            height: 25px;
            cursor: pointer;
        }

        .redonda {
            border: 1px solid #00C0F3;
            -moz-border-radius: 25px;
            -webkit-border-radius: 25px;
            border-radius: 25px;
            width: 20px;
            height: 20px;
            float: left;
        }

        .linea {
            margin-top: 10px;
            border-bottom: 1px solid #00C0F3;
            width: 113px;
            float: left;
            height: 0px;
        }

        #tabla_recogidas_filter {
            width: 474px;
            margin-top: -44px;
        }

        #albaranes_filtros_fecha_recogida {
            float: left;
            width: 850px;
            margin-left: 515px;
        }



        #listado_buscar_destinatario {
            margin-top: 287px;
        }



        @media screen and (max-width: 1615px) {
            #div_importar_recogidas {
                width: 357px;
            }

            #div_recogidas {
                width: 1151px;
            }

            #tabla_recogidas_filter {
                width: 819px;
                margin-top: -95px;
            }

            #albaranes_filtros_fecha_recogida {
                margin-left: 0px;
                margin-top: 45px;
                margin-bottom: 20px;
            }
        }

        @media screen and (max-width: 1210px) {
            #div_importar_recogidas {
                width: 754px;
            }

            #div_recogidas {
                width: 754px;
            }

            #tabla_recogidas_filter {
                width: 558px;
            }

            #albaranes_filtros_fecha_recogida {
                margin-top: 0px;
            }

            #recogidas_fecha_desde {
                width: 173px !important;
            }

            #recogidas_fecha_hasta {
                width: 173px !important;
            }
        }
    </style>
    <script>
        function toggleInfoContainerOrigen() {
            $('#gestionInfoOrigen .gestionInfoDropdown').toggle();
            $('#gestionInfoOrigen').css("background-color", "transparent");
            $('#gestionInfoOrigen').css("color", "#636365");

            if ($('#gestionInfoOrigen .gestionInfoDropdown').css("display") == "none") {
                $('#mostrar_incidencias').css('height', '270px');
                $('#mostrar_incidencias').scrollTop('9999999');
            } else {
                $('#gestionInfoDestino .gestionInfoDropdown').css("display", "none");
                var childs = $('#gestionInfoOrigen .gestionInfoDropdown').children().length;
                if (childs == 3) {
                    $('#mostrar_incidencias').css('height', '192px');
                    $('#mostrar_incidencias').scrollTop('9999999');
                } else {
                    if (childs == 2) {
                        $('#mostrar_incidencias').css('height', '218px');
                        $('#mostrar_incidencias').scrollTop('9999999');
                    } else {
                        $('#mostrar_incidencias').css('height', '244px');
                        $('#mostrar_incidencias').scrollTop('9999999');
                    }
                }

            }

        };

        function toggleInfoContainerDestino() {
            $('#gestionInfoDestino .gestionInfoDropdown').toggle();
            $('#gestionInfoDestino').css("background-color", "transparent");
            $('#gestionInfoDestino').css("color", "#636365");

            if ($('#gestionInfoDestino .gestionInfoDropdown').css("display") == "none") {
                $('#mostrar_incidencias').css('height', '270px');
                $('#mostrar_incidencias').scrollTop('9999999');
            } else {
                $('#gestionInfoOrigen .gestionInfoDropdown').css("display", "none");
                var childs = $('#gestionInfoDestino .gestionInfoDropdown').children().length;
                if (childs == 3) {
                    $('#mostrar_incidencias').css('height', '192px');
                    $('#mostrar_incidencias').scrollTop('9999999');
                } else {
                    if (childs == 2) {
                        $('#mostrar_incidencias').css('height', '218px');
                        $('#mostrar_incidencias').scrollTop('9999999');
                    } else {
                        $('#mostrar_incidencias').css('height', '244px');
                        $('#mostrar_incidencias').scrollTop('9999999');
                    }
                }
            }
        };

        var email_obligatorio_CLIENTE = "1"; //<php echo $_SESSION["email_obligatorio"]; ?>;

        var centroCosteObligatorio = <?php echo json_encode($centro_coste_obligatorio); ?>;
        var idcliente = <?php echo $_SESSION["idCliente"] ?>;
        var idUsuario = <?php echo $_SESSION["idUsuario"] ?>;
        var etiquetasFiltros = new Array();
        var colores = ["9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a"];

        //CODIGO FRANCISCO
        var codigoDireccionSeleccionada = "";
        //CODIGO FRANCISCO            
        var servicios = <?php echo json_encode($_SESSION['serviciosRecogidas']); ?>;
        var serviciosInternacionales = <?php echo json_encode($_SESSION['serviciosInternacionales']); ?>;
        var serviciosInternacionalesPaises = <?php echo json_encode($_SESSION['serviciosInternacionalesPaises']); ?>;

        var canalizaciones = new Array();
        var agencias = new Array();
        var poblaciones = new Array();
        var canalizacionesRecogidas = new Array();
        var paises = new Array();
        var departamentos = <?php echo json_encode($_SESSION['departamentos']); ?>;
        var direccionesDestino = <?php echo json_encode($_SESSION['direccionesOrigen']); ?>;
        var direccionesHabituales = new Array();
        var departamentoObligatorio = <?php echo $_SESSION['departamentoObligatorio']; ?>;


        var tipo_cliente = "<?php echo $_SESSION["tipoCliente"]; ?>";



        /***********************************************************
         * 
         *          FRANC WIDEX 17/06/2020
         *
         *********************************************************/

        if ((idcliente == "17170" && idUsuario != "24") || idcliente == "34203" || idcliente == "34204" || idcliente == "34205" || idcliente == "34206" || idcliente == "34207" || idcliente == "34208" || idcliente == "34209" || idcliente == "34210" || idcliente == "34211") {
            departamentoObligatorio = '1';
        }


        //*****************************************************************


        var rutaPredeterminada = 6; //<php echo $_SESSION['rutaPredeterminada']; ?>;
        var departamentoLigado = "<?php echo $_SESSION["idDepartamento"]; ?>";
        var datosOrigen = "<?php echo $_SESSION["datosOrigen"]; ?>";
        var canalizacionesRecogidas = <?php echo json_encode($_SESSION['canalizacionesRecogidas']); ?>;
        var permisoForzarRecogidaContacto = "<?php echo $_SESSION["permisoForzarRecogidaContacto"]; ?>";
        var idDireccionHabitual = "<?php echo $_SESSION["idDireccionHabitual"]; ?>";

        var permisoForzarOrigenRecogida = "<?php echo $_SESSION["permisoForzarOrigenRecogida"]; ?>";
        var forzarRecogidaPais = "ESPAÑA"
        var forzarRecogidaRemitente = "<?php echo $_SESSION["forzarRecogidaRemitente"]; ?>";
        var forzarRecogidaCodigoPostal = "<?php echo $_SESSION["forzarRecogidaCodigoPostal"]; ?>";
        var forzarRecogidaPoblacion = "<?php echo $_SESSION["forzarRecogidaPoblacion"]; ?>";
        var forzarRecogidaDireccion = "<?php echo $_SESSION["forzarRecogidaDireccion"]; ?>";
        var forzarRecogidaTelefono = "<?php echo $_SESSION["forzarRecogidaTelefono"]; ?>";
        var forzarRecogidaContacto = "<?php echo $_SESSION["forzarRecogidaContacto"]; ?>";
        var forzarRecogidaEmail = "<?php echo $_SESSION["forzarRecogidaEmail"]; ?>";
        var forzarRecogidaObservaciones = "<?php echo $_SESSION["forzarRecogidaObservaciones"]; ?>";




        var servicioInternacionalPredeterminado = "<?php echo $_SESSION["servicioInternacionalPredeterminado"]; ?>";




        /********************************************************************************************
         *
         *										NUEVA RECOGIDA
         *
         ********************************************************************************************/
        var nuevaRecogidaIdDireccionDestino = 0;
        var nuevaRecogidaIdRuta = rutaPredeterminada;
        var nuevaRecogidaIdAgenciaOrigen = "";
        var nuevaRecogidaIdZonaOrigen = "";
        var nuevaRecogidaKmsOrigen = 0;
        var nuevaRecogidaIdAgenciaDestino = "";
        var nuevaRecogidaIdZonaDestino = "";
        var nuevaRecogidaKmsDestino = 0;
        var nuevaRecogidaDepartamento = "";
        var nuevaRecogidaCodigoDestinatario = "";
        var nuevaRecogidaDestinatario = "";
        var nuevaRecogidaCp = "";
        var nuevaRecogidaPoblacion = "";
        var nuevaRecogidaDireccion = "";
        var nuevaRecogidaTelefono = "";
        var nuevaRecogidaMovil = "";
        var nuevaRecogidaEmail = "";
        var nuevaRecogidaPais = "ESPAÑA";
        var nuevaRecogidaCodigoRemitente = "";
        var nuevaRecogidaRemitente = "";
        var nuevaRecogidaCpOrigen = "";
        var nuevaRecogidaPoblacionOrigen = "";
        var nuevaRecogidaDireccionOrigen = "";
        var nuevaRecogidaTelefonoOrigen = "";
        var nuevaRecogidaEmailOrigen = "";
        var nuevaRecogidaContacto = "";
        var nuevaRecogidaPaisOrigen = "ESPAÑA";
        var nuevoEnvioIdProvincia = "";

        var nuevaRecogidaDia = <?php echo date("d") ?>;
        var nuevaRecogidaMes = <?php echo date("m") ?>;
        var nuevaRecogidaAno = <?php echo date("Y") ?>;
        var diaActual = <?php echo date("d") ?>;
        var mesActual = <?php echo date("m") ?>;
        var anoActual = <?php echo date("Y") ?>;
        var tagsMin = <?php echo $_SESSION["tagsMin"]; ?>;
        var paisOrigenAnterior = "";
        var paisDestinoAnterior = "";
        var nuevaRecogidaEtiquetas = new Array();


        /*
         * CAMBIOS RECOGIDAS FRANCISCO
         * 
         */
        var kmsRecogida = 0;
        var AdeudoFueraZona = 0;
        var cobrarKM = 0;
        var cobrarZona = 0;
        /*
         * 
         */



        var nuevaRecogidaIdDireccionExterno = 0;


        var contador_widex = 0; // WIDEX




        /**************************************************************
         *				INPUTS FECHAS
         ***************************************************************/

        function cargarTodosPaises() {
            $.ajax({
                url: 'cargar_todos_paises.php',
                success: function (response) {
                    paises = response;
                    limpiar_formulario_nueva_recogida();
                },
                dataType: "json"
            });
        }
        /****************************************************************************
         CARGO TODAS LAS AGENCIAS Y LAS GUARDO EN UN ARRAY
         *****************************************************************************/
        function cargarTodasAgencias() {
            $.ajax({
                url: 'cargar_todas_agencias.php',
                success: function (response) {
                    agencias = response;
                },
                dataType: "json"
            });
        }
        /****************************************************************************
         CARGO TODAS LAS POBLACIONES Y LAS GUARDO EN UN ARRAY
         *****************************************************************************/
        function cargarTodasPoblaciones() {
            $.ajax({
                url: 'cargar_todas_poblaciones.php',
                success: function (response) {
                    poblaciones = response;
                },
                dataType: "json"
            });
        }

        /****************************************************************************
         CARGO TODAS LAS CANALIZACIONES Y LAS GUARDO EN UN ARRAY
         *****************************************************************************/
        function cargarTodasCanalizaciones() {
            $.ajax({
                url: 'cargar_todas_canalizaciones.php',
                success: function (response) {
                    canalizaciones = response;
                    cargarTodosPaises();
                },
                dataType: "json"
            });
        }

        /**************************************************************
         *				SCROLLS MENUS
         ***************************************************************/
        function nueva_recogida_scroll(margen, comprobar) {
            var margenActual = parseInt(document.getElementById('nueva_recogida_paso').style.marginLeft);
            var mover = false;
            if (comprobar == false) {
                mover = true;
            } else if (comprobar == true && margen > margenActual) {
                mover = true;
            }
            if (mover == true) {

                var emailComparar = nuevaRecogidaEmailOrigen;
                var error79 = "";


                if ((email_obligatorio_CLIENTE == 1 || email_obligatorio_CLIENTE == "1") && error79 == "") {
                    expr = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                    if (!expr.test(emailComparar) || emailComparar.trim().length == 0) {
                        if (margen != 0) {
                            error79 = "-El email de destino indicado es incorrecto\n-El campo email no puede estar vacio.\n";
                            Swal.fire({
                                text: error79
                            });
                            error = "-"
                        }
                    }
                }

                if (error79 == "") {
                    var error = "";
                    if (margen == 0) {


                        buscar_remitente_nueva_recogida('', 'listado_buscar_destinatario');


                        if (nuevaRecogidaRemitente.trim().length == 0) {
                            document.getElementById('nueva_recogidas_resumen_origen').innerHTML = "..";
                        }
                        document.getElementById('nueva_recogidas_resumen_destino').innerHTML = "..";
                        document.getElementById('nueva_recogidas_resumen_servicio').innerHTML = "..";
                        document.getElementById('nueva_recogidas_resumen_peso').innerHTML = "..";
                        document.getElementById('nueva_recogida_paso_origen_bola').style.cursor = "default";
                        document.getElementById('nueva_recogida_paso_destino_bola').style.cursor = "default";
                        document.getElementById('nueva_recogida_paso_servicio_bola').style.cursor = "default";
                        document.getElementById('nueva_recogida_paso_dimensiones_bola').style.cursor = "default";
                        document.getElementById('nueva_recogida_paso_servicio_bola').style.background = "#FFF";
                        document.getElementById('nueva_recogida_paso_servicio_texto').style.fontFamily = 'cuerpo';
                        document.getElementById('nueva_recogida_paso_dimensiones_bola').style.background = "#FFF";
                        document.getElementById('nueva_recogida_paso_dimensiones_texto').style.fontFamily = 'cuerpo';
                        document.getElementById('nueva_recogida_paso_origen_bola').style.background = "#00C0F3";
                        document.getElementById('nueva_recogida_paso_origen_texto').style.fontFamily = 'negrita', 'negritaIE';
                        document.getElementById('nueva_recogida_paso_destino_bola').style.background = "#FFF";
                        document.getElementById('nueva_recogida_paso_destino_texto').style.fontFamily = 'cuerpo';
                        document.getElementById('nueva_recogida_resumen_mas_info').style.display = "none";
                    } else if (margen == -496) {
                        if (idcliente == "4668" || idcliente == "4669") {
                            expr = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                            if (!expr.test(emailComparar) || emailComparar.trim().length == 0) {
                                error79 = "-El email de origen indicado es incorrecto\n-El campo email no puede estar vacio.\n";
                                Swal.fire({
                                    text: error79
                                });
                                error = "-";
                            } else if (nuevaRecogidaContacto.trim() == "") {
                                error79 = "-El campo persona de contacto (origen) es obligatorio.\n";
                                Swal.fire({
                                    text: error79
                                });
                                error = "-";
                            } else if (nuevaRecogidaTelefonoOrigen.trim() == "") {
                                error79 = "-El campo telefono (origen) es obligatorio.\n";
                                Swal.fire({
                                    text: error79
                                });
                                error = "-";
                            }
                        }
                        if (nuevaRecogidaRemitente.trim().length == 0 || nuevaRecogidaCpOrigen.trim().length == 0 || nuevaRecogidaPoblacionOrigen.trim().length == 0 || nuevaRecogidaDireccionOrigen.trim().length == 0) {
                            error = error + "Debe seleccionar un destinatario, código postal, población y dirección de origen\n";
                        } else {
                            if (nuevaRecogidaIdAgenciaOrigen.trim().length == 0 || nuevaRecogidaIdZonaOrigen.trim().length == 0) {
                                error = error + "La recogida no ha podido ser enrutado correctamente, por favor, vuelva a introducir el código postal e indique la población correctamente en el origen.\n";
                            }
                        }

                        if (nuevaRecogidaPais != 'ESPAÑA') {
                            if (nuevaRecogidaEmail == '') {
                                error = error + "Para recogidas internacionales es obligatorio indicar el email.\n";
                            }
                        }

                        if (nuevaRecogidaPaisOrigen != 'ESPAÑA') {
                            if (nuevaRecogidaEmailOrigen == '') {
                                error = error + "Para recogidas internacionales es obligatorio indicar el email.\n";
                            }
                        }

                        if (error == "") {
                            document.getElementById('nueva_recogidas_resumen_destino').innerHTML = "..";
                            document.getElementById('nueva_recogidas_resumen_servicio').innerHTML = "..";
                            document.getElementById('nueva_recogidas_resumen_peso').innerHTML = "..";
                            var encontrada = false;
                            if (nuevaRecogidaIdDireccionDestino != 0 && document.getElementById('datos_destinatario').style.display == "none") {
                                var i = 0;
                                var remitente = "";
                                var direccion = "";
                                var poblacion = "";
                                var cp = "";
                                while (i < direccionesDestino.length && encontrada == false) {
                                    if (nuevaRecogidaIdDireccionDestino == direccionesDestino[i][0]) {
                                        encontrada = true;
                                        nuevaRecogidaDestinatario = direccionesDestino[i][1];
                                        nuevaRecogidaCp = direccionesDestino[i][2];
                                        nuevaRecogidaPoblacion = direccionesDestino[i][3];
                                        nuevaRecogidaDireccion = direccionesDestino[i][4];
                                        nuevaRecogidaTelefono = direccionesDestino[i][5];
                                        nuevaRecogidaEmail = direccionesDestino[i][6];
                                        nuevaRecogidaPais = direccionesDestino[i][8].toUpperCase();
                                        nuevaRecogidaIdDireccionDestino = direccionesDestino[i][0];
                                        canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');
                                    }
                                    i = i + 1;
                                }
                            } else if (document.getElementById('datos_destinatario').style.display == "block") {
                                encontrada = true;
                            }
                            if (encontrada == true && idcliente != '17170') { //WIDEX
                                var html = "";
                                html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                                html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_destino();" onmousemove="mostrar_title(\'Editar destino\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                                html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                                html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + nuevaRecogidaCp + ' ' + nuevaRecogidaPoblacion + '</div>';
                                document.getElementById('nueva_recogidas_resumen_destino').innerHTML = html
                                html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + nuevaRecogidaCp + ' ' + nuevaRecogidaPoblacion + '</div>';
                                document.getElementById('nueva_recogidas_resumen_destino_resumen').innerHTML = html;
                            }







                            /************************************
                             *        WIDEX COVID 19  23/03/20
                             ************************************/


                            if (idcliente == '17170') {
                                if (contador_widex == 0) {
                                    nuevaRecogidaDestinatario = '';
                                    nuevaRecogidaCp = '';
                                    nuevaRecogidaPoblacion = '';
                                    nuevaRecogidaDireccion = '';
                                    nuevaRecogidaTelefono = '';
                                    nuevaRecogidaEmail = '';
                                    nuevaRecogidaMovil = '';
                                    nuevaRecogidaPais = '';
                                    nuevaRecogidaIdDireccionDestino = '';
                                } else {
                                    if (nuevaRecogidaDestinatario != '') {
                                        var html = "";
                                        html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                                        html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_destino();" onmousemove="mostrar_title(\'Editar destino\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'

                                        html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                                        html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + nuevaRecogidaCp + ' ' + nuevaRecogidaPoblacion + '</div>';
                                        document.getElementById('nueva_recogidas_resumen_destino').innerHTML = html

                                        html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                                        html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                                        html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + nuevaRecogidaCp + ' ' + nuevaRecogidaPoblacion + '</div>';
                                        document.getElementById('nueva_recogidas_resumen_destino_resumen').innerHTML = html;
                                    }
                                }
                            }


                            contador_widex = contador_widex + 1;

                            //********************************************************






                            document.getElementById('nueva_recogidas_resumen_servicio').innerHTML = "..";
                            document.getElementById('nueva_recogidas_resumen_peso').innerHTML = "..";
                            document.getElementById('nueva_recogida_paso_servicio_bola').style.cursor = "default";
                            document.getElementById('nueva_recogida_paso_dimensiones_bola').style.cursor = "default";
                            document.getElementById('nueva_recogida_paso_servicio_bola').style.background = "#FFF";
                            document.getElementById('nueva_recogida_paso_servicio_texto').style.fontFamily = 'cuerpo';
                            document.getElementById('nueva_recogida_paso_dimensiones_bola').style.background = "#FFF";
                            document.getElementById('nueva_recogida_paso_dimensiones_texto').style.fontFamily = 'cuerpo';
                            document.getElementById('nueva_recogida_paso_destino_bola').style.cursor = "default";
                            document.getElementById('nueva_recogida_paso_origen_bola').style.cursor = "pointer";
                            document.getElementById('nueva_recogida_paso_origen_texto').style.fontFamily = 'cuerpo';
                            document.getElementById('nueva_recogida_paso_destino_bola').style.background = "#00C0F3";
                            document.getElementById('nueva_recogida_paso_destino_texto').style.fontFamily = 'negrita', 'negritaIE';
                            document.getElementById('nueva_recogida_resumen_mas_info').style.display = "none";
                            setTimeout(function () {
                                $("#boton_nueva_recogida_siguiente_destino").focus();
                            }, 550);
                        }
                    } else if (margen == -992) {
                        if (nuevaRecogidaPais.trim().length == 0 || nuevaRecogidaDestinatario.trim().length == 0 || nuevaRecogidaCp.trim().length == 0 || nuevaRecogidaPoblacion.trim().length == 0 || nuevaRecogidaDireccion.trim().length == 0) {
                            error = error + "Debe rellenar un país, destinatario, código postal, población y dirección de destino.\n";
                        } else {
                            if (nuevaRecogidaIdAgenciaDestino.trim().length == 0 || nuevaRecogidaIdZonaDestino.trim().length == 0) {
                                error = error + "La recogida no ha podido ser enrutada correctamente, por favor, vuelva a introducir el código postal e indique la población correctamente en el destino.\n";
                            }
                        }
                        if (nuevaRecogidaPaisOrigen != 'ESPAÑA') {
                            if (nuevaRecogidaEmailOrigen == '') {
                                error = error + "Para recogidas internacionales es obligatorio indicar el email.\n";
                            }
                        }
                        if (nuevaRecogidaPais != 'ESPAÑA') {
                            if (nuevaRecogidaEmail == '') {
                                error = error + "Para recogidas internacionales es obligatorio indicar el email.\n";
                            }
                        }
                        if (error == "") {
                            redias();
                            document.getElementById('nueva_recogidas_resumen_peso').innerHTML = "..";
                            document.getElementById('nueva_recogida_paso_destino_bola').style.cursor = "pointer";
                            document.getElementById('nueva_recogida_paso_destino_texto').style.fontFamily = 'cuerpo';
                            document.getElementById('nueva_recogida_paso_servicio_bola').style.background = "#00C0F3";
                            document.getElementById('nueva_recogida_paso_servicio_texto').style.fontFamily = 'negrita', 'negritaIE';
                            document.getElementById('nueva_recogida_paso_dimensiones_bola').style.background = "#FFF";
                            document.getElementById('nueva_recogida_paso_dimensiones_texto').style.fontFamily = 'cuerpo';
                            document.getElementById('nueva_recogida_resumen_mas_info').style.display = "none";
                            var combo = document.getElementById('nueva_recogida_servicio');
                            document.getElementById('nueva_recogidas_resumen_servicio_resumen').innerHTML = combo.options[combo.selectedIndex].text;
                            document.getElementById('nueva_recogidas_resumen_servicio').innerHTML = combo.options[combo.selectedIndex].text;
                            setTimeout(function () {
                                $("#botonIdSiguienteRecogida").focus();
                            }, 550);
                            $("#nueva_recogida_servicio").change(function () {
                                if ($("#nueva_recogida_servicio option:selected").val() == "3500" || $("#nueva_recogida_servicio option:selected").val() == "3600") {

                                    avisarBajoCotizacion = 1;
                                }
                            })

                            $("#nueva_recogida_formulario_servicio").change(function () {
                                if ($("#nueva_recogida_formulario_servicio option:selected").val() == "3500" || $("#nueva_recogida_formulario_servicio option:selected").val() == "3600") {

                                    avisarBajoCotizacion = 1;
                                }
                            })
                        }
                    } else if (margen == -1488) {

                        console.log("calculamos festivos en origen");
                        var parametros = {
                            "cp": nuevaRecogidaCpOrigen,
                            "fecha": nuevaRecogidaAno + "-" + nuevaRecogidaMes + "-" + nuevaRecogidaDia
                        };
                        $.ajax({
                            url: 'consultaFestivo.php',
                            data: parametros,
                            type: 'get',
                            dataType: "json",
                            success: function (response) {
                                if (response[0].data > 0) {

                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Advertencia',
                                        text: 'Es festivo en la población de origen de la recogida en la fecha indicada. Por favor, indique otra fecha para que la recogida pueda realizarse'
                                    }).then((result) => {
                                        nueva_recogida_scroll(-992, true);
                                        return;
                                    });
                                }
                            }
                        });

                        //virus
                        var continuar = true;
                        if (nuevaRecogidaPais != 'ESPAÑA') {
                            if (nuevaRecogidaEmail == '') {
                                error = error + "Para recogidas internacionales es obligatorio indicar el email.\n";
                            }
                        }

                        if (nuevaRecogidaPaisOrigen != 'ESPAÑA') {
                            if (nuevaRecogidaEmailOrigen == '') {
                                error = error + "Para recogidas internacionales es obligatorio indicar el email.\n";
                            }
                        }
                        var parametros = {
                            "cp": nuevaRecogidaCp,
                            "pais": nuevaRecogidaPais
                        };
                        $.ajax({
                            data: parametros,
                            url: 'consulta_restricciones_coronavirus.php?recogida=1',
                            type: 'post',
                            async: false,
                            success: function (response) {
                                if (response == "exisite") {
                                    //error = "Ante la actual situación provocada por el brote de COVID-19 y siguiendo los consejos de las autoridades sanitarias, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                                    error = "Ante la actual situación meteorologica, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                                    virus = true;
                                    //alert(error);
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Advertencia',
                                        text: error
                                    });
                                    //nuevo_envio_formulario_scroll(-1508);
                                    continuar = continuar && false;
                                } else {
                                    continuar = continuar && true;
                                }
                            }
                        });

                        var parametros = {
                            "cp": nuevaRecogidaCpOrigen,
                            "pais": nuevaRecogidaPaisOrigen
                        };
                        $.ajax({
                            data: parametros,
                            url: 'consulta_restricciones_coronavirus.php?recogida=1',
                            type: 'post',
                            async: false,
                            success: function (response) {
                                if (response == "exisite") {
                                    //error = "Ante la actual situación provocada por el brote de COVID-19 y siguiendo los consejos de las autoridades sanitarias, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                                    error = "Ante la actual situación meteorologica, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                                    virus = true;
                                    //alert(error);
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Advertencia',
                                        text: error
                                    });
                                    continuar = continuar && false;
                                } else {
                                    continuar = continuar && true;
                                }
                            }
                        });

                        if (continuar) {
                            if (departamentoObligatorio == 1 && nuevaRecogidaDepartamento == "") {
                                error = error + "Debe indicar un departamento obligatoriamente.\n";
                            }
                            if (centroCosteObligatorio[0] == "1" && global_centroDeCoste === "") {
                                error = error + "Es obligatorio informar del centro de coste.\n";
                            }
                            if (recogida_horario1_desde1 == "" || recogida_horario1_desde2 == "" || recogida_horario1_hasta1 == "" || recogida_horario1_hasta2 == "" || recogida_horario1_desde1 == undefined || recogida_horario1_desde2 == undefined || recogida_horario1_hasta1 == undefined || recogida_horario1_hasta2 == undefined) {
                                error = error + "Es obligatorio indicar una fecha de recogida.\n";
                            }
                            var ttipo = $("#nueva_recogida_servicio option:selected").attr("tipo");
                            if (ttipo == "paleteria" && nuevaRecogidaTelefonoOrigen == "") {
                                error = error + "Para recogidas con servicio paleteria es obligatorio indicar el telefono.";
                                nueva_recogida_scroll(-496, true);
                            }
                            if (error == "") {
                                editar_resumen_peso_bultos();
                                //FECHA PREVISTA DE ENTREGA
                                //FECHA PREVISTA DE ENTREGA
                                var servicio = $("#nueva_recogida_servicio option:selected").val();
                                var cpp = nuevaRecogidaCp;
                                var pais = nuevaRecogidaPais;
                                if (pais == "PORTUGAL") {
                                    pais = "PT";
                                } else if (pais == "ESPAÑA") {
                                    pais = "ES";
                                }
                                var sabado = $("#nueva_recogida_sabado").prop("checked");
                                if (sabado == false) {
                                    sabado = "N";
                                } else {
                                    sabado = "S";
                                }
                                //var tempfecha = $("#nuevo_envio_fecha").val().split("/");
                                var fecha = nuevaRecogidaAno + "-" + nuevaRecogidaMes + "-" + nuevaRecogidaDia;
                                $.ajax({
                                    url: 'fechaPrevistaEntrega.php?cp_destino=' + cpp + '&servicio=' + servicio + '&fechaOrigen=' + fecha + '&pais=' + pais + '&sabado=' + sabado + '&zona=' + nuevaRecogidaIdZonaDestino,
                                    type: 'get',
                                    async: false,
                                    success: function (response) {
                                        console.log("viene respuesta: ", response);

                                        if (response != "false") {
                                            if (response == "NO") {
                                                Swal.fire({
                                                    text: "Servicio no disponible para esta población."
                                                });
                                                $("#visorFechaPrevistaEntregaWZR").fadeOut(400);
                                                //nuevo_envio_scroll(-496, true);
                                                $("#botonIdSiguienteRecogida").attr("disabled", "disabled");
                                            } else if (response == "CONSULTAR") {
                                                $("#visorFechaPrevistaEntregaWZR").fadeIn(400);
                                                $("#divFechaPrevistaEntregaWZR").html("Consultar");
                                                $("#textoVisorFechaPrevistaEntregaWZR").html("Fecha prevista de entrega");
                                                $("#botonIdSiguienteRecogida").removeAttr("disabled", "disabled");
                                            } else {
                                                $("#visorFechaPrevistaEntregaWZR").fadeIn(400);
                                                $("#divFechaPrevistaEntregaWZR").html(response);
                                                $("#textoVisorFechaPrevistaEntregaWZR").html("Fecha prevista de entrega");
                                                $("#botonIdSiguienteRecogida").removeAttr("disabled", "disabled");
                                            }

                                            document.getElementById('nueva_recogida_paso_servicio_bola').style.cursor = "pointer";
                                            document.getElementById('nueva_recogida_paso_servicio_texto').style.fontFamily = 'cuerpo';
                                            document.getElementById('nueva_recogida_paso_dimensiones_bola').style.background = "#00C0F3";
                                            document.getElementById('nueva_recogida_paso_dimensiones_texto').style.fontFamily = 'negrita', 'negritaIE';
                                            document.getElementById('nueva_recogida_resumen_mas_info').style.display = "block";
                                            setTimeout(function () {
                                                $("#boton_nueva_recogida_siguiente_contenido").focus();
                                            }, 550);
                                        } else {
                                            $.ajax({
                                                url: 'fechaPrevistaEntrega_inteternacional.php?pais=' + pais,
                                                type: 'get',
                                                success: function (response) {
                                                    if (response != "false") {
                                                        $("#visorFechaPrevistaEntregaWZR").fadeIn(400);
                                                        $("#divFechaPrevistaEntregaWZR").html(response + " dias");
                                                        $("#textoVisorFechaPrevistaEntregaWZR").html("Transito habitual");
                                                        document.getElementById('nueva_recogida_paso_servicio_bola').style.cursor = "pointer";
                                                        document.getElementById('nueva_recogida_paso_servicio_texto').style.fontFamily = 'cuerpo';
                                                        document.getElementById('nueva_recogida_paso_dimensiones_bola').style.background = "#00C0F3";
                                                        document.getElementById('nueva_recogida_paso_dimensiones_texto').style.fontFamily = 'negrita', 'negritaIE';
                                                        document.getElementById('nueva_recogida_resumen_mas_info').style.display = "block";
                                                    } else {
                                                        $("#visorFechaPrevistaEntregaWZR").fadeOut(400);
                                                        document.getElementById('nueva_recogida_paso_servicio_bola').style.cursor = "pointer";
                                                        document.getElementById('nueva_recogida_paso_servicio_texto').style.fontFamily = 'cuerpo';
                                                        document.getElementById('nueva_recogida_paso_dimensiones_bola').style.background = "#00C0F3";
                                                        document.getElementById('nueva_recogida_paso_dimensiones_texto').style.fontFamily = 'negrita', 'negritaIE';
                                                        document.getElementById('nueva_recogida_resumen_mas_info').style.display = "block";
                                                    }
                                                }
                                            });
                                        }
                                    }
                                });
                            }
                        }
                    }
                }
                if (error == "") {
                    $("#nueva_recogida_paso").animate({
                        marginLeft: margen + "px"
                    }, 500);
                } else {
                    if (error != "-") {
                        Swal.fire({
                            text: error
                        });
                    }
                }
            }
        }

        function nueva_recogida_scroll_resumen(margen) {

            //comprobamos cositas! (COVID o temporales)
            //virus
            var continuar = true;
            var parametros = {
                "cp": nuevaRecogidaCpOrigen,
                "pais": nuevaRecogidaPais
            };
            $.ajax({
                data: parametros,
                url: 'consulta_restricciones_coronavirus.php?recogida=1',
                type: 'post',
                async: false,
                success: function (response) {
                    if (response == "exisite") {
                        //error = "Ante la actual situación provocada por el brote de COVID-19 y siguiendo los consejos de las autoridades sanitarias, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                        error = "Ante la actual situación meteorologica, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                        virus = true;
                        //alert(error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Advertencia',
                            text: error
                        });
                        //nuevo_envio_formulario_scroll(-1508);
                        continuar = continuar && false;
                    } else {
                        continuar = continuar && true;
                    }
                }
            });

            var parametros = {
                "cp": nuevaRecogidaCp,
                "pais": nuevaRecogidaPais
            };
            $.ajax({
                data: parametros,
                url: 'consulta_restricciones_coronavirus.php?recogida=1',
                type: 'post',
                async: false,
                success: function (response) {
                    if (response == "exisite") {
                        //error = "Ante la actual situación provocada por el brote de COVID-19 y siguiendo los consejos de las autoridades sanitarias, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                        error = "Ante la actual situación meteorologica, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                        virus = true;
                        //alert(error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Advertencia',
                            text: error
                        });
                        continuar = continuar && false;
                    } else {
                        continuar = continuar && true;
                    }
                }
            });

            if (continuar) {
                //CAPTURO LAS COORDENADAS DEL ORIGEN Y DEL DESTINO
                var parametros = {
                    "remitente": nuevaRecogidaRemitente,
                    "cpOrigen": nuevaRecogidaCpOrigen,
                    "poblacionOrigen": nuevaRecogidaPoblacionOrigen,
                    "direccionOrigen": nuevaRecogidaDireccionOrigen,
                    "destinatario": nuevaRecogidaDestinatario,
                    "cpDestino": nuevaRecogidaCp,
                    "poblacionDestino": nuevaRecogidaPoblacion,
                    "direccionDestino": nuevaRecogidaDireccion
                };
                var cporigen = nuevaRecogidaCpOrigen;
                var poblacionOrigen = nuevaRecogidaPoblacionOrigen;
                var direccionOrigen = nuevaRecogidaDireccionOrigen;
                var cpdestino = nuevaRecogidaCp;
                var poblacionDestino = nuevaRecogidaPoblacion;
                var direccionDestino = nuevaRecogidaDireccion;
                $.ajax({
                    data: parametros,
                    url: 'cargar_coordenadas.php',
                    type: 'post',
                    success: function (response) {
                        if (response[0][0] == true) {
                            var latitud = parseFloat(response[0][1]);
                            var longitud = parseFloat(response[0][2]);
                            var dir = {
                                lat: latitud,
                                lng: longitud
                            };
                            //nuevo mapas FCO
                            mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
                            var map = new mapboxgl.Map({
                                container: 'mapa_origen',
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

                            if (response[0][3] == "ROOFTOP" || response[0][3] == "RANGE_INTERPOLATED") {
                                document.getElementById('mapa_origen').style.height = "190px";
                                document.getElementById('mapa_origen_posicion_orientativa').style.display = "none";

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
                                document.getElementById('mapa_origen').style.height = "145px";
                                document.getElementById('mapa_origen_posicion_orientativa').style.display = "block";
                            }
                        } else {
                            var actualizarCoordenada = response[0][1];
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
                                                container: 'mapa_origen',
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
                                            if (parseInt(coordenadas2.features[j].relevance) == 1 && actualizarCoordenada == true) {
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
                                            document.getElementById('mapa_origen').style.height = "190px";
                                            document.getElementById('mapa_origen_posicion_orientativa').style.display = "none";
                                            var html = "";
                                            html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                            html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                            document.getElementById('mapa_origen').innerHTML = html;
                                        }
                                    }
                                    if (fallo) {
                                        document.getElementById('mapa_origen').style.height = "190px";
                                        document.getElementById('mapa_origen_posicion_orientativa').style.display = "none";
                                        var html = "";
                                        html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                        html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                        document.getElementById('mapa_origen').innerHTML = html;
                                    }
                                },
                                dataType: "json"
                            });
                        }
                        if (response[1][0] == true) {
                            var latitud = parseFloat(response[1][1]);
                            var longitud = parseFloat(response[1][2]);
                            var dir = {
                                lat: latitud,
                                lng: longitud
                            };
                            mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
                            var map = new mapboxgl.Map({
                                container: 'mapa_destino',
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

                            if (response[1][3] == "ROOFTOP" || response[1][3] == "RANGE_INTERPOLATED") {
                                document.getElementById('mapa_destino').style.height = "190px";
                                document.getElementById('mapa_destino_posicion_orientativa').style.display = "none";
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
                                document.getElementById('mapa_destino').style.height = "145px";
                                document.getElementById('mapa_destino_posicion_orientativa').style.display = "block";
                            }
                        } else {
                            document.getElementById('mapa_destino').style.height = "190px";
                            document.getElementById('mapa_destino_posicion_orientativa').style.display = "none";
                            var actualizarCoordenada = response[1][1];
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
                                        if (parseFloat(coordenadas2.features[j].relevance) > 0.7) {
                                            //cojo los valores de longitud y latitud
                                            latitud = coordenadas2.features[j].geometry.coordinates[1];
                                            longitud = coordenadas2.features[j].geometry.coordinates[0];
                                            mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
                                            var map = new mapboxgl.Map({
                                                container: 'mapa_destino',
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
                                            if (parseInt(coordenadas2.features[j].relevance) == 1 && actualizarCoordenada == true) {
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
                                            document.getElementById('mapa_destino').style.height = "190px";
                                            document.getElementById('mapa_destino_posicion_orientativa').style.display = "none";
                                            var html = "";
                                            html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                            html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                            document.getElementById('mapa_destino').innerHTML = html;
                                        }
                                    }
                                    if (fallo) {
                                        document.getElementById('mapa_destino').style.height = "190px";
                                        document.getElementById('mapa_destino_posicion_orientativa').style.display = "none";
                                        var html = "";
                                        html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                        html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                        document.getElementById('mapa_destino').innerHTML = html;
                                    }
                                },
                                dataType: "json"
                            });
                        }
                        $("#nueva_recogida_pasos").animate({
                            marginLeft: margen + "px"
                        }, 500);

                    },
                    dataType: "json"
                });
            }

        }

        function guardarCoordenadas(dir, cp, poblacion, lon, lat) {
            var parametros = {
                "direccion": dir,
                "cp": cp,
                "poblacion": poblacion,
                "lon": lon,
                "lat": lat
            };
            $.ajax({
                data: parametros,
                url: 'actualizar_coordenadas.php',
                type: 'post',
                success: function (response) {

                }
            });
        }

        function nueva_recogida_formulario_scroll(margen) {
            if (margen == 0) {
                document.getElementById('boton_nueva_recogida_formulario_origen_no').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_destino_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_otros_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_tags_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_destino_no').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_otros_no').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_origen_si').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_tags_no').style.display = "block";
            } else if (margen == -754) {
                document.getElementById('boton_nueva_recogida_formulario_origen_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_destino_no').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_otros_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_tags_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_destino_si').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_otros_no').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_origen_no').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_tags_no').style.display = "block";
            } else if (margen == -1508) {
                document.getElementById('boton_nueva_recogida_formulario_origen_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_destino_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_otros_no').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_tags_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_destino_no').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_otros_si').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_origen_no').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_tags_no').style.display = "block";
            } else if (margen == -2262) {
                document.getElementById('boton_nueva_recogida_formulario_origen_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_destino_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_otros_si').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_tags_no').style.display = "none";
                document.getElementById('boton_nueva_recogida_formulario_destino_no').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_otros_no').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_origen_no').style.display = "block";
                document.getElementById('boton_nueva_recogida_formulario_tags_si').style.display = "block";
            }
            $("#nueva_recogida_formulario_paso").animate({
                marginLeft: margen + "px"
            }, 500);
        }
        /**************************************************************
         *				DEPARTAMENTOS
         ***************************************************************/
        function buscar_departamento(buscar, origen) {
            var n = buscar.trim().length;
            var html = "";
            if (departamentos.length > 0) {
                if (n > 0) {
                    for (i = 0; i < departamentos.length; i++) {
                        if (departamentos[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || departamentos[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_departamento(" + i + ", '" + origen + "')\">" + departamentos[i][1] + " - " + departamentos[i][2] + "</div>"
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
        }



        /*********************************************
         *           GI-103  WIDEX 04/05/2022
         * ******************************************/

        function intro_departamento(origen) {
            var departamento = '';

            if (origen == "listado_buscar_departamento") {
                departamento = document.getElementById('nueva_recogida_departamento_nombre').value;
            } else if (origen == "listado_formulario_buscar_departamento") {
                departamento = document.getElementById('nueva_recogida_formulario_departamento_nombre').value;
            }


            var html = "";
            if (departamentos.length > 0 && departamento.trim().length > 0) {

                var encontrados = 0;
                var num = 0;

                for (i = 0; i < departamentos.length; i++) {
                    if (departamentos[i][2].toUpperCase().indexOf(departamento.toUpperCase()) != -1 || departamentos[i][1].toUpperCase().indexOf(departamento.toUpperCase()) != -1) {
                        num = i;
                        encontrados = encontrados + 1;
                    }
                }

                if (encontrados == 1) {
                    seleccionar_departamento(num, origen);
                } else {
                    document.getElementById(origen).style.display = 'none';
                }
            }
        }
        /****************************************** */



        function seleccionar_departamento(num, origen) {
            var codigo = departamentos[num][1];
            var nombre = departamentos[num][2];
            if (origen == "listado_buscar_departamento") {
                document.getElementById('nueva_recogida_departamento_nombre').value = nombre;
                nuevaRecogidaDepartamento = codigo;
                document.getElementById('nueva_recogida_referencia').focus();
            } else if (origen == "listado_formulario_buscar_departamento") {
                document.getElementById('nueva_recogida_formulario_departamento_nombre').value = nombre;
                nuevaRecogidaDepartamento = codigo;
                document.getElementById('nueva_recogida_formulario_referencia').focus();
            } else if (origen == "listado_consolidar_recogida_buscar_departamento") {
                document.getElementById('consolidar_recogida_departamento').value = codigo;
                document.getElementById('consolidar_recogida_dpt_texto').innerHTML = codigo + " - " + nombre;
                document.getElementById('consolidar_recogida_dpt').value = codigo + " - " + nombre;
                document.getElementById('consolidar_recogida_dpt_texto').style.display = 'block';
                document.getElementById('consolidar_recogida_dpt').style.display = 'none';
            } else if (origen == "listado_editar_recogida_buscar_departamento") {
                document.getElementById('editar_recogida_departamento').value = codigo;
                document.getElementById('editar_recogida_dpt_texto').innerHTML = codigo + " - " + nombre;
                document.getElementById('editar_recogida_dpt').value = codigo + " - " + nombre;
                document.getElementById('editar_recogida_dpt_texto').style.display = 'block';
                document.getElementById('editar_recogida_dpt').style.display = 'none';
            }
            buscar_departamento("", origen);
        }
        /**************************************************************
         *				BUSQUEDA POBLACIONES
         ***************************************************************/
        function buscar_poblacion_nueva_recogida(buscar, origen) {
            var n = buscar.trim().length;
            var html = "";
            if (n > 3) {
                for (i = 0; i < poblaciones.length; i++) {
                    if (origen == "listado_buscar_seleccion_poblacion" || origen == "listado_consolidar_buscar_origen" || origen == "listado_consolidar_buscar_destino" || origen == "listado_editar_albaran_buscar_origen" || origen == "listado_editar_albaran_buscar_destino") {
                        if (poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0 || poblaciones[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_poblacion(" + i + ", '" + origen + "');redias2();\">" + poblaciones[i][2] + " - " + poblaciones[i][1] + "</div>"
                        }
                    } else {
                        if (poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0) {
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_poblacion(" + i + ", '" + origen + "');redias2();\">" + poblaciones[i][2] + " - " + poblaciones[i][1] + "</div>"
                        }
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
            if (origen == "listado_buscar_codigo_postal_nueva_direccion_habitual") {
                document.getElementById('nuevo_destino_cp').value = codigo;
                document.getElementById('nuevo_destino_poblacion').value = nombre;
                document.getElementById('nuevo_destino_direccion').focus();
                //GI-122
                if (codigo.length == 4)
                    document.getElementById('nuevo_destino_pais').value = "PORTUGAL";
                else if (codigo.length == 5 && codigo.substr(0, 2).toUpperCase() == "AD" && document.getElementById('nuevo_destino_pais').value.toUpperCase() != "ANDORRA")
                    document.getElementById('nuevo_destino_pais').value = "ANDORRA";
                else
                    document.getElementById('nuevo_destino_pais').value = "ESPAÑA";

            } else if (origen == "listado_formulario_buscar_codigo_postal_origen") {
                if (canalizacion(codigo, nombre, origen) == true) {
                    document.getElementById('nueva_recogida_formulario_cp_origen').value = codigo;
                    document.getElementById('nueva_recogida_formulario_poblacion_origen').value = nombre;
                    document.getElementById('nueva_recogida_formulario_direccion_origen').focus();

                    //GI-122
                    if (codigo.length == 4)
                        document.getElementById('nueva_recogida_formulario_pais_origen').value = "PORTUGAL";
                    else if (codigo.length == 5 && codigo.substr(0, 2).toUpperCase() == "AD" && document.getElementById('nueva_recogida_formulario_pais_origen').value.toUpperCase() != "ANDORRA")
                        document.getElementById('nueva_recogida_formulario_pais_origen').value = "ANDORRA";
                    else
                        document.getElementById('nueva_recogida_formulario_pais_origen').value = "ESPAÑA";

                } else {
                    abrir_seleccionar_poblacion(origen);
                }
            } else if (origen == "listado_formulario_buscar_codigo_postal_destino") {
                if (canalizacion(codigo, nombre, origen) == true) {
                    document.getElementById('nueva_recogida_formulario_cp_destino').value = codigo;
                    document.getElementById('nueva_recogida_formulario_poblacion_destino').value = nombre;
                    document.getElementById('nueva_recogida_formulario_direccion_destino').focus();

                    //GI-122
                    if (codigo.length == 4)
                        document.getElementById('nueva_recogida_formulario_pais_destino').value = "PORTUGAL";
                    else if (codigo.length == 5 && codigo.substr(0, 2).toUpperCase() == "AD" && document.getElementById('nueva_recogida_formulario_pais_destino').value.toUpperCase() != "ANDORRA")
                        document.getElementById('nueva_recogida_formulario_pais_destino').value = "ANDORRA";
                    else
                        document.getElementById('nueva_recogida_formulario_pais_destino').value = "ESPAÑA";
                } else {
                    abrir_seleccionar_poblacion(origen);
                }
            } else if (origen == "listado_buscar_codigo_postal_editar_origen") {
                document.getElementById('editar_origen_cp').value = codigo;
                document.getElementById('editar_origen_poblacion').value = nombre;
                document.getElementById('editar_origen_direccion').focus();

                //GI-122
                if (codigo.length == 4)
                    document.getElementById('editar_origen_pais').value = "PORTUGAL";
                else if (codigo.length == 5 && codigo.substr(0, 2).toUpperCase() == "AD" && document.getElementById('editar_origen_pais').value.toUpperCase() != "ANDORRA")
                    document.getElementById('editar_origen_pais').value = "ANDORRA";
                else
                    document.getElementById('editar_origen_pais').value = "ESPAÑA";
            } else if (origen == "listado_buscar_codigo_postal_editar_destino") {
                document.getElementById('editar_destino_cp').value = codigo;
                document.getElementById('editar_destino_poblacion').value = nombre;
                document.getElementById('editar_destino_direccion').focus();

                //GI-122
                if (codigo.length == 4)
                    document.getElementById('editar_destino_pais').value = "PORTUGAL";
                else if (codigo.length == 5 && codigo.substr(0, 2).toUpperCase() == "AD" && document.getElementById('editar_destino_pais').value.toUpperCase() != "ANDORRA")
                    document.getElementById('editar_destino_pais').value = "ANDORRA";
                else
                    document.getElementById('editar_destino_pais').value = "ESPAÑA";
            } else if (origen == "listado_buscar_seleccion_poblacion") {
                document.getElementById('seleccion_poblacion_cp').value = codigo;
                document.getElementById('seleccion_poblacion_poblacion').value = nombre;
                document.getElementById('seleccion_poblacion_buscar').value = codigo + " - " + nombre;
            } else if (origen == "listado_consolidar_buscar_origen") {
                if (canalizacion(codigo, nombre, origen) == true) {
                    document.getElementById('consolidar_recogida_cp_origen').value = codigo;
                    document.getElementById('consolidar_recogida_poblacion_origen').value = nombre;
                    document.getElementById('consolidar_recogida_poblacion_origen_texto').innerHTML = nombre;
                    input_out("consolidar_recogida_cp_origen");
                } else {
                    abrir_seleccionar_poblacion(origen);
                }
            } else if (origen == "listado_consolidar_buscar_destino") {
                if (canalizacion(codigo, nombre, origen) == true) {
                    document.getElementById('consolidar_recogida_cp_destino').value = codigo;
                    document.getElementById('consolidar_recogida_poblacion_destino').value = nombre;
                    document.getElementById('consolidar_recogida_poblacion_destino_texto').innerHTML = nombre;
                    input_out("consolidar_recogida_cp_destino");
                } else {
                    abrir_seleccionar_poblacion(origen);
                }
            }
            buscar_poblacion_nueva_recogida("", origen);
        }

        function abrir_seleccionar_poblacion(origen) {
            document.getElementById('seleccion_poblacion_origen').value = origen;
            document.getElementById('seleccion_poblacion_aviso').innerHTML = "";
            document.getElementById('seleccion_poblacion_buscar').value = ''
            document.getElementById('seleccion_poblacion_poblacion').value = '';
            document.getElementById('seleccion_poblacion_cp').value = '';
            buscar_poblacion_nueva_recogida('', 'listado_buscar_seleccion_poblacion');
            $('#sombra').fadeIn(100);
            $('#ventana_seleccion_poblacion').delay(100);
            $('#ventana_seleccion_poblacion').fadeIn(300);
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

        function seleccionar_poblacion_fallo_canalizacion(codigoPostal, poblacion, origen) {
            if (canalizacion(codigoPostal, poblacion, origen) == true) {
                if (origen == "listado_buscar_remitente" || origen == "editar_origen") {
                    nuevaRecogidaCpOrigen = codigoPostal;
                    nuevaRecogidaPoblacionOrigen = poblacion;
                    var html = "";
                    html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaPaisOrigen + '</div>';
                    html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaRemitente + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + nuevaRecogidaCodigoRemitente + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDireccionOrigen + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + codigoPostal + '&nbsp;' + poblacion + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + nuevaRecogidaTelefonoOrigen + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + nuevaRecogidaEmailOrigen + '</div>';
                    document.getElementById('datos_remitente').innerHTML = html;
                    document.getElementById('nueva_recogida_observaciones_recogida').style.display = "block";
                    html = "";
                    html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPaisOrigen + '</div>';

                    if (permisoForzarRecogidaContacto == "0") {
                        html = html + '<div  style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_origen();" onmousemove="mostrar_title(\'Editar origen\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                    }

                    html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaRemitente + '</div>';
                    html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccionOrigen + ', ' + codigoPostal + ' ' + poblacion + '</div>';
                    document.getElementById('nueva_recogidas_resumen_origen').innerHTML = html
                    html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPaisOrigen + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaRemitente + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccionOrigen + ', ' + codigoPostal + ' ' + poblacion + '</div>';
                    document.getElementById('nueva_recogidas_resumen_origen_resumen').innerHTML = html
                    document.getElementById('nueva_recogida_buscar_remitente').value = "";
                    document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "58px";
                } else if (origen == "listado_buscar_destinatario" || origen == "editar_destino") {
                    nuevaRecogidaCp = codigoPostal;
                    nuevaRecogidaPoblacion = poblacion;
                    var html = "";
                    html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaPais + '</div>';
                    html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDestinatario + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + nuevaRecogidaCodigoDestinatario + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDireccion + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + codigoPostal + '&nbsp;' + poblacion + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + nuevaRecogidaTelefono + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Móvil: ' + nuevaRecogidaMovil + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + nuevaRecogidaEmail + '</div>';
                    document.getElementById('datos_destinatario').innerHTML = html;
                    html = "";
                    html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                    html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_destino();" onmousemove="mostrar_title(\'Editar destino\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                    html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                    html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + codigoPostal + ' ' + poblacion + '</div>';
                    document.getElementById('nueva_recogidas_resumen_destino').innerHTML = html
                    html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + codigoPostal + ' ' + poblacion + '</div>';
                    document.getElementById('nueva_recogidas_resumen_destino_resumen').innerHTML = html
                    document.getElementById('nueva_recogida_buscar_destinatario').value = "";
                    document.getElementById('boton_anadir_mis_direcciones').style.marginTop = "19px";
                    document.getElementById('boton_nueva_recogida_siguiente_destino').style.marginTop = "25px";
                    //Modificacion FRANCISCO 14/10/2019
                    $("#boton_anadir_mis_direcciones").css("margin-top", "0px");
                    //Modificacion FRANCISCO 14/10/2019 FIN
                } else if (origen == "listado_formulario_buscar_codigo_postal_origen") {
                    document.getElementById('nueva_recogida_formulario_cp_origen').value = codigoPostal;
                    document.getElementById('nueva_recogida_formulario_poblacion_origen').value = poblacion;
                } else if (origen == "listado_formulario_buscar_origen") {
                    document.getElementById('nueva_recogida_formulario_cp_origen').value = codigoPostal;
                    document.getElementById('nueva_recogida_formulario_poblacion_origen').value = poblacion;
                } else if (origen == "listado_formulario_buscar_codigo_postal_destino") {
                    document.getElementById('nueva_recogida_formulario_cp_destino').value = codigoPostal;
                    document.getElementById('nueva_recogida_formulario_poblacion_destino').value = poblacion;
                } else if (origen == "listado_formulario_buscar_destinatario") {
                    document.getElementById('nueva_recogida_formulario_cp_destino').value = codigoPostal;
                    document.getElementById('nueva_recogida_formulario_poblacion_destino').value = poblacion;
                }
                canalizacion(codigoPostal, poblacion, origen)
                $('#ventana_seleccion_poblacion').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);
            }
        }
        /**************************************************************
         *				DIRECCIONES DE DESTINO
         ***************************************************************/
        function nueva_recogida_dibujar_direcciones_destino() {
            var html = "";


            for (i = 0; i < direccionesDestino.length; i++) {

                html = html + '<div id="nueva_recogida_direccion_origen_' + direccionesDestino[i][0] + '" onclick="seleccionar_direccion_origen(' + direccionesDestino[i][0] + ', \'nueva_recogida_origen\');" style="width:225px; background:#f0f0f1; height: 100px; cursor:pointer; margin-bottom: 20px; float:left;';

                if (nuevaRecogidaIdDireccionDestino == direccionesDestino[i][0]) {
                    html = html + 'border: 2px solid #1ac1f0;';
                } else {
                    html = html + 'border: 2px solid #f0f0f1;';
                }

                if (i % 2 == 0) {
                    html = html + 'margin-right: 20px;';
                }

                html = html + '">';
                html = html + '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>';
                html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: 180px; height: 16px; overflow: hidden;">' + direccionesDestino[i][1] + '</div>';
                html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 180px; height: 35px; overflow: hidden;">' + direccionesDestino[i][4] + ',' + direccionesDestino[i][3] + '</div>';
                html = html + '</div>';
            }
            html = html + '<div style="width:100%; float:left">Selecciona una ubicación como destino</div>';
            document.getElementById('nueva_recogida_direcciones_origen').innerHTML = html;
        }

        function buscar_destino(buscar, origen) {
            var n = buscar.trim().length;
            var html = "";
            if (direccionesDestino.length > 0) {
                if (n > 3) {
                    for (i = 0; i < direccionesDestino.length; i++) {
                        if (direccionesDestino[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || direccionesDestino[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                            var nombre = direccionesDestino[i][1];
                            var direccion = direccionesDestino[i][4];
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_direccion_origen('" + direccionesDestino[i][0] + "', '" + origen + "')\"><div style='float: left'>" + nombre + "</div><div style='float: left; font-size: 12px; margin-left: 15px; margin-top: 1px;'>(" + direccion + ")</div></div>"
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
        }

        function seleccionar_direccion_origen(dir, origen) {
            if (origen == "nueva_recogida_origen") {
                if (nuevaRecogidaIdDireccionDestino != 0)
                    document.getElementById('nueva_recogida_direccion_origen_' + nuevaRecogidaIdDireccionDestino).style.borderColor = "#f0f0f1"
                nuevaRecogidaIdDireccionDestino = dir;
                document.getElementById('nueva_recogida_direccion_origen_' + nuevaRecogidaIdDireccionDestino).style.borderColor = "#1ac1f0";
                var encontrada = false;
                var i = 0;
                var remitente = "";
                var direccion = "";
                var poblacion = "";
                var cp = "";
                while (i < direccionesDestino.length && encontrada == false) {
                    if (nuevaRecogidaIdDireccionDestino == direccionesDestino[i][0]) {
                        encontrada = true;
                        nuevaRecogidaDestinatario = direccionesDestino[i][1];
                        nuevaRecogidaCp = direccionesDestino[i][2];
                        nuevaRecogidaPoblacion = direccionesDestino[i][3];
                        nuevaRecogidaDireccion = direccionesDestino[i][4];
                        nuevaRecogidaTelefono = direccionesDestino[i][5];
                        nuevaRecogidaEmail = direccionesDestino[i][6];
                        nuevaRecogidaPais = direccionesDestino[i][8];
                    }
                    i = i + 1;
                }
                var html = "";
                html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_destino();" onmousemove="mostrar_title(\'Editar destino\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + nuevaRecogidaCp + ' ' + nuevaRecogidaPoblacion + '</div>';
                document.getElementById('nueva_recogidas_resumen_destino').innerHTML = html
                html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + nuevaRecogidaCp + ' ' + nuevaRecogidaPoblacion + '</div>';
                document.getElementById('nueva_recogidas_resumen_destino_resumen').innerHTML = html
                canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');
            } else if (origen == "nueva_recogida_externo") {
                if (nuevaRecogidaIdDireccionExterno != 0)
                    document.getElementById('nueva_recogida_direccion_externo_' + nuevaRecogidaIdDireccionExterno).style.borderColor = "#f0f0f1"
                nuevaRecogidaIdDireccionExterno = dir;
                document.getElementById('nueva_recogida_direccion_externo_' + nuevaRecogidaIdDireccionExterno).style.borderColor = "#1ac1f0";
                var encontrada = false;
                var i = 0;

                while (i < direccionesDestino.length && encontrada == false) {
                    if (nuevaRecogidaIdDireccionExterno == direccionesDestino[i][0]) {
                        encontrada = true;
                        nuevaRecogidaRemitente = direccionesDestino[i][1];
                        nuevaRecogidaCpOrigen = direccionesDestino[i][2];
                        nuevaRecogidaPoblacionOrigen = direccionesDestino[i][3];
                        nuevaRecogidaDireccionOrigen = direccionesDestino[i][4];
                        nuevaRecogidaTelefonoOrigen = direccionesDestino[i][5];
                        nuevaRecogidaEmailOrigen = direccionesDestino[i][6];
                        nuevaRecogidaPaisOrigen = direccionesDestino[i][8];
                    }
                    i = i + 1;
                }
                var html = "";
                html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPaisOrigen + '</div>';
                html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_origen();" onmousemove="mostrar_title(\'Editar origen\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaRemitente + '</div>';
                html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccionOrigen + ', ' + nuevaRecogidaCpOrigen + ' ' + nuevaRecogidaPoblacionOrigen + '</div>';
                document.getElementById('nueva_recogidas_resumen_origen').innerHTML = html
                html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPaisOrigen + '</div>';
                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaRemitente + '</div>';
                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccionOrigen + ', ' + nuevaRecogidaCpOrigen + ' ' + nuevaRecogidaPoblacionOrigen + '</div>';
                document.getElementById('nueva_recogidas_resumen_origen_resumen').innerHTML = html
                canalizacion(nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, 'listado_buscar_remitente');
            }
        }
        /**************************************************************
         *				DIRECCIONES ORIGEN
         ***************************************************************/
        function cargar_direcciones_habituales() {
            $('#cargando').fadeIn(100);
            $.ajax({
                url: 'cargar_direcciones_habituales.php',
                success: function (response) {
                    direccionesHabituales = response;
                },
                dataType: "json"
            });
        }

        function buscar_remitente_nueva_recogida(buscar, origen) {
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
                            html = html + "<div class='seleccion_lista' indice='" + i + "' data='" + origen + "' onclick=\"seleccionar_remitente('" + i + "', '" + origen + "')\"><div style='float: left'>" + codigo + " - " + nombre + "</div><div style='float: left; font-size: 12px; margin-left: 15px; margin-top: 1px;'>(" + direccion + ", " + poblacion + ")</div></div>"
                            contador++;
                        }
                        i++;
                    }
                    html = html + "<div style='padding:5px; cursor:pointer; float:left; width:calc(100% - 10px); background:#1ac1f0; color:#FFF;' onclick=\"abrir_nuevo_direccion_destino('" + origen + "')\"><div style='float: left; margin-top: 2px;'>¿No encuentras lo que buscas?</div><div style='float: right; margin-top: 2px;'>Añadir nuevo remitente</div><div style='float: right; margin-right: 10px;'><img src='img/nuevo_3.png' width='20' height='20' /></div></div>"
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
        }

        function seleccionar_remitente(num, origen) {
            var codigo = direccionesHabituales[num][1];
            var destinatario = direccionesHabituales[num][2];
            var direccion = direccionesHabituales[num][3];
            var poblacion = direccionesHabituales[num][4];
            var codigoPostal = direccionesHabituales[num][5];
            var telefono = direccionesHabituales[num][6];
            var email = direccionesHabituales[num][7];
            var movil = direccionesHabituales[num][8];
            var personaContacto = direccionesHabituales[num][12];
            var pais = direccionesHabituales[num][13].toUpperCase();

            if (origen == "listado_buscar_remitente") {
                nuevaRecogidaPaisOrigen = pais;
            } else if (origen == "listado_buscar_destinatario") {
                nuevaRecogidaPais = pais;
                nuevaRecogidaDestinatario = destinatario;

                document.getElementById('boton_anadir_mis_direcciones').style.setProperty("margin-bottom", "0px");

                $("#boton_anadir_mis_direcciones").css("margin-top", "-7px");
                cambiar_introduccion_destino('destinatarios');
            } else if (origen == "listado_formulario_buscar_origen") {
                document.getElementById('nueva_recogida_formulario_pais_origen').value = pais;
            } else if (origen == "listado_formulario_buscar_destinatario") {
                nuevaRecogidaDestinatario = destinatario;
                document.getElementById('nueva_recogida_formulario_pais_destino').value = pais;
            }

            if (canalizacion(codigoPostal, poblacion, origen) == true) {
                if (origen == "listado_buscar_remitente") {


                    document.getElementById('nueva_recogida_direcciones_externos').style.display = 'none';
                    if (tipo_cliente == "Externo") {
                        document.getElementById('boton_anadir_mis_direcciones_externo').style.display = 'block';
                    }


                    nuevaRecogidaCodigoRemitente = codigo
                    nuevaRecogidaRemitente = destinatario;
                    nuevaRecogidaCpOrigen = codigoPostal;
                    nuevaRecogidaPoblacionOrigen = poblacion;
                    nuevaRecogidaDireccionOrigen = direccion;
                    nuevaRecogidaTelefonoOrigen = telefono;
                    nuevaRecogidaEmailOrigen = email;
                    nuevaRecogidaContacto = personaContacto;
                    nuevaRecogidaPaisOrigen = pais;
                    var html = "";

                    html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + pais + '</div>';
                    html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + destinatario + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código remitente: ' + codigo + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + direccion + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + codigoPostal + '&nbsp;' + poblacion + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + telefono + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + email + '</div>';
                    document.getElementById('datos_remitente').innerHTML = html;
                    document.getElementById('nueva_recogida_observaciones_recogida').style.display = "block";
                    html = "";
                    html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + pais + '</div>';

                    if (permisoForzarRecogidaContacto == "0") {
                        html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_origen();" onmousemove="mostrar_title(\'Editar origen\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                    }

                    html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                    html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + direccion + ', ' + codigoPostal + ' ' + poblacion + '</div>';
                    document.getElementById('nueva_recogidas_resumen_origen').innerHTML = html
                    html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + pais + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + direccion + ', ' + codigoPostal + ' ' + poblacion + '</div>';
                    document.getElementById('nueva_recogidas_resumen_origen_resumen').innerHTML = html
                    document.getElementById('nueva_recogida_buscar_remitente').value = "";
                    document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "58px";

                } else if (origen == "listado_buscar_destinatario") {
                    nuevaRecogidaCodigoDestinatario = codigo
                    nuevaRecogidaDestinatario = destinatario;
                    nuevaRecogidaCp = codigoPostal;
                    nuevaRecogidaPoblacion = poblacion;
                    nuevaRecogidaDireccion = direccion;
                    nuevaRecogidaTelefono = telefono;
                    nuevaRecogidaMovil = movil;
                    nuevaRecogidaEmail = email;
                    nuevaRecogidaPais = pais;
                    var html = "";
                    html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + pais + '</div>';
                    html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + destinatario + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + codigo + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + direccion + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + codigoPostal + '&nbsp;' + poblacion + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + telefono + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Móvil: ' + movil + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + email + '</div>';
                    document.getElementById('datos_destinatario').innerHTML = html;
                    html = "";
                    html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + pais + '</div>';
                    html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_destino();" onmousemove="mostrar_title(\'Editar destino\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                    html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                    html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + direccion + ', ' + codigoPostal + ' ' + poblacion + '</div>';
                    document.getElementById('nueva_recogidas_resumen_destino').innerHTML = html
                    html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + pais + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + direccion + ', ' + codigoPostal + ' ' + poblacion + '</div>';
                    document.getElementById('nueva_recogidas_resumen_destino_resumen').innerHTML = html
                    document.getElementById('nueva_recogida_buscar_destinatario').value = "";
                    document.getElementById('boton_anadir_mis_direcciones').style.marginTop = "19px";
                    document.getElementById('boton_nueva_recogida_siguiente_destino').style.marginTop = "33px";
                    document.getElementById('boton_nueva_recogida_atras_destino').style.marginTop = "33px";

                    $("#boton_anadir_mis_direcciones").css("margin-top", "0px");
                } else if (origen == "listado_formulario_buscar_origen") {
                    document.getElementById('nueva_recogida_formulario_pais_origen').value = pais;
                    document.getElementById('nueva_recogida_formulario_remitente').value = destinatario;
                    document.getElementById('nueva_recogida_formulario_cp_origen').value = codigoPostal;
                    document.getElementById('nueva_recogida_formulario_poblacion_origen').value = poblacion;
                    document.getElementById('nueva_recogida_formulario_direccion_origen').value = direccion;
                    document.getElementById('nueva_recogida_formulario_telefono_origen').value = telefono;
                    document.getElementById('nueva_recogida_formulario_email_origen').value = email;
                    document.getElementById('nueva_recogida_formulario_contacto').value = personaContacto;
                } else if (origen == "listado_formulario_buscar_destinatario") {
                    document.getElementById('nueva_recogida_formulario_pais_destino').value = pais;
                    document.getElementById('nueva_recogida_formulario_buscar_destinatario').value = destinatario;
                    document.getElementById('nueva_recogida_formulario_cp_destino').value = codigoPostal;
                    document.getElementById('nueva_recogida_formulario_poblacion_destino').value = poblacion;
                    document.getElementById('nueva_recogida_formulario_direccion_destino').value = direccion;
                    document.getElementById('nueva_recogida_formulario_telefono_destino').value = telefono;
                    document.getElementById('nueva_recogida_formulario_movil_destino').value = movil;
                    document.getElementById('nueva_recogida_formulario_email_destino').value = email;
                }

                //canalizacion(codigoPostal, poblacion, origen);
            } else {
                if (origen == "listado_buscar_remitente") {
                    nuevaRecogidaCodigoRemitente = codigo
                    nuevaRecogidaRemitente = destinatario;
                    nuevaRecogidaCpOrigen = "";
                    nuevaRecogidaPoblacionOrigen = "";
                    nuevaRecogidaDireccionOrigen = direccion;
                    nuevaRecogidaTelefonoOrigen = telefono;
                    nuevaRecogidaEmailOrigen = email;
                    nuevaRecogidaContacto = personaContacto;
                    nuevaRecogidaPaisOrigen = pais;
                    //document.getElementById('nueva_recogida_observaciones_recogida').value = observaciones;
                    var html = "";
                    html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + pais + '</div>';
                    html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + destinatario + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + codigo + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + direccion + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">&nbsp;</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + telefono + '</div>';
                    html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + email + '</div>';
                    document.getElementById('datos_remitente').innerHTML = html;
                    document.getElementById('nueva_recogida_observaciones_recogida').style.display = "block";
                    html = "";
                    html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + pais + '</div>';

                    if (permisoForzarRecogidaContacto == "0") {
                        html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_origen();" onmousemove="mostrar_title(\'Editar origen\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                    }

                    html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                    html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + direccion + '</div>';
                    document.getElementById('nueva_recogidas_resumen_origen').innerHTML = html
                    html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + pais + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + direccion + '</div>';
                    document.getElementById('nueva_recogidas_resumen_origen_resumen').innerHTML = html
                    document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "58px";
                    document.getElementById('nueva_recogida_buscar_remitente').value = "";
                } else if (origen == "listado_buscar_destinatario") {
                    //MODIFICACION FRANCISCO 14/10/2019
                    nuevaRecogidaCodigoDestinatario = codigo
                    nuevaRecogidaDestinatario = destinatario;
                    nuevaRecogidaCp = codigoPostal;
                    nuevaRecogidaPoblacion = poblacion;
                    nuevaRecogidaDireccion = direccion;
                    nuevaRecogidaTelefono = telefono;
                    nuevaRecogidaMovil = movil;
                    nuevaRecogidaEmail = email;
                    nuevaRecogidaPais = pais;
                    $("#boton_anadir_mis_direcciones").css("margin-top", "194px");
                    //MODIFICACION FRANCISCO FIN 14/10/2019
                } else if (origen == "listado_formulario_buscar_origen") {
                    document.getElementById('nueva_recogida_formulario_pais_origen').value = pais;
                    document.getElementById('nueva_recogida_formulario_remitente').value = destinatario;
                    document.getElementById('nueva_recogida_formulario_cp_origen').value = "";
                    document.getElementById('nueva_recogida_formulario_poblacion_origen').value = "";
                    document.getElementById('nueva_recogida_formulario_direccion_origen').value = direccion;
                    document.getElementById('nueva_recogida_formulario_telefono_origen').value = telefono;
                    document.getElementById('nueva_recogida_formulario_email_origen').value = email;
                    document.getElementById('nueva_recogida_formulario_contacto').value = personaContacto;
                } else if (origen == "listado_formulario_buscar_destinatario") {
                    document.getElementById('nueva_recogida_formulario_pais_destino').value = pais;
                    document.getElementById('nueva_recogida_formulario_buscar_destinatario').value = destinatario;
                    document.getElementById('nueva_recogida_formulario_cp_destino').value = "";
                    document.getElementById('nueva_recogida_formulario_poblacion_destino').value = "";
                    document.getElementById('nueva_recogida_formulario_direccion_destino').value = direccion;
                    document.getElementById('nueva_recogida_formulario_telefono_destino').value = telefono;
                    document.getElementById('nueva_recogida_formulario_movil_destino').value = movil;
                    document.getElementById('nueva_recogida_formulario_email_destino').value = email;
                }
                if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") {
                    document.getElementById('seleccion_poblacion_origen').value = origen;
                    var html = '<div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; width: 342px; margin-left:10px; margin-top:15px; margin-bottom:14px;">El código postal ' + codigoPostal + ' no corresponde a la población ' + poblacion + '. Indique la población correcta.</div>';
                    document.getElementById('seleccion_poblacion_aviso').innerHTML = html;

                    $('#sombra').fadeIn(100);
                    $('#ventana_seleccion_poblacion').delay(100);
                    $('#ventana_seleccion_poblacion').fadeIn(300);
                }
            }
            buscar_remitente_nueva_recogida("", origen);
        }

        function abrir_nuevo_direccion_destino(origen) {
            $('#sombra').fadeIn(100);
            $('#ventana_nuevo_destino').delay(100);
            $('#ventana_nuevo_destino').fadeIn(300);
            $("#nuevo_destino_contacto").show();
            $("#ventana_nuevo_destino").css("height", "552px");
            document.getElementById('nuevo_destino_origen').value = origen;
            if (origen == "listado_buscar_remitente") {
                document.getElementById('titulo_ventana_nuevo_destino').innerHTML = "Nuevo remitente";
                $("#nuevo_destino_destinatario").attr("placeholder", "Remitente");
                document.getElementById('nuevo_destino_destinatario').value = document.getElementById('nueva_recogida_buscar_remitente').value;
                document.getElementById('nueva_recogida_buscar_remitente').value = "";
                //AC-21 -> AC-27 cambiamos el placeholder
                $("#nuevo_destino_codigo").attr("placeholder", "Cód. dirección");
            }
            if (origen == "listado_buscar_destinatario") {
                document.getElementById('titulo_ventana_nuevo_destino').innerHTML = "Nuevo destino";
                $("#nuevo_destino_destinatario").attr("placeholder", "Destinatario");
                document.getElementById('nuevo_destino_destinatario').value = document.getElementById('nueva_recogida_buscar_destinatario').value;
                document.getElementById('nueva_recogida_buscar_destinatario').value = "";
                $("#nuevo_destino_contacto").hide();
                $("#ventana_nuevo_destino").css("height", "500px");
                //AC-21 -> AC-27 cambiamos el placeholder
                $("#nuevo_destino_codigo").attr("placeholder", "Cód. dirección");
            }
            buscar_remitente_nueva_recogida("", origen);
        }

        function nueva_direccion_destino(codigo, destinatario, cp, poblacion, direccion, telefono, movil, email, observaciones, aviso_email, aviso_sms, guardar, origen, contacto, pais) {
            var paisCorrecto = false;

            var i = 0;

            while (i < paises.length && paisCorrecto == false) {
                if (paises[i][0].toUpperCase() == pais.toUpperCase()) {
                    paisCorrecto = true;
                }

                i = i + 1;
            }
            var error = "";
            expr = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
            if (paisCorrecto == false) {
                error = error + "El país indicado es incorrecto\n";
            }

            if (destinatario.trim().length == 0) {
                error = error + "Debe indicar un destinatario\n";
            }
            if (cp.trim().length == 0) {
                error = error + "Debe indicar un codigo postal\n";
            }
            if (poblacion.trim().length == 0) {
                error = error + "Debe indicar una poblacion\n";
            }
            if (direccion.trim().length == 0) {
                error = error + "Debe indicar una direccion\n";
            }
            if (!expr.test(email) && email.trim().length > 0) {
                error = error + "El email indicado es incorrecto\n";
            }
            if (error == "") {
                if (guardar == true) {
                    var parametros = {
                        "codigo": codigo,
                        "destinatario": destinatario,
                        "cp": cp,
                        "poblacion": poblacion,
                        "direccion": direccion,
                        "telefono": telefono,
                        "movil": movil,
                        "email": email,
                        "observaciones": observaciones,
                        "aviso_email": aviso_email,
                        "aviso_sms": aviso_sms,
                        "contacto": contacto,
                        "pais": pais
                    };

                    var nuevoEnvioEtiquetas = new Array();
                    var nuevaDireccionUsuarios = new Array();

                    parametros.labels = JSON.stringify(nuevoEnvioEtiquetas);
                    parametros.users_perm = JSON.stringify(nuevaDireccionUsuarios);

                    $.ajax({
                        data: parametros,
                        url: 'nueva_direccion_destino.php',
                        type: 'post',
                        success: function (response) {
                            var direccion = new Array();
                            direccion.push(response[0]);
                            direccion.push(response[1]);
                            direccion.push(response[2]);
                            direccion.push(response[3]);
                            direccion.push(response[4]);
                            direccion.push(response[5]);
                            direccion.push(response[6]);
                            direccion.push(response[7]);
                            direccion.push(response[8]);
                            direccion.push(response[9]);
                            direccion.push(response[10]);
                            direccion.push(response[11]);
                            direccion.push(response[12]);
                            direccion.push(response[13]);
                            direccionesHabituales.push(direccion);
                        },
                        dataType: "json"
                    });
                }
                if (origen == 'listado_buscar_remitente') {
                    nuevaRecogidaPaisOrigen = pais;

                    if (canalizacion(cp, poblacion, origen) == true) {


                        document.getElementById('nueva_recogida_direcciones_externos').style.display = 'none';
                        if (tipo_cliente == "Externo") {
                            document.getElementById('boton_anadir_mis_direcciones_externo').style.display = 'block';
                        }



                        nuevaRecogidaCodigoRemitente = codigo;
                        nuevaRecogidaRemitente = destinatario;
                        nuevaRecogidaCpOrigen = cp;
                        nuevaRecogidaPoblacionOrigen = poblacion;
                        nuevaRecogidaDireccionOrigen = direccion;
                        nuevaRecogidaTelefonoOrigen = telefono;
                        nuevaRecogidaEmailOrigen = email;
                        nuevaRecogidaContacto = contacto;

                        document.getElementById('nueva_recogida_observaciones_recogida').value = observaciones;
                        var html = "";
                        html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + pais + '</div>';
                        html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + destinatario + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + codigo + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + direccion + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + cp + '&nbsp;' + poblacion + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + telefono + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + email + '</div>';
                        document.getElementById('datos_remitente').innerHTML = html;
                        document.getElementById('nueva_recogida_observaciones_recogida').style.display = "block";
                        html = "";
                        html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + pais + '</div>';

                        if (permisoForzarRecogidaContacto == "0") {
                            html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_origen();" onmousemove="mostrar_title(\'Editar origen\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                        }

                        html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                        html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + direccion + ', ' + cp + ' ' + poblacion + '</div>';
                        document.getElementById('nueva_recogidas_resumen_origen').innerHTML = html
                        html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + pais + '</div>';
                        html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                        html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + direccion + ', ' + cp + ' ' + poblacion + '</div>';
                        document.getElementById('nueva_recogidas_resumen_origen_resumen').innerHTML = html
                        document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "58px";
                        $('#ventana_nuevo_destino').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);
                        document.getElementById('nuevo_destino_codigo').value = "";
                        document.getElementById('nuevo_destino_pais').value = "ESPAÑA";
                        document.getElementById('nuevo_destino_destinatario').value = "";
                        document.getElementById('nuevo_destino_cp').value = "";
                        document.getElementById('nuevo_destino_poblacion').value = "";
                        document.getElementById('nuevo_destino_direccion').value = "";
                        document.getElementById('nuevo_destino_telefono').value = "";
                        document.getElementById('nuevo_destino_movil').value = "";
                        document.getElementById('nuevo_destino_email').value = "";
                        document.getElementById('nuevo_destino_contacto').value = "";
                        document.getElementById('nuevo_destino_observaciones').value = "";
                        document.getElementById('nuevo_destino_aviso_email').checked = false;
                        document.getElementById('nuevo_destino_aviso_sms').checked = false;
                        document.getElementById('nuevo_destino_guardar').checked = false;
                    }
                } else if (origen == 'listado_buscar_destinatario') {


                    document.getElementById('boton_anadir_mis_direcciones').style.setProperty("margin-bottom", "0px");


                    nuevaRecogidaDestinatario = destinatario;
                    nuevaRecogidaPais = pais;
                    if (canalizacion(cp, poblacion, origen) == true) {
                        nuevaRecogidaCodigoDestinatario = codigo;
                        nuevaRecogidaCp = cp;
                        nuevaRecogidaPoblacion = poblacion;
                        nuevaRecogidaDireccion = direccion;
                        nuevaRecogidaTelefono = telefono;
                        nuevaRecogidaEmail = email;
                        cambiar_introduccion_destino('destinatarios');
                        document.getElementById('nueva_recogida_observaciones_envio').value = observaciones;
                        var html = "";
                        html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + pais + '</div>';
                        html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + destinatario + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + codigo + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + direccion + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + cp + '&nbsp;' + poblacion + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + telefono + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Móvil: ' + movil + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + email + '</div>';
                        document.getElementById('datos_destinatario').innerHTML = html;
                        html = "";
                        html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + pais + '</div>';
                        html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_destino();" onmousemove="mostrar_title(\'Editar destino\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                        html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                        html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + direccion + ', ' + cp + ' ' + poblacion + '</div>';
                        document.getElementById('nueva_recogidas_resumen_destino').innerHTML = html
                        html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + pais + '</div>';
                        html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                        html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + direccion + ', ' + cp + ' ' + poblacion + '</div>';
                        document.getElementById('nueva_recogidas_resumen_destino_resumen').innerHTML = html
                        document.getElementById('boton_anadir_mis_direcciones').style.marginTop = "0px";
                        document.getElementById('boton_nueva_recogida_siguiente_destino').style.marginTop = "33px";
                        document.getElementById('boton_nueva_recogida_atras_destino').style.marginTop = "33px";

                        $('#ventana_nuevo_destino').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);
                        document.getElementById('nuevo_destino_codigo').value = "";
                        document.getElementById('nuevo_destino_pais').value = "ESPAÑA";
                        document.getElementById('nuevo_destino_destinatario').value = "";
                        document.getElementById('nuevo_destino_cp').value = "";
                        document.getElementById('nuevo_destino_poblacion').value = "";
                        document.getElementById('nuevo_destino_direccion').value = "";
                        document.getElementById('nuevo_destino_telefono').value = "";
                        document.getElementById('nuevo_destino_movil').value = "";
                        document.getElementById('nuevo_destino_email').value = "";
                        document.getElementById('nuevo_destino_contacto').value = "";
                        document.getElementById('nuevo_destino_observaciones').value = "";
                        document.getElementById('nuevo_destino_aviso_email').checked = false;
                        document.getElementById('nuevo_destino_aviso_sms').checked = false;
                        document.getElementById('nuevo_destino_guardar').checked = false;
                    }
                } else if (origen == 'listado_formulario_buscar_origen') {
                    document.getElementById('nueva_recogida_formulario_pais_origen').value = pais;

                    if (canalizacion(cp, poblacion, origen) == true) {
                        document.getElementById('nueva_recogida_formulario_remitente').value = destinatario;
                        document.getElementById('nueva_recogida_formulario_cp_origen').value = cp;
                        document.getElementById('nueva_recogida_formulario_poblacion_origen').value = poblacion;
                        document.getElementById('nueva_recogida_formulario_direccion_origen').value = direccion;
                        document.getElementById('nueva_recogida_formulario_telefono_origen').value = telefono;
                        document.getElementById('nueva_recogida_formulario_email_origen').value = email;
                        document.getElementById('nueva_recogida_formulario_contacto').value = contacto;
                        $('#ventana_nuevo_destino').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);
                        document.getElementById('nuevo_destino_codigo').value = "";
                        document.getElementById('nuevo_destino_pais').value = "ESPAÑA";
                        document.getElementById('nuevo_destino_destinatario').value = "";
                        document.getElementById('nuevo_destino_cp').value = "";
                        document.getElementById('nuevo_destino_poblacion').value = "";
                        document.getElementById('nuevo_destino_direccion').value = "";
                        document.getElementById('nuevo_destino_telefono').value = "";
                        document.getElementById('nuevo_destino_movil').value = "";
                        document.getElementById('nuevo_destino_email').value = "";
                        document.getElementById('nuevo_destino_contacto').value = "";
                        document.getElementById('nuevo_destino_observaciones').value = "";
                        document.getElementById('nuevo_destino_aviso_email').checked = false;
                        document.getElementById('nuevo_destino_aviso_sms').checked = false;
                        document.getElementById('nuevo_destino_guardar').checked = false;
                    }
                } else if (origen == 'listado_formulario_buscar_destinatario') {
                    document.getElementById('nueva_recogida_formulario_pais_destino').value = pais;

                    if (canalizacion(cp, poblacion, origen) == true) {

                        document.getElementById('nueva_recogida_formulario_buscar_destinatario').value = destinatario;
                        document.getElementById('nueva_recogida_formulario_cp_destino').value = cp;
                        document.getElementById('nueva_recogida_formulario_poblacion_destino').value = poblacion;
                        document.getElementById('nueva_recogida_formulario_direccion_destino').value = direccion;
                        document.getElementById('nueva_recogida_formulario_telefono_destino').value = telefono;
                        document.getElementById('nueva_recogida_formulario_movil_destino').value = movil;
                        document.getElementById('nueva_recogida_formulario_email_destino').value = email;
                        $('#ventana_nuevo_destino').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);
                        document.getElementById('nuevo_destino_codigo').value = "";
                        document.getElementById('nuevo_destino_pais').value = "ESPAÑA";
                        document.getElementById('nuevo_destino_destinatario').value = "";
                        document.getElementById('nuevo_destino_cp').value = "";
                        document.getElementById('nuevo_destino_poblacion').value = "";
                        document.getElementById('nuevo_destino_direccion').value = "";
                        document.getElementById('nuevo_destino_telefono').value = "";
                        document.getElementById('nuevo_destino_movil').value = "";
                        document.getElementById('nuevo_destino_email').value = "";
                        document.getElementById('nuevo_destino_contacto').value = "";
                        document.getElementById('nuevo_destino_observaciones').value = "";
                        document.getElementById('nuevo_destino_aviso_email').checked = false;
                        document.getElementById('nuevo_destino_aviso_sms').checked = false;
                        document.getElementById('nuevo_destino_guardar').checked = false;
                    }
                }
            } else {
                Swal.fire({
                    text: error
                });
            }
        }
        /**************************************************************
         *				LIMPIAR FORMULARIOS
         ***************************************************************/
        function limpiar_formulario_nueva_recogida() {
            $('#cargando').fadeIn(100);

            paisOrigenAnterior = "";
            paisDestinoAnterior = "";

            nuevaRecogidaEtiquetas = new Array();

            document.getElementById('nueva_recogida_mensaje_grabado').style.display = "none";
            document.getElementById('nueva_recogida_formulario_mensaje_grabado').style.display = "none";
            document.getElementById('nueva_recogida_observaciones_recogida').value = "";
            document.getElementById('nueva_recogida_observaciones_envio').value = "";

            document.getElementById('nueva_recogida_listado_etiquetas').innerHTML = "";

            nuevaRecogidaCodigoDestinatario = "";
            nuevaRecogidaDestinatario = "";
            nuevaRecogidaCp = "";
            nuevaRecogidaPoblacion = "";
            nuevaRecogidaDireccion = "";
            nuevaRecogidaTelefono = "";
            nuevaRecogidaMovil = "";
            nuevaRecogidaEmail = "";
            nuevaRecogidaPais = "ESPAÑA";
            document.getElementById('nueva_recogida_formulario_pais_destino').value = "ESPAÑA";
            document.getElementById('nueva_recogida_formulario_buscar_destinatario').value = "";
            document.getElementById('nueva_recogida_formulario_cp_destino').value = "";
            document.getElementById('nueva_recogida_formulario_poblacion_destino').value = "";
            document.getElementById('nueva_recogida_formulario_direccion_destino').value = "";
            document.getElementById('nueva_recogida_formulario_telefono_destino').value = "";
            document.getElementById('nueva_recogida_formulario_email_destino').value = "";
            document.getElementById('nueva_recogida_formulario_movil_destino').value = "";
            nuevaRecogidaIdRuta = rutaPredeterminada;

            nuevaRecogidaIdAgenciaOrigen = "";
            nuevaRecogidaIdZonaOrigen = "";
            nuevaRecogidaKmsOrigen = 0;
            nuevaRecogidaIdAgenciaDestino = "";
            nuevaRecogidaIdZonaDestino = "";

            nuevaRecogidaKmsDestino = 0;
            codigoDireccionSeleccionada = "";
            nuevaRecogidaIdDireccionDestino = 0;
            nuevaRecogidaDepartamento = "";
            nuevaRecogidaCodigoRemitente = "";
            nuevaRecogidaRemitente = "";
            nuevaRecogidaCpOrigen = "";
            nuevaRecogidaPoblacionOrigen = "";
            nuevaRecogidaDireccionOrigen = "";
            nuevaRecogidaTelefonoOrigen = "";
            nuevaRecogidaEmailOrigen = "";
            nuevaRecogidaContacto = "";
            nuevaRecogidaPaisOrigen = "ESPAÑA";
            nuevoEnvioIdProvincia = "";
            document.getElementById('nueva_recogida_formulario_pais_origen').value = "ESPAÑA";
            document.getElementById('nueva_recogida_formulario_remitente').value = "";
            document.getElementById('nueva_recogida_formulario_cp_origen').value = "";
            document.getElementById('nueva_recogida_formulario_poblacion_origen').value = "";
            document.getElementById('nueva_recogida_formulario_direccion_origen').value = "";
            document.getElementById('nueva_recogida_formulario_telefono_origen').value = "";
            document.getElementById('nueva_recogida_formulario_email_origen').value = "";
            document.getElementById('nueva_recogida_formulario_contacto').value = "";
            document.getElementById('nueva_recogida_departamento_nombre').value = "";
            document.getElementById('nueva_recogida_referencia').value = "";
            document.getElementById('nueva_recogida_reembolso').value = "0";
            document.getElementById('nueva_recogida_formulario_departamento_nombre').value = "";
            document.getElementById('nueva_recogida_formulario_referencia').value = "";
            document.getElementById('nueva_recogida_formulario_reembolso').value = "0";

            document.getElementById('nueva_recogida_retorno').checked = false;
            document.getElementById('nueva_recogida_sabado').checked = false;
            document.getElementById('nueva_recogida_aviso_sms').checked = false;
            document.getElementById('nueva_recogida_aviso_email_destino').checked = false;
            document.getElementById('nueva_recogida_aviso_email_origen').checked = false;
            document.getElementById('nueva_recogida_albaran_cliente').checked = false;
            document.getElementById('nueva_recogida_formulario_retorno').checked = false;
            document.getElementById('nueva_recogida_formulario_sabado').checked = false;
            document.getElementById('nueva_recogida_formulario_aviso_sms').checked = false;
            document.getElementById('nueva_recogida_formulario_aviso_email_destino').checked = false;
            document.getElementById('nueva_recogida_formulario_aviso_email_origen').checked = false;
            document.getElementById('nueva_recogida_formulario_albaran_cliente').checked = false;

            document.getElementById('nueva_recogida_bultos').value = "1";
            document.getElementById('nueva_recogida_peso').value = "1";
            document.getElementById('nueva_recogida_formulario_bultos').value = "1";
            document.getElementById('nueva_recogida_formulario_peso').value = "1";
            document.getElementById('nueva_recogida_avisos').style.display = "none";
            document.getElementById('nueva_recogida_resumen_mas_info').style.display = "none";
            document.getElementById('datos_remitente').innerHTML = "";
            document.getElementById('nueva_recogida_formulario_avisos').style.display = "none";
            document.getElementById('nueva_recogida_observaciones_recogida').style.display = "none";
            document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "299px";
            borrar_archivo_nueva_recogida();
            borrar_archivo_nueva_recogida_formulario();



            //document.getElementById('nueva_recogida_buscar_destinatario').style.display = "none";
            document.getElementById('listado_buscar_destinatario').style.display = "none";
            //document.getElementById('boton_nuevo_destinatario').style.display = "none";
            document.getElementById('datos_destinatario').style.display = "none";
            document.getElementById('boton_anadir_mis_direcciones').style.display = "none";
            //document.getElementById('boton_abrir_direcciones_habituales').style.display = "none";
            //document.getElementById('boton_buscar_destinatario').style.display = "block";
            document.getElementById('nueva_recogida_direcciones_origen').style.display = "block";

            document.getElementById('boton_anadir_mis_direcciones').style.marginTop = "195px";
            document.getElementById('boton_nueva_recogida_siguiente_destino').style.marginTop = "18px";

            document.getElementById('datos_destinatario').innerHTML = "";



            if (departamentoLigado != "") {
                var encontrada = false
                var i = 0;
                while (i < departamentos.length && encontrada == false) {
                    if (departamentos[i][0] == departamentoLigado) {
                        encontrada = true;
                        document.getElementById('nueva_recogida_departamento_nombre').value = departamentos[i][2];
                        document.getElementById('nueva_recogida_formulario_departamento_nombre').value = departamentos[i][2];
                        nuevaRecogidaDepartamento = departamentos[i][1];
                        if (datosOrigen == "D") {
                            nuevaRecogidaDestinatario = departamentos[i][2];
                            nuevaRecogidaCp = departamentos[i][5];
                            nuevaRecogidaPoblacion = departamentos[i][4];
                            nuevaRecogidaDireccion = departamentos[i][3];
                            nuevaRecogidaTelefono = departamentos[i][6];
                            nuevaRecogidaEmail = departamentos[i][7];
                            nuevaRecogidaMovil = "";
                            nuevaRecogidaPais = "ESPAÑA";
                            canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');
                            document.getElementById('nueva_recogida_formulario_buscar_destinatario').value = departamentos[i][2];
                            document.getElementById('nueva_recogida_formulario_cp_destino').value = departamentos[i][5];
                            document.getElementById('nueva_recogida_formulario_poblacion_destino').value = departamentos[i][4];
                            document.getElementById('nueva_recogida_formulario_direccion_destino').value = departamentos[i][3];
                            document.getElementById('nueva_recogida_formulario_telefono_destino').value = departamentos[i][6];
                            document.getElementById('nueva_recogida_formulario_email_destino').value = departamentos[i][7];
                            document.getElementById('nueva_recogida_formulario_movil_destino').value = "";
                            document.getElementById('nueva_recogida_formulario_pais_destino').value = "ESPAÑA";
                            cambiar_introduccion_destino('destinatarios');

                            document.getElementById('listado_buscar_destinatario').style.display = "none";

                            var html = "";
                            html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaPais + '</div>';
                            html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDestinatario + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario:</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDireccion + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaCp + '&nbsp;' + nuevaRecogidaPoblacion + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + nuevaRecogidaTelefono + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Móvil: ' + nuevaRecogidaMovil + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + nuevaRecogidaEmail + '</div>';
                            document.getElementById('datos_destinatario').innerHTML = html;
                            html = "";
                            html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                            html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_destino();" onmousemove="mostrar_title(\'Editar destino\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                            html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                            html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + nuevaRecogidaCp + ' ' + nuevaRecogidaPoblacion + '</div>';
                            document.getElementById('nueva_recogidas_resumen_destino').innerHTML = html
                            html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                            html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                            html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + nuevaRecogidaCp + ' ' + nuevaRecogidaPoblacion + '</div>';
                            document.getElementById('nueva_recogidas_resumen_destino_resumen').innerHTML = html
                            document.getElementById('boton_anadir_mis_direcciones').style.marginTop = "19px";
                            document.getElementById('boton_nueva_recogida_siguiente_destino').style.marginTop = "25px";
                        }
                    }
                    i = i + 1;
                }
            }

            var i = 0
            while (nuevaRecogidaIdDireccionDestino == 0 && i < direccionesDestino.length) {
                if (direccionesDestino[i][7] == 1) {
                    nuevaRecogidaIdDireccionDestino = direccionesDestino[i][0];
                    if (nuevaRecogidaDepartamento == "" || datosOrigen == "C") {
                        nuevaRecogidaDestinatario = direccionesDestino[i][1];
                        nuevaRecogidaCp = direccionesDestino[i][2];
                        nuevaRecogidaPoblacion = direccionesDestino[i][3];
                        nuevaRecogidaDireccion = direccionesDestino[i][4];
                        nuevaRecogidaTelefono = direccionesDestino[i][5];
                        nuevaRecogidaEmail = direccionesDestino[i][6];
                        nuevaRecogidaMovil = "";
                        nuevaRecogidaPais = direccionesDestino[i][8].toUpperCase();
                        nuevaRecogidaIdDireccionDestino = direccionesDestino[i][0];
                        canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');

                        document.getElementById('nueva_recogida_formulario_pais_destino').value = nuevaRecogidaPais;
                        document.getElementById('nueva_recogida_formulario_buscar_destinatario').value = nuevaRecogidaDestinatario;
                        document.getElementById('nueva_recogida_formulario_cp_destino').value = nuevaRecogidaCp;
                        document.getElementById('nueva_recogida_formulario_poblacion_destino').value = nuevaRecogidaPoblacion;
                        document.getElementById('nueva_recogida_formulario_direccion_destino').value = nuevaRecogidaDireccion;
                        document.getElementById('nueva_recogida_formulario_telefono_destino').value = nuevaRecogidaTelefono;
                        document.getElementById('nueva_recogida_formulario_email_destino').value = nuevaRecogidaEmail;
                        document.getElementById('nueva_recogida_formulario_movil_destino').value = "";
                    }
                }
                i = i + 1;
            }

            nueva_recogida_dibujar_direcciones_destino();
            nueva_recogida_scroll(0, false);
            nueva_recogida_scroll_resumen(0);
            nueva_recogida_formulario_scroll(0);
            document.getElementById('boton_nueva_recogida_siguiente_destino').disabled = false;
            nuevaRecogidaDia = <?php echo date("d") ?>;
            nuevaRecogidaMes = <?php echo date("m") ?>;
            nuevaRecogidaAno = <?php echo date("Y") ?>;
            document.getElementById('nueva_recogida_horario1_desde1').value = "";
            document.getElementById('nueva_recogida_horario1_desde2').value = "";
            document.getElementById('nueva_recogida_horario1_hasta1').value = "";
            document.getElementById('nueva_recogida_horario1_hasta2').value = "";
            document.getElementById('nueva_recogida_horario2_desde1').value = "";
            document.getElementById('nueva_recogida_horario2_desde2').value = "";
            document.getElementById('nueva_recogida_horario2_hasta1').value = "";
            document.getElementById('nueva_recogida_horario2_hasta2').value = "";

            if (permisoForzarOrigenRecogida == "S" && permisoForzarRecogidaContacto == "0") {
                nuevaRecogidaPaisOrigen = forzarRecogidaPais;
                nuevaRecogidaRemitente = forzarRecogidaRemitente;
                nuevaRecogidaCpOrigen = forzarRecogidaCodigoPostal;
                nuevaRecogidaPoblacionOrigen = forzarRecogidaPoblacion;
                nuevaRecogidaDireccionOrigen = forzarRecogidaDireccion;
                nuevaRecogidaTelefonoOrigen = forzarRecogidaTelefono;
                nuevaRecogidaEmailOrigen = forzarRecogidaEmail;
                nuevaRecogidaContacto = forzarRecogidaContacto
                document.getElementById('nueva_recogida_observaciones_recogida').value = forzarRecogidaObservaciones;
                document.getElementById('nueva_recogida_formulario_pais_origen').value = forzarRecogidaPais;
                document.getElementById('nueva_recogida_formulario_remitente').value = forzarRecogidaRemitente;
                document.getElementById('nueva_recogida_formulario_cp_origen').value = forzarRecogidaCodigoPostal;
                document.getElementById('nueva_recogida_formulario_poblacion_origen').value = forzarRecogidaPoblacion;
                document.getElementById('nueva_recogida_formulario_direccion_origen').value = forzarRecogidaDireccion;
                document.getElementById('nueva_recogida_formulario_telefono_origen').value = forzarRecogidaTelefono;
                document.getElementById('nueva_recogida_formulario_email_origen').value = forzarRecogidaEmail;
                document.getElementById('nueva_recogida_formulario_contacto').value = forzarRecogidaContacto;
                document.getElementById('nueva_recogida_formulario_observaciones_recogida').value = forzarRecogidaObservaciones;
                canalizacion(forzarRecogidaCodigoPostal, forzarRecogidaPoblacion, 'listado_buscar_remitente');
                var html = "";
                html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + forzarRecogidaPais + '</div>';
                html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + forzarRecogidaRemitente + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario:</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + forzarRecogidaDireccion + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + forzarRecogidaCodigoPostal + '&nbsp;' + forzarRecogidaPoblacion + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + forzarRecogidaTelefono + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + forzarRecogidaEmail + '</div>';
                document.getElementById('datos_remitente').innerHTML = html;
                document.getElementById('nueva_recogida_observaciones_recogida').style.display = "block";
                html = "";
                html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + forzarRecogidaPais + '</div>';

                if (permisoForzarRecogidaContacto == "0") {
                    html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_origen();" onmousemove="mostrar_title(\'Editar origen\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                }

                html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + forzarRecogidaRemitente + '</div>';
                html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + forzarRecogidaDireccion + ', ' + forzarRecogidaCodigoPostal + ' ' + forzarRecogidaPoblacion + '</div>';
                document.getElementById('nueva_recogidas_resumen_origen').innerHTML = html
                html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + forzarRecogidaPais + '</div>';
                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + forzarRecogidaRemitente + '</div>';
                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + forzarRecogidaDireccion + ', ' + forzarRecogidaCodigoPostal + ' ' + forzarRecogidaPoblacion + '</div>';
                document.getElementById('nueva_recogidas_resumen_origen_resumen').innerHTML = html
                document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "58px";
            }

            if (permisoForzarRecogidaContacto == "1" && idcliente != "17170") { //FRANC WIDEX CORONAVIRUS 26/03/20

                var parametros = {
                    "idDireccion": idDireccionHabitual
                };

                $.ajax({
                    data: parametros,
                    url: 'cargar_direccion.php',
                    type: 'post',
                    success: function (response) {

                        forzarRecogidaPais = response[16].toUpperCase();
                        forzarRecogidaRemitente = response[0];
                        forzarRecogidaContacto = response[14];
                        forzarRecogidaCodigoPostal = response[2];
                        forzarRecogidaPoblacion = response[3];
                        forzarRecogidaDireccion = response[4];
                        forzarRecogidaTelefono = response[5];
                        forzarRecogidaEmail = response[7];
                        forzarRecogidaObservaciones = response[8];

                        nuevaRecogidaPaisOrigen = forzarRecogidaPais;
                        nuevaRecogidaRemitente = forzarRecogidaRemitente;
                        nuevaRecogidaCpOrigen = forzarRecogidaCodigoPostal;
                        nuevaRecogidaPoblacionOrigen = forzarRecogidaPoblacion;
                        nuevaRecogidaDireccionOrigen = forzarRecogidaDireccion;
                        nuevaRecogidaTelefonoOrigen = forzarRecogidaTelefono;
                        nuevaRecogidaEmailOrigen = forzarRecogidaEmail;
                        nuevaRecogidaContacto = forzarRecogidaContacto;
                        document.getElementById('nueva_recogida_observaciones_recogida').value = forzarRecogidaObservaciones;

                        document.getElementById('nueva_recogida_formulario_pais_origen').value = forzarRecogidaPais;
                        document.getElementById('nueva_recogida_formulario_remitente').value = forzarRecogidaRemitente;
                        document.getElementById('nueva_recogida_formulario_cp_origen').value = forzarRecogidaCodigoPostal;
                        document.getElementById('nueva_recogida_formulario_poblacion_origen').value = forzarRecogidaPoblacion;
                        document.getElementById('nueva_recogida_formulario_direccion_origen').value = forzarRecogidaDireccion;
                        document.getElementById('nueva_recogida_formulario_telefono_origen').value = forzarRecogidaTelefono;
                        document.getElementById('nueva_recogida_formulario_email_origen').value = forzarRecogidaEmail;
                        document.getElementById('nueva_recogida_formulario_contacto').value = forzarRecogidaContacto;
                        document.getElementById('nueva_recogida_formulario_observaciones_recogida').value = forzarRecogidaObservaciones;

                        canalizacion(forzarRecogidaCodigoPostal, forzarRecogidaPoblacion, 'listado_buscar_remitente');
                        var html = "";

                        html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + forzarRecogidaPais + '</div>';
                        html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + forzarRecogidaRemitente + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario:</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + forzarRecogidaDireccion + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + forzarRecogidaCodigoPostal + '&nbsp;' + forzarRecogidaPoblacion + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + forzarRecogidaTelefono + '</div>';
                        html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + forzarRecogidaEmail + '</div>';

                        document.getElementById('datos_remitente').innerHTML = html;

                        document.getElementById('nueva_recogida_observaciones_recogida').style.display = "block";

                        html = "";

                        html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + forzarRecogidaPais + '</div>';

                        if (permisoForzarRecogidaContacto == "0") {
                            html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_origen();" onmousemove="mostrar_title(\'Editar origen\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                        }

                        html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + forzarRecogidaRemitente + '</div>';
                        html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + forzarRecogidaDireccion + ', ' + forzarRecogidaCodigoPostal + ' ' + forzarRecogidaPoblacion + '</div>';

                        document.getElementById('nueva_recogidas_resumen_origen').innerHTML = html

                        html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + forzarRecogidaPais + '</div>';
                        html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + forzarRecogidaRemitente + '</div>';
                        html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + forzarRecogidaDireccion + ', ' + forzarRecogidaCodigoPostal + ' ' + forzarRecogidaPoblacion + '</div>';

                        document.getElementById('nueva_recogidas_resumen_origen_resumen').innerHTML = html

                        document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "58px";

                        document.getElementById('nueva_recogida_buscar_remitente').style.display = "none";
                        document.getElementById('boton_abrir_nuevo_remitente').style.display = "none";
                        document.getElementById('boton_abrir_direcciones').style.display = "none";

                        document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "87px";

                        document.getElementById('nueva_recogida_formulario_pais_origen').readOnly = true;
                        document.getElementById('nueva_recogida_formulario_remitente').readOnly = true;
                        document.getElementById('nueva_recogida_formulario_contacto').readOnly = true;
                        document.getElementById('nueva_recogida_formulario_cp_origen').readOnly = true;
                        document.getElementById('nueva_recogida_formulario_poblacion_origen').readOnly = true;
                        document.getElementById('nueva_recogida_formulario_direccion_origen').readOnly = true;
                        document.getElementById('nueva_recogida_formulario_telefono_origen').readOnly = true;
                        document.getElementById('nueva_recogida_formulario_email_origen').readOnly = true;

                        document.getElementById('boton_buscar_direccion_habitual_formulario').style.display = "none";
                        document.getElementById('boton_buscar_poblacion_formulario').style.display = "none";
                        document.getElementById('nueva_recogida_formulario_contacto').style.width = "281px"
                        document.getElementById('nueva_recogida_formulario_direccion_origen').style.width = "281px"
                    },
                    dataType: "json"
                });





            }

            arrayDatosPaletRecogida = new Array();
            arrayDatosPaletRecogida[0] = {
                'peso': 100,
                'alto': 80,
                'tipo': 'MQ'
            };
            actualizaNumeroPalets(1);
            actualizaNumeroPaletsClasico(1);
            $("#nueva_recogida_bultos_palet").val(1);
            $("#nueva_recogida_bultos_palet_clas").val(1);




            /*********************************************************************************
             *
             *									FRANC 18/03/19
             *
             *********************************************************************************/

            $.ajax({
                url: 'comprobar_num_recogidas.php',
                success: function (response) {

                    if (response > 0) {
                        document.getElementById('div_importar_recogidas').innerHTML = "";
                        document.getElementById('div_importar_recogidas').style.height = "";


                        var html = "";

                        html = html + '<div class="titulo"><div style="float:left">Nueva recogida</div></div>';
                        html = html + '<div class="subrayado_titulo"></div>';
                        html = html + '<div style="float:left; width:100%; margin-top:15px; text-align: center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                        html = html + '<div style="float:left; width:100%; margin-top:25px; text-align:center; font-family:&quot;negrita&quot;; font-size: 18px">Solo puede solicitar una recogida diaria.</div>';

                        document.getElementById('div_nueva_recogida').style.height = "";
                        document.getElementById('div_nueva_recogida').innerHTML = html;

                    }

                },
                dataType: "json"
            });


            /*********************************************************************************/





            /************************************************************
             *       FRANC WIDEX CORONAVIRUS 26/03/20
             ***********************************************************/


            if (idcliente == '17170') {
                //cambiar_introduccion_destino('destinatarios');

                document.getElementById('nueva_recogida_formulario_pais_destino').value = 'ESPAÑA';
                document.getElementById('nueva_recogida_formulario_buscar_destinatario').value = '';
                document.getElementById('nueva_recogida_formulario_cp_destino').value = '';
                document.getElementById('nueva_recogida_formulario_poblacion_destino').value = '';
                document.getElementById('nueva_recogida_formulario_direccion_destino').value = '';
                document.getElementById('nueva_recogida_formulario_telefono_destino').value = '';
                document.getElementById('nueva_recogida_formulario_email_destino').value = '';
                document.getElementById('nueva_recogida_formulario_movil_destino').value = "";

                contador_widex = 0;
            }









            $("#listado_buscar_centro_coste").html("");
            $("#listado_formulario_buscar_centro_coste").html("");
            $("#nueva_recogida_centro_coste_nombre").val("");
            $("#nueva_recogida_formulario_centro_coste_nombre").val("");
            global_centroDeCoste = "";
            cobrarKM = 0;
            cobrarZona = 0;







            /**************************************************************
             *20/09/2021 cliente externo proyecto clientes fuera zona (FRANC)
             ***************************************************************/



            if (tipo_cliente == "Externo") {
                console.log("es externo! rehago el formulario")

                nuevaRecogidaIdDireccionDestino = 0;

                nuevaRecogidaCodigoDestinatario = "";
                nuevaRecogidaDestinatario = "";
                nuevaRecogidaCp = "";
                nuevaRecogidaPoblacion = "";
                nuevaRecogidaDireccion = "";
                nuevaRecogidaTelefono = "";
                nuevaRecogidaMovil = "";
                nuevaRecogidaEmail = "";
                nuevaRecogidaPais = "ESPAÑA";
                document.getElementById('nueva_recogida_formulario_pais_destino').value = "ESPAÑA";
                document.getElementById('nueva_recogida_formulario_buscar_destinatario').value = "";
                document.getElementById('nueva_recogida_formulario_cp_destino').value = "";
                document.getElementById('nueva_recogida_formulario_poblacion_destino').value = "";
                document.getElementById('nueva_recogida_formulario_direccion_destino').value = "";
                document.getElementById('nueva_recogida_formulario_telefono_destino').value = "";
                document.getElementById('nueva_recogida_formulario_email_destino').value = "";
                document.getElementById('nueva_recogida_formulario_movil_destino').value = "";
                nuevaRecogidaIdRuta = rutaPredeterminada;

                document.getElementById('nueva_recogida_direcciones_origen').style.display = 'none';
                document.getElementById('listado_buscar_destinatario').style.setProperty("margin-top", "30px", "important");
                document.getElementById('boton_anadir_mis_direcciones').style.display = 'block';
                document.getElementById('boton_anadir_mis_direcciones').style.setProperty("margin-top", "0px");
                document.getElementById('boton_anadir_mis_direcciones').style.setProperty("margin-bottom", "225px");

                var i = 0
                var encontrado = false;
                while (i < direccionesDestino.length && encontrado == false) {
                    if (direccionesDestino[i][7] == 1) {

                        console.log("un dos probando");

                        nuevaRecogidaIdDireccionExterno = direccionesDestino[i][0]

                        nuevaRecogidaRemitente = direccionesDestino[i][1];
                        nuevaRecogidaCpOrigen = direccionesDestino[i][2];
                        nuevaRecogidaPoblacionOrigen = direccionesDestino[i][3];
                        nuevaRecogidaDireccionOrigen = direccionesDestino[i][4];
                        nuevaRecogidaTelefonoOrigen = direccionesDestino[i][5];
                        nuevaRecogidaEmailOrigen = direccionesDestino[i][6];
                        nuevaRecogidaPaisOrigen = direccionesDestino[i][8].toUpperCase();

                        document.getElementById('nueva_recogida_formulario_pais_origen').value = nuevaRecogidaPaisOrigen;
                        document.getElementById('nueva_recogida_formulario_remitente').value = nuevaRecogidaRemitente;
                        document.getElementById('nueva_recogida_formulario_cp_origen').value = nuevaRecogidaCpOrigen;
                        document.getElementById('nueva_recogida_formulario_poblacion_origen').value = nuevaRecogidaPoblacionOrigen;
                        document.getElementById('nueva_recogida_formulario_direccion_origen').value = nuevaRecogidaDireccionOrigen;
                        document.getElementById('nueva_recogida_formulario_telefono_origen').value = nuevaRecogidaTelefonoOrigen;
                        document.getElementById('nueva_recogida_formulario_email_origen').value = nuevaRecogidaEmailOrigen;

                        encontrado = true;

                    }
                    i = i + 1;
                }


                if (encontrado == true) {
                    var html = "";
                    html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPaisOrigen + '</div>';
                    html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_origen();" onmousemove="mostrar_title(\'Editar origen\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                    html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaRemitente + '</div>';
                    html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccionOrigen + ', ' + nuevaRecogidaCpOrigen + ' ' + nuevaRecogidaPoblacionOrigen + '</div>';
                    document.getElementById('nueva_recogidas_resumen_origen').innerHTML = html
                    html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPaisOrigen + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaRemitente + '</div>';
                    html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccionOrigen + ', ' + nuevaRecogidaCpOrigen + ' ' + nuevaRecogidaPoblacionOrigen + '</div>';
                    document.getElementById('nueva_recogidas_resumen_origen_resumen').innerHTML = html
                    canalizacion(nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, 'listado_buscar_remitente');
                }


                document.getElementById('boton_nueva_recogida_siguiente_origen').style.setProperty("margin-top", "42px");
                document.getElementById('listado_buscar_remitente').style.setProperty("margin-top", "287px");

                document.getElementById('nueva_recogida_direcciones_externos').style.display = 'block';
                nueva_recogida_dibujar_direcciones_externos();
            }




            /********************************************
             *      WIDEX SUSANA 25/04/2022     GI-62
             *******************************************/
            /********************************************************
             *    SUSANA 26/01/2023   REUNION FRANC, TODOS LOS USUARIOS DEPARTAMENTO FIJO A LOGISTICA
             *******************************************************/

            if ("<?php echo $_SESSION["idCliente"]; ?>" == '17170') {
                if ("<?php echo $_SESSION["codigo"]; ?>" == '17170' ||
                    "<?php echo $_SESSION["codigo"]; ?>" == 'i.alcega@widex.es' ||
                    "<?php echo $_SESSION["codigo"]; ?>" == 'contabilidad@widex.es' ||
                    "<?php echo $_SESSION["codigo"]; ?>" == 'm.bonavia@widex.es' ||
                    "<?php echo $_SESSION["codigo"]; ?>" == 'o.reyes@widex.es' ||
                    "<?php echo $_SESSION["codigo"]; ?>" == 'm.quintana@widex.es'
                ) {
                    var encontrado = false;
                    var i = 0;

                    while (i < departamentos.length && encontrado == false) {
                        if (departamentos[i][2] == "ALMACEN") {
                            encontrado = true;
                            document.getElementById('nueva_recogida_departamento_nombre').value = departamentos[i][2];
                            document.getElementById('nueva_recogida_formulario_departamento_nombre').value = departamentos[i][2];
                            nuevaRecogidaDepartamento = departamentos[i][1];
                        }
                        i++;
                    }

                } else if ("<?php echo $_SESSION["codigo"]; ?>" !== '17170' &&
                    "<?php echo $_SESSION["codigo"]; ?>" !== 'i.alcega@widex.es' &&
                    "<?php echo $_SESSION["codigo"]; ?>" !== 'contabilidad@widex.es' &&
                    "<?php echo $_SESSION["codigo"]; ?>" !== 'm.bonavia@widex.es' &&
                    "<?php echo $_SESSION["codigo"]; ?>" !== 'o.reyes@widex.es' &&
                    "<?php echo $_SESSION["codigo"]; ?>" !== 'm.quintana@widex.es'
                ) {
                    var encontrado = false;
                    var i = 0;

                    while (i < departamentos.length && encontrado == false) {
                        if (departamentos[i][2] == "RETAIL-FAU-EXP") {
                            encontrado = true;
                            document.getElementById('nueva_recogida_departamento_nombre').value = departamentos[i][2];
                            document.getElementById('nueva_recogida_formulario_departamento_nombre').value = departamentos[i][2];
                            nuevaRecogidaDepartamento = departamentos[i][1];
                        }

                        i = i + 1;
                    }
                }
            }

            /******************************************* */


            /******************************************* */



            /********************************************
             *      WIDEX SUSANA 28/04/2022     GI-93
             *******************************************/

            if ("<?php echo $_SESSION["idCliente"]; ?>" == '17170') {
                document.getElementById('div_nuevo_destino_guardar').style.display = 'none';
            }

            /***************************************** */





            $('#cargando').fadeOut(100);
        }
        /**************************************************************
         *			CAMBIO TIPO DE FORMULARIO NUEVA RECOGIDA
         ***************************************************************/
        function cambiar_formulario_nueva_recogida(mostrar, ocultar) {
            document.getElementById(mostrar).style.display = "block";
            document.getElementById(mostrar + '_boton').style.display = "none";
            document.getElementById(ocultar).style.display = "none";
            document.getElementById(ocultar + '_boton').style.display = "block";
            limpiar_formulario_nueva_recogida();
            if (mostrar == "nueva_recogida_formulario_formulario") {
                redias2();
            }
        }

        /**************************************************************
         *							RECOGIDAS
         ***************************************************************/
        //IACI-16 (limite fecha consultas)
        var desdeAntes;
        var hastaAntes;

        function cargar_recogidas() {
            var desde = document.getElementById('recogidas_fecha_desde').value;
            var hasta = document.getElementById('recogidas_fecha_hasta').value;
            var tipo = document.getElementById('recogidas_fecha_tipo').value;

            //IACI-16 (limitacion fechas seleccion)
            if (!compruebaIntervaloFechas(desde, hasta, false)) {
                $('#cargando').fadeOut(100);
                Swal.fire({
                    html: "Sólo es posible consultar un rango de 31 días."
                });
                $("#recogidas_fecha_desde").val(desdeAntes);
                $("#recogidas_fecha_hasta").val(hastaAntes);
                return false;
            } else {
                $('#cargando').show();
                var parametros = {
                    "desde": desde,
                    "hasta": hasta,
                    "tipo": tipo,
                    "etiquetas": JSON.stringify(etiquetasFiltros)
                }
                $.ajax({
                    data: parametros,
                    url: 'cargar_recogidas.php',
                    type: 'post',
                    success: function (response) {
                        //IACI-16 limite fecha consulta
                        desdeAntes = desde;
                        hastaAntes = hasta;
                        $("#mostrar_recogidas").html(response);
                        $('#cargando').hide();
                    }
                });
            }
        }
        /**************************************************************
         *						IMPORTAR RECOGIDAS
         ***************************************************************/
        function cargar_recogidas_consolidar() {
            $.ajax({
                url: 'cargar_recogidas_consolidar.php',
                success: function (response) {
                    $("#mostrar_recogidas_consolidar").html(response);
                }
            });
        }

        /***************************************************************************************************************************
         * ENRUTAMIENTO
         ****************************************************************************************************************************/
        function enrutar(arg_cporigen, arg_servicio, arg_peso) {
            var existe = false;

            //globales
            var globalesString = JSON.stringify(<?php echo $miRuta->dameGlobalesRecogida(); ?>);
            var globales = {};
            globales = JSON.parse(globalesString);
            //console.log("GLOBALES");
            //console.log(globales);
            //propias
            var propiasString = JSON.stringify(<?php echo $miRuta->damePropiasRecogida(); ?>);
            var propias = {};
            propias = JSON.parse(propiasString);
            //console.log("PROPIAS");
            //console.log(propias);

            //preferida
            var preferidaString = JSON.stringify(<?php echo $miRuta->dameRutaPreferidaRecogida(); ?>);
            var preferida = {};
            preferida = JSON.parse(preferidaString);
            //console.log("PREFERIDA");
            //console.log(preferida);
            //standar
            var standarString = JSON.stringify(<?php echo $miRuta->dameStandarRecogida(); ?>);
            var standar = {};
            standar = JSON.parse(standarString);
            //console.log("ESTANDAR");
            //console.log(standar);

            //BUSCO SI EXISTEN ENRUTAMIENTO GLOBALES
            //PRIMER NIVEL
            var globalesCount = Object.keys(globales).length;
            var propiasCount = Object.keys(propias).length;
            var standarCount = Object.keys(standar).length;

            //console.log("RECIBO");
            //console.log("Provincia: " + nuevoEnvioIdProvincia + " | CP: " + arg_cporigen + " | Servicio: " + arg_servicio + " | Peso: " + arg_peso);
            i = 0;
            while (i < globalesCount && existe == false) {
                if ((nuevoEnvioIdProvincia == globales[(i)].idProvincia || arg_cporigen == globales[(i)].idPoblacion || arg_servicio == globales[(i)].idServicio) && arg_peso >= globales[(i)].pesoDesde && arg_peso <= globales[(i)].pesoHasta && nuevoEnvioIdProvincia != "") {
                    existe = true;
                    console.log("GLOBAL -> " + globales[(i)].idRuta);
                    return globales[(i)].idRuta;
                }

                i = i + 1;
            }
            //BUSCO SI EXISTEN ENRUTAMIENTOS ESPECIALES PARA EL CLIENTE 2 nivel
            if (existe == false) {
                existe = false;
                i = 0;
                while (i < propiasCount && existe == false) {
                    if ((nuevoEnvioIdProvincia == propias[(i)].idProvincia || arg_cporigen == propias[(i)].idPoblacion || arg_servicio == propias[(i)].idServicio) && arg_peso >= propias[(i)].pesoDesde && arg_peso <= propias[(i)].pesoHasta && nuevoEnvioIdProvincia != "") {
                        if ((propias[(i)].direccionHabitual == null || propias[(i)].direccionHabitual == "") && (propias[(i)].departamento == null || propias[(i)].departamento == "") && (propias[(i)].referencia == null || propias[(i)].referencia == "")) {
                            existe = true;
                            console.log("PROPIA -> " + propias[(i)].idRuta);
                            return propias[(i)].idRuta;
                        } else if (propias[(i)].direccionHabitual === codigoDireccionSeleccionada) {
                            existe = true;
                            console.log("PROPIA -> " + propias[(i)].idRuta);
                            return propias[(i)].idRuta;
                        }
                    }

                    i = i + 1;
                }
            }
            //3 nivel            
            if (preferida !== null && preferida !== "") {
                existe = true;
                console.log("PREFERIDA -> " + preferida);
                return preferida;
            }
            //BUSCO SI EXISTEN ENRUTAMIENTO 4 nivel
            if (existe == false) {
                i = 0;
                while (i < standarCount && existe == false) {
                    if ((nuevoEnvioIdProvincia == standar[(i)].idProvincia || arg_cporigen == standar[(i)].idPoblacion || arg_servicio == standar[(i)].idServicio) && arg_peso >= standar[(i)].pesoDesde && arg_peso <= standar[(i)].pesoHasta && nuevoEnvioIdProvincia != "") {
                        existe = true;
                        console.log("ESTANDAR -> " + standar[(i)].idRuta);
                        return standar[(i)].idRuta;
                    }

                    i = i + 1;
                }
            }
            if (existe == false) {
                console.log("PREDETERMINADA -> " + rutaPredeterminada);
                return rutaPredeterminada;
            }
        }


        /**************************************************************
         *						CANALIZACION
         ***************************************************************/
        function canalizacion(cp, poblacion, origen) {
            var rutaAntigua = nuevaRecogidaIdRuta
            console.log("");
            console.log("Funcion Canalizacion");
            console.log("----------------------------------------");
            console.log("CP -> " + cp);
            console.log("Poblacion -> " + poblacion);
            console.log("Origen -> " + origen);
            console.log("Ruta antigua -> " + rutaAntigua);
            console.log("----------------------------------------");
            console.log("");


            //IT-17
            /* 
                @date: 2022-11-28
                Comprobamos si tenemos permiso para poder grabar el recogidas.
            */
            // con la zona y pasis de origen
            //comprobamos que tengamos datos, sino pasamos
            var param = {
                "tipo": "RECOGIDAS",
                "idZona": nuevaRecogidaIdZonaOrigen,
                "pais": nuevaRecogidaPaisOrigen
            };
            //quitamos la async para no interferir con la grabacion del envio.
            $.ajax({
                url: 'comprobar_limitaciones_zona.php',
                data: param,
                method: 'post',
                async: false,
                success: function (response) {
                    var respuesta = parseInt(response.count);
                    if (respuesta > 0) {
                        //impedir grabacion de la recogida.
                        //inhablitamos el boton formulario clasico
                        $("#boton_nueva_recogida_formulario_guardar").attr("disabled", "disabled");
                        //ponemos el timeout, por que hay un control que refresca el boton.
                        setTimeout(() => {
                            $("#boton_nueva_recogida_formulario_guardar").attr("disabled", "disabled");
                        }, 500);

                        //formulario wizard
                        $("#boton_nuevo_envio_siguiente_destino").attr("disabled", "disabled");

                        Swal.fire({
                            text: "No tiene permiso para grabar envios a esa zona/pais."
                        });
                        return false;
                    } else {
                        //formulario clasico
                        $("#boton_nueva_recogida_formulario_guardar").removeAttr("disabled");

                        //formulario wizard
                        $("#boton_nuevo_envio_siguiente_destino").removeAttr("disabled");
                    }
                },
                dataType: "json"
            });

            // con la zona y pasis de destino
            var param = {
                "tipo": "RECOGIDAS",
                "idZona": nuevaRecogidaIdZonaDestino,
                "pais": nuevaRecogidaPais
            };
            //quitamos la async para no interferir con la grabacion del envio.
            $.ajax({
                url: 'comprobar_limitaciones_zona.php',
                data: param,
                method: 'post',
                async: false,
                success: function (response) {
                    var respuesta = parseInt(response.count);
                    if (respuesta > 0) {
                        //impedir grabacion de la recogida.
                        //inhablitamos el boton formulario clasico
                        $("#boton_nueva_recogida_formulario_guardar").attr("disabled", "disabled");
                        //ponemos el timeout, por que hay un control que refresca el boton.
                        setTimeout(() => {
                            $("#boton_nueva_recogida_formulario_guardar").attr("disabled", "disabled");
                        }, 500);

                        //formulario wizard
                        $("#boton_nuevo_envio_siguiente_destino").attr("disabled", "disabled");

                        Swal.fire({
                            text: "No tiene permiso para grabar envios a esa zona/pais."
                        });
                        return false;
                    } else {
                        //formulario clasico
                        $("#boton_nueva_recogida_formulario_guardar").removeAttr("disabled");

                        //formulario wizard
                        $("#boton_nuevo_envio_siguiente_destino").removeAttr("disabled");
                    }
                },
                dataType: "json"
            });




            var paisOrigen = "ESPAÑA";
            var paisDestino = "ESPAÑA";
            var servicio = "";
            var peso = "";
            if (origen == "listado_buscar_remitente" || origen == "listado_buscar_destinatario") {
                paisOrigen = nuevaRecogidaPaisOrigen.toUpperCase();
                paisDestino = nuevaRecogidaPais.toUpperCase();
                if (document.getElementById('nueva_recogida_servicio'))
                    servicio = document.getElementById('nueva_recogida_servicio').value;

                peso = document.getElementById('nueva_recogida_peso').value;
            } else if (origen == "editar_origen") {
                paisOrigen = document.getElementById('editar_origen_pais').value.toUpperCase();
                paisDestino = nuevaRecogidaPais.toUpperCase();

                if (document.getElementById('nueva_recogida_servicio'))
                    servicio = document.getElementById('nueva_recogida_servicio').value;

                peso = document.getElementById('nueva_recogida_peso').value;
            } else if (origen == "editar_destino") {
                paisOrigen = nuevaRecogidaPaisOrigen.toUpperCase();
                paisDestino = document.getElementById('editar_destino_pais').value.toUpperCase();

                if (document.getElementById('nueva_recogida_servicio'))
                    servicio = document.getElementById('nueva_recogida_servicio').value;

                peso = document.getElementById('nueva_recogida_peso').value;
            } else if (origen == "listado_formulario_buscar_codigo_postal_origen" || origen == "listado_formulario_buscar_origen" || origen == "listado_formulario_buscar_codigo_postal_destino" || origen == "listado_formulario_buscar_destinatario") {
                paisOrigen = document.getElementById('nueva_recogida_formulario_pais_origen').value.toUpperCase();
                paisDestino = document.getElementById('nueva_recogida_formulario_pais_destino').value.toUpperCase();
                if (document.getElementById('nueva_recogida_formulario_servicio'))
                    servicio = document.getElementById('nueva_recogida_formulario_servicio').value;
                peso = document.getElementById('nueva_recogida_formulario_peso').value;
            } else if (origen == "listado_consolidar_buscar_origen" || origen == "listado_consolidar_buscar_destino") {
                rutaAntigua = document.getElementById('consolidar_recogida_ruta').value;

                paisOrigen = document.getElementById('consolidar_recogida_pais_origen').value.toUpperCase();
                paisDestino = document.getElementById('consolidar_recogida_pais_destino').value.toUpperCase();

                if (document.getElementById('consolidar_recogida_servicio'))
                    servicio = document.getElementById('consolidar_recogida_servicio').value;

                peso = document.getElementById('consolidar_recogida_peso').value;
            }

            if ((paisOrigen == "ESPAÑA" && (paisDestino == "PORTUGAL" || paisDestino == "ANDORRA" || paisDestino == "ESPAÑA")) || (paisOrigen == "PORTUGAL" && paisDestino == "ESPAÑA") || (paisOrigen == "ANDORRA" && paisDestino == "ESPAÑA")) {
                var existe = false;
                var i = 0;
                var idPoblacion = 0;
                while (i < poblaciones.length && existe == false) {
                    if (poblaciones[i][1].toUpperCase() == poblacion.toUpperCase() && poblaciones[i][2].toUpperCase() == cp.toUpperCase()) {
                        existe = true;
                        idPoblacion = poblaciones[i][0];

                        if (origen == "listado_buscar_remitente" || origen == "editar_origen" || origen == "listado_formulario_buscar_codigo_postal_origen" || origen == "listado_formulario_buscar_origen") {
                            nuevoEnvioIdProvincia = poblaciones[i][3];
                        } else if (origen == "listado_consolidar_buscar_origen" || origen == "listado_consolidar_buscar_destino") {
                            document.getElementById('consolidar_recogida_provincia').value = poblaciones[i][3];
                        }
                    }

                    i = i + 1;
                }

                //SI CAMBIO LOS DATOS DE ORIGEN O DESTINO DEBO DE ENRUTAR
                if (origen == "listado_buscar_remitente" || origen == "editar_origen" || origen == "listado_formulario_buscar_codigo_postal_origen" || origen == "listado_formulario_buscar_origen") {
                    nuevaRecogidaIdRuta = enrutar(cp, servicio, peso);
                    console.log("Resultado enrutar ->" + nuevaRecogidaIdRuta)
                } else if (origen == "listado_consolidar_buscar_origen" || origen == "listado_consolidar_buscar_destino") {
                    document.getElementById('consolidar_recogida_ruta').value = enrutar(cp, servicio, peso);
                    console.log("Resultado enrutar (consolidar) ->" + document.getElementById('consolidar_recogida_ruta').value)
                } else if (origen == "listado_buscar_destinatario" || origen == "editar_destino" || origen == "listado_formulario_buscar_codigo_postal_destino" || origen == "listado_formulario_buscar_destino") {
                    //nuevaRecogidaIdRuta = enrutar(cp, servicio, peso);
                    console.log("Resultado enrutar ->" + nuevaRecogidaIdRuta)
                }


                if (document.getElementById('ventana_consolidar_recogida').style.display == 'block') {
                    if (document.getElementById('consolidar_recogida_ruta').value == "1") {
                        if (origen == "listado_consolidar_buscar_origen" || origen == "listado_consolidar_buscar_destino") {
                            document.getElementById('consolidar_recogida_bultos').readOnly = false;
                            $("label[for='consolidar_recogida_aviso_sms']").css({
                                "text-decoration": "none",
                                "cursor": "pointer"
                            });

                            $("label[for='consolidar_recogida_aviso_email_origen']").css({
                                "text-decoration": "none",
                                "cursor": "pointer"
                            });

                            $("label[for='consolidar_recogida_aviso_email_destino']").css({
                                "text-decoration": "none",
                                "cursor": "pointer"
                            });
                            $("#consolidar_recogida_aviso_sms").prop("disabled", "").prop("checked", false);
                            $("#consolidar_recogida_aviso_email_origen").prop("disabled", "").prop("checked", false);
                            $("#consolidar_recogida_aviso_email_destino").prop("disabled", "").prop("checked", false);
                        }
                    } else if (document.getElementById('consolidar_recogida_ruta').value == "6") {
                        if (origen == "listado_consolidar_buscar_origen" || origen == "listado_consolidar_buscar_destino") {
                            $("label[for='consolidar_recogida_aviso_sms']").css({
                                "color": "silver",
                                "cursor": "default"
                            });
                            $("label[for='consolidar_recogida_aviso_sms']").attr("disabled", "disabled");

                            $("label[for='consolidar_recogida_aviso_email_origen']").css({
                                "color": "silver",
                                "cursor": "default"
                            });
                            $("label[for='consolidar_recogida_aviso_email_origen']").attr("disabled", "disabled");

                            $("label[for='consolidar_recogida_aviso_email_destino']").css({
                                "color": "silver",
                                "cursor": "default"
                            });
                            $("label[for='consolidar_recogida_aviso_email_destino']").attr("disabled", "disabled");

                            $("#consolidar_recogida_aviso_sms").prop("disabled", "disabled").prop("checked", false);
                            $("#consolidar_recogida_aviso_email_origen").prop("disabled", "disabled").prop("checked", false);
                            $("#consolidar_recogida_aviso_email_destino").prop("disabled", "disabled").prop("checked", false);
                        }
                    }
                } else {
                    if (nuevaRecogidaIdRuta == "1") {
                        if (origen == "listado_buscar_remitente" || origen == "listado_buscar_destinatario" || origen == "editar_origen" || origen == "editar_destino") {
                            document.getElementById('nueva_recogida_bultos').readOnly = false;
                            $("label[for='nueva_recogida_aviso_sms']").css({
                                "text-decoration": "none",
                                "cursor": "pointer"
                            });

                            $("label[for='nueva_recogida_aviso_email_destino']").css({
                                "text-decoration": "none",
                                "cursor": "pointer"
                            });

                            $("label[for='nueva_recogida_aviso_email_origen']").css({
                                "text-decoration": "none",
                                "cursor": "pointer"
                            });
                            $("#nueva_recogida_aviso_sms").prop("disabled", "").prop("checked", false);
                            $("#nueva_recogida_aviso_email_destino").prop("disabled", "").prop("checked", false);
                            $("#nueva_recogida_aviso_email_origen").prop("disabled", "").prop("checked", false);
                        } else if (origen == "listado_formulario_buscar_codigo_postal_origen" || origen == "listado_formulario_buscar_origen" || origen == "listado_formulario_buscar_codigo_postal_destino" || origen == "listado_formulario_buscar_destinatario") {
                            document.getElementById('nueva_recogida_formulario_bultos').readOnly = false;
                            $("label[for='nueva_recogida_formulario_aviso_sms']").css({
                                "text-decoration": "none",
                                "cursor": "pointer"
                            });

                            $("label[for='nueva_recogida_formulario_aviso_email_origen']").css({
                                "text-decoration": "none",
                                "cursor": "pointer"
                            });

                            $("label[for='nueva_recogida_formulario_aviso_email_destino']").css({
                                "text-decoration": "none",
                                "cursor": "pointer"
                            });
                            $("#nueva_recogida_formulario_aviso_sms").prop("disabled", "").prop("checked", false);
                            $("#nueva_recogida_formulario_aviso_email_origen").prop("disabled", "").prop("checked", false);
                            $("#nueva_recogida_formulario_aviso_email_destino").prop("disabled", "").prop("checked", false);
                        }
                    } else if (nuevaRecogidaIdRuta == "6") {
                        if (origen == "listado_buscar_remitente" || origen == "listado_buscar_destinatario" || origen == "editar_origen" || origen == "editar_destino") {
                            $("label[for='nueva_recogida_aviso_sms']").css({
                                "color": "silver",
                                "cursor": "default"
                            });

                            $("label[for='nueva_recogida_aviso_email_destino']").css({
                                "color": "silver",
                                "cursor": "default"
                            });

                            $("label[for='nueva_recogida_aviso_email_origen']").css({
                                "color": "silver",
                                "cursor": "default"
                            });
                            $("#nueva_recogida_aviso_sms").prop("disabled", "disabled").prop("checked", false);
                            $("#nueva_recogida_aviso_email_destino").prop("disabled", "disabled").prop("checked", false);
                            $("#nueva_recogida_aviso_email_origen").prop("disabled", "disabled").prop("checked", false);
                        } else if (origen == "listado_formulario_buscar_codigo_postal_origen" || origen == "listado_formulario_buscar_origen" || origen == "listado_formulario_buscar_codigo_postal_destino" || origen == "listado_formulario_buscar_destinatario") {
                            $("label[for='nueva_recogida_formulario_aviso_sms']").css({
                                "color": "silver",
                                "cursor": "default"
                            });

                            $("label[for='nueva_recogida_formulario_aviso_email_origen']").css({
                                "color": "silver",
                                "cursor": "default"
                            });

                            $("label[for='nueva_recogida_formulario_aviso_email_destino']").css({
                                "color": "silver",
                                "cursor": "default"
                            });
                            $("#nueva_recogida_formulario_aviso_sms").prop("disabled", "disabled").prop("checked", false);
                            $("#nueva_recogida_formulario_aviso_email_origen").prop("disabled", "disabled").prop("checked", false);
                            $("#nueva_recogida_formulario_aviso_email_destino").prop("disabled", "disabled").prop("checked", false);
                        }
                    }
                }

                var tipoEnvio = "undefined";
                var origin = "undefined";
                if (origen == "listado_buscar_destinatario" || origen == "listado_buscar_remitente") {
                    tipoEnvio = $("#nueva_recogida_servicio option:selected").attr("tipo");
                    origin = "wz";
                } else if (origen == "listado_formulario_buscar_codigo_postal_origen" || origen == "listado_formulario_buscar_codigo_postal_destino") {
                    tipoEnvio = $("#nueva_recogida_formulario_servicio option:selected").attr("tipo");
                    origin = "cls";
                }

                try {
                    if (tipoEnvio.toUpperCase() == "PALETERIA") {
                        setRecogidaComoPalet(true, origin);
                    } else {
                        setRecogidaComoPalet(false, origin);
                    }
                } catch (error) {
                    console.info(error);

                }


                var devuelve = false;
                if (idPoblacion != 0) {
                    existe = false;
                    i = 0;


                    if (document.getElementById('ventana_consolidar_recogida').style.display == "block") {
                        while (i < canalizaciones.length && existe == false) {
                            if (idPoblacion == canalizaciones[i][0] && document.getElementById('consolidar_recogida_ruta').value == canalizaciones[i][1]) {
                                existe = true;

                                if (origen == "listado_consolidar_buscar_origen") {
                                    document.getElementById('consolidar_recogida_agencia_origen').value = canalizaciones[i][2];
                                    document.getElementById('consolidar_recogida_zona_origen').value = canalizaciones[i][3];
                                    document.getElementById('consolidar_recogida_kms_origen').value = canalizaciones[i][4];




                                    //SI LA RUTA HA CAMBIADO DEBO CANALIZAR LA AGENCIA DE DESTINO
                                    if (rutaAntigua != document.getElementById('consolidar_recogida_ruta').value) {
                                        canalizacion(document.getElementById('consolidar_recogida_cp_destino').value, document.getElementById('consolidar_recogida_poblacion_destino').value, 'listado_consolidar_buscar_destino');
                                    }



                                    devuelve = true;
                                } else if (origen == "listado_consolidar_buscar_destino") {
                                    document.getElementById('consolidar_recogida_agencia_destino').value = canalizaciones[i][2];
                                    document.getElementById('consolidar_recogida_zona_destino').value = canalizaciones[i][3];
                                    document.getElementById('consolidar_recogida_kms_destino').value = canalizaciones[i][4];
                                    for (i = 0; i < canalizacionesRecogidas.length; i++) {
                                        if (canalizacionesRecogidas[i][0] == idPoblacion && canalizacionesRecogidas[i][3] == document.getElementById('consolidar_recogida_ruta').value && nuevaRecogidaDestinatario.toUpperCase().indexOf(canalizacionesRecogidas[i][1].toUpperCase()) != -1) {
                                            document.getElementById('consolidar_recogida_agencia_destino').value = canalizacionesRecogidas[i][2];
                                            document.getElementById('consolidar_recogida_zona_destino').value = "PRO";
                                            document.getElementById('consolidar_recogida_kms_destino').value = "0";
                                        }
                                    }

                                    devuelve = true;
                                }
                            }

                            i = i + 1;
                        }
                    } else {
                        while (i < canalizaciones.length && existe == false) {
                            if (idPoblacion == canalizaciones[i][0] && nuevaRecogidaIdRuta == canalizaciones[i][1]) {
                                existe = true;

                                if (origen == "listado_buscar_remitente" || origen == "listado_formulario_buscar_codigo_postal_origen" || origen == "listado_formulario_buscar_origen" || origen == "editar_origen") {
                                    nuevaRecogidaIdAgenciaOrigen = canalizaciones[i][2];
                                    nuevaRecogidaIdZonaOrigen = canalizaciones[i][3];
                                    nuevaRecogidaKmsOrigen = canalizaciones[i][4];

                                    //SI LA RUTA HA CAMBIADO DEBO CANALIZAR LA AGENCIA DE DESTINO
                                    if (rutaAntigua != nuevaRecogidaIdRuta) {
                                        if (origen == "listado_buscar_remitente" || origen == "editar_origen") {
                                            canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');
                                        } else if (origen == "listado_formulario_buscar_codigo_postal_origen" || origen == "listado_formulario_buscar_origen") {
                                            canalizacion(document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, 'listado_formulario_buscar_codigo_postal_destino');
                                        }

                                    }

                                    devuelve = true;
                                } else if (origen == "listado_buscar_destinatario" || origen == "listado_formulario_buscar_codigo_postal_destino" || origen == "listado_formulario_buscar_destinatario" || origen == "editar_destino") {
                                    nuevaRecogidaIdAgenciaDestino = canalizaciones[i][2];
                                    nuevaRecogidaIdZonaDestino = canalizaciones[i][3];
                                    nuevaRecogidaKmsDestino = canalizaciones[i][4];
                                    for (i = 0; i < canalizacionesRecogidas.length; i++) {
                                        if (canalizacionesRecogidas[i][0] == idPoblacion && canalizacionesRecogidas[i][3] == nuevaRecogidaIdRuta && nuevaRecogidaDestinatario.toUpperCase().indexOf(canalizacionesRecogidas[i][1].toUpperCase()) != -1) {
                                            nuevaRecogidaIdAgenciaDestino = canalizacionesRecogidas[i][2];
                                            nuevaRecogidaIdZonaDestino = "PRO";
                                            nuevaRecogidaKmsDestino = "0";
                                        }
                                    }
                                    devuelve = true;

                                }
                            }

                            i = i + 1;
                        }
                    }




                }
                if (document.getElementById('ventana_consolidar_recogida').style.display == "block") {
                    document.getElementById('consolidar_recogida_servicios_complemetarios').style.display = "block";
                } else {
                    if (recogidaEsPalet) {
                        document.getElementById('nueva_recogida_formulario_servicios_complemetarios').style.display = "none";
                        document.getElementById('nueva_recogida_servicios_complemetarios').style.display = "none";
                        document.getElementById('nueva_recogida_servicios_complemetarios_internacional').style.display = "none";

                    } else {
                        document.getElementById('nueva_recogida_formulario_servicios_complemetarios').style.display = "block";
                        document.getElementById('nueva_recogida_servicios_complemetarios').style.display = "block";
                        document.getElementById('nueva_recogida_servicios_complemetarios_internacional').style.display = "none";

                    }
                }
                cargar_servicios();
                return devuelve;
            } else {

                if (document.getElementById('ventana_consolidar_recogida').style.display == "block") {

                    var combo = document.getElementById('consolidar_recogida_servicio');
                    document.getElementById('consolidar_recogida_ruta').value = $('option:selected', combo).attr("ruta");
                    if (document.getElementById('consolidar_recogida_ruta').value == "6")
                        document.getElementById('consolidar_recogida_agencia_origen').value = "INT6";
                    else if (document.getElementById('consolidar_recogida_ruta').value == "5")
                        document.getElementById('consolidar_recogida_agencia_origen').value = "MBXES";
                    else if (document.getElementById('consolidar_recogida_ruta').value == "4")
                        document.getElementById('consolidar_recogida_agencia_origen').value = "PLWYS";
                    document.getElementById('consolidar_recogida_zona_origen').value = "INT";
                    document.getElementById('consolidar_recogida_kms_origen').value = "0";

                    if (document.getElementById('consolidar_recogida_ruta').value == "6")
                        document.getElementById('consolidar_recogida_agencia_destino').value = "INT6";
                    else if (document.getElementById('consolidar_recogida_ruta').value == "5")
                        document.getElementById('consolidar_recogida_agencia_destino').value = "MBXES";
                    else if (document.getElementById('consolidar_recogida_ruta').value == "4")
                        document.getElementById('consolidar_recogida_agencia_destino').value = "PLWYS";
                    document.getElementById('consolidar_recogida_zona_destino').value = "INT";
                    document.getElementById('consolidar_recogida_kms_destino').value = "0";

                    document.getElementById('consolidar_recogida_servicios_complemetarios').style.display = "none";

                    document.getElementById('consolidar_recogida_bultos').readOnly = true;
                    document.getElementById('consolidar_recogida_bultos').value = "1";
                } else {
                    nuevaRecogidaIdAgenciaOrigen = "INT001";
                    //nuevaRecogidaKmsOrigen = "0";

                    nuevaRecogidaIdAgenciaDestino = "INT001";
                    nuevaRecogidaKmsDestino = "0";

                    document.getElementById('nueva_recogida_formulario_servicios_complemetarios').style.display = "none";
                    document.getElementById('nueva_recogida_servicios_complemetarios').style.display = "none";
                    document.getElementById('nueva_recogida_servicios_complemetarios_internacional').style.display = "block";

                    if (origen == "listado_buscar_remitente" || origen == "listado_buscar_destinatario" || origen == "editar_origen" || origen == "editar_destino") {

                        if (document.getElementById('nueva_recogida_servicio').value == "3300" || document.getElementById('nueva_recogida_servicio').value == "3400") {
                            document.getElementById('nueva_recogida_bultos').readOnly = true;
                            document.getElementById('nueva_recogida_bultos').value = "1";
                        } else {
                            document.getElementById('nueva_recogida_bultos').readOnly = false;
                        }



                        if (document.getElementById('nueva_recogida_paso').style.marginLeft == "-1488px")
                            editar_resumen_peso_bultos();
                    } else if (origen == "listado_formulario_buscar_codigo_postal_origen" || origen == "listado_formulario_buscar_origen" || origen == "listado_formulario_buscar_codigo_postal_destino" || origen == "listado_formulario_buscar_destinatario") {
                        if (document.getElementById('nueva_recogida_formulario_servicio').value == "3300" || document.getElementById('nueva_recogida_formulario_servicio').value == "3400") {
                            document.getElementById('nueva_recogida_formulario_bultos').readOnly = true;
                            document.getElementById('nueva_recogida_formulario_bultos').value = "1";
                        } else {
                            document.getElementById('nueva_recogida_formulario_bultos').readOnly = false;
                        }
                    }
                }
                cargar_servicios();

                if (origen == "listado_buscar_destinatario" || origen == "listado_buscar_remitente") {
                    servicioEsPalet($("#nueva_recogida_servicio option:selected").val());
                    redias();
                } else if (origen == "listado_formulario_buscar_codigo_postal_origen" || origen == "listado_formulario_buscar_codigo_postal_destino") {
                    servicioEsPalet($("#nueva_recogida_formulario_servicio option:selected").val());
                    redias2();
                }
                return true;
            }
        }

        function editar_resumen_peso_bultos() {
            document.getElementById('nueva_recogidas_resumen_peso').innerHTML = document.getElementById('nueva_recogida_bultos').value + " bultos (" + document.getElementById('nueva_recogida_peso').value + " kg)";
            document.getElementById('nueva_recogidas_resumen_peso_resumen').innerHTML = document.getElementById('nueva_recogida_bultos').value + " bultos (" + document.getElementById('nueva_recogida_peso').value + " kg)";
        }

        function cambiar_introduccion_destino(activar) {

            if (activar == 'origenes') {

                document.getElementById('boton_anadir_mis_direcciones').style.setProperty("margin-bottom", "0px");

                //document.getElementById('nueva_recogida_buscar_destinatario').style.display = "none";
                document.getElementById('listado_buscar_destinatario').style.display = "none";
                //document.getElementById('boton_nuevo_destinatario').style.display = "none";
                document.getElementById('datos_destinatario').style.display = "none";
                document.getElementById('boton_anadir_mis_direcciones').style.display = "none";
                //document.getElementById('boton_abrir_direcciones_habituales').style.display = "none";
                //document.getElementById('boton_buscar_destinatario').style.display = "block";
                document.getElementById('nueva_recogida_direcciones_origen').style.display = "block";
                document.getElementById('boton_anadir_mis_direcciones').style.marginTop = "195px";
                document.getElementById('boton_nueva_recogida_siguiente_destino').style.marginTop = "43px";
                document.getElementById('datos_destinatario').innerHTML = "";
                nueva_recogida_scroll(-496, false);
                $("#boton_nueva_recogida_atras_destino").css("margin-top", "18px");
                $("#boton_nueva_recogida_siguiente_destino").css("margin-top", "18px");


                document.getElementById('listado_buscar_destinatario').style.marginTop = '';
            } else if (activar == 'externo') {
                document.getElementById('datos_remitente').innerHTML = "";
                document.getElementById('nueva_recogida_observaciones_recogida').style.display = "none";
                document.getElementById('nueva_recogida_direcciones_externos').style.display = "block";
                document.getElementById('boton_anadir_mis_direcciones_externo').style.display = "none";
                document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "42px";

            } else {

                document.getElementById('boton_anadir_mis_direcciones').style.setProperty("margin-bottom", "0px");

                //document.getElementById('boton_buscar_destinatario').style.display = "none";
                document.getElementById('nueva_recogida_direcciones_origen').style.display = "none";
                document.getElementById('nueva_recogida_buscar_destinatario').style.display = "block";
                document.getElementById('listado_buscar_destinatario').style.display = "block";
                //document.getElementById('boton_nuevo_destinatario').style.display = "block";
                document.getElementById('datos_destinatario').style.display = "block";
                document.getElementById('boton_anadir_mis_direcciones').style.display = "block";
                document.getElementById('boton_abrir_direcciones_habituales').style.display = "block";
                document.getElementById('boton_nueva_recogida_siguiente_destino').style.marginTop = "227px";
                buscar_remitente_nueva_recogida("", 'listado_buscar_destinatario');
                $("#boton_nueva_recogida_atras_destino").css("margin-top", "7px");
                $("#boton_nueva_recogida_siguiente_destino").css("margin-top", "30px");


                document.getElementById('listado_buscar_destinatario').style.marginTop = '30px';

            }
        }
        /**************************************************************
         *				COMPROBACION DATOS
         ***************************************************************/
        function comprobar_datos_nueva_recogida_formulario(remitente, cpOrigen, poblacionOrigen, direccionOrigen, destinatario, cpDestino, poblacion, direccion) {
            //comprobamos cositas! (COVID o temporales)
            //virus
            var continuar = true;
            if (idcliente == "50066" && (idusuario == "2414" || idusuario == "2807")) {
                if (parseFloat($("#nueva_recogida_formulario_peso").val()) > 15) {
                    continuar = confirm("Recogida excede peso de 15kg, puede incurrir en gastos adicionales.\nDesea continuar?");
                    if (continuar) {
                        grabaConfirmacionPeso();
                    }
                }

            }
            if (idcliente == "50066") {
                if (nuevaRecogidaIdZonaOrigen == "PTI" || nuevaRecogidaIdZonaDestino == "PTI") {
                    Swal.fire({
                        icon: 'error',
                        title: 'Advertencia',
                        text: 'No puede realizar recogidas a Islas Portuguesas'
                    });
                    continuar = false;
                }
            }

            var parametros = {
                "cp": cpDestino,
                "pais": $("#nueva_recogida_formulario_pais_destino").val()
            };
            $.ajax({
                data: parametros,
                url: 'consulta_restricciones_coronavirus.php?recogida=1',
                type: 'post',
                async: false,
                success: function (response) {
                    if (response == "exisite") {
                        //error = "Ante la actual situación provocada por el brote de COVID-19 y siguiendo los consejos de las autoridades sanitarias, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                        error = "Ante la actual situación meteorologica, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                        virus = true;
                        //alert(error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Advertencia',
                            text: error
                        });
                        //nuevo_envio_formulario_scroll(-1508);
                        continuar = continuar && false;
                    } else {
                        continuar = continuar && true;
                    }
                }
            });

            var parametros = {
                "cp": cpOrigen,
                "pais": $("#nueva_recogida_formulario_pais_destino").val()
            };
            $.ajax({
                data: parametros,
                url: 'consulta_restricciones_coronavirus.php?recogida=1',
                type: 'post',
                async: false,
                success: function (response) {
                    if (response == "exisite") {
                        //error = "Ante la actual situación provocada por el brote de COVID-19 y siguiendo los consejos de las autoridades sanitarias, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                        error = "Ante la actual situación meteorologica, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                        virus = true;
                        //alert(error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Advertencia',
                            text: error
                        });
                        continuar = continuar && false;
                    } else {
                        continuar = continuar && true;
                    }
                }
            });

            var parametros = {
                "cp": $("#nueva_recogida_formulario_cp_origen").val(),
                "fecha": nuevaRecogidaAno + "-" + nuevaRecogidaMes + "-" + nuevaRecogidaDia
            };
            $.ajax({
                url: 'consultaFestivo.php',
                data: parametros,
                type: 'get',
                dataType: "json",
                async: false,
                success: function (response) {
                    if (response[0].data > 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Advertencia',
                            text: 'Es festivo en la población de origen de la recogida en la fecha indicada. Por favor, indique otra fecha para que la recogida pueda realizarse'
                        });
                        continuar = false;
                        return;
                    }
                }
            });

            if (continuar) {

                var emailComparar = $("#nueva_recogida_formulario_email_origen").val();
                var error79 = "";

                if (idcliente == "4668" || idcliente == "4669") {
                    expr = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                    if (!expr.test(emailComparar) || emailComparar.trim().length == 0) {
                        error79 = "-El email de origen indicado es incorrecto\n-El campo email no puede estar vacio.\n";
                        Swal.fire({
                            text: error79
                        });
                        error = "-";
                    } else if ($("#nueva_recogida_formulario_contacto").val().trim() == "") {
                        error79 = "-El campo persona de contacto (origen) es obligatorio.\n";
                        Swal.fire({
                            text: error79
                        });
                        error = "-";
                    } else if ($("#nueva_recogida_formulario_telefono_origen").val().trim() == "") {
                        error79 = "-El campo telefono (origen) es obligatorio.\n";
                        Swal.fire({
                            text: error79
                        });
                        error = "-";
                    }
                }
                //MENSAJES 2020
                if (Number(cpOrigen) >= 35500 && Number(cpOrigen) <= 35660) {
                    Swal.fire({
                        text: "Servicio solo disponible en servicio aéreo con 3-5 días de tránsito"
                    });
                }
                if (Number(cpOrigen) >= 38700 && Number(cpOrigen) <= 38917) {
                    Swal.fire({
                        text: "Servicio solo disponible en servicio aéreo con 3-5 días de tránsito"
                    });
                }

                if (Number(cpDestino) >= 35500 && Number(cpDestino) <= 35660) {
                    Swal.fire({
                        text: "Servicio solo disponible bajo cotización en servicio aéreo con 3-4 días de tránsito.\nEn breve su gestora comercial le hará llegar un presupuesto para su aceptación"
                    });
                }
                if (Number(cpDestino) >= 38700 && Number(cpDestino) <= 38917) {
                    Swal.fire({
                        text: "Servicio solo disponible bajo cotización en servicio aéreo con 3-4 días de tránsito.\nEn breve su gestora comercial le hará llegar un presupuesto para su aceptación"
                    });
                }


                if (Number(cpOrigen) >= 35001 && Number(cpOrigen) <= 35489) {
                    Swal.fire({
                        text: "Servicio solo disponible en servicio aéreo con 3-5 días de tránsito"
                    });
                }
                if (Number(cpOrigen) >= 38001 && Number(cpOrigen) <= 38690) {
                    Swal.fire({
                        text: "Servicio solo disponible en servicio aéreo con 3-5 días de tránsito"
                    });
                }

                if (Number(cpDestino) >= 35001 && Number(cpDestino) <= 35489) {
                    Swal.fire({
                        text: "Servicio solo disponible bajo cotización en servicio aéreo con 3-4 días de tránsito.\nEn breve su gestora comercial le hará llegar un presupuesto para su aceptación"
                    });
                }
                if (Number(cpDestino) >= 38001 && Number(cpDestino) <= 38690) {
                    Swal.fire({
                        text: "Servicio solo disponible bajo cotización en servicio aéreo con 3-4 días de tránsito.\nEn breve su gestora comercial le hará llegar un presupuesto para su aceptación"
                    });
                }

                if ((email_obligatorio_CLIENTE == 1 || email_obligatorio_CLIENTE == "1") && error79 == "") {
                    expr = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                    if (!expr.test(emailComparar) || emailComparar.trim().length == 0) {
                        error79 = "-El email de origen indicado es incorrecto\n-El campo email no puede estar vacio.\n";
                        Swal.fire({
                            text: error79
                        });
                        error = "-";
                    }
                }

                var ttipo = $("#nueva_recogida_formulario_servicio option:selected").attr("tipo");
                if (ttipo == "paleteria" && $("#nueva_recogida_formulario_telefono_origen").val() == "") {
                    error79 = "Para recogidas con servicio paleteria es obligatorio indicar el telefono.";
                    Swal.fire({
                        text: error79
                    });
                    nueva_recogida_formulario_scroll(-754);
                }

                if (error79 == "") {
                    if (document.getElementById('nueva_recogida_formulario_paso').style.marginLeft == "0px") {
                        nueva_recogida_formulario_scroll(-754);
                    } else if (document.getElementById('nueva_recogida_formulario_paso').style.marginLeft == "-754px") {
                        //internacional con email obligatorio
                        if ($("#nueva_recogida_formulario_pais_origen").val().toUpperCase() != "ESPAÑA") {
                            if ($("#nueva_recogida_formulario_email_origen").val() == "") {
                                error111 = "Para recogidas internacionales es obligatorio indicar el email.";
                                Swal.fire({
                                    text: error111
                                });
                            }
                        }

                        if ($("#nueva_recogida_formulario_pais_destino").val().toUpperCase() != "ESPAÑA") {
                            if ($("#nueva_recogida_formulario_email_destino").val() == "") {
                                error111 = "Para recogidas internacionales es obligatorio indicar el email.";
                                Swal.fire({
                                    text: error111
                                });
                            }
                        }


                        //FECHA PREVISTA DE ENTREGA!
                        if (recogida_horario1_desde1 == "" || recogida_horario1_desde2 == "" || recogida_horario1_hasta1 == "" || recogida_horario1_hasta2 == "" || recogida_horario1_desde1 == undefined || recogida_horario1_desde2 == undefined || recogida_horario1_hasta1 == undefined || recogida_horario1_hasta2 == undefined || $("#nueva_recogida_formulario_fecha_hora").val() == "") {
                            var error111 = "Es obligatorio indicar una fecha de recogida.\n";
                            Swal.fire({
                                text: error111
                            });
                        } else {
                            //FECHA PREVISTA DE ENTREGA
                            var servicio = $("#nueva_recogida_formulario_servicios option:selected").val();
                            var cpp = cpDestino;
                            var pais = $("#nueva_recogida_formulario_pais_destino").val();
                            if (pais == "PORTUGAL") {
                                pais = "PT";
                            } else if (pais == "ESPAÑA") {
                                pais = "ES";
                            }
                            var sabado = $("#nueva_recogida_formulario_sabado").prop("checked");
                            if (sabado == false) {
                                sabado = "N";
                            } else {
                                sabado = "S";
                            }
                            // var tempfecha = $("#nuevo_envio_fecha").val().split("/");
                            var fecha = nuevaRecogidaAno + "-" + nuevaRecogidaMes + "-" + nuevaRecogidaDia;
                            if (cpp != "" && nuevaRecogidaIdZonaDestino != "") {
                                $.ajax({
                                    url: 'fechaPrevistaEntrega.php?cp_destino=' + cpp + '&servicio=' + servicio + '&fechaOrigen=' + fecha + '&pais=' + pais + '&sabado=' + sabado + '&zona=' + nuevaRecogidaIdZonaDestino,
                                    type: 'get',
                                    async: false,
                                    success: function (response) {
                                        console.log("viene respuesta: ", response);

                                        if (response != "false") {
                                            if (response == "NO") {
                                                Swal.fire({
                                                    text: "Servicio no disponible para esta población."
                                                });
                                                $("#visorFechaPrevistaEntregaCLR").fadeOut(400);
                                                //nuevo_envio_scroll(-496, true);
                                                nueva_recogida_formulario_scroll(-754);
                                                $("#boton_nueva_recogida_formulario_guardar").attr("disabled", "disabled");
                                            } else if (response == "CONSULTAR") {
                                                $("#visorFechaPrevistaEntregaCLR").fadeIn(400);
                                                $("#divFechaPrevistaEntregaCLR").html("Consultar");
                                                $("#textoVisorFechaPrevistaEntregaCLR").html("Fecha prevista de entrega");
                                                $("#boton_nueva_recogida_formulario_guardar").removeAttr("disabled", "disabled");
                                            } else {
                                                $("#visorFechaPrevistaEntregaCLR").fadeIn(400);
                                                $("#divFechaPrevistaEntregaCLR").html(response);
                                                $("#textoVisorFechaPrevistaEntregaCLR").html("Fecha prevista de entrega");
                                                $("#boton_nueva_recogida_formulario_guardar").removeAttr("disabled", "disabled");
                                            }

                                        } else {
                                            $.ajax({
                                                url: 'fechaPrevistaEntrega_inteternacional.php?pais=' + pais,
                                                type: 'get',
                                                success: function (response) {
                                                    if (response != "false") {
                                                        $("#visorFechaPrevistaEntregaCLR").fadeIn(400);
                                                        $("#divFechaPrevistaEntregaCLR").html(response + " dias");
                                                        $("#textoVisorFechaPrevistaEntregaCLR").html("Transito habitual");

                                                    } else {
                                                        $("#visorFechaPrevistaEntregaCLR").fadeOut(400);
                                                    }
                                                }
                                            });
                                        }
                                        nueva_recogida_formulario_scroll(-1508);
                                    }
                                });
                            }

                        }
                    } else if (document.getElementById('nueva_recogida_formulario_paso').style.marginLeft == "-1508px" && tagsMin > 0) {
                        nueva_recogida_formulario_scroll(-2262);
                    } else if ((document.getElementById('nueva_recogida_formulario_paso').style.marginLeft == "-1508px" && tagsMin == 0) || document.getElementById('nueva_recogida_formulario_paso').style.marginLeft == "-2262px") {
                        var error = "";
                        if (remitente.trim().length == 0 || cpOrigen.trim().length == 0 || poblacionOrigen.trim().length == 0 || direccionOrigen.trim().length == 0 || destinatario.trim().length == 0 || cpDestino.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0) {
                            error = error + "Debe rellenar un remitente, destinatario, código postal, población y dirección de origen y destino.\n";
                        } else if (recogida_horario1_desde1 == "" || recogida_horario1_desde2 == "" || recogida_horario1_hasta1 == "" || recogida_horario1_hasta2 == "" || recogida_horario1_desde1 == undefined || recogida_horario1_desde2 == undefined || recogida_horario1_hasta1 == undefined || recogida_horario1_hasta2 == undefined) {
                            error = error + "Es obligatorio indicar una fecha de recogida.\n";
                        } else {
                            if (nuevaRecogidaIdAgenciaOrigen.trim().length == 0 || nuevaRecogidaIdZonaOrigen.trim().length == 0) {
                                error = error + "La recogida no ha podido ser enrutada correctamente, por favor, vuelva a introducir el código postal e indique la población correctamente en el origen.\n";
                            }
                            if (nuevaRecogidaIdAgenciaDestino.trim().length == 0 || nuevaRecogidaIdZonaDestino.trim().length == 0) {
                                error = error + "La recogida no ha podido ser enrutada correctamente, por favor, vuelva a introducir el código postal e indique la población correctamente en el destino.\n";
                            }
                            if (departamentoObligatorio == 1 && nuevaRecogidaDepartamento == "") {
                                error = error + "Debe indicar un departamento obligatoriamente.\n";
                            }
                            var paisOrigen = document.getElementById('nueva_recogida_formulario_pais_origen').value.toUpperCase();
                            var paisDestino = document.getElementById('nueva_recogida_formulario_pais_destino').value.toUpperCase();

                            if ((paisOrigen == "ESPAÑA" && (paisDestino == "PORTUGAL" || paisDestino == "ANDORRA" || paisDestino == "ESPAÑA")) || (paisOrigen == "PORTUGAL" && paisDestino == "ESPAÑA") || (paisOrigen == "ANDORRA" && paisDestino == "ESPAÑA")) {
                                if (error == "") {
                                    var i = 0;
                                    var idPoblacion = 0;

                                    while (i < poblaciones.length && idPoblacion == 0) {
                                        if (poblaciones[i][1].toUpperCase() == poblacionOrigen.toUpperCase() && poblaciones[i][2].toUpperCase() == cpOrigen.toUpperCase()) {
                                            idPoblacion = poblaciones[i][0];
                                        }

                                        i = i + 1;
                                    }

                                    if (idPoblacion != 0) {
                                        i = 0;
                                        var idCanalizacion = 0;

                                        while (i < canalizaciones.length && idCanalizacion == 0) {
                                            if (canalizaciones[i][0].toUpperCase() == idPoblacion.toUpperCase() && canalizaciones[i][2].toUpperCase() == nuevaRecogidaIdAgenciaOrigen.toUpperCase()) {
                                                idCanalizacion = canalizaciones[i][0];
                                            }

                                            i = i + 1;
                                        }

                                        if (idCanalizacion == 0) {
                                            error = error + "La recogida no ha podido ser enrutada correctamente, por favor, vuelva a introducir el código postal e indique la población de origen correctamente.\n";
                                        }
                                    }
                                }

                                if (error == "") {
                                    var i = 0;
                                    var idPoblacion = 0;

                                    while (i < poblaciones.length && idPoblacion == 0) {
                                        if (poblaciones[i][1].toUpperCase() == poblacion.toUpperCase() && poblaciones[i][2].toUpperCase() == cpDestino.toUpperCase()) {
                                            idPoblacion = poblaciones[i][0];
                                        }

                                        i = i + 1;
                                    }

                                    if (idPoblacion != 0) {
                                        i = 0;
                                        var idCanalizacion = 0;

                                        while (i < canalizaciones.length && idCanalizacion == 0) {
                                            if (canalizaciones[i][0].toUpperCase() == idPoblacion.toUpperCase() && canalizaciones[i][2].toUpperCase() == nuevaRecogidaIdAgenciaDestino.toUpperCase()) {
                                                idCanalizacion = canalizaciones[i][0];
                                            }

                                            i = i + 1;
                                        }

                                        if (idCanalizacion == 0) {
                                            i = 0;

                                            while (i < canalizacionesRecogidas.length && idCanalizacion == 0) {
                                                if (canalizacionesRecogidas[i][0].toUpperCase() == idPoblacion.toUpperCase() && canalizacionesRecogidas[i][3] == nuevaRecogidaIdRuta && canalizacionesRecogidas[i][2].toUpperCase() == nuevaRecogidaIdAgenciaDestino.toUpperCase()) {
                                                    idCanalizacion = canalizaciones[i][0];
                                                }

                                                i = i + 1;
                                            }

                                            if (idCanalizacion == 0) {
                                                error = error + "->La recogida no ha podido ser enrutado correctamente, por favor, vuelva a introducir el código postal e indique la población de destino correctamente.\n";
                                            }
                                        }
                                    }
                                }
                            }
                            if (centroCosteObligatorio[0] == "1" && global_centroDeCoste === "") {
                                error = error + "Es obligatorio informar del centro de coste.\n";
                            }
                        }
                        if (error == "") {
                            //abrir_eleccion_horario('formulario');
                            grabar_nueva_recogida(2, document.getElementById('nueva_recogida_formulario_remitente').value, document.getElementById('nueva_recogida_formulario_cp_origen').value, document.getElementById('nueva_recogida_formulario_poblacion_origen').value, document.getElementById('nueva_recogida_formulario_direccion_origen').value, document.getElementById('nueva_recogida_formulario_telefono_origen').value, document.getElementById('nueva_recogida_formulario_email_origen').value, document.getElementById('nueva_recogida_formulario_contacto').value, document.getElementById('nueva_recogida_formulario_observaciones_recogida').value, document.getElementById('nueva_recogida_formulario_buscar_destinatario').value, document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, document.getElementById('nueva_recogida_formulario_direccion_destino').value, document.getElementById('nueva_recogida_formulario_telefono_destino').value, document.getElementById('nueva_recogida_formulario_movil_destino').value, document.getElementById('nueva_recogida_formulario_email_destino').value, document.getElementById('nueva_recogida_formulario_observaciones_envio').value, document.getElementById('nueva_recogida_formulario_servicio').value, nuevaRecogidaDepartamento, document.getElementById('nueva_recogida_formulario_referencia').value, document.getElementById('nueva_recogida_formulario_reembolso').value, document.getElementById('nueva_recogida_formulario_retorno').checked, document.getElementById('nueva_recogida_formulario_sabado').checked, document.getElementById('nueva_recogida_formulario_aviso_sms').checked, document.getElementById('nueva_recogida_formulario_aviso_email_destino').checked, document.getElementById('nueva_recogida_formulario_aviso_email_origen').checked, document.getElementById('nueva_recogida_formulario_albaran_cliente').checked, document.getElementById('nueva_recogida_formulario_vehiculo').value, document.getElementById('nueva_recogida_formulario_bultos').value, document.getElementById('nueva_recogida_formulario_peso').value, document.getElementById('nueva_recogida_origen').value, document.getElementById('nueva_recogida_horario1_desde1').value, document.getElementById('nueva_recogida_horario1_desde2').value, document.getElementById('nueva_recogida_horario1_hasta1').value, document.getElementById('nueva_recogida_horario1_hasta2').value, document.getElementById('nueva_recogida_horario2_desde1').value, document.getElementById('nueva_recogida_horario2_desde2').value, document.getElementById('nueva_recogida_horario2_hasta1').value, document.getElementById('nueva_recogida_horario2_hasta2').value, nuevaRecogidaDia, nuevaRecogidaMes, nuevaRecogidaAno, document.getElementById('nueva_recogida_formulario_pais_origen').value, document.getElementById('nueva_recogida_formulario_pais_destino').value);
                        } else {
                            Swal.fire({
                                text: error
                            });
                        }
                    }
                }
            }
        }

        /**************************************************************
         *						ABRIR VENTANA DEPARTAMENTOS
         ***************************************************************/
        function abrir_departamentos(origen) {
            $('#sombra').fadeIn(100);
            var parametros = {
                "origen": origen
            }
            $.ajax({
                data: parametros,
                url: 'cargar_departamentos.php',
                type: 'post',
                success: function (response) {
                    $("#mostrar_departamentos").html(response);
                    $('#ventana_departamentos').delay(100);
                    $('#ventana_departamentos').fadeIn(300);
                }
            });
        }
        /**************************************************************
         *						ABRIR VENTANA POBLACIONES
         ***************************************************************/
        function abrir_poblaciones(origen) {
            document.getElementById('buscar_poblacion_listado').value = ""
            document.getElementById('mostrar_poblaciones').innerHTML = "";
            document.getElementById('buscar_poblacion_listado_origen').value = origen;
            $('#sombra2').fadeIn(100);
            $('#ventana_poblaciones').delay(100);
            $('#ventana_poblaciones').fadeIn(300);
        }

        function buscar_poblaciones_listado(origen, buscar) {
            if (buscar.trim().length == 0) {
                Swal.fire({
                    text: "Indique qué población o código postal desea buscar"
                });
            } else {
                var parametros = {
                    "origen": origen,
                    "buscar": buscar
                }
                $.ajax({
                    data: parametros,
                    url: 'cargar_poblaciones.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_poblaciones").html(response);
                    }
                });
            }
        }
        /**************************************************************
         *					ARCHIVO ADJUNTO RECOGIDA
         ***************************************************************/
        function archivo_nueva_recogida(evt) {
            var files = evt.target.files;
            if (files.length == 1) {
                var extension = files[0]['name'].split(".");
                var error = "";
                if (files[0].size > 5000000) {
                    Swal.fire({
                        text: "El fichero que intenta importar no puede ocupar más de 5 Mb."
                    });
                    document.getElementById('fichero_seleccionado_nueva_recogida').style.display = "none";
                    document.getElementById('seleccionar_fichero_nueva_recogida').style.display = "block";
                } else {
                    document.getElementById('seleccionar_fichero_nueva_recogida').style.display = "none";
                    var html = "";
                    html = html + '<div style="float:left; width:25px; margin-left:20px;"><img src="img/adjunto.png" width="25" height="35" /></div>';
                    html = html + '<div style="float:left; width:370px; margin-left:20px; margin-top:10px;">' + files[0]['name'] + '</div>';
                    html = html + '<div onmousemove="mostrar_title(\'Eliminar\', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; width:20px; margin-left:20px; cursor:pointer; margin-top: 9px;" onclick="borrar_archivo_nueva_recogida();"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                    document.getElementById('fichero_seleccionado_nueva_recogida').innerHTML = html;
                    document.getElementById('fichero_seleccionado_nueva_recogida').style.display = "block";
                }
            } else {
                document.getElementById('fichero_seleccionado_nueva_recogida').style.display = "none";
                document.getElementById('seleccionar_fichero_nueva_recogida').style.display = "block";
            }
        }

        function borrar_archivo_nueva_recogida() {
            document.getElementById('fichero_seleccionado_nueva_recogida').style.display = "none";
            document.getElementById('seleccionar_fichero_nueva_recogida').style.display = "block";
            document.getElementById('file_nueva_recogida').value = "";
        }

        /**************************************************************
         *				ARCHIVO ADJUNTO RECOGIDA FORMULARIO
         ***************************************************************/
        function archivo_nueva_recogida_formulario(evt) {
            var files = evt.target.files;
            if (files.length == 1) {
                var extension = files[0]['name'].split(".");
                var error = "";
                if (files[0].size > 5000000) {
                    Swal.fire({
                        text: "El fichero que intenta importar no puede ocupar más de 5 Mb."
                    });
                    document.getElementById('fichero_seleccionado_nueva_recogida_formulario').style.display = "none";
                    document.getElementById('seleccionar_fichero_nueva_recogida_formulario').style.display = "block";
                } else {
                    document.getElementById('seleccionar_fichero_nueva_recogida_formulario').style.display = "none";
                    var html = "";
                    html = html + '<div onmousemove="mostrar_title(\'Eliminar\', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; width:20px; cursor:pointer; margin-top: 5px; margin-left: 200px;" onclick="borrar_archivo_nueva_recogida_formulario();"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                    html = html + '<div style="float:left; width:100%; text-align:center; margin-top: 20px;"><img src="img/adjunto.png" width="25" height="35" /></div>';
                    html = html + '<div style="float:left; width:200px; margin-top:20px; margin-left: 20px; text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">' + files[0]['name'] + '</div>';
                    document.getElementById('fichero_seleccionado_nueva_recogida_formulario').innerHTML = html;
                    document.getElementById('fichero_seleccionado_nueva_recogida_formulario').style.display = "block";
                }
            } else {
                document.getElementById('fichero_seleccionado_nueva_recogida_formulario').style.display = "none";
                document.getElementById('seleccionar_fichero_nueva_recogida_formulario').style.display = "block";
            }
        }

        function borrar_archivo_nueva_recogida_formulario() {
            document.getElementById('fichero_seleccionado_nueva_recogida_formulario').style.display = "none";
            document.getElementById('seleccionar_fichero_nueva_recogida_formulario').style.display = "block";
            document.getElementById('file_nueva_recogida_formulario').value = "";
        }

        /**************************************************************
         *				ABRIR SELECCION HORARIO RECOGIDA
         **************************************************************/
        var paraManana = false;

        function abrir_eleccion_horario(origen) {
            paraManana = false;
            console.log("andres", origen);
            console.log("Ruta ->" + nuevaRecogidaIdRuta);
            console.log("Agencia origen ->" + nuevaRecogidaIdAgenciaOrigen);
            console.log("Agencia destino ->" + nuevaRecogidaIdAgenciaDestino);

            if (parseInt(nuevaRecogidaKmsOrigen) > 0) {
                $("#avisoTextoKM").html("Indica un margen minimo de 4 horas entre las 09:00 y las 18:00");
            } else {
                $("#avisoTextoKM").html("Indica un margen minimo de 2 horas entre las 09:00 y las 19:00");
            }
            $("#ventana_seleccion_horario").css("height", "500px");

            if (nuevaRecogidaPaisOrigen == "PORTUGAL" || $("#nueva_recogida_formulario_pais_origen").val() == "PORTUGAL") {
                $("#avisoTextoKM").html("Indica un horario sugerido para proceder a la recogida. Recuerda que el cumplimiento de este horario no es de carácter obligatorio por parte del mensajero.");
                paraManana = true;

                $("#ventana_seleccion_horario").css("height", "525px");
            }

            if ($("#nueva_recogida_formulario_servicio option:selected").attr("tipo") == "paleteria" || $("#nueva_recogida_servicio option:selected").attr("tipo") == "paleteria") {
                $("#avisoTextoKM").html("El horario de recogida es de 9:00 a 18:00. Las recogidas en un horario concreto suponen un día mas de transito.");
                //paraManana = true;
                $("#ventana_seleccion_horario").css("height", "520px");
            }


            var servicio48 = "";
            document.getElementById('nueva_recogida_origen').value = origen;
            if (origen == "guiado") {
                document.getElementById('boton_confirmar_recogida_formulario').style.display = "none";
                document.getElementById('boton_confirmar_recogida').style.display = "block";
            } else {
                document.getElementById('boton_confirmar_recogida').style.display = "none";
                document.getElementById('boton_confirmar_recogida_formulario').style.display = "block";
            }

            if (origen == "guiado") {
                servicio48 = document.getElementById('nueva_recogida_servicio').value;
            } else {
                servicio48 = document.getElementById('nueva_recogida_formulario_servicio').value;
            }


            //                if (servicio48 == "48C") {
            //                    document.getElementById('nueva_recogida_horario1_desde1').value = "10";
            //                    document.getElementById('nueva_recogida_horario1_desde2').value = "00";
            //                    document.getElementById('nueva_recogida_horario1_hasta1').value = "14";
            //                    document.getElementById('nueva_recogida_horario1_hasta2').value = "00";
            //                    document.getElementById('nueva_recogida_horario2_desde1').value = "16";
            //                    document.getElementById('nueva_recogida_horario2_desde2').value = "00";
            //                    document.getElementById('nueva_recogida_horario2_hasta1').value = "19";
            //                    document.getElementById('nueva_recogida_horario2_hasta2').value = "00";
            //
            //                    var f = new Date();
            //                    var diaActual = f.getDate();
            //                    var mesActual = f.getMonth() + 1;
            //                    var anoActual = f.getFullYear();
            //
            //                    if (nuevaRecogidaDia == diaActual && nuevaRecogidaMes == mesActual && nuevaRecogidaAno == anoActual) {
            //                        f.setDate(f.getDate() + 1);
            //                        diaActual = f.getDate();
            //                        mesActual = f.getMonth() + 1;
            //                        anoActual = f.getFullYear();
            //                        nuevaRecogidaDia = diaActual;
            //                        nuevaRecogidaMes = mesActual;
            //                        nuevaRecogidaAno = anoActual;
            //                        crear_calendario(nuevaRecogidaMes, nuevaRecogidaAno);
            //                    }
            //                }

            $('#sombra').fadeIn(100);
            $('#ventana_seleccion_horario').delay(100);
            $('#ventana_seleccion_horario').fadeIn(300);
            crear_calendario(nuevaRecogidaMes, nuevaRecogidaAno);
            var clicked = false;
            if (paraManana && !clicked) {
                console.log("entro");
                $("div.redonda").parent("div").next("div").children("div").click();
                clicked = true;
            }
        }




        var modificar = false;
        var fechaInicial = new Date();
        var diaSemanaActual = fechaInicial.getDay();

        if (diaSemanaActual == 0) {
            diaSemanaActual = 7;
        }




        function crear_calendario(mes, ano) {

            var rellamar = false;

            if (mes == 13) {
                mes = 1;
                ano = ano + 1;
            } else if (mes == 0) {
                mes = 12;
                ano = ano - 1;
            }
            m = mes;
            a = ano;
            //CALCULO EL DIA DE LA SEMANA DEL DIA 1 DEL MES SELECCIONADO
            var diaMinimo = new Date(ano, mes - 1, 1);
            var semana = diaMinimo.getDay();
            var meses = new Array("", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
            var diasMes = new Array("", 31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31);
            var diaMaximo = diasMes[mes];
            //SI EL AÑO ES BISIESTO FEBRERO TIENE 29 DIAS
            if (mes == 2 && (((ano % 4 == 0) && (ano % 100 != 0)) || (ano % 400 == 0)))
                diaMaximo = 29;
            if (semana == 0)
                semana = 7;
            var html = "";
            var diaSemana = 1;
            var d = 0;
            html = html + "<div style='float:left; width: 330px; margin-bottom: 20px; font-family:\"negrita\"'><strong>" + meses[mes] + " " + ano + "</strong></div>";
            var x = mes - 1;
            html = html + "<div style='float:left; width: 30px; text-align: center; margin-bottom: 20px; cursor:pointer' onclick='crear_calendario(" + x + "," + ano + ");'><img src='img/izq.png' width='10' height='17' /></div>";
            x = mes + 1;
            html = html + "<div style='float:left; width: 30px; text-align: center; margin-bottom: 20px; cursor:pointer' onclick='crear_calendario(" + x + "," + ano + ");'><img src='img/der.png' width='10' height='17' /></div>";
            html = html + "<div style='float:left; font-size:12px;'>";
            html = html + "<div style='float:left; width: 52px; margin-left:5px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>L</div>";
            html = html + "<div style='float:left; width: 52px; margin-left:5px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>M</div>";
            html = html + "<div style='float:left; width: 52px; margin-left:5px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>X</div>";
            html = html + "<div style='float:left; width: 52px; margin-left:5px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>J</div>";
            html = html + "<div style='float:left; width: 52px; margin-left:5px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>V</div>";
            html = html + "<div style='float:left; width: 52px; margin-left:5px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>S</div>";
            html = html + "<div style='float:left; width: 52px; margin-left:5px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>D</div>";
            while (d < diaMaximo) {
                if (diaSemana == semana || d >= 1) {
                    d = d + 1;


                    if (diaSemana == 6 || diaSemana == 7) {
                        html = html + "<div style='float:left; width: 52px; margin-left:5px; ";

                        html = html + "margin-bottom:18px;'><div style='width: 100%; color:#969696; text-align: center; float:left;'>" + d + "</div>";

                        html = html + "</div>";


                        if (modificar == false && diaSemanaActual == 6) {
                            modificar = true;

                            if (diaMaximo - 2 > nuevaRecogidaDia) {
                                nuevaRecogidaDia = nuevaRecogidaDia + 2;
                            } else {
                                nuevaRecogidaDia = 1;
                                nuevaRecogidaMes = nuevaRecogidaMes + 1;

                                if (nuevaRecogidaMes == 13) {
                                    nuevaRecogidaMes = 1;
                                    nuevaRecogidaAno = nuevaRecogidaAno + 1;
                                }

                                rellamar = true;
                            }
                        } else if (modificar == false && diaSemanaActual == 7) {
                            modificar = true;

                            if (diaMaximo - 2 > nuevaRecogidaDia) {
                                nuevaRecogidaDia = nuevaRecogidaDia + 1;
                            } else {
                                nuevaRecogidaDia = 1;
                                nuevaRecogidaMes = nuevaRecogidaMes + 1;

                                if (nuevaRecogidaMes == 13) {
                                    nuevaRecogidaMes = 1;
                                    nuevaRecogidaAno = nuevaRecogidaAno + 1;
                                }

                                rellamar = true;
                            }
                        }

                    } else {
                        if (modificar == false && diaSemanaActual <= 5) {
                            modificar == true;
                        }

                        html = html + "<div style='float:left; width: 52px; margin-left:5px; ";

                        if (nuevaRecogidaAno == ano && nuevaRecogidaMes == mes && nuevaRecogidaDia == d) {
                            html = html + "margin-bottom:13px;'><div class='redonda' style='background:#00C0F3; color:#FFF; text-align: center; margin-top: -2px; padding-top: 2px; height: 18px; margin-left: 14px;'>" + d + "</div>";
                        }
                        /*else if(nuevaRecogidaAno == ano && nuevaRecogidaMes == mes && nuevaRecogidaDia+1 == d){
                             if (paraManana) {
                             html = html + "margin-bottom:13px;'><div class='redonda' style='background:#00C0F3; color:#FFF; text-align: center; margin-top: -2px; padding-top: 2px; height: 18px; margin-left: 14px;'>" + d + "</div>";
                             }
                         } */
                        else if (anoActual == ano && mesActual == mes && diaActual == d) {
                            if (!paraManana) {
                                html = html + "margin-bottom:18px;'><div style='cursor:pointer; color:#1ac1f0; width: 100%; text-align: center; float:left;' onclick='nuevaRecogidaDia = " + d + "; nuevaRecogidaMes = " + mes + "; nuevaRecogidaAno = " + ano + "; crear_calendario(" + mes + "," + ano + ");'>" + d + "</div>";
                            } else {
                                html = html + "margin-bottom:18px;'><div style='width: 100%; color:#969696; text-align: center; float:left;'>" + d + "</div>";
                            }
                        } else if ((anoActual < ano) || (anoActual == ano && mesActual < mes) || (anoActual == ano && mesActual == mes && diaActual <= d)) {
                            html = html + "margin-bottom:18px;'><div style='cursor:pointer; width: 100%; text-align: center; float:left;' onclick='nuevaRecogidaDia = " + d + "; nuevaRecogidaMes = " + mes + "; nuevaRecogidaAno = " + ano + "; crear_calendario(" + mes + "," + ano + ");'>" + d + "</div>";
                        } else {
                            html = html + "margin-bottom:18px;'><div style='width: 100%; color:#969696; text-align: center; float:left;'>" + d + "</div>";
                        }

                        html = html + "</div>";
                    }
                } else {
                    html = html + "<div style='float:left; width: 52px; color:#000; margin-left:5px;  margin-bottom:5px;'>&nbsp;</div>";
                }


                diaSemana = diaSemana + 1;

                if (diaSemana == 8) {
                    diaSemana = 1;
                }

            }
            document.getElementById('mostrar_calendario').innerHTML = html;

        }
        /**************************************************************
         *				GRABAR RECOGIDA
         **************************************************************/
        var es_para_hoy = false;
        var grabacionEnCurso = false;

        function grabar_nueva_recogida(op, remitente, cpOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, personaContacto, observacionesRecogida, destinatario, cpDestino, poblacionDestino, direccionDestino, telefonoDestino, movilDestino, emailDestino, observacionesEnvio, servicio, departamento, referencia, reembolso, retorno, sabado, aviso_sms, email_destino, email_origen, albaran_cliente, vehiculo, bultos, peso, origen, desde11, desde12, hasta11, hasta12, desde21, desde22, hasta21, hasta22, dia, mes, ano, paisOrigen, paisDestino) {

            //evitamos doble click
            if (grabacionEnCurso) {
                return true;
            }
            
            grabacionEnCurso = true;
            //Hacemos que el boton pierda el foco para que no se quede en el boton de grabar
            document.activeElement.blur();
            const btn = document.querySelector("#nueva_recogida_grabar");
            btn.disabled = true;
            //boton_nueva_recogida_siguiente_origen
            // document.getElementById('boton_confirmar_recogida').disabled = true;
            // document.getElementById('boton_confirmar_recogida_formulario').disabled = true;

            if (servicio === "48C" && retorno === true) {
                Swal.fire({
                    title: '<strong>Advertencia sobre servicio ECONOMY</strong>',
                    icon: 'info',
                    html: 'El servicio con retorno no está disponible para envíos Economy.',
                    showCloseButton: false,
                    showCancelButton: false,
                    focusConfirm: false,
                    confirmButtonText: 'Lo entiendo',
                    confirmButtonAriaLabel: 'Lo entiendo'
                });
                restoreButon(btn)
                return false;
            }

            // con la zona y pasis de origen internacional(limitar)
            //comprobamos que tengamos datos, sino pasamos
            var param = {
                "tipo": "RECOGIDAS",
                "idZona": nuevaRecogidaIdZonaOrigen,
                "pais": paisOrigen
            };
            //quitamos la async para no interferir con la grabacion del envio.
            $.ajax({
                url: 'comprobar_limitaciones_zona.php',
                data: param,
                method: 'post',
                async: false,
                success: function (response) {
                    var respuesta = parseInt(response.count);
                    if (respuesta > 0) {
                        //impedir grabacion de la recogida.
                        return false;
                    }
                },
                dataType: "json"
            });

            // con la zona y pasis de destino
            var param = {
                "tipo": "RECOGIDAS",
                "idZona": nuevaRecogidaIdZonaDestino,
                "pais": paisDestino
            };
            //quitamos la async para no interferir con la grabacion del envio.
            $.ajax({
                url: 'comprobar_limitaciones_zona.php',
                data: param,
                method: 'post',
                async: false,
                success: function (response) {
                    var respuesta = parseInt(response.count);
                    if (respuesta > 0) {
                        //impedir grabacion de la recogida.
                        return false;
                    }
                },
                dataType: "json"
            });

            var grabar = true;

            var parametros = {
                "cp": nuevaRecogidaCpOrigen,
                "fecha": nuevaRecogidaAno + "-" + nuevaRecogidaMes + "-" + nuevaRecogidaDia
            };
            $.ajax({
                url: 'consultaFestivo.php',
                data: parametros,
                type: 'get',
                dataType: "json",
                async: false,
                success: function (response) {
                    if (response[0].data > 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Advertencia',
                            text: 'Es festivo en la población de origen de la recogida en la fecha indicada. Por favor, indique otra fecha para que la recogida pueda realizarse'
                        });
                        grabar = false;
                    }
                }
            });


            if (idcliente == "50066" && (idusuario == "2414" || idusuario == "2807")) {
                if (parseFloat($("#nueva_recogida_peso").val()) > 15) {
                    grabar = confirm("Recogida excede peso de 15kg, puede incurrir en gastos adicionales.\nDesea continuar?");
                    if (grabar) {
                        grabaConfirmacionPeso();
                    }
                }
            }
            if (idcliente == "50066") {
                if (nuevaRecogidaIdZonaOrigen == "PTI" || nuevaRecogidaIdZonaDestino == "PTI") {
                    Swal.fire({
                        icon: 'error',
                        title: 'Advertencia',
                        text: 'No puede realizar recogidas a Islas Portuguesas'
                    });
                    grabar = false;
                }
            }
            if ($("select option[value='" + servicio + "']").attr("tipo") == "paleteria") {
                nuevaRecogidaIdRuta = 4;
                nuevaRecogidaIdAgenciaOrigen = "PLWYS";
                nuevaRecogidaIdAgenciaDestino = "PLWYS";
            }


            if ((paisOrigen == "ESPAÑA" || paisOrigen == "PORTUGAL" || paisOrigen == "ANDORRA") && (paisDestino == "ESPAÑA" || paisDestino == "PORTUGAL" || paisDestino == "ANDORRA")) { } else {
                var combo = document.getElementById('nueva_recogida_servicios');

                if (document.getElementById('nueva_recogida_formulario_formulario').style.display == "block")
                    var combo = document.getElementById('nueva_recogida_formulario_servicios');
                nuevaRecogidaIdZonaOrigen = "INT";
                nuevaRecogidaIdZonaDestino = "INT";
                nuevaRecogidaIdRuta = $('option:selected', combo).attr("ruta");

                console.log("ruta internacional grabar: " + nuevaRecogidaIdRuta);
                if (nuevaRecogidaIdRuta == "6") {
                    nuevaRecogidaIdAgenciaOrigen = "INT6";
                    nuevaRecogidaIdAgenciaDestino = "INT6";
                } else if (nuevaRecogidaIdRuta == '5') {
                    nuevaRecogidaIdAgenciaOrigen = "MBXES";
                    nuevaRecogidaIdAgenciaDestino = "MBXES";
                } else if (nuevaRecogidaIdRuta == '4') {
                    nuevaRecogidaIdAgenciaOrigen = "PLWYS";
                    nuevaRecogidaIdAgenciaDestino = "PLWYS";
                }
            }
            $.ajax({
                url: 'preguntar_fecha_hora.php',
                success: function (response) {
                    var diaActual = parseInt(response[0]);
                    var mesActual = parseInt(response[1]);
                    var anoActual = parseInt(response[2]);
                    var horaActual = parseInt(response[3]);
                    var minutoActual = parseInt(response[4]);
                    desde11 = parseInt(desde11);
                    desde12 = parseInt(desde12);
                    hasta11 = parseInt(hasta11);
                    hasta12 = parseInt(hasta12);
                    desde21 = parseInt(desde21);
                    desde22 = parseInt(desde22);
                    hasta21 = parseInt(hasta21);
                    hasta22 = parseInt(hasta22);
                    nuevaRecogidaKmsOrigen = parseInt(nuevaRecogidaKmsOrigen);
                    nuevaRecogidaKmsDestino = parseInt(nuevaRecogidaKmsDestino);
                    var servicioKms = "N";
                    var servicioMediodia = "N";
                    for (i = 0; i < servicios.length; i++) {
                        if (servicios[i][0] == servicio) {
                            servicioKms = servicios[i][2];
                            servicioMediodia = servicios[i][3];
                        }
                    }

                    console.log(servicioKms);
                    var paisOrigenCorrecto = false;
                    var i = 0;

                    while (i < paises.length && paisOrigenCorrecto == false) {
                        if (paises[i][0].toUpperCase() == paisOrigen.toUpperCase()) {
                            paisOrigenCorrecto = true;
                        }

                        i = i + 1;
                    }

                    var paisDestinoCorrecto = false;

                    i = 0;

                    while (i < paises.length && paisDestinoCorrecto == false) {
                        if (paises[i][0].toUpperCase() == paisDestino.toUpperCase()) {
                            paisDestinoCorrecto = true;
                        }

                        i = i + 1;
                    }



                    if (paisDestinoCorrecto == false || paisOrigenCorrecto == false) {
                        console.log(-1);
                        grabar = false;

                        if (paisDestinoCorrecto == false && paisOrigenCorrecto == false)
                            Swal.fire({
                                text: "Los países indicados de origen y destino son incorrectos"
                            });
                        else if (paisDestinoCorrecto == false)
                            Swal.fire({
                                text: "El país de destino indicado es incorrecto"
                            });
                        else
                            Swal.fire({
                                text: "El país de origen indicado es incorrecto"
                            });
                    } else if ((paisOrigen != "ESPAÑA" && paisOrigen != "PORTUGAL" && paisOrigen != "ANDORRA") || (paisOrigen == "PORTUGAL" && paisDestino != "ESPAÑA") || (paisOrigen == "ANDORRA" && paisDestino != "ESPAÑA") || (paisDestino != "ESPAÑA" && paisDestino != "PORTUGAL" && paisDestino != "ANDORRA")) {
                        if (telefonoOrigen.trim().length == 0 || movilDestino.trim().length == 0 || emailDestino.trim().length == 0) {
                            console.log(0);

                            grabar = false;
                            Swal.fire({
                                text: "Para poder realizar recogidas internacionales debe indicar un teléfono de origen, un móvil de destino y un email de destino"
                            });
                        }

                    }


                    //trataremos de averiguar si la recogida es para hoy
                    if (diaActual == dia && mesActual == mes && anoActual == ano) {
                        es_para_hoy = true;
                    } else {
                        es_para_hoy = false;
                    }

                    //comprobamos horarios de paleteria
                    if ($("#nueva_recogida_formulario_servicio option:selected").attr("tipo") == "paleteria" || $("#nueva_recogida_servicio option:selected").attr("tipo") == "paleteria") {
                        if (es_para_hoy) {
                            grabar = false;
                            Swal.fire({
                                text: "Para poder realizar recogidas de tipo palet, indica horario de 9:00 a 18:00 con un día de antelación. Las recogidas en un horario concreto suponen un día más de tránsito."
                            });
                        }
                    }

                    //comprbamos horarios de portugal
                    if (paisOrigen.toUpperCase() == "PORTUGAL") {
                        if (es_para_hoy) {
                            grabar = false;
                            Swal.fire({
                                text: "Para poder realizar recogidas a Portugal, indica horario de 9:00 a 1*:00 con un día de antelación y antes de las 18:00 del dia en curso."
                            });
                        }
                    }

                    if (isNaN(desde11) || isNaN(desde12) || isNaN(hasta11) || isNaN(hasta12)) {
                        console.log(1);
                        grabar = false;
                        Swal.fire({
                            text: "Debe indicar un horario de recogida"
                        });
                    } else if ((anoActual > ano) || (anoActual == ano && mesActual > mes) || (anoActual == ano && mesActual == mes && diaActual > dia)) {
                        console.log(2);
                        grabar = false;
                        Swal.fire({
                            text: "No puede solicitar recogidas para días anteriores al actual"
                        });
                    } else if (((hasta11 - desde11 < 2) || (hasta11 - desde11 == 2 && hasta12 - desde12 < 0)) && nuevaRecogidaKmsOrigen == 0) {
                        console.log(5);
                        grabar = false;
                        Swal.fire({
                            text: "Debe dejar un margen mínimo de 2 horas"
                        });
                    } else if (nuevaRecogidaKmsOrigen > 0 && ((hasta11 - desde11 < 4) || (hasta11 - desde11 == 4 && hasta12 - desde12 < 0))) {
                        Swal.fire({
                            text: "La población de recogida tiene kilometraje. Debe dejar un margen mínimo de 4 horas"
                        });
                        grabar = false;
                    } else if (parseInt(horaActual) >= 17 && diaActual == dia && mesActual == mes && anoActual == ano && nuevaRecogidaKmsOrigen == 0) {
                        console.log(6);
                        grabar = false;
                        Swal.fire({
                            text: "No puede solicitar recogidas para el mismo día a partir de las 17:00h"
                        });
                    } else if (hasta11 > 19 || (hasta11 == 19 && hasta12 > 0) && nuevaRecogidaKmsOrigen == 0) {
                        console.log(7);
                        grabar = false;
                        Swal.fire({
                            text: "No puede solicitar recogidas con un horario máximo superior a las 19:00h"
                        });
                    } else if ((parseInt(hasta11) > 18 || (parseInt(hasta11) == 18 && parseInt(hasta12) > 0)) && parseInt(nuevaRecogidaKmsOrigen) > 0) {
                        console.log(7);
                        grabar = false;
                        Swal.fire({
                            text: "No puede solicitar recogidas (con KM) con un horario máximo superior a las 18:00h"
                        });
                    } else if (nuevaRecogidaIdZonaOrigen != "CAN" && nuevaRecogidaIdZonaOrigen != "CAM" && nuevaRecogidaIdZonaDestino != "CAN" && nuevaRecogidaIdZonaDestino != "CAM" && servicio == "48A") {
                        console.log(9);
                        grabar = false;
                        Swal.fire({
                            text: "No puede grabar recogidas con el servicio 48A que no sea destino u origen las Islas Canarias"
                        });
                    } else if (diaActual == dia && mesActual == mes && anoActual == ano && (desde11 < horaActual || (desde11 == horaActual && desde12 < minutoActual))) {
                        console.log(10);
                        grabar = false;
                        Swal.fire({
                            text: "La hora mínima no puede ser menor a la actual"
                        });
                    } else if (comprobacionEmail(nuevaRecogidaEmail.trim()) == false) {
                        console.log(12);
                        Swal.fire({
                            text: "La cuenta de correo del destinatario no es válida"
                        });
                        grabar = false;
                    } else if (comprobacionEmail(nuevaRecogidaEmailOrigen.trim()) == false) {
                        console.log(13);
                        Swal.fire({
                            text: "La cuenta de correo del remitente no es válida"
                        });
                        grabar = false;
                    } else if (tagsMin > nuevaRecogidaEtiquetas.length) {
                        Swal.fire({
                            text: "Debe indicar como mínimo " + tagsMin + " tags en cada recogida."
                        });
                        grabar = false;
                        $('#ventana_seleccion_horario').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);

                        nueva_recogida_scroll_resumen(0);

                    } else if (idcliente == "4668" && servicio == "48C" && (nuevaRecogidaIdZonaOrigen == "CAN" || nuevaRecogidaIdZonaOrigen == "CAM")) {
                        Swal.fire({
                            text: "No puede solicitar recogidas con origen Islas Canarias y tipo de servicio ECONOMY (24-72H)"
                        });
                        grabar = false;
                    } else if (parseInt(desde11) < 8) {
                        Swal.fire({
                            text: "La hora mínima para una recogida no puede ser menor a las 08:00h."
                        });
                        grabar = false;
                    }

                    /***********************************************************
                     * 
                     *          FRANC WIDEX 17/06/2020
                     *
                     *********************************************************/

                    if ((idcliente == "17170" && idUsuario != "24") || idcliente == "34203" || idcliente == "34204" || idcliente == "34205" || idcliente == "34206" || idcliente == "34207" || idcliente == "34208" || idcliente == "34209" || idcliente == "34210" || idcliente == "34211") {
                        console.log(nuevaRecogidaDepartamento);

                        if (nuevaRecogidaDepartamento == "USUARIO" && referencia == "") {
                            Swal.fire({
                                text: "Recuerda que debe indicar en la referencia Remote Care u Otros"
                            });
                            grabar = false;
                        }
                    }
                    //*****************************************************************




                    console.log(tagsMin + " / " + nuevaRecogidaEtiquetas.length);
                    if (grabar == true) {
                        if (servicioKms == "S" && nuevaRecogidaKmsDestino > 0) {
                            if (confirm("Este destinatario puede tener costes adicionales por kilometraje (" + nuevaRecogidaKmsDestino + "kms.) con el tipo de servicio seleccionado, \n¿acepta el cargo?")) {
                                grabar = true;
                                //cobrarKM = 1;
                            } else {
                                grabar = false;
                                //cobrarKM = 0;
                            }
                        }

                        let idCliente = <?php echo $_SESSION["idCliente"]; ?>;
                        if (idCliente != '70089') {
                            if (((parseInt(horaActual) > 12) || (parseInt(horaActual) == 12 && parseInt(minutoActual) >= 30)) && diaActual == dia && mesActual == mes && anoActual == ano && nuevaRecogidaIdRuta != 4) {
                                if (confirm("Las recogidas solicitadas a partir de las 12:30 para el mismo día tienen un cargo adicional.\n¿Acepta el cargo?")) {
                                    grabar = true;
                                    cobrarZona = 1;
                                } else {
                                    grabar = false;
                                    cobrarZona = 0;
                                }
                            }
                        } else {
                            cobrarZona = 0;
                        }

                        //para hoy con kms
                        if (diaActual == dia && mesActual == mes && anoActual == ano && nuevaRecogidaIdRuta != 4 && nuevaRecogidaKmsOrigen > 0) {
                            //es tarde?
                            if ((parseInt(horaActual) > 12) || (parseInt(horaActual) == 12 && parseInt(minutoActual) >= 30)) {
                                //si es tarde
                                grabar = false;
                                Swal.fire({
                                    html: "Ya es tarde para que podamos gestionar una recogida para hoy.</br>Puedes solicitarla para mañana, pero recuerda hacerlo con un margen de 4 horas en horario de 9:00 a 18:00."
                                })

                            } else {
                                //no es tarde
                                if (confirm("Las solicitudes de recogidas, para el mismo dia, con kilomteros pueden tener costes adicionales por kilometraje (" + nuevaRecogidaKmsOrigen + "kms.), \n¿acepta el cargo?")) {
                                    grabar = true;
                                    cobrarKM = 1;
                                } else {
                                    grabar = false;
                                    cobrarKM = 0;
                                }
                            }

                        }
                    }

                    if (isNaN(desde21))
                        desde21 = "";
                    if (isNaN(desde22))
                        desde22 = "";
                    if (isNaN(hasta21))
                        hasta21 = "";
                    if (isNaN(hasta22))
                        hasta22 = "";

                    //comprobamos si se trata de una recogida de tipo palet
                    //si es asi, para hoy maximo las 10.30
                    if (nuevaRecogidaIdRuta == '4') {
                        //si ya son las 10.30 y es para hoy no se puede
                        if (diaActual == dia && mesActual == mes && anoActual == ano && ((parseInt(horaActual) == 10 && parseInt(minutoActual) > 30) || parseInt(horaActual) > 10)) {
                            Swal.fire({
                                text: "¡Atención! Las recogidas de paleteria deben solicitarse antes de las 10:30 del dia en curso, para que pueda realizarse hoy."
                            });
                            grabar = false;
                        } else {
                            if (parseInt(hasta11) > 18 || (parseInt(hasta11) == 18 && parseInt(hasta12) > 0)) {
                                Swal.fire({
                                    text: "Para recogidas de palet, horario maximo permitido 18:00"
                                });
                                grabar = false;
                            }

                            if (parseInt(hasta11) < 9) {
                                Swal.fire({
                                    text: "Para recogidas de palet, horario minimo permitido 9:00"
                                });
                                grabar = false;
                            }
                        }
                    }

                    esManana = false;
                    let hoy = new Date(anoActual + "-" + mesActual + "-" + diaActual);
                    //la fecha de grabacion de la recogida
                    let fechaSeleccionada = new Date(ano + "-" + mes + "-" + dia);
                    let DIA_EN_MILISEGUNDOS = 24 * 60 * 60 * 1000; //horas * minutos * segundos * milis
                    let manana = new Date(hoy.getTime() + DIA_EN_MILISEGUNDOS);
                    if (manana.toDateString() == fechaSeleccionada.toDateString()) {
                        esManana = true;
                    }

                    if (paisOrigen.toUpperCase() == "PORTUGAL") {
                        if (diaActual == dia && mesActual == mes && anoActual == ano) {
                            Swal.fire({
                                text: "Las recogidas a Portugal para el día en curso, no son posibles."
                            });
                            grabar = false;
                        } else if (((parseInt(horaActual) == 17 && parseInt(minutoActual) > 0) || parseInt(horaActual) > 17) && esManana) {
                            Swal.fire({
                                html: "Ya es tarde para que podamos gestionar una recogida para mañana.</>Recuerda que debes solicitar recogidas en Portugal hasta las 17:00 PM si quieres que la recogida se realice al día siguiente.</br>Ahora tienes la opción de grabarla para pasado mañana."
                            });
                            grabar = false;
                        } else {
                            if (parseInt(hasta11) > 19 || (parseInt(hasta11) == 19 && parseInt(hasta12) > 0)) {
                                Swal.fire({
                                    text: "Para recogidas a Portugal horario maximo de recogida permitido: 19:00"
                                });
                                grabar = false;
                            }
                            if (parseInt(hasta11) < 9) {
                                Swal.fire({
                                    text: "Para recogidas a Portugal horario minimo de recogida permitido: 9:00"
                                });
                                grabar = false;
                            }
                        }
                    }

                    if (grabar == true) {
                        grabar = false;
                        console.log("Ruta enviada -> " + nuevaRecogidaIdRuta);
                        var parametros = {
                            "remitente": remitente,
                            "cpOrigen": cpOrigen,
                            "poblacionOrigen": poblacionOrigen,
                            "direccionOrigen": direccionOrigen,
                            "telefonoOrigen": telefonoOrigen,
                            "emailOrigen": emailOrigen,
                            "personaContacto": personaContacto,
                            "observacionesRecogida": observacionesRecogida,
                            "destinatario": destinatario,
                            "cpDestino": cpDestino,
                            "poblacionDestino": poblacionDestino,
                            "direccionDestino": direccionDestino,
                            "telefonoDestino": telefonoDestino,
                            "movilDestino": movilDestino,
                            "emailDestino": emailDestino,
                            "observacionesEnvio": observacionesEnvio,
                            "servicio": servicio,
                            "departamento": departamento,
                            "referencia": referencia,
                            "reembolso": reembolso,
                            "retorno": retorno,
                            "sabado": sabado,
                            "aviso_sms": aviso_sms,
                            "email_destino": email_destino,
                            "email_origen": email_origen,
                            "albaran_cliente": albaran_cliente,
                            "vehiculo": vehiculo,
                            "bultos": bultos,
                            "peso": peso,
                            "desde11": desde11,
                            "desde12": desde12,
                            "hasta11": hasta11,
                            "hasta12": hasta12,
                            "desde21": desde21,
                            "desde22": desde22,
                            "hasta21": hasta21,
                            "hasta22": hasta22,
                            "dia": dia,
                            "mes": mes,
                            "ano": ano,
                            "aOrigen": nuevaRecogidaIdAgenciaOrigen,
                            "kmsOrigen": nuevaRecogidaKmsOrigen,
                            "aDestino": nuevaRecogidaIdAgenciaDestino,
                            "kmsDestino": nuevaRecogidaKmsDestino,
                            "ruta": nuevaRecogidaIdRuta,
                            "paisOrigen": paisOrigen,
                            "paisDestino": paisDestino,
                            "etiquetas": JSON.stringify(nuevaRecogidaEtiquetas)
                        }
                        if (cobrarKM == 1) {
                            parametros["kmsrecogida"] = nuevaRecogidaKmsOrigen;
                        } else {
                            parametros["kmsrecogida"] = 0;
                        }


                        if (cobrarZona == 1) {
                            if (cpOrigen == '17007' && $_SESSION["idCliente"] == '70071') {
                                parametros["AdeudoFueraZona"] = 0;
                            }
                            parametros["AdeudoFueraZona"] = 1;
                        } else {
                            parametros["AdeudoFueraZona"] = 0;
                        }

                        if (nuevaRecogidaIdRuta == '4') {
                            //siempre si
                            parametros["telefonoOrigen"] = "+34" + telefonoOrigen;
                            parametros["telefonoDestino"] = "+34" + telefonoDestino;
                            parametros["movilDestino"] = "+34" + movilDestino;
                            parametros["citaprevia"] = 1;
                            if (op == 1) {
                                var des = $("#nueva_recogida_despaletizar").prop('checked');
                                parametros["despaletizar"] = des;
                                var tram = $("#nueva_recogida_trampilla").prop('checked');
                                parametros["trampilla"] = tram;
                            } else if (op == 2) {
                                var des = $("#nueva_recogida_formulario_despaletizar").prop('checked');
                                parametros["despaletizar"] = des;
                                var tram = $("#nueva_recogida_formulario_trampilla").prop('checked');
                                parametros["trampilla"] = tram;
                            }
                            var pesotemp = 0;

                            for (var i = 0; i < arrayDatosPaletRecogida.length; i++) {
                                pesotemp += parseInt(arrayDatosPaletRecogida[i].peso);
                            }
                            parametros["peso"] = pesotemp;
                            parametros["bultos"] = arrayDatosPaletRecogida.length;
                        }

                        parametros["centrocoste"] = global_centroDeCoste;

                        //$('#sombra').fadeIn(100);
                        if (($("#nueva_recogida_servicio option:selected").val() == "3500" || $("#nueva_recogida_servicio option:selected").val() == "3600") || ($("#nueva_recogida_formulario_servicio option:selected").val() == "3500" || $("#nueva_recogida_formulario_servicio option:selected").val() == "3600") || avisarBajoCotizacion == 1) {
                            Swal.fire({
                                text: 'Servicio solo disponible bajo cotización.\nEn breve su gestora comercial le hará llegar un presupuesto para su aceptación'
                            });
                            avisarBajoCotizacion = 0;
                        }

                        console.log(paisDestino, paisOrigen);
                        if (paisDestino == paisOrigen && paisDestino.toLowerCase() != "españa" && paisOrigen.toLowerCase() != "españa") {
                            Swal.fire({
                                text: 'El servicio de recogida debe tener ambito nacional (origen o destino)'
                            });

                            return false;
                        }





                        $.ajax({
                            data: parametros,
                            url: 'nueva_recogida.php',
                            type: 'post',
                            success: function (response) {
                                var idRecogida = response;
                                //compruebo si la recogida tenia un fichero adjunto
                                if ((origen == "guiado" && document.getElementById('file_nueva_recogida').value != "") || (origen == "formulario" && document.getElementById('file_nueva_recogida_formulario').value != "")) {
                                    if (origen == "guiado") {
                                        document.getElementById("nueva_recogida_id").value = idRecogida;
                                        var formData = new FormData(document.getElementById("formulario_nueva_recogida"));
                                    } else {
                                        document.getElementById("nueva_recogida_id_formulario").value = idRecogida;
                                        var formData = new FormData(document.getElementById("formulario_nueva_recogida_formulario"));
                                    }
                                    $.ajax({
                                        url: "nueva_recogida_adjunto.php",
                                        type: "post",
                                        dataType: "html",
                                        data: formData,
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        success: function (response) {
                                            document.getElementById('nueva_recogida_grabar').style.display = 'none';
                                            document.getElementById('nueva_recogida_atras').style.display = 'none';
                                            document.getElementById('nueva_recogida_mensaje_grabado').style.display = 'block';
                                            $('#ventana_seleccion_horario').fadeOut(300);
                                            $('#sombra').delay(300);
                                            $('#sombra').fadeOut(100);

                                            cargar_recogidas();
                                            restoreButon(btn)

                                            setTimeout(function () {
                                                document.getElementById('nueva_recogida_mensaje_grabado').style.display = 'none';
                                                document.getElementById('nueva_recogida_grabar').style.display = 'block';
                                                document.getElementById('nueva_recogida_atras').style.display = 'block';
                                                limpiar_formulario_nueva_recogida();
                                            }, 1500);
                                        }
                                    });
                                } else {
                                    document.getElementById('nueva_recogida_grabar').style.display = 'none';
                                    document.getElementById('nueva_recogida_atras').style.display = 'none';
                                    document.getElementById('nueva_recogida_mensaje_grabado').style.display = 'block';
                                    $('#ventana_seleccion_horario').fadeOut(300);
                                    $('#sombra').delay(300);
                                    $('#sombra').fadeOut(100);

                                    cargar_recogidas();
                                    restoreButon(btn)

                                    setTimeout(function () {
                                        document.getElementById('nueva_recogida_mensaje_grabado').style.display = 'none';
                                        document.getElementById('nueva_recogida_grabar').style.display = 'block';
                                        document.getElementById('nueva_recogida_atras').style.display = 'block';
                                        limpiar_formulario_nueva_recogida();

                                    }, 1500);
                                }

                                //insertamos las lineas de palet
                                if (nuevaRecogidaIdRuta == '4') {
                                    $.ajax({
                                        url: "lineaspalet.php?tipo=RECOGIDA&albaran=" + idRecogida + "&paisOrigen=" + paisOrigen + "&paisDestino=" + paisDestino + "&datos=" + JSON.stringify(arrayDatosPaletRecogida),
                                        type: 'get',
                                        success: function (response2) {
                                            if (response2 == true) {
                                                console.log("Lineas insertadas OK");
                                            }
                                        }
                                    });
                                }
                                recogida_horario1_desde1 = undefined;
                                recogida_horario1_desde2 = undefined;
                                recogida_horario1_hasta1 = undefined;
                                recogida_horario1_hasta2 = undefined;
                                $("#nueva_recogida_formulario_fecha_hora").val("");
                                $("#nueva_recogida_fecha_hora").val("");
                            },
                            dataType: "json"
                        });

                    }else{
                        restoreButon(btn)
                    }
                },
                dataType: "json"
            });
        }

        function comprobacionEmail(email) {
            var ok = true
            //comprobacion si no esta vacio
            if (email.trim() != "" && email != null) {
                expr = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                if (!expr.test(email))
                    ok = false;
            }
            return ok;
        }

        function abrir_preview_recogida() {
            $('#sombra').fadeIn(100);
            var parametros = {
                "remitente": nuevaRecogidaRemitente,
                "cpOrigen": nuevaRecogidaCpOrigen,
                "poblacionOrigen": nuevaRecogidaPoblacionOrigen,
                "direccionOrigen": nuevaRecogidaDireccionOrigen,
                "destinatario": nuevaRecogidaDestinatario,
                "cpDestino": nuevaRecogidaCp,
                "poblacionDestino": nuevaRecogidaPoblacion,
                "direccionDestino": nuevaRecogidaDireccion
            };
            $.ajax({
                data: parametros,
                url: 'cargar_coordenadas.php',
                type: 'post',
                success: function (response) {
                    $('#ventana_preview_recogida').fadeIn(300);
                    var html = '';
                    html = html + '<div style="float:left; width:100%; margin-top:16px;">';
                    html = html + '<div style="float:left; width:356px;">';
                    html = html + '<div id="mapa_origen_preview" style="float:left; width: 356px; height:190px; background:#f0f0f1;">&nbsp;</div>';
                    html = html + '<div id="mapa_origen_preview_posicion_orientativa" style="float:left; width:367px; background:#ffc900; color:#FFF; display:none;">';
                    html = html + '<div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">La posicion mostrada es orientativa</div>';
                    html = html + '</div>';
                    html = html + '</div>';
                    html = html + '<div style="float:left; text-align:center; width:37px; margin-top: 84px;"><img src="img/flecha.png" width="20" height="16" /></div>';
                    html = html + '<div style="float:left; width:356px;">';
                    html = html + '<div id="mapa_destino_preview" style="float:left; width: 356px; height:190px; background:#f0f0f1;">&nbsp;</div>';
                    html = html + '<div id="mapa_destino_preview_posicion_orientativa" style="float:left; width:356px; background:#ffc900; color:#FFF; display:none;">';
                    html = html + '<div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">La posicion mostrada es orientativa</div>';
                    html = html + '</div>';
                    html = html + '</div>';
                    html = html + '</div>';
                    var existe = false;
                    var i = 0;
                    var agenciaOrigenNombre = "";
                    var agenciaOrigenDireccion = "";
                    var agenciaOrigenCp = "";
                    var agenciaOrigenPoblacion = "";
                    var agenciaOrigenTelefono = "";
                    var agenciaOrigenEmail = "";
                    while (existe == false && i < agencias.length) {
                        if (agencias[i][0] == nuevaRecogidaIdAgenciaOrigen && agencias[i][1] == 1) {
                            agenciaOrigenNombre = agencias[i][2];
                            agenciaOrigenDireccion = agencias[i][3];
                            agenciaOrigenCp = agencias[i][5];
                            agenciaOrigenPoblacion = agencias[i][4];
                            agenciaOrigenTelefono = agencias[i][6];
                            agenciaOrigenEmail = agencias[i][7];
                            existe = true;
                        }
                        i = i + 1;
                    }
                    existe = false;
                    i = 0;
                    var agenciaDestinoNombre = "";
                    var agenciaDestinoDireccion = "";
                    var agenciaDestinoCp = "";
                    var agenciaDestinoPoblacion = "";
                    var agenciaDestinoTelefono = "";
                    var agenciaDestinoEmail = "";
                    while (existe == false && i < agencias.length) {
                        if (agencias[i][0] == nuevaRecogidaIdAgenciaDestino && agencias[i][1] == 1) {
                            agenciaDestinoNombre = agencias[i][2];
                            agenciaDestinoDireccion = agencias[i][3];
                            agenciaDestinoCp = agencias[i][5];
                            agenciaDestinoPoblacion = agencias[i][4];
                            agenciaDestinoTelefono = agencias[i][6];
                            agenciaDestinoEmail = agencias[i][7];
                            existe = true;
                        }
                        i = i + 1;
                    }
                    html = html + '<div style="float:left; width:100%; color:#FFF">';
                    html = html + '<table width="750" border="0" cellspacing="0" cellpadding="0">';
                    html = html + '<tr>';
                    html = html + '<td bgcolor="#1ac1f0" width="356px" valign="top">';
                    html = html + '<div id="preview_albaran_datos_origen" style="float:left;">';
                    html = html + '<div style="float:left; width:345px; margin-top:13px; text-align:right; height:19px;"><img style="cursor:pointer" onclick="document.getElementById(\'preview_albaran_datos_origen\').style.display=\'none\'; document.getElementById(\'preview_albaran_datos_agencia_origen\').style.display=\'block\';" src="img/furgo.png" width="20" height="14" /></div>';
                    html = html + '<div style="float:left; margin-left:17px ;margin-top:12px;"><img src="img/resumen_origen2.png" width="20" height="16" /></div>';
                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width:280px; overflow:hidden; height:17px; margin-top:12px;">Origen: ' + nuevaRecogidaRemitente + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;">' + nuevaRecogidaDireccionOrigen + '. ' + nuevaRecogidaCpOrigen + ', ' + nuevaRecogidaPoblacionOrigen + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;">' + nuevaRecogidaTelefonoOrigen + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px; margin-bottom:27px;">' + nuevaRecogidaEmailOrigen + '</div>';
                    html = html + '<div style="float:left; margin-left:75px; width:256px; overflow:hidden; height:34px; margin-top:12px; margin-bottom:27px;">Observaciones: ' + document.getElementById('nueva_recogida_observaciones_recogida').value + '</div>';
                    html = html + '</div>';
                    html = html + '<div id="preview_albaran_datos_agencia_origen" style="float:left; display:none">';
                    html = html + '<div style="float:left; width:345px; margin-top:13px; text-align:right;"><img style="cursor:pointer" onclick="document.getElementById(\'preview_albaran_datos_agencia_origen\').style.display=\'none\'; document.getElementById(\'preview_albaran_datos_origen\').style.display=\'block\';" src="img/eliminar3.png" width="19" height="19" /></div>';
                    html = html + '<div style="float:left; margin-left:17px; margin-top:12px;"><img style="cursor:pointer" src="img/furgo.png" width="20" height="14" /></div>';
                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width:280px; overflow:hidden; height:17px; margin-top:12px;">Agencia: ' + nuevaRecogidaIdAgenciaOrigen + ', ' + agenciaOrigenNombre + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;">' + agenciaOrigenDireccion + '. ' + agenciaOrigenCp + ', ' + agenciaOrigenPoblacion + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;">' + agenciaOrigenTelefono + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px;">' + agenciaOrigenEmail + '</div>';
                    html = html + '<div style="float:left; margin-left:75px; width:256px; overflow:hidden; height:34px; margin-top:12px; margin-bottom:27px; font-size:22px;">' + nuevaRecogidaKmsOrigen + ' Kms</div>';
                    html = html + '</div>';
                    html = html + '</td>';
                    html = html + '<td>&nbsp;</td>';
                    html = html + '<td bgcolor="#1ac1f0" width="356px" valign="top">';
                    html = html + '<div id="preview_albaran_datos_destino" style="float:left;">';
                    html = html + '<div style="float:left; width:345px; margin-top:13px; text-align:right; height:19px;"><img style="cursor:pointer" onclick="document.getElementById(\'preview_albaran_datos_destino\').style.display=\'none\'; document.getElementById(\'preview_albaran_datos_agencia_destino\').style.display=\'block\';" src="img/furgo.png" width="20" height="14" /></div>';
                    html = html + '<div style="float:left; margin-left:17px; margin-top:12px;"><img src="img/resumen_destino2.png" width="19" height="15" /></div>';

                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width:280px; overflow:hidden; height:17px; margin-top:12px;">Destino: ' + nuevaRecogidaDestinatario + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;">' + nuevaRecogidaDireccion + '. ' + nuevaRecogidaCp + ', ' + nuevaRecogidaPoblacion + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;">' + nuevaRecogidaTelefono + ' | ' + nuevaRecogidaMovil + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px;">' + nuevaRecogidaEmail + '</div>';
                    html = html + '<div style="float:left; margin-left:75px; width:256px; overflow:hidden; height:34px; margin-top:12px; margin-bottom:27px;">Observaciones: ' + document.getElementById('nueva_recogida_observaciones_envio').value + '</div>';
                    html = html + '</div>';
                    html = html + '<div id="preview_albaran_datos_agencia_destino" style="float:left; display:none">';
                    html = html + '<div style="float:left; width:345px; margin-top:13px; text-align:right;"><img style="cursor:pointer" onclick="document.getElementById(\'preview_albaran_datos_agencia_destino\').style.display=\'none\'; document.getElementById(\'preview_albaran_datos_destino\').style.display=\'block\';" src="img/eliminar3.png" width="19" height="19" /></div>';
                    html = html + '<div style="float:left; margin-left:17px; margin-top:12px;"><img style="cursor:pointer" src="img/furgo.png" width="20" height="14" /></div>';
                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width:280px; overflow:hidden; height:17px; margin-top:12px;">Agencia: ' + nuevaRecogidaIdAgenciaDestino + ', ' + agenciaDestinoNombre + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;">' + agenciaDestinoDireccion + '. ' + agenciaDestinoCp + ', ' + agenciaDestinoPoblacion + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;">' + agenciaDestinoTelefono + '</div>';
                    html = html + '<div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px;">' + agenciaDestinoEmail + '</div>';
                    html = html + '<div style="float:left; margin-left:75px; width:256px; overflow:hidden; height:34px; margin-top:12px; margin-bottom:27px; font-size:22px;">' + nuevaRecogidaKmsDestino + ' Kms</div>';
                    html = html + '</div>';
                    html = html + '</td>';
                    html = html + '</tr>';
                    html = html + '</table>';
                    html = html + '</div>';
                    html = html + '<div style="float:left; width:100%">';
                    html = html + '</div>';
                    var combo = document.getElementById('nueva_recogida_servicio');
                    html = html + '<div style="float:left; width:100%; margin-top:50px;">';
                    html = html + '<div style="float:left; margin-left:10px"><img src="img/resumen_servicio.png" width="19" height="15" /></div>';
                    html = html + '<div style="float:left; margin-left:9px; width:317px;">' + combo.options[combo.selectedIndex].text + '</div>';
                    html = html + '<div style="float:left; margin-left:37px; width:356px; height:17px; overflow:hidden;">Departamento: ' + document.getElementById('nueva_recogida_departamento_nombre').value + '</div>';
                    html = html + '<div style="float:left; margin-left:37px; width:317px; margin-top:12px;">Referencia: ' + document.getElementById('nueva_recogida_referencia').value + '</div>';
                    html = html + '<div style="float:left; border-bottom: 1px solid #636365; width:708px; margin-top:7px; margin-bottom:13px; margin-left:37px;"></div>';
                    html = html + '<div style="float:left; margin-left:37px;">';
                    if (document.getElementById('nueva_recogida_reembolso').value > 0)
                        html = html + '<li style="margin-bottom: 10px;">Reembolso: ' + document.getElementById('nueva_recogida_reembolso').value + '</li>';
                    if (document.getElementById('nueva_recogida_retorno').checked == true)
                        html = html + '<li style="margin-bottom: 10px;">Retorno</li>';
                    if (document.getElementById('nueva_recogida_sabado').checked == true)
                        html = html + '<li style="margin-bottom: 10px;">Sábado</li>';
                    if (document.getElementById('nueva_recogida_aviso_sms').checked == true)
                        html = html + '<li style="margin-bottom: 10px;">SMS destino</li>';
                    if (document.getElementById('nueva_recogida_aviso_email_destino').checked == true)
                        html = html + '<li style="margin-bottom: 10px;">Email destino</li>';
                    if (document.getElementById('nueva_recogida_aviso_email_origen').checked == true)
                        html = html + '<li style="margin-bottom: 10px;">Email origen</li>';
                    if (document.getElementById('nueva_recogida_albaran_cliente').checked == true)
                        html = html + '<li style="margin-bottom: 10px;">Albarán cliente</li>';
                    html = html + '</div>';
                    if (document.getElementById('nueva_recogida_reembolso').value > 0 || document.getElementById('nueva_recogida_retorno').checked == true || document.getElementById('nueva_recogida_sabado').checked == true || document.getElementById('nueva_recogida_aviso_sms').checked == true || document.getElementById('nueva_recogida_aviso_email_destino').checked == true || document.getElementById('nueva_recogida_aviso_email_origen').checked == true || document.getElementById('nueva_recogida_albaran_cliente').checked == true)
                        html = html + '<div style="float:left; border-bottom: 1px solid #636365; width:708px; margin-top:7px; margin-bottom:40px; margin-left:37px;"></div>';
                    html = html + '</div>';
                    document.getElementById('datos_preview_recogida').innerHTML = html;
                    if (response[0][0] == true) {
                        var latitud = parseFloat(response[0][1]);
                        var longitud = parseFloat(response[0][2]);
                        var dir = {
                            lat: latitud,
                            lng: longitud
                        };
                        var map = new google.maps.Map(document.getElementById('mapa_origen_preview'), {
                            zoom: 17,
                            center: dir
                        });
                        if (response[0][3] == "ROOFTOP" || response[0][3] == "RANGE_INTERPOLATED") {
                            document.getElementById('mapa_origen_preview').style.height = "190px";
                            document.getElementById('mapa_origen_preview_posicion_orientativa').style.display = "none";
                            var marker = new google.maps.Marker({
                                map: map,
                                icon: 'https://impackta.com/areaCliente/img/mapa_marcador.png',
                                position: dir
                            });
                        } else {
                            document.getElementById('mapa_origen_preview').style.height = "145px";
                            document.getElementById('mapa_origen_preview_posicion_orientativa').style.display = "block";
                        }
                    } else {
                        document.getElementById('mapa_origen_preview').style.height = "190px";
                        document.getElementById('mapa_origen_preview_posicion_orientativa').style.display = "none";
                        var html2 = "";
                        html2 = html2 + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                        html2 = html2 + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                        document.getElementById('mapa_origen_preview').innerHTML = html2;
                    }
                    if (response[1][0] == true) {
                        var latitud = parseFloat(response[1][1]);
                        var longitud = parseFloat(response[1][2]);
                        var dir = {
                            lat: latitud,
                            lng: longitud
                        };
                        var map = new google.maps.Map(document.getElementById('mapa_destino_preview'), {
                            zoom: 17,
                            center: dir
                        });
                        if (response[1][3] == "ROOFTOP" || response[1][3] == "RANGE_INTERPOLATED") {
                            document.getElementById('mapa_destino_preview').style.height = "190px";
                            document.getElementById('mapa_destino_preview_posicion_orientativa').style.display = "none";
                            var marker = new google.maps.Marker({
                                map: map,
                                icon: 'https://impackta.com/areaCliente/img/mapa_marcador.png',
                                position: dir
                            });
                        } else {
                            document.getElementById('mapa_destino_preview').style.height = "145px";
                            document.getElementById('mapa_destino_preview_posicion_orientativa').style.display = "block";
                        }
                    } else {
                        document.getElementById('mapa_destino_preview').style.height = "190px";
                        document.getElementById('mapa_destino_preview_posicion_orientativa').style.display = "none";
                        var html3 = "";
                        html3 = html3 + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                        html3 = html3 + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                        document.getElementById('mapa_destino_preview').innerHTML = html3;
                    }
                },
                dataType: "json"
            });
        }
    </script>
</head>

<body>


    <!-- IGDR-10 -->
    <!-- Nueva ventana emergente, chat de gestiones -->
    <!-- Creamos un input de tipo hidden para almacenar el base64 del adjunto -->
    <input type="file" name="inputAdjunto" id="inputAdjunto" style="display: none;"
        onchange="encodeImageFileAsBase64(this)">
    <div id="incidencias_cliente"
        style="float:left; width: calc(33% - 10px); margin-top: 100px; margin-left: calc(33% + 5px); min-height: 540px; height:auto; background: #F0F0F1;display: none;position: fixed;">
        <div
            style="float:left; width: 100%; font-weight: bold; font-size:18px; padding-top: 5px; padding-bottom: 5px; background: #F0F0F1;">
            <div id="cabecera_incidencias" style="width:auto;"></div>
            <div onclick="$('#incidencias_cliente').hide();$('#sombra').hide();"
                style="float: right; margin-right: 10px; cursor: pointer; position:absolute; right:0; top:7px;">
                <img src="img/close.png" border="0" width="20" height="20">
            </div>
        </div>
        <div style="float: left; width: 95%;margin-left: 2.5%;">
            <div id="mostrar_incidencias"
                style="float:left; width: 100%; height: 270px; overflow: auto; background-color: #FFF; position:relative;">
            </div>
            <div style="float: left; width: 100%;margin-top: 20px;margin-bottom: 10px;">
                <!--<textarea name="texto_nueva_incidencia" id="texto_nueva_incidencia" autocomplete="nope" style="width: calc(100% - 100px); margin-left: 10px; height: 80px;"></textarea>-->
                <span name="texto_nueva_incidencia" id="texto_nueva_incidencia" class="textarea" role="textbox"
                    contenteditable style="width: calc(100% - 100px); margin-left: 10px;"></span>
                <div style="float: right; margin-right: 10px; cursor: pointer" onclick="adjuntar();"><img
                        id="btn_adjuntar" src="img/adjunto_gris.png" border="0" width="21"></div>
                <div style="float: right; margin-right: 10px; cursor: pointer"
                    onclick="nuevo_mensaje_chat_incidencias();"><img src="img/send_message.png" border="0" width="21">
                </div>
                <div id="puntuacion_cliente" style="float: left;margin-left: 10px;margin-top: 10px">
                    <div style="float: left">¿Como valoras la gestion recibida? </div>
                    <div id="imagen-satisfaier-3"
                        style="float: left; margin-left: 10px;margin-top: -5px; cursor:pointer"
                        onclick="cambiaPuntuacion(3)">
                        <img src="img/vote_unchecked_3.png" alt="no_satisfecho" height="25">
                    </div>
                    <div id="imagen-satisfaier-2"
                        style="float: left; margin-left: 10px;margin-top: -5px; cursor:pointer"
                        onclick="cambiaPuntuacion(2)">
                        <img src="img/vote_unchecked_2.png" alt="meh" height="25">
                    </div>
                    <div id="imagen-satisfaier-1"
                        style="float: left; margin-left: 10px;margin-top: -5px; cursor:pointer"
                        onclick="cambiaPuntuacion(1)">
                        <img src="img/vote_unchecked_1.png" alt="si_satisfecho" height="25">
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ERROR AL CANALIZAR POBLACION, SELECCIONE UNA POBLACION CORRECTA -->
    <div class="ventana" id="ventana_seleccion_poblacion"
        style="width:400px; margin-left:-200px; margin-top:-105px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">¿Donde desea enviar?</div>
            <div class="ventana_close" onClick="$('#ventana_seleccion_poblacion').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div id="seleccion_poblacion_aviso" style="background:#FFC900; color:#FFF; float:left; width: 100%;"></div>
        <input type="hidden" name="seleccion_poblacion_origen" id="seleccion_poblacion_origen" />
        <input type="hidden" name="seleccion_poblacion_cp" id="seleccion_poblacion_cp" />
        <input type="hidden" name="seleccion_poblacion_poblacion" id="seleccion_poblacion_poblacion" />
        <div style="float:left; width:100%;">
            <input class="input_buscar" type="text" name="seleccion_poblacion_buscar" id="seleccion_poblacion_buscar"
                placeholder="Código Postal o población" style="width:377px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                seleccionar_poblacion_intro(this.value, 'listado_buscar_seleccion_poblacion')
            }" onKeyUp="if (event.keyCode == 8) {
                document.getElementById('seleccion_poblacion_poblacion').value = '';
                document.getElementById('seleccion_poblacion_cp').value = '';
                buscar_poblacion_nueva_recogida(this.value, 'listado_buscar_seleccion_poblacion');
            } else if (event.keyCode == 13) {
                seleccionar_poblacion_intro(this.value, 'listado_buscar_seleccion_poblacion')
            } else {
                buscar_poblacion_nueva_recogida(this.value, 'listado_buscar_seleccion_poblacion')
            }" onBlur="if (document.getElementById('seleccion_poblacion_buscar').value == '') {
                document.getElementById('seleccion_poblacion_poblacion').value = '';
                document.getElementById('seleccion_poblacion_cp').value = '';
            }" />
            <div id="listado_buscar_seleccion_poblacion" class="listado_busquedas"
                style="float:left; width: 397px; margin-top: 50px;"></div>
        </div>
        <button class="boton" style="float:right; margin-top: 20px; margin-right:1px;"
            onClick="seleccionar_poblacion_fallo_canalizacion(document.getElementById('seleccion_poblacion_cp').value, document.getElementById('seleccion_poblacion_poblacion').value, document.getElementById('seleccion_poblacion_origen').value);">Confirmar</button>
    </div>

    <!-- NUEVA DIRECCION DESTINO -->
    <div class="ventana" id="ventana_nuevo_destino"
        style="width:495px; height:552px; margin-left:-250px; margin-top:-275px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo" id="titulo_ventana_nuevo_destino">Nuevo destino</div>
            <div class="ventana_close" onClick="$('#ventana_nuevo_destino').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <input type="hidden" name="nuevo_destino_origen" id="nuevo_destino_origen" />
        <input class="input" type="text" name="nuevo_destino_pais" id="nuevo_destino_pais" placeholder="País"
            value="ESPAÑA" style="width:473px; float:left;" onKeyUp="
        if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_codigo').focus();
            seleccionar_pais_intro(this.value, 'listado_nuevo_destino_buscar_pais');
        } else {
            buscar_paises(this.value, 'listado_nuevo_destino_buscar_pais');
        }" />
        <div id="listado_nuevo_destino_buscar_pais" class="listado_busquedas"
            style="float:left; width: 493px; margin-top: 71px; max-height: 256px; overflow: auto;"></div>

        <input class="input" type="text" name="nuevo_destino_codigo" id="nuevo_destino_codigo"
            placeholder="Cód. destino" style="width:110px; float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_destinatario').focus();
        }" />
        <input class="input" type="text" name="nuevo_destino_destinatario" id="nuevo_destino_destinatario"
            placeholder="Destinatario" style="width:320px; float:left; margin-left:20px; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_contacto').focus();
        }" />
        <input class="input" type="text" name="nuevo_destino_contacto" id="nuevo_destino_contacto"
            placeholder="Persona de contacto" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_cp').focus();
        }" />
        <input class="input_buscar" type="text" name="nuevo_destino_cp" id="nuevo_destino_cp"
            placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyUp="

        if (document.getElementById('nuevo_destino_pais').value == 'ESPAÑA' || document.getElementById('nuevo_destino_pais').value == 'PORTUGAL' || document.getElementById('nuevo_destino_pais').value == 'ANDORRA') {
            if (event.keyCode == 8) {
                document.getElementById('nuevo_destino_poblacion').value = '';
                buscar_poblacion_nueva_recogida(this.value, 'listado_buscar_codigo_postal_nueva_direccion_habitual');
            } else if (event.keyCode == 13) {
                seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_nueva_direccion_habitual');
            } else {
                buscar_poblacion_nueva_recogida(this.value, 'listado_buscar_codigo_postal_nueva_direccion_habitual');
            }
        } else {
            if (event.keyCode == 13) {
                document.getElementById('nuevo_destino_poblacion').focus();
            }
        }" onBlur="if (document.getElementById('nuevo_destino_cp').value == '') {
            document.getElementById('nuevo_destino_poblacion').value = '';
        }" />
        <input class="input" type="text" name="nuevo_destino_poblacion" id="nuevo_destino_poblacion"
            placeholder="Población" style="width:295px; float:left; margin-left:20px; margin-top:20px;"
            readonly="readonly" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_direccion').focus();
        }" />
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();"
            style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;"
            onClick="abrir_poblaciones('listado_buscar_codigo_postal_nueva_direccion_habitual')"><img
                src="img/listado.png" width="15" height="13" /></div>
        <div id="listado_buscar_codigo_postal_nueva_direccion_habitual" class="listado_busquedas"
            style="float:left; width: 467px; margin-top: 221px; overflow:auto; max-height:270px;"></div>
        <input class="input" type="text" name="nuevo_destino_direccion" id="nuevo_destino_direccion"
            placeholder="Dirección" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_telefono').focus();
        }" />
        <input class="input" type="text" name="nuevo_destino_telefono" id="nuevo_destino_telefono"
            placeholder="Teléfono" style="width:215px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_movil').focus();
        }" />
        <input class="input" type="text" name="nuevo_destino_movil" id="nuevo_destino_movil" placeholder="Móvil"
            style="width:215px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_email').focus();
        }" />
        <input class="input" type="text" name="nuevo_destino_email" id="nuevo_destino_email" placeholder="Email"
            style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_observaciones').focus();
        }" />
        <input class="input" type="text" name="nuevo_destino_observaciones" id="nuevo_destino_observaciones"
            placeholder="Observaciones" style="width:473px; float:left; margin-top:20px;" />
        <div style="float:left; width:100%">
            <div style="float:left; margin-top:20px"><input type="checkbox" name="nuevo_destino_aviso_email"
                    id="nuevo_destino_aviso_email" /><label class="label" style="width:75px;"
                    for="nuevo_destino_aviso_email">Aviso email</label></div>
            <div style="float:left; margin-top:20px; margin-left:100px;"><input type="checkbox"
                    name="nuevo_destino_aviso_sms" id="nuevo_destino_aviso_sms" /><label class="label"
                    style="width:65px;" for="nuevo_destino_aviso_sms">Aviso SMS</label></div>
        </div>
        <div id="div_nuevo_destino_guardar" style="float:left; margin-top:20px; width:100%"><input type="checkbox"
                name="nuevo_destino_guardar" id="nuevo_destino_guardar" /><label class="label" style="width:165px;"
                for="nuevo_destino_guardar">Guardar en mis contactos</label></div>
        <button class="boton" style="float:right; margin-top: 30px; margin-right:1px; margin-left:20px;"
            onClick="$('#boton_anadir_mis_direcciones').css('margin-top', '-6px');
        nueva_direccion_destino(document.getElementById('nuevo_destino_codigo').value, document.getElementById('nuevo_destino_destinatario').value, document.getElementById('nuevo_destino_cp').value, document.getElementById('nuevo_destino_poblacion').value, document.getElementById('nuevo_destino_direccion').value, document.getElementById('nuevo_destino_telefono').value, document.getElementById('nuevo_destino_movil').value, document.getElementById('nuevo_destino_email').value, document.getElementById('nuevo_destino_observaciones').value, document.getElementById('nuevo_destino_aviso_email').checked, document.getElementById('nuevo_destino_aviso_sms').checked, document.getElementById('nuevo_destino_guardar').checked, document.getElementById('nuevo_destino_origen').value, document.getElementById('nuevo_destino_contacto').value, document.getElementById('nuevo_destino_pais').value);">Aceptar</button>
        <button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="$('#ventana_nuevo_destino').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);">Cancelar</button>
    </div>
    <!-- POBLACIONES -->
    <div class="ventana" id="ventana_poblaciones"
        style="width:600px; height:450px; margin-left:-300px; margin-top:-225px; padding:15px; z-index:5">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Poblaciones</div>
            <div class="ventana_close" onClick="$('#ventana_poblaciones').fadeOut(300);
        $('#sombra2').delay(300);
        $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <input class="input_buscar" type="text" name="buscar_poblacion_listado" id="buscar_poblacion_listado"
            placeholder="Población o código postal" style="width:580px; float:left; margin-bottom:20px;" onKeyUp="if (event.keyCode == 13) {
            buscar_poblaciones_listado(document.getElementById('buscar_poblacion_listado_origen').value, this.value);
        }" />
        <input type="hidden" name="buscar_poblacion_listado_origen" id="buscar_poblacion_listado_origen" />
        <div id="mostrar_poblaciones" style="float:left; width:100%"></div>
    </div>

    <!-- DEPARTAMENTOS -->
    <div class="ventana" id="ventana_departamentos"
        style="width:600px; height:350px; margin-left:-300px; margin-top:-175px; padding:15px; ">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Departamentos</div>
            <div class="ventana_close" onClick="$('#ventana_departamentos').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div id="mostrar_departamentos" style="float:left; width:100%"></div>
    </div>

    <!-- VENTANA CENTROS DE COSTE -->
    <div class="ventana" id="ventana_centros_coste"
        style="width:600px; height:350px; margin-left:-300px; margin-top:-175px; padding:15px; ">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Centros de coste</div>
            <div class="ventana_close" onClick="$('#ventana_centros_coste').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div id="mostrar_centros_coste" style="float:left; width:100%"></div>
    </div>

    <!-- DIRECCIONES HABITUALES -->
    <div class="ventana" id="ventana_direcciones_habituales"
        style="width:700px; height:600px; margin-left:-350px; margin-top:-300px; padding:15px; ">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Direcciones habituales</div>
            <div class="ventana_close" onClick="$('#ventana_direcciones_habituales').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div id="mostrar_direcciones_habituales" style="float:left; width:100%"></div>
    </div>
    <!-- SELECCIONAR HORARIO RECOGIDA -->
    <div class="ventana" id="ventana_seleccion_horario"
        style="width:400px; height:500px; margin-left:-200px; margin-top:-275px; padding:15px; ">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">¿Cuando recogemos?</div>
            <div class="ventana_close" onClick="$('#ventana_seleccion_horario').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <input type="hidden" name="nueva_recogida_origen" id="nueva_recogida_origen" />
        <div style="float:left; width:100%; margin-bottom:35px;">Indícanos fecha y franja horaria para recoger la
            mercancía</div>
        <div id="mostrar_calendario" style="float:left; width:100%; height: 280px;"></div>
        <div style="float:left; width:100%; margin-top:-25px;font-weight: 900;">
            <span id="avisoTextoKM" style="float:left; margin-top: 7px;">Indica un margen minimo de 2 horas entre las
                09:00 y las 19:00</span>
        </div>
        <div style="float:left; margin-left:10px; width:100%; margin-top:30px;">
            <div style="float:left; margin-top: 7px;">Horario</div>
            <div style="float:left; border:1px solid #c8c9cb; margin-left:85px;">
                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15"
                        height="15" /></div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario1_desde1"
                    id="nueva_recogida_horario1_desde1" maxlength="2" placeholder="HH" onKeyUp="if (this.value.length == 2) {
                    document.getElementById('nueva_recogida_horario1_desde2').focus();
                }" style="width:19px; float:left; border: 0px" />
                <div style="float:left; margin-top: 5px;">:</div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario1_desde2"
                    id="nueva_recogida_horario1_desde2" maxlength="2" placeholder="mm" onKeyUp="if (this.value.length == 2) {
                    document.getElementById('nueva_recogida_horario1_hasta1').focus();
                }" style="width:23px; float:left; border: 0px" />
            </div>
            <div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>
            <div style="float:left; border:1px solid #c8c9cb;">
                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15"
                        height="15" /></div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario1_hasta1"
                    id="nueva_recogida_horario1_hasta1" maxlength="2" placeholder="HH" onKeyUp="if (this.value.length == 2) {
                    document.getElementById('nueva_recogida_horario1_hasta2').focus();
                }" style="width:19px; float:left; border: 0px" />
                <div style="float:left; margin-top: 5px;">:</div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario1_hasta2"
                    id="nueva_recogida_horario1_hasta2" maxlength="2" placeholder="mm" onKeyUp="if (this.value.length == 2) {
                    document.getElementById('nueva_recogida_horario2_desde1').focus();
                }" style="width:23px; float:left; border: 0px" />
            </div>
        </div>

        <div style="float:left; margin-left:10px; width:100%; margin-top:20px; display: none;">
            <div style="float:left; margin-top: 7px;">Horario opcional</div>
            <div style="float:left; border:1px solid #c8c9cb; margin-left:28px;">
                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15"
                        height="15" /></div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario2_desde1"
                    id="nueva_recogida_horario2_desde1" placeholder="HH" maxlength="2" onKeyUp="if (this.value.length == 2) {
                    document.getElementById('nueva_recogida_horario2_desde2').focus();
                }" style="width:19px; float:left; border: 0px" />
                <div style="float:left; margin-top: 5px;">:</div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario2_desde2"
                    id="nueva_recogida_horario2_desde2" placeholder="mm" maxlength="2" onKeyUp="if (this.value.length == 2) {
                    document.getElementById('nueva_recogida_horario2_hasta1').focus();
                }" style="width:23px; float:left; border: 0px" />
            </div>
            <div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>
            <div style="float:left; border:1px solid #c8c9cb;">
                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15"
                        height="15" /></div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario2_hasta1"
                    id="nueva_recogida_horario2_hasta1" placeholder="HH" maxlength="2" onKeyUp="if (this.value.length == 2) {
                    document.getElementById('nueva_recogida_horario2_hasta2').focus();
                }" style="width:19px; float:left; border: 0px" />
                <div style="float:left; margin-top: 5px;">:</div>
                <input class="solo_numeros" type="text" name="nueva_recogida_horario2_hasta2"
                    id="nueva_recogida_horario2_hasta2" placeholder="mm" maxlength="2"
                    style="width:23px; float:left; border: 0px" />
            </div>
        </div>
        <!--<button id="boton_confirmar_recogida" class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="grabar_nueva_recogida(1, nuevaRecogidaRemitente, nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, nuevaRecogidaDireccionOrigen, nuevaRecogidaTelefonoOrigen, nuevaRecogidaEmailOrigen, nuevaRecogidaContacto, document.getElementById('nueva_recogida_observaciones_recogida').value, nuevaRecogidaDestinatario, nuevaRecogidaCp, nuevaRecogidaPoblacion, nuevaRecogidaDireccion, nuevaRecogidaTelefono, nuevaRecogidaMovil, nuevaRecogidaEmail, document.getElementById('nueva_recogida_observaciones_envio').value, document.getElementById('nueva_recogida_servicio').value, nuevaRecogidaDepartamento, document.getElementById('nueva_recogida_referencia').value, document.getElementById('nueva_recogida_reembolso').value, document.getElementById('nueva_recogida_retorno').checked, document.getElementById('nueva_recogida_sabado').checked, document.getElementById('nueva_recogida_aviso_sms').checked, document.getElementById('nueva_recogida_aviso_email_destino').checked, document.getElementById('nueva_recogida_aviso_email_origen').checked, document.getElementById('nueva_recogida_albaran_cliente').checked, document.getElementById('nueva_recogida_vehiculo').value, document.getElementById('nueva_recogida_bultos').value, document.getElementById('nueva_recogida_peso').value, document.getElementById('nueva_recogida_origen').value, document.getElementById('nueva_recogida_horario1_desde1').value, document.getElementById('nueva_recogida_horario1_desde2').value, document.getElementById('nueva_recogida_horario1_hasta1').value, document.getElementById('nueva_recogida_horario1_hasta2').value, document.getElementById('nueva_recogida_horario2_desde1').value, document.getElementById('nueva_recogida_horario2_desde2').value, document.getElementById('nueva_recogida_horario2_hasta1').value, document.getElementById('nueva_recogida_horario2_hasta2').value, nuevaRecogidaDia, nuevaRecogidaMes, nuevaRecogidaAno, nuevaRecogidaPaisOrigen, nuevaRecogidaPais);">Confirmar</button>-->
        <button id="boton_confirmar_recogida" class="boton" style="float:right; margin-top: 30px; margin-right:1px;"
            onClick="guardaFechaHora(1);">Confirmar</button>
        <!--<button id="boton_confirmar_recogida_formulario" class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="grabar_nueva_recogida(2, document.getElementById('nueva_recogida_formulario_remitente').value, document.getElementById('nueva_recogida_formulario_cp_origen').value, document.getElementById('nueva_recogida_formulario_poblacion_origen').value, document.getElementById('nueva_recogida_formulario_direccion_origen').value, document.getElementById('nueva_recogida_formulario_telefono_origen').value, document.getElementById('nueva_recogida_formulario_email_origen').value, document.getElementById('nueva_recogida_formulario_contacto').value, document.getElementById('nueva_recogida_formulario_observaciones_recogida').value, document.getElementById('nueva_recogida_formulario_buscar_destinatario').value, document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, document.getElementById('nueva_recogida_formulario_direccion_destino').value, document.getElementById('nueva_recogida_formulario_telefono_destino').value, document.getElementById('nueva_recogida_formulario_movil_destino').value, document.getElementById('nueva_recogida_formulario_email_destino').value, document.getElementById('nueva_recogida_formulario_observaciones_envio').value, document.getElementById('nueva_recogida_formulario_servicio').value, nuevaRecogidaDepartamento, document.getElementById('nueva_recogida_formulario_referencia').value, document.getElementById('nueva_recogida_formulario_reembolso').value, document.getElementById('nueva_recogida_formulario_retorno').checked, document.getElementById('nueva_recogida_formulario_sabado').checked, document.getElementById('nueva_recogida_formulario_aviso_sms').checked, document.getElementById('nueva_recogida_formulario_aviso_email_destino').checked, document.getElementById('nueva_recogida_formulario_aviso_email_origen').checked, document.getElementById('nueva_recogida_formulario_albaran_cliente').checked, document.getElementById('nueva_recogida_formulario_vehiculo').value, document.getElementById('nueva_recogida_formulario_bultos').value, document.getElementById('nueva_recogida_formulario_peso').value, document.getElementById('nueva_recogida_origen').value, document.getElementById('nueva_recogida_horario1_desde1').value, document.getElementById('nueva_recogida_horario1_desde2').value, document.getElementById('nueva_recogida_horario1_hasta1').value, document.getElementById('nueva_recogida_horario1_hasta2').value, document.getElementById('nueva_recogida_horario2_desde1').value, document.getElementById('nueva_recogida_horario2_desde2').value, document.getElementById('nueva_recogida_horario2_hasta1').value, document.getElementById('nueva_recogida_horario2_hasta2').value, nuevaRecogidaDia, nuevaRecogidaMes, nuevaRecogidaAno, document.getElementById('nueva_recogida_formulario_pais_origen').value, document.getElementById('nueva_recogida_formulario_pais_destino').value);">Confirmar</button>-->
        <button id="boton_confirmar_recogida_formulario" class="boton"
            style="float:right; margin-top: 30px; margin-right:1px;" onClick="guardaFechaHora(2);">Confirmar</button>
    </div>

    <!-- PREVISUALIZAR RECOGIDA-->
    <div class="ventana" id="ventana_preview_recogida"
        style="width:750px; margin-left:-375px; margin-top:-390px; padding:15px; position: absolute;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Previsualización nueva recogida</div>
            <div class="ventana_close" onClick="$('#ventana_preview_recogida').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div id="datos_preview_recogida" style="float:left; width:100%"></div>
    </div>

    <!-- EDITAR ORIGEN -->
    <div class="ventana" id="ventana_editar_origen"
        style="width:495px; height:390px; margin-left:-250px; margin-top:-195px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo" id="titulo_ventana_nuevo_destino">Editar origen</div>
            <div class="ventana_close" onClick="$('#ventana_editar_origen').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <input class="input" type="text" name="editar_origen_pais" id="editar_origen_pais" placeholder="País"
            style="width:473px; float:left;" onKeyUp="
        if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_codigo').focus();
            seleccionar_pais_intro(this.value, 'listado_editar_origen_buscar_pais');
        } else {
            buscar_paises(this.value, 'listado_editar_origen_buscar_pais');
        }" />
        <div id="listado_editar_origen_buscar_pais" class="listado_busquedas"
            style="float:left; width: 493px; margin-top: 71px; max-height: 256px; overflow: auto;"></div>

        <input class="input" type="text" name="editar_origen_remitente" id="editar_origen_remitente"
            placeholder="Remitente" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('editar_origen_contacto').focus();
        }" />
        <input class="input" type="text" name="editar_origen_contacto" id="editar_origen_contacto"
            placeholder="Persona de contacto" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('editar_origen_cp').focus();
        }" />
        <input class="input_buscar" type="text" name="editar_origen_cp" id="editar_origen_cp"
            placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyUp="

        if (document.getElementById('editar_origen_pais').value == 'ESPAÑA' || document.getElementById('editar_origen_pais').value == 'PORTUGAL' || document.getElementById('editar_origen_pais').value == 'ANDORRA') {
            if (event.keyCode == 8) {
                document.getElementById('editar_origen_poblacion').value = '';
                buscar_poblacion_nueva_recogida(this.value, 'listado_buscar_codigo_postal_editar_origen');
            } else if (event.keyCode == 13) {
                seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_editar_origen');
            } else {
                buscar_poblacion_nueva_recogida(this.value, 'listado_buscar_codigo_postal_editar_origen');
            }
        } else {
            if (event.keyCode == 13) {
                document.getElementById('editar_origen_poblacion').focus();
            }
        }" onBlur="if (document.getElementById('editar_origen_cp').value == '') {
            document.getElementById('editar_origen_poblacion').value = '';
        }" />
        <input class="input" type="text" name="editar_origen_poblacion" id="editar_origen_poblacion"
            placeholder="Población" style="width:295px; float:left; margin-left:20px; margin-top:20px;"
            readonly="readonly" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('editar_origen_direccion').focus();
        }" />
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();"
            style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;"
            onClick="abrir_poblaciones('listado_buscar_codigo_postal_editar_origen')"><img src="img/listado.png"
                width="15" height="13" /></div>
        <div id="listado_buscar_codigo_postal_editar_origen" class="listado_busquedas"
            style="float:left; width: 467px; margin-top: 221px; overflow:auto; max-height:270px;"></div>
        <input class="input" type="text" name="editar_origen_direccion" id="editar_origen_direccion"
            placeholder="Dirección" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('editar_origen_telefono').focus();
        }" />
        <input class="input" type="text" name="editar_origen_telefono" id="editar_origen_telefono"
            placeholder="Teléfono" style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('editar_origen_email').focus();
        }" />
        <input class="input" type="text" name="editar_origen_email" id="editar_origen_email" placeholder="Email"
            style="width:320px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('boton_editar_origen').focus();
        }" />
        <button id="boton_editar_origen" class="boton"
            style="float:right; margin-top: 30px; margin-right:1px; margin-left:20px;"
            onClick="editar_origen(document.getElementById('editar_origen_remitente').value, document.getElementById('editar_origen_cp').value, document.getElementById('editar_origen_poblacion').value, document.getElementById('editar_origen_direccion').value, document.getElementById('editar_origen_telefono').value, document.getElementById('editar_origen_email').value, document.getElementById('editar_origen_contacto').value, document.getElementById('editar_origen_pais').value);">Aceptar</button>
        <button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="$('#ventana_editar_origen').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);">Cancelar</button>
    </div>



    <!-- EDITAR DESTINO -->
    <div class="ventana" id="ventana_editar_destino"
        style="width:495px; height:390px; margin-left:-250px; margin-top:-195px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo" id="titulo_ventana_nuevo_destino">Editar destino</div>
            <div class="ventana_close" onClick="$('#ventana_editar_destino').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <input class="input" type="text" name="editar_destino_pais" id="editar_destino_pais" placeholder="País"
            style="width:473px; float:left;" onKeyUp="
        if (event.keyCode == 13) {
            document.getElementById('nuevo_destino_codigo').focus();
            seleccionar_pais_intro(this.value, 'listado_editar_destino_buscar_pais');
        } else {
            buscar_paises(this.value, 'listado_editar_destino_buscar_pais');
        }" />
        <div id="listado_editar_destino_buscar_pais" class="listado_busquedas"
            style="float:left; width: 493px; margin-top: 71px; max-height: 256px; overflow: auto;"></div>

        <input class="input" type="text" name="editar_destino_destinatario" id="editar_destino_destinatario"
            placeholder="Destinatario" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('editar_destino_cp').focus();
        }" />
        <input class="input_buscar" type="text" name="editar_destino_cp" id="editar_destino_cp"
            placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyUp="

        if (document.getElementById('editar_destino_pais').value == 'ESPAÑA' || document.getElementById('editar_destino_pais').value == 'PORTUGAL' || document.getElementById('editar_destino_pais').value == 'ANDORRA') {
            if (event.keyCode == 8) {
                document.getElementById('editar_destino_poblacion').value = '';
                buscar_poblacion_nueva_recogida(this.value, 'listado_buscar_codigo_postal_editar_destino');
            } else if (event.keyCode == 13) {
                seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_editar_destino');
            } else {
                buscar_poblacion_nueva_recogida(this.value, 'listado_buscar_codigo_postal_editar_destino');
            }
        } else {
            if (event.keyCode == 13) {
                document.getElementById('editar_destino_poblacion').focus();
            }
        }" onBlur="if (document.getElementById('editar_destino_cp').value == '') {
            document.getElementById('editar_destino_poblacion').value = '';
        }" />
        <input class="input" type="text" name="editar_destino_poblacion" id="editar_destino_poblacion"
            placeholder="Población" style="width:295px; float:left; margin-left:20px; margin-top:20px;"
            readonly="readonly" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('editar_destino_direccion').focus();
        }" />
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();"
            style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;"
            onClick="abrir_poblaciones('listado_buscar_codigo_postal_editar_destino')"><img src="img/listado.png"
                width="15" height="13" /></div>
        <div id="listado_buscar_codigo_postal_editar_destino" class="listado_busquedas"
            style="float:left; width: 467px; margin-top: 171px; overflow:auto; max-height:270px;"></div>
        <input class="input" type="text" name="editar_destino_direccion" id="editar_destino_direccion"
            placeholder="Dirección" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('editar_destino_telefono').focus();
        }" />
        <input class="input" type="text" name="editar_destino_telefono" id="editar_destino_telefono"
            placeholder="Teléfono" style="width:215px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('editar_destino_movil').focus();
        }" />
        <input class="input" type="text" name="editar_destino_movil" id="editar_destino_movil" placeholder="Móvil"
            style="width:215px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('editar_destino_email').focus();
        }" />
        <input class="input" type="text" name="editar_destino_email" id="editar_destino_email" placeholder="Email"
            style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('boton_editar_destino').focus();
        }" />
        <button id="boton_editar_destino" class="boton"
            style="float:right; margin-top: 30px; margin-right:1px; margin-left:20px;"
            onClick="editar_destino(document.getElementById('editar_destino_destinatario').value, document.getElementById('editar_destino_cp').value, document.getElementById('editar_destino_poblacion').value, document.getElementById('editar_destino_direccion').value, document.getElementById('editar_destino_telefono').value, document.getElementById('editar_destino_movil').value, document.getElementById('editar_destino_email').value, document.getElementById('editar_destino_pais').value);">Aceptar</button>
        <button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="$('#ventana_editar_destino').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);">Cancelar</button>
    </div>


    <div class="contenido">
        <div class="titulo_menu">Recogidas</div>
        <div class="m" id="div_nueva_recogida" style="height:500px;">
            <div class="titulo">
                <div style="float:left">Nueva recogida</div>
                <!--                    <div style="float:right; margin-left:13px; display:none;">
                                            <div title="¿Cómo funciona?" style="float:left; cursor:pointer" onClick="$('#ayuda_nueva_recogida').fadeToggle(200);"><img id="ayuda_nueva_recogida_i" src="img/info.png" width="20" height="20" /></div>
                                            <div class="ayuda_videos" id="ayuda_nueva_recogida" style="display:none">
                                                <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                <div id="ayuda_nueva_recogida_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                    <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                    <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                </div>
                                            </div>
                                        </div>-->
                <div onMouseMove="mostrar_title('Modo guiado', event.pageY, event.pageX)" onMouseOut="ocultar_title();"
                    id="nueva_recogida_formulario_formulario_boton"
                    onClick="cambiar_formulario_nueva_recogida('nueva_recogida_formulario_formulario', 'nueva_recogida_formulario_click');"
                    style="float:right; cursor:pointer"><img src="img/formulario.png" width="20" height="20" /></div>
                <div onMouseMove="mostrar_title('Modo clásico', event.pageY, event.pageX)" onMouseOut="ocultar_title();"
                    id="nueva_recogida_formulario_click_boton"
                    onClick="cambiar_formulario_nueva_recogida('nueva_recogida_formulario_click', 'nueva_recogida_formulario_formulario');"
                    style="float:right; margin-top: -4px; cursor:pointer; display:none"><img src="img/click.png"
                        width="13" height="23" /></div>
            </div>
            <div class="subrayado_titulo"></div>
            <div id="nueva_recogida_formulario_click" style="float:left; width:754px; overflow:hidden;">
                <div id="nueva_recogida_pasos" style="float:left; width:1508px; margin-left:0px;">
                    <div style="float:left; width:754px;">
                        <div id="nueva_recogidas_pasos" style="float:left; width:730px; margin-bottom:18px;">
                            <div style="float:left; margin-left: 24px;">
                                <div id="nueva_recogida_paso_origen_bola" class="redonda" style="background:#00C0F3"
                                    onClick="nueva_recogida_scroll(0, true);"></div>
                                <div class="linea"></div>
                                <div id="nueva_recogida_paso_destino_bola" class="redonda"
                                    onClick="nueva_recogida_scroll(-496, true);"></div>
                                <div class="linea"></div>
                                <div id="nueva_recogida_paso_servicio_bola" class="redonda"
                                    onClick="nueva_recogida_scroll(-992, true);"></div>
                                <div class="linea"></div>
                                <div id="nueva_recogida_paso_dimensiones_bola" class="redonda"
                                    onClick="nueva_recogida_scroll(-1488, true);"></div>
                            </div>
                            <div style="float:left; margin-top:15px; width:754px;">
                                <div id="nueva_recogida_paso_origen_texto"
                                    style="float:left; text-align:center; width: 70px;">Origen</div>
                                <div id="nueva_recogida_paso_destino_texto"
                                    style="float:left; text-align:center; width: 70px;  margin-left: 65px;">Destino
                                </div>
                                <div id="nueva_recogida_paso_servicio_texto"
                                    style="float:left; text-align:center; width: 70px; margin-left:70px;">Servicio</div>
                                <div id="nueva_recogida_paso_dimensiones_texto"
                                    style="float:left; text-align:center; width: 100px; margin-left: 50px;">Contenido
                                </div>
                                <div id="visorFechaPrevistaEntregaWZR"
                                    style="float:left; text-align:center; width: 236px;background-color: #147491; margin-top: -37px; margin-left: 22px;height: 53px;color: white;display: none;">
                                    <div
                                        style="float: left; width: 100%; margin-top: -6px; margin-bottom: 3px;font-weight: 900;">
                                        <div style="width: 20%; margin-top: 10px;"><img src="img/calendar.png"
                                                style="height: 25px" /></div>
                                        <div id="textoVisorFechaPrevistaEntregaWZR" style="margin-top: -20px;">Fecha
                                            prevista de entrega</div>
                                    </div>
                                    <div id="divFechaPrevistaEntregaWZR" style="float: left; width: 100%;">-</div>
                                </div>
                            </div>
                        </div>
                        <div style="float:left; width:496px; overflow:hidden;">
                            <div id="nueva_recogida_paso" style="float:left; width:1984px; margin-left:0px;">

                                <div style="float:left; width:496px;">
                                    <div id="nueva_recogida_direcciones_externos"
                                        style="float:left; width:100%; height:257px; overflow:auto; display: none;">
                                    </div>

                                    <input class="input_buscar" type="text" name="nueva_recogida_buscar_remitente"
                                        id="nueva_recogida_buscar_remitente" placeholder="Remitente"
                                        style="width:445px; float:left;"
                                        onKeyUp="buscar_remitente_nueva_recogida(this.value, 'listado_buscar_remitente')" />
                                    <div id="listado_buscar_remitente" class="listado_busquedas"
                                        style="float:left; width: 440px; margin-top: 30px; max-height:350px; overflow:auto;">
                                    </div>
                                    <div id="boton_abrir_direcciones"
                                        onMouseMove="mostrar_title('Buscar dirección habitual', event.pageY, event.pageX)"
                                        onMouseOut="ocultar_title();"
                                        style="float:left; margin-top:10px; margin-left:10px; cursor:pointer;"
                                        onclick="abrir_direcciones_habituales('listado_buscar_remitente')"><img
                                            src="img/listado.png" width="15" height="13"></div>

                                    <div id="datos_remitente"
                                        style="float:left; margin-top:10px; width:100%; background:#f0f0f1"></div>
                                    <div id="nueva_recogida_avisos"
                                        style="background:#FFF; color:#FFF; float:left; width:100%; display:none"></div>
                                    <input class="input" type="text" name="nueva_recogida_observaciones_recogida"
                                        id="nueva_recogida_observaciones_recogida" placeholder="Observaciones recogida"
                                        style="width:472px; float:left; margin-top:10px; display:none" />
                                    <div id="boton_abrir_nuevo_remitente" style="float:left; cursor:pointer;"
                                        onClick="abrir_nuevo_direccion_destino('listado_buscar_remitente');">
                                        <div style="float:left; margin-top:13px;"><img src="img/nuevo_2.png" width="20"
                                                height="20" /></div>
                                        <div
                                            style="float:left; margin-top:14px; color:#1ac1f0; text-decoration:underline; margin-left:10px;">
                                            Nuevo remitente</div>
                                    </div>


                                    <div id="boton_anadir_mis_direcciones_externo"
                                        style="float: left; cursor: pointer; margin-top: 0px; margin-left:20px; display: none;"
                                        onclick="cambiar_introduccion_destino('externo');">
                                        <div
                                            style="float:left; margin-top:14px; color:#1ac1f0; text-decoration:underline;">
                                            Añadir una de mis direcciones</div>
                                    </div>

                                    <button id="boton_nueva_recogida_siguiente_origen" class="boton"
                                        style="float:right; margin-top: 299px; margin-right:1px;"
                                        onClick="nueva_recogida_scroll(-496, false)">Siguiente</button>
                                </div>

                                <div style="float:left; width:496px;">
                                    <div id="nueva_recogida_direcciones_origen"
                                        style="float:left; width:100%; height:257px; overflow:auto;"></div>
                                    <input class="input_buscar" type="text" name="nueva_recogida_buscar_destinatario"
                                        id="nueva_recogida_buscar_destinatario" placeholder="Destinatario"
                                        style="width:445px; float:left;"
                                        onKeyUp="buscar_remitente_nueva_recogida(this.value, 'listado_buscar_destinatario')" />
                                    <div id="listado_buscar_destinatario" class="listado_busquedas"
                                        style="float:left; width: 465px; max-height:350px; overflow:auto; display:none;">
                                    </div>
                                    <div id="boton_abrir_direcciones_habituales"
                                        onMouseMove="mostrar_title('Buscar dirección habitual', event.pageY, event.pageX)"
                                        onMouseOut="ocultar_title();"
                                        style="float:left; margin-top:10px; margin-left:10px; cursor:pointer; display:block;"
                                        onclick="abrir_direcciones_habituales('listado_buscar_destinatario')"><img
                                            src="img/listado.png" width="15" height="13"></div>

                                    <div id="datos_destinatario"
                                        style="float:left; margin-top:10px; width:100%; background:#f0f0f1; display:none;">
                                    </div>
                                    <input class="input" type="text" name="nueva_recogida_observaciones_envio"
                                        id="nueva_recogida_observaciones_envio" placeholder="Observaciones envio"
                                        style="width:472px; float:left; margin-top:5px;" />
                                    <div id="boton_nuevo_destinatario" style="float:left; display:block; width:35%">
                                        <div style="float:left; cursor:pointer;"
                                            onClick="abrir_nuevo_direccion_destino('listado_buscar_destinatario');">
                                            <div style="float:left; margin-top:13px;"><img src="img/nuevo_2.png"
                                                    width="20" height="20" /></div>
                                            <div
                                                style="float:left; margin-top:14px; color:#1ac1f0; text-decoration:underline; margin-left:10px;">
                                                Nuevo destinatario</div>
                                        </div>
                                    </div>
                                    <!--                                        <div id="boton_buscar_destinatario" style="float:left; cursor:pointer;" onClick="cambiar_introduccion_destino('destinatarios');">
                                                                                    <div style="float:left; margin-top:14px; color:#1ac1f0; text-decoration:underline;">Buscar destinatario</div>
                                                                                </div>     -->
                                    <div id="boton_anadir_mis_direcciones"
                                        style="float:left; cursor:pointer; display:none; margin-top:195px;"
                                        onClick="cambiar_introduccion_destino('origenes');">
                                        <div
                                            style="float:left; margin-top:14px; color:#1ac1f0; text-decoration:underline;">
                                            Añadir una de mis direcciones</div>
                                    </div>
                                    <button id="boton_nueva_recogida_siguiente_destino" class="boton"
                                        style="float:right; margin-top: 18px; margin-right:1px;"
                                        onClick="nueva_recogida_scroll(-992, false)">Siguiente</button>
                                    <button id="boton_nueva_recogida_atras_destino" class="boton"
                                        style="float:right; margin-top: 18px; margin-right:20px;"
                                        onClick="nueva_recogida_scroll(0, true)">Atrás</button>
                                </div>

                                <div style="float:left; width:496px;">
                                    <div id="nueva_recogida_servicios" style="float:left; width:238px;"></div>
                                    <input class="input_fecha" type="text" name="nueva_recogida_fecha_hora"
                                        id="nueva_recogida_fecha_hora" placeholder="Fecha/hora" readonly
                                        style="width:215px; float:left; margin-left:20px;"
                                        onclick="abrir_eleccion_horario('guiado');" />
                                    <div style="width: 100%; float: left;">
                                        <input class="input" type="text" name="nueva_recogida_referencia"
                                            id="nueva_recogida_referencia" placeholder="Referencia"
                                            style="width:calc(33% - 45px); float:left; margin-top: 20px;margin-right: 10px;" />
                                        <input class="input_buscar" type="text"
                                            name="nueva_recogida_departamento_nombre"
                                            id="nueva_recogida_departamento_nombre" placeholder="Departamento" <?php if ($_SESSION["idDepartamento"] != '') {
                                                ?> disabled="disabled" <?php } ?>
                                            style="width:calc(33% - 45px); float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                                                                                            document.getElementById('listado_buscar_departamento').style.display = 'none';
                                                                                        }" onKeyUp="if (event.keyCode == 13) {

                                                                                            intro_departamento('listado_buscar_departamento');

                                                                                            document.getElementById('nueva_recogida_referencia').focus();
                                                                                            } else if (event.keyCode == 8) {
                                                                                            nuevaRecogidaDepartamento = '';
                                                                                            buscar_departamento(this.value, 'listado_buscar_departamento');
                                                                                        } else {
                                                                                            buscar_departamento(this.value, 'listado_buscar_departamento')
                                                                                        }" onBlur="if (nuevaRecogidaDepartamento == '') {
                                                                                            document.getElementById('nueva_recogida_departamento_nombre').value = '';
                                                                                        }" />
                                        <div onMouseMove="mostrar_title('Departamentos', event.pageY, event.pageX)"
                                            onMouseOut="ocultar_title();"
                                            style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;margin-right: 10px;"
                                            onClick="if (departamentoLigado == '') {
                                                                                            abrir_departamentos('listado_buscar_departamento');
                                                                                        }"><img src="img/listado.png"
                                                width="15" height="13" /></div>
                                        <div id="listado_buscar_departamento" class="listado_busquedas"
                                            style="float:left; width: 211px; margin-top: 50px; max-height: 298px; overflow: auto;margin-left: 150px;">
                                        </div>


                                        <?php
                                        if ($_SESSION["idCliente"] == '50015' || $_SESSION['demo'] == "true" || $_SESSION['demo'] == true || $_SESSION["idCliente"] == '9000' || $_SESSION["idCliente"] == '50077') {
                                            ?>
                                            <input class="input_buscar" type="text"
                                                name="nueva_recogida_centro_coste_nombre"
                                                id="nueva_recogida_centro_coste_nombre" placeholder="Centro de coste"
                                                style="width:calc(33% - 45px); float:left; margin-top:20px;" />
                                            <div onMouseMove="mostrar_title('Centros de coste', event.pageY, event.pageX)"
                                                onMouseOut="ocultar_title();"
                                                style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;"
                                                onClick="abrir_centros_coste('listado_buscar_departamento');">
                                                <img src="img/listado.png" width="15" height="13" />
                                            </div>

                                            <div id="listado_buscar_centro_coste" class="listado_busquedas"
                                                style="float:left; width: 211px; margin-top: 50px; max-height: 298px; overflow: auto;margin-left: 258px;font-size:10px;">
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>


                                    <div id="nueva_recogida_servicios_complemetarios_internacional"
                                        style="float:left; width:100%; height:179px; display:none;">&nbsp;</div>
                                    <div id="nueva_recogida_servicios_complemetarios" style="float:left; width:100%;">
                                        <div
                                            style="float:left; width:100%; margin-top:73px; font-family:'negrita', 'negritaIE'">
                                            Servicios complementarios (opcional)</div>

                                        <div style="float:left; width:150px; margin-top:14px;">
                                            <div style="float:left; width:100%">Reembolso (€)</div>
                                            <div style="float:left; margin-top:10px;" lang="en-US">
                                                <input class="input solo_numeros_decimales" type="number"
                                                    name="nueva_recogida_reembolso" id="nueva_recogida_reembolso"
                                                    min="0" value="0" step="any" style="width:80px;"
                                                    onChange="canalizacion(nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, 'listado_buscar_remitente');
                                                                                                canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');" />
                                            </div>
                                        </div>

                                        <div style="float:left; width:150px; margin-top:20px;">
                                            <div style="float:left; width: 100%; margin-bottom:20px;"><input
                                                    type="checkbox" name="nueva_recogida_retorno"
                                                    id="nueva_recogida_retorno"
                                                    onChange="canalizacion(nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, 'listado_buscar_remitente');
                                                                                            canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');" /><label
                                                    class="label" style="width:75px;"
                                                    for="nueva_recogida_retorno">Retorno</label></div>

                                            <div style="float:left; width: 100%; margin-bottom:20px;"><input
                                                    style="display:none" type="checkbox" name="nueva_recogida_sabado"
                                                    id="nueva_recogida_sabado"
                                                    onChange="canalizacion(nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, 'listado_buscar_remitente');
                                                                                            canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');" /><label
                                                    class="label" style="width:55px;display: none;"
                                                    for="nueva_recogida_sabado">Sábado</label></div>

                                            <div style="float:left; width: 100%;"><input type="checkbox"
                                                    name="nueva_recogida_albaran_cliente"
                                                    id="nueva_recogida_albaran_cliente"
                                                    onChange="canalizacion(nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, 'listado_buscar_remitente');
                                                                                            canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');" /><label
                                                    class="label" style="width:95px;"
                                                    for="nueva_recogida_albaran_cliente">Albarán cliente</label></div>
                                        </div>

                                        <div style="float:left; width:150px; margin-top:20px;">
                                            <div style="float:left; width: 100%; margin-bottom:20px;"><input
                                                    type="checkbox" name="nueva_recogida_aviso_sms"
                                                    id="nueva_recogida_aviso_sms" /><label class="label"
                                                    style="width:100px;" for="nueva_recogida_aviso_sms">SMS en
                                                    destino</label></div>

                                            <div style="float:left; width: 100%; margin-bottom:20px;"><input
                                                    type="checkbox" name="nueva_recogida_aviso_email_destino"
                                                    id="nueva_recogida_aviso_email_destino" /><label class="label"
                                                    style="width:105px;" for="nueva_recogida_aviso_email_destino">Email
                                                    en destino</label></div>

                                            <div style="float:left; width: 100%;"><input type="checkbox"
                                                    name="nueva_recogida_aviso_email_origen"
                                                    id="nueva_recogida_aviso_email_origen" /><label class="label"
                                                    style="width:105px;" for="nueva_recogida_aviso_email_origen">Email
                                                    en origen</label></div>
                                        </div>
                                    </div>
                                    <div id="nueva_recogida_servicios_complemetariosPallet"
                                        style="float:left; width:100%; height: 179px; display: none;">
                                        <div
                                            style="float:left; width:100%; margin-top:73px; font-family:'negrita', 'negritaIE'">
                                            Servicios complementarios (opcional)</div>

                                        <div style="float:left; width:150px; margin-top:20px;margin-right: 25px;">
                                            <div style="float:left; width: 100%;"><input type="checkbox"
                                                    name="nueva_recogida_trampilla"
                                                    id="nueva_recogida_trampilla" /><label class="label"
                                                    style="width:150px;" for="nueva_recogida_trampilla">Trampilla
                                                    elevadora</label></div>
                                        </div>

                                        <div style="float:left; width:150px; margin-top:20px;">
                                            <div style="float:left; width: 100%;"><input type="checkbox"
                                                    name="nueva_recogida_despaletizar"
                                                    id="nueva_recogida_despaletizar" /><label class="label"
                                                    style="width:150px;" for="nueva_recogida_despaletizar">Entrega
                                                    despaletizada</label></div>
                                        </div>
                                    </div>

                                    <button id="botonIdSiguienteRecogida" class="boton"
                                        style="float:right; margin-top: 81px; margin-right:1px;"
                                        onClick="nueva_recogida_scroll(-1488, false);
                                                                                    dibujar_resumen_bultos(1, 'nueva_recogida_bultos_palet');">Siguiente</button>
                                    <button id="botonIdAnteriorRecogida" class="boton"
                                        style="float:right; margin-top: 81px; margin-right:20px;"
                                        onClick="nueva_recogida_scroll(-496, true);">Atrás</button>
                                </div>

                                <div style="float:left; width:496px;">
                                    <div id="infoBultosRecogidaNoPalet">
                                        <div style="float:left; margin-top: 7px;">Num. bultos</div>
                                        <input class="input solo_numeros" type="number" name="nueva_recogida_bultos"
                                            id="nueva_recogida_bultos" min="1"
                                            style="width:60px; float:left; margin-left:10px;" value="1"
                                            onChange="editar_resumen_peso_bultos();" />
                                        <div style="float:left; margin-top: 7px; margin-left:20px;">Peso aprox.</div>
                                        <div style=" float:left; margin-left:10px;" lang="en-US">
                                            <input class="input solo_numeros_decimales" type="number"
                                                name="nueva_recogida_peso" id="nueva_recogida_peso" min="1"
                                                style="width:60px;" value="1" step="any"
                                                onChange="canalizacion(nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, 'listado_buscar_remitente');
                                                                                            canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');
                                                                                            editar_resumen_peso_bultos();" />
                                        </div>

                                        <select class="select" name="nueva_recogida_vehiculo"
                                            id="nueva_recogida_vehiculo"
                                            style="float:left; width:122px; margin-left:20px;">
                                            <option style="background:#1ac1f0; color:#FFF" value="4">Camión</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="3">Fur. Grande
                                            </option>
                                            <option selected="selected" style="background:#1ac1f0; color:#FFF"
                                                value="2">Furgoneta</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="1">Moto</option>
                                            <!--<option style="background:#1ac1f0; color:#FFF" value="3">Palet</option>-->
                                        </select>
                                        <div
                                            style="float:left; width:100%;  font-family:'negrita', 'negritaIE'; margin-top:20px;">
                                            Info. complementaria</div>
                                        <input class="input_nuevo" type="text" name="nueva_recogida_etiquetas"
                                            id="nueva_recogida_etiquetas" placeholder="Tags" autocomplete="nope"
                                            style="width:472px; float:left; margin-top:20px"
                                            onKeyUp="buscar_etiqueta(this.value, 'listado_nueva_recogida_etiquetas')">
                                        <div id="listado_nueva_recogida_etiquetas" class="listado_busquedas"
                                            style="float:left; width: 492px; margin-top: 116px; max-height: 160px; overflow: auto;">
                                        </div>
                                        <div id="nueva_recogida_listado_etiquetas"
                                            style="float:left; width:100%; height:44px; overflow:auto; margin-top:20px;">
                                        </div>

                                        <div id="seleccionar_fichero_nueva_recogida"
                                            style="width:491px; height: 105px; padding-top:10px; border: 2px dashed #c8c9cb; margin-top:20px; float:left; cursor:pointer;"
                                            onClick="$('#file_nueva_recogida').click();">
                                            <div style="float:left; width:100%; text-align:center"><img
                                                    src="img/nuevo_fichero.png" width="62" height="76" /></div>
                                            <div
                                                style="float:left; width:100%; text-align:center; margin-bottom:20px; font-size: 12px; margin-top:10px;">
                                                Adjuntar documentación a la recogida (opcional)</div>
                                        </div>
                                        <div id="fichero_seleccionado_nueva_recogida"
                                            style="width:491px; height: 48px; padding-top:10px; background:#F0F0F1; margin-top:82px; float:left; display:none">
                                        </div>

                                    </div>

                                    <div id="infoBultosRecogidaSiPalet" style="display: none;float:left">
                                        <div id="numeroDePaletsRecogidaWizard" style="float:left; margin-top: 7px;">
                                            Número de palets</div>
                                        <input class="input solo_numeros" type="number"
                                            name="nueva_recogida_bultos_palet" id="nueva_recogida_bultos_palet" min="1"
                                            style="width:60px; float:left; margin-left:20px;" value="1"
                                            onClick="dibujar_resumen_bultos(this.value, 'nueva_recogida_bultos_palet');
                                                                                        actualizaNumeroPalets(this.value);" onKeyUp="if (event.keyCode == 13) {
                                                                                         dibujar_resumen_bultos(this.value, 'nueva_recogida_bultos_palet');
                                                                                         actualizaNumeroPalets(this.value);
                                                                                         focoPalet(1);
                                                                                     }" onblur="actualizaNumeroPalets(this.value);
                                                                                     focoPalet(1);"
                                            onChange="dibujar_resumen_bultos(this.value, 'nueva_recogida_bultos_palet');" />
                                        <!--<div id="pesoTotalPaletsRecogidaWizard" style="float:left; margin-top: 7px;margin-left: 20px;margin-right: 20px;">Peso total</div>-->
                                        <!--<input type="number" disabled="true" id="nueva_recogida_peso_total" class="input solo_numeros" placeholder="Peso" value="100" style="width: 141px;"/>-->
                                        <div
                                            style="float:left; width:100%;  font-family:'negrita', 'negritaIE'; margin-top:20px;">
                                            Info. complementaria</div>
                                        <input class="input_nuevo" type="text" name="nueva_recogida_etiquetas_2"
                                            id="nueva_recogida_etiquetas_2" placeholder="Tags" autocomplete="nope"
                                            style="width:472px; float:left; margin-top:20px"
                                            onKeyUp="buscar_etiqueta(this.value, 'listado_nueva_recogida_etiquetas_2')">
                                        <div id="listado_nueva_recogida_etiquetas_2" class="listado_busquedas"
                                            style="float:left; width: 492px; margin-top: 116px; max-height: 160px; overflow: auto;">
                                        </div>
                                        <div id="nueva_recogida_listado_etiquetas_2"
                                            style="float:left; width:100%; height:44px; overflow:auto; margin-top:20px;">
                                        </div>
                                        <div id="numeroDePaletsWizardMasInfoRecogida"
                                            style="float:left; margin-top: 15px;font-weight: 900;width: 100%;margin-bottom: 10px;">
                                            Más info</div>
                                        <div id="detalleNumeroDePaletsWizardRecogida"
                                            style="width: 100%; float: left; height: 98px;overflow-y: auto;">
                                            <!--//el peso del primer palet-->
                                            <div style="float:left; margin-top: 7px;">Peso (Kg)</div>
                                            <input class="input solo_numeros" type="number"
                                                name="nueva_recogida_bultos_palets_peso_0"
                                                id="nueva_recogida_bultos_palets_peso_0" numero="1" min="1"
                                                style="width:50px; float:left; margin-left:20px;" value="100" step="1"
                                                onKeyUp="if (event.keyCode == 13) {
                                                                                         focoSiguienteAlto(1);
                                                                                     }"
                                                onchange="cambiaCuadroInfoPeso(0)" />
                                            <!--//el alto del primer palet-->
                                            <div style="float:left; margin-top: 7px; margin-left: 20px;">Alto (Cm)</div>
                                            <input class="input solo_numeros" type="number"
                                                name="nueva_recogida_bultos_palets_alto_0"
                                                id="nueva_recogida_bultos_palets_alto_0" numero="1" min="1"
                                                style="width:50px; float:left; margin-left:20px;" value="80" onKeyUp="if (event.keyCode == 13) {
                                                                                         focoSiguientePalet(1);
                                                                                     }"
                                                onchange="cambiaCuadroInfoAlto(0)" />
                                            <!--//la zona que muestra las medidas y la info del palet-->
                                            <div id="divInfopaletRec_0"
                                                style="width: 135px; background-color: #f0f0f1; float: left; margin-left: 10px;padding-right:5px; padding-left: 5px;">
                                                <div id="divInfoPaletTituloRec_0" style="font-weight: 900">Mini quarter
                                                    palet</div>
                                                <div id="divInfoPaletMedidasRec_0" style="font-size: 10px;">120x100x80
                                                    Hasta 150Kg</div>
                                            </div>
                                        </div>
                                    </div>

                                    <button id="boton_nueva_recogida_siguiente_contenido" class="boton"
                                        style="float:right; margin-top: 21px; margin-right:1px;" onClick="nueva_recogida_scroll_resumen(-754);
                                                                            setTimeout(function () {
                                                                                $('#nueva_recogida_grabar').focus();
                                                                            }, 500);">Siguiente</button>
                                    <button id="boton_nueva_recogida_anterior_contenido" class="boton"
                                        style="float:right; margin-top: 21px; margin-right:20px;"
                                        onClick="nueva_recogida_scroll(-992, true);">Atrás</button>
                                </div>

                            </div>
                        </div>
                        <div
                            style="float:left; margin-left:20px; background:#f0f0f1; width:238px; height:380px; font-size:12px; color:#4f5053;">
                            <div style="float:left; margin-left:12px; margin-top:18px; width:214px;">
                                <div style="float:left;"><img src="img/resumen_origen.png" width="20" height="16" />
                                </div>
                                <div id="nueva_recogidas_resumen_origen"
                                    style="float:left; margin-left:10px; color:#4f5053; width:180px;">..</div>
                            </div>
                            <div style="float:left; margin-left:12px; margin-top:18px; width:214px;">
                                <div style="float:left;"><img src="img/resumen_destino.png" width="19" height="15" />
                                </div>
                                <div id="nueva_recogidas_resumen_destino"
                                    style="float:left; margin-left:11px; color:#4f5053; width:180px;">..</div>
                            </div>
                            <div style="float:left; margin-left:12px; margin-top:18px; width:214px;">
                                <div style="float:left"><img src="img/resumen_servicio.png" width="19" height="15" />
                                </div>
                                <div id="nueva_recogidas_resumen_servicio"
                                    style="float:left; margin-left:11px; color:#4f5053;">..</div>
                            </div>
                            <div style="float:left; margin-left:12px; margin-top:18px; width:214px;">
                                <div style="float:left;"><img src="img/resumen_peso.png" width="16" height="19" /></div>
                                <div id="nueva_recogidas_resumen_peso"
                                    style="float:left; margin-left:14px; color:#4f5053;">..</div>
                            </div>
                            <div id="nueva_recogida_resumen_mas_info"
                                style="float:left; margin-left:40px; margin-top:18px; width:190px; color:#1ac1f0; font-size:14px; text-decoration:underline; cursor:pointer; display:none">
                                <div style="float:left; cursor:pointer" onClick="abrir_preview_recogida()">+ info</div>
                            </div>
                        </div>
                    </div>
                    <div style="float:left; width:754px;">
                        <div style="float:left; width: 100%; font-family:'negrita', 'negritaIE'">Resumen</div>
                        <div style="float:left; width:367px;">
                            <div id="mapa_origen"
                                style="float:left; width: 367px; height:190px; background:#fff; margin-top:17px;">&nbsp;
                            </div>
                            <div id="mapa_origen_posicion_orientativa"
                                style="float:left; width:367px; background:#ffc900; color:#FFF; display:none;">
                                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png"
                                        width="20" height="20" /></div>
                                <div
                                    style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">
                                    La posicion mostrada es orientativa</div>
                            </div>
                            <div style="float:left; width: 367px; height:70px; background:#f0f0f1;">
                                <div style="float:left; margin-top:17px; margin-left:12px;"><img
                                        src="img/resumen_origen.png" width="20" height="16" /></div>
                                <div id="nueva_recogidas_resumen_origen_resumen"
                                    style="float:left; margin-left:10px; color:#4f5053; width: 310px; margin-top: 17px;">
                                </div>
                            </div>
                        </div>
                        <div style="float:left; width:367px; margin-left:20px;">
                            <div id="mapa_destino"
                                style="float:left; width: 367px; height:190px; background:#fff; margin-top:17px;">&nbsp;
                            </div>
                            <div id="mapa_destino_posicion_orientativa"
                                style="float:left; width:367px; background:#ffc900; color:#FFF; display:none;">
                                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png"
                                        width="20" height="20" /></div>
                                <div
                                    style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">
                                    La posicion mostrada es orientativa</div>
                            </div>
                            <div style="float:left; width: 367px; height:70px; background:#f0f0f1;">
                                <div style="float:left; margin-top:17px; margin-left:12px;"><img
                                        src="img/resumen_destino.png" width="19" height="15" /></div>
                                <div id="nueva_recogidas_resumen_destino_resumen"
                                    style="float:left; margin-left:11px; color:#4f5053; width: 310px; margin-top: 17px;">
                                </div>
                            </div>
                        </div>

                        <div style="float:left; width: 100%; height:70px; background:#f0f0f1; margin-top:20px;">
                            <div style="float:left; margin-top:17px; margin-left:12px;"><img src="img/resumen_peso.png"
                                    width="16" height="19" /></div>
                            <div id="nueva_recogidas_resumen_peso_resumen"
                                style="float:left; margin-left:14px; color:#4f5053; margin-top: 17px; width:345px;">
                            </div>
                            <div style="float:left; margin-top:17px;"><img src="img/resumen_servicio.png" width="19"
                                    height="15" /></div>
                            <div id="nueva_recogidas_resumen_servicio_resumen"
                                style="float:left; margin-left:11px; color:#4f5053; margin-top: 17px;"></div>
                            <div id="nueva_recogida_resumen_mas_info"
                                style="float:left; margin-left:387px; margin-top:5px; color:#1ac1f0; text-decoration:underline; cursor:pointer;">
                                <div style="float:left; cursor:pointer" onClick="abrir_preview_recogida()">+ info</div>
                            </div>
                        </div>
                        <button id="nueva_recogida_grabar" class="boton"
                            style="float:right; margin-top: 30px; margin-right:1px;"
                            onClick="grabar_nueva_recogida(1, nuevaRecogidaRemitente, nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, nuevaRecogidaDireccionOrigen, nuevaRecogidaTelefonoOrigen, nuevaRecogidaEmailOrigen, nuevaRecogidaContacto, document.getElementById('nueva_recogida_observaciones_recogida').value, nuevaRecogidaDestinatario, nuevaRecogidaCp, nuevaRecogidaPoblacion, nuevaRecogidaDireccion, nuevaRecogidaTelefono, nuevaRecogidaMovil, nuevaRecogidaEmail, document.getElementById('nueva_recogida_observaciones_envio').value, document.getElementById('nueva_recogida_servicio').value, nuevaRecogidaDepartamento, document.getElementById('nueva_recogida_referencia').value, document.getElementById('nueva_recogida_reembolso').value, document.getElementById('nueva_recogida_retorno').checked, document.getElementById('nueva_recogida_sabado').checked, document.getElementById('nueva_recogida_aviso_sms').checked, document.getElementById('nueva_recogida_aviso_email_destino').checked, document.getElementById('nueva_recogida_aviso_email_origen').checked, document.getElementById('nueva_recogida_albaran_cliente').checked, document.getElementById('nueva_recogida_vehiculo').value, document.getElementById('nueva_recogida_bultos').value, document.getElementById('nueva_recogida_peso').value, document.getElementById('nueva_recogida_origen').value, document.getElementById('nueva_recogida_horario1_desde1').value, document.getElementById('nueva_recogida_horario1_desde2').value, document.getElementById('nueva_recogida_horario1_hasta1').value, document.getElementById('nueva_recogida_horario1_hasta2').value, document.getElementById('nueva_recogida_horario2_desde1').value, document.getElementById('nueva_recogida_horario2_desde2').value, document.getElementById('nueva_recogida_horario2_hasta1').value, document.getElementById('nueva_recogida_horario2_hasta2').value, nuevaRecogidaDia, nuevaRecogidaMes, nuevaRecogidaAno, nuevaRecogidaPaisOrigen, nuevaRecogidaPais);">Finalizar</button>
                        <button id="nueva_recogida_atras" class="boton"
                            style="float:right; margin-top: 30px; margin-right:20px;"
                            onClick="nueva_recogida_scroll_resumen(0);">Atrás</button>
                        <div id="nueva_recogida_mensaje_grabado"
                            style="float:left; width: 754px; background:#b4d143; position:absolute; margin-top:408px; color:#FFF; display:none">
                            <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png"
                                    width="20" height="20" /></div>
                            <div
                                style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">
                                Recogida grabada con éxito</div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="nueva_recogida_formulario_formulario" style="float:left; width:754px; display:none;">
                <div id="nueva_recogida_formulario_servicios" style="float:left; width:238px;"></div>

                <input class="input" type="text" name="nueva_recogida_formulario_fecha_hora"
                    id="nueva_recogida_formulario_fecha_hora" placeholder="Fecha/hora" readonly
                    style="width:216px; float:left; margin-left:20px;"
                    onclick="abrir_eleccion_horario('formulario');" />
                <div style="width: 100%; float: left;">
                    <input class="input" type="text" name="nueva_recogida_formulario_referencia"
                        id="nueva_recogida_formulario_referencia" placeholder="Referencia"
                        style="width:216px; float:left; margin-right:20px;margin-top: 20px;" />

                    <input class="input_buscar" type="text" name="nueva_recogida_formulario_departamento_nombre"
                        id="nueva_recogida_formulario_departamento_nombre" placeholder="Departamento" <?php if ($_SESSION["idDepartamento"] != '') {
                            ?> disabled="disabled" <?php } ?>
                        style="width:191px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                                                                    document.getElementById('listado_formulario_buscar_departamento').style.display = 'none';
                                                                }" onKeyUp="if (event.keyCode == 13) {

                                                                    intro_departamento('listado_formulario_buscar_departamento');

                                                                    document.getElementById('nueva_recogida_formulario_referencia').focus();
                                                                    } else if (event.keyCode == 8) {
                                                                    nuevaRecogidaDepartamento = '';
                                                                    buscar_departamento(this.value, 'listado_formulario_buscar_departamento');
                                                                } else {
                                                                    buscar_departamento(this.value, 'listado_formulario_buscar_departamento')
                                                                }" onBlur="if (nuevaRecogidaDepartamento == '') {
                                                                    document.getElementById('nueva_recogida_formulario_departamento_nombre').value = '';
                                                                }" />
                    <div onMouseMove="mostrar_title('Departamentos', event.pageY, event.pageX)"
                        onMouseOut="ocultar_title();"
                        style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;margin-right: 20px;"
                        onClick="if (departamentoLigado == '') {
                                                                    abrir_departamentos('listado_formulario_buscar_departamento');
                                                                }"><img src="img/listado.png" width="15" height="13" />
                    </div>


                    <div id="listado_formulario_buscar_departamento" class="listado_busquedas"
                        style="float:left; width: 235px; margin-top: 50px; max-height: 366px; overflow: auto;margin-left: 258px;">
                    </div>
                    <?php
                    if ($_SESSION["idCliente"] == '50015' || $_SESSION['demo'] == "true" || $_SESSION['demo'] == true || $_SESSION["idCliente"] == '9000' || $_SESSION["idCliente"] == '50077') {
                        ?>
                        <input class="input_buscar" type="text" name="nueva_recogida_formulario_centro_coste_nombre"
                            id="nueva_recogida_formulario_centro_coste_nombre" placeholder="Centro de coste" <?php if ($_SESSION["idDepartamento"] != '') {
                                ?> disabled="disabled" <?php } ?>
                            style="width:191px; float:left; margin-top:20px;" />
                        <div onMouseMove="mostrar_title('Centros de coste', event.pageY, event.pageX)"
                            onMouseOut="ocultar_title();"
                            style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;" onClick="if (departamentoLigado == '') {
                                                                        abrir_centros_coste('listado_formulario_buscar_centros_coste');
                                                                    }"><img src="img/listado.png" width="15"
                                height="13" /></div>

                        <div id="listado_formulario_buscar_centro_coste" class="listado_busquedas"
                            style="float:left; width: 211px; margin-top: 50px; max-height: 366px; overflow: auto;margin-left: 258px;font-size: 10px;">
                        </div>
                        <?php
                    }
                    ?>
                </div>




                <div style="float:left; width:80%; margin-top:20px; margin-bottom:20px;">
                    <div id="boton_nueva_recogida_formulario_origen_si"
                        style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">
                        Origen</div>
                    <div id="boton_nueva_recogida_formulario_origen_no" onClick="nueva_recogida_formulario_scroll(0);"
                        style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Origen
                    </div>
                    <div id="boton_nueva_recogida_formulario_destino_si"
                        style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; margin-left:30px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">
                        Destino</div>
                    <div id="boton_nueva_recogida_formulario_destino_no"
                        onClick="nueva_recogida_formulario_scroll(-754);"
                        style="float:left; font-family:'negrita', 'negritaIE'; margin-left:30px; cursor:pointer; padding:13px;  display:none">
                        Destino</div>
                    <div id="boton_nueva_recogida_formulario_otros_si"
                        style="float:left; margin-left:25px; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;  display:none">
                        <div style="float:left; font-family:'negrita', 'negritaIE';">Otros datos</div>
                        <div style="float:left; font-size:12px; margin-left:3px;">(opcionales)</div>
                    </div>
                    <div id="boton_nueva_recogida_formulario_otros_no"
                        onClick="nueva_recogida_formulario_scroll(-1508);"
                        style="float:left; margin-left:25px; cursor:pointer; padding:13px;">
                        <div style="float:left; font-family:'negrita', 'negritaIE';">Otros datos</div>
                        <div style="float:left; font-size:12px; margin-left:3px;">(opcionales)</div>
                    </div>
                    <div id="boton_nueva_recogida_formulario_tags_si"
                        style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; margin-left:30px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">
                        Tags</div>
                    <div id="boton_nueva_recogida_formulario_tags_no" onClick="nueva_recogida_formulario_scroll(-2262);"
                        style="float:left; font-family:'negrita', 'negritaIE'; margin-left:30px; cursor:pointer; padding:13px; ">
                        Tags</div>
                </div>
                <!--                    <div id="visorFechaPrevistaEntregaCLR" style="float: left; width: 20%;background-color: silver; text-align: center;margin-top: 20px">
                                            <div style="float: left; width: 100%; margin-top: 3px; margin-bottom: 3px;">Fecha prevista entrega</div>
                                            <div id="divFechaPrevistaEntregaCLR" style="float: left; width: 100%;">-</div>
                                        </div>-->

                <div style="float:left; width:754px; overflow:hidden;">
                    <div id="nueva_recogida_formulario_paso" style="float:left; width:3016px; margin-left: -754px;">
                        <div style="float:left; width:754px;">
                            <input class="input" type="text" name="nueva_recogida_formulario_pais_origen"
                                id="nueva_recogida_formulario_pais_origen" placeholder="País origen"
                                style="width:731px; float:left;" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_remitente').focus();
                                                        seleccionar_pais_intro(this.value, 'listado_formulario_buscar_pais_origen')
                                                    } else {
                                                        buscar_paises(this.value, 'listado_formulario_buscar_pais_origen')
                                                    }" />
                            <div id="listado_formulario_buscar_pais_origen" class="listado_busquedas"
                                style="float:left; width: 751px; margin-top: 30px; max-height: 256px; overflow: auto;">
                            </div>
                            <input class="input_buscar" type="text" name="nueva_recogida_formulario_remitente"
                                id="nueva_recogida_formulario_remitente" placeholder="Remitente"
                                style="width:408px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                                                        document.getElementById('listado_formulario_buscar_origen').style.display = 'none';
                                                    }" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_cp_origen').focus();
                                                        buscar_remitente_nueva_recogida('', 'listado_formulario_buscar_origen')
                                                    } else {
                                                        buscar_remitente_nueva_recogida(this.value, 'listado_formulario_buscar_origen')
                                                    }" />
                            <div id="listado_formulario_buscar_origen" class="listado_busquedas"
                                style="float:left; width: 452px; margin-top: 80px; max-height: 256px; overflow: auto;">
                            </div>

                            <div id="boton_buscar_direccion_habitual_formulario"
                                onMouseMove="mostrar_title('Buscar dirección habitual', event.pageY, event.pageX)"
                                onMouseOut="ocultar_title();"
                                style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;"
                                onclick="abrir_direcciones_habituales('listado_formulario_buscar_origen')"><img
                                    src="img/listado.png" width="15" height="13"></div>

                            <input class="input" type="text" name="nueva_recogida_formulario_contacto"
                                id="nueva_recogida_formulario_contacto" placeholder="Persona contacto"
                                style="width:256px; float:left; margin-left:20px; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_cp_origen').focus();
                                                    }" />
                            <input class="input_buscar" type="text" name="nueva_recogida_formulario_cp_origen"
                                id="nueva_recogida_formulario_cp_origen" placeholder="Código Postal"
                                style="width:110px; float:left; margin-top:20px;" onKeyUp="

                                                    if (document.getElementById('nueva_recogida_formulario_pais_origen').value == 'ESPAÑA' || document.getElementById('nueva_recogida_formulario_pais_origen').value == 'PORTUGAL' || document.getElementById('nueva_recogida_formulario_pais_origen').value == 'ANDORRA') {
                                                        if (event.keyCode == 8) {
                                                            document.getElementById('nueva_recogida_formulario_poblacion_origen').value = '';
                                                            buscar_poblacion_nueva_recogida(this.value, 'listado_formulario_buscar_codigo_postal_origen');
                                                        } else if (event.keyCode == 13) {
                                                            seleccionar_poblacion_intro(this.value, 'listado_formulario_buscar_codigo_postal_origen')
                                                        } else {
                                                            buscar_poblacion_nueva_recogida(this.value, 'listado_formulario_buscar_codigo_postal_origen')
                                                        }
                                                    } else {
                                                        if (event.keyCode == 13) {
                                                            document.getElementById('nueva_recogida_formulario_poblacion_origen').focus();
                                                        }
                                                    }" onBlur="if (document.getElementById('nueva_recogida_formulario_cp_origen').value == '') {
                                                        document.getElementById('nueva_recogida_formulario_poblacion_origen').value = '';
                                                    }" />
                            <input class="input" type="text" name="nueva_recogida_formulario_poblacion_origen"
                                id="nueva_recogida_formulario_poblacion_origen" placeholder="Población"
                                style="width:255px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly"
                                onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_direccion_origen').focus();
                                                    }" />
                            <div id="boton_buscar_poblacion_formulario"
                                onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)"
                                onMouseOut="ocultar_title();"
                                style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;"
                                onClick="abrir_poblaciones('listado_formulario_buscar_codigo_postal_origen')"><img
                                    src="img/listado.png" width="15" height="13" /></div>
                            <div id="listado_formulario_buscar_codigo_postal_origen" class="listado_busquedas"
                                style="float:left; width: 427px; margin-top: 130px; max-height: 204px; overflow: auto;">
                            </div>
                            <input class="input" type="text" name="nueva_recogida_formulario_direccion_origen"
                                id="nueva_recogida_formulario_direccion_origen" placeholder="Dirección"
                                style="width:256px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_telefono_origen').focus();
                                                    }" />
                            <input class="input" type="text" name="nueva_recogida_formulario_telefono_origen"
                                id="nueva_recogida_formulario_telefono_origen" placeholder="Teléfono"
                                style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_email_origen').focus();
                                                    }" />
                            <input class="input" type="text" name="nueva_recogida_formulario_email_origen"
                                id="nueva_recogida_formulario_email_origen" placeholder="Email"
                                style="width:579px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_observaciones_recogida').focus();
                                                    }" />
                            <input class="input" type="text" name="nueva_recogida_formulario_observaciones_recogida"
                                id="nueva_recogida_formulario_observaciones_recogida" placeholder="Observaciones"
                                style="width:731px; float:left; margin-top:20px;" />
                        </div>

                        <div style="float:left; width:754px;">
                            <input class="input" type="text" name="nueva_recogida_formulario_pais_destino"
                                id="nueva_recogida_formulario_pais_destino" placeholder="País destino"
                                style="width:731px; float:left;" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_buscar_destinatario').focus();
                                                        seleccionar_pais_intro(this.value, 'listado_formulario_buscar_pais_destino')
                                                    } else {
                                                        buscar_paises(this.value, 'listado_formulario_buscar_pais_destino')
                                                    }" />
                            <div id="listado_formulario_buscar_pais_destino" class="listado_busquedas"
                                style="float:left; width: 751px; margin-top: 30px; max-height: 256px; overflow: auto;">
                            </div>

                            <input class="input_buscar" type="text" name="nueva_recogida_formulario_buscar_destinatario"
                                id="nueva_recogida_formulario_buscar_destinatario" placeholder="Destinatario"
                                style="width:703px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                                                        document.getElementById('listado_formulario_buscar_destinatario').style.display = 'none';
                                                    }" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_cp_destino').focus();
                                                        buscar_remitente_nueva_recogida('', 'listado_formulario_buscar_destinatario')
                                                    } else {
                                                        buscar_remitente_nueva_recogida(this.value, 'listado_formulario_buscar_destinatario')
                                                    }" />
                            <div id="listado_formulario_buscar_destinatario" class="listado_busquedas"
                                style="float:left; width: 751px; margin-top:80px; max-height: 256px; overflow: auto;">
                            </div>

                            <div onMouseMove="mostrar_title('Buscar dirección habitual', event.pageY, event.pageX)"
                                onMouseOut="ocultar_title();"
                                style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;"
                                onclick="abrir_direcciones_habituales('listado_formulario_buscar_destinatario')"><img
                                    src="img/listado.png" width="15" height="13"></div>

                            <input class="input_buscar" type="text" name="nueva_recogida_formulario_cp_destino"
                                id="nueva_recogida_formulario_cp_destino" placeholder="Código Postal"
                                style="width:110px; float:left; margin-top:20px;" onKeyUp="
                                                    if (document.getElementById('nueva_recogida_formulario_pais_destino').value == 'ESPAÑA' || document.getElementById('nueva_recogida_formulario_pais_destino').value == 'PORTUGAL' || document.getElementById('nueva_recogida_formulario_pais_destino').value == 'ANDORRA') {
                                                        if (event.keyCode == 8) {
                                                            document.getElementById('nueva_recogida_formulario_poblacion_destino').value = '';
                                                            buscar_poblacion_nueva_recogida(this.value, 'listado_formulario_buscar_codigo_postal_destino')
                                                        } else if (event.keyCode == 13) {
                                                            seleccionar_poblacion_intro(this.value, 'listado_formulario_buscar_codigo_postal_destino')
                                                        } else {
                                                            buscar_poblacion_nueva_recogida(this.value, 'listado_formulario_buscar_codigo_postal_destino')
                                                        }

                                                    } else {
                                                        if (event.keyCode == 13) {
                                                            document.getElementById('nueva_recogida_formulario_poblacion_destino').focus();
                                                        }
                                                    }" onBlur="if (document.getElementById('nueva_recogida_formulario_cp_destino').value == '') {
                                                        document.getElementById('nueva_recogida_formulario_poblacio_destino').value = '';
                                                        nuevoEnvioIdProvincia = '';
                                                        nuevaRecogidaIdRuta = rutaPredeterminada;
                                                    }" />
                            <input class="input" type="text" name="nueva_recogida_formulario_poblacion_destino"
                                id="nueva_recogida_formulario_poblacion_destino" placeholder="Población"
                                style="width:255px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly"
                                onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_direccion_destino').focus();
                                                    }" />
                            <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)"
                                onMouseOut="ocultar_title();"
                                style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;"
                                onClick="abrir_poblaciones('listado_formulario_buscar_codigo_postal_destino')"><img
                                    src="img/listado.png" width="15" height="13" /></div>
                            <div id="listado_formulario_buscar_codigo_postal_destino" class="listado_busquedas"
                                style="float:left; width: 427px; margin-top: 130px; max-height: 204px; overflow: auto;">
                            </div>
                            <input class="input" type="text" name="nueva_recogida_formulario_direccion_destino"
                                id="nueva_recogida_formulario_direccion_destino" placeholder="Dirección"
                                style="width:256px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_telefono_destino').focus();
                                                    }" />
                            <input class="input" type="text" name="nueva_recogida_formulario_telefono_destino"
                                id="nueva_recogida_formulario_telefono_destino" placeholder="Teléfono"
                                style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_movil_destino').focus();
                                                    }" />
                            <input class="input" type="text" name="nueva_recogida_formulario_movil_destino"
                                id="nueva_recogida_formulario_movil_destino" placeholder="Móvil"
                                style="width:110px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_email_destino').focus();
                                                    }" />
                            <input class="input" type="text" name="nueva_recogida_formulario_email_destino"
                                id="nueva_recogida_formulario_email_destino" placeholder="Email"
                                style="width:426px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                                                        document.getElementById('nueva_recogida_formulario_observaciones_envio').focus();
                                                    }" />
                            <input class="input" type="text" name="nueva_recogida_formulario_observaciones_envio"
                                id="nueva_recogida_formulario_observaciones_envio" placeholder="Observaciones"
                                style="width:731px; float:left; margin-top:20px;" />
                        </div>
                        <div style="float:left; width:754px;">

                            <div id="infoBultosRecogidaNoPaletClasisco">
                                <div style="float:left; width:496px;">
                                    <div style="float:left; margin-top: 7px;">Número de bultos</div>
                                    <input class="input solo_numeros" type="number"
                                        name="nueva_recogida_formulario_bultos" id="nueva_recogida_formulario_bultos"
                                        min="1" style="width:60px; float:left; margin-left:20px;" value="1" />
                                    <div style="float:left; width:260px;">
                                        <select class="select" name="nueva_recogida_formulario_vehiculo"
                                            id="nueva_recogida_formulario_vehiculo"
                                            style="float:left; width:264px; margin-left:20px;">
                                            <option style="background:#1ac1f0; color:#FFF" value="4">Camión</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="3">Furgoneta Grande
                                            </option>
                                            <option selected="selected" style="background:#1ac1f0; color:#FFF"
                                                value="2">Furgoneta</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="1">Moto</option>
                                            <!--<option style="background:#1ac1f0; color:#FFF" value="3">Palet</option>-->
                                        </select>
                                    </div>
                                    <div style="float:left; width:100%">
                                        <div style="float:left; margin-top: 17px;">Peso aproximado</div>
                                        <div style="float:left; margin-left:23px; margin-top:10px;" lang="en-US">
                                            <input class="input solo_numeros_decimales" type="number"
                                                name="nueva_recogida_formulario_peso"
                                                id="nueva_recogida_formulario_peso" min="1" value="1" step="any"
                                                style="width:60px;"
                                                onChange="canalizacion(document.getElementById('nueva_recogida_formulario_cp_origen').value, document.getElementById('nueva_recogida_formulario_poblacion_origen').value, 'listado_formulario_buscar_codigo_postal_origen');
                                                                    canalizacion(document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, 'listado_formulario_buscar_codigo_postal_destino');" />
                                        </div>
                                    </div>

                                    <div id="nueva_recogida_formulario_servicios_complemetarios"
                                        style="float:left; width:100%;">
                                        <div style="float:left; width:100%; margin-top:20px;">
                                            <div style="float:left; margin-top: 17px;">Reembolso (€)</div>
                                            <div style="float:left; margin-top:10px; margin-bottom: 10px;  margin-left:41px;"
                                                lang="en-US">
                                                <input class="input solo_numeros_decimales" type="number"
                                                    name="nueva_recogida_formulario_reembolso"
                                                    id="nueva_recogida_formulario_reembolso" min="0" value="0"
                                                    step="anu" style="width:60px;"
                                                    onChange="canalizacion(document.getElementById('nueva_recogida_formulario_cp_origen').value, document.getElementById('nueva_recogida_formulario_poblacion_origen').value, 'listado_formulario_buscar_codigo_postal_origen');
                                                                        canalizacion(document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, 'listado_formulario_buscar_codigo_postal_destino');" />
                                            </div>
                                        </div>

                                        <div style="float:left; width:155px; margin-top: 10px;"><input type="checkbox"
                                                name="nueva_recogida_formulario_aviso_sms"
                                                id="nueva_recogida_formulario_aviso_sms" /><label class="label"
                                                style="width:100px;" for="nueva_recogida_formulario_aviso_sms">SMS en
                                                destino</label></div>
                                        <div style="float:left; width:155px; margin-top: 10px;"><input type="checkbox"
                                                name="nueva_recogida_formulario_albaran_cliente"
                                                id="nueva_recogida_formulario_albaran_cliente"
                                                onChange="canalizacion(document.getElementById('nueva_recogida_formulario_cp_origen').value, document.getElementById('nueva_recogida_formulario_poblacion_origen').value, 'listado_formulario_buscar_codigo_postal_origen');
                                                                canalizacion(document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, 'listado_formulario_buscar_codigo_postal_destino');" /><label
                                                class="label" style="width:95px;"
                                                for="nueva_recogida_formulario_albaran_cliente">Albarán cliente</label>
                                        </div>
                                        <div style="float:left; width:155px; margin-top: 10px;"><input type="checkbox"
                                                name="nueva_recogida_formulario_retorno"
                                                id="nueva_recogida_formulario_retorno"
                                                onChange="canalizacion(document.getElementById('nueva_recogida_formulario_cp_origen').value, document.getElementById('nueva_recogida_formulario_poblacion_origen').value, 'listado_formulario_buscar_codigo_postal_origen');
                                                                canalizacion(document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, 'listado_formulario_buscar_codigo_postal_destino');" /><label
                                                class="label" style="width:75px;"
                                                for="nueva_recogida_formulario_retorno">Retorno</label></div>
                                        <div style="float:left; width:155px; margin-top: 20px;"><input type="checkbox"
                                                name="nueva_recogida_formulario_aviso_email_origen"
                                                id="nueva_recogida_formulario_aviso_email_origen" /><label class="label"
                                                style="width:105px;"
                                                for="nueva_recogida_formulario_aviso_email_origen">Email en
                                                origen</label></div>
                                        <div style="float:left; width:155px; margin-top: 20px;"><input
                                                style="display: none" type="checkbox"
                                                name="nueva_recogida_formulario_sabado"
                                                id="nueva_recogida_formulario_sabado"
                                                onChange="canalizacion(document.getElementById('nueva_recogida_formulario_cp_origen').value, document.getElementById('nueva_recogida_formulario_poblacion_origen').value, 'listado_formulario_buscar_codigo_postal_origen');
                                                                canalizacion(document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, 'listado_formulario_buscar_codigo_postal_destino');" /><label
                                                class="label" style="width:55px;display:none"
                                                for="nueva_recogida_formulario_sabado">Sábado</label></div>
                                        <div style="float:left; width:155px; margin-top: 20px;"><input type="checkbox"
                                                name="nueva_recogida_formulario_aviso_email_destino"
                                                id="nueva_recogida_formulario_aviso_email_destino" /><label
                                                class="label" style="width:105px;"
                                                for="nueva_recogida_formulario_aviso_email_destino">Email en
                                                destino</label></div>
                                    </div>
                                </div>

                                <div id="seleccionar_fichero_nueva_recogida_formulario"
                                    style="margin-left:20px; float:left; width: 233px; height:229px; border: 2px dashed #c8c9cb; cursor:pointer"
                                    onClick="$('#file_nueva_recogida_formulario').click();">
                                    <div style="float:left; width:100%; text-align:center; margin-top: 50px;"><img
                                            src="img/nuevo_fichero.png" width="62" height="76" /></div>
                                    <div
                                        style="float:left; width:100%; text-align:center; margin-bottom:20px; font-size: 12px; margin-top:10px;">
                                        Adjuntar documentación<br />a la recogida (opcional)</div>
                                </div>
                                <div id="fichero_seleccionado_nueva_recogida_formulario"
                                    style="width:237px; height: 223px; margin-left:20px; padding-top:10px; background:#F0F0F1; float:left; display:none">
                                </div>
                            </div>
                            <div id="infoBultosRecogidaSiPaletClasisco" style="display: none;">
                                <div id="numeroDePaletsRecogidaWizard" style="float:left; margin-top: 7px;">Número de
                                    palets</div>
                                <input class="input solo_numeros" type="number" name="nueva_recogida_bultos_palet_clas"
                                    id="nueva_recogida_bultos_palet_clas" min="1"
                                    style="width:60px; float:left; margin-left:20px;" value="1"
                                    onClick="actualizaNumeroPaletsClasico(this.value);" onKeyUp="if (event.keyCode == 13) {
                                                         actualizaNumeroPaletsClasico(this.value);
                                                         focoPalet(1);
                                                     }" onblur="actualizaNumeroPaletsClasico(this.value);
                                                     focoPalet(1);" />
                                <!--<div id="pesoTotalPaletsRecogidaWizard" style="float:left; margin-top: 7px;margin-left: 20px;margin-right: 20px;">Peso total</div>-->
                                <!--<input type="number" disabled="true" id="nueva_recogida_peso_total" class="input solo_numeros" placeholder="Peso" value="100" style="width: 141px;"/>-->
                                <div id="numeroDePaletsClasicoMasInfoRecogida"
                                    style="float:left; margin-top: 15px;font-weight: 900;width: 100%;margin-bottom: 10px;">
                                    Más info</div>

                                <div id="detalleNumeroDePaletsClasicoRecogida"
                                    style="width: 100%; float: left; height: 132px;overflow-y: auto;">
                                    <!--//el peso del primer palet-->
                                    <div style="float:left; margin-top: 7px;">Peso (Kg)</div>
                                    <input class="input solo_numeros" type="number"
                                        name="nueva_recogida_bultos_palets_clas_peso_0"
                                        id="nueva_recogida_bultos_palets_clas_peso_0" numero="1" min="1"
                                        style="width:50px; float:left; margin-left:20px;" value="100" step="1" onKeyUp="if (event.keyCode == 13) {
                                                         focoSiguienteAlto(1);
                                                     }" onchange="cambiaCuadroInfoPeso(0)" />
                                    <!--//el alto del primer palet-->
                                    <div style="float:left; margin-top: 7px; margin-left: 35px;">Alto (Cm)</div>
                                    <input class="input solo_numeros" type="number"
                                        name="nueva_recogida_bultos_palets_clas_alto_0"
                                        id="nueva_recogida_bultos_palets_clas_alto_0" numero="1" min="1"
                                        style="width:50px; float:left; margin-left:20px;" value="80" onKeyUp="if (event.keyCode == 13) {
                                                         focoSiguientePalet(1);
                                                     }" onchange="cambiaCuadroInfoAlto(0)" />
                                    <!--//la zona que muestra las medidas y la info del palet-->
                                    <div id="divInfopaletRec_clas_0"
                                        style="width: 160px; background-color: #f0f0f1; float: left; margin-left: 35px;padding-right:10px; padding-left: 10px;letter-spacing: 1px;">
                                        <div id="divInfoPaletTituloRec_clas_0" style="font-weight: 900">Mini quarter
                                            palet</div>
                                        <div id="divInfoPaletMedidasRec_clas_0" style="font-size: 10px;">120x100x80
                                            Hasta 150Kg</div>
                                    </div>
                                </div>
                                <div id="servicios_complementarios_formulario_palet_recogida"
                                    style="float:left; width:100%;display:block; height: 30px;">
                                    <div style="float:left; width:100%; margin-top:14px;">
                                        <div style="float:left; width:307px;"><input type="checkbox"
                                                name="nueva_recogida_formulario_trampilla"
                                                id="nueva_recogida_formulario_trampilla" /><label class="label"
                                                style="width:150px;" for="nueva_recogida_formulario_trampilla">Trampilla
                                                elevadora</label></div>
                                        <!--<div style="float:left; width:307px;"><input type="checkbox" name="nuevo_envio_formulario_citaprevia" id="nuevo_envio_formulario_citaprevia" /><label class="label" style="width:70px;" for="nuevo_envio_formulario_citaprevia">Cita previa</label></div>-->
                                        <div style="float:left;"><input type="checkbox"
                                                name="nueva_recogida_formulario_despaletizar"
                                                id="nueva_recogida_formulario_despaletizar" /><label class="label"
                                                style="width:150px;"
                                                for="nueva_recogida_formulario_despaletizar">Entrega
                                                despaletizada</label></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div style="float:left; width:754px;">

                            <input class="input_nuevo" type="text" name="nueva_recogida_formulario_etiquetas"
                                id="nueva_recogida_formulario_etiquetas" placeholder="Tags" autocomplete="nope"
                                style="width:730px; float:left;"
                                onKeyUp="buscar_etiqueta(this.value, 'listado_nueva_recogida_formulario_etiquetas')">
                            <div id="listado_nueva_recogida_formulario_etiquetas" class="listado_busquedas"
                                style="float:left; width: 750px; margin-top: 30px; max-height: 160px; overflow: auto;">
                            </div>
                            <div id="nueva_recogida_formulario_listado_etiquetas"
                                style="float:left; width:100%; height:170px; overflow:auto; margin-top:20px;"></div>
                        </div>
                    </div>
                </div>
                <div id="nueva_recogida_formulario_avisos"
                    style="color:#FFF; float:left; width: 370px; margin-top: -30px;"></div>
                <div id="visorFechaPrevistaEntregaCLR"
                    style="float: left; width: 240px;background-color: #147491;color: white; text-align: center;margin-top: 12px; display: none; height: 46px;">
                    <div style="float: left; width: 100%; margin-top: -6px; margin-bottom: 3px;font-weight: 900;">
                        <div style="width: 20%; margin-top: 10px;"><img src="img/calendar.png" style="height: 25px" />
                        </div>
                        <div id="textoVisorFechaPrevistaEntregaCLR" style="margin-top: -20px;">Fecha prevista de entrega
                        </div>
                    </div>
                    <div id="divFechaPrevistaEntregaCLR" style="float: left; width: 100%;">-</div>
                </div>
                <button id="boton_nueva_recogida_formulario_guardar" class="boton"
                    style="float:right; margin-top: 17px; margin-right:1px;"
                    onClick="comprobar_datos_nueva_recogida_formulario(document.getElementById('nueva_recogida_formulario_remitente').value, document.getElementById('nueva_recogida_formulario_cp_origen').value, document.getElementById('nueva_recogida_formulario_poblacion_origen').value, document.getElementById('nueva_recogida_formulario_direccion_origen').value, document.getElementById('nueva_recogida_formulario_buscar_destinatario').value, document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, document.getElementById('nueva_recogida_formulario_direccion_destino').value);">Siguiente</button>
                <div id="nueva_recogida_formulario_mensaje_grabado"
                    style="float:left; width: 754px; background:#b4d143; position:absolute; margin-top:408px; color:#FFF; display:none">
                    <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20"
                            height="20" /></div>
                    <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">
                        Recogida grabada con éxito</div>
                </div>
            </div>

        </div>

        <div class="m" id="div_importar_recogidas" style="height:500px;">
            <div class="titulo">
                <div style="float:left;">Importar recogidas</div>
                <!--                    <div style="float:right; display:none;">
                                            <div title="¿Cómo funciona?" style="float:left; cursor:pointer" onClick="$('#ayuda_importar_recogidas').fadeToggle(200);"><img id="ayuda_importar_recogidas_i" src="img/info.png" width="20" height="20" /></div>
                                            <div class="ayuda_videos" id="ayuda_importar_recogidas" style="display:none">
                                                <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                <div id="ayuda_importar_recogidas_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                    <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                    <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                </div>
                                            </div>
                                        </div>-->
            </div>
            <div class="subrayado_titulo"></div>
            <div id="mostrar_recogidas_consolidar" style="float:left; width:100%"></div>
        </div>

        <div class="xl" id="div_recogidas">
            <div class="titulo">
                <div style="float:left;">Recogidas</div>
                <!--                    <div style="float:right; display:none;">
                                            <div title="¿Cómo funciona?" style="float:left; cursor:pointer" onClick="$('#ayuda_recogidas').fadeToggle(200);"><img id="ayuda_recogidas_i" src="img/info.png" width="20" height="20" /></div>
                                            <div class="ayuda_videos" id="ayuda_recogidas" style="display:none">
                                                <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                <div id="ayuda_recogidas_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                    <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                    <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                </div>
                                            </div>
                                        </div>-->
            </div>
            <div class="subrayado_titulo"></div>
            <div style="float:left; width:100%;">
                <div style="float:right; width:170px; margin-bottom:20px;">
                    <!--<div style="float:right; margin-left:20px; margin-top: 5px; cursor:pointer;"><img src="img/ajustes.png" width="20" height="20" /></div>-->
                    <!--AC-111/AC-116-->
                    <div id="boton_mostrar_menu_acciones_masivas"
                        onMouseMove="mostrar_title('Acciones sobre la selección', event.pageY, event.pageX)"
                        onMouseOut="ocultar_title();"
                        style="float:right; margin-left:20px; cursor:pointer;margin-top: 3px;"
                        onClick="mostrar_menu_masivo(event.pageY, event.pageX);"><img
                            id="boton_mostrar_menu_acciones_masivas" src="img/menu2.png" width="5" height="20" /></div>
                    <div onMouseMove="mostrar_title('Tags', event.pageY, event.pageX)" onMouseOut="ocultar_title();"
                        style="float:right; margin-top:4px; cursor:pointer; margin-right:20px;"
                        onClick="mostrar_etiqueta(event.pageY, event.pageX);"><img src="img/etiqueta2.png" width="21"
                            height="20" /></div>
                    <div onMouseMove="mostrar_title('Exportar a excel', event.pageY, event.pageX)"
                        onMouseOut="ocultar_title();"
                        style="float:right; margin-right:20px; margin-top: 7px; cursor:pointer;"
                        onClick="window.open('excel_recogidas.php?desde=' + document.getElementById('recogidas_fecha_desde').value + '&hasta=' + document.getElementById('recogidas_fecha_hasta').value);">
                        <img src="img/exportar.png" width="15" height="15" />
                    </div>
                    <div onMouseMove="mostrar_title('Exportar a pdf', event.pageY, event.pageX)"
                        onMouseOut="ocultar_title();"
                        style="margin-right: 20px;float:right; margin-top: 4px; cursor:pointer;"
                        onClick="window.open('listado_recogidas.php?desde=' + document.getElementById('recogidas_fecha_desde').value + '&hasta=' + document.getElementById('recogidas_fecha_hasta').value);">
                        <img src="img/manifiesto2.png" width="15" height="19" />
                    </div>
                </div>
                <div id="albaranes_filtros_fecha_recogida">
                    <select class="select" name="recogidas_fecha_tipo" id="recogidas_fecha_tipo"
                        style="float:left; width:150px;">
                        <option style="background:#1ac1f0; color:#FFF" value="r.fechaSolicitud">Fecha solicitud</option>
                        <option style="background:#1ac1f0; color:#FFF" value="r.fecha">Fecha recogida</option>
                    </select>

                    <!-- IACI-33 -->

                    <input type="text" class="input_fecha rangePicker" name="fecha" id="rangePicker"
                        style="width:200px; float:left; margin-left:9px;"
                        value="<?php echo $fechaActual; ?> - <?php echo $fechaActual; ?>" />

                    <input class="input_fecha" type="text" name="recogidas_fecha_desde" id="recogidas_fecha_desde"
                        style="width:216px; float:left; margin-left:20px;" value="<?php echo $fechaActual; ?>" hidden />
                    <input class="input_fecha" type="text" name="recogidas_fecha_hasta" id="recogidas_fecha_hasta"
                        style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" hidden />

                    <!-- IACI-29 selector de fechas -->
                    <div style="float: left;margin-left: 25px;" id="divNuevoSelectorFechas">
                        <button type="" class="boton" onClick="cargar_recogidas();"
                            style="float: left;margin-top: -5px;">Buscar</button>
                    </div>


                </div>
            </div>
            <div id="mostrar_recogidas" style="float:left; width:100%;"></div>
        </div>
    </div>
    <form enctype="multipart/form-data" id="formulario_nueva_recogida" method="post">
        <input type="text" id="nueva_recogida_id" name="nueva_recogida_id" style="display:none" />
        <input type="file" id="file_nueva_recogida" name="file_nueva_recogida" style="display:none" />
    </form>
    <form enctype="multipart/form-data" id="formulario_nueva_recogida_formulario" method="post">
        <input type="text" id="nueva_recogida_id_formulario" name="nueva_recogida_id_formulario" style="display:none" />
        <input type="file" id="file_nueva_recogida_formulario" name="file_nueva_recogida_formulario"
            style="display:none" />
    </form>

    <div id="etiquetas_filtros"
        style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; padding:10px; padding-bottom:0px; padding-right:0px; display:none; max-width: 400px;">
        <?php include 'footer.php'; ?>
</body>

</html>
<script>
    document.getElementById('file_nueva_recogida').addEventListener('change', archivo_nueva_recogida, false);
    document.getElementById('file_nueva_recogida_formulario').addEventListener('change', archivo_nueva_recogida_formulario, false);
    cargar_direcciones_habituales();
    cargar_recogidas();
    cargar_recogidas_consolidar();
    cargar_etiquetas();
    cargarTodasAgencias();
    cargarTodasPoblaciones();
    cargarTodasCanalizaciones();




    /**************************************************************
     *				PAISES
     ***************************************************************/

    function buscar_paises(buscar, origen) {
        var n = buscar.trim().length;
        var html = "";
        if (paises.length > 0) {
            if (n > 0) {
                for (i = 0; i < paises.length; i++) {
                    if (paises[i][0].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                        html = html + "<div class='seleccion_lista' onclick=\"seleccionar_pais(" + i + ", '" + origen + "')\">" + paises[i][0] + "</div>"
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
    }

    function seleccionar_pais(num, origen) {
        var pais = paises[num][0].toUpperCase();
        if (origen == "listado_formulario_buscar_pais_origen") {
            document.getElementById('nueva_recogida_formulario_pais_origen').value = pais;
            document.getElementById('nueva_recogida_formulario_remitente').focus();
            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") {
                document.getElementById('nueva_recogida_formulario_poblacion_origen').readOnly = true;
                redias2();
            } else {
                document.getElementById('nueva_recogida_formulario_poblacion_origen').readOnly = false;
            }
            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") {
                document.getElementById('nueva_recogida_formulario_cp_origen').value = "";
                document.getElementById('nueva_recogida_formulario_poblacion_origen').value = "";
            }

            canalizacion(document.getElementById('nueva_recogida_formulario_cp_origen').value, document.getElementById('nueva_recogida_formulario_poblacion_origen').value, 'listado_formulario_buscar_codigo_postal_origen');
        } else if (origen == "listado_formulario_buscar_pais_destino") {
            document.getElementById('nueva_recogida_formulario_pais_destino').value = pais;
            document.getElementById('nueva_recogida_formulario_buscar_destinatario').focus();
            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") {
                document.getElementById('nueva_recogida_formulario_poblacion_destino').readOnly = true;
                redias2();
            } else {
                document.getElementById('nueva_recogida_formulario_poblacion_destino').readOnly = false;
            }
            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") {
                document.getElementById('nueva_recogida_formulario_cp_destino').value = "";
                document.getElementById('nueva_recogida_formulario_poblacion_destino').value = "";
            }

            canalizacion(document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, 'listado_formulario_buscar_codigo_postal_destino');
        } else if (origen == "listado_nuevo_destino_buscar_pais") {
            document.getElementById('nuevo_destino_pais').value = pais;
            document.getElementById('nuevo_destino_codigo').focus();
            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA")
                document.getElementById('nuevo_destino_poblacion').readOnly = true;
            else
                document.getElementById('nuevo_destino_poblacion').readOnly = false;
            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") {
                document.getElementById('nuevo_destino_cp').value = "";
                document.getElementById('nuevo_destino_poblacion').value = "";
            }
        } else if (origen == "listado_editar_origen_buscar_pais") {
            document.getElementById('editar_origen_pais').value = pais;
            document.getElementById('editar_origen_remitente').focus();
            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA")
                document.getElementById('editar_origen_poblacion').readOnly = true;
            else
                document.getElementById('editar_origen_poblacion').readOnly = false;
            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") {
                document.getElementById('editar_origen_cp').value = "";
                document.getElementById('editar_origen_poblacion').value = "";
            }
        } else if (origen == "listado_editar_destino_buscar_pais") {
            document.getElementById('editar_destino_pais').value = pais;
            document.getElementById('editar_destino_destinatario').focus();
            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA")
                document.getElementById('editar_destino_poblacion').readOnly = true;
            else
                document.getElementById('editar_destino_poblacion').readOnly = false;
            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") {
                document.getElementById('editar_destino_cp').value = "";
                document.getElementById('editar_destino_poblacion').value = "";
            }
        } else if (origen == "listado_consolidar_recogida_pais_origen") {
            var paisAntiguo = document.getElementById('consolidar_recogida_pais_origen').value;

            document.getElementById('consolidar_recogida_pais_origen').value = pais;
            document.getElementById('consolidar_recogida_pais_origen_texto').innerHTML = pais;
            if ((pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") && (paisAntiguo != pais)) {
                document.getElementById('consolidar_recogida_cp_origen').value = "";
                document.getElementById('consolidar_recogida_poblacion_origen').value = "";

                document.getElementById('consolidar_recogida_cp_origen_texto').innerHTML = "C.P.";
                document.getElementById('consolidar_recogida_poblacion_origen_texto').innerHTML = "Población";
            }

            document.getElementById('consolidar_recogida_pais_origen').style.display = 'none';
            document.getElementById('consolidar_recogida_pais_origen_texto').style.display = 'block';
            canalizacion(document.getElementById('consolidar_recogida_cp_origen').value, document.getElementById('consolidar_recogida_poblacion_origen').value, 'listado_consolidar_buscar_origen');
        } else if (origen == "listado_consolidar_recogida_pais_destino") {
            var paisAntiguo = document.getElementById('consolidar_recogida_pais_destino').value;

            document.getElementById('consolidar_recogida_pais_destino').value = pais;
            document.getElementById('consolidar_recogida_pais_destino_texto').innerHTML = pais;
            if ((pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") && (paisAntiguo != pais)) {
                document.getElementById('consolidar_recogida_cp_destino').value = "";
                document.getElementById('consolidar_recogida_poblacion_destino').value = "";

                document.getElementById('consolidar_recogida_cp_destino_texto').innerHTML = "C.P.";
                document.getElementById('consolidar_recogida_poblacion_destino_texto').innerHTML = "Población";
            }

            document.getElementById('consolidar_recogida_pais_destino').style.display = 'none';
            document.getElementById('consolidar_recogida_pais_destino_texto').style.display = 'block';
            canalizacion(document.getElementById('consolidar_recogida_cp_destino').value, document.getElementById('consolidar_recogida_poblacion_destino').value, 'listado_consolidar_buscar_destino');
        }
        buscar_paises("", origen);
        $("#nueva_recogida_servicio").change(function () {
            if ($("#nueva_recogida_servicio option:selected").val() == "3500" || $("#nueva_recogida_servicio option:selected").val() == "3600") {

                avisarBajoCotizacion = 1;
            }
        })
        $("#nueva_recogida_formulario_servicio").change(function () {
            if ($("#nueva_recogida_formulario_servicio option:selected").val() == "3500" || $("#nueva_recogida_formulario_servicio option:selected").val() == "3600") {

                avisarBajoCotizacion = 1;
            }
        })
    }

    var avisarBajoCotizacion = 0;

    function seleccionar_pais_intro(buscar, origen) {
        var n = buscar.trim().length;
        if (n > 3) {
            var resultados = 0;
            var i = 0;
            var num = "";
            while (i < paises.length && resultados <= 1) {
                if (paises[i][0].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                    num = i;
                    resultados = resultados + 1
                }
                i = i + 1;
            }
            if (resultados == 1) {
                seleccionar_pais(num, origen);
            }
        }
    }


    function cargar_servicios() {

        var numServicios = 0;
        var html = '';
        var current = undefined;
        if (document.getElementById('ventana_consolidar_recogida').style.display == "block") {
            var paisOrigen = document.getElementById('consolidar_recogida_pais_origen').value.toUpperCase();
            var paisDestino = document.getElementById('consolidar_recogida_pais_destino').value.toUpperCase();

            html = '<select class="select" name="consolidar_recogida_servicio"  id="consolidar_recogida_servicio" style="float:left; width:238px;" onchange="canalizacion(document.getElementById(\'consolidar_recogida_cp_origen\').value, document.getElementById(\'consolidar_recogida_poblacion_origen\').value, \'listado_consolidar_buscar_origen\'); canalizacion(document.getElementById(\'consolidar_recogida_cp_destino\').value, document.getElementById(\'consolidar_recogida_poblacion_destino\').value, \'listado_consolidar_buscar_destino\'); input_out(\'consolidar_recogida_servicio\');" onblur="input_out(\'consolidar_recogida_servicio\');">';
        } else if (document.getElementById('nueva_recogida_formulario_formulario').style.display == "none") {
            var paisOrigen = nuevaRecogidaPaisOrigen.toUpperCase();
            var paisDestino = nuevaRecogidaPais.toUpperCase();

            html = '<select class="select" name="nueva_recogida_servicio"  id="nueva_recogida_servicio" style="float:left; width:238px;" onchange="redias();canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, \'listado_buscar_destinatario\'); canalizacion(nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, \'listado_buscar_remitente\');  var combo = document.getElementById(\'nueva_recogida_servicio\'); document.getElementById(\'nueva_recogidas_resumen_servicio\').innerHTML = combo.options[combo.selectedIndex].text; document.getElementById(\'nueva_recogidas_resumen_servicio_resumen\').innerHTML = combo.options[combo.selectedIndex].text;">';
        } else if (document.getElementById('nueva_recogida_formulario_formulario').style.display == "block") {
            var paisOrigen = document.getElementById('nueva_recogida_formulario_pais_origen').value.toUpperCase();
            var paisDestino = document.getElementById('nueva_recogida_formulario_pais_destino').value.toUpperCase();
            current = $("#nueva_recogida_formulario_servicio option:selected").val();
            html = '<select class="select" name="nueva_recogida_formulario_servicio"  id="nueva_recogida_formulario_servicio" style="float:left; width:238px;" onchange="canalizacion(document.getElementById(\'nueva_recogida_formulario_cp_origen\').value, document.getElementById(\'nueva_recogida_formulario_poblacion_origen\').value, \'listado_formulario_buscar_codigo_postal_origen\'); canalizacion(document.getElementById(\'nueva_recogida_formulario_cp_destino\').value, document.getElementById(\'nueva_recogida_formulario_poblacion_destino\').value, \'listado_formulario_buscar_codigo_postal_destino\');redias2();">';
        }

        if (paisOrigenAnterior != paisOrigen || paisDestinoAnterior != paisDestino) {
            if ((paisOrigen == "ESPAÑA" && (paisDestino == "PORTUGAL" || paisDestino == "ANDORRA" || paisDestino == "ESPAÑA")) || (paisOrigen == "PORTUGAL" && paisDestino == "ESPAÑA") || (paisOrigen == "ANDORRA" && paisDestino == "ESPAÑA")) {
                for (i = 0; i < servicios.length; i++) {
                    html = html + '<option style="background:#1ac1f0; color:#FFF" ';

                    if (servicios[i][0] == '<?php echo $servicioPredeterminado; ?>') {
                        html = html + ' selected="selected" ';

                        if (document.getElementById('nueva_recogida_formulario_formulario').style.display == "none" && document.getElementById('nueva_recogida_paso').style.marginLeft == "-992px") {
                            document.getElementById('nueva_recogidas_resumen_servicio').innerHTML = servicios[i][1];
                            document.getElementById('nueva_recogidas_resumen_servicio_resumen').innerHTML = servicios[i][1];
                        }
                    }

                    numServicios = numServicios + 1;
                    html = html + 'tipo="' + servicios[i][4] + '"  value="' + servicios[i][0] + '" >' + servicios[i][1] + '</option>';

                    if (numServicios == 1 && document.getElementById('nueva_recogida_formulario_formulario').style.display == "none" && document.getElementById('nueva_recogida_paso').style.marginLeft == "-992px") {
                        document.getElementById('nueva_recogidas_resumen_servicio').innerHTML = servicios[i][1];
                        document.getElementById('nueva_recogidas_resumen_servicio_resumen').innerHTML = servicios[i][1];
                    }
                }
                console.log("current: ", current);
                if (current != undefined) {
                    $("#nueva_recogida_formulario_servicio option[value=" + current + "]").attr("selected", "selected");
                }
            } else {

                var existeOrigen = false;
                for (x = 0; x < serviciosInternacionalesPaises.length; x++) {
                    if (serviciosInternacionalesPaises[x][0].toUpperCase() == paisOrigen.toUpperCase()) {
                        for (i = 0; i < serviciosInternacionales.length; i++) {
                            if (serviciosInternacionalesPaises[x][1] == serviciosInternacionales[i][0]) {
                                existeOrigen = true;

                                var existeDestino = false;

                                var z = 0;

                                while (existeDestino == false && z < serviciosInternacionalesPaises.length) {
                                    if (serviciosInternacionalesPaises[z][0].toUpperCase() == paisDestino.toUpperCase() && serviciosInternacionalesPaises[z][1] == serviciosInternacionales[i][0] && serviciosInternacionalesPaises[z][2] == serviciosInternacionales[i][2] && serviciosInternacionales[i][0] != '3300') {
                                        existeDestino = true;
                                    }

                                    z = z + 1
                                }
                                if (existeOrigen == true && existeDestino == true) {
                                    numServicios = numServicios + 1;
                                    html = html + '<option style="background:#1ac1f0; color:#FFF" value="' + serviciosInternacionales[i][0] + '" ruta="' + serviciosInternacionales[i][2] + '">' + serviciosInternacionales[i][1] + '</option>';
                                    if (numServicios == 1 && document.getElementById('nueva_recogida_formulario_formulario').style.display == "none" && document.getElementById('nueva_recogida_paso').style.marginLeft == "-992px") {
                                        document.getElementById('nueva_recogidas_resumen_servicio').innerHTML = serviciosInternacionales[i][1];
                                        document.getElementById('nueva_recogidas_resumen_servicio_resumen').innerHTML = serviciosInternacionales[i][1];
                                    }
                                }
                            }
                        }
                    }
                }
            }

            html = html + '</select>';
            if (numServicios == 0)
                html = '<div style="float:left; width:100%; background:#ea7777; color:#FFF; padding-top: 7px; height: 23px;">&nbsp;&nbsp;No hay servicio disponible</div>';





            if (document.getElementById('ventana_consolidar_recogida').style.display == "block") {
                document.getElementById('consolidar_recogida_servicios').innerHTML = html;

                if (document.getElementById('consolidar_recogida_servicio').value == "3300" || document.getElementById('consolidar_recogida_servicio').value == "3400") {
                    document.getElementById('consolidar_recogida_servicio').readOnly = true;
                } else {
                    document.getElementById('consolidar_recogida_servicio').readOnly = false;
                }
            } else if (document.getElementById('nueva_recogida_formulario_formulario').style.display == "none") {
                document.getElementById('nueva_recogida_servicios').innerHTML = html;

                if (document.getElementById('nueva_recogida_servicio').value == "3300" || document.getElementById('nueva_recogida_servicio').value == "3400") {
                    document.getElementById('nueva_recogida_bultos').readOnly = true;
                    document.getElementById('nueva_recogida_bultos').value = "1";
                } else {
                    document.getElementById('nueva_recogida_bultos').readOnly = false;
                }




                $("#nueva_recogida_servicio option").each(function (index, element) {

                    if ($(element).val() == servicioInternacionalPredeterminado) {
                        document.getElementById('nueva_recogida_servicio').value = servicioInternacionalPredeterminado;
                    }

                })


            } else if (document.getElementById('nueva_recogida_formulario_formulario').style.display == "block") {
                document.getElementById('nueva_recogida_formulario_servicios').innerHTML = html;

                if (document.getElementById('nueva_recogida_formulario_servicio').value == "3300" || document.getElementById('nueva_recogida_formulario_servicio').value == "3400") {
                    document.getElementById('nueva_recogida_formulario_bultos').readOnly = true;
                    document.getElementById('nueva_recogida_formulario_bultos').value = "1";
                } else {
                    document.getElementById('nueva_recogida_formulario_bultos').readOnly = false;
                }



                $("#nueva_recogida_formulario_servicio option").each(function (index, element) {

                    if ($(element).val() == servicioInternacionalPredeterminado) {
                        document.getElementById('nueva_recogida_formulario_servicio').value = servicioInternacionalPredeterminado;
                    }

                })
            }





            if ((paisOrigen == "ESPAÑA" && (paisDestino == "PORTUGAL" || paisDestino == "ANDORRA" || paisDestino == "ESPAÑA")) || (paisOrigen == "PORTUGAL" && paisDestino == "ESPAÑA") || (paisOrigen == "ANDORRA" && paisDestino == "ESPAÑA")) {
                console.log($("#nueva_recogida_formulario_servicio option:selected").val());
                console.log("current2:", current);
                $("#nueva_recogida_formulario_servicio option[value='" + current + "']").attr("selected", "selected");

            } else {
                if (numServicios > 0) {
                    var combo = document.getElementById('nueva_recogida_servicios');

                    if (document.getElementById('nueva_recogida_formulario_formulario').style.display == "block")
                        var combo = document.getElementById('nueva_recogida_formulario_servicios');
                    nuevaRecogidaIdZonaOrigen = "INT";
                    nuevaRecogidaIdZonaDestino = "INT";
                }
            }
            paisOrigenAnterior = paisOrigen;
            paisDestinoAnterior = paisDestino;




        }
    }

    function abrir_editar_origen() {

        document.getElementById('editar_origen_pais').value = nuevaRecogidaPaisOrigen;
        document.getElementById('editar_origen_remitente').value = nuevaRecogidaRemitente;
        document.getElementById('editar_origen_contacto').value = nuevaRecogidaContacto;
        document.getElementById('editar_origen_cp').value = nuevaRecogidaCpOrigen;
        document.getElementById('editar_origen_poblacion').value = nuevaRecogidaPoblacionOrigen;
        document.getElementById('editar_origen_direccion').value = nuevaRecogidaDireccionOrigen;
        document.getElementById('editar_origen_telefono').value = nuevaRecogidaTelefonoOrigen;
        document.getElementById('editar_origen_email').value = nuevaRecogidaEmailOrigen;
        $('#sombra').fadeIn(100);
        $('#ventana_editar_origen').delay(100);
        $('#ventana_editar_origen').fadeIn(300);
    }

    function abrir_editar_destino() {

        document.getElementById('editar_destino_pais').value = nuevaRecogidaPais;
        document.getElementById('editar_destino_destinatario').value = nuevaRecogidaDestinatario;
        document.getElementById('editar_destino_cp').value = nuevaRecogidaCp;
        document.getElementById('editar_destino_poblacion').value = nuevaRecogidaPoblacion;
        document.getElementById('editar_destino_direccion').value = nuevaRecogidaDireccion;
        document.getElementById('editar_destino_telefono').value = nuevaRecogidaTelefono;
        document.getElementById('editar_destino_movil').value = nuevaRecogidaMovil;
        document.getElementById('editar_destino_email').value = nuevaRecogidaEmail;
        $('#sombra').fadeIn(100);
        $('#ventana_editar_destino').delay(100);
        $('#ventana_editar_destino').fadeIn(300);
    }


    function editar_origen(remitente, cp, poblacion, direccion, telefono, email, contacto, pais) {
        if (remitente.trim().length == 0 || cp.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0 || pais.trim().length == 0) {
            Swal.fire({
                text: "Debe seleccionar un país, destinatario, código postal, población y dirección."
            });
        } else {
            if (canalizacion(cp, poblacion, 'editar_origen') == true) {
                nuevaRecogidaCodigoRemitente = "";
                nuevaRecogidaRemitente = remitente;
                nuevaRecogidaCpOrigen = cp;
                nuevaRecogidaPoblacionOrigen = poblacion;
                nuevaRecogidaDireccionOrigen = direccion;
                nuevaRecogidaTelefonoOrigen = telefono;
                nuevaRecogidaEmailOrigen = email;
                nuevaRecogidaContacto = contacto;
                nuevaRecogidaPaisOrigen = pais.toUpperCase();


                document.getElementById('nueva_recogida_direcciones_externos').style.display = 'none';
                if (tipo_cliente == "Externo") {
                    document.getElementById('boton_anadir_mis_direcciones_externo').style.display = 'block';
                }


                cargar_servicios();
                var html = "";
                html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaPaisOrigen + '</div>';
                html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaRemitente + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + nuevaRecogidaCodigoRemitente + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDireccionOrigen + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaCpOrigen + '&nbsp;' + nuevaRecogidaPoblacionOrigen + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + nuevaRecogidaTelefonoOrigen + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + nuevaRecogidaEmailOrigen + '</div>';
                document.getElementById('datos_remitente').innerHTML = html;
                document.getElementById('nueva_recogida_observaciones_recogida').style.display = "block";
                html = "";
                html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPaisOrigen + '</div>';

                if (permisoForzarRecogidaContacto == "0") {
                    html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_origen();" onmousemove="mostrar_title(\'Editar origen\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                }

                html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaRemitente + '</div>';
                html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccionOrigen + ', ' + nuevaRecogidaCpOrigen + ' ' + nuevaRecogidaPoblacionOrigen + '</div>';
                document.getElementById('nueva_recogidas_resumen_origen').innerHTML = html
                html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPaisOrigen + '</div>';
                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaRemitente + '</div>';
                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccionOrigen + ', ' + nuevaRecogidaCpOrigen + ' ' + nuevaRecogidaPoblacionOrigen + '</div>';
                document.getElementById('nueva_recogidas_resumen_origen_resumen').innerHTML = html
                document.getElementById('nueva_recogida_buscar_remitente').value = "";
                document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "58px";
                $('#ventana_editar_origen').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);
            } else {
                abrir_seleccionar_poblacion('editar_origen');
            }
        }
    }


    function editar_destino(destinatario, cp, poblacion, direccion, telefono, movil, email, pais) {
        if (destinatario.trim().length == 0 || cp.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0 || pais.trim().length == 0) {
            Swal.fire({
                text: "Debe seleccionar un país, destinatario, código postal, población y dirección."
            });
        } else {
            if (canalizacion(cp, poblacion, 'editar_destino') == true) {
                nuevaRecogidaCodigoDestinatario = "";
                nuevaRecogidaDestinatario = destinatario;
                nuevaRecogidaCp = cp;
                nuevaRecogidaPoblacion = poblacion;
                nuevaRecogidaDireccion = direccion;
                nuevaRecogidaTelefono = telefono;
                nuevaRecogidaMovil = movil;
                nuevaRecogidaEmail = email;
                nuevaRecogidaPais = pais.toUpperCase();

                cargar_servicios();

                cambiar_introduccion_destino('destinatarios');
                var html = "";
                html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaPais + '</div>';
                html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDestinatario + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + nuevaRecogidaCodigoDestinatario + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDireccion + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaCp + '&nbsp;' + nuevaRecogidaPoblacion + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + nuevaRecogidaTelefono + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Móvil: ' + nuevaRecogidaMovil + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + nuevaRecogidaEmail + '</div>';
                document.getElementById('datos_destinatario').innerHTML = html;
                html = "";
                html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_destino();" onmousemove="mostrar_title(\'Editar destino\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + nuevaRecogidaCp + ' ' + nuevaRecogidaPoblacion + '</div>';
                document.getElementById('nueva_recogidas_resumen_destino').innerHTML = html
                html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPais + '</div>';
                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDestinatario + '</div>';
                html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccion + ', ' + nuevaRecogidaCp + ' ' + nuevaRecogidaPoblacion + '</div>';
                document.getElementById('nueva_recogidas_resumen_destino_resumen').innerHTML = html
                document.getElementById('nueva_recogida_buscar_destinatario').value = "";
                document.getElementById('boton_anadir_mis_direcciones').style.marginTop = "0px";
                document.getElementById('boton_nueva_recogida_siguiente_destino').style.marginTop = "33px";
                document.getElementById('boton_nueva_recogida_atras_destino').style.marginTop = "33px";
                $('#ventana_editar_destino').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);
                redias();
            } else {
                abrir_seleccionar_poblacion('editar_destino');
            }
        }
    }


    function abrir_direcciones_habituales(origen) {
        $('#sombra').fadeIn(100);
        var parametros = {
            "origen": origen
        }
        $.ajax({
            data: parametros,
            url: 'cargar_direcciones_habituales_envio.php',
            type: 'post',
            success: function (response) {
                $("#mostrar_direcciones_habituales").html(response);
                $('#ventana_direcciones_habituales').delay(100);
                $('#ventana_direcciones_habituales').fadeIn(300);
            }
        });
    }







    /**************************************************************
     *					CARGAR ETIQUETAS
     ***************************************************************/
    function cargar_etiquetas() {
        $.ajax({
            url: 'cargar_etiquetas.php',
            success: function (response) {
                etiquetas = response;
                for (i = 0; i < etiquetas.length; i++) {
                    var existe = false;
                    var a = 0;

                    while (a < etiquetasFiltros.length && existe == false) {
                        if (etiquetas[i][0] == etiquetasFiltros[a][0])
                            existe = true;

                        a = a + 1;
                    }

                    if (existe == false) {
                        var eti = new Array();

                        eti.push(etiquetas[i][0]);
                        eti.push(etiquetas[i][1]);
                        eti.push(etiquetas[i][2]);
                        eti.push(true);

                        etiquetasFiltros.push(eti);
                    }
                }

            },
            dataType: "json"
        });
    }

    /**************************************************************
     *					MOSTRAR ETIQUETAS
     ***************************************************************/
    function mostrar_etiqueta(top, left) {
        dibujar_etiquetas_filtro();

        $('#etiquetas_filtros').fadeToggle();

        top = top + 15;
        left = left - document.getElementById('etiquetas_filtros').offsetWidth + 12;

        document.getElementById('etiquetas_filtros').style.top = top + "px";
        document.getElementById('etiquetas_filtros').style.left = left + "px";
    }

    function dibujar_etiquetas_filtro() {
        var html = "";

        for (i = 0; i < etiquetasFiltros.length; i++) {
            if (etiquetasFiltros[i][3] == true)
                html = html + '<div class="etiqueta" style="background:#' + etiquetasFiltros[i][2] + ';" onclick="cambiar_estado_etiqueta_filtro(' + i + ')">';
            else
                html = html + '<div class="etiqueta" style="background:#c8c9cb;"  onclick="cambiar_estado_etiqueta_filtro(' + i + ')">';

            html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + etiquetasFiltros[i][1] + '</div>';
            html = html + '</div>';
        }

        document.getElementById('etiquetas_filtros').innerHTML = html;
    }

    function cambiar_estado_etiqueta_filtro(etiqueta) {
        if (etiquetasFiltros[etiqueta][3] == true)
            etiquetasFiltros[etiqueta][3] = false;
        else
            etiquetasFiltros[etiqueta][3] = true;

        dibujar_etiquetas_filtro();
        cargar_recogidas();
    }




    /**************************************************************
     *					BUSCAR ETIQUETAS
     ***************************************************************/

    function buscar_etiqueta(buscar, origen) {
        var n = buscar.trim().length;

        var html = "";

        if (etiquetasFiltros.length > 0) {
            if (n > 0) {
                for (i = 0; i < etiquetasFiltros.length; i++) {
                    if (etiquetasFiltros[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                        var nombre = etiquetasFiltros[i][1];

                        html = html + "<div class='seleccion_lista' onclick=\"seleccionar_etiqueta('" + i + "', '" + origen + "')\"><div style='float: left'>" + nombre + "</div></div>"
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
    }

    /**************************************************************
     *					SELECCIONAR ETIQUETA
     ***************************************************************/

    function seleccionar_etiqueta(buscar, origen) {

        var idEtiqueta = etiquetasFiltros[buscar][0];
        var nombre = etiquetasFiltros[buscar][1];
        var color = etiquetasFiltros[buscar][2];
        var existe = false;
        for (i = 0; i < nuevaRecogidaEtiquetas.length; i++) {
            if (nuevaRecogidaEtiquetas[i][0] == idEtiqueta)
                existe = true;
        }

        if (existe == false) {
            var etiqueta = new Array();

            etiqueta.push(idEtiqueta);
            etiqueta.push(nombre);
            etiqueta.push(color);
            nuevaRecogidaEtiquetas.push(etiqueta);
            document.getElementById('nueva_recogida_etiquetas').value = '';
            document.getElementById('nueva_recogida_formulario_etiquetas').value = '';
            document.getElementById('listado_nueva_recogida_etiquetas_2');
        }

        buscar_etiqueta("", origen);

        dibujar_etiqueta(origen);

    }



    /**************************************************************
     *					DIBUJAR ETIQUETA
     ***************************************************************/

    function dibujar_etiqueta(origen) {
        var html = '';

        for (i = nuevaRecogidaEtiquetas.length - 1; i >= 0; i--) {
            html = html + '<div class="etiqueta" style="background:#' + nuevaRecogidaEtiquetas[i][2] + '; cursor:default;">';
            html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevaRecogidaEtiquetas[i][1] + '</div>';
            html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor:pointer;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
            html = html + '</div>';
        }

        if (origen == 'listado_nueva_recogida_etiquetas') {
            document.getElementById('nueva_recogida_listado_etiquetas').innerHTML = html;
        } else if (origen == 'listado_nueva_recogida_formulario_etiquetas') {
            document.getElementById('nueva_recogida_formulario_listado_etiquetas').innerHTML = html;
        } else if (origen == 'listado_nueva_recogida_etiquetas_2') {
            document.getElementById('nueva_recogida_listado_etiquetas_2').innerHTML = html;
        }
    }

    /**************************************************************
     *					BORRAR ETIQUETA
     ***************************************************************/

    function borrar_etiqueta(num, origen) {
        nuevaRecogidaEtiquetas.splice(num, 1);

        dibujar_etiqueta(origen);
    }

    //francisco 12/02/2019//////////////////////

    setRecogidaComoPalet(false);

    //remite con click 
    $("#nueva_recogida_buscar_remitente").bind({
        keydown: function (e) {
            //si presionamos ENTER
            if (e.keyCode == 13) {
                //hayamos el numero de div presentes en la busqueda
                var numeroDeElementos = $("#listado_buscar_remitente div.seleccion_lista").length;
                if (numeroDeElementos == 1) {
                    var i = $("#listado_buscar_remitente div.seleccion_lista").attr("indice");
                    var origen = $("#listado_buscar_remitente div.seleccion_lista").attr("data");
                    seleccionar_remitente(i, origen);
                }
            }
        },
        keyup: function (e) {
            if (e.keyCode == 13) {
                $("#boton_nueva_recogida_siguiente_origen").focus();
            }
        }
    });

    $("#nueva_recogida_formulario_remitente").bind({
        keydown: function (e) {
            //si presionamos ENTER
            if (e.keyCode == 13) {
                //hayamos el numero de div presentes en la busqueda
                var numeroDeElementos = $("#listado_formulario_buscar_origen div.seleccion_lista").length;
                if (numeroDeElementos == 1) {
                    var i = $("#listado_formulario_buscar_origen div.seleccion_lista").attr("indice");
                    var origen = $("#listado_formulario_buscar_origen div.seleccion_lista").attr("data");
                    seleccionar_remitente(i, origen);
                }
            }
        }
    });

    function setRecogidaComoPalet(val, o) {
        if (o == "wz") {
            if (val == true) {
                //funcion o modificacion que mostrara pantalla de palets.
                $("#infoBultosRecogidaNoPalet").hide();
                $("#nueva_recogida_servicios_complemetarios").hide();

                $("#infoBultosRecogidaSiPalet").show();
                $("#nueva_recogida_servicios_complemetariosPallet").show();
                recogidaEsPalet = true;
            } else {
                $("#infoBultosRecogidaNoPalet").show();
                $("#nueva_recogida_servicios_complemetarios").show();

                $("#infoBultosRecogidaSiPalet").hide();
                $("#nueva_recogida_servicios_complemetariosPallet").hide();
                recogidaEsPalet = false;

            }
        } else if (o == "cls") {
            infoBultosRecogidaSiPaletClasisco
            if (val == true) {
                //funcion o modificacion que mostrara pantalla de palets.
                $("#infoBultosRecogidaNoPaletClasisco").hide();
                $("#infoBultosRecogidaSiPaletClasisco").show();
            } else {
                $("#infoBultosRecogidaNoPaletClasisco").show();
                $("#infoBultosRecogidaSiPaletClasisco").hide();
            }
        }
    }

    //funcion que cargara en un array los tipos de pallet
    function cargarTipoPallets() {
        $.ajax({
            url: 'cargar_todos_palet.php',
            success: function (response) {
                tipoPallet = response;
            },
            dataType: "json"
        });
    }

    function dibujar_resumen_bultos(num, origen) {
        if (origen == "undefined") {
            var subtipo = $("#nueva_recogida_servicio option:selected").attr("subtipo");
            if (subtipo.toUpperCase() == 'PALETERIA') {
                origen = "nueva_recogida_bultos_palet";
            } else {
                origen = "nueva_recogida_bultos";
            }
        }

        if (num < 1) {
            document.getElementById(origen).value = '1';
        }

        if (origen == "nueva_recogida_bultos") {
            document.getElementById('nueva_recogidas_resumen_peso').innerHTML = document.getElementById(origen).value + " bultos (" + document.getElementById('nueva_recogida_peso').value + " kg)";
            document.getElementById('nueva_recogidas_resumen_peso_resumen').innerHTML = document.getElementById(origen).value + " bultos (" + document.getElementById('nueva_recogida_peso').value + " kg)";
        } else if (origen == "nueva_recogida_bultos_palet") {
            if (recogidaEsPalet) {
                var pesopalet = 0;
                for (var i = 0; i < arrayDatosPaletRecogida.length; i++) {
                    pesopalet += parseInt(arrayDatosPaletRecogida[i].peso);
                }
                $('#nueva_recogida_peso_total').val(pesopalet);

                document.getElementById('nueva_recogidas_resumen_peso').innerHTML = document.getElementById(origen).value + " palet/s";
                document.getElementById('nueva_recogidas_resumen_peso_resumen').innerHTML = document.getElementById(origen).value + " palet/s";
            }
        }

    }


    //funcion que actualizara el numero de lineas de palets a mostrar.
    function actualizaNumeroPaletsClasico(num) {
        //el valor pasado es distinto al valor que hay actualmente, por lo tanto hay que guardar la info en un array, redibujar, y volver a poner la info.
        //Guardamos la info actual en un array.
        var tamanoAntiguo = arrayDatosPaletRecogida.length;
        if (num > tamanoAntiguo) {
            for (var i = tamanoAntiguo; i < num; i++) {
                arrayDatosPaletRecogida[i] = {
                    'peso': 100,
                    'alto': 80,
                    'tipo': 'MQ'
                };
            }
        } else {
            for (var i = tamanoAntiguo; i > num; i--) {
                arrayDatosPaletRecogida.pop();
            }
        }
        //borramos el contenido del div
        $("#detalleNumeroDePaletsClasicoRecogida").html("");
        var html = '';
        //llenaremos una linea por cada numero en 'num'
        for (var i = 0; i < arrayDatosPaletRecogida.length; i++) {
            html += '<div style="width:100%; float: left;margin-bottom: 10px;"><div style="float:left; margin-top: 7px;">Peso (Kg)</div>';
            html += '<input class="input solo_numeros" type="number" name="nueva_recogida_bultos_palets_clas_peso_' + i + '" id="nueva_recogida_bultos_palets_clas_peso_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:20px;" value="' + arrayDatosPaletRecogida[i].peso + '" step="1" onKeyUp="if (event.keyCode == 13) {focoSiguienteAltoClasico(' + i + ');}" onchange="cambiaCuadroInfoPesoClasico(' + i + ')" />';
            html += '<div style="float:left; margin-top: 7px; margin-left: 35px;">Alto (Cm)</div>';
            html += '<input class="input solo_numeros" type="number" name="nueva_recogida_bultos_palets_clas_alto_' + i + '" id="nueva_recogida_bultos_palets_clas_alto_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:20px;" value="' + arrayDatosPaletRecogida[i].alto + '" onKeyUp="if (event.keyCode == 13) {focoSiguienteAltoClasico(' + parseInt(i + 1) + ');}" onchange="cambiaCuadroInfoAltoClasico(' + i + ')"/>';
            html += '<div id="divInfopalet_clas_' + i + '" style="width: 160px; background-color: #f0f0f1; float: left; margin-left: 35px; padding-left: 10px;padding-right: 10px;letter-spacing: 1px;">';
            html += '<div id="divInfoPaletTitulo_clas_' + i + '" style="font-weight: 900">Mini quarter palet</div>';
            html += '<div id="divInfoPaletMedidas_clas_' + i + '" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>';
            html += '</div></div>';
        }
        html += '</div>';
        $("#detalleNumeroDePaletsClasicoRecogida").html(html);
        for (var i = 0; i < arrayDatosPaletRecogida.length; i++) {
            for (var x = 0; x < tipoPallet.length; x++) {
                if (arrayDatosPaletRecogida[i].tipo == tipoPallet[x][6]) {
                    $("#divInfoPaletTitulo_clas_" + i).html(tipoPallet[x][5]);
                    $("#divInfoPaletMedidas_clas_" + i).html("120x100x" + parseInt(tipoPallet[x][1]) + " Hasta " + parseInt(tipoPallet[x][4]) + "Kg");
                }
            }
        }
    }


    //funcion que actualizara el numero de lineas de palets a mostrar.
    function actualizaNumeroPalets(num) {
        //el valor pasado es distinto al valor que hay actualmente, por lo tanto hay que guardar la info en un array, redibujar, y volver a poner la info.
        //Guardamos la info actual en un array.
        var tamanoAntiguo = arrayDatosPaletRecogida.length;
        if (num > tamanoAntiguo) {
            for (var i = tamanoAntiguo; i < num; i++) {
                arrayDatosPaletRecogida[i] = {
                    'peso': 100,
                    'alto': 80,
                    'tipo': 'MQ'
                };
            }
        } else {
            for (var i = tamanoAntiguo; i > num; i--) {
                arrayDatosPaletRecogida.pop();
            }
        }
        //borramos el contenido del div
        $("#detalleNumeroDePaletsWizardRecogida").html("");
        var html = '';
        //llenaremos una linea por cada numero en 'num'
        for (var i = 0; i < arrayDatosPaletRecogida.length; i++) {
            html += '<div style="width:100%; float: left;margin-bottom: 10px;"><div style="float:left; margin-top: 7px;">Peso (Kg)</div>';
            html += '<input class="input solo_numeros" type="number" name="nueva_recogida_bultos_palets_peso_' + i + '" id="nueva_recogida_bultos_palets_peso_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:20px;" value="' + arrayDatosPaletRecogida[i].peso + '" step="1" onKeyUp="if (event.keyCode == 13) {focoSiguienteAlto(' + i + ');}" onchange="cambiaCuadroInfoPeso(' + i + ')" />';
            html += '<div style="float:left; margin-top: 7px; margin-left: 20px;">Alto (Cm)</div>';
            html += '<input class="input solo_numeros" type="number" name="nueva_recogida_bultos_palets_alto_' + i + '" id="nueva_recogida_bultos_palets_alto_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:20px;" value="' + arrayDatosPaletRecogida[i].alto + '" onKeyUp="if (event.keyCode == 13) {focoSiguientePalet(' + parseInt(i + 1) + ');}" onchange="cambiaCuadroInfoAlto(' + i + ')"/>';
            html += '<div id="divInfopalet_' + i + '" style="width: 135px; background-color: #f0f0f1; float: left; margin-left: 10px; padding-left: 5px;padding-right: 5px;">';
            html += '<div id="divInfoPaletTitulo_' + i + '" style="font-weight: 900">Mini quarter palet</div>';
            html += '<div id="divInfoPaletMedidas_' + i + '" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>';
            html += '</div></div>';
        }
        html += '</div>';
        $("#detalleNumeroDePaletsWizardRecogida").html(html);
        for (var i = 0; i < arrayDatosPaletRecogida.length; i++) {
            for (var x = 0; x < tipoPallet.length; x++) {
                if (arrayDatosPaletRecogida[i].tipo == tipoPallet[x][6]) {
                    $("#divInfoPaletTitulo_" + i).html(tipoPallet[x][5]);
                    $("#divInfoPaletMedidas_" + i).html("120x100x" + parseInt(tipoPallet[x][1]) + " Hasta " + parseInt(tipoPallet[x][4]) + "Kg");
                }
            }
        }
    }

    function focoPalet() {
        $("#nueva_recogida_bultos_palets_peso_0").focus();
    }

    //funcion que da el foco al campo peso correspondiente (palet)
    function focoSiguientePalet(num) {
        $("#nueva_recogida_bultos_palets_peso_" + num).focus();
    }
    //funcion que da el foco al campo alto correspondiente (palet)
    function focoSiguienteAlto(num) {
        $("#nueva_recogida_bultos_palets_alto_" + num).focus();
    }

    //funcion que da el foco al primer palet
    function focoPaletClasico() {
        $("#nueva_recogida_bultos_palets_clas_peso_").focus();
    }
    //funcion que da el foco al campo peso correspondiente (palet)
    function focoSiguientePaletClasico(num) {
        $("#nueva_recogida_bultos_palets_clas_peso_" + num).focus();
    }
    //funcion que da el foco al campo alto correspondiente (palet)
    function focoSiguienteAltoClasico(num) {
        $("#nueva_recogida_bultos_palets_clas_alto_" + num).focus();
    }
    //funcion que cambiara la info del cuadro cuando cambien los valores del textbox
    function cambiaCuadroInfoPeso(num) {
        var nuevovalor = $("#nueva_recogida_bultos_palets_peso_" + num).val();
        var altura = $("#nueva_recogida_bultos_palets_alto_" + num).val();
        if (parseFloat(nuevovalor) > 1200) {
            avisoExceso();
            nuevovalor = 1200;
            $("#nueva_recogida_bultos_palets_peso_" + num).val('1200');
        }
        arrayDatosPaletRecogida[num].peso = nuevovalor;
        var aptos = new Array();
        //seleccionamos los aptos por peso.
        for (var i = 0; i < tipoPallet.length; i++) {
            if (parseFloat(tipoPallet[i][4]) >= parseFloat(nuevovalor) && parseFloat(tipoPallet[i][1]) >= parseFloat(altura)) {
                aptos.push(tipoPallet[i]);
            }
        }
        arrayDatosPaletRecogida[num].tipo = aptos[0][6];
        $("#divInfoPaletTitulo_" + num).html(aptos[0][5]);
        $("#divInfoPaletMedidas_" + num).html("120x100x" + parseInt(aptos[0][1]) + " Hasta " + parseInt(aptos[0][4]) + "Kg");
    }

    //funcion que cambiara la info del cuadro cuando cambien los valores del textbox
    function cambiaCuadroInfoAlto(num) {
        var nuevovalor = $("#nueva_recogida_bultos_palets_alto_" + num).val();
        if (parseFloat(nuevovalor) > 220) {
            avisoExceso();
            nuevovalor = 220;
            $("#nueva_recogida_bultos_palets_alto_" + num).val('220');
        }
        arrayDatosPaletRecogida[num].alto = nuevovalor;
        var altura = $("#nueva_recogida_bultos_palets_alto_" + num).val();
        var peso = $("#nueva_recogida_bultos_palets_peso_" + num).val();
        var aptos = new Array();
        //seleccionamos los aptos por peso.
        for (var i = 0; i < tipoPallet.length; i++) {
            if (parseFloat(tipoPallet[i][4]) >= parseFloat(peso) && parseFloat(tipoPallet[i][1]) >= parseFloat(altura)) {
                aptos.push(tipoPallet[i]);
            }
        }
        arrayDatosPaletRecogida[num].tipo = aptos[0][6];
        $("#divInfoPaletTitulo_" + num).html(aptos[0][5]);
        $("#divInfoPaletMedidas_" + num).html("120x100x" + parseInt(aptos[0][1]) + " Hasta " + parseInt(aptos[0][4]) + "Kg");
    }

    //funcion que cambiara la info del cuadro cuando cambien los valores del textbox
    function cambiaCuadroInfoPesoClasico(num) {
        var nuevovalor = $("#nueva_recogida_bultos_palets_clas_peso_" + num).val();
        var altura = $("#nueva_recogida_bultos_palets_clas_alto_" + num).val();
        if (parseFloat(nuevovalor) > 1200) {
            avisoExceso();
            nuevovalor = 1200;
            $("#nueva_recogida_bultos_palets_clas_peso_" + num).val('1200');
        }
        arrayDatosPaletRecogida[num].peso = nuevovalor;
        var aptos = new Array();
        //seleccionamos los aptos por peso.
        for (var i = 0; i < tipoPallet.length; i++) {
            if (parseFloat(tipoPallet[i][4]) >= parseFloat(nuevovalor) && parseFloat(tipoPallet[i][1]) >= parseFloat(altura)) {
                aptos.push(tipoPallet[i]);
            }
        }
        arrayDatosPaletRecogida[num].tipo = aptos[0][6];
        $("#divInfoPaletTitulo_clas_" + num).html(aptos[0][5]);
        $("#divInfoPaletMedidas_clas_" + num).html("120x100x" + parseInt(aptos[0][1]) + " Hasta " + parseInt(aptos[0][4]) + "Kg");
    }

    //funcion que cambiara la info del cuadro cuando cambien los valores del textbox
    function cambiaCuadroInfoAltoClasico(num) {
        var nuevovalor = $("#nueva_recogida_bultos_palets_clas_alto_" + num).val();
        if (parseFloat(nuevovalor) > 220) {
            avisoExceso();
            nuevovalor = 220;
            $("#nueva_recogida_bultos_palets_clas_alto_" + num).val('220');
        }
        arrayDatosPaletRecogida[num].alto = nuevovalor;
        var altura = $("#nueva_recogida_bultos_palets_clas_alto_" + num).val();
        var peso = $("#nueva_recogida_bultos_palets_clas_peso_" + num).val();
        var aptos = new Array();
        //seleccionamos los aptos por peso.
        for (var i = 0; i < tipoPallet.length; i++) {
            if (parseFloat(tipoPallet[i][4]) >= parseFloat(peso) && parseFloat(tipoPallet[i][1]) >= parseFloat(altura)) {
                aptos.push(tipoPallet[i]);
            }
        }
        arrayDatosPaletRecogida[num].tipo = aptos[0][6];
        $("#divInfoPaletTitulo_clas_" + num).html(aptos[0][5]);
        $("#divInfoPaletMedidas_clas_" + num).html("120x100x" + parseInt(aptos[0][1]) + " Hasta " + parseInt(aptos[0][4]) + "Kg");
    }

    //esta funcion creara un mensaje de texto para avisar al cliente de que se ha pasado de medidas o peso.
    function avisoExceso() {
        $("#sombra").append("<div class='ventana' id='ventana_error_excesos' style='display:block;width:400px; height:133px; margin-left:-200px; margin-top:-66px; padding:15px;'><div style='float:left; width:100%'><div class='ventana_titulo'>Medidas/Peso excesivo</div><div class='ventana_close' onClick='$(\"#ventana_error_nueva_llamada\").fadeOut(300);$(\"#sombra\").delay(300);$(\"#sombra\").fadeOut(100);'><img src='img/close.png' width='20' height='20' /></div></div><div style='float:left'>Se ha superado el limite de peso (1200 kg) o de altura (220 cm).<br>Ponte en contacto con tu gestor.</div><button class='boton' style='float:right; margin-top: -5px; margin-right:1px;' onClick='$(\"#ventana_error_excesos\").remove();$(\"#sombra\").delay(300);$(\"#sombra\").fadeOut(100);'>Aceptar</button></div>").show();
    }

    $(document).ready(function () {
        $("#nueva_recogida_formulario_servicios").on("change", function () {
            let value = $("#nueva_recogida_formulario_servicio > option:selected").val();
            console.log("<<><><>><><>><><>><<<<<<<", value);
            if (value === "48C") {
                toggleReturnShipment(false);
            } else {
                toggleReturnShipment(true);
            }
        });

        $("#nueva_recogida_servicios").on("change", function () {
            let value = $("#nueva_recogida_servicio > option:selected").val();
            console.log("<<><><>><><>><><>><<<<<<<", value);
            if (value === "48C") {
                toggleReturnShipment(false);
            } else {
                toggleReturnShipment(true);
            }
        });


        $("#nueva_recogida_buscar_remitente").focus();
        $("input").attr("autocomplete", "nope");



        $("#nueva_recogida_fecha_hora").change(function () {
            var servicio = $("#nueva_recogida_servicio option:selected").val();
            var cpp = nuevaRecogidaCp;
            var pais = nuevaRecogidaPais;
            if (pais == "PORTUGAL") {
                pais = "PT";
            } else if (pais == "ESPAÑA") {
                pais = "ES";
            }
            var sabado = $("#nueva_recogida_sabado").prop("checked");
            if (sabado == false) {
                sabado = "N";
            } else {
                sabado = "S";
            }
            //var tempfecha = $("#nuevo_envio_fecha").val().split("/");
            var fecha = nuevaRecogidaAno + "-" + nuevaRecogidaMes + "-" + nuevaRecogidaDia;

            $.ajax({
                url: 'fechaPrevistaEntrega.php?cp_destino=' + cpp + '&servicio=' + servicio + '&fechaOrigen=' + fecha + '&pais=' + pais + '&sabado=' + sabado + '&zona=' + nuevaRecogidaIdZonaDestino,
                type: 'get',
                async: false,
                success: function (response) {
                    console.log("viene respuesta: ", response);

                    if (response != "false") {
                        if (response == "NO") {
                            Swal.fire({
                                text: "Servicio no disponible para esta población."
                            });
                            $("#visorFechaPrevistaEntregaWZR").fadeOut(400);
                            //nuevo_envio_scroll(-496, true);
                            $("#botonIdSiguienteRecogida").attr("disabled", "disabled");
                        } else if (response == "CONSULTAR") {
                            $("#visorFechaPrevistaEntregaWZR").fadeIn(400);
                            $("#divFechaPrevistaEntregaWZR").html("Consultar");
                            $("#textoVisorFechaPrevistaEntregaWZR").html("Fecha prevista de entrega");
                            $("#botonIdSiguienteRecogida").removeAttr("disabled", "disabled");
                        } else {
                            $("#visorFechaPrevistaEntregaWZR").fadeIn(400);
                            $("#divFechaPrevistaEntregaWZR").html(response);
                            $("#textoVisorFechaPrevistaEntregaWZR").html("Fecha prevista de entrega");
                            $("#botonIdSiguienteRecogida").removeAttr("disabled", "disabled");
                        }



                    } else {
                        $.ajax({
                            url: 'fechaPrevistaEntrega_inteternacional.php?pais=' + pais,
                            type: 'get',
                            success: function (response) {
                                if (response != "false") {
                                    $("#visorFechaPrevistaEntregaWZR").fadeIn(400);
                                    $("#divFechaPrevistaEntregaWZR").html(response + " dias");
                                    $("#textoVisorFechaPrevistaEntregaWZR").html("Transito habitual");

                                } else {
                                    $("#visorFechaPrevistaEntregaWZR").fadeOut(400);
                                }
                            }
                        });
                    }
                }
            });
        });
        setTimeout(function () {
            var redirectTemp = window.location.href;
            var redirect = redirectTemp.split("#");
            if (redirect.length > 1) {
                window.scroll({
                    top: 700,
                    left: 100,
                    behavior: 'smooth'
                });
            }
        }, 2500);

    });

    function redias() {
        setTimeout(function () {
            var servicio = $("#nueva_recogida_servicio option:selected").val();
            var cpp = nuevaRecogidaCp;
            var pais = nuevaRecogidaPais;
            if (pais == "PORTUGAL") {
                pais = "PT";
            } else if (pais == "ESPAÑA") {
                pais = "ES";
            }
            var sabado = $("#nueva_recogida_sabado").prop("checked");
            if (sabado == false) {
                sabado = "N";
            } else {
                sabado = "S";
            }
            //var tempfecha = $("#nuevo_envio_fecha").val().split("/");
            var fecha = nuevaRecogidaAno + "-" + nuevaRecogidaMes + "-" + nuevaRecogidaDia;

            $.ajax({
                url: 'fechaPrevistaEntrega.php?cp_destino=' + cpp + '&servicio=' + servicio + '&fechaOrigen=' + fecha + '&pais=' + pais + '&sabado=' + sabado + '&zona=' + nuevaRecogidaIdZonaDestino,
                type: 'get',
                async: false,
                success: function (response) {
                    console.log("viene respuesta: ", response);

                    if (response != "false") {
                        if (response == "NO") {
                            Swal.fire({
                                text: "Servicio no disponible para esta población."
                            });
                            $("#visorFechaPrevistaEntregaWZR").fadeOut(400);
                            //nuevo_envio_scroll(-496, true);
                            $("#botonIdSiguienteRecogida").attr("disabled", "disabled");
                        } else if (response == "CONSULTAR") {
                            $("#visorFechaPrevistaEntregaWZR").fadeIn(400);
                            $("#divFechaPrevistaEntregaWZR").html("Consultar");
                            $("#textoVisorFechaPrevistaEntregaWZR").html("Fecha prevista de entrega");
                            $("#botonIdSiguienteRecogida").removeAttr("disabled", "disabled");
                        } else {
                            $("#visorFechaPrevistaEntregaWZR").fadeIn(400);
                            $("#divFechaPrevistaEntregaWZR").html(response);
                            $("#textoVisorFechaPrevistaEntregaWZR").html("Fecha prevista de entrega");
                            $("#botonIdSiguienteRecogida").removeAttr("disabled", "disabled");
                        }

                    } else {
                        $.ajax({
                            url: 'fechaPrevistaEntrega_inteternacional.php?pais=' + pais,
                            type: 'get',
                            success: function (response) {
                                if (response != "false") {
                                    $("#visorFechaPrevistaEntregaWZR").fadeIn(400);
                                    $("#divFechaPrevistaEntregaWZR").html(response + " dias");
                                    $("#textoVisorFechaPrevistaEntregaWZR").html("Transito habitual");

                                } else {
                                    $("#visorFechaPrevistaEntregaWZR").fadeOut(400);
                                }
                            }
                        });
                    }
                }
            });
        }, 400)
    }

    $(document).ready(function () {
        $("#nueva_recogida_formulario_cp_destino").change(function () {
            redias2();
        });
    })


    function redias2() {
        //FECHA PREVISTA DE ENTREGA
        setTimeout(function () {


            var servicio = $("#nueva_recogida_formulario_servicios option:selected").val();
            var cpp = $("#nueva_recogida_formulario_cp_destino").val();
            var pais = $("#nueva_recogida_formulario_pais_destino").val();

            if (pais == "PORTUGAL") {
                pais = "PT";
            } else if (pais == "ESPAÑA") {
                pais = "ES";
            }
            var sabado = $("#nueva_recogida_formulario_sabado").prop("checked");
            if (sabado == false) {
                sabado = "N";
            } else {
                sabado = "S";
            }
            var fecha = nuevaRecogidaAno + "-" + nuevaRecogidaMes + "-" + nuevaRecogidaDia;

            if (cpp != "" && nuevaRecogidaIdZonaDestino != "") {
                $.ajax({
                    url: 'fechaPrevistaEntrega.php?cp_destino=' + cpp + '&servicio=' + servicio + '&fechaOrigen=' + fecha + '&pais=' + pais + '&sabado=' + sabado + '&zona=' + nuevaRecogidaIdZonaDestino,
                    type: 'get',
                    async: false,
                    success: function (response) {
                        console.log("viene respuesta: ", response);

                        if (response != "false") {
                            if (response == "NO") {
                                Swal.fire({
                                    text: "Servicio no disponible para esta población."
                                });
                                $("#visorFechaPrevistaEntregaCLR").fadeOut(400);
                                //nuevo_envio_scroll(-496, true);
                                nueva_recogida_formulario_scroll(-754);

                                $("#boton_nueva_recogida_formulario_guardar").attr("disabled", "disabled");
                            } else if (response == "CONSULTAR") {
                                $("#visorFechaPrevistaEntregaCLR").fadeIn(400);
                                $("#divFechaPrevistaEntregaCLR").html("Consultar");
                                $("#textoVisorFechaPrevistaEntregaCLR").html("Fecha prevista de entrega");
                                $("#boton_nueva_recogida_formulario_guardar").removeAttr("disabled", "disabled");
                            } else {
                                $("#visorFechaPrevistaEntregaCLR").fadeIn(400);
                                $("#divFechaPrevistaEntregaCLR").html(response);
                                $("#textoVisorFechaPrevistaEntregaCLR").html("Fecha prevista de entrega");
                                $("#boton_nueva_recogida_formulario_guardar").removeAttr("disabled", "disabled");
                            }

                        } else {
                            $.ajax({
                                url: 'fechaPrevistaEntrega_inteternacional.php?pais=' + pais,
                                type: 'get',
                                success: function (response) {
                                    if (response != "false") {
                                        $("#visorFechaPrevistaEntregaCLR").fadeIn(400);
                                        $("#divFechaPrevistaEntregaCLR").html(response + " dias");
                                        $("#textoVisorFechaPrevistaEntregaCLR").html("Transito habitual");

                                    } else {
                                        $("#visorFechaPrevistaEntregaCLR").fadeOut(400);
                                    }
                                }
                            });
                        }
                    }
                });
            }
        }, 400)
    }




    var tipoPallet = [];
    var arrayDatosPaletRecogida = new Array();
    arrayDatosPaletRecogida[0] = {
        'peso': 100,
        'alto': 80,
        'tipo': 'MQ'
    };
    cargarTipoPallets();
    var recogidaEsPalet = false;

    $("#nueva_recogida_formulario_centro_coste_nombre").bind({
        keyup: function (e) {
            var tecla = e.keyCode;
            var texto = $(this).val();
            var numDiv = 0;
            //si la tecla es enter
            if (tecla == 13) {
                //comprobamos que solo hay un div
                numDiv = $("div[id^='itemXCentroDeCoste']").toArray().length;
                console.log(numDiv);
                if (numDiv == 1) {
                    //cogemos el id del unico div que se muestra
                    seleccionarCentroDeCoste($("div[id^='itemXCentroDeCoste']").attr("iid"), "nueva_recogida_formulario_centro_coste_nombre");
                    global_centroDeCoste = $("div[id^='itemXCentroDeCoste']").attr("code");
                } else {
                    //nada
                }
            } else if (tecla == 9) {
                document.getElementById('listado_formulario_buscar_centro_coste').style.display = 'none';
                if (global_centroDeCoste == "" || global_centroDeCoste == undefined) {
                    $(this).val("");
                }
            } else {
                //sino ha pulsado enter sigo llenando el autofill
                global_centroDeCoste = '';
                var html = "";
                var indice = 0;
                var found = 0;
                while (found < 10 && indice < arrayCentrosDeCoste.length) {
                    var key = arrayCentrosDeCoste[indice][1].toUpperCase();
                    var name = arrayCentrosDeCoste[indice][2].toUpperCase();
                    if (key.indexOf(texto.toUpperCase()) !== -1 || name.indexOf(texto.toUpperCase()) !== -1) {
                        html += "<div class='seleccion_lista' iid=" + arrayCentrosDeCoste[indice][0] + " nombre=" + arrayCentrosDeCoste[indice][2] + " code=" + arrayCentrosDeCoste[indice][0] + " style='cursor:pointer' id='itemXCentroDeCoste" + arrayCentrosDeCoste[indice][0] + "' onclick='seleccionarCentroDeCoste(" + arrayCentrosDeCoste[indice][0] + ", \"nueva_recogida_formulario_centro_coste_nombre\")'>" + arrayCentrosDeCoste[indice][2] + "</div>";
                        found++;
                    }
                    indice++;
                }
                //ponemos las coincidencias y los mostramos
                $("#listado_formulario_buscar_centro_coste").html(html).show();
                //dotamos el comportamiento hover.
                $("div[id^='itemXCentroDeCoste']").each(function (el) {
                    $(this).hover(function () {
                        $(this).css({
                            "background-color": "#1ac1f0",
                            "color": "white"
                        });
                    },
                        function () {
                            $(this).css({
                                "background-color": "white",
                                "color": "#636365"
                            });
                        })
                });
            }
        },
        blur: function (e) {
            var hijo_tiene_foco = false;
            hijo_tiene_foco = $("#listado_formulario_buscar_centro_coste").is(":hover");

            if ((global_centroDeCoste == "" || global_centroDeCoste == undefined) && !hijo_tiene_foco) {
                $(this).val("");
                document.getElementById('listado_formulario_buscar_centro_coste').style.display = 'none';
            }
        }
    });

    $("#nueva_recogida_centro_coste_nombre").bind({
        keyup: function (e) {
            var tecla = e.keyCode;
            var texto = $(this).val();
            var numDiv = 0;
            //si la tecla es enter
            if (tecla == 13) {
                //comprobamos que solo hay un div
                numDiv = $("div[id^='itemXCentroDeCoste']").toArray().length;
                console.log(numDiv);
                if (numDiv == 1) {
                    //cogemos el id del unico div que se muestra
                    seleccionarCentroDeCoste($("div[id^='itemXCentroDeCoste']").attr("iid"), "nueva_recogida_centro_coste_nombre");
                    global_centroDeCoste = $("div[id^='itemXCentroDeCoste']").attr("code");
                } else {
                    //nada
                }
            } else if (tecla == 9) {
                document.getElementById('listado_buscar_centro_coste').style.display = 'none';
                if (global_centroDeCoste == "" || global_centroDeCoste == undefined) {
                    $(this).val("");
                }
            } else {
                //sino ha pulsado enter sigo llenando el autofill
                global_centroDeCoste = '';
                var html = "";
                var indice = 0;
                var found = 0;
                while (found < 10 && indice < arrayCentrosDeCoste.length) {
                    var key = arrayCentrosDeCoste[indice][1].toUpperCase();
                    var name = arrayCentrosDeCoste[indice][2].toUpperCase();
                    if (key.indexOf(texto.toUpperCase()) !== -1 || name.indexOf(texto.toUpperCase()) !== -1) {
                        html += "<div class='seleccion_lista' iid=" + arrayCentrosDeCoste[indice][0] + " nombre=" + arrayCentrosDeCoste[indice][2] + " code=" + arrayCentrosDeCoste[indice][0] + " style='cursor:pointer' id='itemXCentroDeCoste" + arrayCentrosDeCoste[indice][0] + "' onclick='seleccionarCentroDeCoste(" + arrayCentrosDeCoste[indice][0] + ", \"nueva_recogida_centro_coste_nombre\")'>" + arrayCentrosDeCoste[indice][2] + "</div>";
                        found++;
                    }
                    indice++;
                }
                //ponemos las coincidencias y los mostramos
                $("#listado_buscar_centro_coste").html(html).show();
                //dotamos el comportamiento hover.
                $("div[id^='itemXCentroDeCoste']").each(function (el) {
                    $(this).hover(function () {
                        $(this).css({
                            "background-color": "#1ac1f0",
                            "color": "white"
                        });
                    },
                        function () {
                            $(this).css({
                                "background-color": "white",
                                "color": "#636365"
                            });
                        })
                });
            }
        },
        blur: function (e) {
            var hijo_tiene_foco = false;
            hijo_tiene_foco = $("#listado_buscar_centro_coste").is(":hover");

            if ((global_centroDeCoste == "" || global_centroDeCoste == undefined) && !hijo_tiene_foco) {
                $(this).val("");
                document.getElementById('listado_buscar_centro_coste').style.display = 'none';
            }
        }
    });

    global_centroDeCoste = '';
    arrayCentrosDeCoste = [];
    cargarCentrosDeCoste();
    //carga todos los centros de coste por cliente.
    function cargarCentrosDeCoste() {
        $.ajax({
            url: 'cargar_centros_de_coste.php',
            success: function (response) {
                arrayCentrosDeCoste = response;
            },
            dataType: "json"
        });
    }

    function servicioEsPalet(servicio) {
        //console.log("valor pasado:", servicio);
        var datos = {
            "servicio": servicio
        };
        $.ajax({
            url: 'comprueba_servicio_es_palet.php',
            data: datos,
            success: function (response) {
                setRecogidaIntComoPalet(response, "wz");
                setRecogidaIntComoPalet(response, "cls");
            },
            dataType: "json"
        });
    }

    //seleccion con el mouse del centro de coste
    //es el id que cogeremos la info.
    //id es la id del input que usameros 
    function seleccionarCentroDeCoste(n, id) {
        //ocultar el div de listado de sugerencias
        //llenar la caja de texto
        var found = false;
        var i = 0;
        while (found == false && i < arrayCentrosDeCoste.length) {
            if (arrayCentrosDeCoste[i][0] == n) {
                found = true;
                $("#" + id).val(arrayCentrosDeCoste[i][2]);
                global_centroDeCoste = arrayCentrosDeCoste[i][0];
                if (id == "nueva_recogida_formulario_centro_coste_nombre") {
                    $("#nueva_recogida_formulario_remitente").focus();
                    $("#listado_formulario_buscar_centro_coste").hide();
                } else if (id == "nueva_recogida_centro_coste_nombre") {
                    $("#nueva_recogida_remitente").focus();
                    $("#listado_buscar_centro_coste").hide();
                }
            }
            i++;
        }
    }

    function abrir_centros_coste(origen) {
        $('#sombra').fadeIn(100);
        var parametros = {
            "origen": origen
        }

        $.ajax({
            data: parametros,
            url: 'cargar_CC.php',
            type: 'post',
            success: function (response) {
                $("#mostrar_centros_coste").html(response);
                $('#ventana_centros_coste').delay(100);
                $('#ventana_centros_coste').fadeIn(300);
            }
        });
    }

    function seleccionar_centro_coste(indice, textBoxId) {
        var id = "";
        if (textBoxId == "listado_formulario_buscar_centros_coste") {
            id = "nueva_recogida_formulario_centro_coste_nombre";
        } else {
            id = "nueva_recogida_centro_coste_nombre";
        }


        var textoAMostrar = arrayCentrosDeCoste[indice][2];
        $("#" + id).val(textoAMostrar);
        global_centroDeCoste = arrayCentrosDeCoste[indice][0];
    }

    function setRecogidaIntComoPalet(val, o) {
        if (o == "wz") {
            if (val == true) {
                //funcion o modificacion que mostrara pantalla de palets.
                $("#infoBultosRecogidaNoPalet").hide();
                $("#nueva_recogida_servicios_complemetarios_internacional").hide();

                $("#infoBultosRecogidaSiPalet").show();
                $("#nueva_recogida_servicios_complemetariosPallet").show();
                recogidaEsPalet = true;
            } else {
                $("#infoBultosRecogidaNoPalet").show();
                $("#nueva_recogida_servicios_complemetarios_internacional").show();


                $("#infoBultosRecogidaSiPalet").hide();
                $("#nueva_recogida_servicios_complemetariosPallet").hide();
                recogidaEsPalet = false;
            }
        } else if (o == "cls") {
            infoBultosRecogidaSiPaletClasisco
            if (val == true) {
                //funcion o modificacion que mostrara pantalla de palets.
                $("#infoBultosRecogidaNoPaletClasisco").hide();
                $("#infoBultosRecogidaSiPaletClasisco").show();
                $("#nueva_recogida_servicios_complemetarios_internacional").hide();

            } else {
                $("#infoBultosRecogidaNoPaletClasisco").show();
                $("#infoBultosRecogidaSiPaletClasisco").hide();
                $("#nueva_recogida_servicios_complemetariosPallet").hide();

            }
        }
    }

    var recogida_horario1_desde1;
    var recogida_horario1_desde2;
    var recogida_horario1_hasta1;
    var recogida_horario1_hasta2;
    var recogida_horario2_desde1;
    var recogida_horario2_desde2;
    var recogida_horario2_hasta1;
    var recogida_horario2_hasta2;

    function guardaFechaHora(id) {
        recogida_horario1_desde1 = document.getElementById('nueva_recogida_horario1_desde1').value;
        recogida_horario1_desde2 = document.getElementById('nueva_recogida_horario1_desde2').value;
        recogida_horario1_hasta1 = document.getElementById('nueva_recogida_horario1_hasta1').value;
        recogida_horario1_hasta2 = document.getElementById('nueva_recogida_horario1_hasta2').value;
        recogida_horario2_desde1 = document.getElementById('nueva_recogida_horario2_desde1').value;
        recogida_horario2_desde2 = document.getElementById('nueva_recogida_horario2_desde2').value;
        recogida_horario2_hasta1 = document.getElementById('nueva_recogida_horario2_hasta1').value;
        recogida_horario2_hasta2 = document.getElementById('nueva_recogida_horario2_hasta2').value;
        //nuevaRecogidaDia;
        //nuevaRecogidaMes;
        //nuevaRecogidaAno;
        if (id == 1) {
            if (paraManana) {
                dia = $("div.redonda").html();
                if (parseInt(dia) != diaActual) {
                    $("#nueva_recogida_fecha_hora").val(nuevaRecogidaDia + "/" + nuevaRecogidaMes + "/" + nuevaRecogidaAno + " " + recogida_horario1_desde1 + ":" + recogida_horario1_desde2 + "-" + recogida_horario1_hasta1 + ":" + recogida_horario1_hasta2);
                    $("#ventana_seleccion_horario").fadeOut(400);
                    $('#sombra').fadeOut(400);
                    redias();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Advertencia',
                        text: '¡Atención! Las recogidas en Portugal deben solicitarse de un día para otro, antes de las 17:00h del dia en curso para que puedan realizarse al día siguiente.'
                    });
                }
            } else {
                $("#nueva_recogida_fecha_hora").val(nuevaRecogidaDia + "/" + nuevaRecogidaMes + "/" + nuevaRecogidaAno + " " + recogida_horario1_desde1 + ":" + recogida_horario1_desde2 + "-" + recogida_horario1_hasta1 + ":" + recogida_horario1_hasta2);
                $("#ventana_seleccion_horario").fadeOut(400);
                $('#sombra').fadeOut(400);
                redias();
            }
        } else if (id == 2) {
            if (paraManana) {
                dia = $("div.redonda").html();
                if (parseInt(dia) != diaActual) {
                    $("#nueva_recogida_formulario_fecha_hora").val(nuevaRecogidaDia + "/" + nuevaRecogidaMes + "/" + nuevaRecogidaAno + " " + recogida_horario1_desde1 + ":" + recogida_horario1_desde2 + "-" + recogida_horario1_hasta1 + ":" + recogida_horario1_hasta2);
                    $("#ventana_seleccion_horario").fadeOut(400);
                    $('#sombra').fadeOut(400);
                    redias2();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Advertencia',
                        text: '¡Atención! Las recogidas en Portugal deben solicitarse de un día para otro, antes de las 17:00h del dia en curso para que puedan realizarse al día siguiente.'
                    });
                }
            } else {
                $("#nueva_recogida_formulario_fecha_hora").val(nuevaRecogidaDia + "/" + nuevaRecogidaMes + "/" + nuevaRecogidaAno + " " + recogida_horario1_desde1 + ":" + recogida_horario1_desde2 + "-" + recogida_horario1_hasta1 + ":" + recogida_horario1_hasta2);
                $("#ventana_seleccion_horario").fadeOut(400);
                $('#sombra').fadeOut(400);
                redias2();
            }

        }
    }
    $(document).ready(function () {

        $("#nueva_recogida_formulario_pais_destino").change(function () {
            redias2();
        })


        $("#nueva_recogida_servicio").change(function () {
            if ($("#nueva_recogida_servicio option:selected").val() == "3500" || $("#nueva_recogida_servicio option:selected").val() == "3600") {

                avisarBajoCotizacion = 1;
            }
        })
        $("#nueva_recogida_formulario_servicio").change(function () {
            if ($("#nueva_recogida_formulario_servicio option:selected").val() == "3500" || $("#nueva_recogida_formulario_servicio option:selected").val() == "3600") {

                avisarBajoCotizacion = 1;
            }
        })

        $("#nueva_recogida_servicio").bind({
            change: function () {
                if ($("#nueva_recogida_servicio option:selected").val() == "3500" || $("#nueva_recogida_servicio option:selected").val() == "3600") {

                    avisarBajoCotizacion = 1;
                }
            }
        });

        $("#nueva_recogida_formulario_servicio").bind({
            change: function () {
                if ($("#nueva_recogida_formulario_servicio option:selected").val() == "3500" || $("#nueva_recogida_formulario_servicio option:selected").val() == "3600") {

                    avisarBajoCotizacion = 1;
                }
            }
        });
    })






    /**************************************************************
     *		EXTERNO DIBUJAR DIRECCIONES REMITENTE
     ***************************************************************/
    function nueva_recogida_dibujar_direcciones_externos() {
        var html = "";
        for (i = 0; i < direccionesDestino.length; i++) {


            html = html + '<div id="nueva_recogida_direccion_externo_' + direccionesDestino[i][0] + '" onclick="seleccionar_direccion_origen(' + direccionesDestino[i][0] + ', \'nueva_recogida_externo\');" style="width:225px; background:#f0f0f1; height: 100px; cursor:pointer; margin-bottom: 20px; float:left;';

            if (nuevaRecogidaIdDireccionExterno == direccionesDestino[i][0]) {
                html = html + 'border: 2px solid #1ac1f0;';
            } else {
                html = html + 'border: 2px solid #f0f0f1;';
            }

            if (i % 2 == 0) {
                html = html + 'margin-right: 20px;';
            }

            html = html + '">';
            html = html + '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>';
            html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: 180px; height: 16px; overflow: hidden;">' + direccionesDestino[i][1] + '</div>';
            html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 180px; height: 35px; overflow: hidden;">' + direccionesDestino[i][4] + ',' + direccionesDestino[i][3] + '</div>';
            html = html + '</div>';


        }
        html = html + '<div style="width:100%; float:left">Selecciona una ubicación como destino</div>';
        document.getElementById('nueva_recogida_direcciones_externos').innerHTML = html;
    }
</script>

<script>
    //funcion que mostrara el chat y carga los mensajes, si es que los hay
    var albaranChatIncidencia = "";
    var base64 = "";
    var formato = "";
    var idGestionIndice0 = "";

    function gestionar(albaran) {

        //IGDR-25 - Recuperamos info. del envío.
        var parametros = {
            "cmd": "load_recogida",
            "data": {
                "recogida": albaran
            }
        };
        $.ajax({
            url: "gestiones_controller.php",
            method: "post",
            data: parametros,
            success: function (response) {

                var html = '';
                var telefonorigen = "";
                var telefonodestino = "";
                var emailorigen = "";
                var emaildestino = "";
                var title = "";

                for (i = 0; i < response.length; i++) {

                    title = response[i].idrecogida;

                    if (response[i].referencia != "" && response[i].referencia != null) {
                        title = title + " | " + response[i].referencia;
                    }

                    if (response[i].telefonorigen != null && response[i].telefonorigen != "") {
                        telefonorigen = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + response[i].telefonorigen + `</p>`;
                        console.log("1");
                    }
                    if (response[i].telefonodestino != null && response[i].telefonodestino != "") {
                        if (response[i].movildestino != null && response[i].movildestino != "") {
                            telefonodestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + response[i].telefonodestino + ` | ` + response[i].movildestino + `</p>`;
                        } else {
                            telefonodestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + response[i].telefonodestino + `</p>`;
                        }
                    } else if (response[i].movildestino != null && response[i].movildestino != "") {
                        telefonodestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + response[i].movildestino + `</p>`;
                    }

                    if (response[i].emailorigen != null && response[i].emailorigen != "") {
                        console.log("E: " + response[i].emailorigen);
                        emailorigen = `<p><i class="fa fa-envelope" aria-hidden="true" style="color:#1AC1F0;"></i> ` + response[i].emailorigen + `</p>`;
                        console.log(emailorigen);
                    }
                    if (response[i].emaildestino != null && response[i].emaildestino != "") {
                        emaildestino = `<p><i class="fa fa-envelope" aria-hidden="true" style="color:#1AC1F0;"></i> ` + response[i].emaildestino + `</p>`;
                    }

                    html += `<div id="gestion_titulo_lector" style=" font-family:&quot;negrita&quot;; width:calc(100% - 135px); text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Recogida ` + title + `</div>
                                <div class="gestionInfoContainer" id="gestionInfoOrigen" onclick="toggleInfoContainerOrigen();">
                                    <p><span class="bold">Origen</span> ` + response[i].remitente + `</p>
                                    <div class="gestionInfoDropdown">
                                        <p><i class="fa fa-map-marker" aria-hidden="true" style="color:#1AC1F0;"></i> ` + response[i].direccionorigen + `,` + response[i].codigopostalorigen + `,` + response[i].poblacionorigen + `</p>
                                        ` + telefonorigen + `
                                        ` + emailorigen + `
                                    </div>
                                    <svg class="arrowIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#1AC1F0" class="bi bi-chevron-down" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/> </svg>
                                
                                </div>
                                <div class="gestionInfoContainer" id="gestionInfoDestino" onclick="toggleInfoContainerDestino();">
                                    <p><span class="bold">Destino</span> ` + response[i].destinatario + `</p>
                                    <div class="gestionInfoDropdown">
                                        <p><i class="fa fa-map-marker" aria-hidden="true" style="color:#1AC1F0;"></i> ` + response[i].direcciondestino + `,` + response[i].codigopostaldestino + `,` + response[i].poblaciondestino + `</p>
                                        ` + telefonodestino + `
                                        ` + emaildestino + `
                                    </div>
                                    <svg class="arrowIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#1AC1F0" class="bi bi-chevron-down" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/> </svg>
                                </div>`;

                    html += `<div onmousemove="mostrar_title('Archivar conversación', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:right;cursor:pointer; position:absolute; top:8px; right:40px;" onclick="archivar(` + response[i].idrecogida + `)">
                                    <img id="boton_archivar_gestiones" src="img/archive-vector.png" width="20">
                                </div> `
                }

                document.getElementById('cabecera_incidencias').innerHTML = html;
                $('#cabecera_incidencias .gestionInfoDropdown').css('display', 'none');

                $('#gestionInfoOrigen').mouseover(function () {
                    $('#gestionInfoOrigen .arrowIcon').css('fill', 'white');

                    if ($('#cabecera_incidencias #gestionInfoOrigen .gestionInfoDropdown').css('display') == "none") {
                        $('#gestionInfoOrigen').css("background-color", "#1AC1F0");
                        $('#gestionInfoOrigen').css("color", "white");
                    } else {
                        $('#gestionInfoOrigen').css("background-color", "transparent");
                        $('#gestionInfoOrigen').css("color", "#636365");
                    }


                });
                $('#gestionInfoOrigen').mouseleave(function () {
                    $('#gestionInfoOrigen .arrowIcon').css('fill', '#1AC1F0');
                    if ($('#cabecera_incidencias #gestionInfoOrigen .gestionInfoDropdown').css('display') == "none") {
                        $('#gestionInfoOrigen').css("background-color", "transparent");
                        $('#gestionInfoOrigen').css("color", "#636365");
                    }
                });

                $('#gestionInfoDestino').mouseover(function () {
                    $('#gestionInfoDestino .arrowIcon').css('fill', 'white');

                    if ($('#cabecera_incidencias #gestionInfoDestino .gestionInfoDropdown').css('display') == "none") {
                        $('#gestionInfoDestino').css("background-color", "#1AC1F0");
                        $('#gestionInfoDestino').css("color", "white");
                    } else {
                        $('#gestionInfoDestino').css("background-color", "transparent");
                        $('#gestionInfoDestino').css("color", "#636365");
                    }


                });
                $('#gestionInfoDestino').mouseleave(function () {
                    $('#gestionInfoDestino .arrowIcon').css('fill', '#1AC1F0');
                    if ($('#cabecera_incidencias #gestionInfoDestino .gestionInfoDropdown').css('display') == "none") {
                        $('#gestionInfoDestino').css("background-color", "transparent");
                        $('#gestionInfoDestino').css("color", "#636365");
                    }
                });

            },
            dataType: "JSON"
        });


        arrayIdMensajeActualizar = [];
        albaranChatIncidencia = albaran;
        $("#incidencias_cliente").show();
        $("#sombra").show();
        var parametros = {
            "cmd": "load_gestiones",
            "data": {
                "albaran": albaran,
                "tipo": "REC"
            }
        };
        $.ajax({
            url: "gestiones_controller.php",
            method: "post",
            data: parametros,
            success: function (response) {


                chat = response;
                var html = '';

                if (response.length > 0) {
                    for (i = 0; i < response.length; i++) {
                        //AC-107 mensajes al reves.
                        if (response[i].tipo == 'CLIENTE') {
                            html += '<div style="float:right; background:#0D7491; color:#FFF; width:80%; margin-top:15px; padding:10px; margin-right: 15px;border-radius: 10px;">';
                            if (response[i].formato_adjunto == "image/png" || response[i].formato_adjunto == "image/jpeg" || response[i].formato_adjunto == "image/gif") {
                                html += '<img height=50; style="max-width: 100%" id="imagenChat' + response[i].idMensaje + '" src="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '" /><hr><a download="imagen" href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            } else if (response[i].formato_adjunto == "application/pdf") {
                                html += '<img height=50; id="imagenChat' + response[i].idMensaje + '" src="img/typemime-pdf.png" /><hr><a download=pdfDocument href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            } else if (response[i].formato_adjunto == "application/vnd.ms-excel" || response[i].formato_adjunto == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet") {
                                html += '<img height=50; id="imagenChat' + response[i].idMensaje + '" src="img/typemime-xls.png" /><hr><a download=excelDocument href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            } else if (response[i].formato_adjunto == "application/msword" || response[i].formato_adjunto == "application/vnd.openxmlformats-officedocument.wordprocessingml.document") {
                                html += '<img height=50; id="imagenChat' + response[i].idMensaje + '" src="img/typemime-doc.png" /><hr><a download=wordDocument href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            } else if (response[i].formato_adjunto == "text/csv") {
                                html += '<img height=50; id="imagenChat' + response[i].idMensaje + '" src="img/typemime-csv.png" /><hr><a download=csvDocument href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            } else if (response[i].formato_adjunto == "text/plain") {
                                html += '<img height=50; id="imagenChat' + response[i].idMensaje + '" src="img/typemime-txt.png" /><hr><a download=txtDocument href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            }

                            html += '<div>';
                            html += response[i].texto;
                            html += '</div></div><div class="bocadillo-atc"></div>';

                            html += '<div style="float:right; width:80%; padding:5px; font-size:12px;">';
                            html += response[i].nombre + " | " + (response[i].fecha_registro.split(" ")[0]).split("-")[2] + "/" + (response[i].fecha_registro.split(" ")[0]).split("-")[1] + "/" + (response[i].fecha_registro.split(" ")[0]).split("-")[0] + " " + response[i].fecha_registro.split(" ")[1];
                            if (response[i].fecha_lectura != null) {
                                html += ` <img src="img/lectura_incidencia.png"/>`
                            }
                            html += '</div>';
                        }
                        //AC-107 mensajes al reves.
                        else if (response[i].tipo == 'ATC') {
                            html += '<div style="float:left; background:#F0F0F1; color: #636365; width:80%; margin-left: 15px; margin-top:10px; padding:10px; border-radius: 10px">';
                            if (response[i].formato_adjunto == "image/png" || response[i].formato_adjunto == "image/jpeg" || response[i].formato_adjunto == "image/gif") {
                                html += '<img height=50; style="max-width: 100%" id="imagenChat' + response[i].idMensaje + '" src="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '" /><hr><a download="imagen" href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            } else if (response[i].formato_adjunto == "application/pdf") {
                                html += '<img height=50; id="imagenChat' + response[i].idMensaje + '" src="img/typemime-pdf.png" /><hr><a download=pdfDocument href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            } else if (response[i].formato_adjunto == "application/vnd.ms-excel" || response[i].formato_adjunto == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet") {
                                html += '<img height=50; id="imagenChat' + response[i].idMensaje + '" src="img/typemime-xls.png" /><hr><a download=excelDocument href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            } else if (response[i].formato_adjunto == "application/msword" || response[i].formato_adjunto == "application/vnd.openxmlformats-officedocument.wordprocessingml.document") {
                                html += '<img height=50; id="imagenChat' + response[i].idMensaje + '" src="img/typemime-doc.png" /><hr><a download=wordDocument href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            } else if (response[i].formato_adjunto == "text/csv") {
                                html += '<img height=50; id="imagenChat' + response[i].idMensaje + '" src="img/typemime-csv.png" /><hr><a download=csvDocumentvhref="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            } else if (response[i].formato_adjunto == "text/plain") {
                                html += '<img height=50; id="imagenChat' + response[i].idMensaje + '" src="img/typemime-txt.png" /><hr><a download=txtDocument href="data:' + response[i].formato_adjunto + ';base64,' + response[i].adjunto + '">Descargar</a><br><br>'
                            }
                            html += '<div>';
                            html += response[i].texto;
                            html += '</div></div><div class="bocadillo-cliente"></div>';

                            html += '<div style="float:left; width:80%; padding:5px; font-size:12px; text-align:right;">';
                            html += response[i].nombre + " | " + (response[i].fecha_registro.split(" ")[0]).split("-")[2] + "/" + (response[i].fecha_registro.split(" ")[0]).split("-")[1] + "/" + (response[i].fecha_registro.split(" ")[0]).split("-")[0] + " " + response[i].fecha_registro.split(" ")[1];
                            if (response[i].fecha_lectura != null) {
                                html += ` <img src="img/lectura_incidencia.png"/>`
                            }
                            html += '</div>';
                        }
                        //capturamos los idmensaje que no tienen fecha de lectura.
                        if (response[i].fecha_lectura == null && response[i].tipo == "ATC") {
                            arrayIdMensajeActualizar.push(response[i].idMensaje);
                        }
                    }
                } else {
                    html = '<div class="no_messages">';
                    html += '<p>Aún no hay mensajes...</p>'
                    html += '<p style="margin-bottom:15px;">¿En qué puedo ayudarte?</p>'
                    html += '<img src="./img/gestiones_sin_mensaje.fw.png"/>'
                    html += '</div>'
                }


                //Hacemos la "lectura" de los mensajes. (si hay alguno sin leer)
                if (arrayIdMensajeActualizar.length > 0) {
                    var param = {
                        "ids": arrayIdMensajeActualizar
                    };
                    var parametros = {
                        "cmd": "save_date_readed",
                        "data": param
                    };
                    $.ajax({
                        data: parametros,
                        url: 'gestiones_controller.php',
                        type: 'post',
                        success: function (response) {
                            console.log("mensajes marcado como leidos.");
                        },
                        dataType: "JSON"
                    });
                }

                document.getElementById('mostrar_incidencias').innerHTML = html;
                document.getElementById('mostrar_incidencias').scrollTop = 9999999;
                $("#incidencias_cliente").css("z-index", "3");

                //cargamos, si existe, la puntuacion del cliente.
                var puntuacion = response[0].puntuacion;
                $("#imagen-satisfaier-1 > img").attr("src", "img/vote_unchecked_1.png");
                $("#imagen-satisfaier-2 > img").attr("src", "img/vote_unchecked_2.png");
                $("#imagen-satisfaier-3 > img").attr("src", "img/vote_unchecked_3.png");
                if (puntuacion != null && puntuacion != 0) {
                    $("#imagen-satisfaier-" + puntuacion + " > img").attr("src", "img/vote_checked_" + puntuacion + ".png");
                }

                //guardamos el id de la primera gestion
                idGestionIndice0 = response[0].idMensaje;

                //subimos el scroll
                window.scrollTo(0, 0);
            },
            dataType: "JSON"
        });
    }

    //funcion que guardara el mensaje del cliente en la bbdd.
    function nuevo_mensaje_chat_incidencias() {
        var texto = $('#texto_nueva_incidencia').text();
        $('#texto_nueva_incidencia').text("");
        var albaran = albaranChatIncidencia;

        //almenos un adjunto, no es necesario texto.
        if (texto.trim().length == 0 && base64.trim() == "") {
            Swal.fire({
                text: "Indique el texto para el nuevo mensaje."
            });
            document.getElementById('texto_nueva_incidencia').focus();
        } else {
            $('#cargando').fadeIn(100);

            var param = {
                "texto": texto,
                "albaran": albaran,
                "adjunto": base64,
                "formato": formato,
                "tipo": "REC"
            };
            var parametros = {
                "cmd": "save_new_message",
                "data": param
            };
            $.ajax({
                data: parametros,
                url: 'gestiones_controller.php',
                type: 'post',
                success: function (response) {
                    if (response[0].status == "OK") {
                        if (base64.trim() != "") {
                            uploadFile(response[0].id, albaran);
                        } else {
                            gestionar(albaran);
                            $('#cargando').fadeOut(100);
                            document.getElementById('texto_nueva_incidencia').value = '';
                            base64 = "";
                            setTimeout(() => {
                                agregaTextoEspera();
                            }, 1500);
                        }
                    } else {
                        Swal.fire({
                            text: response[0].message
                        });
                    }
                },
                dataType: "JSON"
            });
        }
    }

    function agregaTextoEspera() {
        //¡Gracias! El equipo responderá lo antes posible
        var html = "";
        html += '<div style="float:left; background:#F0F0F1; color: #636365; width:80%; margin-left: 15px; margin-top:10px; padding:10px; border-radius: 10px">';
        html += '<div>';
        html += '¡Gracias! El equipo responderá lo antes posible';
        html += '</div></div><div class="bocadillo-cliente"></div>';
        html += '<div style="float:left; width:80%; padding:5px; font-size:12px; text-align:right;">';
        html += '</div>';
        $("#mostrar_incidencias").append(html);
        document.getElementById('mostrar_incidencias').scrollTop = 9999999;
    }

    //IGDR-12
    function adjuntar() {
        $("#inputAdjunto").click();
    }

    ////IGDR-12
    //funcion codifica y averigua la extension del archivo.
    function encodeImageFileAsBase64(element) {
        var file = element.files[0];
        console.log(file);
        var extension = false;
        var tamanoMaximo = 5 * 1024 * 1024;
        var tamano = false;
        //miramos la extension
        var extensiones = ["pdf", "png", "jpg", "jpeg", "gif", "xls", "xlsx", "doc", "docx", "csv", "txt"];
        if (extensiones.includes(file.name.split('.').pop().toLowerCase())) {
            extension = true;
        } else {
            Swal.fire({
                text: "Error: formatos admitidos " + extensiones.join(",")
            });
        }

        if (file.size <= tamanoMaximo) {
            tamano = true;
            console.log("TRUEEE");
        } else {
            Swal.fire({
                text: "Error: Peso maximo del archivo " + tamanoMaximo / 1024 / 1024 + " MB"
            });
        }

        if (tamano && extension) {
            var reader = new FileReader();
            reader.onloadend = function () {
                base64 = reader.result;
                formato = file.type;
            }
            reader.readAsDataURL(file);
            $("#btn_adjuntar").attr("src", "img/adjunto2.png");
        } else {
            $("#inputAdjunto").val("");
            base64 = "";
            formato = "";
            $("#btn_adjuntar").attr("src", "img/adjunto_gris.png");
        }
    }

    //IGDR-12
    //Funcion que sube un fichero al chat.
    async function uploadFile(id, albaran) {
        let formData = new FormData();
        formData.append("file", inputAdjunto.files[0]);
        var param = {
            "id": id,
            "albaran": albaran,
            "tipo": "REC"
        };
        var parametros = {
            "cmd": "upload_file",
            "data": param
        };
        const data = JSON.stringify(parametros);
        formData.append('data', data);
        await fetch('gestiones_controller.php', {
            method: "POST",
            body: formData
        });

        gestionar(albaran);
        $('#cargando').fadeOut(100);
        document.getElementById('texto_nueva_incidencia').value = '';
        base64 = "";
        formato = "";
        $("#btn_adjuntar").attr("src", "img/adjunto_gris.png");
        $("#inputAdjunto").val("");
    }

    //IGDR-13
    //funcion que actuliza el estado de la puntuacion de una gestion.
    function cambiaPuntuacion(n) {
        var param = {
            "puntuacion": n,
            "id": idGestionIndice0
        };
        var parametros = {
            "cmd": "save_score",
            "data": param
        };
        $.ajax({
            data: parametros,
            url: 'gestiones_controller.php',
            type: 'post',
            success: function (response) {
                if (response[0].status == "OK") {
                    console.log("puntuacion guardada.");
                    gestionar(albaranChatIncidencia);
                } else {
                    Swal.fire({
                        text: response[0].message
                    });
                }
            },
            dataType: "JSON"
        });
    }

    //funcion que pregunta y archiva una conversacion.
    function archivar(idrecogida) {
        Swal.fire({
            title: '¿Seguro que desea archivar esta conversacion?',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Si',
            cancelButtonText: 'No',
        }).then((result) => {
            if (result.isConfirmed) {
                var param = {
                    "albaran": idrecogida,
                    "tipo": "REC"
                };
                var parametros = {
                    "cmd": "archive_chat",
                    "data": param
                };
                $.ajax({
                    data: parametros,
                    url: 'gestiones_controller.php',
                    type: 'post',
                    success: function (response) {

                        if (response[0].status == "OK") {
                            $('#incidencias_cliente').hide();
                            $('#sombra').hide();
                        } else {
                            Swal.fire({
                                text: response[0].message
                            });
                        }
                    },
                    dataType: "JSON"
                });
            }
        })
    }
</script>

<script>
    $(function () {
        $('input[name="fecha"]').daterangepicker({
            opens: 'center',
            "autoApply": true,
            "maxSpan": {
                "days": 31
            },
            locale: {
                "format": "DD/MM/YYYY",
                "applyLabel": "Seleccionar",
                "cancelLabel": "Cancelar",
                "daysOfWeek": [
                    "D",
                    "L",
                    "M",
                    "M",
                    "J",
                    "V",
                    "S",

                ],
                "monthNames": [
                    "Enero",
                    "Febrero",
                    "Marzo",
                    "Abril",
                    "Mayo",
                    "Junio",
                    "Julio",
                    "Agosto",
                    "Septiembre",
                    "Octubre",
                    "Noviembre",
                    "Diciembre"
                ],
                "firstDay": 1
            }
        }, function (start, end, label) {

            $("#recogidas_fecha_desde").attr("value", start.format('DD/MM/YYYY'));
            $("#recogidas_fecha_hasta").attr("value", end.format('DD/MM/YYYY'));
        });
    });

    function toggleReturnShipment(enable) {
        if (enable) {
            //form
            // $("#nueva_recogida_formulario_retorno").removeAttr("disabled", "disabled");
            // $("#nueva_recogida_formulario_retorno").removeProp("disabled", "disabled");
            // $("label[for=nueva_recogida_formulario_retorno]").css("color", "rgb(99, 99, 101)");

            //wizard
            // $("#nueva_recogida_retorno").removeAttr("disabled", "disabled");
            // $("#nueva_recogida_retorno").removeProp("disabled", "disabled");
            // $("label[for=nueva_recogida_retorno]").css("color", "rgb(99, 99, 101)");
        } else {
            // $("#nueva_recogida_formulario_retorno").attr("disabled", "disabled");
            // $("#nueva_recogida_formulario_retorno").prop("disabled", "disabled");
            // $("label[for=nueva_recogida_formulario_retorno]").css("color", "rgb(192, 192, 192)");
            // $("#nueva_recogida_formulario_retorno").prop("checked", false);

            // $("#nueva_recogida_retorno").attr("disabled", "disabled");
            // $("#nueva_recogida_retorno").prop("disabled", "disabled");
            // $("label[for=nueva_recogida_retorno]").css("color", "rgb(192, 192, 192)");
            // $("#nueva_recogida_retorno").prop("checked", false);
        }
    }

    function restoreButon(btn){
        btn.disabled = false;
        grabacionEnCurso = false;
    }
</script>