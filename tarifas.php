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
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Impackta - Facturación</title>
    <style>
        .descuento {
            font-size: 12px !important;
            color: black;
            font-weight: 400;
            font-family: 'cuerpo'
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


        #tabla_facturas_filter {
            width: calc(100% - 22px);
            margin-bottom: 20px;
        }


        #tabla_facturas_length {
            display: none;
        }


        #tabla_albaranes_curso_filter {
            width: calc(100% - 65px);
            margin-bottom: 20px;
            margin-top: -23px;
        }


        #tabla_albaranes_curso_length {
            display: none;
        }

        @media screen and (max-width: 1615px) {
            #div_configuracion_administracion {
                width: 1151px;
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
        }

        @media screen and (max-width: 1210px) {
            #div_configuracion_administracion {
                width: 754px;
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
        cargar_direcciones_habituales();
        cargarTipoPallets();
        var tipoPallet = [];
        //funcion que cargara en un array los tipos de pallet
        function cargarTipoPallets() {
            $.ajax({
                url: 'cargar_todos_palet.php',
                success: function(response) {
                    tipoPallet = response;
                },
                dataType: "json"
            });
        }

        var direccionesHabituales = new Array();
        var arrayBultosPresupuesto = new Array();
        var arrayPaletsPresupuesto = new Array();
        var temp = {};
        temp.peso = 100;
        temp.alto = 80;
        temp.tipo = "MQ";
        arrayPaletsPresupuesto.push(temp);
        var idDireccionHabitualSeleccionada = "";
        var temp = {};
        temp.peso = 1;
        temp.alto = 0;
        temp.ancho = 0;
        temp.largo = 0;
        arrayBultosPresupuesto.push(temp);
        var cp_cliente;
        var poblacion_cliente;
        var nuevaRecogidaDia = <?php echo date("d") ?>;
        var nuevaRecogidaMes = <?php echo date("m") ?>;
        var nuevaRecogidaAno = <?php echo date("Y") ?>;
        var diaActual = <?php echo date("d") ?>;
        var mesActual = <?php echo date("m") ?>;
        var anoActual = <?php echo date("Y") ?>;
        var diaSeleccionadoRecogida;
        var horaDesde1;
        var horaHasta1;
        var horaDesde2;
        var horaHasta2;

        function cambiaNumeroBultos(n) {
            if ($("#nuevo_envio_servicio option:selected").attr("subtipo").toUpperCase() == "PALETERIA") {
                if (n > arrayPaletsPresupuesto.length) {
                    for (var i = arrayPaletsPresupuesto.length; i < n; i++) {
                        var temp = {};
                        temp.peso = 100;
                        temp.alto = 80;
                        temp.tipo = "MQ";
                        arrayPaletsPresupuesto.push(temp);
                    }
                } else if (n < arrayPaletsPresupuesto.length) {
                    for (var i = arrayPaletsPresupuesto.length; i > n; i--) {
                        arrayPaletsPresupuesto.pop();
                    }
                }

                var codigoHtml = "";
                for (var i = 0; i < arrayPaletsPresupuesto.length; i++) {
                    var info = [];
                    codigoHtml += "<div id=\"lineaPalet" + i + "\" style=\"width: 100%; float: left;\">";
                    codigoHtml += "<div style=\"float:left; width:25%; font-size:12px; font-family:'negrita', 'negritaIE'; \">";
                    codigoHtml += "<div style=\"float:left; margin-top: 11px; \">Peso</div>";
                    codigoHtml += "<div style=\"float:left; font-size:10px; margin-top: 13px; margin-right: 5px;\">&nbsp;(kg)</div>";
                    codigoHtml += "<input indice='" + i + "' att='peso' class=\"input solo_numeros_decimales edicionablePalet\" type=\"number\" name=\"nuevo_presupuesto_palet_peso" + i + "\" id=\"nuevo_presupuesto_palet_peso" + i + "\" min=\"1\" style=\"width:64px; float:left; margin-top:6px\" value=" + arrayPaletsPresupuesto[i].peso + " onkeyup=\"if (event.keyCode == 13) {";
                    codigoHtml += "document.getElementById('nuevo_presupuesto_palet_alto" + i + "').focus();";
                    codigoHtml += "}\"/>";
                    codigoHtml += "</div>";
                    codigoHtml += "<div style=\"float:left; width: 25%; font-size:12px; font-family:'negrita', 'negritaIE'; \">";
                    codigoHtml += "<div style=\"float:left;margin-top: 11px;\">Alto</div>";
                    codigoHtml += "<div style=\"float:left; font-size:10px; margin-top:13px; margin-right: 5px;\">&nbsp;(cm)</div>";
                    codigoHtml += "<input indice='" + i + "' att='alto' class=\"input solo_numeros_decimales edicionablePalet\" type=\"number\" name=\"nuevo_presupuesto_palet_alto" + i + "\" id=\"nuevo_presupuesto_palet_alto" + i + "\" min=\"0\" max=\"180\" style=\"width:64px; float:left;  margin-top:6px\" value=" + arrayPaletsPresupuesto[i].alto + " />";
                    codigoHtml += "</div>";
                    for (var x = 0; x < tipoPallet.length; x++) {
                        if (parseFloat(tipoPallet[x][4]) >= parseFloat(arrayPaletsPresupuesto[i].peso) && parseFloat(tipoPallet[x][1]) >= parseFloat(arrayPaletsPresupuesto[i].alto)) {
                            info.push(tipoPallet[x]);
                        }
                    }

                    var altoMax = parseInt(info[0][1]);
                    var PesoMax = parseInt(info[0][4]);
                    codigoHtml += "<input indice='" + i + "' att='tipo' type=\"hidden\" name=\"nuevo_presupuesto_palet_tipo" + i + "\" id=\"nuevo_presupuesto_palet_tipo" + i + "\" value=" + info[0][6] + " />";
                    arrayPaletsPresupuesto[i]["tipo"] = info[0][6];
                    codigoHtml += "<div style=\"float:left; width:50%; font-size:12px; font-family:'negrita', 'negritaIE';margin-top: 8px; \">";
                    codigoHtml += "<div id=\"divInfopalet_" + i + "\" style=\"width: 200px; background-color: #f0f0f1; float: left; margin-left: 25px;padding-right:15px; padding-left: 15px; letter-spacing: 1px;\">";
                    codigoHtml += "<div id=\"divInfoPaletTitulo_" + i + "\" style=\"font-weight: 900\">" + info[0][5] + "</div>";
                    codigoHtml += "<div id=\"divInfoPaletMedidas_" + i + "\" style=\"font-size: 10px;\">120x100x" + altoMax.toFixed(0) + " Hasta " + PesoMax.toFixed(0) + "Kg</div>";
                    codigoHtml += "</div>";
                    codigoHtml += "</div>";
                    codigoHtml += "</div>";
                }
                $("#divContenidoPaletsPresupuesto").html("");
                $("#divContenidoPaletsPresupuesto").html(codigoHtml);
                $(".edicionablePalet").bind({
                    change: function(e) {
                        var indice = $(this).attr("indice");
                        var att = $(this).attr("att");
                        arrayPaletsPresupuesto[indice][att] = $(this).val();
                        var nom = "nuevo_presupuesto_palet_tipo" + indice;
                        arrayPaletsPresupuesto[indice]["tipo"] = $("#" + nom).val();
                        cambiaNumeroBultos(n);
                    },
                    blur: function(e) {
                        var indice = $(this).attr("indice");
                        var att = $(this).attr("att");
                        arrayPaletsPresupuesto[indice][att] = $(this).val();
                        var nom = "nuevo_presupuesto_palet_tipo" + indice;
                        arrayPaletsPresupuesto[indice]["tipo"] = $("#" + nom).val();
                        cambiaNumeroBultos(n);
                    }
                });
            } else {
                if (n > arrayBultosPresupuesto.length) {
                    for (var i = arrayBultosPresupuesto.length; i < n; i++) {
                        var temp = {};
                        temp.peso = 1;
                        temp.alto = 0;
                        temp.ancho = 0;
                        temp.largo = 0;
                        arrayBultosPresupuesto.push(temp);
                    }
                } else if (n < arrayBultosPresupuesto.length) {
                    for (var i = arrayBultosPresupuesto.length; i > n; i--) {
                        arrayBultosPresupuesto.pop();
                    }
                }

                var codigoHtml = "";
                for (var i = 0; i < arrayBultosPresupuesto.length; i++) {
                    codigoHtml += "<div id=\"lineaPaquete" + i + "\" style='width: 100%; float: left;overflow-y: auto;overflow-x: hidden;'>";
                    codigoHtml += "<div style=\"float:left; width:25%; font-size:12px; font-family:'negrita', 'negritaIE'; \">";
                    codigoHtml += "<div style=\"float:left; margin-top: 11px; \">Peso</div>";
                    codigoHtml += "<div style=\"float:left; font-size:10px; margin-top: 13px; margin-right: 5px;\">&nbsp;(kg)</div>";
                    codigoHtml += "<input value='" + arrayBultosPresupuesto[i].peso + "' indice='" + i + "' att='peso' class=\"input solo_numeros_decimales edicionable\" type=\"number\" name=\"nuevo_presupuesto_peso" + i + "\" id=\"nuevo_presupuesto_peso" + i + "\" min=\"1\" style=\"width:64px; float:left; margin-top:6px\" value=\"1\" onkeyup=\"if (event.keyCode == 13) {";
                    codigoHtml += "document.getElementById('nuevo_presupuesto_alto" + i + "').focus();";
                    codigoHtml += "}\"/>";
                    codigoHtml += "</div>";
                    codigoHtml += "<div style=\"float:left; width: 25%; font-size:12px; font-family:'negrita', 'negritaIE'; \">";
                    codigoHtml += "<div style=\"float:left;margin-top: 11px;\">Alto</div>";
                    codigoHtml += "<div style=\"float:left; font-size:10px; margin-top:13px; margin-right: 5px;\">&nbsp;(cm)</div>";
                    codigoHtml += "<input value='" + arrayBultosPresupuesto[i].alto + "' indice='" + i + "' att='alto' class=\"input solo_numeros_decimales edicionable\" type=\"number\" name=\"nuevo_presupuesto_alto" + i + "\" id=\"nuevo_presupuesto_alto" + i + "\" min=\"0\" style=\"width:64px; float:left;  margin-top:6px\" value=\"0\" onkeyup=\"if (event.keyCode == 13) {";
                    codigoHtml += "document.getElementById('nuevo_presupuesto_ancho" + i + "').focus();";
                    codigoHtml += "}\"/>";
                    codigoHtml += "</div>";
                    codigoHtml += "<div style=\"float:left; width:25%; font-size:12px; font-family:'negrita', 'negritaIE'; \">";
                    codigoHtml += "<div style=\"float:left;margin-top: 11px;\">Ancho</div>";
                    codigoHtml += "<div style=\"float:left; font-size:10px; margin-top:13px;;margin-right: 5px;\">&nbsp;(cm)</div>";
                    codigoHtml += "<input value='" + arrayBultosPresupuesto[i].ancho + "' indice='" + i + "' att='ancho' class=\"input solo_numeros_decimales edicionable\" type=\"number\" name=\"nuevo_presupuesto_ancho" + i + "\" id=\"nuevo_presupuesto_ancho" + i + "\" min=\"0\" style=\"width:64px; float:left;  margin-top:6px\" value=\"0\" onkeyup=\"if (event.keyCode == 13) {";
                    codigoHtml += "document.getElementById('nuevo_presupuesto_largo" + i + "').focus();";
                    codigoHtml += "}\"/>";
                    codigoHtml += "</div>";
                    codigoHtml += "<div style=\"float:left; width:25%; font-size:12px; font-family:'negrita', 'negritaIE';\">";
                    codigoHtml += "<div style=\"float:left;margin-top: 11px;\">Largo</div>";
                    codigoHtml += "<div style=\"float:left; font-size:10px; ;margin-top: 13px;;margin-right: 5px;\">&nbsp;(cm)</div>";
                    codigoHtml += "<input value='" + arrayBultosPresupuesto[i].largo + "' indice='" + i + "' att='largo' class=\"input solo_numeros_decimales edicionable\" type=\"number\" name=\"nuevo_presupuesto_largo" + i + "\" id=\"nuevo_presupuesto_largo" + i + "\" min=\"0\" style=\"width:64px; float:left; margin-top:6px\" value=\"0\"/>";
                    codigoHtml += "</div>";
                    codigoHtml += "</div>";
                }
                $("#divContenidoPaquetesPresupuesto").html("");
                $("#divContenidoPaquetesPresupuesto").html(codigoHtml);
                $(".edicionable").bind({
                    change: function(e) {
                        var indice = $(this).attr("indice");
                        var att = $(this).attr("att");
                        arrayBultosPresupuesto[indice][att] = $(this).val();
                    },
                    blur: function(e) {
                        var indice = $(this).attr("indice");
                        var att = $(this).attr("att");
                        arrayBultosPresupuesto[indice][att] = $(this).val();
                    }
                });
            }
        }

        function cargar_direcciones_habituales() {
            $('#cargando').fadeIn(100);
            $.ajax({
                url: 'cargar_direcciones_habituales.php',
                success: function(response) {
                    direccionesHabituales = response;
                    $('#cargando').fadeOut(100);
                },
                dataType: "json"
            });
        }


        function buscar_destinatario_presupuesto(buscar, origen) {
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
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_destinatario_presupuesto('" + i + "', '" + origen + "')\"><div style='float: left'>" + codigo + " - " + nombre + "</div><div style='float: left; font-size: 12px; margin-left: 15px; margin-top: 1px;'>(" + direccion + ", " + poblacion + ")</div></div>"
                            contador++;
                        }
                        i++;
                    }
                    //html = html + "<div style='padding:5px; cursor:pointer; float:left; width:calc(100% - 10px); background:#1ac1f0; color:#FFF;' onclick=\"abrir_nuevo_direccion_destino('" + origen + "')\"><div style='float: left; margin-top: 2px;'>¿No encuentras lo que buscas?</div><div style='float: right; margin-top: 2px;'>Añadir nuevo destinatario</div><div style='float: right; margin-right: 10px;'><img src='img/nuevo_3.png' width='20' height='20' /></div></div>"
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


        function seleccionar_destinatario_intro_presupuesto(buscar, origen) {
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
                    seleccionar_destinatario_presupuesto(num, origen);
                }
            }
        }


        function seleccionar_destinatario_presupuesto(num, origen) {
            $("#listado_presupuesto_buscar_destinatario").hide();
            $("#listado_presupuesto_buscar_remitente").hide();
            idDireccionHabitualSeleccionada = direccionesHabituales[num][0];
            var codigo = direccionesHabituales[num][1];
            var destinatario = direccionesHabituales[num][2];
            var direccion = direccionesHabituales[num][3];
            var poblacion = direccionesHabituales[num][4];
            var codigoPostal = direccionesHabituales[num][5];
            var telefono = direccionesHabituales[num][6];
            var email = direccionesHabituales[num][7];
            var movil = direccionesHabituales[num][8];
            var observaciones = direccionesHabituales[num][9];
            var avisoSMS = direccionesHabituales[num][10];
            var avisoEmail = direccionesHabituales[num][11];
            if (origen == "listado_presupuesto_buscar_remitente") {
                $("#nuevo_presupuesto_remitente").val(destinatario);
                $("#nuevo_presupuesto_cp_remitente").val(codigoPostal);
                $("#nuevo_presupuesto_poblacion_remitente").val(poblacion);
                $("#nuevo_presupuesto_cp_remitente").change();
            } else if (origen == "listado_presupuesto_buscar_destinatario") {
                $("#nuevo_presupuesto_destinatario").val(destinatario);
                $("#nuevo_presupuesto_cp").val(codigoPostal);
                $("#nuevo_presupuesto_poblacion").val(poblacion);
                if (avisoSMS == "N") {
                    check(false, "nuevo_envio_presupuesto_aviso_sms");
                } else {
                    check(true, "nuevo_envio_presupuesto_aviso_sms");
                }
            }


        }

        //funcion que marca o desmarca un checkbox dado
        function check(value, id) {
            if (value) {
                $("#" + id).prop("checked");
            } else {
                $("#" + id).removeProp("checked");
            }
        }

        $(document).ready(function() {
            $("input").attr("autocomplete", "nope");
            $("#fechaHoraRecogida").attr("autocomplete", "off");
            $("#nuevo_presupuesto_bultos").change(function(e) {
                cambiaNumeroBultos(this.value);
            });
            rellenarAutoValores();
            $(".edicionable").bind({
                change: function(e) {
                    var indice = $(this).attr("indice");
                    var att = $(this).attr("att");
                    arrayBultosPresupuesto[indice][att] = $(this).val();
                },
                blur: function(e) {
                    var indice = $(this).attr("indice");
                    var att = $(this).attr("att");
                    arrayBultosPresupuesto[indice][att] = $(this).val();
                }
            });
            $(".edicionablePalet").bind({
                change: function(e) {
                    var indice = $(this).attr("indice");
                    var att = $(this).attr("att");
                    arrayPaletsPresupuesto[indice][att] = $(this).val();
                },
                blur: function(e) {
                    var indice = $(this).attr("indice");
                    var att = $(this).attr("att");
                    arrayPaletsPresupuesto[indice][att] = $(this).val();
                }
            });
            $("#nuevo_presupuesto_cp_remitente").bind({
                change: function(e) {
                    if (($(this).val() == cp_cliente) && ($("#nuevo_presupuesto_poblacion_remitente").val() == poblacion_cliente)) {
                        $("#fechaHoraRecogida").hide();
                    } else {
                        $("#fechaHoraRecogida").show();
                    }
                }
            });
            $("#nuevo_presupuesto_remitente").bind({
                change: function(e) {
                    if (($("#nuevo_presupuesto_cp_remitente").val() == cp_cliente) && ($("#nuevo_presupuesto_poblacion_remitente").val() == poblacion_cliente)) {
                        $("#fechaHoraRecogida").hide();
                    } else {
                        $("#fechaHoraRecogida").show();
                    }
                }
            });
            $("#fechaHoraRecogida").bind({
                click: function(e) {
                    verSeleccionFechaHora();
                }
            });
        });
        $("#albaranes_curso_fecha_desde").datepicker({
            closeText: 'Cerrar',
            prevText: '&#x3c;Ant',
            nextText: 'Sig&#x3e;',
            currentText: 'Hoy',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
            dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
            dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
            weekHeader: 'Sm',
            dateFormat: 'dd/mm/yy',
            firstDay: 1,
            isRTL: false,
            showMonthAfterYear: false,
            yearSuffix: ''
        });
        $("#albaranes_curso_fecha_hasta").datepicker({
            closeText: 'Cerrar',
            prevText: '&#x3c;Ant',
            nextText: 'Sig&#x3e;',
            currentText: 'Hoy',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
            dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
            dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
            weekHeader: 'Sm',
            dateFormat: 'dd/mm/yy',
            firstDay: 1,
            isRTL: false,
            showMonthAfterYear: false,
            yearSuffix: ''
        });

        var poblaciones = new Array();
        var permisoConfiguracion = "<?php echo $_SESSION["permisoConfiguracion"]; ?>";
        var permisoServicios = "<?php echo $_SESSION["permisoServicios"]; ?>";


        /****************************************************************************
         CARGO TODAS LAS POBLACIONES Y LAS GUARDO EN UN ARRAY
         *****************************************************************************/
        function cargarTodasPoblaciones() {
            $.ajax({
                url: 'cargar_todas_poblaciones.php',
                success: function(response) {
                    poblaciones = response;
                },
                dataType: "json"
            });
        }

        /**************************************************************
         *			SCROLLS
         ***************************************************************/
        function menu_configuracion_administracion_scroll(margen) {

            if (margen == 0) {

                $("#menu_configuracion_administracion").animate({
                    marginLeft: "0%"
                }, 0);
                $("#boton_facturacion").css({
                    "border-radius": "5px",
                    "background-color": "#cfeefb",
                    "border": "solid 1px #1ac1f0",
                    "cursor": "pointer"
                });
                $("#boton_tarifas").css({
                    "border-radius": "5px",
                    "background-color": "transparent",
                    "border": "none",
                    "cursor": "pointer"
                });
                if ("<?php echo $_SESSION["permisoFacturacion"] ?>" == "S") {
                    cargar_facturas();
                    cargar_albaranes_curso(document.getElementById('albaranes_curso_fecha_desde').value, document.getElementById('albaranes_curso_fecha_hasta').value);
                }
                document.getElementById('menu_facturacion').style.overflow = "";
            } else if (margen == -100) {
                document.getElementById('boton_tarifas').style.background = "#148aad";
                $("#menu_configuracion_administracion").animate({
                    marginLeft: "-100%"
                }, 0);
                $("#boton_tarifas").css({
                    "border-radius": "5px",
                    "background-color": "#cfeefb",
                    "border": "solid 1px #1ac1f0",
                    "cursor": "pointer"
                });
                $("#boton_facturacion").css({
                    "border-radius": "5px",
                    "background-color": "transparent",
                    "border": "none",
                    "cursor": "pointer"
                })

            }
        }


        /**************************************************************
         *				BUSQUEDA POBLACIONES
         ***************************************************************/
        function buscar_poblacion(buscar, origen) {
            if (permiteCanlizar == true) {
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
            } else if (origen == "listado_nuevo_presupuesto_poblacion_remitente") {
                document.getElementById('nuevo_presupuesto_cp_remitente').value = codigo;
                document.getElementById('nuevo_presupuesto_poblacion_remitente').value = nombre;
                $("#nuevo_presupuesto_cp_remitente").change();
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
         *					CARGAR FACTURAS
         ***************************************************************/
        function cargar_facturas() {
            $.ajax({
                url: 'cargar_facturas.php',
                type: 'post',
                success: function(response) {

                    var table = $('#tabla_facturas').DataTable({
                        destroy: true,
                        colReorder: false,
                        scrollX: true,
                        paging: true,
                        scrollY: "calc(100vh - 450px)",
                        "lengthMenu": [
                            [50, 100, 500],
                            [50, 100, 500]
                        ],
                        "order": [
                            [0, "desc"]
                        ],
                        data: response,
                        columns: [{
                                title: "Fecha"
                            },
                            {
                                title: "Nº de Factura"
                            },
                            {
                                title: "Importe"
                            },
                            {
                                title: ""
                            }
                        ],
                        columnDefs: [{
                                type: 'dd-mm-yyyy',
                                targets: 0
                            },
                            {
                                "orderable": false,
                                targets: 3
                            }
                        ]
                    });
                },
                dataType: "json"

            });
        }



        /**************************************************************
         *							MENU FACTURAS
         ***************************************************************/

        var facturaOld = -1

        function mostrar_menu_factura(factura, md5, mes, ano, top, left) {
            if (factura != facturaOld) {
                var aleatorio = Math.floor(Math.random() * (99999999 - 1)) + 1;


                var ip = "<?php echo $_SERVER['REMOTE_ADDR']  ?>";
                var url = "<?php echo "http://" . $ip; ?>";


                if (ip == "91.126.38.178") {
                    url = "http://10.2.232.17"
                }


                if ("<?php echo $_SESSION['demo']; ?>" == 'true') {
                    md5 = '_impackta';
                }


                var html = '';
                html = html + '<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
                html = html + '<div id="menu_individual_factura_opciones" style="float:left; width:100%; background:transparent">';
                html = html + '<div onclick="window.open(\'' + url + '/facturas/' + md5 + '.pdf?ver=' + aleatorio + '\')" id="menu_individual_factura_ver" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/ver.png" width="21" height="21" /></div><div style="float:left; margin-top: 12px;">Ver</div></div>';
                html = html + '<div onclick="window.open(\'factura_detalle.php?factura=' + factura + '\')" id="menu_individual_factura_detalle" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 11px; width:30px;"><img src="img/detalle.png" width="20" height="16" /></div><div style="float:left; margin-top: 11px;">Detalle</div></div>';
                html = html + '</div>';


                top = top + 15;
                left = left - 165;


                document.getElementById('menu_individual_factura').innerHTML = html;
                document.getElementById('menu_individual_factura').style.top = top + "px";
                document.getElementById('menu_individual_factura').style.left = left + "px";

                $('#menu_individual_factura').fadeOut(0);
                $('#menu_individual_factura').fadeIn();

                facturaOld = factura;
            } else {
                $('#menu_individual_factura').fadeOut();
                facturaOld = -1;
            }
        }





        /**************************************************************
         *					CARGAR ALBARANES EN CURSO
         ***************************************************************/
        function cargar_albaranes_curso(desde, hasta) {

            var parametros = {
                "desde": desde,
                "hasta": hasta
            };

            $.ajax({
                data: parametros,
                url: 'cargar_albaranes_curso.php',
                type: 'post',
                success: function(response) {

                    const options = {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    };

                    total = Number(response[response.length - 1]).toLocaleString('es', options);
                    response.pop();

                    var table = $('#tabla_albaranes_curso').DataTable({
                        destroy: true,
                        colReorder: false,
                        scrollX: true,
                        paging: true,
                        scrollY: "calc(100vh - 590px)",
                        "lengthMenu": [
                            [50, 100, 500],
                            [50, 100, 500]
                        ],
                        "order": [
                            [0, "desc"]
                        ],
                        data: response,
                        columns: [{
                                title: "Fecha"
                            },
                            {
                                title: "Albarán"
                            },
                            {
                                title: "Referencia"
                            },
                            {
                                title: "Servicio"
                            },
                            {
                                title: "Importe"
                            }
                        ],
                        columnDefs: [{
                            type: 'dd-mm-yyyy',
                            targets: 0
                        }],
                        drawCallback: function(settings) {

                            if (!$('#total_curso').length) {
                                $("#mostrar_facturacion_albaranes_curso .dataTables_info").after("<p id='total_curso' style='text-align:right; color:#333333; display:block;'>Total importe " + total + " €</p>");
                            }
                        }
                    });
                },
                dataType: "json"

            });
        }



        function exportar_albaranes_curso(desde, hasta) {
            window.open('excel_albaranes_curso.php?desde=' + desde + '&hasta=' + hasta);
        }


        /**************************************************************
         *					CALCULAR PRESUPUESTO
         ***************************************************************/
        function calcular_presupuesto(cp, poblacion, servicio, peso, alto, ancho, largo) {
            var infoBultos = JSON.stringify(arrayBultosPresupuesto);
            var parametros = {
                "cp": cp,
                "poblacion": poblacion,
                "servicio": servicio,
                "infoBultos": infoBultos,
                "reembolso": $("#nuevo_presupuesto_reembolso").val(),
                "anticipo": $("#nuevo_presupuesto_anticipo").val(),
                "valor": $("#nuevo_presupuesto_valor_asegurado").val(),
                "retorno": $("#nuevo_envio_presupuesto_retorno").prop("checked"),
                "SMS": $("#nuevo_envio_presupuesto_aviso_sms").prop("checked"),
                "albaran": $("#nuevo_envio_presupuesto_albaran_cliente").prop("checked"),
                "sabado": $("#nuevo_envio_presupuesto_sabado").prop("checked"),
                "portesDebidos": $("#nuevo_envio_presupuesto_portes_debidos").prop("checked"),
                "gestionOrigen": $("#nuevo_envio_presupuesto_gestion_destino").prop("checked"),
                "direccion": idDireccionHabitualSeleccionada,
                "cp_remitente": $("#nuevo_presupuesto_cp_remitente").val(),
                "poblacion_remitente": $("#nuevo_presupuesto_poblacion_remitente").val(),
                "horaDesde1": horaDesde1,
                "horaHasta1": horaHasta1,
                "horaDesde2": horaDesde2,
                "horaHasta2": horaHasta2,
                "dia": nuevaRecogidaDia,
                "mes": nuevaRecogidaMes,
                "ano": nuevaRecogidaAno,
                "follow": $("#nuevo_envio_presupuesto_follow_up").prop("checked"),
                "paisOrigen": presupuestoPaisOrigen,
                "paisDestino": presupuestoPaisDestino
            };
            if ($("#nuevo_envio_servicio option:selected").attr("subtipo").toUpperCase() == "PALETERIA") {
                var array = [];
                for (var i = 0; i < arrayPaletsPresupuesto.length; i++) {
                    var existe = false;
                    var x = 0;
                    var tipo = arrayPaletsPresupuesto[i].tipo;
                    while (x < array.length && existe == false) {
                        if (tipo == array[x][0]) {
                            existe = true;
                            array[x][1] = array[x][1] + 1;
                        }
                        x = x + 1;
                    }

                    if (existe == false) {
                        var tmp = [];
                        tmp.push(tipo);
                        tmp.push(1);
                        array.push(tmp);
                    }
                }

                parametros["palet"] = JSON.stringify(array);
                parametros["peticionDespaletizar"] = $("#presupuesto_despaletizar").prop("checked");
                parametros["peticionTrampilla"] = $("#presupuesto_trampilla").prop("checked");
            }

            $.ajax({
                data: parametros,
                url: 'calcular_presupuestoV2.php',
                type: 'GET',
                success: function(response) {
                    console.log(response);
                    document.getElementById('menu_tarifas_presupuesto_respuesta').style.backgroundColor = "#FFF";
                    document.getElementById('menu_tarifas_presupuesto_respuesta').innerHTML = '';
                    if (response[0] > 0) {
                        //km
                        if (response[2] > 0) {
                            document.getElementById('menu_tarifas_presupuesto_respuesta').style.backgroundColor = "#FFC900";
                            document.getElementById('menu_tarifas_presupuesto_respuesta').innerHTML = '<div style="float:left; margin-left:10px; margin-top: 14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; margin-left:5px; margin-top: 15px;">Población con sobrecoste por kilometraje (' + response[2] + 'kms)</div>';
                        } else if (response[1].length > 0) {
                            //advertencias de palet
                            document.getElementById('menu_tarifas_presupuesto_respuesta').style.backgroundColor = "#FFC900";
                            var texto = ""
                            for (var i = 0; i < response[1].length; i++) {
                                texto += response[1][i].toString() + ", ";
                            }
                            texto = texto.substring(0, texto.length - 2);
                            document.getElementById('menu_tarifas_presupuesto_respuesta').innerHTML = '<div style="float:left; margin-left:10px; margin-top: 14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; margin-left:5px; margin-top: 15px;">Servicio/s sin precio: ' + texto + '</div>';
                        }
                        let demo = '<?php echo $_SESSION["demo"] ?>';

                        //if (demo == true || demo == 'true') {
                        //    let html = `<div>${(response[0] - (response[0] * (response[5].descuentoNacional/100))).toFixed(2)}€</div><div class="descuento">${response[0]}€ sin descuento incluido</div>`;
                        //    document.getElementById('menu_tarifas_presupuesto_precio').innerHTML = html;
                        //} else {
                        document.getElementById('menu_tarifas_presupuesto_precio').innerHTML = response[0] + "€";
                        //}
                        //document.getElementById('menu_tarifas_presupuesto_destino').innerHTML = "Destino: " + poblacion;
                        //document.getElementById('menu_tarifas_presupuesto_servicio').innerHTML = "Servicio: " + servicio;
                    } else {
                        if (response[0] == -1 || response[0] == 0) {
                            document.getElementById('menu_tarifas_presupuesto_respuesta').style.backgroundColor = "#ea7777";
                            document.getElementById('menu_tarifas_presupuesto_respuesta').innerHTML = '<div style="float:left; margin-left:10px; margin-top: 14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; margin-left:5px; margin-top: 9px; width: 300px;">No se puede calcular su presupuesto, contacte con la oficina.</div>';
                            document.getElementById('menu_tarifas_presupuesto_precio').innerHTML = "-- €";
                        } else if (response[0] == -2) {
                            document.getElementById('menu_tarifas_presupuesto_respuesta').style.backgroundColor = "#ea7777";
                            document.getElementById('menu_tarifas_presupuesto_respuesta').innerHTML = '<div style="float:left; margin-left:10px; margin-top: 14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; margin-left:5px; margin-top: 9px; width: 300px;">Debe informar de un horario para continuar con el presupuesto.</div>';
                            document.getElementById('menu_tarifas_presupuesto_precio').innerHTML = "-- €";
                        } else if (response[0] == -3) {
                            document.getElementById('menu_tarifas_presupuesto_respuesta').style.backgroundColor = "#ea7777";
                            document.getElementById('menu_tarifas_presupuesto_respuesta').innerHTML = '<div style="float:left; margin-left:10px; margin-top: 14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; margin-left:5px; margin-top: 15px; width: 300px;">Sin precio para esta zona y servicio.</div>';
                            document.getElementById('menu_tarifas_presupuesto_precio').innerHTML = "-- €";
                        } else if (response[0] == -4) {
                            document.getElementById('menu_tarifas_presupuesto_respuesta').style.backgroundColor = "#ea7777";
                            document.getElementById('menu_tarifas_presupuesto_respuesta').innerHTML = '<div style="float:left; margin-left:10px; margin-top: 14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; margin-left:5px; margin-top: 9px; width: 300px;">Debe informar los campos de origen y/o destino.</div>';
                            document.getElementById('menu_tarifas_presupuesto_precio').innerHTML = "-- €";
                        }

                    }
                },
                dataType: "json"
            });
        }


        /**************************************************************
         *						ABRIR VENTANA POBLACIONES
         ***************************************************************/
        function abrir_poblaciones(origen) {
            document.getElementById('buscar_poblacion_listado').value = "";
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
                    success: function(response) {
                        $("#mostrar_poblaciones").html(response);
                    }
                });
            }
        }

        function compruebaServico() {
            if ($("#nuevo_envio_servicio option:selected").attr("subtipo").toUpperCase() == "PALETERIA") {
                muestraOpcionPalets();
            } else {
                muestraOpcionPaquetes();
            }
        }

        function muestraOpcionPalets() {
            $("#opcionesPaleteria").show();
            $("#opcionesPaqueteria").hide();
            $("#tipoBultos").html("Palets");
            $("#nuevo_presupuesto_bultos").addClass("palet");
            $("#serviciosComplementarioPaleteriaLateral").show();
            $("#serviciosComplementarioPaqueteriaLateral").hide();
            $("#nuevo_presupuesto_bultos").val("1");
            setTimeout(function() {
                $("#nuevo_presupuesto_bultos").change();
            }, 500);
        }

        function muestraOpcionPaquetes() {
            $("#opcionesPaleteria").hide();
            $("#opcionesPaqueteria").show();
            $("#tipoBultos").html("Bultos");
            $("#nuevo_presupuesto_bultos").removeClass("palet");
            $("#serviciosComplementarioPaqueteriaLateral").show();
            $("#serviciosComplementarioPaleteriaLateral").hide();
            $("#nuevo_presupuesto_bultos").val("1");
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



    <div class="contenido">

        <div class="titulo_menu">Tarifas de servicio</div>

        <div class="xl" id="div_configuracion_administracion">
            <div style="float:left; width:100%; overflow:hidden; margin-top:20px;">
                <div id="menu_configuracion_administracion" style="float:left; width:100%">
                    <div id="menu_tarifas" style="width:100%; float:left;overflow:hidden;">

                        <?php
                        if ($_SESSION["permisoPresupuesto"] == "S") {
                        ?>
                            <div id="menu_tarifas_presupuesto">


                                <div style="float:left; width:100%; font-size:18px; font-family:'negrita', 'negritaIE';">Consulta el precio de tu envío o recogida* <span style="font-size: 10px;"></span></div>

                                <div id="menu_tarifas_presupuesto_datos">

                                    <div style="float:left; width:100%; font-size:15px; font-family:'negrita', 'negritaIE'; color: #29C1F0;margin-bottom: 10px;">¿Dónde recogemos?</div>
                                    <!--origen origen origen-->
                                    <div>
                                        <input class="input" type="text" value="ESPAÑA" id="presupuesto_pais_origen" placeholder='Pais' style="float: left; width: 337px; margin-right: 20px;" />
                                        <div id="selectorPaisespresupuesto_pais_origen"></div>
                                    </div>

                                    <input class="input" type="text" name="nuevo_presupuesto_remitente" id="nuevo_presupuesto_remitente" placeholder="Remitente" style="width: 298px; float:left;" onkeydown=" if (event.keyCode == 9) {
                                                   document.getElementById('listado_presupuesto_buscar_remitente').style.display = 'none';
                                                   }" onkeyup=" if (event.keyCode == 13) {
                                                   seleccionar_destinatario_intro_presupuesto(this.value, 'listado_presupuesto_buscar_remitente');
                                                   } else {
                                                   buscar_destinatario_presupuesto(this.value, 'listado_presupuesto_buscar_remitente');
                                                   }" />
                                    <div id="listado_presupuesto_buscar_remitente" class="listado_busquedas" style="float:left; width: 699px; margin-top:64px; max-height: 256px; overflow: auto;"></div>

                                    <input class="input_buscar" type="text" name="nuevo_presupuesto_cp_remitente" id="nuevo_presupuesto_cp_remitente" placeholder="Código Postal" style="width:110px; float:left; margin-top:15px; margin-right: 20px;" onkeyup="if (event.keyCode == 8) {
                                            document.getElementById('nuevo_presupuesto_poblacion_remitente').value = '';
                                            buscar_poblacion(this.value, 'listado_nuevo_presupuesto_poblacion_remitente');
                                            } else if (event.keyCode == 13) {
                                            seleccionar_poblacion_intro(this.value, 'listado_nuevo_presupuesto_poblacion_remitente')
                                            } else {
                                            buscar_poblacion(this.value, 'listado_nuevo_presupuesto_poblacion_remitente')
                                            }" onblur="if (document.getElementById('nuevo_presupuesto_cp_remitente').value == '') {
                                                document.getElementById('nuevo_presupuesto_poblacion_remitente').value = '';
                                                }" />

                                    <input class="input" type="text" name="nuevo_presupuesto_poblacion_remitente" id="nuevo_presupuesto_poblacion_remitente" placeholder="Poblacion" style="width:258px; float:left; margin-top:15px" readonly="readonly" />

                                    <div onmousemove="mostrar_title('Buscar población', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; margin-top:23px; margin-left: 10px; cursor:pointer;margin-right:15px;" onclick="abrir_poblaciones('listado_nuevo_presupuesto_poblacion_remitente')"><img src="img/listado.png" width="15" height="13" /></div>

                                    <div id="listado_nuevo_presupuesto_poblacion_remitente" class="listado_busquedas" style="float:left; width: 430px; margin-top: 109px;"></div>

                                    <input type="text" class="input" name="fechaHoraRecogida" id="fechaHoraRecogida" style="float:left; width: 205px; margin-top: 15px;" placeholder="Indica fecha y hora" />

                                    <!--destino destino destino-->
                                    <div style="float:left; width:100%; font-size:15px; font-family:'negrita', 'negritaIE'; color: #29C1F0;margin-bottom: 10px;margin-top: 30px;">¿Dónde enviamos?</div>

                                    <!--<div style="float:left; width:100%; font-size:12px; font-family:'negrita', 'negritaIE';">¿Dónde?</div>-->
                                    <div>
                                        <input class="input" type="text" value="ESPAÑA" id="presupuesto_pais_destino" placeholder='Pais' style="float: left; width: 337px; margin-right: 20px;" />
                                        <div id="selectorPaisespresupuesto_pais_destino"></div>
                                    </div>

                                    <input class="input" type="text" name="nuevo_presupuesto_destinatario" id="nuevo_presupuesto_destinatario" placeholder="Destinatario" style="width:298px; float:left;" onkeydown=" if (event.keyCode == 9) {
                                                   document.getElementById('listado_presupuesto_buscar_destinatario').style.display = 'none';
                                                   }" onkeyup=" if (event.keyCode == 13) {
                                                   seleccionar_destinatario_intro_presupuesto(this.value, 'listado_presupuesto_buscar_destinatario');
                                                   } else {
                                                   buscar_destinatario_presupuesto(this.value, 'listado_presupuesto_buscar_destinatario');
                                                   }" />
                                    <div id="listado_presupuesto_buscar_destinatario" class="listado_busquedas" style="float:left; width: 699px; margin-top:203px; max-height: 256px; overflow: auto;"></div>

                                    <input class="input_buscar" type="text" name="nuevo_presupuesto_cp" id="nuevo_presupuesto_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:15px; margin-right: 20px;" onkeyup="if (event.keyCode == 8) {
                                            document.getElementById('nuevo_presupuesto_poblacion').value = '';
                                            buscar_poblacion(this.value, 'listado_nuevo_presupuesto_poblacion');
                                            } else if (event.keyCode == 13) {
                                            seleccionar_poblacion_intro(this.value, 'listado_nuevo_presupuesto_poblacion')
                                            } else {
                                            buscar_poblacion(this.value, 'listado_nuevo_presupuesto_poblacion')
                                            }" onblur="if (document.getElementById('nuevo_presupuesto_cp').value == '') {
                                                document.getElementById('nuevo_presupuesto_poblacion').value = '';
                                                }" />

                                    <input class="input" type="text" name="nuevo_presupuesto_poblacion" id="nuevo_presupuesto_poblacion" placeholder="Poblacion" style="width:258px; float:left; margin-top:15px" readonly="readonly" />

                                    <div onmousemove="mostrar_title('Buscar población', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; margin-top:23px; margin-left: 10px; cursor:pointer;margin-right:15px;" onclick="abrir_poblaciones('listado_nuevo_presupuesto_poblacion')"><img src="img/listado.png" width="15" height="13" /></div>

                                    <div id="listado_nuevo_presupuesto_poblacion" class="listado_busquedas" style="float:left; width: 430px; margin-top: 248px;"></div>
                                    <div style="float:left; width:100%; font-size:15px; font-family:'negrita', 'negritaIE'; color: #29C1F0;margin-bottom: 0px;margin-top: 30px;">Servicio y bultos</div>

                                    <div style="width: 100%; float: left;">
                                        <select class="select" name="nuevo_envio_servicio" id="nuevo_envio_servicio" style="float:left; width:280px; margin-top:15px;margin-right: 20px;" onchange="compruebaServico()">

                                            <?php
                                            for ($i = 0; $i < count($servicios); $i++) {
                                            ?><option <?php if ($_SESSION["servicioPredeterminado"] == $servicios[$i][0]) { ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" subtipo="<?php echo $servicios[$i][4]; ?>" value="<?php echo $servicios[$i][0]; ?>"><?php echo $servicios[$i][1]; ?></option><?php
                                                                                                                                                                                                                                                                                                                                }
                                                                                                                                                                                                                                                                                                                                    ?>

                                        </select>
                                        <span style="float:left;margin-top: 20px; margin-right: 10px" id="tipoBultos">Bultos </span><input class="input solo_numeros_decimales" type="number" name="nuevo_presupuesto_bultos" id="nuevo_presupuesto_bultos" min="1" style="width:64px; float:left; margin-top:15px" value="1" onkeyup="if (event.keyCode == 13) {
                                                document.getElementById('nuevo_presupuesto_peso0').focus();
                                                }" />
                                    </div>
                                    <div style="float: left; width: 100%; font-weight: 900; font-family:'negrita', 'negritaIE';margin-bottom: 25px;"></div>
                                    <div style="float:left; width:100%;" id="opcionesPaqueteria">
                                        <div id="divContenidoPaquetesPresupuesto" style="width: 100%; float: left;height: 114px;overflow-y: auto;overflow-x: hidden;">
                                            <div id="lineaPaquete0" style="width: 100%; float: left;">
                                                <div style="float:left; width:25%; font-size:12px; font-family:'negrita', 'negritaIE'; ">
                                                    <div style="float:left; margin-top: 11px; ">Peso</div>
                                                    <div style="float:left; font-size:10px; margin-top: 13px; margin-right: 5px;">&nbsp;(kg)</div>
                                                    <input indice='0' att='peso' class="input solo_numeros_decimales edicionable" type="number" name="nuevo_presupuesto_peso0" id="nuevo_presupuesto_peso0" min="1" style="width:64px; float:left; margin-top:6px" value="1" onkeyup="if (event.keyCode == 13) {
                                                            document.getElementById('nuevo_presupuesto_alto0').focus();
                                                            }" />
                                                </div>

                                                <div style="float:left; width: 25%; font-size:12px; font-family:'negrita', 'negritaIE'; ">
                                                    <div style="float:left;margin-top: 11px;">Alto</div>
                                                    <div style="float:left; font-size:10px; margin-top:13px; margin-right: 5px;">&nbsp;(cm)</div>
                                                    <input indice='0' att='alto' class="input solo_numeros_decimales edicionable" type="number" name="nuevo_presupuesto_alto0" id="nuevo_presupuesto_alto0" min="0" style="width:64px; float:left;  margin-top:6px" value="0" onkeyup="if (event.keyCode == 13) {
                                                            document.getElementById('nuevo_presupuesto_ancho0').focus();
                                                            }" />
                                                </div>

                                                <div style="float:left; width:25%; font-size:12px; font-family:'negrita', 'negritaIE'; ">
                                                    <div style="float:left;margin-top: 11px;">Ancho</div>
                                                    <div style="float:left; font-size:10px; margin-top:13px;;margin-right: 5px;">&nbsp;(cm)</div>
                                                    <input indice='0' att='ancho' class="input solo_numeros_decimales edicionable" type="number" name="nuevo_presupuesto_ancho0" id="nuevo_presupuesto_ancho0" min="0" style="width:64px; float:left;  margin-top:6px" value="0" onkeyup="if (event.keyCode == 13) {
                                                            document.getElementById('nuevo_presupuesto_largo0').focus();
                                                            }" />
                                                </div>

                                                <div style="float:left; width:25%; font-size:12px; font-family:'negrita', 'negritaIE';">
                                                    <div style="float:left;margin-top: 11px;">Largo</div>
                                                    <div style="float:left; font-size:10px; ;margin-top: 13px;;margin-right: 5px;">&nbsp;(cm)</div>
                                                    <input indice='0' att='largo' class="input solo_numeros_decimales edicionable" type="number" name="nuevo_presupuesto_largo0" id="nuevo_presupuesto_largo0" min="0" style="width:64px; float:left; margin-top:6px" value="0" />
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div id="opcionesPaleteria" style="display: none;float:left; width:100%;">
                                        <div id="divContenidoPaletsPresupuesto" style="width: 100%; float: left;height: 114px;overflow-y: auto;overflow-x: hidden;">
                                            <div id="lineaPalet0" style="width: 100%; float: left;">
                                                <div style="float:left; width:25%; font-size:12px; font-family:'negrita', 'negritaIE'; ">
                                                    <div style="float:left; margin-top: 11px; ">Peso</div>
                                                    <div style="float:left; font-size:10px; margin-top: 13px; margin-right: 5px;">&nbsp;(kg)</div>
                                                    <input indice='0' att='peso' class="input solo_numeros_decimales edicionablePalet" type="number" name="nuevo_presupuesto_palet_peso0" id="nuevo_presupuesto_palet_peso0" min="1" style="width:64px; float:left; margin-top:6px" value="100" onkeyup="if (event.keyCode == 13) {
                                                            document.getElementById('nuevo_presupuesto_palet_alto0').focus();
                                                            }" />
                                                </div>

                                                <div style="float:left; width: 25%; font-size:12px; font-family:'negrita', 'negritaIE'; ">
                                                    <div style="float:left;margin-top: 11px;">Alto</div>
                                                    <div style="float:left; font-size:10px; margin-top:13px; margin-right: 5px;">&nbsp;(cm)</div>
                                                    <input indice='0' att='alto' class="input solo_numeros_decimales edicionablePalet" type="number" name="nuevo_presupuesto_palet_alto0" id="nuevo_presupuesto_palet_alto0" min="0" max="180" style="width:64px; float:left;  margin-top:6px" value="80" />
                                                </div>

                                                <div style="float:left; width:50%; font-size:12px; font-family:'negrita', 'negritaIE';margin-top: 8px; ">
                                                    <div id="divInfopalet_0" style="width: 200px; background-color: #f0f0f1; float: left; margin-left: 25px;padding-right:15px; padding-left: 15px; letter-spacing: 1px;">
                                                        <div id="divInfoPaletTitulo_0" style="font-weight: 900">Mini quarter palet</div>
                                                        <div id="divInfoPaletMedidas_0" style="font-size: 10px;">120x100x80 Hasta 100Kg</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="avisoTexto" style="margin-top: 25px;float: left; width: 100%; font-size: 11px;color: #29C1F0">*Las tarifas ofrecidas muestran envíos o recogidas tanto nacionales como internacionales y son aproximadas, según los datos proporcionados en el formulario. Para conocer el precio detallado consulta a tu equipo comercial. El importe mostrado no incluye seguro, carburante, impuestos ni otros cargos derivados de las condiciones particulares del servicio.</div>
                                </div>

                                <div style="float:left; width:410px; margin-left:40px; margin-top:20px;">
                                    <!--<div style="float:left; width:100%; font-size:12px; font-family:'negrita', 'negritaIE';background-color: #F0F0F1; padding: 5px;text-align: center;">Servicíos complementarios</div>-->
                                    <div style="float:left; width:100%; font-size:15px; font-family:'negrita', 'negritaIE'; color: #29C1F0;margin-bottom: 10px;">Extras y servicios complementarios</div>

                                    <div style="float: left; width: 100%;" id="serviciosComplementarioPaqueteriaLateral">
                                        <div id="serviciosComplementariosAbajo" style="float: left; width: 100%;">
                                            <!--<input type="checkbox" name="c_nuevo_envio_presupuesto_reembolso" id="c_nuevo_envio_presupuesto_reembolso" /><label class="label" style="float:left;padding: 0;margin-right: 5px;margin-top: 15px;" for="c_nuevo_envio_presupuesto_reembolso"></label>-->
                                            <input placeholder="Reembolso" class="input solo_numeros_decimales" type="number" name="nuevo_presupuesto_reembolso" id="nuevo_presupuesto_reembolso" min="0" style="width:104px; float:left;  margin-top:6px; margin-right: 15px;" disabled value="" onkeyup="if (event.keyCode == 13) {
                                                    document.getElementById('nuevo_presupuesto_anticipo').focus();
                                                    }" />
                                            <!--<input type="checkbox" name="c_nuevo_envio_presupuesto_anticipo" id="c_nuevo_envio_presupuesto_anticipo" /><label class="label" style="float:left;padding: 0;margin-right: 5px;margin-top: 15px;" for="c_nuevo_envio_presupuesto_anticipo"></label>-->
                                            <input placeholder="Anticipo" class="input solo_numeros_decimales" type="number" name="nuevo_presupuesto_anticipo" id="nuevo_presupuesto_anticipo" min="0" style="width:104px; float:left;  margin-top:6px; margin-right: 15px;" disabled value="" onkeyup="if (event.keyCode == 13) {
                                                    document.getElementById('nuevo_presupuesto_valor_asegurado').focus();
                                                    }" />
                                            <!--<input type="checkbox" name="c_nuevo_envio_presupuesto_valor_asegurado" id="c_nuevo_envio_presupuesto_valor_asegurado" /><label class="label" style="float:left;padding: 0;margin-right: 5px;margin-top: 15px;" for="c_nuevo_envio_presupuesto_valor_asegurado"></label>-->
                                            <input placeholder="V. Asegurado" class="input solo_numeros_decimales" type="number" name="nuevo_presupuesto_valor_asegurado" id="nuevo_presupuesto_valor_asegurado" min="0" style="width:104px; float:left;  margin-top:6px;" disabled value="" onkeyup="if (event.keyCode == 13) {
                                                    document.getElementById('botonCalcularPresupuesto').focus();
                                                    }" />
                                        </div>
                                        <div style="float:left; width:100%; margin-top:40px;">
                                            <div style="float:left; width:50%"><input type="checkbox" name="nuevo_envio_presupuesto_retorno" id="nuevo_envio_presupuesto_retorno" /><label class="label" style="width:100%;" for="nuevo_envio_presupuesto_retorno">Retorno</label></div>
                                            <div style="float:left; width:50%"><input type="checkbox" name="nuevo_envio_presupuesto_aviso_sms" id="nuevo_envio_presupuesto_aviso_sms" /><label class="label" style="width:100%;" for="nuevo_envio_presupuesto_aviso_sms">SMS en destino</label></div>
                                        </div>

                                        <div style="float:left; width:100%; margin-top:40px;">
                                            <div style="float:left; width:50%"><input type="checkbox" name="nuevo_envio_presupuesto_albaran_cliente" id="nuevo_envio_presupuesto_albaran_cliente" /><label class="label" style="width:100%;" for="nuevo_envio_presupuesto_albaran_cliente">Albarán cliente</label></div>
                                            <div style="float:left; width:50%"><input type="checkbox" name="nuevo_envio_presupuesto_sabado" id="nuevo_envio_presupuesto_sabado" /><label class="label" style="width:100%;" for="nuevo_envio_presupuesto_sabado">Sábado</label></div>
                                        </div>

                                        <div style="float:left; width:100%; margin-top:40px;">
                                            <div style="float:left;width:50%"><input type="checkbox" name="nuevo_envio_presupuesto_portes_debidos" id="nuevo_envio_presupuesto_portes_debidos" /><label class="label" style="width:100%;" for="nuevo_envio_presupuesto_portes_debidos">Portes debidos</label></div>
                                            <div style="float:left; width:50%"><input type="checkbox" name="nuevo_envio_presupuesto_gestion_destino" id="nuevo_envio_presupuesto_gestion_destino" /><label class="label" style="width:100%;" for="nuevo_envio_presupuesto_gestion_destino">Gestión en destino</label></div>
                                        </div>
                                        <div style="float:left; width:100%; margin-top:40px;">
                                            <div style="float:left;width:50%"><input type="checkbox" name="nuevo_envio_presupuesto_follow_up" id="nuevo_envio_presupuesto_follow_up" /><label class="label" style="width:100%;" for="nuevo_envio_presupuesto_follow_up">Follow up</label></div>
                                            <!--<div style="float:left; width:50%"><input type="checkbox" name="nuevo_envio_presupuesto_gestion_destino" id="nuevo_envio_presupuesto_gestion_destino" /><label class="label" style="width:100%;" for="nuevo_envio_presupuesto_gestion_destino">Gestión en destino</label></div>-->
                                        </div>
                                    </div>
                                    <div style="float: left; width: 100%; display: none" id="serviciosComplementarioPaleteriaLateral">
                                        <div style="float:left; width:100%; margin-top:60px;">
                                            <div style="float:left;width:50%"><input type="checkbox" name="presupuesto_trampilla" id="presupuesto_trampilla" /><label class="label" style="width:100%;" for="presupuesto_trampilla">Trampilla elevadora</label></div>
                                            <div style="float:left; width:50%"><input type="checkbox" name="presupuesto_despaletizar" id="presupuesto_despaletizar" /><label class="label" style="width:100%;" for="presupuesto_despaletizar">Entrega despaletizada</label></div>
                                        </div>
                                    </div>
                                    <div style="float: left; width:100%;margin-top: 56px;text-align: center;">
                                        <button class="boton" id="botonCalcularPresupuesto" onclick="calcular_presupuesto(document.getElementById('nuevo_presupuesto_cp').value, document.getElementById('nuevo_presupuesto_poblacion').value, document.getElementById('nuevo_envio_servicio').value);">Calcular</button>
                                    </div>

                                    <div id="menu_tarifas_presupuesto_bulto" style="float:left; width:100%; margin-top:10px;">&nbsp;</div>
                                    <div id="menu_tarifas_presupuesto_respuesta" style="float:left; width:100%; height:50px; margin-top:-4px; color:#FFF;">&nbsp;</div>
                                    <div id="menu_tarifas_presupuesto_precio" style="background:#f0f0f1;float:left; width:100%; font-size:36px; color:#1ac1f0; text-align:center; font-family:'negrita', 'negritaIE'; height:70px; padding-top: 20px;">-- €</div>
                                </div>
                                <!--poner bien-->

                            </div>

                        <?php
                        }
                        ?>



                        <?php
                        if ($_SESSION["permisoTarifas"] == "S") {
                        ?>

                            <div id="menu_tarifas_descargar">

                                <?php
                                //CAPTURO EL FICHERO DONDE TIENE LA TARIFA SUBIDA

                                $consulta = "SELECT c.tarifapagados, c.tarifapaleteria, c.tarifa_directo, c.tarifainternacional, 
                                    CONCAT(UCASE(LEFT(p.nombreplan, 1)), LCASE(SUBSTRING(p.nombreplan, 2))) 
                                    FROM clientes c 
                                    JOIN planes p ON p.codigoplan=c.plan_tec 
                                    WHERE c.idCliente='" . $_SESSION["idCliente"] . "'";

                                $resultEnca = mysqli_query($link, $consulta);

                                if ($pos = mysqli_fetch_array($resultEnca)) {


                                    $plan = $pos[4];


                                    if (!empty($pos[0]))
                                        $tarifa = "https://impackta.com/myImpackta/tarifas/2025/" . md5($_SESSION["idCliente"]) . ".pdf?ver=" . rand();
                                    else
                                        $tarifa = "";



                                    if (!empty($pos[1]))
                                        $tarifaPalet = "https://impackta.com/myImpackta/tarifas/2025/PN" . md5($_SESSION["idCliente"]) . ".pdf?ver=" . rand();
                                    else
                                        $tarifaPalet = "";

                                    if ($pos[2] != "")
                                        $tarifaDirecto = "https://impackta.com/myImpackta/tarifas/2025/directos2025.pdf?ver=" . rand();
                                    else
                                        $tarifaDirecto = "";

                                    if (!empty($pos[3])) {
                                        $tarifainternacional = "https://impackta.com/myImpackta/tarifas/2025/PIN" . md5($_SESSION["idCliente"]) . ".pdf?ver=" . rand();
                                        $tarifainternacionalG = "https://impackta.com/myImpackta/tarifas/2025/PING" . md5($_SESSION["idCliente"]) . ".pdf?ver=" . rand();
                                    } else {
                                        $tarifainternacional = "";
                                        $tarifainternacionalG = "";
                                    }

                                    if ($_SESSION["idCliente"] == "17170") {
                                        $tarifaLogistica = "https://impackta.com/myImpackta/tarifas/2025/L25WIDEX.pdf?ver=" . rand();
                                    } elseif ($_SESSION["idCliente"] == "60101" || $_SESSION["idCliente"] == "06422") {
                                        $tarifaLogistica = "https://impackta.com/myImpackta/tarifas/2025/L25JURA.pdf?ver=" . rand();
                                    } elseif ($_SESSION["idCliente"] == "30064") {
                                        $tarifaLogistica = "https://impackta.com/myImpackta/tarifas/2025/L25DENTSPLY.pdf?ver=" . rand();
                                    } elseif ($_SESSION["idCliente"] == "50096") {
                                        $tarifaLogistica = "https://impackta.com/myImpackta/tarifas/2025/L25WELLSPECT.pdf?ver=" . rand();
                                    } elseif ($_SESSION["idCliente"] == "50231") {
                                        $tarifaLogistica = "https://impackta.com/myImpackta/tarifas/2025/L25LABERN.pdf?ver=" . rand();
                                    } else
                                        $tarifaLogistica = "";
                                }

                                //si se trata de un usuario demo, cambiamos las url de tarifas.
                                if ($_SESSION['demo'] == "true" || $_SESSION['demo'] == true) {
                                    $link2 = new mysqli($ip, "crm2022", "#H0OxrJ8BLg3", "crm", "3308");
                                    $sql = "select urlTarifaNacional , urlTarifaInternacional from clientesusuariosdemo where idClienteDemo = ?";
                                    $sentencia = $link2->prepare($sql);
                                    $sentencia->bind_param('s', $_SESSION["idCliente"]);
                                    $sentencia->execute();
                                    $sentencia->bind_result($urlTarifaNacional, $urlTarifaInternacional);

                                    while ($sentencia->fetch()) {
                                        $tarifa = $urlTarifaNacional;
                                        $tarifainternacional = $urlTarifaInternacional;

                                        $tarifaPalet = "";
                                        $tarifaDirecto = "";
                                        $tarifaPalet = "http://area.impackta.com:8080/crm/tarifasdemo/Anexo N2124P.pdf";
                                        $tarifaDirecto = "http://area.impackta.com:8080/crm/tarifasdemo/TARIFA DIRECTOS 2024.pdf";

                                        $ip = $_SERVER['REMOTE_ADDR'];
                                        if ($ip == "91.126.38.178") {
                                            $tarifa = str_replace("https://area.impackta.com:8080", "http://10.2.232.13:8080", $tarifa);
                                            $tarifainternacional = str_replace("https://area.impackta.com:8080", "http://10.2.232.13:8080", $tarifainternacional);

                                            $tarifaPalet = str_replace("http://area.impackta.com:8080", "http://10.2.232.13:8080", $tarifaPalet);
                                            $tarifaDirecto = str_replace("http://area.impackta.com:8080", "http://10.2.232.13:8080", $tarifaDirecto);
                                        } else {
                                            $tarifa = str_replace("https://", "http://", $tarifa);
                                            $tarifainternacional = str_replace("https://", "http://", $tarifainternacional);
                                        }
                                    }
                                }
                                ?>


                                <!-- <div style="float:left; width:100%; font-size:18px; font-family:'negrita', 'negritaIE'">Tu plan</div>

                                <div style="float:left; margin-top:40px; width:100%; text-align:center;">
                                    <div class="boton" style="width:99%; padding-top: 10px;    height: 30px;" onclick="window.location.href = 'plan.php'">Plan <?php echo $plan; ?></div>
                                </div> -->


                                <div style="float:left; width:100%; font-size:18px; font-family:'negrita', 'negritaIE'; margin-top:40px;">Tus tarifas de envíos y logística</div>


                                <div style="float:left; margin-top:40px; width:100%; text-align:center;">
                                    <div class="boton" style="width:99%; padding-top: 10px;    height: 30px;" onclick="<?php if (!empty($tarifa)) { ?> window.open('<?php echo $tarifa; ?>') <?php } else { ?> Swal.fire({
                                                    text: 'No puede consultar su tarifa via web, consulte con su oficina'});<?php } ?>">Tarifa paquetería nacional</div>
                                </div>

                                <div style="float:left; margin-top:20px; width:100%; text-align:center;">
                                    <div class="boton" style="width:99%; padding-top: 10px;    height: 30px;" onclick="<?php if (!empty($tarifainternacional)) { ?> window.open('<?php echo $tarifainternacional; ?>') <?php } else { ?> Swal.fire({
                                                    text: 'No puede consultar su tarifa via web, consulte con su oficina'})<?php } ?>">Tarifa paquetería Euro Parcel</div>
                                </div>
                                <div style="float:left; margin-top:20px; width:100%; text-align:center;">
                                    <div class="boton" style="width:99%; padding-top: 10px;    height: 30px;" onclick="<?php if (!empty($tarifainternacionalG)) { ?> window.open('<?php echo $tarifainternacionalG; ?>') <?php } else { ?> Swal.fire({
                                                    text: 'No puede consultar su tarifa via web, consulte con su oficina'})<?php } ?>">Tarifa paquetería internacional Global</div>
                                </div>
                                <div style="float:left; margin-top:20px; width:100%; text-align:center;">
                                    <div class="boton" style="width:99%; padding-top: 10px;    height: 30px;" onclick="<?php if (!empty($tarifaPalet)) { ?> window.open('<?php echo $tarifaPalet; ?>') <?php } else { ?> Swal.fire({
                                                    text: 'No puede consultar su tarifa via web, consulte con su oficina'});<?php } ?>">Tarifa paletería nacional</div>
                                </div>

                                <div style="float:left; margin-top:20px; width:100%; text-align:center;">
                                    <div class="boton" style="width:99%; padding-top: 10px;    height: 30px;" onclick="<?php if (!empty($tarifaDirecto)) { ?> window.open('<?php echo $tarifaDirecto; ?>') <?php } else { ?> Swal.fire({
                                                    text: 'No puede consultar su tarifa via web, consulte con su oficina'});<?php } ?>">Tarifa directos</div>
                                </div>
                                <?php
                                if ($_SESSION["idCliente"] == "17170" || $_SESSION["idCliente"] == "60101"  || $_SESSION["idCliente"] == "06422" || $_SESSION["idCliente"] == "30064" || $_SESSION["idCliente"] == "50096" || $_SESSION["idCliente"] == "50231") {
                                ?>
                                    <div style="float:left; margin-top:20px; width:100%; text-align:center;">
                                        <div class="boton" style="width:99%; padding-top: 10px;    height: 30px;" onclick="<?php if (!empty($tarifaLogistica)) { ?> window.open('<?php echo $tarifaLogistica; ?>') <?php } else { ?> Swal.fire({
                                                            text: 'No puede consultar su tarifa via web, consulte con su oficina'});<?php } ?>">Tarifa logistica</div>
                                    </div>
                                <?php
                                }
                                ?>
                                <div style="float:left; margin-top:20px; width:100%; text-align:center;">
                                    <div class="boton" style="width:99%; padding-top: 10px;    height: 30px;" onclick="window.open('https://impackta.com/myImpackta/tarifas/2025/terms_cond2025.pdf')">Términos y condiciones</div>
                                </div>
                            </div>

                        <?php
                        }
                        ?>


                        <?php
                        if ($_SESSION["permisoPresupuesto"] == "N" && $_SESSION["permisoTarifas"] == "N") {
                        ?>
                            <div style="width:100%; float:left; text-align:center; margin-top:30px;"><img src="img/alerta3.png" width="79" height="79" /></div>
                            <div style="width:100%; float:left; text-align:center; margin-top:25px; font-family:'negrita', 'negritaIE'; font-size: 18px">No tiene permisos para acceder a esta sección</div>
                        <?php
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>


    <div id="menu_individual_factura" style="float:left; position:absolute; z-index:1; width:180px; color:#FFF; display:none;"></div>

    <?php include 'footer.php'; ?>

</body>

</html>
<script>
    cargarTodasPoblaciones();
</script>



<?php
if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I") {
?>
    <script>
        menu_configuracion_administracion_scroll(0);
        document.getElementById('boton_tarifas').onclick = "";
        document.getElementById('boton_facturacion').style.marginLeft = "";
        document.getElementById('boton_facturacion').style.width = "100%";
    </script>
<?php
}
?>

