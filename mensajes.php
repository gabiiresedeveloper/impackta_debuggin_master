<?php
//AC-152
$idGestionCargar = -1;
$idSiniestroCargar = -1;
if (isset($_GET["id"])) {
    try {
        session_start();
    } catch (Exception $e) {
        //throw $th;
    }
    if (isset($_SESSION["idUsuario"])) {
        $idGestionCargar = $_GET["id"];
    } else {
        header("Location: index.php?redirect=mensajes&id=" . $_GET["id"]);
        exit();
    }
} else if (isset($_GET["siniestro"])) {
    try {
        session_start();
    } catch (Exception $e) {
        //throw $th;
    }
    if (isset($_SESSION["idUsuario"])) {
        $idSiniestroCargar = $_GET["siniestro"];
    } else {
        header("Location: index.php?redirect=mensajesSiniestro&siniestro=" . $_GET["siniestro"]);
        exit();
    }
}
include 'menu_izquierda.php';
include 'menu_superior.php';
$fechaActual = date("d/m/Y");
if (isset($_GET["idMensaje"]))
    $idMensaje = $_GET["idMensaje"];
else
    $idMensaje = -1;

if (isset($_GET["siniestro"]))
    $idSiniestro = $_GET["siniestro"];
else
    $idSiniestro = -1;



if (isset($_GET["novedades"])) {
    ?>
    <script>
        $(document).ready(function () {
            ver('NOVEDADES');
        });
    </script>
    <?php
}

?>

