<?php
error_reporting(0);
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
?>




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>


    <style>
        .mensajeUser {
            cursor: pointer;
        }

        .parcelshopInfo p {
            margin-bottom: 5px;
            margin-top: 0px;
        }

        .x-html-name1 {
            font-weight: bold;
        }

        .parcelshopOpeningHours {
            margin-top: 20px;
        }
    </style>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <script type="text/javascript" charset="utf-8">
        var miTable;
        $(document).ready(function() {
            var xx = $("#tabla_albaranes > thead > tr > th").length;
            var n = 3;
            var nn = 15;
            var nnn = 6;
            if (xx == 19) {
                n = 4;
                nn = 18;
                nnn = 9;
            }
            console.log(nnn);
            $.fn.dataTable.moment('DD-MM-YYYY HH:mm');

            miTable = $('#tabla_albaranes').DataTable({
                paging: false,
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    leftColumns: 0,
                    leftColumns: 1,
                    rightColumns: 1
                },
                "order": [
                    [n, "desc"]
                ], //ordena la busqueda por la fecha
                columnDefs: [{
                        type: 'dd-mm-yyyy',
                        targets: nnn
                    },
                    {
                        targets: nn,
                        "orderable": false
                    },
                    {
                        targets: 0,
                        "orderable": false
                    },
                    {
                        targets: 1,
                        "orderable": false
                    }

                ],

                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    //mirarMensajesPendientes;
                },
                "initComplete": function(settings, json) {
                    //mirarMensajesPendientes;
                }
            });

            $(document).click(function(e) {
                if (document.getElementById('menu_individual_albaran').style.display == "none") {} else {
                    if (e.target.id != 'boton_mostrar_menu_individual_albaran' && e.target.id != 'menu_individual_albaran' && e.target.id != 'menu_individual_albaran_opciones' && e.target.id != 'menu_individual_albaran_editar' && e.target.id != 'menu_individual_albaran_eliminar' && e.target.id != 'menu_individual_albaran_etiqueta' && e.target.id != 'menu_individual_albaran_enviar_seguimiento' && e.target.id != 'menu_individual_albaran_movilidad' && e.target.id != 'menu_individual_albaran_pod' && e.target.id != 'menu_individual_albaran_albaran_cliente' && e.target.id != 'menu_individual_albaran_copiar_url_seguimiento' && e.target.id != 'menu_individual_albaran_seguimiento' && e.target.id != 'boton_mostrar_menu_acciones_masivas') {
                        $('#menu_individual_albaran').fadeOut();
                        albaranOld = 0;
                    }
                }

                if (document.getElementById('menu_acciones_masivas').style.display == "none") {} else {
                    if (e.target.id != 'menu_masivo_etiqueta_zebra' && e.target.id != 'menu_masivo_etiqueta_pdf' && e.target.id != 'menu_masivo_eliminar' && e.target.id != 'menu_masivo_etiqueta_apli' && e.target.id != 'menu_masivo_pod' && e.target.id != 'boton_mostrar_menu_acciones_masivas') {
                        $('#menu_acciones_masivas').fadeOut();
                    }
                }

                //console.log(e.target.id);
            });
        });

        /***********************************************************************
         *      ZEBRA - MAC 2020/12/15                                         *
         ***********************************************************************       
         */
        function imprimir_zpl_zebra(albaran, ruta) {
            //debugger;
            var param = {
                "albaran": albaran,
                "modo": "ZPL_JSON",
                "nota": "mac"
            };
            $.ajax({
                data: param,
                url: 'etiquetaGLS.php',
                type: 'get',
                success: function(response) {
                    if (response.tipo == "url") {
                        //window.open(response.url);
                    } else {
                        writeToSelectedPrinter(response.datos);
                    }

                },
                dataType: 'JSON'
            });
        }

        /***********************************************************************
         *      ZEBRA - MAC 2021/11/16  (internacional)                         *
         ************************************************************************
         */
        function imprimir_zpl_zebra_int(albaran, ruta) {
            //debugger;
            var param = {
                "albaran": albaran,
                "ruta": ruta
            };
            $.ajax({
                data: param,
                url: 'etiqueta_envio_int_zpl.php',
                type: 'get',
                success: function(response) {
                    if (response.tipo == "url") {
                        window.open(response.url);
                    } else {
                        writeToSelectedPrinter(response.datos);
                    }

                },
                dataType: 'JSON'
            });
        }
        /***********************************************************************
         *     FIN ZEBRA - MAC 2020/12/15                                         *
         ***********************************************************************       
         */

        /**************************************************************
         *          FRANC 05/06/20 ETIQUETA APLI
         ***************************************************************/

        var albaranApli = 0;
        var permiso_apli = "<?php echo $_SESSION["etiqueta_apli"]; ?>";
        var es_mac = "<?php echo $_SESSION["mac_os"]; ?>";

        function imprimir_etiqueta(albaran, idTrafico = 0, ruta = 6, internacional = false, forzarapli = false) {


            if (idTrafico == 0) {
                if (permiso_apli == "1" || forzarapli == true) {
                    $('#sombra').fadeIn(100);
                    $('#ventana_apli').delay(100);
                    $('#ventana_apli').fadeIn(300);

                    albaranApli = albaran;
                } else {
                    if (ruta == 6) {
                        if (internacional == false) {
                            if (parseInt(es_mac) == 1) {
                                var param = {
                                    "albaran": albaran,
                                    "modo": "ZPL_JSON",
                                    "nota": "mac"
                                };
                                $.ajax({
                                    data: parametros,
                                    url: 'etiquetaGLS.php',
                                    type: 'get',
                                    success: function(response) {
                                        if (response.tipo == "url") {
                                            //window.open(response.url);
                                        } else {
                                            writeToSelectedPrinter(response.datos);
                                        }
                                    },
                                    dataType: "json"
                                });
                            } else {
                                window.open('etiquetaGLS.php?albaran=' + albaran);
                            }

                        } else {
                            if (parseInt(es_mac) == 1) {
                                var param = {
                                    "albaran": albaran,
                                    "modo": "ZPL_JSON",
                                    "nota": "mac"
                                };
                                $.ajax({
                                    data: parametros,
                                    url: 'etiquetaGLS.php',
                                    type: 'get',
                                    success: function(response) {
                                        if (response.tipo == "url") {
                                            //window.open(response.url);
                                        } else {
                                            writeToSelectedPrinter(response.datos);
                                        }
                                    },
                                    dataType: "json"
                                });
                            } else {
                                window.open('etiqueta_envio_int.php?key=impackta&pass=1524&alb=' + albaran);
                            }
                        }
                    } else if (ruta == 4 || ruta == 5) {
                        if (parseInt(es_mac) == 1) {
                            var param = {
                                "albaran": albaran,
                                "modo": "ZPL_JSON",
                                "nota": "mac"
                            };
                            $.ajax({
                                data: parametros,
                                url: 'etiquetaGLS.php',
                                type: 'get',
                                success: function(response) {
                                    if (response.tipo == "url") {
                                        //window.open(response.url);
                                    } else {
                                        writeToSelectedPrinter(response.datos);
                                    }
                                },
                                dataType: "json"
                            });
                        } else {
                            window.open('etiquetaGLS.php?albaran=' + albaran);
                        }
                    }
                }
            } else {
                var parametros = {
                    "idTrafico": idTrafico
                };

                $.ajax({
                    data: parametros,
                    url: 'trafico_albaranes_apli.php',
                    type: 'post',
                    success: function(response) {

                        albaranApli = '';


                        for (i = 0; i < response.length; i++) {
                            albaranApli = albaranApli + response[i] + ";";
                        }

                        $('#sombra').fadeIn(100);
                        $('#ventana_apli').delay(100);
                        $('#ventana_apli').fadeIn(300);

                    },
                    dataType: "json"
                });
            }

        }


        function etiqueta_apli(inicio) {
            if (typeof bultosAgregados == "undefined") {
                window.open('etiqueta_apli.php?albaranes=' + albaranApli + "&inicio=" + inicio);
            } else {
                window.open('etiqueta_apli.php?bultosAgregados=' + bultosAgregados + '&bultosOriginales=' + bultosOriginales + '&albaranes=' + albaranApli + "&inicio=" + inicio);
            }

            $('#ventana_apli').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);
        }



        //***************************************************************

        //AC-23/AC-39
        function mostrar_menu_masivo(top, left) {
            var html = "";
            //AC-119/AC-133
            html += '<div onclick="accion_masiva(\'eliminar\')" id="menu_masivo_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Eliminar Seleccionados</div></div>';
            html = html + '<div onclick="accion_masiva(\'zebra\');" id="menu_masivo_etiqueta_zebra"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra</div></div>';
            html = html + '<div onclick="accion_masiva(\'pdf\');" id="menu_masivo_etiqueta_pdf"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta PDF</div></div>';
            html = html + '<div onclick="accion_masiva(\'apli\');" id="menu_masivo_etiqueta_apli"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta A4 (4etiq)</div></div>';
            html = html + '<div onclick="accion_masiva(\'pod\')" id="menu_masivo_pod" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/pod.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver POD</div></div>';
            //html = html + '</div>';

            top = top + 15;
            left = left - 165;

            document.getElementById('menu_acciones_masivas').innerHTML = html;
            document.getElementById('menu_acciones_masivas').style.top = top + "px";
            document.getElementById('menu_acciones_masivas').style.left = left + "px";

            $('#menu_acciones_masivas').toggle();
        }

        //GI-81
        //maximo 25 albaranes seleccionados.
        var maximoNumeroAlbaranesSeleccionados = 25;
        $(".checkAlbaranes").change(function() {
            console.log("123456");
            elementos = $("input[id^=checkBox]:checked");
            var albaranesSeleccionados = elementos.length;
            if (albaranesSeleccionados > maximoNumeroAlbaranesSeleccionados) {
                $(this).removeAttr("checked");
            }
        });

        var bypass = 0;

        function accion_masiva(accion) {
            //console.log(accion);
            //cogemos todos los elementos seleccionados
            elementos = $("input[id^=checkBox]:checked");
            //si no hay albaranes seleccionados, no seguimos.
            if (elementos.length == 0) {
                Swal.fire({
                    text: "No hay envios seleccionados."
                });
                return;
            }

            //cuando se selecciona todo, pilla los dos checkbox, el de la columna fija y la que se mueve.
            //con esto eliminamos duplicados.
            albaranes = [...new Set(albaranes)];
            //evaluamos la accion
            switch (accion) {
                case "pod":
                    elementos.each(function() {
                        var guid = "menuButton_" + $(this).attr("id").split("checkBox")[1];
                        $("img[guid=" + guid + "]").click();
                        $("#menu_individual_albaran").hide();
                        $("#menu_individual_albaran_pod").click();
                    })
                    break;
                case "eliminar":
                    $('#cargando').fadeIn(100);
                    if (confirm("Seguro que desea eliminar todos los albaranes seleccionados?")) {
                        var indice = 0;
                        var maxIndice = elementos.length;
                        var ciclo = setInterval(function() {
                            bypass = 1;
                            if (indice >= maxIndice) {
                                //debugger;
                                clearInterval(ciclo);
                                setTimeout(function() {
                                    bypass = 0;
                                    cargar_albaranes();
                                    cargar_trafico();
                                    $('#cargando').fadeOut(100);
                                }, 1500)
                            }
                            setTimeout(function() {
                                //debugger;
                                var guid = "menuButton_" + $(elementos[indice]).attr("id").split("checkBox")[1];
                                $("img[guid=" + guid + "]").click();
                                $("#menu_individual_albaran").hide();
                                $("#menu_individual_albaran_eliminar").click();
                                indice++;
                            });
                        }, 500);
                    }
                    break;
                case "zebra":
                    $('#cargando').fadeIn(100);
                    //cogemos todos los albaranes y hacemos llamada ajax
                    var albaranes = [];
                    elementos.each(function() {
                        albaranes.push($(this).attr("id").split("checkBox")[1]);
                    });
                    $.ajax({
                        data: {
                            "albaranes": albaranes
                        },
                        url: 'etiquetas_ZPL.php',
                        type: 'POST',
                        success: function(response) {
                            download(response, 'text/plain', generateGuid() + '.tle')
                        }
                    }).always(function(dataOrjqXHR, textStatus, jqXHRorErrorThrown) {
                        $('#cargando').fadeOut(100);
                    });
                    break
                    //esta opcion no existe
                case "pdf":
                    $('#cargando').fadeIn(100);
                    //cogemos todos los albaranes y hacemos llamada ajax
                    var albaranes = [];
                    elementos.each(function() {
                        albaranes.push($(this).attr("id").split("checkBox")[1]);
                    });
                    $.ajax({
                        data: {
                            "albaranes": albaranes
                        },
                        url: 'etiquetas_PDF.php',
                        type: 'POST',
                        success: function(response) {
                            for (let index = 0; index < response.length; index++) {
                                const element = response[index];
                                window.open(element);
                            }
                            $('#cargando').fadeOut(100);
                        },
                        dataType: "json"
                    }).always(function(dataOrjqXHR, textStatus, jqXHRorErrorThrown) {
                        $('#cargando').fadeOut(100);
                    });
                    break
                case "apli":
                    $('#sombra').fadeIn(100);
                    $('#ventana_apli_masivo').delay(100);
                    $('#ventana_apli_masivo').fadeIn(300);
                    break
                default:
                    break;
            }
        }

        //AC-23/AC-38
        function download(content, mimeType, filename) {
            var a = document.createElement('a')
            var blob = new Blob([content], {
                type: mimeType
            })
            var url = URL.createObjectURL(blob)
            a.setAttribute('href', url)
            a.setAttribute('download', filename)
            a.click()
        }

        //AC-23/AC-38
        function generateGuid() {
            return ([1e7] + -1e3 + -4e3 + -8e3 + -1e11).replace(/[018]/g, c =>
                (c ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> c / 4).toString(16)
            );
        }

        //AC-23/AC-38
        function inicioApliMasivo(n) {
            $('#cargando').fadeIn(100);
            //cogemos todos los albaranes y hacemos llamada ajax
            var albaranes = [];
            //cogemos todos los elementos seleccionados
            elementos = $("input[id^=checkBox]:checked");
            elementos.each(function() {
                albaranes.push($(this).attr("id").split("checkBox")[1]);
            });
            //cuando se selecciona todo, pilla los dos checkbox, el de la columna fija y la que se mueve.
            //con esto eliminamos duplicados.
            albaranes = [...new Set(albaranes)];
            $.ajax({
                data: {
                    "albaranes": albaranes,
                    "num": n
                },
                url: 'etiquetas_APLI.php',
                type: 'POST',
                success: function(response) {
                    for (let index = 0; index < response.length; index++) {
                        const element = response[index];
                        window.open(element);
                    }
                    $('#cargando').fadeOut(100);
                },
                dataType: 'json'
            }).always(function(dataOrjqXHR, textStatus, jqXHRorErrorThrown) {
                $('#cargando').fadeOut(100);
                $('#sombra').fadeOut(100);
                $('#ventana_apli_masivo').delay(100);
                $('#ventana_apli_masivo').fadeOut(300);
            });
        }

        /**************************************************************
         *							MENU ALBARAN
         ***************************************************************/
        var albaranOld = 0

        function mostrar_menu_albaran(albaran, top, left, idRuta, textoInt, cp, nombreEstado, packagingLogistica, tipoGrabacion, pais) {
            console.log(1);
            //comprobamos que se trata de un internacional.

            var int = false;

            if (textoInt == 'int' || (cp.length == 4 && idRuta == 6) || (pais.toUpperCase() != "ESPAÑA" && pais.toUpperCase() != "ANDORRA")) {
                int = true;
            }
            console.log(albaran);
            console.log(idRuta);
            console.log(tipoGrabacion);
            console.log(pais);
            console.log("-----------");

            if (packagingLogistica != '') {}

            if (tipoGrabacion == "WSIN") {
                var html = '';
                html = html + '<div onclick="abrir_editar_albaran(\'' + albaran + '\', true)" id="menu_individual_albaran_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/ver.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver</div></div>';
                if (idRuta == 6 && int == true) {
                    html = html + '<div onclick="window.open(\'etiqueta_envio_int.php?key=impackta&pass=1524&alb=' + albaran + '\');" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                } else {
                    html = html + '<div onclick="window.open(\'etiquetaGLS.php?albaran=' + albaran + '\');" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                }
                if (permiso_apli == "0") {
                    html = html + ' *';
                }

                html = html + '</div></div>';
                html = html + '<div onclick="abrir_ventana_seguimiento(\'' + albaran + '\')" id="menu_individual_albaran_seguimiento"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 11px; width:30px; text-align:center"><img src="img/ubicacion.png" width="12" height="17" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Seguimiento</div></div>';
                html = html + '<div onclick="abrir_ventana_movilidad(\'' + albaran + '\')" id="menu_individual_albaran_movilidad"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/movilidad.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Movilidad</div></div>';
                html = html + '<div onclick="ver_pod(\'' + albaran + '\')" id="menu_individual_albaran_pod"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/pod.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver POD</div></div>';
                html = html + '<div onclick="gestionar(\'' + albaran + '\')" id="menu_individual_albaran_gestionar"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/alerta2.png" width="21" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Gestionar</div></div>';
                html = html + '</div>';

                top = top + 15;
                left = left - 165;

                document.getElementById('menu_individual_albaran').innerHTML = html;
                document.getElementById('menu_individual_albaran').style.top = top + "px";
                document.getElementById('menu_individual_albaran').style.left = left + "px";

                $('#menu_individual_albaran').fadeOut(0);
                $('#menu_individual_albaran').fadeIn();
                albaranOld = albaran;

            } else {

                if (albaran != albaranOld) {
                    //FRANCISCO
                    html = html + '<div id="menu_individual_albaran_opciones" style="float:left; width:100%; background:#FFF">';
                    var html = '';
                    //AC-23/AC-37
                    if (idRuta == 5) {
                        html = html + '<div onclick="borrar_albaran_int(\'' + albaran + '\')" id="menu_individual_albaran_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Eliminar</div></div>';
                    }
                    if (int) {
                        html = html + '<div onclick="abrir_editar_albaran(\'' + albaran + '\')" id="menu_individual_albaran_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/ver.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver</div></div>';
                        html = html + '<div onclick="borrar_albaran_int(\'' + albaran + '\')" id="menu_individual_albaran_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Eliminar</div></div>';
                    }
                    //Integracion PW
                    else if (idRuta == 4) {
                        html = html + '<div onclick="abrir_editar_albaranPalet(\'' + albaran + '\')" id="menu_individual_albaran_editar_palet" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Editar</div></div>';
                        html = html + '<div onclick="borrar_albaran(\'' + albaran + '\')" id="menu_individual_albaran_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Eliminar</div></div>';
                    }
                    //FIN Integracion PW
                    else {
                        if ((nombreEstado.toUpperCase() == "GRABADO" || nombreEstado.toUpperCase() == "PENDIENTE APROBACIÓN") && packagingLogistica == '') {
                            html = html + '<div onclick="abrir_editar_albaran(\'' + albaran + '\')" id="menu_individual_albaran_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Editar</div></div>';
                            html = html + '<div onclick="borrar_albaran(\'' + albaran + '\')" id="menu_individual_albaran_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Eliminar</div></div>';
                        } else {
                            html = html + '<div onclick="abrir_editar_albaran(\'' + albaran + '\')" id="menu_individual_albaran_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/ver.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver</div></div>';
                        }

                    }




                    /***************************************
                     *            FRANC 26/06/2020
                     **************************************/




                    if (idRuta == 1 || idRuta == 5) {
                        if (parseInt(es_mac) == 1) {
                            html = html + '<div onclick="imprimir_zpl_zebra(\'' + albaran + '\',  ' + idRuta + ');" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                        } else {
                            html = html + '<div onclick="window.open(\'etiquetaGLS.php?albaran=' + albaran + '\');" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                        }
                        if (permiso_apli == "0") {
                            html = html + ' *';
                        }

                        html = html + '</div></div>';
                    } else if (idRuta == 4) {
                        if (parseInt(es_mac) == 1) {
                            html = html + '<div onclick="imprimir_zpl_zebra(\'' + albaran + '\',  4);" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                        } else {
                            html = html + '<div onclick="window.open(\'etiquetaGLS.php?albaran=' + albaran + '\');" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                        }

                        if (permiso_apli == "0") {
                            html = html + ' *';
                        }

                        html = html + '</div></div>';
                    } else if (idRuta == 6 && int == false && (nombreEstado.toUpperCase() == "GRABADO" || nombreEstado.toUpperCase() == "PENDIENTE APROBACIÓN")) {
                        if (parseInt(es_mac) == 1) {
                            html = html + '<div onclick="imprimir_zpl_zebra(\'' + albaran + '\', 6);" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                        } else {
                            html = html + '<div onclick="window.open(\'etiquetaGLS.php?albaran=' + albaran + '\');" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                        }

                        if (permiso_apli == "0") {
                            html = html + ' *';
                        }

                        html = html + '</div></div>';
                    } else if (idRuta == 6 && int == true) {
                        if (parseInt(es_mac) == 1) {
                            html = html + '<div onclick="imprimir_zpl_zebra_int(\'' + albaran + '\', 61);" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                        } else {
                            html = html + '<div onclick="window.open(\'etiqueta_envio_int.php?key=impackta&pass=1524&alb=' + albaran + '\');" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                        }

                        if (permiso_apli == "0") {
                            html = html + ' *';
                        }

                        html = html + '</div></div>';
                    } else if (idRuta == 7) {
                        if (parseInt(es_mac) == 1) {
                            html = html + '<div onclick="imprimir_zpl_zebra(\'' + albaran + '\',  4);" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                        } else {
                            html = html + '<div onclick="window.open(\'etiquetaGLS.php?esp&albaran=' + albaran + '\');" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra';
                        }

                        if (permiso_apli == "0") {
                            html = html + ' *';
                        }

                        html = html + '</div></div>'
                    } else {
                        html = html + '<div id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px; color:gray;">Etiqueta en Zebra';

                        if (permiso_apli == "0") {
                            html = html + ' *';
                        }

                        html = html + '</div></div>';
                    }

                    if (idRuta == 1 || idRuta == 5) {
                        html = html + '<div onclick="imprimir_etiqueta(' + albaran + ', 0, 5, false, true)" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta A4 (4etiq)';

                        if (permiso_apli == "1") {
                            html = html + ' *';
                        }

                        html = html + '</div></div>';
                    } else if (idRuta == 4) {
                        html = html + '<div onclick="imprimir_etiqueta(' + albaran + ', 0, 4, false, true)" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta A4 (4etiq)';
                        
                        if (permiso_apli == "1") {
                            html = html + ' *';
                        }
                        html = html + '</div></div>';
                        html = html + '<div onclick="gestionar(\'' + albaran + '\')" id="menu_individual_albaran_gestionar"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/alerta2.png" width="21" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Gestionar</div></div>';
                    } else if (idRuta == 6 && int == false && (nombreEstado.toUpperCase() == "GRABADO" || nombreEstado.toUpperCase() == "PENDIENTE APROBACIÓN")) {
                        html = html + '<div onclick="imprimir_etiqueta(' + albaran + ', 0, 6, false, true)" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta A4 (4etiq)</div></div>';
                        html = html + '<div onclick="ver_popup_impresion(); albaranSeleccionadoEtiqueta = \'' + albaran + '\';" id="menu_individual_albaran_etiqueta_por_bulto" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"> <img src="img/etiqueta.png" width="17" height="18" /></div><div  style="float:left; margin-top: 11px;">Etiqueta por bulto';

                        if (permiso_apli == "1") {
                            html = html + ' *';
                        }

                        html = html + '</div></div>';
                    } else if (idRuta == 6 && int == true) {
                        html = html + '<div onclick="imprimir_etiqueta(' + albaran + ', 0, 6, true, true)" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta A4 (4etiq)';

                        if (permiso_apli == "1") {
                            html = html + ' *';
                        }

                        html = html + '</div></div>';
                    } else {
                        html = html + '<div id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px; color:gray;">Etiqueta A4 (4etiq)';

                        if (permiso_apli == "1") {
                            html = html + ' *';
                        }

                        html = html + '</div></div>';
                    }

                    //*************************************


                    html = html + '<div onclick="abrir_ventana_seguimiento(\'' + albaran + '\')" id="menu_individual_albaran_seguimiento"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 11px; width:30px; text-align:center"><img src="img/ubicacion.png" width="12" height="17" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Seguimiento</div></div>';
                    html = html + '<div onclick="abrir_ventana_movilidad(\'' + albaran + '\')" id="menu_individual_albaran_movilidad"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/movilidad.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Movilidad</div></div>';
                    html = html + '<div onclick="ver_pod(\'' + albaran + '\')" id="menu_individual_albaran_pod"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/pod.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver POD</div></div>';
                    //Integracion PW
                    if (idRuta == 1 || idRuta == 4) {
                        html = html + '<div onclick="ver_albaran_cliente(\'' + albaran + '\')" id="menu_individual_albaran_albaran_cliente"style="float:left; width:100%; height:40px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/albaran_cliente.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver albarán cliente</div>';
                    }
                    //FIN Integracion PW
                    else if (idRuta == 6 || idRuta == 5) {
                        //nada no tiene digitalmente;
                    }

                    if (pais.toUpperCase() == "REINO UNIDO" || pais.toUpperCase() == "ANDORRA" || (pais.toUpperCase() == "ESPAÑA" && (cp.substring(0, 2) == "35" || cp.substring(0, 2) == "38")) || pais.toUpperCase() == "SUIZA" || pais.toUpperCase() == "NORUEGA" || pais.toUpperCase() == "TURQUIA" || pais.toUpperCase() == "ISLANDIA" || pais.toUpperCase() == "ALBANIA" || pais.toUpperCase() == "BOSNIA" || pais.toUpperCase() == "KOSOVO" || pais.toUpperCase() == "MONTENEGRO" || pais.toUpperCase() == "SAN MARINO" || pais.toUpperCase() == "SERBIA" || pais.toUpperCase() == "VATICANO" || pais.toUpperCase() == "MACEDONIA" || pais.toUpperCase() == "LIECHTENSTEIN") {
                        html = html + '<div onclick="window.open(\'https://www.aduanas.impackta.com\', \'_blank\')" id="menu_individual_albaran_aduanas" style="float:left; width:100%; height:40px; background:#1ac1f0; cursor:pointer;margin-bottom: 2px;"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/albaran_cliente.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Gestión Aduanera</div></div>';
                    }
                    //AC-100/AC-106
                    //Nuevo menu "GESTIONAR"
                    html = html + '<div onclick="gestionar(\'' + albaran + '\')" id="menu_individual_albaran_gestionar"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/alerta2.png" width="21" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Gestionar</div></div>';

                    html = html + '</div>';


                    html = html + '<div onclick="duplicar_envio(\'' + albaran + '\')" id="menu_individual_albaran_duplicar"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/copiar.png" width="21" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Duplicar envío</div></div>';

                    //html = html + '</div>';

                    top = top + 15;
                    left = left - 165;

                    document.getElementById('menu_individual_albaran').innerHTML = html;
                    document.getElementById('menu_individual_albaran').style.top = top + "px";
                    document.getElementById('menu_individual_albaran').style.left = left + "px";


                    $('#menu_individual_albaran').fadeOut(0);
                    $('#menu_individual_albaran').fadeIn();
                    albaranOld = albaran;
                } else {
                    $('#menu_individual_albaran').fadeOut();
                    albaranOld = 0;
                    document.getElementById('portapapeles').value = "";
                }
            }
        }

        /**************************************************************
         *							BORRAR ALBARAN
         ***************************************************************/
        function borrar_albaran(albaran) {
            $('#menu_individual_albaran').fadeOut(0);
            var parametros = {
                "albaran": albaran
            };
            $.ajax({
                data: parametros,
                url: 'comprobar_albaran.php',
                type: 'post',
                success: function(response) {
                    if (response[21] == "WSIN") {
                        Swal.fire({
                            text: "No puede eliminar envíos de este tipo."
                        });
                    } else {
                        if (response[0] == "S" || response[5] == false) {
                            Swal.fire({
                                text: "No puede eliminar un albarán con fecha anterior a la actual o ya recogido"
                            });
                        } else if (response[2].length == "4" && response[4] > 0) {
                            Swal.fire({
                                text: "No tiene permisos para borrar envíos a Portugal con reembolso, contacte con su oficina para que lo borren"
                            });
                        } else if (response[1] != null) {
                            Swal.fire({
                                text: "No puede eliminar un albarán ya facturado"
                            });
                        } else {
                            if (bypass || confirm("¿Seguro que desea eliminar el albarán " + albaran + "?")) {
                                $('#cargando').fadeIn(100);

                                var parametros = {
                                    "albaran": albaran,
                                    "cp": response[2]
                                };
                                $.ajax({
                                    data: parametros,
                                    url: 'borrar_albaran.php',
                                    type: 'post',
                                    success: function(response) {
                                        if (bypass) {
                                            //no hacemos nada, ni avisamos ni nada.
                                        } else {
                                            if (response[0] == false) {
                                                Swal.fire({
                                                    text: "No ha sido posible eliminar el envío."
                                                });
                                            } else {
                                                cargar_trafico();
                                                cargar_albaranes();
                                            }
                                            $('#cargando').fadeOut(100);
                                        }

                                    },
                                    dataType: "json"
                                });
                            }
                        }
                    }

                },
                dataType: "json"
            });
        }

        //codigo francisco
        function borrar_albaran_int(albaran) {
            var rutaResponse = "";
            $('#menu_individual_albaran').fadeOut(0);
            var parametros = {
                "albaran": albaran
            };
            $.ajax({
                data: parametros,
                url: 'comprobar_albaran.php',
                type: 'post',
                success: function(response) {
                    rutaResponse = response[17];
                    if (response[2].length == "4" && response[4] > 0) {
                        Swal.fire({
                            text: "No tiene permisos para borrar envíos a Portugal con reembolso, contacte con su oficina para que lo borren"
                        });
                    } else if (response[1] != null) {
                        Swal.fire({
                            text: "No puede eliminar un albarán ya facturado"
                        });
                    } else {
                        if (bypass || confirm("¿Seguro que desea eliminar el albarán " + albaran + "?")) {
                            var uid = "";
                            var parametros = {
                                "idcliente": <?php echo $_SESSION["idCliente"]; ?>
                            };
                            if (parseInt(rutaResponse) == 5) {
                                var parametros = {
                                    "albaran": albaran,
                                    "cp": "08912"
                                };
                                $.ajax({
                                    data: parametros,
                                    url: 'borrar_albaran.php',
                                    type: 'post',
                                    success: function(responseRuta5) {
                                        if (responseRuta5[0] == false) {
                                            if (bypass) {
                                                //no hacemos nada, la ejecucion se para, sino.
                                            } else {
                                                Swal.fire({
                                                    text: "No ha sido posible eliminar el envío."
                                                });
                                            }

                                        } else {
                                            $.ajax({
                                                data: parametros,
                                                url: 'enviar_email_anulacion_ruta_5.php',
                                                type: 'GET'
                                            });
                                            if (bypass) {
                                                //no hacemos nada, la ejecucion se para, sino.
                                            } else {
                                                cargar_trafico();
                                                cargar_albaranes();
                                            }
                                        }
                                        if (bypass) {
                                            //no hacemos nada, la ejecucion se para, sino.
                                        } else {
                                            $('#cargando').fadeOut(100);
                                        }
                                    },
                                    dataType: "json"
                                });
                            } else {
                                $.ajax({
                                    data: parametros,
                                    url: 'get_uid_ws_gls.php',
                                    type: 'post',
                                    success: function(r) {
                                        //console.log(r);
                                        uid = r.trim();
                                        console.log('anulacion_gls.php?key=impackta&pass=1524&uid=' + uid + '&albaran=' + albaran);
                                        $.ajax({
                                            url: 'anulacion_gls.php?key=impackta&pass=1524&uid=' + uid + '&albaran=' + albaran,
                                            success: function(r2) {
                                                if (r2 != 0) {
                                                    if (bypass) {
                                                        //no hacemos nada, la ejecucion se para, sino.
                                                    } else {
                                                        Swal.fire({
                                                            text: "No ha sido posible eliminar el envío."
                                                        });
                                                    }
                                                } else {
                                                    var parametros = {
                                                        "albaran": albaran
                                                    };
                                                    $.ajax({
                                                        data: parametros,
                                                        url: 'borrar_albaran_gls.php',
                                                        type: 'post',
                                                        success: function(response) {
                                                            if (response[0] == false) {
                                                                if (bypass) {
                                                                    //no hacemos nada, la ejecucion se para, sino.
                                                                } else {
                                                                    Swal.fire({
                                                                        text: "No ha sido posible eliminar el envío."
                                                                    });
                                                                }
                                                            } else {
                                                                if (bypass) {
                                                                    //no hacemos nada, la ejecucion se para, sino.
                                                                } else {
                                                                    cargar_trafico();
                                                                    cargar_albaranes();
                                                                }
                                                            }
                                                            if (bypass) {
                                                                //no hacemos nada, la ejecucion se para, sino.
                                                            } else {
                                                                $('#cargando').fadeOut(100);
                                                            }
                                                        },
                                                        dataType: "json"
                                                    });
                                                }
                                                //vuelvo a llamar a la anulacion, por si tenemos un falso positivo.
                                                $.ajax({
                                                    url: 'anulacion_gls.php?key=impackta&pass=1524&uid=' + uid + '&albaran=' + albaran,
                                                    success: function() {
                                                        console.log("2 intento lanzado!");
                                                    }
                                                });
                                            }
                                        });
                                    }
                                });
                            }
                        }
                    }
                },
                dataType: "json"
            });
        }

        function enviar_seguimiento(albaran, remitente, destinatario, emailDestintario) {
            expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
            var error = "";
            if ((!expr.test(emailDestintario) && emailDestintario.trim().length > 0) || emailDestintario.trim().length == 0) {
                error = error + "El email del destinatario indicado es incorrecto";
            }

            if (error == "") {
                var parametros = {
                    "albaran": albaran,
                    "remitente": remitente,
                    "destinatario": destinatario,
                    "emailDestintario": emailDestintario
                };

                $.ajax({
                    data: parametros,
                    url: 'enviar_email_seguimiento.php',
                    type: 'post',
                    success: function(response) {
                        if (response[0] == true) {
                            document.getElementById('enviar_seguimiento_boton_enviar').style.display = 'none';
                            document.getElementById('enviar_seguimiento_boton_copiar_url').style.display = 'none';
                            document.getElementById('enviar_seguimiento_mensaje_grabado').style.display = 'block';

                            setTimeout(function() {
                                $('#ventana_seguimiento').fadeOut(300);
                                $('#sombra').delay(300);
                                $('#sombra').fadeOut(100);
                                document.getElementById('enviar_seguimiento_mensaje_grabado').style.display = 'none';
                                document.getElementById('enviar_seguimiento_boton_enviar').style.display = 'block';
                                document.getElementById('enviar_seguimiento_boton_copiar_url').style.display = 'block';
                            }, 3000);
                        } else {
                            Swal.fire({
                                text: response[1]
                            });
                        }
                    },
                    dataType: "json"
                });
            } else {
                Swal.fire({
                    text: error
                });
            }
        }

        /**************************************************************
         *							POD
         ***************************************************************/

        function ver_pod(albaran) {
            var parametros = {
                "albaran": albaran
            };
            $.ajax({
                data: parametros,
                url: 'ver_pod.php',
                type: 'post',
                success: function(response) {
                    $("#result").html(response);
                }
            });
        }

        /**************************************************************
         *							ALBARAN CLIENTE
         ***************************************************************/

        function ver_albaran_cliente(albaran) {
            var parametros = {
                "albaran": albaran
            };
            $.ajax({
                data: parametros,
                url: 'ver_albaran_cliente.php',
                type: 'post',
                success: function(response) {
                    $("#result").html(response);
                }
            });
        }

        /**************************************************************
         *							MOVILIDAD
         ***************************************************************/

        function abrir_ventana_movilidad(albaran) {
            var parametros = {
                "albaran": albaran
            };

            $.ajax({
                data: parametros,
                url: 'cargar_movilidad.php',
                type: 'post',
                success: function(response) {
                    if (response[0] == false) {
                        Swal.fire({
                            text: "El albarán seleccionado no tiene ninguna movilidad."
                        });
                    } else {
                        $('#sombra').fadeIn(100);
                        $('#ventana_movilidad').delay(100);
                        $('#ventana_movilidad').fadeIn(300);
                        $("#ventana_movilidad").css("display", "block");

                        var longitud = parseFloat(response[response.length - 1][4]);
                        var latitud = parseFloat(response[response.length - 1][3]);

                        //nuevo mapas FCO
                        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
                        var map = new mapboxgl.Map({
                            container: 'mapa_movilidad',
                            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                            center: [longitud, latitud],
                            zoom: 15,
                            interactive: true
                        });

                        // create the popup
                        var popup = new mapboxgl.Popup({
                                offset: 25
                            })
                            //integracion PW
                            .setHTML('<div style="font-family:\'negrita\', \'negritaIE\'">' + response[0][0] + '</div><div>' + response[0][1] + ' | ' + response[0][2] + 'h</div>');
                        //FIN integracion PW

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
                        geojson.features.forEach(function(marker) {

                            // create a HTML element for each feature
                            var el = document.createElement('div');
                            el.className = 'marker';

                            // make a marker for each feature and add to the map
                            new mapboxgl.Marker(el)
                                .setLngLat(marker.geometry.coordinates)
                                .setPopup(popup)
                                .addTo(map);
                        });
                        //FIN nuevo mapas FCO
                        //                            var map = new google.maps.Map(document.getElementById('mapa_movilidad'), {
                        //                                zoom: 5,
                        //                                mapTypeId: google.maps.MapTypeId.ROADMAP
                        //                            });
                        //
                        //                            var limites = new google.maps.LatLngBounds();
                        //                            for (i = 1; i < response.length; i++) {
                        //                                var longitud = parseFloat(response[i][4]);
                        //                                var latitud = parseFloat(response[i][3]);
                        //                                var dir = {lat: latitud, lng: longitud};
                        //                                var infowindow = new google.maps.InfoWindow();
                        //                                var marker = new google.maps.Marker({
                        //                                    map: map,
                        //                                    icon: 'http://impackta.com/areaCliente/img/mapa_marcador.png',
                        //                                    position: dir
                        //
                        //                                });
                        //                                limites.extend(marker.position);
                        //                                google.maps.event.addListener(marker, 'click', (function (marker, i) {
                        //                                    return function () {
                        //                                        infowindow.setContent('<div style="font-family:\'negrita\', \'negritaIE\'">' + response[i][0] + '</div><div>' + response[i][1] + ' | ' + response[i][2] + 'h</div>');
                        //                                        infowindow.open(map, marker);
                        //                                    }
                        //                                })(marker, i));
                        //                            }
                        //                            map.fitBounds(limites);
                    }
                },
                dataType: "json"
            });
        }

        /**************************************************************
         *							SEGUIMIENTO
         ***************************************************************/
        function abrir_ventana_seguimiento(albaran) {
            $('#sombra').fadeIn(100);
            var parametros = {
                "albaran": albaran
            };
            $.ajax({
                data: parametros,
                url: 'cargar_seguimiento.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_seguimiento").html(response);
                    $.ajax({
                        data: parametros,
                        url: 'comprobar_albaran.php',
                        type: 'post',
                        success: function(response) {
                            document.getElementById('enviar_seguimiento_remitente').value = response[6];
                            document.getElementById('enviar_seguimiento_destinatario').value = response[8];
                            document.getElementById('enviar_seguimiento_email_destinatario').value = response[9];
                            document.getElementById('enviar_seguimiento_albaran').value = albaran;

                            $('#ventana_seguimiento').delay(100);
                            $('#ventana_seguimiento').fadeIn(300);
                            $("#identificadorAlbaranSeguimiento").html("ALBARAN: " + albaran);

                            document.getElementById('portapapeles').value = "https://seguimiento.impackta.com/index.php?albaran=" + albaran;

                        },
                        dataType: "json"
                    });
                }
            });
        }

        function copiar_url_seguimiento() {
            document.getElementById('portapapeles').select();
            document.execCommand("copy");
        }

        /**************************************************************
         *							EDITAR ALBARAN
         ***************************************************************/
        function abrir_editar_albaran(albaran, forceNoEdit) {
            $('#menu_individual_albaran').fadeOut();
            $('#sombra').fadeIn(100);
            $("html, body").animate({
                scrollTop: 0
            }, 600);

            var parametros = {
                "albaran": albaran
            };
            $.ajax({
                data: parametros,
                url: 'comprobar_albaran.php',
                type: 'post',
                success: function(response) {
                    var editar = true;
                    if (response[0] == "S" || response[5] == false)
                        editar = false;
                    else if (response[2].length == "4" && response[4] > 0)
                        editar = false;
                    else if (response[1] != null)
                        editar = false;
                    else if ("<?php echo $_SESSION["permisoNuevoAlbaran"]; ?>" == "N")
                        editar = false;

                    if (forceNoEdit === true) {
                        editar = false;
                    }

                    if (editar == false) {
                        var parametros = {
                            "remitente": response[10],
                            "cpOrigen": response[11],
                            "poblacionOrigen": response[12],
                            "direccionOrigen": response[13],
                            "destinatario": response[8],
                            "cpDestino": response[2],
                            "poblacionDestino": response[14],
                            "direccionDestino": response[15],
                            "idOrigen": response[16]
                        };
                        //nuevo mapa FCO                    
                        var cporigen = response[11];
                        var poblacionOrigen = response[12];
                        var direccionOrigen = response[13];

                        var cpdestino = response[2];
                        var poblacionDestino = response[14];
                        var direccionDestino = response[15];

                        //fin nuevo mapa FCO
                        $.ajax({
                            data: parametros,
                            url: 'cargar_coordenadas.php',
                            type: 'post',
                            success: function(response) {
                                var coordenadas = response;
                                var parametros = {
                                    "albaran": albaran
                                };
                                $.ajax({
                                    data: parametros,
                                    url: 'cargar_albaran_ver.php',
                                    type: 'post',
                                    success: function(response) {
                                        $("#datos_ver_albaran").html(response);
                                        $('body').animate({
                                            scrollTop: 0
                                        }, 300);
                                        $('#ventana_ver_albaran').delay(100);
                                        $('#ventana_ver_albaran').fadeIn(300);
                                        setTimeout(function() {
                                            if (coordenadas[0][0] == true) {
                                                var latitud = parseFloat(coordenadas[0][1]);
                                                var longitud = parseFloat(coordenadas[0][2]);
                                                var dir = {
                                                    lat: latitud,
                                                    lng: longitud
                                                };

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


                                                //                                                    var map = new google.maps.Map(document.getElementById('mapa_origen_ver'), {
                                                //                                                        zoom: 17,
                                                //                                                        center: dir
                                                //                                                    });

                                                if (coordenadas[0][3] == "ROOFTOP" || coordenadas[0][3] == "RANGE_INTERPOLATED") {
                                                    document.getElementById('mapa_origen_ver').style.height = "190px";
                                                    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
                                                    //nuevo mapas FCO
                                                    // add markers to map
                                                    geojson.features.forEach(function(marker) {

                                                        // create a HTML element for each feature
                                                        var el = document.createElement('div');
                                                        el.className = 'marker';

                                                        // make a marker for each feature and add to the map
                                                        new mapboxgl.Marker(el)
                                                            .setLngLat(marker.geometry.coordinates)
                                                            .addTo(map);
                                                    });
                                                    //fin nuevo mapas FCO
                                                } else {
                                                    document.getElementById('mapa_origen_ver').style.height = "145px";
                                                    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "block";
                                                }
                                            } else {
                                                var actualizarCoordenada = coordenadas[0][1];
                                                //nuevo mapa FCO
                                                //segundo intento de coordenadas origen
                                                direccionOrigen = direccionOrigen.replace(/[\/]+/g, "-");
                                                $.ajax({
                                                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cporigen + ',' + poblacionOrigen + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
                                                    success: function(response) {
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
                                                                geojson.features.forEach(function(marker) {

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
                                                    },
                                                    dataType: "json"
                                                });
                                            }

                                            if (coordenadas[1][0] == true) {
                                                var latitud = parseFloat(coordenadas[1][1]);
                                                var longitud = parseFloat(coordenadas[1][2]);
                                                var dir = {
                                                    lat: latitud,
                                                    lng: longitud
                                                };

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

                                                //                                                    var map = new google.maps.Map(document.getElementById('mapa_destino_ver'), {
                                                //                                                        zoom: 17,
                                                //                                                        center: dir
                                                //                                                    });

                                                if (coordenadas[1][3] == "ROOFTOP" || coordenadas[1][3] == "RANGE_INTERPOLATED") {
                                                    document.getElementById('mapa_destino_ver').style.height = "190px";
                                                    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
                                                    //                                                          //nuevo mapas FCO
                                                    // add markers to map
                                                    geojson.features.forEach(function(marker) {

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
                                                var actualizarCoordenada = coordenadas[1][1];
                                                //nuevo mapa FCO
                                                //segundo intento de coordenadas destino
                                                direccionDestino = direccionDestino.replace(/[\/]+/g, "-");

                                                $.ajax({
                                                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionDestino + ',' + cpdestino + ',' + poblacionDestino + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
                                                    success: function(response) {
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
                                                                geojson.features.forEach(function(marker) {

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
                                                                document.getElementById('mapa_destino_ver').style.height = "190px";
                                                                document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
                                                                var html = "";
                                                                html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                                                html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                                                document.getElementById('mapa_destino_ver').innerHTML = html;
                                                            }
                                                        }
                                                        if (fallo) {
                                                            document.getElementById('mapa_destino_ver').style.height = "190px";
                                                            document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
                                                            var html = "";
                                                            html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                                            html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                                            document.getElementById('mapa_destino_ver').innerHTML = html;
                                                        }
                                                    },
                                                    dataType: "json"
                                                });
                                            }
                                        }, 100);
                                    }
                                });
                            },
                            dataType: "json"
                        });
                    } else {
                        var parametros = {
                            "albaran": albaran
                        };
                        $.ajax({
                            data: parametros,
                            url: 'cargar_albaran_editar.php',
                            type: 'post',
                            success: function(response) {
                                $("#datos_editar_albaran").html(response);
                                $('body').animate({
                                    scrollTop: 0
                                }, 300);
                                $('#ventana_editar_albaran').delay(100);
                                $('#ventana_editar_albaran').fadeIn(300);
                            }
                        });
                    }
                },
                dataType: "json"
            });
        }


        //integracion PW
        //EDICION PALET 
        function abrir_editar_albaranPalet(albaran) {
            $('#menu_individual_albaran').fadeOut();
            $('#sombra').fadeIn(100);
            $("html, body").animate({
                scrollTop: 0
            }, 600);

            var parametros = {
                "albaran": albaran
            };
            $.ajax({
                data: parametros,
                url: 'comprobar_albaran.php',
                type: 'post',
                success: function(response) {
                    var editar = true;
                    if (response[0] == "S" || response[5] == false)
                        editar = false;
                    else if (response[2].length == "4" && response[4] > 0)
                        editar = false;
                    else if (response[1] != null)
                        editar = false;
                    else if ("<?php echo $_SESSION["permisoNuevoAlbaran"]; ?>" == "N")
                        editar = false;

                    if (editar == false) {
                        var parametros = {
                            "remitente": response[10],
                            "cpOrigen": response[11],
                            "poblacionOrigen": response[12],
                            "direccionOrigen": response[13],
                            "destinatario": response[8],
                            "cpDestino": response[2],
                            "poblacionDestino": response[14],
                            "direccionDestino": response[15],
                            "idOrigen": response[16]
                        };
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
                            success: function(response) {
                                var coordenadas = response;
                                var parametros = {
                                    "albaran": albaran
                                };
                                $.ajax({
                                    data: parametros,
                                    url: 'cargar_albaran_ver.php',
                                    type: 'post',
                                    success: function(response) {
                                        $("#datos_ver_albaran").html(response);
                                        $('body').animate({
                                            scrollTop: 0
                                        }, 300);
                                        $('#ventana_ver_albaran').delay(100);
                                        $('#ventana_ver_albaran').fadeIn(300);
                                        setTimeout(function() {
                                            if (coordenadas[0][0] == true) {
                                                var latitud = parseFloat(coordenadas[0][1]);
                                                var longitud = parseFloat(coordenadas[0][2]);
                                                var dir = {
                                                    lat: latitud,
                                                    lng: longitud
                                                };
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
                                                if (coordenadas[0][3] == "ROOFTOP" || coordenadas[0][3] == "RANGE_INTERPOLATED") {
                                                    document.getElementById('mapa_origen_ver').style.height = "190px";
                                                    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
                                                    geojson.features.forEach(function(marker) {
                                                        var el = document.createElement('div');
                                                        el.className = 'marker';
                                                        new mapboxgl.Marker(el)
                                                            .setLngLat(marker.geometry.coordinates)
                                                            .addTo(map);
                                                    });
                                                } else {
                                                    document.getElementById('mapa_origen_ver').style.height = "145px";
                                                    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "block";
                                                }
                                            } else {
                                                var actualizarCoordenada = coordenadas[0][1];
                                                direccionOrigen = direccionOrigen.replace(/[\/]+/g, "-");
                                                $.ajax({
                                                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cporigen + ',' + poblacionOrigen + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
                                                    success: function(response) {
                                                        var coordenadas2 = response;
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
                                                                geojson.features.forEach(function(marker) {
                                                                    var el = document.createElement('div');
                                                                    el.className = 'marker';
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
                                                    },
                                                    dataType: "json"
                                                });
                                            }

                                            if (coordenadas[1][0] == true) {
                                                var latitud = parseFloat(coordenadas[1][1]);
                                                var longitud = parseFloat(coordenadas[1][2]);
                                                var dir = {
                                                    lat: latitud,
                                                    lng: longitud
                                                };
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
                                                if (coordenadas[1][3] == "ROOFTOP" || coordenadas[1][3] == "RANGE_INTERPOLATED") {
                                                    document.getElementById('mapa_destino_ver').style.height = "190px";
                                                    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
                                                    geojson.features.forEach(function(marker) {
                                                        var el = document.createElement('div');
                                                        el.className = 'marker';
                                                        new mapboxgl.Marker(el)
                                                            .setLngLat(marker.geometry.coordinates)
                                                            .addTo(map);
                                                    });
                                                } else {
                                                    document.getElementById('mapa_destino_ver').style.height = "145px";
                                                    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "block";
                                                }
                                            } else {
                                                var actualizarCoordenada = coordenadas[1][1];
                                                direccionDestino = direccionDestino.replace(/[\/]+/g, "-");
                                                $.ajax({
                                                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionDestino + ',' + cpdestino + ',' + poblacionDestino + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
                                                    success: function(response) {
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
                                                                geojson.features.forEach(function(marker) {
                                                                    var el = document.createElement('div');
                                                                    el.className = 'marker';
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
                                                            if (fallo) {
                                                                document.getElementById('mapa_destino_ver').style.height = "190px";
                                                                document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
                                                                var html = "";
                                                                html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                                                html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                                                document.getElementById('mapa_destino_ver').innerHTML = html;
                                                            }
                                                        }
                                                        if (fallo) {
                                                            document.getElementById('mapa_destino_ver').style.height = "190px";
                                                            document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
                                                            var html = "";
                                                            html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                                                            html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
                                                            document.getElementById('mapa_destino_ver').innerHTML = html;
                                                        }
                                                    },
                                                    dataType: "json"
                                                });
                                            }
                                        }, 100);
                                    }
                                });
                            },
                            dataType: "json"
                        });
                    } else {
                        //una ultima comprobacion: es intenacional?
                        var parametros = {
                            "albaran": albaran
                        };
                        $.ajax({
                            data: parametros,
                            url: 'comprobar_albaran_internacional.php',
                            type: 'post',
                            success: function(response) {
                                if (response == 1) {
                                    var parametros = {
                                        "albaran": albaran
                                    };
                                    $.ajax({
                                        data: parametros,
                                        url: 'cargar_albaran_editar_palet.php',
                                        type: 'post',
                                        success: function(response) {
                                            $("#datos_editar_albaran").html(response);
                                            $('body').animate({
                                                scrollTop: 0
                                            }, 300);
                                            $('#ventana_editar_albaran').delay(100);
                                            $('#ventana_editar_albaran').fadeIn(300);
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        text: "Es imposible editar un albarán de paletería internacional.\nPóngase en contacto con su gestor/a Impackta."
                                    });
                                    $("#sombra").hide();

                                }
                            }
                        });
                    }
                },
                dataType: "json"
            });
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
                success: function(response) {
                    console.info("Coordenadas actualizadas correctamente.");
                }
            });
        }

        function ver_popup_impresion() {
            $("#sombra").show();
            $('#ventana_impresion_por_bulto').show();
        }

        function habilitarCampos() {
            const soloUnaEtiqueta = document.getElementById("soloUnaEtiqueta");
            const impresionPorRango = document.getElementById("impresionPorRango");
            const numeroEtiqueta = document.getElementById("nEtiqueta");
            const desde = document.getElementById("desdeEti");
            const hasta = document.getElementById("hastaEti");

            if (soloUnaEtiqueta.checked) {
                numeroEtiqueta.disabled = false;
                desde.disabled = true;
                hasta.disabled = true;
            } else if (impresionPorRango.checked) {
                numeroEtiqueta.disabled = true;
                desde.disabled = false;
                hasta.disabled = false;
            }
        }

        function imprimirEtiquetas() {
            const soloUnaEtiqueta = document.getElementById("soloUnaEtiqueta");
            const impresionPorRango = document.getElementById("impresionPorRango");
            const numeroEtiqueta = document.getElementById("nEtiqueta");
            const desde = document.getElementById("desdeEti");
            const hasta = document.getElementById("hastaEti");
            const numero = document.getElementById("nEtiqueta");
            let data = {
                tipo: '',
                numero: 0,
                desde: 0,
                hasta: 0,
                albaran: albaranSeleccionadoEtiqueta
            }

            if (soloUnaEtiqueta.checked) {
                data.tipo = 'unica';
                data.numero = numero.value;
            } else if (impresionPorRango.checked) {
                data.tipo = 'rango';
                data.desde = desde.value;
                data.hasta = hasta.value;
            }

            window.open('etiquetaGLS.php?data=' + JSON.stringify(data));
        }
    </script>

    <?php
    $idCliente = $_SESSION["idCliente"];
    $departamentoLigado = "";

    if (!empty($_SESSION["idDepartamento"])) {
        $departamentos = $_SESSION["departamentos"];
        $encontrada = false;
        $i = 0;
        while ($i < count($departamentos) && $encontrada == false) {
            if ($departamentos[$i][0] == $_SESSION["idDepartamento"]) {
                $encontrada = true;
                $departamentoLigado = " AND a.codigoDepartamento='" . $departamentos[$i][1] . "' ";
            }
            $i = $i + 1;
        }
    }

    $desde = $_POST["desde"];
    $hasta = $_POST["hasta"];

    //IACI-16 limite feccha coinsulta
    if (!testDate($desde, $hasta, false, "/")) {
        $desde = date("d/m/Y");
        $hasta = date("d/m/Y");
    }
    $albaranDesde = $_POST["albaranDesde"];
    $albaranHasta = $_POST["albaranHasta"];
    $portesPagados = $_POST["portesPagados"];
    $portesDebidos = $_POST["portesDebidos"];
    $retorno = $_POST["retorno"];
    $sabado = $_POST["sabado"];
    $albaranCliente = $_POST["albaranCliente"];
    $smsDestino = $_POST["smsDestino"];
    $emailDestino = $_POST["emailDestino"];
    $emailOrigen = $_POST["emailOrigen"];
    $reembolso = $_POST["reembolso"];
    $servicio = $_POST["servicio"];
    $pesoDesde = $_POST["pesoDesde"];
    $pesoHasta = $_POST["pesoHasta"];
    $bultosHasta = $_POST["bultosHasta"];
    $bultosDesde = $_POST["bultosDesde"];
    $departamento = $_POST["departamento"];
    $dia = substr($desde, 0, 2);
    $mes = substr($desde, 3, 2);
    $ano = substr($desde, 6, 4);
    $desde = $ano . "/" . $mes . "/" . $dia;
    $dia = substr($hasta, 0, 2);
    $mes = substr($hasta, 3, 2);
    $ano = substr($hasta, 6, 4);
    $hasta = $ano . "/" . $mes . "/" . $dia;
    $etiquetasArray = [];
    $etiquetasArray = json_decode(filter_input(INPUT_POST, "etiquetas"), true);


    $desdeEstado = date("Y/m/d", strtotime($desde . "- 30 days"));
    $desdeEstado2 = date("Y/m/d", strtotime($desde . "- 90 days"));
    ?>




    <!--********************************************************
        *           FRANC APLI 05/06/20
        ***********************************************************-->

    <style>
        .etiqueta_apli {
            border: 1px solid #666;
            width: calc(50% - 2px);
            height: 120px;
            text-align: center;
            float: left;
            font-size: 50px;
            cursor: pointer;
            padding-top: 56px;
        }
    </style>


    <div class="ventana" id="ventana_impresion_por_bulto" style="width:300px; height:280px; margin-left:-150px; margin-top:-225px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Imprimir etiquetas</div>
            <div class="ventana_close" onclick="$('#ventana_impresion_por_bulto').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100); albaranSeleccionadoEtiqueta = 0;">
                <img src="img/close.png" width="20" height="20" />
            </div>
        </div>

        <div style="float: left; width: 100%">Selecciona qué etiquetas quieres imprimir</div>

        <div style="float: left; width: 100%; margin-top: 20px;">
            <div style="float:left; width:100%">
                <input type="radio" id="soloUnaEtiqueta" name="opcion" value="soloUnaEtiqueta" onclick="habilitarCampos()" checked="checked">
                <label for="soloUnaEtiqueta">Etiqueta única</label><br />
                <input type="number" id="nEtiqueta" autocomplete="nope" placeholder="Núm. etiqueta" class="input solo_numeros" min="1" style="margin-top: 10px;margin-left: 25px; width:100px;">
            </div>
            <div style="float:left; width:100%; margin-top: 10px;">
                <input type="radio" id="impresionPorRango" name="opcion" value="impresionPorRango" onclick="habilitarCampos()">
                <label for="impresionPorRango">Impresión por rango</label><br />
                <div style="float:left; width:calc(100% - 25px); margin-top: 10px; margin-left: 25px;">
                    <input type="number" id="desdeEti" placeholder="Desde" class="input solo_numeros" min="1" style="width:100px;" disabled>
                    -
                    <input type="number" id="hastaEti" placeholder="Hasta" class="input solo_numeros" min="1" style="width:100px;" disabled>
                </div>

            </div>
            <div>
                <input type="button" id="imprimirEtiquetas" value="Imprimir" class="boton" style="margin-top: 25px; margin-left: 25px; float: right;" onclick="imprimirEtiquetas()">
            </div>
        </div>
    </div>

    <!-- APLI -->
    <div class="ventana" id="ventana_apli" style="width:300px; height:450px; margin-left:-150px; margin-top:-225px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Etiqueta A4 (4etiq)</div>
            <div class="ventana_close" onclick="$('#ventana_apli').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>


        <div style="float: left; width: 100%">Selecciona donde empezará a imprimir las etiquetas</div>

        <div style="float: left; width: 100%; height: 355px; background: #FFF; margin-top: 20px;">
            <div class="etiqueta_apli" onclick="etiqueta_apli(1);">1</div>
            <div class="etiqueta_apli" onclick="etiqueta_apli(2);">2</div>
            <div class="etiqueta_apli" onclick="etiqueta_apli(3);">3</div>
            <div class="etiqueta_apli" onclick="etiqueta_apli(4);">4</div>
        </div>
    </div>
    <!--********************************************************* -->

    <!-- APLI MASIVO-->
    <div class="ventana" id="ventana_apli_masivo" style="width:300px; height:450px; margin-left:-150px; margin-top:-225px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Etiqueta A4 (4etiq)</div>
            <div class="ventana_close" onclick="$('#ventana_apli_masivo').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>


        <div style="float: left; width: 100%">Selecciona donde empezará a imprimir las etiquetas</div>

        <div style="float: left; width: 100%; height: 355px; background: #FFF; margin-top: 20px;">

            <div class="etiqueta_apli" onclick="inicioApliMasivo(1);">1</div>
            <div class="etiqueta_apli" onclick="inicioApliMasivo(2);">2</div>
            <div class="etiqueta_apli" onclick="inicioApliMasivo(3);">3</div>
            <div class="etiqueta_apli" onclick="inicioApliMasivo(4);">4</div>
        </div>
    </div>
    <!--********************************************************* -->






    <!-- ENVIAR SEGUIMIENTO -->
    <div class="ventana" id="ventana_enviar_seguimiento" style="width:565px; height:270px; margin-left:-280px; margin-top:-185px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Enviar seguimiento</div>
            <div class="ventana_close" onclick="$('#ventana_enviar_seguimiento').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
    </div>

    <!-- MOVILIDAD -->
    <div class="ventana" id="ventana_movilidad" style="width:600px; height:500px; margin-left:-300px; margin-top:-250px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Movilidad</div>
            <div class="ventana_close" onclick="$('#ventana_movilidad').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div id="mapa_movilidad" style="float:left; width:100%; height:458px;">&nbsp;</div>
    </div>





    <!-- PARCEL SHOP -->
    <div class="ventana" id="ventana_parcel_shop" style="width:600px; margin-left:-300px; margin-top:-225px; padding:15px; z-index:5">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Parcel Shop</div>
            <div class="ventana_close" onClick="$('#ventana_parcel_shop').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>


        <div id="mostrar_parcel_shop" style="float:left; width:100%"></div>
    </div>




    <!-- SEGUIMIENTO -->
    <div class="ventana" id="ventana_seguimiento" style="width:750px; margin-left:-375px; margin-top:-400px; padding:15px;z-index:3">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Seguimiento</div>
            <div class="ventana_close" onclick="$('#ventana_seguimiento').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);">
                <div id="identificadorAlbaranSeguimiento" style="float: left;margin-right: 25px;color: white;background: #29C1F0;padding: 10px;margin-top: -8px;"></div>
                <img src="img/close.png" width="20" height="20" />
            </div>
        </div>
        <div id="mostrar_seguimiento" style="float:left; width:100%;"></div>





        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>
        <div style="float:left; margin-bottom:20px;">Envía el tracking del envío al destinatario que indique o copia la url al portapapeles</div>
        <div style="float:left; width:385px; font-family:'negrita', 'negritaIE'">Remitente</div>
        <div style="float:left; width:160px; font-family:'negrita', 'negritaIE'">Destinatario</div>
        <input type="hidden" name="enviar_seguimiento_albaran" id="enviar_seguimiento_albaran" />
        <input class="input" type="text" name="enviar_seguimiento_remitente" id="enviar_seguimiento_remitente" placeholder="Remitente" style="width:340px; float:left; margin-top:10px;" />
        <input class="input" type="text" name="enviar_seguimiento_destinatario" id="enviar_seguimiento_destinatario" placeholder="Destinatario" style="width:340px; float:left; margin-top:10px; margin-left:20px;" />
        <input class="input" type="text" name="enviar_seguimiento_email_destinatario" id="enviar_seguimiento_email_destinatario" placeholder="Email destinatario" style="width:340px; float:left; margin-top:20px; margin-left:382px;" />
        <div id="enviar_seguimiento_mensaje_grabado" style="float:left; width:594px; background:#b4d143; margin-top:20px; color:#FFF; display:none">
            <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
            <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Email enviado correctamente</div>
        </div>
        <button id="enviar_seguimiento_boton_enviar" class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onclick="enviar_seguimiento(document.getElementById('enviar_seguimiento_albaran').value, document.getElementById('enviar_seguimiento_remitente').value, document.getElementById('enviar_seguimiento_destinatario').value, document.getElementById('enviar_seguimiento_email_destinatario').value);">Enviar</button>
        <button id="enviar_seguimiento_boton_copiar_url" class="boton" style="float:right; margin-top: 30px; margin-right:20px; width: 200px;" onclick="copiar_url_seguimiento(document.getElementById('enviar_seguimiento_albaran').value)">Copiar url seguimiento</button>
    </div>






    <!-- EDITAR ALBARAN -->
    <div class="ventana" id="ventana_editar_albaran" style="width:535px; margin-left:-270px; margin-top:-260px; padding:15px; position: absolute;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Editar albarán</div>
            <div class="ventana_close" onclick="$('#ventana_editar_albaran').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div id="datos_editar_albaran" style="float:left; width:100%"></div>
    </div>

    <!-- VER ALBARAN -->
    <div class="ventana" id="ventana_ver_albaran" style="width:750px; margin-left:-375px; margin-top:-260px; padding:15px; position: absolute;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">&nbsp;</div>
            <div class="ventana_close" onclick="$('#ventana_ver_albaran').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div id="datos_ver_albaran" style="float:left; width:100%"></div>
    </div>

    <?php
    //AC-119/132
    $tieneTienda = '1';
    $consulta = "SELECT count(*) FROM clientesecommerce WHERE idcliente = " . $_SESSION['idCliente'];
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $nn = $pos[0];
        if ($nn == 0) {
            $tieneTienda = '0';
        }
    }
    ?>
    <script>
        var tieneTienda = '<?= $tieneTienda ?>';
    </script>

    <table id="tabla_albaranes" cellspacing="0" cellpadding="0" width="100%">
        <thead>
            <tr class="header" style="text-align:left">
                <!-- AC-23/AC38 -->
                <th id="tabla_albaranes_seleccion" style="background-color: white;">
                    <div style="margin-left: -8px"><input type="checkbox" onchange="toggleSeleccionAlbaranes();" name="selectAllShipments" id="selectAllShipments" style="display: block"></div>
                </th>
                <!-- AC-100/AC-110 -->
                <?php

                if ($_SESSION['avisoGestionIncidencia'] == 1) {
                ?><th id="tabla_albaranes_gestion_pendiente">&nbsp;</th><?php
                                                                    } ?>

                <!-- AC-119/132 Si no tiene tienda que no salga esta columna-->
                <?php
                if ($tieneTienda == '1') {
                ?>
                    <!-- AC-23/AC-36 -->
                    <th id="tabla_albaranes_tienda">Tienda</th>
                <?php

                }
                ?>
                <th id="tabla_albaranes_estado">Estado</th>
                <th id="tabla_albaranes_fecha_estado">Fecha Estado</th>
                <th id="tabla_albaranes_referencia">Referencia</th>
                <th id="tabla_albaranes_albaran">Albarán</th>
                <th id="tabla_albaranes_gls">GLS</th>
                <th id="tabla_albaranes_parcel_number">Parcel Number</th>
                <th id="tabla_albaranes_fecha">Fecha</th>
                <th id="tabla_albaranes_departamento">Departamento</th>
                <th id="tabla_albaranes_servicio">Servicio</th>
                <th id="tabla_albaranes_bulto">Bulto</th>
                <th id="tabla_albaranes_peso">Peso</th>
                <th id="tabla_albaranes_destinatario">Destinatario</th>
                <th id="tabla_albaranes_poblacion">Población</th>
                <th id="tabla_albaranes_codigopostal">C.P.</th>
                <th id="tabla_albaranes_tags">Tags</th>

                <th id="tabla_albaranes_menu"></th>
            </tr>
        </thead>
        <tbody>

            <?php

            //IACI-26 Query optimizada (Franc)
            $consulta = "SELECT 
				envio_ultimo_estado_web(a.serviciocompleto), 
				a.referencia, 
                a.serviciocompleto, 
                DATE_FORMAT(a.fecha, '%d-%m-%Y'), 
                a.codigoDepartamento, 
                s.nombre, 
                a.bultos, 
                a.peso, 
                a.destinatario, 
                a.codigoPostalDestino, 
                a.poblacionDestino, 
                a.direccionDestino, 
                a.telefonoDestino, 
                a.movilDestino, 
                a.transmitido, 
                a.idZona, 
                a.observaciones, 
                a.ruta, 
                a.inactivo,
                group_concat(ce.nombre),
                group_concat(ce.color), 
                IFNULL((SELECT mp.idMaterialPedido FROM materialpedidos mp WHERE mp.albaran=a.albaran AND mp.subAlbaran=a.subAlbaran), IFNULL((SELECT ls.idLogisticaSalida FROM logisticasalidas ls WHERE ls.albaran=a.albaran AND ls.subAlbaran=a.subAlbaran), '')) ,
                a.grabacion,
                a.paisDestino,
                IFNULL(cecom.nombre, ''),
                IFNULL(cecom.tipo, ''),
                IFNULL((count(gi.idMensaje)),0) as cantidadMensajes,
                (SELECT concat(gi2.tipo, '|', IFNULL(gi2.fecha_lectura, 'SIN FECHA')) from gestion_incidencias gi2 where gi2.serviciocompleto = a.serviciocompleto order by gi2.idMensaje DESC limit 1) as ultimoTipo,
                (SELECT count(gi3.idMensaje) FROM gestion_incidencias as gi3 WHERE gi3.idUsuario = '" . $_SESSION["idUsuario"] . "' AND gi3.serviciocompleto = a.serviciocompleto) as participado,
                SUBSTRING(mar.albruta, 1, 14),
                mar.parcelNumber
                FROM albaranes a
                LEFT JOIN servicios s on s.idServicio = a.servicio
                LEFT JOIN serviciosinternacional si on si.idServicio = a.servicio
                left join `albaranesetiquetas` ae on a.`serviciocompleto` = ae.`serviciocompleto`
                left join `clientesetiquetas` ce on ae.idetiqueta = ce.idetiqueta
                left join `albaranes_ecommerce` aecom on aecom.serviciocompleto = a.serviciocompleto
                left join `clientesecommerce` cecom on cecom.idEcommerce = aecom.idTienda
                left join gestion_incidencias gi on gi.serviciocompleto = a.serviciocompleto 
                LEFT JOIN matchingalbruta mar ON mar.albmyimpackta = a.serviciocompleto
                WHERE a.idCliente='$idCliente' AND anulado='0' ";

            if ($idCliente == "4707") {
                $consulta .= " AND (a.tipo in ('E', 'Y', 'P') or a.grabacion = 'WSIN') " . $departamentoLigado;
            } else {
                $consulta .= " AND a.tipo IN ('E','Y','P') " . $departamentoLigado;
            }

            $consulta = $consulta . " AND a.fecha between '$desde' AND '$hasta' 
                AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_abonados where serviciocompletonuevo <> serviciocompletoanterior) 
                AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_refactura where serviciocompletonuevo <> serviciocompletoanterior) 
                AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_siniestros where serviciocompletonuevo <> serviciocompletoanterior) ";

            if (!empty($albaranDesde)) {
                if (!empty($albaranHasta))
                    $consulta = $consulta . " AND a.serviciocompleto between '$albaranDesde' AND '$albaranHasta'";
                else
                    $consulta = $consulta . " AND a.serviciocompleto = '$albaranDesde'";
            }



            if ($portesDebidos == "true")
                $consulta = $consulta . " AND a.portes='D' ";

            if ($portesPagados == "true")
                $consulta = $consulta . " AND a.portes='P' ";

            if ($retorno == "true")
                $consulta = $consulta . " AND a.retorno='S' ";

            if ($sabado == "true")
                $consulta = $consulta . " AND a.sabado='S' ";

            if ($albaranCliente == "true")
                $consulta = $consulta . " AND a.albaranCliente='S' ";

            if ($smsDestino == "true")
                $consulta = $consulta . " AND a.avisoSMS='S' ";

            if ($emailDestino == "true")
                $consulta = $consulta . " AND a.avisoEmailDestino='S' ";

            if ($emailOrigen == "true")
                $consulta = $consulta . " AND a.avisoEmailOrigen='S' ";

            if ($reembolso == "true")
                $consulta = $consulta . " AND a.rembolso > 0 ";

            if ($servicio != "0")
                $consulta = $consulta . " AND a.servicio='$servicio' ";

            if (!empty($pesoDesde)) {
                if (!empty($pesoHasta))
                    $consulta = $consulta . " AND a.peso between '$pesoDesde' AND '$pesoHasta'";
                else
                    $consulta = $consulta . " AND a.peso = '$pesoDesde'";
            }

            if (!empty($bultosDesde)) {
                if (!empty($bultosHasta))
                    $consulta = $consulta . " AND a.bultos between '$bultosDesde' AND '$bultosHasta'";
                else
                    $consulta = $consulta . " AND a.bultos = '$bultosDesde'";
            }

            if ($departamento != -1) {
                $consulta = $consulta . " AND a.codigodepartamento = '$departamento'";
            }

            if ($_SESSION["enviosGrupo"] == "1")
                $consulta = $consulta . " AND a.idUsuario IN(SELECT idUsuario FROM clientesusuariosgrupos WHERE idGrupo='" . $_SESSION["idGrupo"] . "') ";

            else if ($_SESSION["enviosUsuario"] == 1)
                $consulta = $consulta . " AND a.idUsuario='" . $_SESSION["idUsuario"] . "'";


            if ($portesDebidos == "true" || $portesPagados == "true" || $retorno == "true" || $sabado == "true" || $albaranCliente == "true" || $smsDestino == "true" || $emailDestino == "true" || $emailOrigen == "true" || $reembolso == "true" || $servicio != "0" || !empty($pesoDesde) || !empty($bultosDesde)) {
                $filtros = "1";
            } else {
                $filtros = "0";
            }

            $filtroEtiquetas = false;
            $contador = 0;
            $limite = count($etiquetasArray);
            $textoConsultaEtiquetas = " and ae.`idetiqueta` in (";
            for ($i = 0; $i < count($etiquetasArray); $i++) {
                $filtroEtiquetas = true;

                if ($etiquetasArray[$i][3]) {
                    $textoConsultaEtiquetas .= "'" . $etiquetasArray[$i][0] . "',";
                    $contador++;
                }
            }
            $textoConsultaEtiquetas = substr($textoConsultaEtiquetas, 0, -1);
            $textoConsultaEtiquetas .= ")";

            //si todas las etiquetas son visibles se ve todo.
            if ($contador == $limite) {
                $filtroEtiquetas = false;
            }

            if ($filtroEtiquetas && $contador > 0) {
                $consulta .= $textoConsultaEtiquetas;
            }
            $consulta .= "group by a.`serviciocompleto`";

            /*echo "<pre>";
                print_r($consulta); die;*/


            $arrayAlbaranesPostConsulta = [];
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                array_push($arrayAlbaranesPostConsulta, $pos[2]);
                $datos = explode(";", $pos[0]);
                $estadoMomento = $datos[0];
                $fechaEstado = $datos[1];
                $colorMomento = $datos[2];
                $inactivo = $pos[18];
                $dia = substr($pos[18], 8, 2);
                $mes = substr($pos[18], 5, 2);
                $ano = substr($pos[18], 0, 4);
                $hora = substr($pos[18], 11, 5);

                $tipoGrabacion = $pos[22];
                $packagingLogistica = $pos[21];
                $paisDestino = $pos[23];

                if ($inactivo == 1) {
                    $estadoMomento = "Pendiente aprobación";
                    $colorMomento = "#FF5733";
                }
                $arrayEtiquetas = $pos[19];
                $pattern = "/,/";
                $arrayEtiquetas = preg_split($pattern, $arrayEtiquetas);


                $arrayEtiquetasColor = $pos[20];
                $arrayEtiquetasColor = preg_split($pattern, $arrayEtiquetasColor);

                //AC-23/AC36
                //AC-119/132 Si no tiene tienda que no salga esta columna
                if ($tieneTienda == '1') {
                    $nombreTienda = $pos[24];
                    $nombreTienda != "" ?: $nombreTienda = "&nbsp;";
                    $logoTienda = $pos[25];
                    $logoTienda != "" ?: $logoTienda = "&nbsp;";
                    if ($logoTienda != "&nbsp;") {
                        switch ($logoTienda) {
                            case 'amazon':
                                $logoTienda = "<img src='./img/amazon_mini.png' alt='amazon_mini' height='15px'/>";
                                break;
                            case 'ebay':
                                $logoTienda = "<img src='./img/ebay_mini.png' alt='ebay_mini' height='15px'/>";
                                break;
                            case 'aliexpress':
                                $logoTienda = "<img src='./img/aliexpress_mini.png' alt='aliexpress_mini' height='15px'/>";
                                break;
                            case 'prestashop':
                                $logoTienda = "<img src='./img/prestashop_mini.png' alt='prestashop_mini' height='15px'/>";
                                break;
                            case 'shopify':
                                $logoTienda = "<img src='./img/shopify_mini.png' alt='shopify_mini' height='15px'/>";
                                break;
                            case 'woocommerce':
                                $logoTienda = "<img src='./img/woocommerce_mini.png' alt='woocommerce_mini' height='15px'/>";
                                break;
                        }
                    }
                } else {
                    $logoTienda = "";
                }

                if ($pos[27] != null) {
                    $tipo = explode("|", $pos[27])[0];
                    $fechaLectura = explode("|", $pos[27])[1];
                } else {
                    $tipo = 0;
                    $fechaLectura = null;
                }
                $participado = "0";
                $participado = $pos[28];

                $htmlGestiones = "";
                if ((intval($pos[26]) == 1 && $tipo == "ATC") || $tipo == "ATC" && $fechaLectura == "SIN FECHA" && $participado > 0) {
                    $htmlGestiones = "<img albaran='" . $pos[2] . "' class='mensajeUser' src='./img/new_message.png' alt='new_message' height='20px'/>";
                }

            ?>

                <tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;" id="<?php echo 'tabla_albaranes_fila_' . $pos[0]; ?>">
                    <!-- AC-23/AC38 -->
                    <td style="white-space:nowrap;">
                        <div><input type="checkbox" name="checkBox<?= $pos[2] ?>" id="checkBox<?= $pos[2] ?>" style="display: block;" class="checkAlbaranes"></div>
                    </td>
                    <!-- AC-100/AC-110 -->
                    <!-- AC-119/132 Si no tiene tienda que no salga esta columna-->
                    <?php if ($_SESSION['avisoGestionIncidencia'] == 1) {
                    ?><td style="white-space:nowrap;"><?php echo $htmlGestiones ?></td><?php
                                                                                    } ?>
                    <?php
                    if ($tieneTienda == '1') {
                    ?>
                        <!-- AC-23/AC-36 -->
                        <td class="tabla_albaranes_tienda" style="white-space:nowrap;"><?php echo $logoTienda . " " . $nombreTienda ?></td>
                    <?php
                    }
                    ?>
                    <td style="white-space:nowrap;"><?php if (!empty($pos[0])) { ?><div style="border: 1px solid <?php echo $colorMomento; ?>; color:<?php echo $colorMomento; ?>; padding:7px; float:left;">
                                <div style="float:left; white-space:nowrap;"><?php echo $estadoMomento; ?></div>
                            </div><?php } ?></td>
                    <td style="white-space:nowrap;"><?php echo $fechaEstado; ?></td>
                    <td style="white-space:nowrap;"><?php echo $pos[1]; ?></td>
                    <td style="white-space:nowrap;">
                        <envio><?php echo $pos[2]; ?></envio>
                    </td>
                    <td style="white-space:nowrap;"><?php echo $pos[29]; ?></td>
                    <td style="white-space:nowrap;"><?php echo $pos[30]; ?></td>
                    <td style="white-space:nowrap;"><?php echo $pos[3]; ?></td>
                    <td style="white-space:nowrap;"><?php echo $pos[4]; ?></td>
                    <td style="white-space:nowrap;"><?php echo $pos[5]; ?></td>
                    <td style="white-space:nowrap;"><?php echo $pos[6]; ?></td>
                    <td style="white-space:nowrap;"><?php echo $pos[7]; ?></td>
                    <td style="white-space:nowrap;"><?php echo $pos[8]; ?></td>
                    <td style="white-space:nowrap;"><?php echo $pos[10]; ?></td>
                    <td style="white-space:nowrap;"><?php echo $pos[9]; ?></td>
                    <td style="white-space:nowrap;">
                        <?php
                        $html = "";
                        for ($i = 0; $i < count($arrayEtiquetas); $i++) {
                            $html .= '<div class="etiqueta" style="cursor:default; background:#' . $arrayEtiquetasColor[$i] . '">';
                            $html .= '<div style="float:left; margin-top:3px; white-space: nowrap;">' . $arrayEtiquetas[$i] . '</div>';
                            $html .= '</div>';
                        }
                        echo $html;
                        ?>
                    </td>
                    <td align="right"><img guid="menuButton_<?= $pos[2] ?>" id="boton_mostrar_menu_individual_albaran" style="cursor:pointer;" onclick="mostrar_menu_albaran(<?php echo $pos[2]; ?>, event.pageY, event.pageX, '<?php echo $pos[17]; ?>', '', '<?php echo $pos[9]; ?>', '<?php echo $estadoMomento; ?>', '<?php echo $packagingLogistica; ?>', '<?php echo $tipoGrabacion; ?>', '<?php echo $paisDestino ?>');" src="img/menu2.png" width="5" height="20" /></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

    <div id="menu_individual_albaran" style="float:left; position:absolute; z-index:1; width:210px; color:#FFF; display:none;background:#FFF"></div>
    <!--AC-23/AC-38-->
    <div id="menu_acciones_masivas" style="float:left; position:absolute; z-index:1; width:210px; color:#FFF; display:none;"></div>

    <input type="text" name="portapapeles" id="portapapeles" style="border-width:0px; color:#FFF;" />
    <script>
        if (tieneTienda == '0') {
            $("#tabla_albaranes_tienda").css("display", "none");
            $("#tabla_albaranes_tienda").css("width", "0px");
            $(".tabla_albaranes_tienda").css("display", "none");
            $(".tabla_albaranes_tienda").css("width", "0px");
        }
        if ('<?php echo $filtros ?>' == '1')
            document.getElementById('boton_abrir_filtros_albaranes').src = "img/filtros2.png";
        else
            document.getElementById('boton_abrir_filtros_albaranes').src = "img/filtros.png";





        function abrir_parcel_shop(albaran, url) {
            $('#sombra2').fadeIn(100);
            var parametros = {
                "albaran": albaran
            }

            $.ajax({
                data: parametros,
                url: url,
                type: 'post',
                success: function(response) {
                    $("#mostrar_parcel_shop").html(response);
                    $('#ventana_parcel_shop').delay(100);
                    $('#ventana_parcel_shop').fadeIn(300);
                }
            });
        }

        //AC-23/AC-38
        //funcion que marca o desmarca todos los albaranes
        function toggleSeleccionAlbaranes() {
            /*comportamiento:
            1º Si no hay ningun albaran seleccionado, y clico el header, los marco todos, header queda marcado
            2º Si hay alguno seleccionado, y clico header, los marco todos, header queda marcado
            3º Si header marcado, y lo clico quito todos
            */
            if ($("input[id=selectAllShipments]").is(":checked")) {
                $("input[id^=checkBox]").each(function(index, element) {
                    $(this).prop("checked", true);
                });
            } else {
                $("input[id^=checkBox]").each(function(index, element) {
                    $(this).prop("checked", false);
                });
            }
        }


        $(".mensajeUser").hover(function() {
                $(this).prop("src", "./img/new_message_over.png");
            },
            function() {
                $(this).prop("src", "./img/new_message.png");
            }
        );

        $(".mensajeUser").click(function() {
            var albaranTemporal = $(this).attr("albaran");
            gestionar(albaranTemporal);
        });

        function duplicar_envio(albaran) {
            $("#sombra").fadeIn(100);
            var parametros = {
                "albaran": albaran
            };
            $.ajax({
                data: parametros,
                url: 'cargar_albaran_duplicar.php',
                type: 'post',
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                    $('#sombra').fadeIn(100);
                    $("#cargando").fadeIn(100);
                    $("#nuevo_envio_formulario_pais_destino").val(response.paisdestino);
                    $("#nuevo_envio_formulario_pais_destino").keyup();
                    $("#nuevo_envio_formulario_pais_destino").change();
                    $("#selectorPaisesnuevo_envio_formulario_pais_destino > div").click();
                    seleccionarPais($("#nuevo_envio_formulario_pais_destino").val(), 'nuevo_envio_formulario_pais_destino');
                    $("#nuevo_envio_formulario_servicio").focus();
                    $("#nuevo_envio_formulario_pais_destino").focus();
                    $("#nuevo_envio_formulario_pais_destino").blur();
                    $("#nuevo_envio_formulario_referencia").val(response.referencia);
                    $("#nuevo_envio_formulario_departamento_nombre").val(response.codigoDepartamento);
                    $("#nuevo_envio_formulario_buscar_destinatario").val(response.destinatario);
                    $("#nuevo_envio_formulario_cp_destino").val(response.codigopostaldestino);
                    $("#nuevo_envio_formulario_cp_destino").change();
                    $("#nuevo_envio_formulario_poblacion_destino").val(response.poblaciondestino);
                    $("#nuevo_envio_formulario_direccion_destino").val(response.direcciondestino);
                    $("#nuevo_envio_formulario_telefono_destino").val(response.telefonodestino);
                    $("#nuevo_envio_formulario_movil_destino").val(response.movildestino);
                    $("#nuevo_envio_formulario_email_destino").val(response.emaildestino);
                    $("#nuevo_envio_formulario_observaciones_destino").val(response.observaciones);
                    $("#nuevo_envio_formulario_formulario").val(response.bultos);
                    $("#nuevo_envio_formulario_peso_total").val(response.peso);
                    $("#nuevo_envio_formulario_reembolso").val(response.rembolso);
                    $("#nuevo_envio_formulario_anticipo").val(response.anticipo);
                    $("#nuevo_envio_formulario_valor").val(response.valor);
                    $("#nuevo_envio_formulario_descripcion").val(response.descripcionmercancia);
                    if (response.retorno == "S") {
                        $("#nuevo_envio_formulario_retorno").prop('checked', true);
                    } else {
                        $("#nuevo_envio_formulario_retorno").prop('checked', false);
                    }

                    if (response.avisosms == "S") {
                        $("#nuevo_envio_formulario_aviso_sms").prop('checked', true);
                    } else {
                        $("#nuevo_envio_formulario_aviso_sms").prop('checked', false);
                    }

                    if (response.albarancliente == "S") {
                        $("#nuevo_envio_formulario_albaran_cliente").prop('checked', true);
                    } else {
                        $("#nuevo_envio_formulario_albaran_cliente").prop('checked', false);
                    }

                    if (response.sabado == "S") {
                        $("#nuevo_envio_formulario_sabado").prop('checked', true);
                    } else {
                        $("#nuevo_envio_formulario_sabado").prop('checked', false);
                    }

                    if (response.avisoemaildestino == "S") {
                        $("#nuevo_envio_formulario_aviso_email_destino").prop('checked', true);
                    } else {
                        $("#nuevo_envio_formulario_aviso_email_destino").prop('checked', false);
                    }

                    if (response.avisoemailorigen == "S") {
                        $("#nuevo_envio_formulario_aviso_email_origen").prop('checked', true);
                    } else {
                        $("#nuevo_envio_formulario_aviso_email_origen").prop('checked', false);
                    }


                    if (response.retorno == "S") {
                        $("#nuevo_envio_retorno").prop('checked', true);
                    } else {
                        $("#nuevo_envio_retorno").prop('checked', false);
                    }

                    if (response.avisosms == "S") {
                        $("#nuevo_envio_aviso_sms").prop('checked', true);
                    } else {
                        $("#nuevo_envio_aviso_sms").prop('checked', false);
                    }

                    if (response.albarancliente == "S") {
                        $("#nuevo_envio_albaran_cliente").prop('checked', true);
                    } else {
                        $("#nuevo_envio_albaran_cliente").prop('checked', false);
                    }

                    if (response.sabado == "S") {
                        $("#nuevo_envio_sabado").prop('checked', true);
                    } else {
                        $("#nuevo_envio_sabado").prop('checked', false);
                    }

                    if (response.avisoemaildestino == "S") {
                        $("#nuevo_envio_aviso_email_destino").prop('checked', true);
                    } else {
                        $("#nuevo_envio_aviso_email_destino").prop('checked', false);
                    }

                    if (response.avisoemailorigen == "S") {
                        $("#nuevo_envio_aviso_email_origen").prop('checked', true);
                    } else {
                        $("#nuevo_envio_aviso_email_origen").prop('checked', false);
                    }

                    //wizard
                    var origen = 'listado_buscar_destinatario';
                    var destinatario = response.destinatario;
                    var direccion = response.direcciondestino;
                    var poblacion = response.poblaciondestino;
                    var codigoPostal = response.codigopostaldestino;
                    var telefono = response.telefonodestino;
                    var email = response.emaildestino;
                    var movil = response.movildestino;
                    var observaciones = response.observaciones;
                    var avisoSMS = response.avisosms;
                    var avisoEmail = response.avisoemaildestino;
                    paisAnterior = $('#nuevo_envio_formulario_pais_destino').val();
                    var pais = response.paisdestino;

                    if (pais.toUpperCase() == "ESPAÑA" && codigoPostal.length == 4) {
                        pais = "PORTUGAL";
                    }

                    consultarServiciosDisponibles(pais, $("#nuevo_envio_formulario_tipo option:selected").attr("idoption"), $("#nuevo_envio_formulario_cp_destino").val(), "nuevo_envio_formulario_servicio");

                    if (pais.toUpperCase() == "ESPAÑA" || pais.toUpperCase() == "PORTUGAL" || pais.toUpperCase() == "ANDORRA") {
                        permiteCanlizar = true;
                        seleccionarPais(pais.toUpperCase(), origen);
                        if (paisAnterior.toUpperCase() == "ESPAÑA" || paisAnterior.toUpperCase() == "PORTUGAL" || paisAnterior.toUpperCase() == "ANDORRA") {
                            seleccionarPais(pais.toUpperCase(), origen);
                            nuevoEnvioPais = pais.toUpperCase();
                        } else {
                            nuevoEnvioPais = pais.toUpperCase();
                            consultarServiciosDisponibles(pais, $("#nuevo_envio_formulario_tipo option:selected").attr("idoption"), $("#nuevo_envio_formulario_cp_destino").val(), "nuevo_envio_formulario_servicio");
                        }
                    } else {
                        permiteCanlizar = false;
                        $("#boton_nuevo_envio_siguiente_destino").css({
                            "margin-top": "112px"
                        });
                        $("#boton_nuevo_envio_atras_destino").css({
                            "margin-top": "112px"
                        });
                    }
                    if (canalizacion(codigoPostal, poblacion, origen) == true) {
                        if (origen == "listado_buscar_destinatario") {
                            nuevoEnvioDestinatario = destinatario;
                            nuevoEnvioCp = codigoPostal;
                            nuevoEnvioPoblacion = poblacion;
                            nuevoEnvioDireccion = direccion;
                            nuevoEnvioTelefono = telefono;
                            nuevoEnvioMovil = movil;
                            nuevoEnvioEmail = email;
                            nuevoEnvioObservaciones = observaciones;
                            nuevoEnvioPais = pais.toUpperCase();
                            if (avisoEmail == "S")
                                document.getElementById('nuevo_envio_aviso_email_destino').checked = true;
                            else
                                document.getElementById('nuevo_envio_aviso_email_destino').checked = false;
                            if (avisoSMS == "S")
                                document.getElementById('nuevo_envio_aviso_sms').checked = true;
                            else
                                document.getElementById('nuevo_envio_aviso_sms').checked = false;
                            var html = "";
                            html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + destinatario + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: -</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + direccion + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + codigoPostal + '&nbsp;' + poblacion + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + pais.toUpperCase() + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + telefono + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Móvil: ' + movil + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Email: ' + email + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; margin-bottom:12px; width: 470px; overflow: hidden; height: 16px;">Observaciones: ' + observaciones + '</div>';
                            document.getElementById('datos_destinatario').innerHTML = html;
                            html = "";
                            html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                            html = html + '<div style="float:left; margin-top: -5px; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_destino();" onmousemove="mostrar_title(\'Editar destino\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                            html = html + '<div style="float:left; width: 180px; height: 30px; overflow: hidden;">' + direccion + ', ' + codigoPostal + ' ' + poblacion + '</div>';
                            html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + pais.toUpperCase() + '</div>';
                            document.getElementById('nuevo_envios_resumen_destino').innerHTML = html
                            html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + destinatario + '</div>';
                            html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + direccion + ', ' + codigoPostal + ' ' + poblacion + '</div>';
                            html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + pais.toUpperCase() + '</div>';
                            document.getElementById('nuevo_envios_resumen_destino_resumen').innerHTML = html
                            document.getElementById('boton_nuevo_envio_siguiente_destino').focus();
                            //$("#nuevo_envio_servicio option[value='019']").attr("selected", "selected").change();

                        } else if (origen == "listado_formulario_buscar_destinatario") {
                            $('#nuevo_envio_formulario_buscar_destinatario').val(destinatario);
                            document.getElementById('nuevo_envio_formulario_cp_destino').value = codigoPostal;
                            document.getElementById('nuevo_envio_formulario_poblacion_destino').value = poblacion;
                            document.getElementById('nuevo_envio_formulario_direccion_destino').value = direccion;
                            document.getElementById('nuevo_envio_formulario_telefono_destino').value = telefono;
                            document.getElementById('nuevo_envio_formulario_movil_destino').value = movil;
                            document.getElementById('nuevo_envio_formulario_email_destino').value = email;
                            document.getElementById('nuevo_envio_formulario_observaciones_destino').value = observaciones;
                            $("#nuevo_envio_formulario_pais_destino").val(pais.toUpperCase());
                            var e = jQuery.Event("keyup");
                            e.keyCode = 13;
                            $("#nuevo_envio_formulario_pais_destino").val(pais.toUpperCase()).trigger(e);
                            seleccionarPais(pais.toUpperCase(), 'nuevo_envio_formulario_pais_destino');
                            if (avisoEmail == "S")
                                document.getElementById('nuevo_envio_formulario_aviso_email_destino').checked = true;
                            else
                                document.getElementById('nuevo_envio_formulario_aviso_email_destino').checked = false;
                            if (avisoSMS == "S")
                                document.getElementById('nuevo_envio_formulario_aviso_sms').checked = true;
                            else
                                document.getElementById('nuevo_envio_formulario_aviso_sms').checked = false;
                            document.getElementById('nuevo_envio_formulario_cp_destino').focus();

                            //$("#nuevo_envio_formulario_servicio option[value='019']").attr("selected", "selected").change();

                        }
                    } else {
                        if (origen == "listado_buscar_destinatario") {
                            document.getElementById('nuevo_envio_resumen_mas_info').style.display = "none";
                            document.getElementById('datos_destinatario').innerHTML = "";
                            document.getElementById('nuevo_envio_aviso_email_destino').checked = false;
                            document.getElementById('nuevo_envio_aviso_sms').checked = false;
                            document.getElementById('boton_nuevo_envio_siguiente_destino').style.marginTop = "340px";
                            document.getElementById('boton_nuevo_envio_atras_destino').style.marginTop = "340px";
                            nuevoEnvioDestinatario = destinatario;
                            nuevoEnvioCp = "";
                            nuevoEnvioPoblacion = "";
                            nuevoEnvioDireccion = direccion;
                            nuevoEnvioTelefono = telefono;
                            nuevoEnvioMovil = movil;
                            nuevoEnvioEmail = email;
                            nuevoEnvioObservaciones = observaciones;
                            nuevoEnvioPais = pais;
                            if (avisoEmail == "S")
                                document.getElementById('nuevo_envio_aviso_email_destino').checked = true;
                            else
                                document.getElementById('nuevo_envio_aviso_email_destino').checked = false;
                            if (avisoSMS == "S")
                                document.getElementById('nuevo_envio_aviso_sms').checked = true;
                            else
                                document.getElementById('nuevo_envio_aviso_sms').checked = false;
                            document.getElementById('nuevo_envio_buscar_destinatario').value = "";
                        } else if (origen == "listado_formulario_buscar_destinatario") {
                            document.getElementById('nuevo_envio_formulario_buscar_destinatario').value = destinatario;
                            document.getElementById('nuevo_envio_formulario_cp_destino').value = "";
                            document.getElementById('nuevo_envio_formulario_poblacion_destino').value = "";
                            document.getElementById('nuevo_envio_formulario_direccion_destino').value = direccion;
                            document.getElementById('nuevo_envio_formulario_telefono_destino').value = telefono;
                            document.getElementById('nuevo_envio_formulario_movil_destino').value = movil;
                            document.getElementById('nuevo_envio_formulario_email_destino').value = email;
                            document.getElementById('nuevo_envio_formulario_observaciones_destino').value = observaciones;
                            $("#nuevo_envio_formulario_destino").val(pais);
                            if (avisoEmail == "S")
                                document.getElementById('nuevo_envio_formulario_aviso_email_destino').checked = true;
                            else
                                document.getElementById('nuevo_envio_formulario_aviso_email_destino').checked = false;
                            if (avisoSMS == "S")
                                document.getElementById('nuevo_envio_formulario_aviso_sms').checked = true;
                            else
                                document.getElementById('nuevo_envio_formulario_aviso_sms').checked = false;
                        }
                        var html = '<div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; width: 342px; margin-left:10px; margin-top:15px; margin-bottom:14px;">El código postal ' + codigoPostal + ' no corresponde a la población ' + poblacion + '. Indique la población correcta.</div>';
                        document.getElementById('seleccion_poblacion_aviso').innerHTML = html;
                        setTimeout(function() {
                            document.getElementById("seleccion_poblacion_buscar").focus();
                        }, 300);
                        $('#sombra').fadeIn(100);
                        $('#ventana_seleccion_poblacion').delay(100);
                        $('#ventana_seleccion_poblacion').fadeIn(300);
                    }

                    buscar_destinatario_nuevo_envio("", origen);
                    setTimeout(() => {
                        nuevo_envio_scroll(-496, false);
                        setTimeout(() => {
                            nuevo_envio_scroll(0, false);
                        }, 350);
                        $("#nuevo_envio_buscar_destinatario").blur();
                        $("#boton_nuevo_envio_siguiente_origen").focus();
                        $("#sombra").hide();
                        $("#cargando").hide();
                    }, 350);


                }
            });
        }
    </script>