<script>
    $("#nuevo_presupuesto_reembolso").removeProp("disabled");
    $("#nuevo_presupuesto_reembolso").css({
        "background": "url('img/input_number.png') no-repeat 90% 50%",
        "cursor": "pointer"
    });
    $("#nuevo_presupuesto_anticipo").removeProp("disabled");
    $("#nuevo_presupuesto_anticipo").css({
        "background": "url('img/input_number.png') no-repeat 90% 50%",
        "cursor": "pointer"
    });
    $("#nuevo_presupuesto_valor_asegurado").removeProp("disabled");
    $("#nuevo_presupuesto_valor_asegurado").css({
        "background": "url('img/input_number.png') no-repeat 90% 50%",
        "cursor": "pointer"
    });
    $("#serviciosComplementarioPaqueteriaLateral").css("font-size", "15px");
    $("#serviciosComplementarioPaleteriaLateral").css("font-size", "15px");

    function rellenarAutoValores() {
        $.ajax({
            url: 'cargar_datos_propios.php',
            success: function(response) {
                cp_cliente = response[0];
                poblacion_cliente = response[1];
                $("#nuevo_presupuesto_cp_remitente").val(response[0]);
                $("#nuevo_presupuesto_poblacion_remitente").val(response[1]);
                $("#nuevo_presupuesto_remitente").val(response[2]);
                $("#fechaHoraRecogida").hide();
            },
            dataType: "json"
        });
    }

    function verSeleccionFechaHora() {
        $("#sombra").show();
        $('#ventana_seleccion_horario').delay(100);
        $('#ventana_seleccion_horario').fadeIn(300);
        crear_calendario(nuevaRecogidaMes, nuevaRecogidaAno);
    }

    function seleccionaFechaHora() {
        var temp1 = $("#nueva_recogida_horario1_desde1").val() + ":" + $("#nueva_recogida_horario1_desde2").val();
        var temp2 = $("#nueva_recogida_horario1_hasta1").val() + ":" + $("#nueva_recogida_horario1_hasta2").val();
        var temp3 = $("#nueva_recogida_horario2_desde1").val() + ":" + $("#nueva_recogida_horario2_desde2").val();
        var temp4 = $("#nueva_recogida_horario2_hasta1").val() + ":" + $("#nueva_recogida_horario2_hasta2").val();
        var kms = 0;
        for (var i = 0; i < poblaciones.length; i++) {
            if ((poblaciones[i][1] == $("#nuevo_presupuesto_poblacion_remitente").val()) && (poblaciones[i][2] == $("#nuevo_presupuesto_cp_remitente").val())) {
                kms = poblaciones[i][3];
            }
        }
        var error = false;
        if (temp1 == ":" || temp2 == ":") {
            Swal.fire({
                text: "Debe indicar un horario para poder continuar."
            });
            error = true;
        } else {
            if (diaActual == nuevaRecogidaDia && mesActual == nuevaRecogidaMes && anoActual == nuevaRecogidaAno) {
                //4 horas para hoy
                if (parseInt($("#nueva_recogida_horario1_hasta1").val() - $("#nueva_recogida_horario1_desde1").val()) + parseInt(($("#nueva_recogida_horario1_hasta2").val() / 60) - ($("#nueva_recogida_horario1_desde2").val() / 60)) < 4) {
                    Swal.fire({
                        text: "Debe dejar un margen horario mínimo de 4 horas"
                    });
                    error = true;
                }
            } else {
                //2 horas a futuro
                if (parseInt($("#nueva_recogida_horario1_hasta1").val() - $("#nueva_recogida_horario1_desde1").val()) + parseInt(($("#nueva_recogida_horario1_hasta2").val() / 60) - ($("#nueva_recogida_horario1_desde2").val() / 60)) < 2) {
                    Swal.fire({
                        text: "Debe dejar un margen horario mínimo de 2 horas"
                    });
                    error = true;
                }
            }
        }
        if (!error) {
            $('#ventana_seleccion_horario').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);
            diaSeleccionadoRecogida = $(".redonda").html();
            if ($("#nueva_recogida_horario1_desde1").val().toString.length == 1) {
                temp = $("#nueva_recogida_horario1_desde1").val();
                $("#nueva_recogida_horario1_desde1").val("0" + temp);
            }
            if ($("#nueva_recogida_horario1_desde2").val().toString.length == 1) {
                temp = $("#nueva_recogida_horario1_desde2").val();
                $("#nueva_recogida_horario1_desde2").val("0" + temp);
            }
            if ($("#nueva_recogida_horario1_hasta1").val().toString.length == 1) {
                temp = $("#nueva_recogida_horario1_hasta1").val();
                $("#nueva_recogida_horario1_hasta1").val("0" + temp);
            }
            if ($("#nueva_recogida_horario1_hasta2").val().toString.length == 1) {
                temp = $("#nueva_recogida_horario1_hasta2").val();
                $("#nueva_recogida_horario1_hasta2").val("0" + temp);
            }
            if ($("#nueva_recogida_horario2_desde1").val().toString.length == 1) {
                temp = $("#nueva_recogida_horario2_desde1").val();
                $("#nueva_recogida_horario2_desde1").val("0" + temp);
            }
            if ($("#nueva_recogida_horario2_desde2").val().toString.length == 1) {
                temp = $("#nueva_recogida_horario2_desde2").val();
                $("#nueva_recogida_horario2_desde2").val("0" + temp);
            }
            if ($("#nueva_recogida_horario2_hasta1").val().toString.length == 1) {
                temp = $("#nueva_recogida_horario2_hasta1").val();
                $("#nueva_recogida_horario2_hasta1").val("0" + temp);
            }
            if ($("#nueva_recogida_horario2_hasta2").val().toString.length == 1) {
                temp = $("#nueva_recogida_horario2_hasta2").val();
                $("#nueva_recogida_horario2_hasta2").val("0" + temp);
            }
            horaDesde1 = $("#nueva_recogida_horario1_desde1").val() + ":" + $("#nueva_recogida_horario1_desde2").val();
            horaHasta1 = $("#nueva_recogida_horario1_hasta1").val() + ":" + $("#nueva_recogida_horario1_hasta2").val();
            horaDesde2 = $("#nueva_recogida_horario2_desde1").val() + ":" + $("#nueva_recogida_horario2_desde2").val();
            horaHasta2 = $("#nueva_recogida_horario2_hasta1").val() + ":" + $("#nueva_recogida_horario2_hasta2").val();
            $("#fechaHoraRecogida").val(nuevaRecogidaDia + "/" + nuevaRecogidaMes + "/" + nuevaRecogidaAno + " -> (" + horaDesde1 + "-" + horaHasta1 + ")").attr("readonly");
        }
    }

    function crear_calendario(mes, ano) {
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
        if (mes == 2 && (((ano % 4 == 0) && (ano % 100 != 0)) || (ano % 400 == 0))) {
            diaMaximo = 29;
        }
        if (semana == 0) {
            semana = 7;
        }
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
                html = html + "<div style='float:left; width: 52px; margin-left:5px; ";
                if (nuevaRecogidaAno == ano && nuevaRecogidaMes == mes && nuevaRecogidaDia == d) {
                    html = html + "margin-bottom:13px;'><div class='redonda' style='background:#00C0F3; color:#FFF; text-align: center; margin-top: -2px; padding-top: 2px; height: 18px; margin-left: 14px;'>" + d + "</div>";
                } else if (anoActual == ano && mesActual == mes && diaActual == d) {
                    html = html + "margin-bottom:18px;'><div style='cursor:pointer; color:#1ac1f0; width: 100%; text-align: center; float:left;' onclick='nuevaRecogidaDia = " + d + "; nuevaRecogidaMes = " + mes + "; nuevaRecogidaAno = " + ano + "; crear_calendario(" + mes + "," + ano + ");'>" + d + "</div>";
                } else if ((anoActual < ano) || (anoActual == ano && mesActual < mes) || (anoActual == ano && mesActual == mes && diaActual <= d)) {
                    html = html + "margin-bottom:18px;'><div style='cursor:pointer; width: 100%; text-align: center; float:left;' onclick='nuevaRecogidaDia = " + d + "; nuevaRecogidaMes = " + mes + "; nuevaRecogidaAno = " + ano + "; crear_calendario(" + mes + "," + ano + ");'>" + d + "</div>";
                } else {
                    html = html + "margin-bottom:18px;'><div style='width: 100%; color:#969696; text-align: center; float:left;'>" + d + "</div>";
                }
                html = html + "</div>";
            } else {
                diaSemana = diaSemana + 1;
                html = html + "<div style='float:left; width: 52px; color:#000; margin-left:5px;  margin-bottom:5px;'>&nbsp;</div>";
            }
        }
        document.getElementById('mostrar_calendario').innerHTML = html;
    }


    function cargarTodosPaises() {
        $.ajax({
            url: 'cargar_todos_paises.php',
            success: function(response) {
                arrayPaises = response;
            },
            dataType: "json"
        });
    }

    var arrayPaises = [];
    var presupuestoPaisOrigen = "ESPAÑA";
    var presupuestoPaisDestino = "ESPAÑA"
    var permiteCanlizar = true;
    cargarTodosPaises();
    $("#presupuesto_pais_origen").bind({
        keyup: function(e) {
            if (e.keyCode != 13) {
                $("#selectorPaisespresupuesto_pais_origen").html("")
                    .css({
                        "position": "absolute",
                        "float": "left",
                        "border": "1px solid #1ac1f0",
                        "width": "357px",
                        "background": "white",
                        "margin-top": "57px"
                    })
                    .show();
                var i = 0;
                var aciertos = 0;
                var texto = $(this).val().toUpperCase();
                while (aciertos < 10 && i < (arrayPaises.length) - 1) {
                    var pais = arrayPaises[i][0];
                    if (pais.indexOf(texto) >= 0) {
                        $("#selectorPaisespresupuesto_pais_origen").append("<div style='cursor:pointer; padding: 5px;' id='fpais" + i + "' onclick='seleccionarPais(\"" + pais + "\", \"presupuesto_pais_origen\");'>" + pais + "</div>");
                        $("#fpais" + i).bind({
                            mousedown: function(e) {
                                //paisAnterior = nuevoEnvioPais;
                                presupuestoPaisOrigen = $(this).html();
                                consultarServiciosDisponibles($(this).html(), 0, $("#nuevo_presupuesto_cp_remitente").val(), "nuevo_envio_servicio");
                            }
                        });
                        $("#fpais" + i).hover(
                            function(e) {
                                $(this).css({
                                    "background": "#1ac1f0",
                                    "color": "#FFF"
                                });
                            },
                            function(e) {
                                $(this).css({
                                    "background": "#FFF",
                                    "color": "#636365"
                                });
                            });
                        i++;
                        aciertos++;
                    } else {
                        i++;
                    }
                }
                //si no hay aciertos no muestro el div
                if (aciertos <= 0) {
                    $("#selectorPaisespresupuesto_pais_origen").html("").hide();
                }
            } else {
                //capturo todos los elementos que cuelgan de la lista.
                var elementos = $("#selectorPaisespresupuesto_pais_origen").find("div[id^='fpais']");
                //obtengo el numero.
                var num = elementos.length;
                console.log(num, elementos);
                //si solo hay uno y enter  lo pongo
                if (num == 1) {
                    seleccionarPais(elementos[0].innerText, "presupuesto_pais_origen");
                    presupuestoPaisOrigen = elementos[0].innerText;
                    setTimeout(function() {
                        //consultarServiciosDisponibles($("#presupuesto_pais_origen").val(), 0, $("#nuevo_envio_formulario_cp_destino").val(), "nuevo_envio_formulario_servicio");
                        consultarServiciosDisponibles(presupuestoPaisOrigen, 0, $("#nuevo_presupuesto_cp_remitente").val(), "nuevo_envio_servicio");
                    }, 100);
                }
            }
        }
    });
    $("#presupuesto_pais_destino").bind({
        keyup: function(e) {
            if (e.keyCode != 13) {
                $("#selectorPaisespresupuesto_pais_destino").html("")
                    .css({
                        "position": "absolute",
                        "float": "left",
                        "border": "1px solid #1ac1f0",
                        "width": "357px",
                        "background": "white",
                        "margin-top": "190px"
                    })
                    .show();
                var i = 0;
                var aciertos = 0;
                var texto = $(this).val().toUpperCase();
                while (aciertos < 10 && i < (arrayPaises.length) - 1) {
                    var pais = arrayPaises[i][0];
                    if (pais.indexOf(texto) >= 0) {
                        $("#selectorPaisespresupuesto_pais_destino").append("<div style='cursor:pointer; padding: 5px;' id='fpais" + i + "' onclick='seleccionarPais(\"" + pais + "\", \"presupuesto_pais_destino\");'>" + pais + "</div>");
                        $("#fpais" + i).bind({
                            mousedown: function(e) {
                                //paisAnterior = nuevoEnvioPais;
                                presupuestoPaisDestino = $(this).html();
                                consultarServiciosDisponibles($(this).html(), 0, $("#nuevo_presupuesto_cp").val(), "nuevo_envio_servicio");
                            }
                        });
                        $("#fpais" + i).hover(
                            function(e) {
                                $(this).css({
                                    "background": "#1ac1f0",
                                    "color": "#FFF"
                                });
                            },
                            function(e) {
                                $(this).css({
                                    "background": "#FFF",
                                    "color": "#636365"
                                });
                            });
                        i++;
                        aciertos++;
                    } else {
                        i++;
                    }
                }
                //si no hay aciertos no muestro el div
                if (aciertos <= 0) {
                    $("#selectorPaisespresupuesto_pais_destino").html("").hide();
                }
            } else {
                //capturo todos los elementos que cuelgan de la lista.
                var elementos = $("#selectorPaisespresupuesto_pais_destino").find("div[id^='fpais']");
                //obtengo el numero.
                var num = elementos.length;
                console.log(num, elementos);
                //si solo hay uno y enter  lo pongo
                if (num == 1) {
                    seleccionarPais(elementos[0].innerText, "presupuesto_pais_destino");
                    presupuestoPaisDestino = elementos[0].innerText;
                    setTimeout(function() {
                        consultarServiciosDisponibles(presupuestoPaisDestino, 0, $("#nuevo_presupuesto_cp").val(), "nuevo_envio_servicio");
                    }, 100);
                }
            }
        }
    });

    function seleccionarPais(nombrePais, idTextbox) {
        var id = "selectorPaises" + idTextbox;
        $("#" + idTextbox).val(nombrePais.toUpperCase());
        $("#" + id).hide();
        //SI EL PAIS NO ES ESPAÑA O PORTUGAL O ANDORRA NO CANALIZAR Y PERMITIR LA EDICION DEL CAMPO POBLACION
        //SI ES NACIONAL BLOQUEO LA EDICION DEL CP Y POBLACION
        if (nombrePais.toUpperCase() == "ESPAÑA" || nombrePais.toUpperCase() == "ANDORRA") {
            //lo bloque y permito canalizar
            if (idTextbox == "presupuesto_pais_destino") {
                $("#nuevo_presupuesto_poblacion").attr("readonly", "readonly");
            } else if (idTextbox == "presupuesto_pais_origen") {
                $("#nuevo_presupuesto_poblacion_remitente").attr("readonly", "readonly");
            }

            //CANALIZAMOS    
            permiteCanlizar = true

            //MOSTRAMOS LOS SERVICIOS ADICIONALES
            tachaServicios(0);
        } else if (nombrePais.toUpperCase() == "PORTUGAL") {
            if (idTextbox == "presupuesto_pais_destino") {
                $("#nuevo_presupuesto_poblacion").attr("readonly", "readonly");
            } else if (idTextbox == "presupuesto_pais_origen") {
                $("#nuevo_presupuesto_poblacion_remitente").attr("readonly", "readonly");
            }

            //CANALIZAMOS    
            permiteCanlizar = true

            //MOSTRAMOS LOS SERVICIOS ADICIONALES
            tachaServicios(0);
            //limpiamos el campo de servicios
            $('#nuevo_envio_servicio option').remove();
            //lo rellenamos con los nacionales.

            $("#nuevo_envio_servicio").append("<option onmousedown='$(\"#nuevo_envio_formulario_referencia\").focus();' style='background:#1ac1f0; color:#FFF' subtipo='paqueteria' value='48P'>PORTUGAL 24-72 HORAS</option>");
            $("#nuevo_envio_servicio option[value='48P']").prop("selected", "selected");
        } else {
            //puede escribir y no canaliza
            if (idTextbox == "presupuesto_pais_destino") {
                $("#nuevo_presupuesto_poblacion").removeAttr("readonly");
            } else if (idTextbox == "presupuesto_pais_origen") {
                $("#nuevo_presupuesto_poblacion_remitente").removeAttr("readonly");
            }

            //NO CANALIZAMOS
            permiteCanlizar = false;
            //OCULTAMOS LOS SERVICIOS ADICIONALES
            tachaServicios("internacional");
        }
    }

    //funcion que nos dara los servicios disponibles para un pais y un cp

    function consultarServiciosDisponibles(pais, tipo, cp, campo) {
        tipo = 0;
        if (pais.toUpperCase() == "ESPAÑA" || pais.toUpperCase() == "ANDORRA") {
            if ((presupuestoPaisOrigen != "ESPAÑA" && presupuestoPaisOrigen != "ANDORRA" && presupuestoPaisOrigen != "PORTUGAL") || (presupuestoPaisDestino != "ESPAÑA" && presupuestoPaisDestino != "ANDORRA" && presupuestoPaisDestino != "PORTUGAL")) {
                //No cargo servicios nacionales!
            } else {
                if (campo == "nuevo_envio_servicio") {
                    //limpiamos el campo de servicios
                    $('#' + campo + ' option').remove();
                    //lo rellenamos con los nacionales.
                    var arrayTemp = JSON.parse(JSON.stringify(<?php echo json_encode($servicios); ?>));
                    for (var i = 0; i < arrayTemp.length; i++) {
                        $("#" + campo).append("<option onmousedown='$(\"#nuevo_envio_formulario_referencia\").focus();' style='background:#1ac1f0; color:#FFF' subtipo=" + arrayTemp[i][4] + " value='" + arrayTemp[i][0] + "'>" + arrayTemp[i][1] + "</option>");
                    }
                    var idpredeterminado = '<?php echo $_SESSION["servicioPredeterminado"]; ?>';
                    $("#" + campo + " option[value='" + idpredeterminado + "']").prop("selected", "selected");
                }
            }
        } else if (pais.toUpperCase() == "PORTUGAL") {
            if (idTextbox == "presupuesto_pais_destino") {
                $("#nuevo_presupuesto_poblacion").attr("readonly", "readonly");
            } else if (idTextbox == "presupuesto_pais_origen") {
                $("#nuevo_presupuesto_poblacion_remitente").attr("readonly", "readonly");
            }

            //CANALIZAMOS    
            permiteCanlizar = true

            //MOSTRAMOS LOS SERVICIOS ADICIONALES
            tachaServicios(0);
            //limpiamos el campo de servicios
            $('#nuevo_envio_servicio option').remove();
            //lo rellenamos con los nacionales.

            $("#nuevo_envio_servicio").append("<option onmousedown='$(\"#nuevo_envio_formulario_referencia\").focus();' style='background:#1ac1f0; color:#FFF' subtipo='paqueteria' value='48P'>PORTUGAL 24-72 HORAS</option>");
            $("#nuevo_envio_servicio option[value='48P']").prop("selected", "selected");
        } else {
            var param = {
                "pais": pais,
                "cp": cp
            };
            $.ajax({
                url: 'servicios_internacionales.php',
                data: param,
                type: 'POST',
                success: function(response) {
                    //vaciamos el select de los sevicios
                    $('#' + campo + ' option').remove();
                    //lo rellenamos con los internacionales, que pueden ser de pallet o paqueteria.
                    for (var i = 0; i < response.length; i++) {
                        if (response[i]["tipo"] == "paleteria") {
                            //nada de momento no hay tarifas de paleteria internacional    
                        } else {
                            $("#" + campo).append("<option onmouseup='toggleActivacionBultos(\"" + response[i]['idservicioimpackta'] + "\")' onclick='toggleActivacionBultos(\"" + response[i]['idservicioimpackta'] + "\")' style='background:#1ac1f0; color:#FFF' tipo='internacional' subtipo='" + response[i]["tipo"] + "' zonaInt='" + response[i]["zonaimpackta"] + "' value='" + response[i]["idservicioimpackta"] + "'>" + response[i]["nombre servicio"] + "</option>");
                        }
                    }

                    var idpredeterminadoInternacional = '<?php echo $_SESSION["servicioInternacionalPredeterminado"]; ?>';
                    $("#nuevo_envio_servicio option[value='" + idpredeterminadoInternacional + "']").prop("selected", "selected");
                    $("#nuevo_envio_servicio").bind({
                        change: function(e) {
                            toggleActivacionBultos();
                        }
                    })

                },
                dataType: "json"
            });
        }
    }

    function tachaServicios(codigo) {
        //dejo seleccionar los servicios complemtentarios
        if (codigo == 0) {
            $("#serviciosComplementarioPaqueteriaLateral").find("input").each(function() {
                $(this).removeAttr('disabled');
            });
            $("#nuevo_presupuesto_bultos").removeProp("readonly");
            $("#nuevo_presupuesto_bultos").change();
        }
        //NO dejo seleccionar los servicios complementarios.
        else if (codigo == 'internacional') {
            $("#serviciosComplementarioPaqueteriaLateral").find("input").each(function() {
                $(this).attr('disabled', 'disabled');
            });
            $("#nuevo_envio_presupuesto_follow_up").removeAttr('disabled');
            $("#nuevo_presupuesto_bultos").val("1").prop("readonly", "readonly");
            $("#nuevo_presupuesto_bultos").change();
        }
    }

    function toggleActivacionBultos() {
        var idServicio = $("#nuevo_envio_servicio option:selected").val();
        if (idServicio != "3300" && idServicio != "3400") {
            $("#nuevo_presupuesto_bultos").removeProp("readonly");
        } else {
            $("#nuevo_presupuesto_bultos").val("1").prop("readonly", "readonly");
        }
        $("#nuevo_presupuesto_bultos").change();
    }

    $(document).ready(function() {
        menu_configuracion_administracion_scroll(0);


        $(document).click(function(e) {
            if (document.getElementById('menu_individual_factura').style.display == "none") {} else {
                if (e.target.id != 'boton_mostrar_menu_individual_factura' && e.target.id != 'menu_individual_factura' && e.target.id != 'menu_individual_factura_opciones' && e.target.id != 'menu_individual_factura_ver' && e.target.id != 'menu_individual_factura_detalle') {
                    $('#menu_individual_factura').fadeOut();
                    facturaOld = -1;
                }
            }
        });


        $("#albaranes_curso_fecha_desde").datepicker({
            closeText: 'Cerrar',
            prevText: '&#x3c;Ant',
            nextText: 'Sig&#x3e;',
            currentText: 'Hoy',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
            ],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
            dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
            dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
            weekHeader: 'Sm',
            dateFormat: 'dd/mm/yy',
            firstDay: 1,
            isRTL: false,
            showMonthAfterYear: false,
            yearSuffix: ''
        });
        $("#albaranes_curso_fecha_hasta").datepicker({
            closeText: 'Cerrar',
            prevText: '&#x3c;Ant',
            nextText: 'Sig&#x3e;',
            currentText: 'Hoy',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
            ],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
            dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
            dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
            weekHeader: 'Sm',
            dateFormat: 'dd/mm/yy',
            firstDay: 1,
            isRTL: false,
            showMonthAfterYear: false,
            yearSuffix: ''
        });
    })
</script>