<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Impackta - Mensajes</title>
    <style>
        @media screen and (max-width: 1615px) {
            #div_lector {
                width: 754px;
            }
        }

        @media screen and (max-width: 1210px) {
            #div_lector {
                width: 357px;
            }
        }

        .burbuja {
            float: left;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            border: 2px solid #1AC1F0;
            background-color: white;
        }

        .rayaEstados {
            float: left;
            position: relative;
            height: 0px;
            width: calc(100% - 105px);
            border: 1px solid #1AC1F0;
            top: 15px;
            z-index: -1;
            margin-left: 45px;
        }

        .contenedorBurbuja {
            float: left;
            width: calc(100% / 8);
        }

        .contenedorBurbujaR {
            float: left;
            width: calc(100% / 7);
        }

        .cajaAdjunto {
            background-color: #F0F0F1;
            width: calc((100% / 3) - 44px);
            padding: 5px;
            float: left;
            margin-top: 10px;
        }
    </style>
    <script>
        $(document).ready(function () {
            $("#cargandoFichero").hide();
            if (<?= $idGestionCargar ?> != -1) {
                $('#sombra').show();
                $('#cargando').show();
                setTimeout(() => {
                    ver('GESTIONES');
                    cargar_gestion(<?= $idGestionCargar ?>, undefined);
                    $('#sombra').hide();
                    $('#cargando').hide();
                }, 2000);
            } else if (<?= $idSiniestroCargar ?> != -1) {
                $('#sombra').show();
                $('#cargando').show();
                setTimeout(() => {
                    ver('SINIESTROS');
                    cargar_siniestro(<?= $idSiniestroCargar ?>, 1);
                    $('#sombra').hide();
                    $('#cargando').hide();
                }, 2000);
            }
            comprobar_notificaciones();
        });

        var idMensaje = <?php echo $idMensaje; ?>;
        var idNovedad = 0;

        var mensajes = new Array();
        var novedades = new Array();

        function cargar_mensajes() {
            var parametros = {
                "limite": ""
            };
            $.ajax({
                data: parametros,
                url: 'cargar_mensajes.php',
                type: 'post',
                success: function (response) {
                    mensajes = response;
                    if (mensajes == undefined || mensajes.length == 0) {
                        dibujar_mensajes("");
                        return false;
                    } else {
                        dibujar_mensajes("");
                        var leido = "N";
                        var num = 0;
                        if (idMensaje == 0) {
                            idMensaje = mensajes[0][0];
                            leido = mensajes[0][5];
                        } else {
                            var existe = false;
                            var i = 0;
                            while (i < mensajes.length && existe == false) {
                                if (idMensaje == mensajes[i][0]) {
                                    existe = true;
                                    num = i;
                                    leido = mensajes[i][5];
                                }
                                i = i + 1;
                            }
                        }
                        if (idMensaje != -1)
                            cargar_mensaje(idMensaje, leido, num);
                    }
                },
                dataType: "json"
            });
        }





        function dibujar_mensajes(buscar, indice) {
            console.log(mensajes);
            if (mensajes == undefined || mensajes.length == 0) {
                var tabla = "<table id='tablaMensajes'><thead><th>&nbsp;</th></thead><tbody>";
                var tablaFinal = "</tbody></table>";
                document.getElementById("mostrar_mensajes").innerHTML = tabla + tablaFinal;
                $("#tablaMensajes").dataTable({
                    "drawCallback": function (settings) {
                        $("#tablaMensajes thead").remove();
                    },
                    pageLength: 3,
                    pagingType: 'simple',
                    "ordering": false, //IACI-1 Orden de columnas
                });
                $("#tablaMensajes_length").hide();
                $("#input_tablaMensajes_filter").attr("placeholder", "Asunto, Remitente, etc...").css("width", "369px");
                return false;
            }
            if (indice == undefined) {
                indice = 0;
            }
            if (mensajes[indice].length > 0) {
                var html = ''
                var leido = '';
                for (i = 0; i < mensajes.length; i++) {
                    var mostrar = false;
                    if (buscar.length > 0) {
                        idMensaje = 0;
                        if (mensajes[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || mensajes[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                            mostrar = true;
                    } else {
                        mostrar = true;
                    }
                    if (mostrar == true) {
                        if (idMensaje == mensajes[i][0])
                            leido = mensajes[i][5];
                        var anchura = "calc(100% - 5px)";
                        html += "<tr><td>";
                        if (mensajes[i][5] == "N") {
                            anchura = "calc(100% - 15px)";
                            html = html + '<div id="mensaje_no_leido_' + mensajes[i][0] + '" style="float:left; width:10px; background:#1ac1f0; height:114px;">&nbsp;</div>';
                        }
                        html = html + '<div id="mensaje_' + mensajes[i][0] + '" style="float:left; width:' + anchura + '; background:#f0f0f1; border: 2px solid #f0f0f1;">';
                        html = html + '<div style="float:left; margin-left:10px; width: calc(100% - 50px); cursor:pointer;" onclick="cargar_mensaje(' + mensajes[i][0] + ', \'' + mensajes[i][5] + '\', ' + i + ')">';
                        html = html + "<div style='float:left; margin-top:15px; font-family:\"negrita\"; width:calc(100% - 75px); text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;'>" + mensajes[i][1] + "</div>";
                        html = html + "<div style='float:left; margin-top:15px; font-size:12px; color:#949599; width:70px; text-align:right'>" + mensajes[i][4] + "</div>";
                        html = html + "<div style='float:left; margin-top:5px; width:100%; text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;'>" + mensajes[i][2] + "</div>";
                        html = html + "<div style='float:left; margin-top:5px; width:100%; color: #949599; font-size:12px; overflow:hidden; height:33px; margin-bottom:20px;'>" + mensajes[i][3] + "</div>";
                        html = html + '</div>';
                        html = html + '<div style="float:left;" onclick="borrar_mensaje(' + mensajes[i][0] + ')">';
                        html = html + '<div  onmousemove="mostrar_title(\'Eliminar\', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; margin-top:13px; margin-left:10px; width:20px; cursor:pointer"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                        html = html + '</div>';
                        html = html + '</div></tr></td>';
                    }
                }
                var tabla = "<table id='tablaMensajes'><thead><th>&nbsp;</th></thead><tbody>";
                var tablaFinal = "</tbody></table>";
                document.getElementById("mostrar_mensajes").innerHTML = tabla + html + tablaFinal;
                $("#tablaMensajes").dataTable({
                    "drawCallback": function (settings) {
                        $("#tablaMensajes thead").remove();
                    },
                    pageLength: 3,
                    pagingType: 'simple',
                    "ordering": false, //IACI-1 Orden de columnas
                });
                $("#tablaMensajes_length").hide();
                $("#input_tablaMensajes_filter").attr("placeholder", "Asunto, Remitente, etc...").css("width", "369px");
            }
        }

        function cargar_mensaje(mensaje, leido, i) {
            //AC-100/AC-109
            //todo a gris
            $("div[id^=mensaje_").css("border-color", "#f0f0f1");
            if (idMensaje != 0)
                document.getElementById('mensaje_' + mensaje).style.borderColor = "#f0f0f1";
            document.getElementById('mensaje_' + mensaje).style.borderColor = "#1ac1f0";
            idMensaje = mensaje;
            if (leido == "N") {
                document.getElementById('mensaje_no_leido_' + mensaje).style.display = "none";
                document.getElementById('mensaje_' + mensaje).style.width = "calc(100% - 5px)";
                mensajes[i][5] = "S";
            }
            var parametros = {
                "idMensaje": idMensaje
            }
            $.ajax({
                data: parametros,
                url: 'cargar_mensaje.php',
                type: 'post',
                success: function (response) {
                    $("#div_lector").html(response);
                    comprobar_mensajes();
                }
            });
        }

        function borrar_mensaje(mensaje) {
            if (confirm("¿Seguro que desea eliminar el mensaje?")) {
                var parametros = {
                    "idMensaje": mensaje
                }
                $.ajax({
                    data: parametros,
                    url: 'borrar_mensaje.php',
                    type: 'post',
                    success: function (response) {
                        idMensaje = 0;
                        if (response == 0) {
                            idMensaje = -1;
                            document.getElementById("mostrar_mensajes").innerHTML = "";
                            document.getElementById("div_lector").innerHTML = "";
                        }
                        cargar_mensajes();
                        comprobar_mensajes();
                    },
                    dataType: "json"
                });
            }
        }

        function aprobar_pedido(id) {
            var parametros = {
                "idSalida": id,
                "idMensaje": idMensaje
            };
            $.ajax({
                data: parametros,
                url: 'aprobar_pedido2.php',
                type: 'post',
                success: function (response) {
                    if (response[0] == true) {
                        var parametros = {
                            "idMensaje": idMensaje
                        }
                        $.ajax({
                            data: parametros,
                            url: 'borrar_mensaje.php',
                            type: 'post',
                            success: function (response) {
                                idMensaje = 0;
                                if (response == 0) {
                                    idMensaje = -1;
                                    document.getElementById("mostrar_mensajes").innerHTML = "";
                                    document.getElementById("div_lector").innerHTML = "";
                                }
                                cargar_mensajes();
                                comprobar_mensajes();
                            },
                            dataType: "json"
                        });
                    } else {
                        Swal.fire({
                            text: response[1]
                        });
                    }
                },
                dataType: "json"
            });
        }

        function denegar_pedido(id) {
            var parametros = {
                "idSalida": id,
                "idMensaje": idMensaje
            };
            $.ajax({
                data: parametros,
                url: 'denegar_pedido2.php',
                type: 'post',
                success: function (response) {
                    if (response[0] == true) {
                        var parametros = {
                            "idMensaje": idMensaje
                        }
                        $.ajax({
                            data: parametros,
                            url: 'borrar_mensaje.php',
                            type: 'post',
                            success: function (response) {
                                idMensaje = 0;
                                if (response == 0) {
                                    idMensaje = -1;
                                    document.getElementById("mostrar_mensajes").innerHTML = "";
                                    document.getElementById("div_lector").innerHTML = "";
                                }
                                cargar_mensajes();
                                comprobar_mensajes();
                            },
                            dataType: "json"
                        });
                    } else {
                        Swal.fire({
                            text: response[1]
                        });
                    }
                },
                dataType: "json"
            });
        }

        function aprobar_recogida(id) {
            var parametros = {
                "idRecogida": id,
                "idMensaje": idMensaje
            };
            $.ajax({
                data: parametros,
                url: 'aprobar_recogida2.php',
                type: 'post',
                success: function (response) {
                    if (response[0] == true) {
                        var parametros = {
                            "idMensaje": idMensaje
                        }
                        $.ajax({
                            data: parametros,
                            url: 'borrar_mensaje.php',
                            type: 'post',
                            success: function (response) {
                                idMensaje = 0;
                                if (response == 0) {
                                    idMensaje = -1;
                                    document.getElementById("mostrar_mensajes").innerHTML = "";
                                    document.getElementById("div_lector").innerHTML = "";
                                }
                                cargar_mensajes();
                                comprobar_mensajes();
                            },
                            dataType: "json"
                        });
                    } else {
                        Swal.fire({
                            text: response[1]
                        });
                    }
                },
                dataType: "json"
            });
        }

        function denegar_recogida(id) {
            var parametros = {
                "idRecogida": id,
                "idMensaje": idMensaje
            };
            $.ajax({
                data: parametros,
                url: 'denegar_recogida2.php',
                type: 'post',
                success: function (response) {
                    if (response[0] == true) {
                        var parametros = {
                            "idMensaje": idMensaje
                        }
                        $.ajax({
                            data: parametros,
                            url: 'borrar_mensaje.php',
                            type: 'post',
                            success: function (response) {
                                idMensaje = 0;
                                if (response == 0) {
                                    idMensaje = -1;
                                    document.getElementById("mostrar_mensajes").innerHTML = "";
                                    document.getElementById("div_lector").innerHTML = "";
                                }
                                cargar_mensajes();
                                comprobar_mensajes();
                            },
                            dataType: "json"
                        });
                    } else {
                        Swal.fire({
                            text: response[1]
                        });
                    }
                },
                dataType: "json"
            });
        }

        function aprobar_envio(id) {
            var parametros = {
                "albaran": id,
                "idMensaje": idMensaje
            };
            $.ajax({
                data: parametros,
                url: 'aprobar_envio2.php',
                type: 'post',
                success: function (response) {

                    if (response[0] == true) {
                        var parametros = {
                            "idMensaje": idMensaje
                        }
                        $.ajax({
                            data: parametros,
                            url: 'borrar_mensaje.php',
                            type: 'post',
                            success: function (response) {
                                idMensaje = 0;
                                if (response == 0) {
                                    idMensaje = -1;
                                    document.getElementById("mostrar_mensajes").innerHTML = "";
                                    document.getElementById("div_lector").innerHTML = "";
                                }
                                cargar_mensajes();
                                comprobar_mensajes();
                            },
                            dataType: "json"
                        });
                    } else {
                        Swal.fire({
                            text: response[1]
                        });
                    }
                },
                dataType: "json"
            });
        }

        function denegar_envio(id) {
            var parametros = {
                "albaran": id,
                "idMensaje": idMensaje
            };
            $.ajax({
                data: parametros,
                url: 'denegar_envio2.php',
                type: 'post',
                success: function (response) {
                    if (response[0] == true) {
                        var parametros = {
                            "idMensaje": idMensaje
                        }
                        $.ajax({
                            data: parametros,
                            url: 'borrar_mensaje.php',
                            type: 'post',
                            success: function (response) {
                                idMensaje = 0;
                                if (response == 0) {
                                    idMensaje = -1;
                                    document.getElementById("mostrar_mensajes").innerHTML = "";
                                    document.getElementById("div_lector").innerHTML = "";
                                }
                                cargar_mensajes();
                                comprobar_mensajes();
                            },
                            dataType: "json"
                        });
                    } else {
                        Swal.fire({
                            text: response[1]
                        });
                    }
                },
                dataType: "json"
            });
        }











        function aprobar_pedido2(id) {
            var parametros = {
                "idSalida": id,
                "idMensaje": idMensaje
            };
            $.ajax({
                data: parametros,
                url: 'aprobar_pedido4.php',
                type: 'post',
                success: function (response) {
                    if (response[0] == true) {
                        var parametros = {
                            "idMensaje": idMensaje
                        }
                        $.ajax({
                            data: parametros,
                            url: 'borrar_mensaje.php',
                            type: 'post',
                            success: function (response) {
                                idMensaje = 0;
                                if (response == 0) {
                                    idMensaje = -1;
                                    document.getElementById("mostrar_mensajes").innerHTML = "";
                                    document.getElementById("div_lector").innerHTML = "";
                                }
                                cargar_mensajes();
                                comprobar_mensajes();
                            },
                            dataType: "json"
                        });
                    } else {
                        Swal.fire({
                            text: response[1]
                        });
                    }
                },
                dataType: "json"
            });
        }

        function denegar_pedido2(id) {
            var parametros = {
                "idSalida": id,
                "idMensaje": idMensaje
            };
            $.ajax({
                data: parametros,
                url: 'denegar_pedido4.php',
                type: 'post',
                success: function (response) {
                    if (response[0] == true) {
                        var parametros = {
                            "idMensaje": idMensaje
                        }
                        $.ajax({
                            data: parametros,
                            url: 'borrar_mensaje.php',
                            type: 'post',
                            success: function (response) {
                                idMensaje = 0;
                                if (response == 0) {
                                    idMensaje = -1;
                                    document.getElementById("mostrar_mensajes").innerHTML = "";
                                    document.getElementById("div_lector").innerHTML = "";
                                }
                                cargar_mensajes();
                                comprobar_mensajes();
                            },
                            dataType: "json"
                        });
                    } else {
                        Swal.fire({
                            text: response[1]
                        });
                    }
                },
                dataType: "json"
            });
        }
    </script>
    <style>
        .marcado {
            float: left;
            font-family: 'negrita', 'negritaIE';
            padding: 13px;
            border-radius: 5px;
            background-color: #cfeefb;
            border: solid 1px #1ac1f0;
        }

        .no-marcado {
            float: left;
            font-family: 'negrita', 'negritaIE';
            cursor: pointer;
            padding: 13px;
        }

        .icono_notificaciones {
            width: 15px;
            height: 15px;
            background-color: #D41C29;
            border-radius: 100%;
            position: absolute;
            right: 0;
            top: -5px;
            text-align: center;
            justify-content: center;
            display: none;
        }

        .icono_notificaciones span {
            font-size: 9px;
            color: white;
            align-self: center;
        }

        .gestionInfoContainer {
            width: 95%;
            border: solid 3px #1AC1F0;
            border-radius: 20px;
            margin: 10px 0;
            padding: 0 10px;
            cursor: pointer;
            position: relative;
        }

        .siniestroInfoContainer {
            width: 95%;
            border: solid 3px #1AC1F0;
            border-radius: 20px;
            margin: 10px 0;
            padding: 0 10px;
            cursor: pointer;
            position: relative;
        }

        .siniestroInfoContainer p {
            width: max-content;
            margin: 10px 0;
        }

        .gestionInfoContainer p {
            width: max-content;
            margin: 10px 0;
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

        @media screen and (max-width: 1615px) {

            .gestionInfoContainer {
                width: 98% !important;
            }

            .siniestroInfoContainer {
                width: 98% !important;
            }

        }

        @media screen and (max-width: 1210px) {

            .gestionInfoContainer {
                width: 95% !important;
            }

            .siniestroInfoContainer {
                width: 95% !important;
            }

        }
    </style>
</head>

<body>

    <!-- popup de barra de carga de subida de fichero -->
    <div class="s"
        style="background-color: #F0F0F1;position: fixed;top: 30%; left: calc(50% - 178px);padding:10px;z-index: 10000;"
        id="cargandoFichero">
        <div style="width: 100%;float: left;display: flex;justify-content: center;">
            <div style="float: left;">
                <b id="infoCarga" style="font-size: 18px;">Estableciendo conexión segura...</b>
            </div>
        </div>
        <!-- aqui se mostrara la barra de carga -->
        <div style="width: 100%;float: left;background-color: silver; height: 25px; margin-top: 20px">
            <div style="float: left;width: 1%; background-color: gold; height: 25px;" id="porcentageCarga">

            </div>
        </div>
    </div>
    <!-- IS-28 -->
    <!-- popup adjuntar fichero -->
    <input type="file" name="inputAdjuntoSiniestro" id="inputAdjuntoSiniestro" style="display: none;"
        accept=".xlsx,.xls,.csv,image/*,application/pdf" onchange="encodeImageSiniestroFileAsBase64(this)">
    <div class="s"
        style="display:none;background-color: #F0F0F1;position: fixed;top: 30%; left: calc(50% - 178px);padding:10px;z-index: 3;"
        id="ventanaAdjuntoSiniestro">
        <div style="width: 100%;float: left;margin-top: 5px;">
            <div style="float: left;">
                <b style="font-size: 18px;">Nuevo archivo</b>
            </div>
            <div style="float: right;cursor: pointer;"
                onclick="$('#ventanaAdjuntoSiniestro').hide(); $('#sombra').hide();">
                <img src="img/close.png" alt="cerrar">
            </div>
        </div>
        <div style="width: 100%;float: left;">
            <p>Selecciones que tipo de archivo va a adjuntar.</p>
            <select style="width: 100%;background-color: white;" class="select" name="selectAdjuntoSiniestro"
                id="selectAdjuntoSiniestro">
                <option value="-1">Seleccione tipo de archivo</option>
                <option value="Fotografía">Fotografía</option>
                <option value="Factura venta">Factura venta</option>
                <option value="Factura compra">Factura compra</option>
            </select>
        </div>
        <div style="width: 100%;float: right;margin-top: 15px;">
            <div style="float: left;width: 200px;text-overflow: ellipsis;margin-top: 13px;overflow: hidden;"
                id="textoFicheroAdjunto">

            </div>
            <button class="boton" style="float: right;" onclick="seleccionarAdjuntoSiniestro();">
                Seleccionar archivo
            </button>
        </div>
        <div style="float: left; width: 100%;margin-top: 30px">
            <button id="botonGuardarAdjunto" class="boton" style="float: right;"
                onclick="$('#cargando').show();guardarAdjuntosSiniestros();">
                Guardar
            </button>
            <button class="boton" style="float: right;margin-right: 15px;"
                onclick="$('#ventanaAdjuntoSiniestro').hide(); $('#sombra').hide();">
                Cancelar
            </button>
        </div>
    </div>
    <!-- AC-100/AC-109 -->
    <div class="contenido" style="min-height: calc(100vh - 115px);margin-bottom: -5px;">
        <div class="titulo_menu">Notificaciones</div>
        <div class="s" style="width: 392px;">
            <div id="tab_mensajes" style="position:relative;" onClick="ver('MENSAJES');" class="marcado">Mensajes<div
                    id="icono_mensajes" class="icono_notificaciones"><span
                        id="notificaciones_text_mensajes">&nbsp;</span></div>
            </div>
            <?php if ($_SESSION['permisoNotificacionesGestiones'] == 1) {
                ?>
                <div id="tab_gestiones" style="position:relative;" onClick="ver('GESTIONES');" class="no-marcado">Gestiones
                    <div id="icono_gestiones" class="icono_notificaciones"><span
                            id="notificaciones_text_gestiones">&nbsp;</span></div>
                </div>
                <?php
            } ?>
            <?php if ($_SESSION['permisoNotificacionesSiniestros'] == 1) {
                ?>
                <div id="tab_siniestros" style="position:relative;" onClick="ver('SINIESTROS');" class="no-marcado">
                    Siniestros<div id="icono_siniestros" class="icono_notificaciones"><span
                            id="notificaciones_text_siniestros"></span></div>
                </div>
                <?php
            } ?>
            <div id="tab_novedades" style="position:relative;" onClick="ver('NOVEDADES');" class="no-marcado">Novedades
                <div id="icono_novedades" class="icono_notificaciones"><span
                        id="notificaciones_text_novedades">&nbsp;</span></div>
            </div>
            <div id="div_mensajes" style="float:left; width:100%; margin-top: 15px;">
                <div class="titulo">
                    <div style="float:left">Mensajes</div>
                </div>
                <div class="subrayado_titulo"></div>

                <div id="mostrar_mensajes" style="float:left; width:100%; height: 488px; overflow:auto;"></div>
            </div>
            <div id="div_gestiones" style="float:left; width:100%; margin-top: 15px;">
                <div class="titulo">
                    <div style="float:left">Gestiones</div>
                    <div onmousemove="mostrar_title('Filtros', event.pageY, event.pageX)" onmouseout="ocultar_title();"
                        style="float:right; margin-left:20px; margin-top: 8px; cursor:pointer;"
                        onclick="$('#albaranes_filtros').fadeToggle(200);" style="float: right; margin-top: 5px;">
                        <img id="boton_abrir_filtros_gestiones" src="img/filtros.png" width="21" height="12">
                    </div>
                    <div id="albaranes_filtros"
                        style="position: absolute; z-index: 1; background: rgb(99, 99, 101); color: rgb(240, 241, 241); width: 370px; height: 200px; margin-left: 335px; margin-top: 30px;display:none; z-index: 5; font-size: 12px;">
                        <div style="float:left; width:100%; margin-top:20px;margin-left: 10px;">
                            Fecha salida:
                        </div>
                        <div style="float:left; width:100%; margin-top:10px;margin-left: 10px;">
                            <input type="checkbox" name="chat_rango" id="chat_rango" autocomplete="nope">
                            <label class="label_oscuro" style="width:95px;margin-top:10px" for="chat_rango">
                                <div style="float:left; width:325px;margin-top:-10px">

                                    <!-- IACI-33 -->
                                    <input type="text" class="input_fecha_niga rangePicker" name="fecha"
                                        id="rangePicker" style="width:200px; float:left;"
                                        value="<?php echo date("d/m/Y"); ?> - <?php echo date("d/m/Y"); ?>" />

                                    <input class="input_fecha_niga" type="text" name="rango_desde" id="rango_desde"
                                        style="float: left;" value="<?= date("d/m/Y") ?>" hidden>
                                    <input class="input_fecha_niga" type="text" name="rango_hasta" id="rango_hasta"
                                        style="float: left;" value="<?= date("d/m/Y") ?>" hidden>
                                </div>
                            </label>
                        </div>

                        <div style="float:left; width:325px; margin-top:10px;margin-left: 10px; font-size: 12px">
                            <input type="checkbox" name="chat_revisar" id="chat_revisar" autocomplete="nope" checked=""
                                ;>
                            <label class="label_oscuro" style="width:100%;margin-top:10px" for="chat_revisar">
                                Pendiente de revisar
                            </label>
                        </div>
                        <div style="float:left; width:325px; margin-top:10px;margin-left: 10px; font-size: 12px">
                            <input type="checkbox" name="chat_responder" id="chat_responder" autocomplete="nope"
                                checked="" ;>
                            <label class="label_oscuro" style="width:100%;margin-top:10px" for="chat_responder">
                                Pendiente de responder
                            </label>
                        </div>
                        <div style="float:left; width:325px; margin-top:10px;margin-left: 10px; font-size: 12px">
                            <input type="checkbox" name="chat_archivadas" id="chat_archivadas" autocomplete="nope">
                            <label class="label_oscuro" style="width:100%;margin-top:10px" for="chat_archivadas">
                                Ver archivadas
                            </label>
                        </div>

                        <div style="float:left; width:325px; margin-top:10px;margin-left: 10px; font-size: 12px">
                            <button class="input_oscuro"
                                style="float:right; padding: 5px;width: 115px;background: transparent;cursor:pointer;margin-right: -17px;"
                                onclick="cargar_gestiones(); $('#albaranes_filtros').hide();$('#div_lector').html('')">Aplicar</button>
                        </div>

                    </div>
                </div>
                <div class="subrayado_titulo"></div>
                <div id="mostrar_gestiones" style="float:left; width:100%; height: 488px; overflow:auto;"></div>
            </div>
            <div id="div_siniestros" style="float:left; width:100%; margin-top: 15px;">
                <div class="titulo">
                    <div style="float:left">Siniestros</div>
                    <div onmousemove="mostrar_title('Filtros', event.pageY, event.pageX)" onmouseout="ocultar_title();"
                        style="float:right; margin-left:20px; margin-top: 8px; cursor:pointer;"
                        onclick="$('#siniestros_filtros').fadeToggle(200);" style="float: right; margin-top: 5px;">
                        <img id="boton_abrir_filtros_siniestros" src="img/filtros.png" width="21" height="12">
                    </div>
                    <div id="siniestros_filtros"
                        style="position: absolute; z-index: 1; background: rgb(99, 99, 101); color: rgb(240, 241, 241); width: 200px; margin-left: 335px; margin-top: 30px;display:none; z-index: 5; font-size: 12px;">
                        <div style="float:left; width:325px; margin-top:10px;margin-left: 10px; font-size: 12px">
                            <select id="tipoSiniestroFiltro" class="select" style="width: 170px;color: #f0f1f1;">
                                <option style="background:#1ac1f0; color:#FFF" value="all">Todos</option>
                                <option style="background:#1ac1f0; color:#FFF" value="Rotura">Rotura</option>
                                <option style="background:#1ac1f0; color:#FFF" value="Robo">Robo</option>
                                <option style="background:#1ac1f0; color:#FFF" value="Hurto">Hurto</option>
                                <option style="background:#1ac1f0; color:#FFF" value="Pérdida">Pérdida</option>
                            </select>
                        </div>
                        <div style="float:left; width:325px; margin-top:10px;margin-left: 10px; font-size: 12px">
                            <input type="checkbox" name="siniestro_revisar" id="siniestro_revisar" autocomplete="nope"
                                checked="" ;>
                            <label class="label_oscuro" style="width:100%;margin-top:10px;user-select: none;"
                                for="siniestro_revisar">
                                Pendiente de revisar
                            </label>
                        </div>
                        <div style="float:left; width:325px; margin-top:10px;margin-left: 10px; font-size: 12px">
                            <input type="checkbox" name="siniestro_responder" id="siniestro_responder"
                                autocomplete="nope" checked="" ;>
                            <label class="label_oscuro" style="width:100%;margin-top:10px;user-select: none;"
                                for="siniestro_responder">
                                Pendiente de responder
                            </label>
                        </div>
                        <div style="float:left; width:325px; margin-top:10px;margin-left: 10px; font-size: 12px">
                            <input type="checkbox" name="siniestro_archivadas" id="siniestro_archivadas"
                                autocomplete="nope">
                            <label class="label_oscuro" style="width:100%;margin-top:10px;user-select: none;"
                                for="siniestro_archivadas">
                                Ver archivadas
                            </label>
                        </div>

                        <div
                            style="float:left; width:165px; margin-top:10px;margin-left: 10px; font-size: 12px;margin-bottom:10px;">
                            <button class="input_oscuro"
                                style="float:right; padding: 5px;width: 115px;background: transparent;cursor:pointer;margin-right: -17px;"
                                onclick="cargar_siniestros(); $('#siniestros_filtros').hide();$('#div_lector').html('')">Aplicar</button>
                        </div>

                    </div>
                </div>
                <div class="subrayado_titulo"></div>
                <div id="mostrar_siniestros" style="float:left; width:100%; height: 488px; overflow:auto;"></div>
            </div>
            <div id="div_novedades" style="float:left; width:100%; margin-top: 15px;">
                <div class="titulo">
                    <div style="float:left">Novedades</div>
                </div>
                <div class="subrayado_titulo"></div>
                <div id="mostrar_novedades" style="float:left; width:100%; height: 488px; overflow:auto;"></div>
            </div>
        </div>
        <div class="l" id="div_lector"
            style="margin-left:0px; height: 591px; overflow:auto; margin-left:40px; width: 1092px;"></div>
    </div>
    <div style="position: relative; bottom: -5px;">
        <?php include 'footer.php'; ?>
    </div>
</body>

</html>
<script>
    let gestiones;
    //AC-100/AC-109
    //por defecto vemos mensajes.
    ver("MENSAJES");
    cargar_mensajes();
    cargar_novedades();
    //AC-100/AC-109
    cargar_gestiones();
    //IS-21 cargamos los siniestros 
    cargar_siniestros();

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

    //AC-100/AC-109
    //funcion que se encargara de mostrar u ocultar los diferentes tipos de menus
    function ver(t) {
        //ocultamos todos los menus
        $("#div_mensajes").hide();
        $("#div_novedades").hide();
        $("#div_gestiones").hide();
        //IS-21 Agregamos el nuevo tab como oculto
        $("#div_siniestros").hide();
        //FIX limpiamos el visor cuando cambiamos de pestaña
        $("#div_lector").html("");
        //deseleccionamos las pestañas
        $("#tab_mensajes").removeClass("marcado").addClass("no-marcado");
        $("#tab_novedades").removeClass("marcado").addClass("no-marcado");
        $("#tab_gestiones").removeClass("marcado").addClass("no-marcado");
        //IS-21 deselesccionamos la pestaña nueva.
        $("#tab_siniestros").removeClass("marcado").addClass("no-marcado");
        //IS-21 desmarcamos el cuadro señalado.
        $("tbody> tr> td> div").css("border-color", "#f0f0f1");

        //marcamos segun "t"
        //IS-21 agregamos la nueva pestaña
        if (t == "MENSAJES") {
            $("#div_mensajes").show();
            $("#tab_mensajes").addClass("marcado");
        } else if (t == "NOVEDADES") {
            $("#div_novedades").show();
            $("#tab_novedades").addClass("marcado");
        } else if (t == "GESTIONES") {
            $("#div_gestiones").show();
            $("#tab_gestiones").addClass("marcado");
        } else if (t == "SINIESTROS") {
            $("#div_siniestros").show();
            $("#tab_siniestros").addClass("marcado");
        }
    }

    function cargar_gestiones() {
        //capturamos los estados del filtro.
        //1 fecha
        var mirarFecha = false;
        if ($("#chat_rango").is(":checked")) {
            mirarFecha = true;
        }

        //2 pendiente de revisar
        var mirarRevisar = false;
        if ($("#chat_revisar").is(":checked")) {
            mirarRevisar = true;
        }

        //3 pendiente de responder
        var mirarResponder = false;
        if ($("#chat_responder").is(":checked")) {
            mirarResponder = true;
        }

        //4 incluir archivados
        var mirarArchivados = false;
        if ($("#chat_archivadas").is(":checked")) {
            mirarArchivados = true;
        }
        var param = {
            "mirarFecha": mirarFecha,
            "mirarRevisar": mirarRevisar,
            "mirarResponder": mirarResponder,
            "mirarArchivados": mirarArchivados,
            "desde": $("#rango_desde").val(),
            "hasta": $("#rango_hasta").val()
        };
        $.ajax({
            url: 'cargar_gestiones.php',
            data: param,
            method: "post",
            success: function (response) {
                console.log(response);
                done = true;
                idGestione = 0;
                gestiones = response;
                dibujar_gestiones('');
            },
            dataType: "json"
        });
    }

    //AC-100/AC-109
    //Espaciado.
    function cargar_novedades() {
        $.ajax({
            url: 'cargar_novedades.php',
            success: function (response) {
                idNovedad = 0;
                novedades = response;
                console.log(novedades);
                dibujar_novedades('');
            },
            dataType: "json"
        });
    }

    function dibujar_gestiones() {

        var mirarRevisar = false;
        if ($("#chat_revisar").is(":checked")) {
            mirarRevisar = true;
        }

        var mirarResponder = false;
        if ($("#chat_responder").is(":checked")) {
            mirarResponder = true;
        }

        var html = ''
        for (i = 0; i < gestiones.length; i++) {
            var tipoChat = gestiones[i].ultimoTipo;

            if ((mirarRevisar == true && tipoChat == "CLIENTE") || (mirarResponder == true && tipoChat == "ATC")) {
                html += '<tr><td>';
                var anchura = "calc(100% - 5px)";
                if (gestiones[i].leido == "N" /*&& gestiones[i].numeroRegistros > 0*/) {
                    anchura = "calc(100% - 15px)";
                    html = html + '<div id="gestion_no_leido_' + gestiones[i].guid + '" style="float:left; width:10px; background:#1ac1f0; height:114px;">&nbsp;</div>';
                }
                var titulo = "Envío";
                var destino = "Destinatario";
                if (gestiones[i].tipo == "REC") {
                    titulo = "Recogida";
                    destino = "Remitente";
                }
                html = html + '<div id="gestion_' + gestiones[i].guid + '" style="float:left; width:' + anchura + '; background:#f0f0f1; border: 2px solid #f0f0f1;">';
                html = html + '<div style="float:left; margin-left:10px; width: calc(100% - 20px); cursor:pointer;" onclick="cargar_gestion(' + gestiones[i].guid + ', ' + i + ')">';
                html = html + "<div style='margin-top: 6px;display: flex;align-items: center;justify-content: space-between;'><div id='gestion_titulo_" + gestiones[i].guid + "' style='font-family:\"negrita\"; white-space: nowrap; overflow:hidden;'>" + titulo + " " + gestiones[i].guid + "</div>";
                html += `<div id='estado_${gestiones[i].guid}'><div style='border: 2px solid ${gestiones[i].color};color: ${gestiones[i].color} ;height: 15px; border-radius: 12px; white-space: nowrap; overflow: hidden;padding: 3px'>${gestiones[i].estadoParaCliente}</div></div>`;
                html = html + "<div id='gestion_fecha_" + gestiones[i].guid + "' style='font-size:10px; color:#949599; text-align:right'>" + gestiones[i].fecha + "</div></div>";
                html = html + "<div id='gestion_referencia_" + gestiones[i].guid + "' style='float:left; margin-top:20px; width:100%; color: #949599; font-size:12px; overflow:hidden;'>Ref.: " + gestiones[i].referencia + "</div>";
                html = html + "<div id='gestion_destino_" + gestiones[i].guid + "' style='float:left; margin-top:5px; width:100%; color: #949599; font-size:12px; overflow:hidden;'>" + destino + ": " + gestiones[i].destRem + "</div>";
                html = html + "<div id='gestion_direccion_" + gestiones[i].guid + "' style='float:left; margin-top:5px; width:100%; color: #949599; font-size:12px; overflow:hidden;margin-bottom: 4px;'>C.P.: " + gestiones[i].cp + " | Población: " + gestiones[i].poblacion + "</div>";
                html = html + '</div>';
                html = html + '</div></tr></td>';
            }
        }
        var tabla = "<table id='tablaGestiones'><thead><th>&nbsp;</th></thead><tbody>";
        var tablaFinal = "</tbody></table>";
        document.getElementById("mostrar_gestiones").innerHTML = tabla + html + tablaFinal;
        $("#tablaGestiones").dataTable({
            "drawCallback": function (settings) {
                $("#tablaGestiones thead").remove();
                $("div[id^=gestion_]").css("border-color", "#f0f0f1");
                $("#div_lector").html("");
            },
            pageLength: 3,
            pagingType: 'simple',
            ordering: false,
        });
        $("#tablaGestiones_length").hide();
        $("#input_tablaGestiones_filter").attr("placeholder", "¿Sobre qué tema buscas información?").css("width", "369px");
    }


    //AC-100/AC-109
    function dibujar_novedades(buscar) {
        if (novedades.length > 0) {
            var html = ''
            for (i = 0; i < novedades.length; i++) {
                var mostrar = false;
                if (buscar.length > 0) {
                    idNovedad = 0;
                    if (novedades[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || novedades[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                        mostrar = true;
                } else {
                    mostrar = true;
                }

                if (mostrar == true) {
                    html += '<tr><td>';
                    var anchura = "calc(100% - 5px)";
                    if (novedades[i][4] == "N") {
                        anchura = "calc(100% - 15px)";
                        html = html + '<div id="novedad_no_leido_' + novedades[i][0] + '" style="float:left; width:10px; background:#1ac1f0; height:114px;">&nbsp;</div>';
                    }

                    html = html + '<div id="novedad_' + novedades[i][0] + '" style="float:left; width:' + anchura + '; background:#f0f0f1; border: 2px solid #f0f0f1;">';
                    html = html + '<div style="float:left; margin-left:10px; width: calc(100% - 50px); cursor:pointer;" onclick="cargar_novedad(' + i + ')">';
                    html = html + "<div id='novedad_titulo_" + novedades[i][0] + "' style='float:left; margin-top:15px; font-family:\"negrita\"; width:calc(100% - 75px); text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;'>" + novedades[i][1] + "</div>";
                    html = html + "<div id='novedad_fecha_" + novedades[i][0] + "' style='float:left; margin-top:15px; font-size:12px; color:#949599; width:70px; text-align:right'>" + novedades[i][3] + "</div>";
                    html = html + "<div id='novedad_mensajes_" + novedades[i][0] + "' style='float:left; margin-top:5px; width:100%; color: #949599; font-size:12px; overflow:hidden; height:54px; margin-bottom:20px;'>" + novedades[i][2] + "</div>";
                    html = html + '</div>';
                    //html = html + '</div>';
                    html = html + '</div></tr></td>';
                }
            }
            var tabla = "<table id='tablaNovedades'><thead><th>&nbsp;</th></thead><tbody>";
            var tablaFinal = "</tbody></table>";
            document.getElementById("mostrar_novedades").innerHTML = tabla + html + tablaFinal;
            $("#tablaNovedades").dataTable({
                "drawCallback": function (settings) {
                    $("#tablaNovedades thead").remove();
                },
                pageLength: 3,
                pagingType: 'simple',
                ordering: false,
            });
            $("#tablaNovedades_length").hide();
            $("#input_tablaNovedades_filter").attr("placeholder", "¿Sobre qué tema buscas información?").css("width", "369px");
        }
    }

    //AC-100/AC-109
    //Modificamos funcion, aspecto visual.
    function cargar_novedad(i) {

        var novedad = novedades[i][0];
        var leido = novedades[i][4];

        $("div[id^=novedad_]").css("border-color", "#f0f0f1");
        $("#novedad_" + novedad).css("border-color", "#1ac1f0");

        idNovedad = novedad;

        if (leido == "N") {
            document.getElementById('novedad_no_leido_' + idNovedad).style.display = "none";
            document.getElementById('novedad_' + idNovedad).style.width = "calc(100% - 5px)";
            novedades[i][4] = "S";
        }


        var parametros = {
            "idNovedad": idNovedad
        }
        $.ajax({
            data: parametros,
            url: 'cargar_novedad.php',
            type: 'post',
            success: function (response) {
                $("#div_lector").html(response);
                //dibujar_novedades('');
            }
        });
    }

    //AC-100/AC-109
    //funcion que mostrara el chat y carga los mensajes, si es que los hay
    var albaranChatIncidencia = "";
    var base64 = "";
    var formato = "";
    var idGestionIndice0 = "";

    function cargar_gestion(albaran, i) {
        //var albaran = gestiones[i].guid;
        arrayIdMensajeActualizar = [];
        albaranChatIncidencia = albaran;
        if (i == undefined) {
            try {
                i = gestiones.findIndex(object => {
                    return object.guid === albaran.toString();
                });
            } catch (error) {
                setTimeout(() => {
                    cargar_gestion(albaran);
                }, 1500);
            }

        }
        //FIX AC-109 al clicar desaparece el azul
        $("#gestion_no_leido_" + albaran).css("display", "none");
        //FIX AC-109 al clicar se marca el borde azul.
        $("div[id^=gestion_]").css("border-color", "#f0f0f1");
        $("#gestion_" + albaran).css("border-color", "rgb(26, 193, 240)");
        $("#gestion_" + albaran).css("width", "calc(100% - 5px)");

        $("#incidencias_cliente").show();
        $("#sombra").css("z-index", "4").show();
        $("#cargando").show();
        var parametros = {
            "cmd": "load_gestiones",
            "data": {
                "albaran": albaran,
                "tipo": gestiones[i].tipo
            }
        };
        $.ajax({
            url: "gestiones_controller.php",
            method: "post",
            data: parametros,
            success: function (response) {
                //console.log("G:" + JSON.stringify(gestiones));
                //console.log(response);
                chat = response;
                //AC-109 ortografia.
                /*var baseHtml = `<input type="file" name="inputAdjunto" id="inputAdjunto" style="display: none;" onchange="encodeImageFileAsBase64(this)">
                <div id="incidencias_cliente" style="float:left; width: 100%;  height: 470px; position: relative;">
                    <div id="gestion_lector" style="float:left; width:calc(100% - 5px);">
                        <div style="float:left; margin-left:10px; width: calc(100% - 20px);">
                            <div id="gestion_titulo_lector" style="float:left; font-family:&quot;negrita&quot;; width:calc(100% - 135px); text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">` + tipo + gestiones[i].guid + `</div>
                            <div id="gestion_fecha_lector" style="float:left; margin-top:15px; font-size:12px; color:#949599; width:135px; text-align:right">` + gestiones[i].fecha + `</div>
                            <div id="gestion_referencia_lector" style="float:left; width:100%; color: #949599; font-size:12px; overflow:hidden;">Ref.: ` + gestiones[i].referencia + `</div>
                            <div id="gestion_destino_lector" style="float:left; margin-top:5px; width:100%; color: #949599; font-size:12px; overflow:hidden;">`+ destino + gestiones[i].destRem + `</div>
                            <div id="gestion_direccion_lector" style="float:left; margin-top:5px; width:100%; color: #949599; font-size:12px; overflow:hidden;">C.P.: ` + gestiones[i].cp + ` | Población: ` + gestiones[i].poblacion + ` | Dirección: ` + gestiones[i].direccion + ` </div>
                            <div id="gestion_contacto_lector" style="float:left; margin-top:5px; width:100%; color: #949599; font-size:12px; overflow:hidden;margin-bottom: 4px;">Teléfono: ` + gestiones[i].telefono + movil +  ` | Email: ` + gestiones[i].email + ` 
                                <div onmousemove="mostrar_title('Archivar conversación', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:right;cursor:pointer;" onclick="archivar(` + i + `)">
                                    <img id="boton_archivar_gestiones" src="img/archive.png" width="15">
                                </div>  
                            </div>
                            <hr style="margin:0;"/>
                        </div>
                    </div>
                    <div style="float: left; width: 95%;margin-left: 2.5%;background-color: #FFF;">
                        <div id="mostrar_incidencias" style="float:left; width: 100%; height: 321px; overflow: auto"></div>
                        <div style="float: left; width: 100%;margin-top: 20px;margin-bottom: 5px;">
                            <textarea name="texto_nueva_incidencia" id="texto_nueva_incidencia" autocomplete="nope" style="width: calc(100% - 100px); margin-left: 10px; height: 80px;"></textarea>
                            <div style="float: right; margin-right: 10px; cursor: pointer" onclick="adjuntar();"><img id="btn_adjuntar" src="img/adjunto_gris.png" border="0" width="21"></div>
                            <div style="float: right; margin-right: 10px; cursor: pointer" onclick="nuevo_mensaje_chat_incidencias(`+ i + `);"><img src="img/send_message.png" border="0" width="21"></div>
                            <div id="puntuacion_cliente" style="float: left;margin-left: 10px;margin-top: 10px">
                                <div style="float: left">¿Como valoras la gestion recibida? </div>   
                                <div id="imagen-satisfaier-3" style="float: left; margin-left: 10px;margin-top: -5px; cursor:pointer" onclick="cambiaPuntuacion(3)">
                                    <img src="img/vote_unchecked_3.png" alt="no_satisfecho" height="25">
                                </div>
                                <div id="imagen-satisfaier-2" style="float: left; margin-left: 10px;margin-top: -5px; cursor:pointer" onclick="cambiaPuntuacion(2)">
                                    <img src="img/vote_unchecked_2.png" alt="meh" height="25">
                                </div>
                                <div id="imagen-satisfaier-1" style="float: left; margin-left: 10px;margin-top: -5px; cursor:pointer" onclick="cambiaPuntuacion(1)">
                                    <img src="img/vote_unchecked_1.png" alt="si_satisfecho" height="25">
                                </div>
                            </div>
                        </div>
                    </div>                
                </div>`;*/
                var tipo = "Envío ";
                var referencia = "";
                var origen = "";
                var destino = "";
                var cpOrigen = "";
                var cpDestino = "";
                var poblacionOrigen = "";
                var poblacionDestino = "";
                var telefonoOrigen = "";
                var telefonoDestino = "";
                var direccionOrigen = "";
                var direccionDestino = "";
                var emailOrigen = "";
                var emailDestino = "";

                var fechaAux = gestiones[i].fechaSalida.split('-');
                var fechaSalida = fechaAux[2] + "/" + fechaAux[1] + "/" + fechaAux[0];


                if (null != gestiones[i].referencia && gestiones[i].referencia != "") {
                    referencia = " | Referencia " + gestiones[i].referencia;
                }

                if (gestiones[i].tipo == "ALB") {
                    origen = gestiones[i].remDest;
                    destino = gestiones[i].destRem;

                    cpOrigen = gestiones[i].cpRemDest;
                    cpDestino = gestiones[i].cp;

                    poblacionOrigen = gestiones[i].poblacionRemDest;
                    poblacionDestino = gestiones[i].poblacion;

                    direccionOrigen = gestiones[i].direccionRemDest;
                    direccionDestino = gestiones[i].direccion;

                    if (gestiones[i].telefonoRemDest != "")
                        telefonoOrigen = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].telefonoRemDest + `</p>`;
                    if (gestiones[i].telefono != null && gestiones[i].telefono != "") {
                        if (gestiones[i].movil != null && gestiones[i].movil != "") {
                            telefonoDestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].telefono + ` | ` + gestiones[i].movil + `</p>`;
                        } else {
                            telefonoDestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].telefono + `</p>`;
                        }
                    } else {
                        telefonoDestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].movil + `</p>`;
                    }
                    if (gestiones[i].emailRemDest != "")
                        emailOrigen = `<p><i class="fa fa-envelope" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].emailRemDest + `</p>`;
                    if (gestiones[i].email != "")
                        emailDestino = `<p><i class="fa fa-envelope" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].email + `</p>`;
                } else {
                    tipo = "Recogida ";
                    origen = gestiones[i].destRem;
                    destino = gestiones[i].remDest;

                    cpOrigen = gestiones[i].cp;
                    cpDestino = gestiones[i].cpRemDest;

                    poblacionOrigen = gestiones[i].poblacion;
                    poblacionDestino = gestiones[i].poblacionRemDest;

                    direccionOrigen = gestiones[i].direccion;
                    direccionDestino = gestiones[i].direccionRemDest;

                    if (gestiones[i].telefono != "")
                        telefonoOrigen = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].telefono + `</p>`;
                    if (gestiones[i].telefonoRemDest != null && gestiones[i].telefonoRemDest != "") {
                        if (gestiones[i].movilRemDest != null && gestiones[i].movilRemDest != "") {
                            telefonoDestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].telefonoRemDest + ` | ` + gestiones[i].movilRemDest + `</p>`;
                        } else {
                            telefonoDestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].telefonoRemDest + `</p>`;
                        }
                    } else {
                        telefonoDestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].movilRemDest + `</p>`;
                    }
                    if (gestiones[i].email != "")
                        emailOrigen = `<p><i class="fa fa-envelope" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].email + `</p>`;
                    if (gestiones[i].emailRemDest != "")
                        emailDestino = `<p><i class="fa fa-envelope" aria-hidden="true" style="color:#1AC1F0;"></i> ` + gestiones[i].emailRemDest + `</p>`;


                }

                var baseHtml = `<input type="file" name="inputAdjunto" id="inputAdjunto" style="display: none;" onchange="encodeImageFileAsBase64(this)">
                <div id="incidencias_cliente" style="float:left; width: 100%;  height: auto; position: relative;">
                    <div id="gestion_lector" style="float:left; width:calc(100% - 5px);">
                        <div style="float:left; margin-left:10px; width: calc(100% - 20px);">
                            <div id="gestion_titulo_lector" style="display: flex;flex-direction: row;align-items: center;justify-content: flex-start; font-family:&quot;negrita&quot;; text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">` + tipo + gestiones[i].guid + referencia + ` <div style="margin-left: 15px; color: ${gestiones[i].color}; border: 2px solid ${gestiones[i].color}; height: 12px; border-radius: 12px; padding: 3px">${gestiones[i].estadoParaCliente}</div></div>
                            <div class="gestionInfoContainer" id="gestionInfoOrigen" onclick="toggleInfoContainerOrigen();">
                                <p><span class="bold">Origen</span> ` + origen + `</p>
                                <div class="gestionInfoDropdown">
                                    <p><i class="fa fa-map-marker" aria-hidden="true" style="color:#1AC1F0;"></i> ` + direccionOrigen + `,` + cpOrigen + `,` + poblacionOrigen + `</p>
                                    ` + telefonoOrigen + `
                                    ` + emailOrigen + `
                                </div>
                                <svg class="arrowIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#1AC1F0" class="bi bi-chevron-down" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/> </svg>
                               
                            </div>
                            <div class="gestionInfoContainer" id="gestionInfoDestino" onclick="toggleInfoContainerDestino();">
                                <p><span class="bold">Destino</span> ` + destino + `</p>
                                <div class="gestionInfoDropdown">
                                    <p><i class="fa fa-map-marker" aria-hidden="true" style="color:#1AC1F0;"></i> ` + direccionDestino + `,` + cpDestino + `,` + poblacionDestino + `</p>
                                    ` + telefonoDestino + `
                                    ` + emailDestino + `
                                </div>
                                <svg class="arrowIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#1AC1F0" class="bi bi-chevron-down" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/> </svg>
                            </div>
                            <div style="position:absolute; top:0; right:40px; color: #949599;">` + fechaSalida + `</div>
                            <div onmousemove="mostrar_title('Archivar conversación', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:right;cursor:pointer; position:absolute; top:0; right:10px;" onclick="archivar(` + i + `)">
                                <img id="boton_archivar_gestiones" src="img/archive.png" width="15">
                            </div>  
                            </div>
                            <hr style="margin:0; width:100%;"/>
                        </div>
                    </div>
                    <div style="float: left; width: 95%;margin-left: 2.5%;background-color: #FFF;">
                        <div id="mostrar_incidencias" style="float:left; width: 100%; height: 270px; overflow: auto"></div>
                        <div style="float: left; width: 100%;margin-top: 20px;margin-bottom: 5px;">
                            <span name="texto_nueva_incidencia" id="texto_nueva_incidencia" class="textarea" role="textbox" contenteditable style="width: calc(100% - 100px); margin-left: 10px;"></span>
                            
                            <div style="float: right; margin-right: 10px; cursor: pointer" onclick="adjuntar();"><img id="btn_adjuntar" src="img/adjunto_gris.png" border="0" width="21"></div>
                            <div style="float: right; margin-right: 10px; cursor: pointer" onclick="nuevo_mensaje_chat_incidencias(` + i + `);"><img src="img/send_message.png" border="0" width="21"></div>
                            <div id="puntuacion_cliente" style="float: left;margin-left: 10px;margin-top: 10px">
                                <div style="float: left">¿Como valoras la gestion recibida? </div>   
                                <div id="imagen-satisfaier-3" style="float: left; margin-left: 10px;margin-top: -5px; cursor:pointer" onclick="cambiaPuntuacion(3)">
                                    <img src="img/vote_unchecked_3.png" alt="no_satisfecho" height="25">
                                </div>
                                <div id="imagen-satisfaier-2" style="float: left; margin-left: 10px;margin-top: -5px; cursor:pointer" onclick="cambiaPuntuacion(2)">
                                    <img src="img/vote_unchecked_2.png" alt="meh" height="25">
                                </div>
                                <div id="imagen-satisfaier-1" style="float: left; margin-left: 10px;margin-top: -5px; cursor:pointer" onclick="cambiaPuntuacion(1)">
                                    <img src="img/vote_unchecked_1.png" alt="si_satisfecho" height="25">
                                </div>
                            </div>
                        </div>
                    </div>                   
                </div>`;

                document.getElementById('div_lector').innerHTML = baseHtml;
                var maxWidth = 0;
                $('.gestionInfoDropdown').children().each(function () {
                    c_width = parseInt($(this).width());
                    if (c_width > maxWidth) {
                        maxWidth = c_width;
                    }
                });
                $('.l .gestionInfoDropdown').css('display', 'none');
                $('.gestionInfoContainer').width(maxWidth);

                $('#gestionInfoOrigen').mouseover(function () {
                    $('#gestionInfoOrigen .arrowIcon').css('fill', 'white');

                    if ($('.l #gestionInfoOrigen .gestionInfoDropdown').css('display') == "none") {
                        $('#gestionInfoOrigen').css("background-color", "#1AC1F0");
                        $('#gestionInfoOrigen').css("color", "white");
                    } else {
                        $('#gestionInfoOrigen').css("background-color", "transparent");
                        $('#gestionInfoOrigen').css("color", "#636365");
                    }


                });
                $('#gestionInfoOrigen').mouseleave(function () {
                    $('#gestionInfoOrigen .arrowIcon').css('fill', '#1AC1F0');
                    if ($('.l #gestionInfoOrigen .gestionInfoDropdown').css('display') == "none") {
                        $('#gestionInfoOrigen').css("background-color", "transparent");
                        $('#gestionInfoOrigen').css("color", "#636365");
                    }
                });

                $('#gestionInfoDestino').mouseover(function () {
                    $('#gestionInfoDestino .arrowIcon').css('fill', 'white');

                    if ($('.l #gestionInfoDestino .gestionInfoDropdown').css('display') == "none") {
                        $('#gestionInfoDestino').css("background-color", "#1AC1F0");
                        $('#gestionInfoDestino').css("color", "white");
                    } else {
                        $('#gestionInfoDestino').css("background-color", "transparent");
                        $('#gestionInfoDestino').css("color", "#636365");
                    }


                });
                $('#gestionInfoDestino').mouseleave(function () {
                    $('#gestionInfoDestino .arrowIcon').css('fill', '#1AC1F0');
                    if ($('.l #gestionInfoDestino .gestionInfoDropdown').css('display') == "none") {
                        $('#gestionInfoDestino').css("background-color", "transparent");
                        $('#gestionInfoDestino').css("color", "#636365");
                    }
                });



                var html = '';

                for (i = 0; i < response.length; i++) {
                    //AC-109 mensajes al reves.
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
                    //AC-109 mensajes al reves.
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
                $("#sombra").css("z-index", "3").hide();
                $("#cargando").hide();
                document.getElementById('mostrar_incidencias').scrollTop = 9999999;

                //cargar_gestiones();
                //cambiamos diseño del chat, para adaptarlo al "mensajes"
            },
            dataType: "JSON"
        });
    }

    //AC-100/AC-109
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
                    cargar_gestion(albaranChatIncidencia);
                } else {
                    Swal.fire({
                        text: response[0].message
                    });
                }
            },
            dataType: "JSON"
        });
    }


    //AC-100/AC-109
    //funcion que guardara el mensaje del cliente en la bbdd.
    var done = false;

    function nuevo_mensaje_chat_incidencias(i) {
        done = false;
        var texto = $('#texto_nueva_incidencia').text();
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
                "tipo": gestiones[i].tipo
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
                            uploadFile(response[0].id, albaran, gestiones[i].tipo);
                        } else {
                            cargar_gestiones();
                            var timer = setInterval(() => {
                                if (done) {
                                    done = !done;
                                    cargar_gestion(albaran);
                                    clearInterval(timer);
                                    setTimeout(() => {
                                        agregaTextoEspera();
                                    }, 1500);
                                }
                            }, 500);

                            $('#cargando').fadeOut(100);
                            document.getElementById('texto_nueva_incidencia').value = '';
                            base64 = "";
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

    //AC-158/AC-151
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

    //AC-100/AC-109
    //funcion que lanza el evento para adjuntar un archivo
    function adjuntar() {
        $("#inputAdjunto").click();
    }

    //AC-100/AC-109
    //funcion codifica y averigua la extension del archivo.
    function encodeImageFileAsBase64(element) {
        var file = element.files[0];
        var extension = false;
        var tamanoMaximo = 10 * 1024 * 1024;
        var tamano = false;
        //miramos la extension
        var extensiones = ["pdf", "png", "jpg", "jpeg", "gif", "xls", "xlsx", "doc", "docx", "csv", "txt", "jfif"];
        if (extensiones.includes(file.name.split('.').pop().toLowerCase())) {
            extension = true;
        } else {
            Swal.fire({
                text: "Error: formatos admitidos " + extensiones.join(", ")
            });
        }

        if (file.size <= tamanoMaximo) {
            tamano = true;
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

    //AC-100/AC-109
    //Funcion que sube un fichero al chat.
    async function uploadFile(id, albaran, tipo) {
        let formData = new FormData();
        formData.append("file", inputAdjunto.files[0]);
        var param = {
            "id": id,
            "albaran": albaran,
            "tipo": tipo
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
        cargar_gestion(albaran);
        $('#cargando').fadeOut(100);
        document.getElementById('texto_nueva_incidencia').value = '';
        base64 = "";
        formato = "";
        $("#btn_adjuntar").attr("src", "img/adjunto_gris.png");
        $("#inputAdjunto").val("");
    }

    //funcion que pregunta y archiva una conversacion.
    function archivar(i) {
        Swal.fire({
            title: '¿Seguro que desea archivar esta conversacion?',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Si',
            cancelButtonText: 'No',
        }).then((result) => {
            if (result.isConfirmed) {
                var param = {
                    "albaran": gestiones[i].guid,
                    "tipo": gestiones[i].tipo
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
                            cargar_gestiones();
                            $("#div_lector").html("");
                            $('#cargando').fadeOut(100);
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

    function comprobar_notificaciones() {

        var avisoGestionIncidencia = '<?php echo $_SESSION['avisoGestionIncidencia']; ?>'


        $.ajax({
            url: 'comprobar_mensajes.php',
            success: function (response) {
                if (response == 0) {
                    document.getElementById("icono_notificaciones").innerHTML = "&nbsp;";
                } else {

                    if (response[1] > 0) {
                        document.getElementById("notificaciones_text_mensajes").innerHTML = response[1];
                        $('#tab_mensajes #icono_mensajes').css("display", "flex");
                    }

                    if (avisoGestionIncidencia == 1) {
                        if (response[2] > 0) {
                            document.getElementById("notificaciones_text_gestiones").innerHTML = response[2];
                            $('#tab_gestiones #icono_gestiones').css("display", "flex");
                        }
                    }

                    if (response[3] > 0) {
                        document.getElementById("notificaciones_text_novedades").innerHTML = response[3];
                        $('#tab_novedades #icono_novedades').css("display", "flex");
                    }




                }

            },
            dataType: "json"
        });

    }



    //IS-21 variables globales
    var idSiniestro;
    var siniestros;

    //IS-21 funcion que carga los siniestros activos.
    function cargar_siniestros() {
        $('#cargando').fadeIn(100);
        var data = {
            "archivados": $("#siniestro_archivadas").is(":checked"),
            "revisar": $("#siniestro_revisar").is(":checked"),
            "responder": $("#siniestro_responder").is(":checked"),
            "tipo": $("#tipoSiniestroFiltro option:selected").val()
        };

        var parametros = {
            "cmd": "load",
            "data": JSON.stringify(data)
        };

        $.ajax({
            url: 'config_siniestros.php',
            type: 'post',
            data: parametros,
            success: function (response) {
                console.log(response);
                idSiniestro = 0;
                siniestros = response;
                dibujar_siniestros('');

                //IS-39
                //dibujamos los sinistros que sean "nuevos"
                let acumulador = 0;
                for (let index = 0; index < siniestros.length; index++) {
                    const element = siniestros[index];
                    if (element.nuevo == 1) {
                        acumulador++;
                    }
                }
                if (acumulador > 0) {
                    $('#icono_siniestros').css("display", "flex");
                    $("#notificaciones_text_siniestros").html(acumulador);
                }
                $('#cargando').fadeOut(100);
            },
            dataType: "json"
        });
    }

    //IS-21
    //funcion que dibujara el resumen de los siniestros.
    function dibujar_siniestros() {
        //IS-22
        //vemos los cerrados o no
        var cerrado = $("#siniestro_archivadas").is(":checked");
        var html = ''
        for (i = 0; i < siniestros.length; i++) {
            if ((siniestros[i].cerrado == 0) || (siniestros[i].cerrado == 1 && cerrado == true)) {
                html += '<tr><td>';
                var anchura = "calc(100% - 5px)";
                if (siniestros[i].nuevo == 1) {
                    anchura = "calc(100% - 15px)";
                    html = html + '<div id="siniestro_no_leido_' + siniestros[i].serviciocompleto + '" style="float:left; width:10px; background:#1ac1f0; height:114px;">&nbsp;</div>';
                }
                var titulo = "Envío";
                html = html + '<div id="siniestro_' + siniestros[i].serviciocompleto + '" style="float:left; width:' + anchura + '; background:#f0f0f1; border: 2px solid #f0f0f1;">';
                html = html + '<div style="float:left; margin-left:10px; width: calc(100% - 20px); cursor:pointer;" onclick="cargar_siniestro(' + siniestros[i].serviciocompleto + ', ' + i + ')">';
                html = html + "<div id='siniestro_titulo_" + siniestros[i].serviciocompleto + "' style='float:left; margin-top:15px; font-family:\"negrita\"; width:calc(100% - 135px); text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;'>" + titulo + " " + siniestros[i].serviciocompleto + "</div>";
                html = html + "<div id='siniestro_fecha_" + siniestros[i].serviciocompleto + "' style='float:left; margin-top:15px; font-size:12px; color:#949599; width:135px; text-align:right'>" + siniestros[i].fecha + "</div>";
                html = html + "<div id='siniestro_estado_" + siniestros[i].serviciocompleto + "' style='float:left; margin-top:3px; width:100%; color: #949599; font-size:12px; overflow:hidden;'>" + siniestros[i].estado + "</div>";
                html = html + "<div id='siniestro_referencia_" + siniestros[i].serviciocompleto + "' style='float:left; margin-top:4px; width:100%; color: #949599; font-size:12px; overflow:hidden;'>Ref.: " + siniestros[i].referencia + "</div>";
                html = html + "<div id='siniestro_destino_" + siniestros[i].serviciocompleto + "' style='float:left; margin-top:4px; width:100%; color: #949599; font-size:12px; overflow:hidden;'>Destinatario: " + siniestros[i].destinatario + "</div>";
                html = html + "<div id='siniestro_direccion_" + siniestros[i].serviciocompleto + "' style='float:left; margin-top:4px; width:100%; color: #949599; font-size:12px; overflow:hidden;margin-bottom: 4px;'>C.P.: " + siniestros[i].cp + " | Población: " + siniestros[i].poblacion + "</div>";
                html = html + '</div>';
                html = html + '</div></tr></td>';
            }
        }
        var tabla = "<table id='tablaSiniestros'><thead><th>&nbsp;</th></thead><tbody>";
        var tablaFinal = "</tbody></table>";
        document.getElementById("mostrar_siniestros").innerHTML = tabla + html + tablaFinal;
        $("#tablaSiniestros").dataTable({
            "drawCallback": function (settings) {
                $("#tablaSiniestros thead").remove();
                $("div[id^=siniestro_]").css("border-color", "#f0f0f1");
                $("#div_lector").html("");
            },
            pageLength: 3,
            pagingType: 'simple',
            ordering: false,
        });
        $("#tablaSiniestros_length").hide();
        $("#input_tablaSiniestros_filter").attr("placeholder", "¿Sobre qué tema buscas información?").css("width", "369px");
    }

    //IS-23
    //funcion que cargara en pantalla el siniestro seleccionado.
    var albaranChatSiniestros = "";

    function cargar_siniestro(albaran, xx, recarga) {

        arrayIdMensajeSinistrosActualizar = [];
        albaranChatSiniestros = albaran;

        //Si la i viene undefined, la calculo.
        if (xx == undefined) {
            for (let index = 0; index < siniestros.length; index++) {
                const element = siniestros[index];
                if (element.serviciocompleto == albaran) {
                    xx = index;
                }
            }
        }

        //clicar desaparece el azul
        $("#siniestro_no_leido_" + albaran).css("display", "none");
        //FIX AC-109 al clicar se marca el borde azul.
        $("div[id^=siniestro_]").css("border-color", "#f0f0f1");
        $("#siniestro_" + albaran).css("border-color", "rgb(26, 193, 240)");
        $("#siniestro_" + albaran).css("width", "calc(100% - 5px)");

        //$("#siniestro_cliente").show(); NO SE QUE ES #001
        $("#sombra").css("z-index", "4").show();
        $("#cargando").show();

        var data = {
            "albaran": albaran
        };
        var parametros = {
            "cmd": "load_cabecera_siniestro",
            "data": JSON.stringify(data)
        };

        $.ajax({
            url: "config_siniestros.php",
            method: "post",
            data: parametros,
            success: function (response) {
                console.log(response);
                siniestro = response;
                var referencia = "";
                var remitente = "";
                var destinatario = "";
                var cpOrigen = "";
                var cpDestino = "";
                var poblacionOrigen = "";
                var poblacionDestino = "";
                var direccionOrigen = "";
                var direccionDestino = "";
                var telefonoOrigen = "";
                var telefonoDestino = "";
                var movilDestino = "";
                var emailOrigen = "";
                var emailDestino = "";
                var fechaAux = siniestro[0].fecha.split('-');
                var fechaSalida = fechaAux[2] + "/" + fechaAux[1] + "/" + fechaAux[0];

                if (siniestro[0].referencia != null && siniestro[0].referencia != "") {
                    referencia = " | Referencia " + siniestro[0].referencia;
                }

                remitente = siniestro[0].remitente;
                destinatario = siniestro[0].destinatario;
                cpOrigen = siniestro[0].codigoPostalOrigen;
                cpDestino = siniestro[0].codigoPostalDestino;
                poblacionOrigen = siniestro[0].poblacionOrigen;
                poblacionDestino = siniestro[0].poblacionDestino;
                direccionOrigen = siniestro[0].direccionOrigen;
                direccionDestino = siniestro[0].direccionDestino;

                if (siniestro[0].telefonoOrigen != "")
                    telefonoOrigen = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + siniestro[0].telefonoOrigen + `</p>`;
                if (siniestro[0].telefonoDestino != null && siniestro[0].telefonoDestino != "") {
                    if (siniestro[0].movil != null && siniestro[0].movilDestino != "") {
                        telefonoDestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + siniestro[0].telefonoDestino + ` | ` + siniestro[0].movilDestino + `</p>`;
                    } else {
                        telefonoDestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + siniestro[0].telefonoDestino + `</p>`;
                    }
                } else {
                    telefonoDestino = `<p><i class="fa fa-phone" aria-hidden="true" style="color:#1AC1F0;"></i> ` + siniestro[0].movilDestino + `</p>`;
                }
                if (siniestro[0].emailOrigen != "")
                    emailOrigen = `<p><i class="fa fa-envelope" aria-hidden="true" style="color:#1AC1F0;"></i> ` + siniestro[0].emailOrigen + `</p>`;
                if (siniestro[0].emailDestino != "")
                    emailDestino = `<p><i class="fa fa-envelope" aria-hidden="true" style="color:#1AC1F0;"></i> ` + siniestro[0].emailDestino + `</p>`;


                var baseHtml = `<div id="incidencias_cliente" style="float:left; width: 100%;  height: auto; position: relative;">
                    <div id="gestion_lector" style="float:left; width:calc(100% - 5px);">
                        <div style="float:left; margin-left:10px; width: calc(100% - 20px);">
                            <div id="gestion_titulo_lector" style=" font-family:&quot;negrita&quot;; width:calc(100% - 135px); text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;">Siniestro |{@TIPO_SINIESTRO}|` + siniestro[0].serviciocompleto + referencia + `</div>
                            <div class="siniestroInfoContainer" id="siniestroInfoOrigen" onclick="toggleInfoContainerOrigenSiniestro();">
                                <p><span class="bold">Origen</span> ` + remitente + `</p>
                                <div class="siniestroInfoDropdown">
                                    <p><i class="fa fa-map-marker" aria-hidden="true" style="color:#1AC1F0;"></i> ` + direccionOrigen + `,` + cpOrigen + `,` + poblacionOrigen + `</p>
                                    ` + telefonoOrigen + `
                                    ` + emailOrigen + `
                                </div>
                                <svg class="arrowIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#1AC1F0" class="bi bi-chevron-down" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/> </svg>
                               
                            </div>
                            <div class="siniestroInfoContainer" id="siniestroInfoDestino" onclick="toggleInfoContainerDestinoSiniestro();">
                                <p><span class="bold">Destino</span> ` + destinatario + `</p>
                                <div class="siniestroInfoDropdown">
                                    <p><i class="fa fa-map-marker" aria-hidden="true" style="color:#1AC1F0;"></i> ` + direccionDestino + `,` + cpDestino + `,` + poblacionDestino + `</p>
                                    ` + telefonoDestino + `
                                    ` + emailDestino + `
                                </div>
                                <svg class="arrowIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#1AC1F0" class="bi bi-chevron-down" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/> </svg>
                            </div>
                            <div style="position:absolute; top:0; right:40px; color: #949599;">` + fechaSalida + `</div>
                            <div onmousemove="mostrar_title('Archivar conversación', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:right;cursor:pointer; position:absolute; top:0; right:10px;" onclick="archivar_siniestro(` + siniestro[0].serviciocompleto + `)">
                                <img id="boton_archivar_gestiones" src="img/archive.png" width="15">
                            </div>  
                            </div>
                            <hr style="margin:0; width:100%;"/>
                        </div>
                    </div>
                    <div style="float: left; width: 95%;margin-left: 2.5%;" id="divInformacionEstadosSiniestros"></div>
                    <div style="float: left; width: 95%;margin-left: 2.5%;background-color: #FFF;">
                        <div id="mostrar_incidencias" class="siniestros" style="float:left; width: 100%; height: 132px; overflow: auto"></div>
                        <div id="divTextoChatSiniestros" style="float: left; width: 100%;margin-top: 20px;margin-bottom: 5px;">
                            <span name="texto_nueva_incidencia" id="texto_nueva_incidencia_siniestro" class="textarea" role="textbox" contenteditable style="width: calc(100% - 100px); margin-left: 10px;"></span>
                            <div style="float: right; margin-right: 10px; cursor: pointer" onclick="nuevo_mensaje_chat_siniestro(` + siniestro[0].serviciocompleto + `);"><img src="img/send_message.png" border="0" width="21"></div>
                        </div>
                    </div>                   
                </div>`;

                document.getElementById('div_lector').innerHTML = baseHtml;

                //IS-61
                //Ponemos el tipo de siniestro.
                //capturamos el tipo de siniestros.
                var data = {
                    "albaran": albaran
                };

                var parametros = {
                    "cmd": "get_tipo_siniestro",
                    "data": JSON.stringify(data)
                }

                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    dataType: 'JSON',
                    success: function (responseTipo) {
                        var t = $("#gestion_titulo_lector").html();
                        var nuevoTexto = t.replace("{@TIPO_SINIESTRO}", " " + responseTipo[0].tipo + " ");
                        $("#gestion_titulo_lector").html(nuevoTexto);
                    }
                })

                var maxWidth = 0;
                $('.siniestroInfoDropdown').children().each(function () {
                    c_width = parseInt($(this).width());
                    if (c_width > maxWidth) {
                        maxWidth = c_width;
                    }
                });

                $('.l .siniestroInfoDropdown').css('display', 'none');
                $('.siniestroInfoContainer').width(maxWidth);

                $('#siniestroInfoOrigen').mouseover(function () {
                    $('#siniestroInfoOrigen .arrowIcon').css('fill', 'white');
                    if ($('.l #siniestroInfoOrigen .siniestroInfoDropdown').css('display') == "none") {
                        $('#siniestroInfoOrigen').css("background-color", "#1AC1F0");
                        $('#siniestroInfoOrigen').css("color", "white");
                    } else {
                        $('#siniestroInfoOrigen').css("background-color", "transparent");
                        $('#siniestroInfoOrigen').css("color", "#636365");
                    }
                });

                $('#siniestroInfoOrigen').mouseleave(function () {
                    $('#siniestroInfoOrigen .arrowIcon').css('fill', '#1AC1F0');
                    if ($('.l #siniestroInfoOrigen .siniestroInfoDropdown').css('display') == "none") {
                        $('#siniestroInfoOrigen').css("background-color", "transparent");
                        $('#siniestroInfoOrigen').css("color", "#636365");
                    }
                });

                $('#siniestroInfoDestino').mouseover(function () {
                    $('#siniestroInfoDestino .arrowIcon').css('fill', 'white');
                    if ($('.l #siniestroInfoDestino .siniestroInfoDropdown').css('display') == "none") {
                        $('#siniestroInfoDestino').css("background-color", "#1AC1F0");
                        $('#siniestroInfoDestino').css("color", "white");
                    } else {
                        $('#siniestroInfoDestino').css("background-color", "transparent");
                        $('#siniestroInfoDestino').css("color", "#636365");
                    }
                });

                $('#siniestroInfoDestino').mouseleave(function () {
                    $('#siniestroInfoDestino .arrowIcon').css('fill', '#1AC1F0');
                    if ($('.l #siniestroInfoDestino .siniestroInfoDropdown').css('display') == "none") {
                        $('#siniestroInfoDestino').css("background-color", "transparent");
                        $('#siniestroInfoDestino').css("color", "#636365");
                    }
                });

                cargar_chat_siniestros(albaran);
                verPantallaSiniestro(siniestro[1].estado, albaran);

                //subimos el scroll
                window.scrollTo(0, 0);
                $("#sombra").css("z-index", "3").hide();
                $("#cargando").hide();
                document.getElementById('mostrar_incidencias').scrollTop = 9999999;

                //cambiamos diseño del chat, para adaptarlo al "mensajes"
                if (recarga) {
                    setTimeout(() => {
                        agregaTextoEsperaSiniestro();
                    }, 1500);
                }
            },
            dataType: "JSON"
        });
    }

    //IS-23
    //funcion que carga los chat de un siniestro.
    function cargar_chat_siniestros(albaran) {
        var data = {
            "albaran": albaran
        };

        var parametros = {
            "cmd": "json_chat",
            "data": JSON.stringify(data)
        }

        var arrayIdMensajeActualizar = [];
        $.ajax({
            data: parametros,
            url: 'config_siniestros.php',
            type: 'post',
            success: function (response) {
                chat = response;
                var html = '';

                for (i = 0; i < response.length; i++) {
                    if (response[i].tipo == 'ATC') {
                        html += '<div style="float:right; background:#0D7491; color:#FFF; width:80%; margin-top:15px; padding:10px; margin-right: 15px;border-radius: 10px;">';
                        html += '<div>';
                        html += response[i].texto;
                        html += '</div></div><div class="bocadillo-atc"></div>';

                        html += '<div style="float:right; width:80%; padding:5px; font-size:12px;">';
                        html += response[i].nombre + " | " + (response[i].fecha_registro.split(" ")[0]).split("-")[2] + "/" + (response[i].fecha_registro.split(" ")[0]).split("-")[1] + "/" + (response[i].fecha_registro.split(" ")[0]).split("-")[0] + " " + response[i].fecha_registro.split(" ")[1];
                        if (response[i].fecha_lectura != null) {
                            html += ` <img src="img/lectura_incidencia.png"/>`
                        }
                        html += '</div>';
                    } else if (response[i].tipo == 'CLIENTE') {
                        html += '<div style="float:left; background:#F0F0F1; color: #636365; width:80%; margin-left: 15px; margin-top:10px; padding:10px; border-radius: 10px">';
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

                //Hacemos la "lectura" de los mensajes. (si hay alguno sin leer)

                var data = {
                    "ids": arrayIdMensajeActualizar,
                    "albaran": albaran
                };

                var parametros = {
                    "cmd": "save_date_readed",
                    "data": JSON.stringify(data)
                }

                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (response) {
                        console.log("mensajes marcado como leidos.");
                        var data = {
                            "archivados": 0,
                            "revisar": 1,
                            "responder": 1,
                            "tipo": $("#tipoSiniestroFiltro option:selected").val()
                        };

                        var parametros = {
                            "cmd": "load",
                            "data": JSON.stringify(data)
                        }

                        $.ajax({
                            url: 'config_siniestros.php',
                            type: 'post',
                            data: parametros,
                            success: function (response) {
                                let acumulador = 0;
                                for (let index = 0; index < response.length; index++) {
                                    const element = response[index];
                                    if (element.nuevo == 1) {
                                        acumulador++;
                                    }
                                }
                                if (acumulador > 0) {
                                    $('#icono_siniestros').css("display", "flex");
                                    $("#notificaciones_text_siniestros").html(acumulador);
                                }
                            },
                            dataType: "json"
                        });
                    },
                    dataType: "JSON"
                });

                document.getElementById('mostrar_incidencias').innerHTML = html;
                document.getElementById('mostrar_incidencias').scrollTop = 9999999;
            },
            dataType: 'json'
        });
    }

    //IS-23
    //funcion que ocultara o mostrara la informacion del desplegable de origen de los siniestros.
    function toggleInfoContainerOrigenSiniestro() {
        $('#siniestroInfoOrigen .siniestroInfoDropdown').toggle();
        $('#siniestroInfoOrigen').css("background-color", "transparent");
        $('#siniestroInfoOrigen').css("color", "#636365");

        if ($('#siniestroInfoOrigen .siniestroInfoDropdown').css("display") == "none") {
            $('#mostrar_incidencias').css('height', '270px');
            $('#mostrar_incidencias').scrollTop('9999999');
        } else {
            $('#siniestroInfoDestino .siniestroInfoDropdown').css("display", "none");
            var childs = $('#siniestroInfoOrigen .siniestroInfoDropdown').children().length;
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

    //IS-23
    //funcion que ocultara o mostrara la informacion del desplegable de destino de los siniestros.
    function toggleInfoContainerDestinoSiniestro() {
        $('#siniestroInfoDestino .siniestroInfoDropdown').toggle();
        $('#siniestroInfoDestino').css("background-color", "transparent");
        $('#siniestroInfoDestino').css("color", "#636365");

        if ($('#siniestroInfoDestino .siniestroInfoDropdown').css("display") == "none") {
            $('#mostrar_incidencias').css('height', '270px');
            $('#mostrar_incidencias').scrollTop('9999999');
        } else {
            $('#siniestroInfoOrigen .siniestroInfoDropdown').css("display", "none");
            var childs = $('#siniestroInfoDestino .siniestroInfoDropdown').children().length;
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

    //IS-23
    //funcion que guardara el mensaje del cliente en la bbdd gestiones.
    function nuevo_mensaje_chat_siniestro(alb) {
        var texto = $('#texto_nueva_incidencia_siniestro').text();
        var albaran = alb;

        //almenos un adjunto, no es necesario texto.
        if (texto.trim().length == 0) {
            Swal.fire({
                text: "Indique el texto para el nuevo mensaje."
            });
            document.getElementById('texto_nueva_incidencia_siniestro').focus();
        } else {
            $('#cargando').fadeIn(100);
            var data = {
                "texto": texto,
                "albaran": albaran
            };

            var parametros = {
                "cmd": "save_new_message",
                "data": JSON.stringify(data)
            }

            $.ajax({
                data: parametros,
                url: 'config_siniestros.php',
                type: 'post',
                success: function (response) {
                    if (response[0].status == "OK") {
                        cargar_siniestro(response[0].albaran, 0, true);
                        $('#cargando').fadeOut(100);
                        document.getElementById('texto_nueva_incidencia_siniestro').value = '';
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

    //IS-23
    //funcion que agrega el texto de espera al chat de siniestros.
    function agregaTextoEsperaSiniestro() {
        //¡Gracias! El equipo responderá lo antes posible
        var html = "";
        html += '<div style="float:left; background:#F0F0F1; color: #636365; width:80%; margin-left: 15px; margin-top:10px; padding:10px; border-radius: 10px">';
        html += '<div>';
        html += '¡Gracias! El equipo responderá lo antes posible';
        html += '</div></div><div class="bocadillo-cliente"></div>';
        html += '<div style="float:left; width:80%; padding:5px; font-size:12px; text-align:right;">';
        html += '</div>';
        $("#mostrar_incidencias.siniestros").append(html);
        document.querySelector('#mostrar_incidencias.siniestros').scrollTop = 9999999;
    }

    //IS-23
    //funcion que archivara el siniestro seleccionado.
    function archivar_siniestro(alb) {
        Swal.fire({
            title: '¿Seguro que desea archivar esta conversacion?',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Si',
            cancelButtonText: 'No',
        }).then((result) => {
            if (result.isConfirmed) {
                var data = {
                    "albaran": alb
                };

                var parametros = {
                    "cmd": "archive_chat",
                    "data": JSON.stringify(data)
                }
                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (response) {
                        if (response[0].status == "OK") {
                            cargar_siniestros();
                            $("#div_lector").html("");
                            $('#cargando').fadeOut(100);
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

    //IS-26
    //funcion que marca el siniestro como aceptado por el cliente.
    function aceptaIniciarSiniestro(albaran) {
        var data = {
            "albaran": albaran,
            "estado": "Pendiente documentación"
        };

        var parametros = {
            "cmd": "set_estado",
            "data": JSON.stringify(data)
        }

        $.ajax({
            data: parametros,
            url: 'config_siniestros.php',
            type: 'post',
            success: function (response) {
                if (response[0].status == "OK") {
                    verPantallaSiniestro("Pendiente documentación", response[0].albaran);
                } else {
                    Swal.fire({
                        text: response[0].message
                    });
                }
            },
            dataType: "JSON"
        });
    }

    //IS-26
    //funcion que marca el siniestro como rechazado por el cliente.
    function rechazaIniciarSiniestro(albaran) {
        var data = {
            "albaran": albaran,
            "estado": "Cerrado"
        };

        var parametros = {
            "cmd": "set_estado",
            "data": JSON.stringify(data)
        }

        $.ajax({
            data: parametros,
            url: 'config_siniestros.php',
            type: 'post',
            success: function (response) {
                if (response[0].status == "OK") {
                    verPantallaSiniestro("Cerrado", albaran);
                } else {
                    Swal.fire({
                        text: response[0].message
                    });
                }
            },
            dataType: "JSON"
        });
    }

    //funcion versatil que mostrara las diferenes pantallas en el proceso del siniestro.
    var documentoFirmado = false;

    function verPantallaSiniestro(pantalla, aux) {
        var html = "";
        switch (pantalla) {
            case 'Nuevo siniestro':
                //muestro la info + dos botones para aceptar o cancelar
                preHtml = `<div style="text-align: center;margin-top: 10px;">Se ha creado un siniestro sobre este albarán. ¿Quieres tramitar el siniestro?</div>
                           <div style="text-align: center;margin-top: 35px;"><button class="boton" onclick="aceptaIniciarSiniestro(${aux})">Si</button><button style="margin-left: 20px" class="boton_rojo" onclick="rechazaIniciarSiniestro(${aux})">No</button></div>`;
                $("#mostrar_incidencias.siniestros").hide();
                $("#divTextoChatSiniestros").hide();
                $("#divInformacionEstadosSiniestros").html(preHtml);
                break;

            case 'Cerrado':
                //consulto hora de rechazo. muestro la info. Archivo el siniestro.
                var data = {
                    "albaran": aux,
                    "estado": "Cerrado"
                };

                var parametros = {
                    "cmd": "get_estado",
                    "data": JSON.stringify(data)
                }

                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (response) {
                        if (response[0].status == "OK") {
                            $("#mostrar_incidencias.siniestros").hide();
                            $("#divTextoChatSiniestros").hide();
                            html = `<div style="text-align: center;margin-top: 10px;">Ha renunciado a la tramitación del siniestro el: ${response[0].fecha_registro_eu}</div>`;
                            $("#divInformacionEstadosSiniestros").html(html);
                        } else {
                            Swal.fire({
                                text: response[0].message
                            });
                        }
                    },
                    dataType: "JSON"
                });

                //archivamos el siniestro por si no lo estaba ya.
                var data = {
                    "albaran": aux
                };

                var parametros = {
                    "cmd": "archive_chat",
                    "data": JSON.stringify(data)
                }
                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (response) {
                        console.log("siniestro archivado.");
                    },
                    dataType: "JSON"
                });
                break;

            case 'Pendiente documentación':
                //muestro barra de estados. Consulto tipo de siniestro. Muestro info dependiendo del tipo + 2 botones finaliz y adjuntar + cargo adjunto que existan.
                //creamos la barra de estados
                var html = "";
                getBarraEstados(2);

                //capturamos el tipo de siniestros.
                var data = {
                    "albaran": aux
                };

                var parametros = {
                    "cmd": "get_tipo_siniestro",
                    "data": JSON.stringify(data)
                }
                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (response) {
                        //si la respuesta del server es ok
                        if (response[0].status == "OK") {
                            html = "<div>Para poder tramitar el siniestro del envío necesitamos que adjuntes:</div><ul>";
                            var lista = [];
                            //miramos que tipo es, pintamos en funcion de eso.
                            if (response[0].tipo == "Rotura") {
                                lista.push("Fotografías del estado del paquete.");
                                lista.push("Fotografías del contenido del paquete.");
                                lista.push("Factura de compra de la mercancía.");
                                lista.push("Factura de venta de la mercancía.");
                                $("#selectAdjuntoSiniestro option[value=Fotografía]").show();
                            } else {
                                lista.push("Factura de compra de la mercancía.");
                                lista.push("Factura de venta de la mercancía.");
                                $("#selectAdjuntoSiniestro option[value=Fotografía]").hide();
                            }

                            for (let index = 0; index < lista.length; index++) {
                                const element = lista[index];
                                html += "<li>" + element + "</li>";
                            }
                            html += `</ul>
                                    <hr style="margin:0; width:100%;margin-bottom: 10px;"/>
                                    <div style="float:left; padding: 10px;background-color: #FCC900; color: white;"><img src="img/alerta.png" width="20px"/><div style="float: right;margin-left: 5px;margin-top: 2px;">Recuerda clicar en "enviar documentación" cuando hayas adjuntado todos los archivos</div></div>
                                    <button class="boton" style="float: right" onclick="finalizarProceso(${aux});">Enviar documentación</button>
                                    <button class="boton" style="float: right;margin-right: 20px;margin-bottom: 10px;" onclick="adjuntarFirechoSiniestro(${aux})">Adjuntar archivo</button>
                                    <div style="width: 100%; float:left;margin-bottom:10px;">`;

                            //llamada ajax con los posible adjunto y mostrarlos.
                            var data = {
                                "albaran": aux
                            };

                            var parametros = {
                                "cmd": "load_adjuntos",
                                "data": JSON.stringify(data)
                            }
                            $.ajax({
                                data: parametros,
                                url: 'config_siniestros.php',
                                type: 'post',
                                success: function (responseAdjuntos) {
                                    var arrayElementos = [];
                                    for (let i = 0; i < responseAdjuntos.length; i++) {
                                        const el = responseAdjuntos[i];
                                        if (el.tipo != "Documentación interna") {
                                            arrayElementos.push(el);
                                        }
                                    }

                                    console.log(1212122121212222);
                                    for (let index = 0; index < arrayElementos.length; index++) {
                                        const element = arrayElementos[index];
                                        html += `<div class="cajaAdjunto" style="margin-right: ${((index + 1) % 3 == 0) ? 0 : 51}px">
                                                    <div style="float:left; width:100%;"><b>${element.tipo}</b></div>
                                                    <div style="float:left; width:100%;margin-top:10px;height: 25px;overflow: hidden;">
                                                        <div style="float:left;margin-top:5px;overflow: hidden;text-overflow: ellipsis;width: 246px;white-space: nowrap;">${element.nombre_fichero}</div>
                                                        <div style="float:right;">
                                                            <a style="text-decoration: none;" target="_blank" href="http://impackta.com${element.adjunto}">
                                                                <img height="20" src="./img/flecha_abajo2.png" alt="descargar" title="Descargar adjunto">
                                                            </a>
                                                            <img height="20" title="Borrar adjunto" style="cursor:pointer;margin-left: 15px;" src="./img/eliminar2.png" alt="borrar" onclick="borrarAdjunto(${element.idAdjunto}, ${element.albaran})">
                                                        </div>
                                                    </div>
                                                </div>`;
                                    }
                                    html += `</div><hr style="margin:0; width:100%;margin-bottom: 20px; margin-top:10px"/>`;
                                    $("#divInformacionEstadosSiniestros").append(html);
                                    $("#div_lector").css("height", "unset");
                                },
                                dataType: "JSON"
                            });
                        }
                    },
                    dataType: "JSON"
                });

                //mostramos el chat
                $("#mostrar_incidencias.siniestros").show();
                $("#divTextoChatSiniestros").show();
                $("#div_lector").css("height", "unset");
                break;
            case 'Pendiente revisión':
                //muestro barra de estados. Consulto tipo de siniestro. Muestro info dependiendo del tipo + 2 botones finaliz y adjuntar + cargo adjunto que existan.
                //creamos la barra de estados
                var html = "";
                getBarraEstados(3);
                html = "<div>El equipo de Impackta está validando la documentación que nos has facilitado sobre el siniestro de tu envío.<br>Te informaremos sobre si la documentación ha sido aceptada.</div>";

                //llamada ajax con los posible adjunto y mostrarlos.
                var data = {
                    "albaran": aux
                };

                var parametros = {
                    "cmd": "load_adjuntos",
                    "data": JSON.stringify(data)
                }
                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (responseAdjuntos) {
                        var arrayElementos = [];
                        for (let i = 0; i < responseAdjuntos.length; i++) {
                            const el = responseAdjuntos[i];
                            if (el.tipo != "Documentación interna") {
                                arrayElementos.push(el);
                            }
                        }
                        for (let index = 0; index < arrayElementos.length; index++) {
                            const element = arrayElementos[index];
                            html += `<div class="cajaAdjunto" style="margin-right: ${((index + 1) % 3 == 0) ? 0 : 51}px">
                                        <div style="float:left; width:100%;"><b>${element.tipo}</b></div>
                                        <div style="float:left; width:100%;margin-top:10px;height: 25px;overflow: hidden;">
                                            <div style="float:left;margin-top:5px;overflow: hidden;text-overflow: ellipsis;width: 246px;white-space: nowrap;">${element.nombre_fichero}</div>
                                            <div style="float:right;">
                                                <a style="text-decoration: none;" target="_blank" href="http://impackta.com${element.adjunto}">
                                                    <img height="20" src="./img/flecha_abajo2.png" alt="descargar" title="Descargar adjunto">
                                                </a>
                                            </div>
                                        </div>
                                    </div>`;
                        }
                        html += `</div><hr style="float:left;margin:0; width:100%;margin-bottom: 20px; margin-top:10px"/>`;
                        $("#divInformacionEstadosSiniestros").append(html);
                        $("#div_lector").css("height", "unset");
                    },
                    dataType: "JSON"
                });

                //mostramos el chat
                $("#mostrar_incidencias.siniestros").show();
                $("#divTextoChatSiniestros").show();
                $("#div_lector").css("height", "unset");
                break;
            case 'Pendiente de firma':
                getBarraEstados(4);
                html = "<div>Por favor, descarga el fichero de reclamación para firmarlo y sellarlo. Y adjúntalo de nuevo.</div>";
                html += `<hr style="margin:0; width:100%;margin-bottom: 10px;margin-top: 10px; float:left;"/>
                        <div style="float:left; padding: 10px;background-color: #FCC900; color: white;"><img src="img/alerta.png" width="20px"/><div style="float: right;margin-left: 5px;margin-top: 2px;">Recuerda clicar en "enviar documentación" cuando hayas adjuntado todos los archivos</div></div>
                        <button class="boton" style="float: right" onclick="finalizarProcesoFirmado(${aux});">Enviar documentación</button>
                        <button class="boton" style="float: right;margin-right: 20px;margin-bottom: 10px;" onclick="adjuntarFirechoSiniestro(${aux})">Adjuntar archivo</button>
                        <div style="width: 100%; float:left;margin-bottom:10px;">`;

                //forzamos el tipo de documento.
                $("#selectAdjuntoSiniestro").html("<option value='Documento reclamación firmado' selected=selected>Documento reclamación firmado</option>");
                $("#botonGuardarAdjunto").attr("onclick", "adjuntaDocumentoFirmado()");
                //llamada ajax con los posible adjunto y mostrarlos.
                var data = {
                    "albaran": aux
                };

                var parametros = {
                    "cmd": "load_adjuntos",
                    "data": JSON.stringify(data)
                }
                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (responseAdjuntos) {
                        var arrayElementos = [];
                        for (let i = 0; i < responseAdjuntos.length; i++) {
                            const el = responseAdjuntos[i];
                            if (el.tipo != "Documentación interna") {
                                arrayElementos.push(el);
                            }
                        }
                        for (let index = 0; index < arrayElementos.length; index++) {
                            const element = arrayElementos[index];
                            var mt = "";
                            if (element.tipo == "Documento reclamación firmado") {
                                mt = "margin-top: 7px;"
                            }
                            html += `<div class="cajaAdjunto" style="margin-right: ${((index + 1) % 3 == 0) ? 0 : 51}px;${mt}">
                                        <div style="float:left; width:100%;"><b>${element.tipo}</b></div>
                                        <div style="float:left; width:100%;margin-top:10px;height: 25px;overflow: hidden;">
                                            <div style="float:left;margin-top:5px;overflow: hidden;text-overflow: ellipsis;width: 246px;white-space: nowrap;">${element.nombre_fichero}</div>
                                            <div style="float:right;">
                                                <a style="text-decoration: none;" target="_blank" href="http://impackta.com${element.adjunto}">
                                                    <img height="20" src="./img/flecha_abajo2.png" alt="descargar" title="Descargar adjunto">
                                                </a>`;
                            if (element.tipo == "Documento reclamación firmado") {
                                html += '<img height="20" title="Borrar adjunto" style="cursor:pointer;margin-left: 15px;" src="./img/eliminar2.png" alt="borrar" onclick="borrarAdjuntoFirmado(' + element.idAdjunto + ', ' + element.albaran + ')">';
                                documentoFirmado = true;
                            }
                            html += `</div>
                                </div>
                            </div>`;
                        }
                        html += `</div><hr style="float:left;margin:0; width:100%;margin-bottom: 20px; margin-top:10px"/>`;
                        $("#divInformacionEstadosSiniestros").append(html);
                        $("#div_lector").css("height", "unset");
                    },
                    dataType: "JSON"
                });

                //mostramos el chat
                $("#mostrar_incidencias.siniestros").show();
                $("#divTextoChatSiniestros").show();
                $("#div_lector").css("height", "unset");
                break;

            case 'Pendiente tramitación':
                getBarraEstados(5);
                html = "<div>Estamos comprobando la documentación para iniciar la tramitación del siniestro con la aseguradora. En breve te informaremos si se inicia la tramitación del siniestro o falta documentación</div>";
                html += `<hr style="margin:0; width:100%;margin-bottom: 10px;margin-top: 10px; float:left;"/>`;

                //llamada ajax con los posible adjunto y mostrarlos.
                var data = {
                    "albaran": aux
                };

                var parametros = {
                    "cmd": "load_adjuntos",
                    "data": JSON.stringify(data)
                }
                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (responseAdjuntos) {
                        var arrayElementos = [];
                        for (let i = 0; i < responseAdjuntos.length; i++) {
                            const el = responseAdjuntos[i];
                            if (el.tipo != "Documento reclamación pdte firmar" && el.tipo != "Documentación interna") {
                                arrayElementos.push(el);
                            }
                        }
                        for (let index = 0; index < arrayElementos.length; index++) {
                            const element = arrayElementos[index];
                            html += `<div class="cajaAdjunto" style="margin-right: ${((index + 1) % 3 == 0) ? 0 : 51}px;">
                                        <div style="float:left; width:100%;"><b>${element.tipo}</b></div>
                                        <div style="float:left; width:100%;margin-top:10px;height: 25px;overflow: hidden;">
                                            <div style="float:left;margin-top:5px;overflow: hidden;text-overflow: ellipsis;width: 246px;white-space: nowrap;">${element.nombre_fichero}</div>
                                            <div style="float:right;">
                                                <a style="text-decoration: none;" target="_blank" href="http://impackta.com${element.adjunto}">
                                                    <img height="20" src="./img/flecha_abajo2.png" alt="descargar" title="Descargar adjunto">
                                                </a>
                                            </div>
                                        </div>
                                    </div>`;
                        }
                        html += `</div><hr style="float:left;margin:0; width:100%;margin-bottom: 20px; margin-top:10px"/>`;
                        $("#divInformacionEstadosSiniestros").append(html);
                        $("#div_lector").css("height", "unset");
                    },
                    dataType: "JSON"
                });

                //mostramos el chat
                $("#mostrar_incidencias.siniestros").show();
                $("#divTextoChatSiniestros").show();
                $("#div_lector").css("height", "unset");
                break;

            case 'Tramitado':
                getBarraEstados(6);
                html = "<div>Estamos tramitando el siniestro de tu envío con la aseguradora. Te comunicaremos el resultado lo antes posible</div>";
                html += `<hr style="margin:0; width:100%;margin-bottom: 10px;margin-top: 10px; float:left;"/>`;

                //llamada ajax con los posible adjunto y mostrarlos.
                var data = {
                    "albaran": aux
                };

                var parametros = {
                    "cmd": "load_adjuntos",
                    "data": JSON.stringify(data)
                }
                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (responseAdjuntos) {
                        var arrayElementos = [];
                        for (let i = 0; i < responseAdjuntos.length; i++) {
                            const el = responseAdjuntos[i];
                            if (el.tipo != "Documento reclamación pdte firmar" && el.tipo != "Documentación interna") {
                                arrayElementos.push(el);
                            }
                        }
                        for (let index = 0; index < arrayElementos.length; index++) {
                            const element = arrayElementos[index];
                            html += `<div class="cajaAdjunto" style="margin-right: ${((index + 1) % 3 == 0) ? 0 : 51}px;">
                                        <div style="float:left; width:100%;"><b>${element.tipo}</b></div>
                                        <div style="float:left; width:100%;margin-top:10px;height: 25px;overflow: hidden;">
                                            <div style="float:left;margin-top:5px;overflow: hidden;text-overflow: ellipsis;width: 246px;white-space: nowrap;">${element.nombre_fichero}</div>
                                            <div style="float:right;">
                                                <a style="text-decoration: none;" target="_blank" href="http://impackta.com${element.adjunto}">
                                                    <img height="20" src="./img/flecha_abajo2.png" alt="descargar" title="Descargar adjunto">
                                                </a>
                                            </div>
                                        </div>
                                    </div>`;
                        }
                        html += `</div><hr style="float:left;margin:0; width:100%;margin-bottom: 20px; margin-top:10px"/>`;
                        $("#divInformacionEstadosSiniestros").append(html);
                        $("#div_lector").css("height", "unset");
                    },
                    dataType: "JSON"
                });

                //mostramos el chat
                $("#mostrar_incidencias.siniestros").show();
                $("#divTextoChatSiniestros").show();
                $("#div_lector").css("height", "unset");
                break;
            case 'Aceptado, pendiente de pago':
                getBarraEstados(7);
                var data = {
                    "albaran": aux
                };

                var parametros = {
                    "cmd": "get_importe",
                    "data": JSON.stringify(data)
                }
                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (response) {
                        if (response[0].status == "OK") {
                            html = `<div>El siniestro ha sido aceptado. Recibirás el importe de ${Math.abs(response[0].importe)} € en el albarán ${response[0].albaran_siniestro} de la siguiente factura.</div>`;
                            html += `<hr style="margin:0; width:100%;margin-bottom: 10px;margin-top: 10px; float:left;"/>`;
                        } else {
                            html = `<div>${response[0].message}</div>`;
                            html += `<hr style="margin:0; width:100%;margin-bottom: 10px;margin-top: 10px; float:left;"/>`;
                        }
                        //llamada ajax con los posible adjunto y mostrarlos.
                        var data = {
                            "albaran": aux
                        };

                        var parametros = {
                            "cmd": "load_adjuntos",
                            "data": JSON.stringify(data)
                        }
                        $.ajax({
                            data: parametros,
                            url: 'config_siniestros.php',
                            type: 'post',
                            success: function (responseAdjuntos) {
                                var arrayElementos = [];
                                for (let i = 0; i < responseAdjuntos.length; i++) {
                                    const el = responseAdjuntos[i];
                                    if (el.tipo != "Documento reclamación pdte firmar" && el.tipo != "Documentación interna") {
                                        arrayElementos.push(el);
                                    }
                                }
                                for (let index = 0; index < arrayElementos.length; index++) {
                                    const element = arrayElementos[index];
                                    html += `<div class="cajaAdjunto" style="margin-right: ${((index + 1) % 3 == 0) ? 0 : 51}px;">
                                        <div style="float:left; width:100%;"><b>${element.tipo}</b></div>
                                        <div style="float:left; width:100%;margin-top:10px;height: 25px;overflow: hidden;">
                                            <div style="float:left;margin-top:5px;overflow: hidden;text-overflow: ellipsis;width: 246px;white-space: nowrap;">${element.nombre_fichero}</div>
                                            <div style="float:right;">
                                                <a style="text-decoration: none;" target="_blank" href="http://impackta.com${element.adjunto}">
                                                    <img height="20" src="./img/flecha_abajo2.png" alt="descargar" title="Descargar adjunto">
                                                </a>
                                            </div>
                                        </div>
                                    </div>`;
                                }
                                html += `</div><hr style="float:left;margin:0; width:100%;margin-bottom: 20px; margin-top:10px"/>`;
                                $("#divInformacionEstadosSiniestros").append(html);
                                $("#div_lector").css("height", "unset");
                            },
                            dataType: "JSON"
                        });

                        //mostramos el chat
                        $("#mostrar_incidencias.siniestros").show();
                        $("#divTextoChatSiniestros").show();
                        $("#div_lector").css("height", "unset");
                    },
                    dataType: "JSON"
                });
                break;
            case 'Pagado':
                getBarraEstados(8);
                var data = {
                    "albaran": aux
                };

                var parametros = {
                    "cmd": "get_importe",
                    "data": JSON.stringify(data)
                }
                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (response) {
                        if (response[0].status == "OK") {
                            html = `<div>Tu siniestro ha sido abonado en la factura ${response[0].factura} con un importe de ${Math.abs(response[0].importe)} € en el albarán ${response[0].albaran_siniestro}</div>`;
                            html += `<hr style="margin:0; width:100%;margin-bottom: 10px;margin-top: 10px; float:left;"/>`;
                        } else {
                            html = `<div>${response[0].message}</div>`;
                            html += `<hr style="margin:0; width:100%;margin-bottom: 10px;margin-top: 10px; float:left;"/>`;
                        }


                        //llamada ajax con los posible adjunto y mostrarlos.
                        var data = {
                            "albaran": aux
                        };

                        var parametros = {
                            "cmd": "load_adjuntos",
                            "data": JSON.stringify(data)
                        }
                        $.ajax({
                            data: parametros,
                            url: 'config_siniestros.php',
                            type: 'post',
                            success: function (responseAdjuntos) {
                                var arrayElementos = [];
                                for (let i = 0; i < responseAdjuntos.length; i++) {
                                    const el = responseAdjuntos[i];
                                    if (el.tipo != "Documento reclamación pdte firmar" && el.tipo != "Documentación interna") {
                                        arrayElementos.push(el);
                                    }
                                }
                                for (let index = 0; index < arrayElementos.length; index++) {
                                    const element = arrayElementos[index];
                                    html += `<div class="cajaAdjunto" style="margin-right: ${((index + 1) % 3 == 0) ? 0 : 51}px;">
                                        <div style="float:left; width:100%;"><b>${element.tipo}</b></div>
                                        <div style="float:left; width:100%;margin-top:10px;height: 25px;overflow: hidden;">
                                            <div style="float:left;margin-top:5px;overflow: hidden;text-overflow: ellipsis;width: 246px;white-space: nowrap;">${element.nombre_fichero}</div>
                                            <div style="float:right;">
                                                <a style="text-decoration: none;" target="_blank" href="http://impackta.com${element.adjunto}">
                                                    <img height="20" src="./img/flecha_abajo2.png" alt="descargar" title="Descargar adjunto">
                                                </a>
                                            </div>
                                        </div>
                                    </div>`;
                                }
                                html += `</div><hr style="float:left;margin:0; width:100%;margin-bottom: 20px; margin-top:10px"/>`;
                                $("#divInformacionEstadosSiniestros").append(html);
                                $("#div_lector").css("height", "unset");
                            },
                            dataType: "JSON"
                        });

                        //mostramos el chat
                        $("#mostrar_incidencias.siniestros").show();
                        $("#divTextoChatSiniestros").show();
                        $("#div_lector").css("height", "unset");
                    },
                    dataType: "JSON"
                });
                break;
            case 'Rechazado':
                getBarraRechazado();
                html = "";
                html += `<hr style="margin:0; width:100%;margin-bottom: 10px;margin-top: 10px; float:left;"/>`;

                //llamada ajax con los posible adjunto y mostrarlos.
                var data = {
                    "albaran": aux
                };

                var parametros = {
                    "cmd": "load_adjuntos",
                    "data": JSON.stringify(data)
                }
                $.ajax({
                    data: parametros,
                    url: 'config_siniestros.php',
                    type: 'post',
                    success: function (responseAdjuntos) {
                        var arrayElementos = [];
                        for (let i = 0; i < responseAdjuntos.length; i++) {
                            const el = responseAdjuntos[i];
                            if (el.tipo != "Documento reclamación pdte firmar" && el.tipo != "Documentación interna") {
                                arrayElementos.push(el);
                            }
                        }
                        for (let index = 0; index < arrayElementos.length; index++) {
                            const element = arrayElementos[index];
                            html += `<div class="cajaAdjunto" style="margin-right: ${((index + 1) % 3 == 0) ? 0 : 51}px;">
                                        <div style="float:left; width:100%;"><b>${element.tipo}</b></div>
                                        <div style="float:left; width:100%;margin-top:10px;height: 25px;overflow: hidden;">
                                            <div style="float:left;margin-top:5px;overflow: hidden;text-overflow: ellipsis;width: 246px;white-space: nowrap;">${element.nombre_fichero}</div>
                                            <div style="float:right;">
                                                <a style="text-decoration: none;" target="_blank" href="http://impackta.com${element.adjunto}">
                                                    <img height="20" src="./img/flecha_abajo2.png" alt="descargar" title="Descargar adjunto">
                                                </a>
                                            </div>
                                        </div>
                                    </div>`;
                        }
                        html += `</div><hr style="float:left;margin:0; width:100%;margin-bottom: 20px; margin-top:10px"/>`;
                        $("#divInformacionEstadosSiniestros").append(html);
                        $("#div_lector").css("height", "unset");
                    },
                    dataType: "JSON"
                });

                //mostramos el chat
                $("#mostrar_incidencias.siniestros").show();
                $("#divTextoChatSiniestros").show();
                $("#div_lector").css("height", "unset");
                $(".rayaEstados").css("width", "calc(100% - 122px)");
                $(".rayaEstados").css("margin-left", "62px");
                break;
            default:
                break;
        }
    }

    //funcion auxiliar que creara la barra de estados con las burbujas pintadas segun el parametro.
    function getBarraEstados(nPintado) {
        var html = `<div style="float:left; width: 100%;margin-top: 20px; margin-bottom: 65px;user-select:none">
                        <div id="raya" class="rayaEstados"></div>
                        <div class="contenedorBurbuja" style="margin-left: 45px;">
                            <div id="burbuja_1" class="burbuja"">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -14px;"><b>Nuevo<br>siniestro</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbuja">
                            <div id="burbuja_2" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -31px;"><b>Pendiente<br>documentación</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbuja">
                            <div id="burbuja_3" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -18px;"><b>Pendiente<br>revisión</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbuja">
                            <div id="burbuja_4" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -18px;"><b>Pendiente<br>firma</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbuja">
                            <div id="burbuja_5" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -23px;"><b>Pendiente<br>tramitación</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbuja">
                            <div id="burbuja_6" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -18px;"><b>Tramitado</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbuja">
                            <div id="burbuja_7" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -17px;"><b>Aceptado,<br>pendiente</br>de pago</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbuja1">
                            <div id="burbuja_8" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -10px;"><b>Pagado</b></div>
                            </div>
                        </div>
                    </div>
                    <hr style="margin:0; width:100%;margin-bottom: 20px;"/>`;

        $("#divInformacionEstadosSiniestros").html(html);

        for (let index = 0; index <= nPintado; index++) {
            var id = "burbuja_" + index;
            $("#" + id).css("background-color", "#1AC1F0 !important");
        }
    }

    //IS-33
    //funcion que pinta la barra de estados (rechazado)
    function getBarraRechazado() {
        var html = `<div style="float:left; width: 100%;margin-top: 20px; margin-bottom: 65px;user-select:none">
                        <div id="raya" class="rayaEstados"></div>
                        <div class="contenedorBurbujaR" style="margin-left: 62px;">
                            <div id="burbuja_1" class="burbuja"">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -14px;"><b>Nuevo<br>siniestro</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbujaR">
                            <div id="burbuja_2" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -31px;"><b>Pendiente<br>documentación</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbujaR">
                            <div id="burbuja_3" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -34px;"><b>Documentación<br>adjuntada</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbujaR">
                            <div id="burbuja_4" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -18px;"><b>Pendiente<br>revisión</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbujaR">
                            <div id="burbuja_5" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -23px;"><b>Pendiente<br>tramitación</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbujaR">
                            <div id="burbuja_6" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -18px;"><b>Tramitado</b></div>
                            </div>
                        </div>
                        <div class="contenedorBurbujaR1">
                            <div id="burbuja_7" class="burbuja">
                                <div style="float: left;text-align: center;margin-top: 30px;margin-left: -17px;"><b>Rechazado</b></div>
                            </div>
                        </div>
                    </div>`;

        $("#divInformacionEstadosSiniestros").html(html);
        var nPintado = 7;
        for (let index = 0; index <= nPintado; index++) {
            var id = "burbuja_" + index;
            $("#" + id).css("background-color", "#1AC1F0 !important");
        }
    }

    //IS-28
    //funcion que permite la subida 
    var aSiniestro = "";

    function adjuntarFirechoSiniestro(alb) {
        //mostramos la pantalla para cargar los adjuntos
        $("#ventanaAdjuntoSiniestro").show();
        $("#sombra").show();
        $("#selectAdjuntoSiniestro option[value=-1]").prop("selected", "selected");
        $("#inputAdjuntoSiniestro").val("");
        $("#textoFicheroAdjunto").html("");
        aSiniestro = alb;
    }

    //IS-28
    //funcion que nos permite seleccionar un fichero a adjuntar.
    function seleccionarAdjuntoSiniestro() {
        //comprobamos que tiene un tipo de documento seleccionado.
        var tipo = $("#selectAdjuntoSiniestro option:selected").val();
        if (tipo == "-1") {
            Swal.fire({
                html: "Debe seleccionar el tipo de documento que quiere adjuntar."
            });
        } else {
            $("#inputAdjuntoSiniestro").click();
        }
    }

    //IS-28
    //funcion codifica y averigua la extension del archivo.
    function encodeImageSiniestroFileAsBase64(element) {
        // var file = element.files[0];
        // var extension = false;
        // //5 megas
        // var tamanoMaximo = 10 * 1024 * 1024;
        // var tamano = false;
        // //miramos la extension
        // var extensiones = ["pdf", "png", "jpg", "jpeg", "gif", "xls", "xlsx", "doc", "docx", "csv", "txt", "jfif"];
        // if (extensiones.includes(file.name.split('.').pop().toLowerCase())) {
        //     extension = true;
        // } else {
        //     Swal.fire({
        //         text: "Error: formatos admitidos " + extensiones.join(", ")
        //     });
        // }
        // //comprobamos tamaño
        // if (file.size <= tamanoMaximo) {
        //     tamano = true;
        // } else {
        //     Swal.fire({
        //         text: "Error: Peso maximo del archivo " + tamanoMaximo / 1024 / 1024 + " MB"
        //     });
        // }

        // if (tamano && extension) {
        //     var reader = new FileReader();
        //     reader.onloadend = function() {
        //         base64 = reader.result;
        //         formato = file.type;
        //     }
        //     reader.readAsDataURL(file);
        //     $("#textoFicheroAdjunto").html(file.name);
        // } else {
        //     $("#textoFicheroAdjunto").html("");
        //     base64 = "";
        //     formato = "";
        // }


        document.getElementById('inputAdjuntoSiniestro').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const maxSize = 8 * 1024 * 1024; //8MB in bytes
                if (file.size > maxSize) {
                    alert('El archivo es demasiado grande. El tamaño máximo es de 8 MB.');
                    event.target.value = ''; //lo borramos
                }
            }
        });


    }

    //IS-28
    //funcion que guarda el adjunto seleccionado por el cliente
    function guardarAdjuntosSiniestros() {
        $("#sombra").show();
        $("#cargandoFichero").show();
        setTimeout(function () {
            guardarAdjuntosSiniestrosAux();
        }, 1000);
    }

    function guardarAdjuntosSiniestrosAux() {
        //Cogemos el archivo seleccionado 
        try {
            var fileInput = document.getElementById('inputAdjuntoSiniestro');
            var file = fileInput.files[0];
            if (!file) {
                alert('Debe seleccionar un fichero');
                $("#cargandoFichero").hide();
                $("#cargando").hide();
                return;
            }
        } catch (error) {
            console.warn("Error al cargar el fichero");
            alert('Debe seleccionar un fichero');
            $("#cargando").hide();
            $("#cargandoFichero").hide();
            return;
        }
        //Creamos formData para enviar el archivo 
        var formData = new FormData();
        formData.append('file', file);

        //guardsmos la variable y blanqueamos la global.
        var albaran = aSiniestro;
        var randomName = Math.random().toString(36).substring(2);
        let formato = file.type;

        formData.append('randomName', randomName);
        formData.append('albaran', albaran);
        formData.append('formato', formato);
        formData.append('tipo', $("#selectAdjuntoSiniestro option:selected").val());
        formData.append('nombre', $("#textoFicheroAdjunto").html());
        formData.append('cmd', 'save_adjunto');

        let i = 0;
        let contadorPorcentaje = 0;
        let barra_carga = setInterval(function () {
            //graficamos los 3 puntos
            if (i % 3 == 0) {
                $("#infoCarga").html("Subiendo archivo.");
            } else if (i % 3 == 1) {
                $("#infoCarga").html("Subiendo archivo..");
            } else {
                $("#infoCarga").html("Subiendo archivo...");
            }

            //le porcentaje sera ramdom de 1% a 3%
            let porcentaje = Math.floor(Math.random() * 2) + 1;
            contadorPorcentaje += porcentaje;
            if (parseInt(contadorPorcentaje) < 95) {
                let currentWidth = $("#porcentageCarga").css("width");
                $("#porcentageCarga").css("width", "calc(" + currentWidth + " + " + porcentaje + "%");
            }
            i++;
        }, 1500);

        $.ajax({
            data: formData,
            url: 'config_siniestros.php',
            type: 'post',
            processData: false,
            contentType: false,
            success: function (response) {
                clearInterval(barra_carga);
                $("#porcentageCarga").css("width", "0px");
                if (response.status == "OK") {
                    $("#cargando").hide();
                    $("#infoCarga").html("Fichero subido con exito");
                    setTimeout(() => {
                        $("#infoCarga").html("Comprobando la integridad del fichero");
                    }, 1000);
                    $("#sombra").hide();
                    $("#cargandoFichero").hide();
                    Swal.fire({
                        text: "Proceso realizado correctamente"
                    });
                    verPantallaSiniestro("Pendiente documentación", albaran);
                    $("#ventanaAdjuntoSiniestro").hide();
                    aSiniestro = "";
                    $('#inputAdjuntoSiniestro').val('');
                } else {
                    Swal.fire({
                        text: response.message
                    }).done(function () {
                        $("#sombra").hide();
                        $("#cargandoFichero").hide();
                    });
                }
            },
            complete: function () {
                $("#porcentageCarga").css("width", "0px");
                clearInterval(barra_carga);
            },
            dataType: "json"
        });

    }

    //IS-28
    //funcion que permite borrar un adjunto
    function borrarAdjunto(idAdjunto, albaran) {
        var data = {
            "idAdjunto": idAdjunto,
            "albaran": albaran
        };

        var parametros = {
            "cmd": "delete_adjunto",
            "data": JSON.stringify(data)
        }
        $.ajax({
            data: parametros,
            url: 'config_siniestros.php',
            type: 'post',
            success: function (response) {
                if (response[0].status == "OK") {
                    verPantallaSiniestro("Pendiente documentación", albaran);
                } else {
                    Swal.fire({
                        text: response[0].message
                    });
                }
            },
            dataType: "JSON"
        });
    }

    //IS-28
    //funcion que pasa al siguinte estado el siniestro.
    function finalizarProceso(albaran) {
        var data = {
            "albaran": albaran,
            "estado": "Pendiente revisión"
        };

        var parametros = {
            "cmd": "set_estado",
            "data": JSON.stringify(data)
        }

        $.ajax({
            data: parametros,
            url: 'config_siniestros.php',
            type: 'post',
            success: function (response) {
                if (response[0].status == "OK") {
                    verPantallaSiniestro("Pendiente revisión", albaran);
                } else {
                    Swal.fire({
                        text: response[0].message
                    });
                }
            },
            dataType: "JSON"
        });
    }


    function adjuntaDocumentoFirmado() {
        $("#cargando").show();
        $("#sombra").show();
        $("#cargandoFichero").show();
        setTimeout(function () {
            adjuntaDocumentoFirmadoAux();
        }, 1000);

    }

    //IS-30
    //funcion que adjunta el documento firmado por parte del cliente.
    function adjuntaDocumentoFirmadoAux() {
        //Cogemos el archivo seleccionado 
        try {
            var fileInput = document.getElementById('inputAdjuntoSiniestro');
            var file = fileInput.files[0];
            if (!file) {
                alert('Debe seleccionar un fichero');
                $("#cargandoFichero").hide();
                $("#cargando").hide();
                return;
            }
        } catch (error) {
            console.warn("Error al cargar el fichero");
            alert('Debe seleccionar un fichero');
            $("#cargando").hide();
            $("#cargandoFichero").hide();
            return;
        }
        //Creamos formData para enviar el archivo 
        var formData = new FormData();
        formData.append('file', file);

        //guardsmos la variable y blanqueamos la global.
        var albaran = aSiniestro;
        var randomName = Math.random().toString(36).substring(2);
        let formato = file.type;

        formData.append('randomName', randomName);
        formData.append('albaran', albaran);
        formData.append('formato', formato);
        formData.append('tipo', $("#selectAdjuntoSiniestro option:selected").val());
        formData.append('nombre', $("#textoFicheroAdjunto").html());
        formData.append('cmd', 'save_adjunto');

        let i = 0;
        let contadorPorcentaje = 0;
        let barra_carga = setInterval(function () {
            //graficamos los 3 puntos
            if (i % 3 == 0) {
                $("#infoCarga").html("Subiendo archivo.");
            } else if (i % 3 == 1) {
                $("#infoCarga").html("Subiendo archivo..");
            } else {
                $("#infoCarga").html("Subiendo archivo...");
            }

            //le porcentaje sera ramdom de 1% a 3%
            let porcentaje = Math.floor(Math.random() * 2) + 1;
            contadorPorcentaje += porcentaje;
            if (parseInt(contadorPorcentaje) < 95) {
                let currentWidth = $("#porcentageCarga").css("width");
                $("#porcentageCarga").css("width", "calc(" + currentWidth + " + " + porcentaje + "%");
            }
            i++;
        }, 1500);

        $.ajax({
            data: formData,
            url: 'config_siniestros.php',
            type: 'post',
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.status == "OK") {
                    $("#porcentageCarga").css("width", "0px");
                    clearInterval(barra_carga);
                    $("#cargando").hide();

                    $("#infoCarga").html("Fichero subido con exito");
                    setTimeout(() => {
                        $("#infoCarga").html("Comprobando la integridad del fichero");
                    }, 1000);
                    $("#sombra").hide();
                    $("#cargandoFichero").hide();
                    Swal.fire({
                        text: "Proceso realizado correctamente"
                    });
                    verPantallaSiniestro("Pendiente de firma", albaran);
                    $("#ventanaAdjuntoSiniestro").hide();
                    aSiniestro = "";
                    $('#inputAdjuntoSiniestro').val('');
                } else {
                    Swal.fire({
                        text: response.message
                    }).done(function () {
                        $("#sombra").hide();
                        $("#cargandoFichero").hide();
                    });
                }
            },
            complete: function () {
                $("#porcentageCarga").css("width", "0px");
                clearInterval(barra_carga);
            },
            dataType: "json"
        });
    }

    //IS-30
    //funcion que permite borrar un adjunto
    function borrarAdjuntoFirmado(idAdjunto, albaran) {
        var data = {
            "idAdjunto": idAdjunto,
            "albaran": albaran
        };

        var parametros = {
            "cmd": "delete_adjunto",
            "data": JSON.stringify(data)
        }
        $.ajax({
            data: parametros,
            url: 'config_siniestros.php',
            type: 'post',
            success: function (response) {
                if (response[0].status == "OK") {
                    verPantallaSiniestro("Pendiente de firma", albaran);
                } else {
                    Swal.fire({
                        text: response[0].message
                    });
                }
            },
            dataType: "JSON"
        });
    }

    function finalizarProcesoFirmado(albaran) {
        if (!documentoFirmado) {
            Swal.fire({
                text: "Debe adjuntar el documento firmado para poder finalizar el proceso."
            });
        } else {
            //el documento a sido adjuntado, podemos continuar.
            var data = {
                "albaran": albaran,
                "estado": "Pendiente tramitación"
            };

            var parametros = {
                "cmd": "set_estado",
                "data": JSON.stringify(data)
            }

            $.ajax({
                data: parametros,
                url: 'config_siniestros.php',
                type: 'post',
                success: function (response) {
                    if (response[0].status == "OK") {
                        verPantallaSiniestro("Pendiente tramitación", albaran);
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

            $("#rango_desde").attr("value", start.format('DD/MM/YYYY'));
            $("#rango_hasta").attr("value", end.format('DD/MM/YYYY'));
        });
    });
</script>