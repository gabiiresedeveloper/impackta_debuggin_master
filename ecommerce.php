<?php
include 'menu_izquierda.php';
include 'menu_superior.php';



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


$hoy = date("d/m/Y");
$uid = $_SESSION["uid"];
$logistica = "false";

//COMPROBAMOS SI TIENE productos en logistica
$sql = "SELECT identificadorBulto FROM logisticamateriales WHERE idCliente = ? LIMIT 1";

$sentencia = $link->prepare($sql);
$sentencia->bind_param('s', $_SESSION["idCliente"]);
$sentencia->execute();

$sentencia->bind_result($identificadorBulto);

if ($sentencia->fetch()) {
    $logistica = "true";
}

$sentencia->close();

?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
    <script src="https://cdn.datatables.net/plug-ins/1.10.15/sorting/datetime-moment.js"></script>
    <title>Impackta - Ecommerce</title>
    <style>
        /* PRFP-26 */
        /* Clase para ver los options correctamente.*/
        #selectSeleccionHorario>option {
            color: white;
            background-color: #00C0F3;
        }

        /* Clase para ver la redonda en el calendario*/
        .redonda {
            border: 1px solid #00C0F3;
            -moz-border-radius: 25px;
            -webkit-border-radius: 25px;
            border-radius: 25px;
            width: 20px;
            height: 20px;
            float: left;
        }

        /* AC-119/AC-122 */
        .selectTiendasCliente-select-box li {
            margin-top: 5px;
        }

        #albaranes_filtros>div:nth-child(1)>button>li>div {
            margin-top: -10px !important;
        }

        #tabla_pedidos_length {
            /* display: none; */
            margin-top: 10px;
        }

        #tabla_pedidos tr {
            background: #FFF;
        }

        .dataTables_filter {
            width: calc(100% - 920px);
            margin-top: -35px;
        }

        td {
            white-space: nowrap;
        }


        #tabla_pedidos_filter {
            width: calc(100% - 940px);
        }


        input[type=checkbox] {
            display: block;
        }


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

        @media screen and (max-width: 1615px) {
            #div_pedidos {
                width: 1151px;
            }
        }


        @media screen and (max-width: 1210px) {
            #div_pedidos {
                width: 754px;
            }

            #tabla_pedidos_filter {
                width: calc(100% - 273px);
                margin-top: -80px;
            }

            #div_filtros_fecha {
                margin-top: 10px;
                float: left !important;
            }
        }
    </style>

    <script src="js/BrowserPrint-3.0.216.min.js"></script>
    <!-- AC-22/AC-47 -->
    <script src="js/customSelect.js"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $(document).click(function (e) {
                if (document.getElementById('menu_individual_pedidos').style.display == "none") { } else {
                    if (e.target.id != 'boton_mostrar_menu_individual_pedido' && e.target.id != 'menu_individual_pedido_enviar' && e.target.id != 'menu_individual_pedido_etiqueta' && e.target.id != 'menu_individual_pedido_pod' && e.target.id != 'menu_individual_pedido_eliminar' && e.target.id != 'menu_individual_pedido_devolucion' && e.target.id != 'menu_individual_pedido_seguimiento' && e.target.id != 'menu_individual_pedido_shopify') {
                        $('#menu_individual_pedidos').fadeOut();
                    }
                }
            });
            //AC-22/AC-47
            cargarTiendasCliente();
            //AC-22/AC-68
            cargarDatosColumnas();
            //AC-22/AC-69
            $("#albaranes_filtros").mouseleave(function () {
                var a = setTimeout(function () {
                    $("#albaranes_filtros").fadeOut(400);
                }, 2500);
                $("#albaranes_filtros").mouseover(function () {
                    clearTimeout(a);
                });
            });
            $("#pedidos_ajustes").mouseleave(function () {
                var a = setTimeout(function () {
                    $("#pedidos_ajustes").fadeOut(400);
                }, 2500);
                $("#pedidos_ajustes").mouseover(function () {
                    clearTimeout(a);
                });
            });
        });
    </script>


    <script>
        var pedidos = new Array();
        var pedidos_seleccionados = new Array();


        var tipo_impresion = "<?php echo $_SESSION["tipoImpresion"]; ?>";
        var ecommerce = <?php echo json_encode($_SESSION["ecommerce"]); ?>;

        var id_order_apli = "";

        var id_order = "";
        var referencia = "";
        var destinatario = "";
        var direccion = "";
        var cp = "";
        var poblacion = "";
        var telefono = "";
        var movil = "";
        var email = "";
        var pais = "";
        var importe = "";
        var tipo_pago = "";
        var servicio = "";
        var id_origen = "";
        var tipo_tienda = "";
        var idTienda = "";

        var salida_logistica = new Array();

        var origenes = new Array();
        var table;

        var logistica = "<?php echo $logistica; ?>";

        var demo = "<?php echo $_SESSION['demo']; ?>";

        //PRFP-25
        //variable para guardar la agencia de destino de la direccion.
        var aDestino = "";
        //variable para guardar la agencia de destino de la direccion.
        var kmsDestino = 0;


        //IGDI-120 Modificio la funcion, para que cuando se borre un pedido salga de nuevo. 
        //Esto es debido a que cuando se borra el pedido, se queda con el estado anterior, y claro, ese estado ya no esta en el array de busqueda.
        //IACI-16 (limite fecha consultas)
        var desdeAntes;
        var hastaAntes;

        function cargar_pedidos(borrado) {

            //AC-22/AC-47
            $("#albaranes_filtros").hide();
            $('#cargando').show();


            if (ecommerce.length == 0) {
                $('#cargando').fadeOut(100);
                Swal.fire({
                    text: "Aún no tiene ninguna tienda creada, será redirigido para crear su primera tienda"
                });

                setTimeout(function () {
                    window.location.href = 'administracion.php?tipo=ecommerce';
                }, 5000);


            }


            var desde = document.getElementById("fecha_desde").value;
            var hasta = document.getElementById("fecha_hasta").value;

            //IACI-16 limite fecha consultas
            if (!compruebaIntervaloFechas(desde, hasta, false)) {
                $('#cargando').fadeOut(100);
                Swal.fire({
                    html: "Sólo es posible consultar un rango de 31 días."
                });
                $("#fecha_desde").val(desdeAntes);
                $("#fecha_hasta").val(hastaAntes);
                return false;
            }


            //AC-22/AC-69
            var horaDesde = document.getElementById("hora_desde").value;
            var horaHasta = document.getElementById("hora_hasta").value;

            //AC-22/AC-47
            var filtro_estado;
            var pendiente = $("#checkbox_pedido_pendiente").is(":checked");
            var enviado = $("#checkbox_pedido_enviado").is(":checked");
            //AC-22/AC-47
            if (pendiente && enviado) {
                filtro_estado = "todos";
            } else if (!pendiente && !enviado) {
                filtro_estado = "todos";
            } else if (pendiente && !enviado) {
                filtro_estado = "pendientes";
            } else if (!pendiente && enviado) {
                filtro_estado = "enviados";
            }

            //AC-22/AC-69
            var parametros = {
                "desde": desde,
                "hasta": hasta,
                "filtro_estado": filtro_estado,
                "hdesde": horaDesde,
                "hhasta": horaHasta,
                "debuger": debuger
            };
            //AC-22/AC-48
            $("#cargando").show();
            $.ajax({
                data: parametros,
                url: 'config_ecommerce.php?tipo=json_pedidos',
                type: 'post',
                success: function (response) {
                    //IACI-16 limite fecha consulta
                    desdeAntes = desde;
                    hastaAntes = hasta;

                    datosPrecargados = response;
                    pedidos_seleccionados = new Array();
                    pedidos = new Array();


                    for (i = 0; i < response.length; i++) {
                        var obj = {};

                        obj['albaran'] = response[i][14];
                        obj['albruta'] = response[i][15];
                        obj['fecha'] = response[i][19];
                        obj['id'] = response[i][20];
                        obj['estado'] = response[i][13];
                        obj['tipo'] = response[i][21];
                        obj['url_tienda'] = response[i][22];
                        obj['idTienda'] = response[i][23];
                        obj['idLogisticaSalida'] = response[i][25];
                        //PRFP-27
                        //Cargamos la idRecogida, por si fuera.
                        obj['idRecogida'] = response[i][27];

                        pedidos.push(obj);
                    }

                    //console.log(response);

                    var tipoTienda = $("#selectTiendasCliente  option:selected").val();
                    //solo si es diferente de "todos" hago cosas
                    if (table != undefined && table.column(':contains(Tienda)').data() != undefined) {
                        $("#selectTiendasCliente").removeAttr("disabled");
                    } else {
                        $("#selectTiendasCliente").attr("disabled", "disabled");
                    }
                    if (tipoTienda != "all" && tipoTienda != undefined) {
                        var max = datosPrecargados.length; //table.column(':contains(Tienda)').data().length;
                        var indice = 0;
                        var iteraciones = 0;
                        while (iteraciones < max) {
                            var tipo = response[indice][1].split('<img src="img/')[1];
                            tipo = tipo.split("_mini")[0];
                            if (tipo.toUpperCase() != tipoTienda.toUpperCase()) {
                                response.splice(indice, 1);
                            } else {
                                indice++;
                            }
                            iteraciones++;
                        }
                    }
                    var estadoTienda = $("#selectEstadoTienda option:selected").val();
                    //IGDI-120
                    //Viene de un borrado.
                    if ((borrado == true && pedidos.length == 1) || $("#selectEstadoTienda option").length == 2) {
                        estadoTienda = "all";
                        $("#selectEstadoTienda option[value=all]").attr("selected", "selected");
                    }
                    //solo si es diferente de "todos" hago cosas
                    if (table != undefined && table.column(':contains(Estado)').data() != undefined) {
                        $("#selectEstadoTienda").removeAttr("disabled");
                    } else {
                        $("#selectEstadoTienda").attr("disabled", "disabled");
                    }
                    if (estadoTienda != "all") {
                        var max = datosPrecargados.length; //table.column(':contains(Estado)').data().length;
                        var indice = 0;
                        var iteraciones = 0;
                        while (iteraciones < max) {
                            const element = response[indice][13];
                            var a = element.split(">")[1];
                            var b = a.split("<")[0];
                            if (b.trim().toUpperCase() != estadoTienda.toUpperCase()) {
                                response.splice(indice, 1);
                            } else {
                                indice++;
                            }
                            iteraciones++;
                        }
                    }

                    var pagoTienda = $("#selectPagoPedido option:selected").val();
                    //solo si es diferente de "todos" hago cosas
                    if (table != undefined && table.column(':contains(Pago)').data() != undefined) {
                        $("#selectPagoPedido").removeAttr("disabled");
                    } else {
                        $("#selectPagoPedido").attr("disabled", "disabled");
                    }
                    if (pagoTienda != "all") {
                        var max = datosPrecargados.length; //table.column(':contains(Pago)').data().length;
                        var indice = 0;
                        var iteraciones = 0;
                        while (iteraciones < max) {
                            if (response[indice][12].trim().toUpperCase() != pagoTienda.toUpperCase()) {
                                response.splice(indice, 1);
                            } else {
                                indice++;
                            }
                            iteraciones++;
                        }
                    }

                    var servicioTienda = $("#albaranes_servicio option:selected").val();
                    //solo si es diferente de "todos" hago cosas
                    if (table != undefined) { // && table.column(':contains(Servicio)').data() != undefined
                        $("#albaranes_servicio").removeAttr("disabled");
                    } else {
                        $("#albaranes_servicio").attr("disabled", "disabled");
                    }
                    if (servicioTienda != "0") {
                        var max = datosPrecargados.length; //table.column(':contains(Servicio)').data().length;
                        var indice = 0;
                        var iteraciones = 0;
                        while (iteraciones < max) {
                            var servicio;
                            try {
                                servicio = response[indice][26].trim().toUpperCase();
                            } catch (error) {
                                servicio = "SIN SERVICIO DISPONIBLE";
                            }

                            if (servicio != servicioTienda.toUpperCase()) {
                                response.splice(indice, 1);
                            } else {
                                indice++;
                            }
                            iteraciones++;
                        }
                    }

                    var cpTienda = $("#pedidos_cp").val();
                    //solo si es diferente de "todos" hago cosas
                    if (table != undefined && table.column(':contains(Cod. Postal)').data() != undefined) {
                        $("#pedidos_cp").removeAttr("disabled");
                    } else {
                        $("#pedidos_cp").attr("disabled", "disabled");
                    }
                    if (cpTienda != "") {
                        var max = datosPrecargados.length; //table.column(':contains(Cod. Postal)').data().length;
                        var indice = 0;
                        var iteraciones = 0;
                        while (iteraciones < max) {
                            if (response[indice][6].trim().toUpperCase() != cpTienda.toUpperCase()) {
                                response.splice(indice, 1);
                            } else {
                                indice++;
                            }
                            iteraciones++;
                        }
                    }

                    var paisTienda = $("#pedidos_pais").val();
                    //solo si es diferente de "todos" hago cosas
                    if (table != undefined && table.column(':contains(Pais)').data() != undefined) {
                        $("#pedidos_pais").removeAttr("disabled");
                    } else {
                        $("#pedidos_pais").attr("disabled", "disabled");
                    }
                    if (paisTienda != "") {
                        var max = datosPrecargados.length; //table.column(':contains(Pais)').data().length;
                        var indice = 0;
                        var iteraciones = 0;
                        while (iteraciones < max) {
                            if (response[indice][10].trim().toUpperCase() != paisTienda.toUpperCase()) {
                                response.splice(indice, 1);
                            } else {
                                indice++;
                            }
                            iteraciones++;
                        }
                    }

                    var arrayEstados = []
                    for (let index = 0; index < response.length; index++) {
                        const element = response[index][13];
                        var a = element.split(">")[1];
                        var b = a.split("<")[0];
                        arrayEstados.push(b);
                    }
                    //eliminamos los duplicados
                    arrayEstados = [...new Set(arrayEstados)];
                    //AC-119/AC-122
                    var htmlOption = "<option style='background:#1ac1f0; color:#FFF' value='all'>Todas</option>";
                    for (let index = 0; index < arrayEstados.length; index++) {
                        const element = arrayEstados[index];
                        htmlOption += "<option style='background:#1ac1f0; color:#FFF' value='" + element + "'>";
                        htmlOption += element;
                        htmlOption += "</option>";
                    }
                    $("#selectEstadoTienda").html(htmlOption);

                    //AC-119/AC-122
                    if (arrayEstados.length == 0) {
                        $("#selectEstadoTienda option:eq(0)").attr("selected", "selected");
                    } else if (arrayEstados.length == 1) {
                        $("#selectEstadoTienda option:eq(1)").attr("selected", "selected");
                    } else {
                        $("#selectEstadoTienda option:eq(0)").attr("selected", "selected");
                    }

                    //AC-22/AC-69
                    $.ajax({
                        url: 'ecommerce_ordenColumnas.php',
                        type: 'post',
                        success: function (response1) {
                            posicionColumnas = JSON.parse(response1.datos);
                            //el checkbox
                            // AC-119/AC-123 Estilo checkbox
                            var t = {
                                "title": "<input type='checkbox' onclick='marcar_todos(this.checked)' style='float:left; width:20px; height: 13px;margin-left: -20px;'/>"
                            };
                            var arrayColumnas = [];
                            arrayColumnas.push(t);
                            for (var xx = 0; xx < Object.keys(posicionColumnas.columnas).length; xx++) {
                                let element = posicionColumnas.columnas[xx];
                                if (element.visible) {
                                    t = {
                                        "title": element.nombre
                                    };
                                    arrayColumnas.push(t);
                                }
                            }
                            //el header del menu
                            t = {
                                "title": "<div class='menuTablaEcommercePedidos'></div>"
                            };
                            arrayColumnas.push(t);
                            //console.log(arrayColumnas);
                            //ahora un array para los datos
                            //array de array
                            var datosDeTabla = [];
                            var row = [];

                            for (var xy = 0; xy < response.length; xy++) {
                                row = [];
                                row.push(response[xy][0]);
                                for (var yy = 1; yy < Object.keys(posicionColumnas.columnas).length; yy++) {
                                    let element = posicionColumnas.columnas[yy];
                                    if (element.visible) {
                                        row.push(response[xy][element.orden]);
                                    }
                                }
                                row.push(response[xy][18]);
                                datosDeTabla.push(row);
                            }

                            $.fn.dataTable.moment('DD-MM-YYYY HH:mm');
                            console.log("nnn", nnn);
                            table = $('#tabla_pedidos').DataTable({
                                destroy: true,
                                colReorder: false,
                                scrollX: true,
                                paging: true,
                                scrollY: "calc(100vh - 400px)",
                                "lengthMenu": [
                                    [10, 25, 50, -1],
                                    [10, 25, 50, "Todos"]
                                ],
                                "pageLength": 50,
                                "language": {
                                    "lengthMenu": "Mostrar _MENU_ registros"
                                },
                                dom: '<"top"f>rt<"bottom"lip>',
                                data: datosDeTabla,
                                "order": [
                                    [3, "desc"]
                                ],
                                columns: arrayColumnas,
                                columnDefs: [{
                                    targets: arrayColumnas.length - 1,
                                    "orderable": false
                                },
                                {
                                    targets: 0,
                                    "orderable": false
                                },
                                {
                                    type: 'moment-DD-MM-YYYY HH:mm',
                                    targets: nnn
                                },

                                ],
                                //AC-22/AC-44
                                fixedColumns: {
                                    rightColumns: 1,
                                },
                            });
                            //AC-22/AC-44
                            $(".DTFC_Cloned").css("background-color", "white");
                            $(".DTFC_Cloned > thead > tr > th").css("padding-left", "34px");
                            //$(".no-footer.dataTable.DTFC_Cloned").css("margin-left", "-25px");
                            $(".DTFC_RightBodyLiner").css("overflow", "hidden");
                            //AC-119/AC-123 Estilo checkbox
                            $(".DTFC_LeftBodyLiner").css("overflow", "hidden");

                            $('#cargando').fadeOut(100)
                        },
                        dataType: 'json'
                    })
                },
                dataType: "json"
                //AC-22/AC-48
            }).always(function (dataOrjqXHR, textStatus, jqXHRorErrorThrown) {
                $('#cargando').fadeOut(100);
            });
        }


        function consultaServicioPorAlbaran(alb) {
            let param = {
                "albaran": alb
            };
            $.ajax({
                url: 'config_ecommerce.php?tipo=consulta_servicio',
                async: false,
                data: param,
                type: "POST",
                success: function (response) {
                    return response;
                },
                dataType: "json"
            });
        }



        function imprimir_etiqueta(id) {

            if (tipo_impresion == "termica") {
                var uid = "<?php echo $uid; ?>"
                window.open('controller/etiqueta.php?uid=' + uid + '&id_order=' + id);
            } else if (tipo_impresion == "pdf") {
                var uid = "<?php echo $uid; ?>"
                window.open('controller/etiqueta_pdf.php?uid=' + uid + '&id_order=' + id);
            } else if (tipo_impresion == "apli") {
                id_order_apli = id;

                $('#sombra').fadeIn(100);
                $('#ventana_apli').delay(100);
                $('#ventana_apli').fadeIn(300);
            } else if (tipo_impresion == "mac") {
                var uid = "<?php echo $uid; ?>";

                $.ajax({
                    url: 'controller/etiqueta_mac.php?uid=' + uid + '&id_order=' + id,
                    async: false,
                    success: function (response) {

                        writeToSelectedPrinter(response);

                    },
                    dataType: "json"
                });
            }


        }


        function imprimir_etiqueta_con_recogida(id) {
            //cogemos las variabels auxialires que nos ayudaran a saber que tipo de impresion tenemos que usar.
            var tipoImpresion = "<?php echo $_SESSION["tipoImpresion"]; ?>";

            if (tipoImpresion == "termica") {
                window.open('etiqueta_recogida_termica.php?recogida=' + id + '&procedencia=ecommerce');

            } else if (tipoImpresion == "pdf") {
                window.open('etiqueta_recogida_pdf.php?recogida=' + id + '&procedencia=ecommerce');

            } else if (tipoImpresion == "apli") {
                $('#sombra').fadeIn(100);
                $('#ventana_apli_recogida').delay(100);
                $('#ventana_apli_recogida').fadeIn(300);
                idRecogidasApli = id;
            } else if (tipo_impresion == "mac") {
                var uid = "<?php echo $uid; ?>";

                $.ajax({
                    url: 'controller/etiqueta_mac.php?uid=' + uid + '&id_order=' + id,
                    async: false,
                    success: function (response) {
                        writeToSelectedPrinter(response);
                    },
                    dataType: "json"
                });
            }
        }


        //PRFP-14
        //Impresion de etiquetas masivas (recogida)
        var idRecogidasApli;

        function imprimir_etiquetas_masivas_con_recogida(idRecogidas) {
            //cogemos las variabels auxialires que nos ayudaran a saber que tipo de impresion tenemos que usar.
            var permiso_apli = "<?php echo $_SESSION["etiqueta_apli"]; ?>";
            var tipoImpresion = "<?php echo $_SESSION["tipoImpresion"]; ?>";

            if (tipoImpresion == "termica") {
                $.ajax({
                    data: {
                        "albaranes": idRecogidas,
                        "tipo": "recogida"
                    },
                    url: 'etiquetas_ZPL.php',
                    type: 'POST',
                    success: function (response) {
                        download(response, 'text/plain', generateGuid() + '.tle')
                    }
                }).always(function (dataOrjqXHR, textStatus, jqXHRorErrorThrown) {
                    $('#cargando').fadeOut(100);
                });

            } else if (tipoImpresion == "pdf") {
                window.open("etiquetas_PDF.php?tipo=recogida&albaranes=" + JSON.stringify(idRecogidas));

            } else if (tipoImpresion == "apli") {
                $('#sombra').fadeIn(100);
                $('#ventana_apli_masivo').delay(100);
                $('#ventana_apli_masivo').fadeIn(300);
                idRecogidasApli = idRecogidas;
            }
        }


        function imprimir_etiquetas_masivas(comprobacion_impresion) {
            $('#cargando').fadeIn(100);
            if (tipo_impresion == "termica") {
                var ids = '';

                for (i = 0; i < pedidos_seleccionados.length; i++) {
                    if (i > 0) {
                        ids += ";";
                    }


                    if ((comprobacion_impresion == false) || (comprobacion_impresion == true && ecommerce[pedidos_seleccionados[i][2]][pedidos_seleccionados[i][1]].imprimir == 1)) {
                        ids += pedidos_seleccionados[i][0];
                    }
                }

                var uid = "<?php echo $uid; ?>"
                //console.log(uid);
                //console.log(ids);
                window.open('controller/etiqueta.php?uid=' + uid + '&id_order=' + ids);
            } else if (tipo_impresion == "pdf") {
                var ids = '';

                for (i = 0; i < pedidos_seleccionados.length; i++) {
                    if (i > 0) {
                        ids += ";";
                    }

                    if ((comprobacion_impresion == false) || (comprobacion_impresion == true && ecommerce[pedidos_seleccionados[i][2]][pedidos_seleccionados[i][1]].imprimir == 1)) {
                        ids += pedidos_seleccionados[i][0];
                    }
                }

                var uid = "<?php echo $uid; ?>"
                window.open('controller/etiqueta_pdf.php?uid=' + uid + '&id_order=' + ids);
            } else if (tipo_impresion == "apli") {
                id_order_apli = '';

                for (i = 0; i < pedidos_seleccionados.length; i++) {
                    if (i > 0) {
                        id_order_apli += ";";
                    }

                    if ((comprobacion_impresion == false) || (comprobacion_impresion == true && ecommerce[pedidos_seleccionados[i][2]][pedidos_seleccionados[i][1]].imprimir == 1)) {
                        id_order_apli += pedidos_seleccionados[i][0];
                    }
                }


                $('#sombra').fadeIn(100);
                $('#ventana_apli').delay(100);
                $('#ventana_apli').fadeIn(300);
            } else if (tipo_impresion == "mac") {
                var ids = '';

                for (i = 0; i < pedidos_seleccionados.length; i++) {
                    if (i > 0) {
                        ids += ";";
                    }

                    if ((comprobacion_impresion == false) || (comprobacion_impresion == true && ecommerce[pedidos_seleccionados[i][2]][pedidos_seleccionados[i][1]].imprimir == 1)) {
                        ids += pedidos_seleccionados[i][0];
                    }
                }

                var uid = "<?php echo $uid; ?>"

                $.ajax({
                    url: 'controller/etiqueta_mac.php?uid=' + uid + '&id_order=' + ids,
                    async: false,
                    success: function (response) {

                        writeToSelectedPrinter(response);

                    }
                });
            }

            $('#cargando').fadeOut(100);

        }





        function etiqueta_apli(inicio) {
            var uid = "<?php echo $uid; ?>"
            window.open('controller/etiqueta_apli.php?uid=' + uid + '&id_order=' + id_order_apli + "&inicio=" + inicio);

            $('#ventana_apli').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);
        }

        //PRFP-35
        //etiqueta apli de recogida
        function etiqueta_apli_recogida(inicio) {
            var uid = "<?php echo $uid; ?>"
            window.open('etiqueta_recogida_apli.php?albaranes=' + idRecogidasApli + '&inicio=' + inicio);

            $('#ventana_apli_recogida').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);
        }




        function borrar_envio(id, tienda) {

            if (confirm("¿Seguro que desea eliminar el envío seleccionado?")) {

                var parametros = {
                    "id": id,
                    "idTienda": tienda
                };

                $.ajax({
                    data: parametros,
                    url: 'config_ecommerce.php?tipo=borrar',
                    type: 'post',
                    success: function (response) {

                        if (response[0] == false) {
                            $('#cargando').fadeOut(100);
                            Swal.fire({
                                text: response[1]
                            });
                        } else {
                            //PRFP-35
                            //Cuando borra, quitamos el menu.
                            $("#menu_individual_pedidos").hide();
                            //IGDI-120
                            //Cuando borramos, recargamos los estados de los envios.
                            cargar_pedidos(true);
                        }

                    },
                    dataType: "json"
                });
            }
        }

        //PRFP-26
        //grabacion masiva, mostrar direcciones, si hay con check nuevo = 1, enseñar campo fecha.
        function abrir_grabar_envio_masivos() {
            $('#sombra').fadeIn(100);

            //CAPTURO LOS ORIGENES
            var parametros = {
                "uid": "<?php echo $uid; ?>"
            };

            $.ajax({
                data: parametros,
                url: 'controller/origenes.php',
                type: 'post',
                success: function (response) {
                    if (response.length > 0) {
                        var html = '';
                        origenes = response;
                        id_origen = origenes[0][0];

                        for (i = 0; i < origenes.length; i++) {
                            html += '<div id="direccion_origen_' + origenes[i][0] + '" onclick="seleccionar_direccion_origen_masivos(' + origenes[i][0] + ');" style="width:225px; background:#f0f0f1; height: 100px; cursor:pointer; margin-bottom: 20px; float:left; margin-right: 20px;';

                            if (id_origen == origenes[i][0]) {
                                html += 'border: 2px solid #1ac1f0;';
                            } else {
                                html += 'border: 2px solid #f0f0f1;';
                            }

                            html += '">';

                            html += '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17"></div>';
                            html += '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: 180px; height: 16px; overflow: hidden;">' + origenes[i][1] + '</div>';
                            html += '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 180px; height: 35px; overflow: hidden;">' + origenes[i][3] + ', ' + origenes[i][2] + '</div>';
                            html += '</div>';
                        }
                        document.getElementById('direcciones_origen_masivo').innerHTML = html;
                        $('#ventana_grabar_envio_masivo').delay(100);
                        $('#ventana_grabar_envio_masivo').fadeIn(300);
                        seleccionar_direccion_origen_masivos(id_origen);
                    } else {
                        $('#sombra').fadeOut(100);
                        Swal.fire({
                            text: 'No se han podido cargar las direcciones de origen'
                        });
                    }
                },
                dataType: "json"
            });
        }



        function abrir_grabar_envio(id, tienda) {
            id_order = id;
            $('#sombra').fadeIn(100);

            //CAPTURO LOS ORIGENES
            var parametros = {
                "uid": "<?php echo $uid; ?>"
            };

            $.ajax({
                data: parametros,
                url: 'controller/origenes.php',
                type: 'post',
                success: function (response) {
                    if (response.length > 0) {
                        var html = '';
                        origenes = response;
                        id_origen = origenes[0][0];

                        for (i = 0; i < origenes.length; i++) {
                            html += '<div id="direccion_origen_' + origenes[i][0] + '" onclick="seleccionar_direccion_origen(' + origenes[i][0] + ');" style="width:225px; background:#f0f0f1; height: 100px; cursor:pointer; margin-bottom: 20px; float:left; margin-right: 20px;';

                            if (id_origen == origenes[i][0]) {
                                html += 'border: 2px solid #1ac1f0;';
                            } else {
                                html += 'border: 2px solid #f0f0f1;';
                            }

                            html += '">';

                            html += '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17"></div>';
                            html += '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: 180px; height: 16px; overflow: hidden;">' + origenes[i][1] + '</div>';
                            html += '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 180px; height: 35px; overflow: hidden;">' + origenes[i][3] + ', ' + origenes[i][2] + '</div>';
                            html += '</div>';
                        }

                        document.getElementById('direcciones_origen').innerHTML = html;

                        //capturo los datos del envio en prestahop
                        var parametros = {
                            "id": id,
                            "idTienda": tienda
                        };

                        $.ajax({
                            data: parametros,
                            url: 'config_ecommerce.php?tipo=json_pedido',
                            type: 'post',
                            success: function (response) {

                                //console.log(response);

                                if (response.length == 0) {
                                    $('#sombra').fadeOut(100);
                                    Swal.fire({
                                        text: 'Error capturando datos pedido'
                                    });
                                } else {
                                    referencia = response[0];
                                    destinatario = response[1];
                                    direccion = response[2];
                                    cp = response[3];
                                    poblacion = response[4];
                                    telefono = response[5];
                                    movil = response[6];
                                    email = response[7];
                                    pais = response[8];
                                    importe = response[9];
                                    tipo_pago = response[10];
                                    servicio = response[11];
                                    tipo_tienda = response[17];
                                    idTienda = response[18];

                                    var contrareembolso = response[26];

                                    //PRFP-25
                                    //asignamos valor a la variable de la agencia
                                    aDestino = response[31];
                                    //asignamos valor a la variable de los kms
                                    kmsDestino = response[32];

                                    document.getElementById('nuevo_envio_reembolso').checked = false;
                                    document.getElementById('nuevo_envio_observaciones').value = response[27];

                                    if (pais.toUpperCase() == "ES" && tipo_tienda != 'amazon' && tipo_tienda != 'aliexpress') {
                                        document.getElementById('div_retorno').style.display = 'block';
                                        document.getElementById('div_reembolso').style.display = 'block';

                                        if (contrareembolso == true) {
                                            document.getElementById('nuevo_envio_reembolso').checked = true;
                                        }

                                    } else {
                                        document.getElementById('div_retorno').style.display = 'none';
                                        document.getElementById('div_reembolso').style.display = 'none';
                                    }



                                    document.getElementById('nuevo_envio_reembolso_importe').value = importe;

                                    document.getElementById('nuevo_envio_retorno').checked = false;
                                    document.getElementById('nuevo_envio_forma_pago').innerHTML = tipo_pago;

                                    if (response[12] == '' || response[12] == undefined) {
                                        document.getElementById("nuevo_envio_peso").value = '1';
                                    } else {
                                        document.getElementById("nuevo_envio_peso").value = response[12];
                                    }

                                    if (response[13] == '' || response[13] == undefined) {
                                        document.getElementById("nuevo_envio_bultos").value = '1';
                                    } else {
                                        document.getElementById("nuevo_envio_bultos").value = response[13];
                                    }

                                    if (response[14] == 0) {
                                        document.getElementById("followup_email").checked = false;
                                    } else {
                                        document.getElementById("followup_email").checked = true;
                                    }


                                    if (response[15] == 0) {
                                        document.getElementById("followup_sms").checked = false;
                                    } else {
                                        document.getElementById("followup_sms").checked = true;
                                    }

                                    // if(servicio == '48C'){
                                    //     document.getElementById('div_retorno').style.display = 'none';
                                    //     $("#nuevo_envio_retorno").attr("disabled", "disabled");
                                    //     $("#nuevo_envio_retorno").prop("disabled", "disabled");
                                    // }

                                    $('#ventana_grabar_envio').delay(100);
                                    $('#ventana_grabar_envio').fadeIn(300);
                                }
                                //PRFP-25
                                //Llamamos a la funcion, para ver si la direccion tiene o no el parametro "generar_recogida"
                                seleccionar_direccion_origen(id_origen);
                            },
                            dataType: "json"
                        });
                    } else {
                        $('#sombra').fadeOut(100);
                        Swal.fire({
                            text: 'No se han podido cargar las direcciones de origen'
                        });
                    }
                },
                dataType: "json"
            });
        }






        function grabar_envio() {

            //AC-22/AC-71
            var departamentoObligatorio = <?php echo $_SESSION['departamentoObligatorio']; ?>;
            var grabarSabado = "<?php echo $_SESSION['grabarSabado']; ?>";
            var grabarDomingo = "<?php echo $_SESSION['grabarDomingo']; ?>";
            var retorno = document.getElementById('nuevo_envio_retorno').checked;
            var reembolso = document.getElementById('nuevo_envio_reembolso').checked;
            var importe_reembolso = document.getElementById('nuevo_envio_reembolso_importe').value;
            var peso = document.getElementById('nuevo_envio_peso').value;
            var bultos = document.getElementById('nuevo_envio_bultos').value;
            var observaciones = document.getElementById('nuevo_envio_observaciones').value;
            var followup_email = document.getElementById("followup_email").checked;
            var followup_sms = document.getElementById("followup_sms").checked;

            if (reembolso == false) {
                importe_reembolso = 0;
            }

            //AC-22/AC-71
            var diaActual = "<?php echo date("d"); ?>";
            var mesActual = "<?php echo date("m"); ?>";
            var anoActual = "<?php echo date("Y"); ?>";
            var fecha = $("#nuevo_envio_formulario_fecha").val();
            var diaSeleccionado = fecha.substr(0, 2);
            var mesSeleccionado = fecha.substr(3, 2);
            var anoSeleccionado = fecha.substr(6, 4);
            if ((anoSeleccionado < anoActual) || (anoSeleccionado == anoActual && mesSeleccionado < mesActual) || (anoSeleccionado == anoActual && mesSeleccionado == mesActual && diaSeleccionado < diaActual)) {
                var error = "No puede grabar envíos con fechas anteriores a la actual.\n";
                Swal.fire({
                    text: error
                });
                return false;
            }
            if (departamentoObligatorio == 1 && $("#nuevo_envio_formulario_departamento_nombre").val() == "") {
                var error = "Debe indicar un departamento obligatoriamente.\n";
                Swal.fire({
                    text: error
                });
                return false;
            }
            var diaSemana = new Date(anoSeleccionado + '/' + mesSeleccionado + '/' + diaSeleccionado);
            diaSemana = diaSemana.getUTCDay();
            diaSemana = diaSemana + 1;
            if (diaSemana == 6 && grabarSabado == "N") {
                var error = "No puede grabar envíos con salida en Sábado.\n";
                Swal.fire({
                    text: error
                });
                return false;
            }
            if (diaSemana == 7 && grabarDomingo == "N") {
                var error = "No puede grabar envíos con salida en Domingo.\n";
                Swal.fire({
                    text: error
                });
                return false;
            }

            //PRFP-25
            //comprobamos si se trata de una reco o de un envio.
            if (parseInt(genera_recogida) == 1) {
                //PRFP-25
                //hacemos split por que viene fecha hora.
                fecha = $("#nuevo_envio_formulario_fecha").val().split(" ")[0];

                //conversiones para la grabacion de la recogida
                if (pais.toUpperCase() == "ES") {
                    pais = "ESPAÑA";
                } else if (pais.toUpperCase() == "PT") {
                    pais = "PORTUGAL";
                }

                //para quitar caracteres extraños que vienen en el telefono (caracteres no visibles)
                var re = /[\0-\x1F\x7F-\x9F\xAD\u0378\u0379\u037F-\u0383\u038B\u038D\u03A2\u0528-\u0530\u0557\u0558\u0560\u0588\u058B-\u058E\u0590\u05C8-\u05CF\u05EB-\u05EF\u05F5-\u0605\u061C\u061D\u06DD\u070E\u070F\u074B\u074C\u07B2-\u07BF\u07FB-\u07FF\u082E\u082F\u083F\u085C\u085D\u085F-\u089F\u08A1\u08AD-\u08E3\u08FF\u0978\u0980\u0984\u098D\u098E\u0991\u0992\u09A9\u09B1\u09B3-\u09B5\u09BA\u09BB\u09C5\u09C6\u09C9\u09CA\u09CF-\u09D6\u09D8-\u09DB\u09DE\u09E4\u09E5\u09FC-\u0A00\u0A04\u0A0B-\u0A0E\u0A11\u0A12\u0A29\u0A31\u0A34\u0A37\u0A3A\u0A3B\u0A3D\u0A43-\u0A46\u0A49\u0A4A\u0A4E-\u0A50\u0A52-\u0A58\u0A5D\u0A5F-\u0A65\u0A76-\u0A80\u0A84\u0A8E\u0A92\u0AA9\u0AB1\u0AB4\u0ABA\u0ABB\u0AC6\u0ACA\u0ACE\u0ACF\u0AD1-\u0ADF\u0AE4\u0AE5\u0AF2-\u0B00\u0B04\u0B0D\u0B0E\u0B11\u0B12\u0B29\u0B31\u0B34\u0B3A\u0B3B\u0B45\u0B46\u0B49\u0B4A\u0B4E-\u0B55\u0B58-\u0B5B\u0B5E\u0B64\u0B65\u0B78-\u0B81\u0B84\u0B8B-\u0B8D\u0B91\u0B96-\u0B98\u0B9B\u0B9D\u0BA0-\u0BA2\u0BA5-\u0BA7\u0BAB-\u0BAD\u0BBA-\u0BBD\u0BC3-\u0BC5\u0BC9\u0BCE\u0BCF\u0BD1-\u0BD6\u0BD8-\u0BE5\u0BFB-\u0C00\u0C04\u0C0D\u0C11\u0C29\u0C34\u0C3A-\u0C3C\u0C45\u0C49\u0C4E-\u0C54\u0C57\u0C5A-\u0C5F\u0C64\u0C65\u0C70-\u0C77\u0C80\u0C81\u0C84\u0C8D\u0C91\u0CA9\u0CB4\u0CBA\u0CBB\u0CC5\u0CC9\u0CCE-\u0CD4\u0CD7-\u0CDD\u0CDF\u0CE4\u0CE5\u0CF0\u0CF3-\u0D01\u0D04\u0D0D\u0D11\u0D3B\u0D3C\u0D45\u0D49\u0D4F-\u0D56\u0D58-\u0D5F\u0D64\u0D65\u0D76-\u0D78\u0D80\u0D81\u0D84\u0D97-\u0D99\u0DB2\u0DBC\u0DBE\u0DBF\u0DC7-\u0DC9\u0DCB-\u0DCE\u0DD5\u0DD7\u0DE0-\u0DF1\u0DF5-\u0E00\u0E3B-\u0E3E\u0E5C-\u0E80\u0E83\u0E85\u0E86\u0E89\u0E8B\u0E8C\u0E8E-\u0E93\u0E98\u0EA0\u0EA4\u0EA6\u0EA8\u0EA9\u0EAC\u0EBA\u0EBE\u0EBF\u0EC5\u0EC7\u0ECE\u0ECF\u0EDA\u0EDB\u0EE0-\u0EFF\u0F48\u0F6D-\u0F70\u0F98\u0FBD\u0FCD\u0FDB-\u0FFF\u10C6\u10C8-\u10CC\u10CE\u10CF\u1249\u124E\u124F\u1257\u1259\u125E\u125F\u1289\u128E\u128F\u12B1\u12B6\u12B7\u12BF\u12C1\u12C6\u12C7\u12D7\u1311\u1316\u1317\u135B\u135C\u137D-\u137F\u139A-\u139F\u13F5-\u13FF\u169D-\u169F\u16F1-\u16FF\u170D\u1715-\u171F\u1737-\u173F\u1754-\u175F\u176D\u1771\u1774-\u177F\u17DE\u17DF\u17EA-\u17EF\u17FA-\u17FF\u180F\u181A-\u181F\u1878-\u187F\u18AB-\u18AF\u18F6-\u18FF\u191D-\u191F\u192C-\u192F\u193C-\u193F\u1941-\u1943\u196E\u196F\u1975-\u197F\u19AC-\u19AF\u19CA-\u19CF\u19DB-\u19DD\u1A1C\u1A1D\u1A5F\u1A7D\u1A7E\u1A8A-\u1A8F\u1A9A-\u1A9F\u1AAE-\u1AFF\u1B4C-\u1B4F\u1B7D-\u1B7F\u1BF4-\u1BFB\u1C38-\u1C3A\u1C4A-\u1C4C\u1C80-\u1CBF\u1CC8-\u1CCF\u1CF7-\u1CFF\u1DE7-\u1DFB\u1F16\u1F17\u1F1E\u1F1F\u1F46\u1F47\u1F4E\u1F4F\u1F58\u1F5A\u1F5C\u1F5E\u1F7E\u1F7F\u1FB5\u1FC5\u1FD4\u1FD5\u1FDC\u1FF0\u1FF1\u1FF5\u1FFF\u200B-\u200F\u202A-\u202E\u2060-\u206F\u2072\u2073\u208F\u209D-\u209F\u20BB-\u20CF\u20F1-\u20FF\u218A-\u218F\u23F4-\u23FF\u2427-\u243F\u244B-\u245F\u2700\u2B4D-\u2B4F\u2B5A-\u2BFF\u2C2F\u2C5F\u2CF4-\u2CF8\u2D26\u2D28-\u2D2C\u2D2E\u2D2F\u2D68-\u2D6E\u2D71-\u2D7E\u2D97-\u2D9F\u2DA7\u2DAF\u2DB7\u2DBF\u2DC7\u2DCF\u2DD7\u2DDF\u2E3C-\u2E7F\u2E9A\u2EF4-\u2EFF\u2FD6-\u2FEF\u2FFC-\u2FFF\u3040\u3097\u3098\u3100-\u3104\u312E-\u3130\u318F\u31BB-\u31BF\u31E4-\u31EF\u321F\u32FF\u4DB6-\u4DBF\u9FCD-\u9FFF\uA48D-\uA48F\uA4C7-\uA4CF\uA62C-\uA63F\uA698-\uA69E\uA6F8-\uA6FF\uA78F\uA794-\uA79F\uA7AB-\uA7F7\uA82C-\uA82F\uA83A-\uA83F\uA878-\uA87F\uA8C5-\uA8CD\uA8DA-\uA8DF\uA8FC-\uA8FF\uA954-\uA95E\uA97D-\uA97F\uA9CE\uA9DA-\uA9DD\uA9E0-\uA9FF\uAA37-\uAA3F\uAA4E\uAA4F\uAA5A\uAA5B\uAA7C-\uAA7F\uAAC3-\uAADA\uAAF7-\uAB00\uAB07\uAB08\uAB0F\uAB10\uAB17-\uAB1F\uAB27\uAB2F-\uABBF\uABEE\uABEF\uABFA-\uABFF\uD7A4-\uD7AF\uD7C7-\uD7CA\uD7FC-\uF8FF\uFA6E\uFA6F\uFADA-\uFAFF\uFB07-\uFB12\uFB18-\uFB1C\uFB37\uFB3D\uFB3F\uFB42\uFB45\uFBC2-\uFBD2\uFD40-\uFD4F\uFD90\uFD91\uFDC8-\uFDEF\uFDFE\uFDFF\uFE1A-\uFE1F\uFE27-\uFE2F\uFE53\uFE67\uFE6C-\uFE6F\uFE75\uFEFD-\uFF00\uFFBF-\uFFC1\uFFC8\uFFC9\uFFD0\uFFD1\uFFD8\uFFD9\uFFDD-\uFFDF\uFFE7\uFFEF-\uFFFB\uFFFE\uFFFF]/g;

                //Primero se intenta grabar en GLS
                //despues se graba en Impackta
                var params = {
                    "remitente": datosDireccionOrigenSeleccionada.nombre,
                    "cpOrigen": datosDireccionOrigenSeleccionada.cp,
                    "poblacionOrigen": datosDireccionOrigenSeleccionada.poblacion,
                    "direccionOrigen": datosDireccionOrigenSeleccionada.direccion,
                    "telefonoOrigen": datosDireccionOrigenSeleccionada.telefono.replace(re, ""),
                    "emailOrigen": datosDireccionOrigenSeleccionada.email,
                    "personaContacto": datosDireccionOrigenSeleccionada.nombre,
                    "observacionesRecogida": "",

                    "destinatario": destinatario,
                    "cpDestino": cp,
                    "poblacionDestino": poblacion,
                    "direccionDestino": direccion,
                    "telefonoDestino": telefono.replace(re, ""),
                    "movilDestino": telefono,
                    "emailDestino": email,
                    "observacionesEnvio": observaciones,

                    "servicio": servicio,
                    "departamento": nuevoEnvioDepartamento,
                    "referencia": referencia,
                    "reembolso": importe_reembolso,
                    "retorno": retorno,
                    "sabado": false,
                    "albaran_cliente": false,
                    "aviso_sms": false,
                    "email_destino": false,
                    "email_origen": false,
                    "vehiculo": 3,
                    "bultos": bultos,
                    "peso": peso,

                    "desde11": desdeRecogidaEcommerce.split(":")[0],
                    "desde12": desdeRecogidaEcommerce.split(":")[1],
                    "hasta11": hastaRecogidaEcommerce.split(":")[0],
                    "hasta12": hastaRecogidaEcommerce.split(":")[1],
                    "desde21": "",
                    "desde22": "",
                    "hasta21": "",
                    "hasta22": "",
                    "dia": fecha.split("/")[0],
                    "mes": fecha.split("/")[1],
                    "ano": fecha.split("/")[2],

                    "aOrigen": datosDireccionOrigenSeleccionada.agenciaOrigen,
                    "kmsOrigen": tieneKMS,
                    "aDestino": aDestino,
                    "kmsDestino": kmsDestino,
                    "ruta": "6",
                    "paisOrigen": pais,
                    "paisDestino": datosDireccionOrigenSeleccionada.pais,

                    "etiquetas": JSON.stringify(nuevoEnvioEtiquetas),
                    "kmsrecogida": avisoCargoKmRecogidaEcommerce
                };

                var date;
                $.ajax({
                    'async': false,
                    'type': "POST",
                    'global': false,
                    'dataType': 'html',
                    'url': "config_ecommerce.php?tipo=getHora",
                    'success': function (data) {
                        date = new Date(data);
                    }
                });

                let day = date.getDate();
                let month = parseInt(date.getMonth()) + 1;
                let year = date.getFullYear();
                var hour = parseInt(date.getHours()); //0-23
                var minutes = parseInt(date.getMinutes()); //0-59

                if (((hour > 12) || (hour == 12 && minutes > 30)) && esParaHoy(day, month - 1, year)) {
                    params["AdeudoFueraZona"] = 1;
                }

                $.ajax({
                    data: params,
                    url: 'nueva_recogida.php',
                    type: 'post',
                    dataType: 'json',
                    success: function (response) {
                        //console.log("recogida guardada", response);
                        var idRecogida = response[0];
                        //PRFP-25
                        //llamamos al metodo de actulizacion la informacion del ecommerce
                        var datos = {
                            "tipo_tienda": tipo_tienda,
                            "id_order": id_order,
                            "id_tienda": idTienda
                        }
                        $.ajax({
                            data: datos,
                            url: 'config_ecommerce.php?tipo=actualizar_tracking_en_ecommerce',
                            type: 'post',
                            success: function (response) {
                                //console.log("informacion actualizada");
                                //guardamos datos en la tabla de ecommerce.
                                var data = {
                                    "idRecogida": idRecogida,
                                    "idEcommerce": id_order,
                                    "idTienda": idTienda,
                                    "etiquetas": JSON.stringify(nuevoEnvioEtiquetas),
                                }

                                if (ecommerce[tipo_tienda][idTienda].imprimir == 1) {
                                    imprimir_etiqueta(id_order);
                                }

                                $.ajax({
                                    data: data,
                                    url: 'controller/grabar_recogida.php',
                                    type: 'post',
                                    success: function (response) {
                                        //console.log("registro insertado recogidas ecommerce.");
                                        $("#ventana_grabar_envio").hide();
                                        desdeRecogidaEcommerce = "";
                                        hastaRecogidaEcommerce = "";
                                        cargar_pedidos(true);
                                        $("#sombra").hide();
                                        nuevoEnvioEtiquetas = [];
                                        $("#nueva_direccion_etiquetas_listado3").html("");
                                    }
                                });
                            }
                        });
                    }
                });
            } else {

                $('#cargando').fadeIn(100);
                var params = {
                    "servicio": servicio,
                    "fecha": $("#nuevo_envio_formulario_fecha").val(),
                    "idOrigen": id_origen
                };
                $.ajax({
                    data: params,
                    url: 'comprobar_llamada.php',
                    type: 'post',
                    success: function (response) {
                        //console.log(response);
                        if (response[0] == true) {
                            grabar_envio_paso_2(response[1]);
                        } else {
                            var html = "";
                            var horarios = response[1];
                            if (horarios.length > 0) {
                                html = '<select class="select" name="nueva_llamada_horario"  id="nueva_llamada_horario" style="float:left; width:399px;">';
                                for (i = 0; i < horarios.length; i++) {
                                    html = html + '<option style="background:#1ac1f0; color:#FFF;" value="' + horarios[i][0] + ' ' + horarios[i][1] + '">' + horarios[i][0] + ' - ' + horarios[i][1] + '</option>';
                                }
                                html = html + '</select>';
                                document.getElementById('nueva_llamada_horarios').innerHTML = html;
                                //$('#cargando').fadeOut(100);
                                //$('#sombra').fadeIn(100);
                                $('#ventana_grabar_envio').css("z-index", "1");
                                $('#ventana_nueva_llamada').delay(100);
                                $('#ventana_nueva_llamada').fadeIn(300);
                                $('#ventana_nueva_llamada').css("z-index", "9999");
                                setTimeout(function () {
                                    document.getElementById('botonConfirmarHorario').focus();
                                }, 300);
                            }
                        }
                    },
                    dataType: 'json'
                })
            }
        }

        //AC-22/AC-71
        function grabar_envio_paso_2(idLlamada) {
            var retorno = document.getElementById('nuevo_envio_retorno').checked;
            var reembolso = document.getElementById('nuevo_envio_reembolso').checked;
            var importe_reembolso = document.getElementById('nuevo_envio_reembolso_importe').value;
            var peso = document.getElementById('nuevo_envio_peso').value;
            var bultos = document.getElementById('nuevo_envio_bultos').value;
            var observaciones = document.getElementById('nuevo_envio_observaciones').value;
            var followup_email = document.getElementById("followup_email").checked;
            var followup_sms = document.getElementById("followup_sms").checked;

            if (reembolso == false) {
                importe_reembolso = 0;
            }
            var parametros = {
                "uid": "<?php echo $uid; ?>",
                "id_order": id_order,
                "referencia": referencia,
                "destinatario": destinatario,
                "direccion": direccion,
                "cp": cp,
                "poblacion": poblacion,
                "telefono": telefono,
                "movil": movil,
                "email": email,
                "pais": pais,
                "retorno": retorno,
                "reembolso": importe_reembolso,
                "peso": peso,
                "bultos": bultos,
                "servicio": servicio,
                "observaciones": observaciones,
                "id_origen": id_origen,
                "followup_email": followup_email,
                "followup_sms": followup_sms,
                "idTienda": idTienda,
                //AC-22/AC-68
                "fechaEnvio": $("#nuevo_envio_formulario_fecha").val(),
                "departamentoEnvio": nuevoEnvioDepartamento,
                "tagsEnvio": nuevoEnvioEtiquetas,
                //AC-22/AC-71
                "idLlamada": idLlamada
            };

            $.ajax({
                data: parametros,
                url: 'controller/grabar_envio.php',
                type: 'post',
                success: function (response) {
                    $('#cargando').fadeOut(100);
                    //console.log(response);
                    $("#ventana_nueva_llamada").hide();

                    if (response[0] == false) {
                        $("#cargando").hide();
                        Swal.fire({
                            html: response[1]
                        });
                    } else {
                        //ACTUALIZO EL ESTADO Y EL NUMERO DE ALBARAN                            
                        var serviciocompleto = response[2];
                        var parametros = {
                            "id": id_order,
                            "serviciocompleto": serviciocompleto,
                            "idTienda": idTienda
                        };

                        $.ajax({
                            data: parametros,
                            url: 'config_ecommerce.php?tipo=actualizar_tracking',
                            type: 'post',
                            success: function (response) {
                                if (response == '*done*') {
                                    console.log('Actualización tracking realizada correctamente');
                                } else {
                                    let url = response;
                                    console.log(url);
                                    const img = new Image();
                                    img.src = url;

                                }

                                $('#cargando').show();
                                $('#ventana_grabar_envio').fadeOut(300);
                                $('#sombra').delay(300);
                                $('#sombra').fadeOut(100);


                                if (ecommerce[tipo_tienda][idTienda].imprimir == 1) {
                                    imprimir_etiqueta(id_order);
                                }
                                cargar_pedidos(true);
                            }
                        });
                        $('#ventana_grabar_envio').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);
                    }

                },
                dataType: "json"
            });
        }

        //AC-22/AC-71
        function grabar_envio_paso_3() {
            var retorno = document.getElementById('nuevo_envio_retorno').checked;
            var reembolso = document.getElementById('nuevo_envio_reembolso').checked;
            var importe_reembolso = document.getElementById('nuevo_envio_reembolso_importe').value;
            var peso = document.getElementById('nuevo_envio_peso').value;
            var bultos = document.getElementById('nuevo_envio_bultos').value;
            var observaciones = document.getElementById('nuevo_envio_observaciones').value;
            var followup_email = document.getElementById("followup_email").checked;
            var followup_sms = document.getElementById("followup_sms").checked;

            if (reembolso == false) {
                importe_reembolso = 0;
            }
            var parametros = {
                "uid": "<?php echo $uid; ?>",
                "id_order": id_order,
                "referencia": referencia,
                "destinatario": destinatario,
                "direccion": direccion,
                "cp": cp,
                "poblacion": poblacion,
                "telefono": telefono,
                "movil": movil,
                "email": email,
                "pais": pais,
                "retorno": retorno,
                "reembolso": importe_reembolso,
                "peso": peso,
                "bultos": bultos,
                "servicio": servicio,
                "observaciones": observaciones,
                "id_origen": id_origen,
                "followup_email": followup_email,
                "followup_sms": followup_sms,
                "idTienda": idTienda,
                //AC-22/AC-68
                "fechaEnvio": $("#nuevo_envio_formulario_fecha").val(),
                "departamentoEnvio": nuevoEnvioDepartamento,
                "tagsEnvio": nuevoEnvioEtiquetas,
                //AC-22/AC-71
                "horario": $("#nueva_llamada_horario option:selected").val()
            };

            $.ajax({
                data: parametros,
                url: 'controller/grabar_envio.php',
                type: 'post',
                success: function (response) {

                    //console.log(response);
                    $("#ventana_nueva_llamada").hide();

                    if (response[0] == false) {
                        $('#cargando').fadeOut(100);
                        Swal.fire({
                            html: response[1]
                        });
                    } else {
                        //ACTUALIZO EL ESTADO Y EL NUMERO DE ALBARAN                            
                        var serviciocompleto = response[2];

                        var parametros = {
                            "id": id_order,
                            "serviciocompleto": serviciocompleto,
                            "idTienda": idTienda
                        };

                        $.ajax({
                            data: parametros,
                            url: 'config_ecommerce.php?tipo=actualizar_tracking',
                            type: 'post',
                            success: function (response) {

                                $('#ventana_grabar_envio').fadeOut(300);
                                $('#sombra').delay(300);
                                $('#sombra').fadeOut(100);


                                if (ecommerce[tipo_tienda][idTienda].imprimir == 1) {
                                    imprimir_etiqueta(id_order);
                                }

                                nuevoEnvioEtiquetas = [];
                                cargar_pedidos(true);
                            }
                        });


                        $('#ventana_grabar_envio').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);

                    }

                },
                dataType: "json"
            });
        }


        //PRFP-25
        //funcion que salta al hacer click en la direccion de origen (masivo)
        function seleccionar_direccion_origen_masivos(id) {
            id_origen = id;
            var html = '';
            //PRFP-25
            //variable para almacenar el estado genera_recogida de la direccion seleccionada.
            genera_recogida = 0;

            for (i = 0; i < origenes.length; i++) {
                html += '<div id="direccion_origen_' + origenes[i][0] + '" onclick="seleccionar_direccion_origen_masivos(' + origenes[i][0] + ');" style="width:225px; background:#f0f0f1; height: 100px; cursor:pointer; margin-bottom: 20px; float:left; margin-right: 20px;';

                if (id_origen == origenes[i][0]) {
                    html += 'border: 2px solid #1ac1f0;';
                    //PRFP-25
                    //Si marca el borde de azul, es que es la direccion seleccionada, cojo el valor que necesito.
                    genera_recogida = origenes[i][5];
                    tieneKMS = origenes[i][6];

                    //guardamos los datos de la direccion seleccionada, para luego poder acceder a ellos mas facilmente.
                    datosDireccionOrigenSeleccionada.nombre = origenes[i][1];
                    datosDireccionOrigenSeleccionada.cp = origenes[i][7];
                    datosDireccionOrigenSeleccionada.poblacion = origenes[i][2];
                    datosDireccionOrigenSeleccionada.direccion = origenes[i][3];
                    datosDireccionOrigenSeleccionada.telefono = origenes[i][8];
                    datosDireccionOrigenSeleccionada.email = origenes[i][9];
                    datosDireccionOrigenSeleccionada.pais = origenes[i][10];
                    datosDireccionOrigenSeleccionada.agenciaOrigen = origenes[i][11];

                } else {
                    html += 'border: 2px solid #f0f0f1;';
                }

                html += '">';

                html += '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17"></div>';
                html += '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: 180px; height: 16px; overflow: hidden;">' + origenes[i][1] + '</div>';
                html += '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 180px; height: 35px; overflow: hidden;">' + origenes[i][3] + ', ' + origenes[i][2] + '</div>';
                html += '</div>';
            }



            document.getElementById('direcciones_origen_masivo').innerHTML = html;

            //PRFP-26
            //ocultamos posibles mensajes.
            $("#div_avisos_ecommerce_recogida_formulario_masivo").hide();
            $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();

            //PRFP-25
            //Tenemos que capar cosas si el [5] del array es 1.
            if (parseInt(genera_recogida) == 1) {
                muestraOpciones_masivo();
            } else {
                quitaOpciones_masivo();
            }


            var date;
            $.ajax({
                'async': false,
                'type': "POST",
                'global': false,
                'dataType': 'html',
                'url': "config_ecommerce.php?tipo=getHora",
                'success': function (data) {
                    date = new Date(data);
                }
            });

            let day = date.getDate();
            let month = parseInt(date.getMonth()) + 1;
            let year = date.getFullYear();
            var hour = parseInt(date.getHours()); //0-23
            var minutes = parseInt(date.getMinutes()); //0-59
            //miramos si la fecha es sabado o domingo, para moverla al lunes.
            var fechaEnvioRecogia = new Date(year + "-" + month + "-" + day);
            //variable que nos dira si se trata de un dia que es fin de semana.
            var esFinde = false;
            //varibale para ver si sera para hoy o no. por defecto sera para hoy.
            var paraHoy = esParaHoy(day, month - 1, year);

            if (parseInt(fechaEnvioRecogia.getDay()) == 0 || parseInt(fechaEnvioRecogia.getDay()) == 6) {
                esFinde = true;
            }

            //es finde, sumanos dias, para que llegue a lunes, y cambiamos el day, el mes y el año, si hiciera falta.
            if (esFinde) {
                var sumaDias = 0;

                if (parseInt(fechaEnvioRecogia.getDay()) == 0) {
                    sumaDias = 1;
                } else if (parseInt(fechaEnvioRecogia.getDay()) == 6) {
                    sumaDias = 2;
                }

                //sumamos los dias necesarios.
                fechaEnvioRecogia.addDays(sumaDias);
                year = fechaEnvioRecogia.getFullYear();
                month = parsetInt(fechaEnvioRecogia.getMonth()) + 1;
                day = fechaEnvioRecogia.getDate();
                paraHoy = false;
            }

            const weekday = ["domingo", "lunes", "martes", "miercoles", "jueves", "viernes", "sabado"];

            //consultamos si el cliente tiene alguna llamada fija.
            var parametros = {
                "idDireccionHabitual": id,
                "dia": weekday[fechaEnvioRecogia.getDay()]
            }
            $.ajax({
                data: parametros,
                url: 'config_ecommerce.php?tipo=consulta_rec_fija',
                type: 'post',
                dataType: 'json',
                success: function (responseHorarios) {
                    //debugger;
                    if (responseHorarios.length == 0) {
                        //no hay llamada fija, no hacemos nada.
                        //dejaremos que le ponga la fecha el cliente.
                        //blanqueamos el campo
                        if (parseInt(genera_recogida) == 1) {
                            $("#nuevo_envio_formulario_fecha_masivo").val("");
                        } else {
                            $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                        }
                    } else {
                        //hay llamada, comprobamos horas, si coincide con las disponibles y no ha pasado la hora, las pinto.
                        //cogemos la hora actual
                        var today;
                        $.ajax({
                            'async': false,
                            'type': "POST",
                            'global': false,
                            'dataType': 'html',
                            'url': "config_ecommerce.php?tipo=getHora",
                            'success': function (data) {
                                today = new Date(data);
                            }
                        });

                        var hora = parseInt(today.getHours());
                        var horaBD = parseInt(responseHorarios.horaDesde.split(":")[0]);
                        var horaBD2 = parseInt(responseHorarios.horaLimite.split(":")[0]);
                        if (paraHoy) {
                            if (tieneKMS > 0) {
                                //horarios limitados
                                var entra = false;
                                if (hora < horaBD) {
                                    if (horaBD == 9 && horaBD2 == 13) {
                                        if (month.toString().length == 1) {
                                            month = "0" + month;
                                        }
                                        if (day.toString().length == 1) {
                                            day = "0" + day;
                                        }
                                        $("#nuevo_envio_formulario_fecha_masivo").val(day + "/" + month + "/" + year + " 9:00 a 13:00");
                                        entra = true;
                                    } else if (horaBD == 14 && horaBD2 == 18) {
                                        if (month.toString().length == 1) {
                                            month = "0" + month;
                                        }
                                        if (day.toString().length == 1) {
                                            day = "0" + day;
                                        }
                                        $("#nuevo_envio_formulario_fecha_masivo").val(day + "/" + month + "/" + year + " 14:00 a 18:00");
                                        entra = true;
                                    }

                                    if (entra) {
                                        desdeRecogidaEcommerce = responseHorarios.horaDesde;
                                        hastaRecogidaEcommerce = responseHorarios.horaLimite;
                                        //si hay que avisar de los kilometros lo hacemos
                                        if (avisoCargoKmRecogidaEcommerce) {
                                            $("#div_avisos_ecommerce_recogida_formulario_masivo").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo dia tienen costes adicionales por kilometraje (" + tieneKMS + "kms.)");
                                        } else {
                                            $("#div_avisos_ecommerce_recogida_formulario_masivo").hide();
                                        }
                                    } else {
                                        if (parseInt(genera_recogida) == 1) {
                                            $("#nuevo_envio_formulario_fecha_masivo").val("");
                                        }
                                    }
                                } else {
                                    if (parseInt(genera_recogida) == 1) {
                                        $("#nuevo_envio_formulario_fecha_masivo").val("");
                                    }
                                }
                            } else {
                                //todos los horarios, mayores a ahora.
                                //me aseguro que sea antes de la hora en cuestion
                                var entra = false;
                                var horario = "";
                                if (hora < horaBD) {
                                    if (horaBD == 9 && horaBD2 == 11) {
                                        entra = true;
                                        horario = " 9:00 a 11:00";
                                    } else if (horaBD == 11 && horaBD2 == 13) {
                                        entra = true;
                                        horario = " 11:00 a 13:00";
                                    } else if (horaBD == 13 && horaBD2 == 15) {
                                        entra = true;
                                        horario = " 13:00 a 15:00";
                                    } else if (horaBD == 15 && horaBD2 == 17) {
                                        entra = true;
                                        horario = " 15:00 a 17:00";
                                    } else if (horaBD == 17 && horaBD2 == 19) {
                                        entra = true;
                                        horario = " 17:00 a 19:00";
                                    }

                                    if (entra) {
                                        if (month.toString().length == 1) {
                                            month = "0" + month;
                                        }
                                        if (day.toString().length == 1) {
                                            day = "0" + day;
                                        }
                                        $("#nuevo_envio_formulario_fecha_masivo").val(day + "/" + month + "/" + year + horario);
                                        desdeRecogidaEcommerce = responseHorarios.horaDesde;
                                        hastaRecogidaEcommerce = responseHorarios.horaLimite;
                                        //si hay que avisar de los kilometros lo hacemos
                                        // if(avisoCargoKmRecogidaEcommerce){
                                        //     $("#div_avisos_ecommerce_recogida_formulario").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo dia tienen costes adicionales por kilometraje ("+ tieneKMS + "kms.)");
                                        // }else{
                                        //     $("#div_avisos_ecommerce_recogida_formulario").hide();
                                        // }    

                                    } else {
                                        if (parseInt(genera_recogida) == 1) {
                                            $("#nuevo_envio_formulario_fecha_masivo").val("");
                                        }
                                    }
                                } else {
                                    if (parseInt(genera_recogida) == 1) {
                                        $("#nuevo_envio_formulario_fecha_masivo").val("");
                                    }
                                }
                            }

                            if (((hour > 12) || (hour == 12 && minutes > 30)) && parseInt(genera_recogida) == 1) {
                                $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo día solicitadas después de las 12:30 tienen un coste adicional.");
                                $(".avisoCargo").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo día solicitadas después de las 12:30 tienen un coste adicional.");
                            } else {
                                $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                                $(".avisoCargo").hide();
                            }
                        } else {
                            $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                            $(".avisoCargo").hide();
                            if (tieneKMS > 0) {
                                //horarios limitados
                                var entra = false;
                                if (horaBD == 9 && horaBD2 == 13) {
                                    if (month.toString().length == 1) {
                                        month = "0" + month;
                                    }
                                    if (day.toString().length == 1) {
                                        day = "0" + day;
                                    }
                                    $("#nuevo_envio_formulario_fecha_masivo").val(day + "/" + month + "/" + year + " 9:00 a 13:00");
                                    entra = true;
                                } else if (horaBD == 14 && horaBD2 == 18) {
                                    if (month.toString().length == 1) {
                                        month = "0" + month;
                                    }
                                    if (day.toString().length == 1) {
                                        day = "0" + day;
                                    }
                                    $("#nuevo_envio_formulario_fecha_masivo").val(day + "/" + month + "/" + year + " 14:00 a 18:00");
                                    entra = true;
                                }

                                if (entra) {
                                    desdeRecogidaEcommerce = responseHorarios.horaDesde;
                                    hastaRecogidaEcommerce = responseHorarios.horaLimite;
                                    //si hay que avisar de los kilometros lo hacemos
                                    // if(avisoCargoKmRecogidaEcommerce){
                                    //     $("#div_avisos_ecommerce_recogida_formulario").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo dia tienen costes adicionales por kilometraje ("+ tieneKMS + "kms.)");
                                    // }else{
                                    //     $("#div_avisos_ecommerce_recogida_formulario").hide();
                                    // }
                                } else {
                                    if (parseInt(genera_recogida) == 1) {
                                        $("#nuevo_envio_formulario_fecha_masivo").val("");
                                    }
                                }
                            } else {
                                //todos los horarios
                                var entra = false;
                                if (month.toString().length == 1) {
                                    month = "0" + month;
                                }
                                if (day.toString().length == 1) {
                                    day = "0" + day;
                                }
                                if (horaBD == 9 && horaBD2 == 11) {
                                    $("#nuevo_envio_formulario_fecha_masivo").val(day + "/" + month + "/" + year + " 9:00 a 11:00");
                                    entra = true;
                                } else if (horaBD == 11 && horaBD2 == 13) {
                                    $("#nuevo_envio_formulario_fecha_masivo").val(day + "/" + month + "/" + year + " 11:00 a 13:00");
                                    entra = true;
                                } else if (horaBD == 13 && horaBD2 == 15) {
                                    $("#nuevo_envio_formulario_fecha_masivo").val(day + "/" + month + "/" + year + " 13:00 a 15:00");
                                    entra = true;
                                } else if (horaBD == 15 && horaBD2 == 17) {
                                    $("#nuevo_envio_formulario_fecha_masivo").val(day + "/" + month + "/" + year + " 15:00 a 17:00");
                                    entra = true;
                                } else if (horaBD == 17 && horaBD2 == 19) {
                                    $("#nuevo_envio_formulario_fecha_masivo").val(day + "/" + month + "/" + year + " 17:00 a 19:00");
                                    entra = true;
                                }

                                if (entra) {
                                    desdeRecogidaEcommerce = responseHorarios.horaDesde;
                                    hastaRecogidaEcommerce = responseHorarios.horaLimite;
                                    //si hay que avisar de los kilometros lo hacemos
                                    if (avisoCargoKmRecogidaEcommerce) {
                                        $("#div_avisos_ecommerce_recogida_formulario_masivo").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo dia tienen costes adicionales por kilometraje (" + tieneKMS + "kms.)");
                                    } else {
                                        $("#div_avisos_ecommerce_recogida_formulario_masivo").hide();
                                    }
                                } else {
                                    if (parseInt(genera_recogida) == 1) {
                                        $("#nuevo_envio_formulario_fecha_masivo").val("");
                                    }
                                }
                            }
                        }
                    }
                }
            });
        }

        //PRFP-25
        //variable para almacenar el numero de kms de la direccion seleccionada.
        var tieneKMS = 0;
        var genera_recogida = 0;
        var datosDireccionOrigenSeleccionada = {
            "nombre": "",
            "cp": "",
            "poblacion": "",
            "direccion": "",
            "telefono": "",
            "email": "",
            "pais": "",
            "agenciaOrigen": ""
        };

        function seleccionar_direccion_origen(id) {

            id_origen = id;

            var html = '';
            //PRFP-25
            //variable para almacenar el estado genera_recogida de la direccion seleccionada.
            genera_recogida = 0;

            for (i = 0; i < origenes.length; i++) {
                html += '<div id="direccion_origen_' + origenes[i][0] + '" onclick="seleccionar_direccion_origen(' + origenes[i][0] + ');" style="width:225px; background:#f0f0f1; height: 100px; cursor:pointer; margin-bottom: 20px; float:left; margin-right: 20px;';

                if (id_origen == origenes[i][0]) {
                    html += 'border: 2px solid #1ac1f0;';
                    //PRFP-25
                    //Si marca el borde de azul, es que es la direccion seleccionada, cojo el valor que necesito.
                    genera_recogida = origenes[i][5];
                    tieneKMS = origenes[i][6];

                    //guardamos los datos de la direccion seleccionada, para luego poder acceder a ellos mas facilmente.
                    datosDireccionOrigenSeleccionada.nombre = origenes[i][1];
                    datosDireccionOrigenSeleccionada.cp = origenes[i][7];
                    datosDireccionOrigenSeleccionada.poblacion = origenes[i][2];
                    datosDireccionOrigenSeleccionada.direccion = origenes[i][3];
                    datosDireccionOrigenSeleccionada.telefono = origenes[i][8];
                    datosDireccionOrigenSeleccionada.email = origenes[i][9];
                    datosDireccionOrigenSeleccionada.pais = origenes[i][10];
                    datosDireccionOrigenSeleccionada.agenciaOrigen = origenes[i][11];

                } else {
                    html += 'border: 2px solid #f0f0f1;';
                }

                html += '">';

                html += '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17"></div>';
                html += '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: 180px; height: 16px; overflow: hidden;">' + origenes[i][1] + '</div>';
                html += '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 180px; height: 35px; overflow: hidden;">' + origenes[i][3] + ', ' + origenes[i][2] + '</div>';
                html += '</div>';
            }



            document.getElementById('direcciones_origen').innerHTML = html;

            //PRFP-26
            //ocultamos posibles mensajes.
            $("#div_avisos_ecommerce_recogida_formulario").hide();

            //PRFP-25
            //Tenemos que capar cosas si el [5] del array es 1.
            if (parseInt(genera_recogida) == 1) {
                quitaOpciones();
            } else {
                muestraOpciones();
            }


            var date;
            $.ajax({
                'async': false,
                'type': "POST",
                'global': false,
                'dataType': 'html',
                'url': "config_ecommerce.php?tipo=getHora",
                'success': function (data) {
                    date = new Date(data);
                }
            });

            let day = date.getDate();
            let month = parseInt(date.getMonth()) + 1;
            let year = date.getFullYear();
            var hour = parseInt(date.getHours()); //0-23
            var minutes = parseInt(date.getMinutes()); //0-59
            //miramos si la fecha es sabado o domingo, para moverla al lunes.
            var fechaEnvioRecogia = new Date(year + "-" + month + "-" + day);
            //variable que nos dira si se trata de un dia que es fin de semana.
            var esFinde = false;
            //varibale para ver si sera para hoy o no. por defecto sera para hoy.
            var paraHoy = esParaHoy(day, month - 1, year);

            if (parseInt(fechaEnvioRecogia.getDay()) == 0 || parseInt(fechaEnvioRecogia.getDay()) == 6) {
                esFinde = true;
            }

            //es finde, sumanos dias, para que llegue a lunes, y cambiamos el day, el mes y el año, si hiciera falta.
            if (esFinde) {
                var sumaDias = 0;

                if (parseInt(fechaEnvioRecogia.getDay()) == 0) {
                    sumaDias = 1;
                } else if (parseInt(fechaEnvioRecogia.getDay()) == 6) {
                    sumaDias = 2;
                }

                //sumamos los dias necesarios.
                fechaEnvioRecogia.addDays(sumaDias);
                year = fechaEnvioRecogia.getFullYear();
                month = parsetInt(fechaEnvioRecogia.getMonth()) + 1;
                day = fechaEnvioRecogia.getDate();
                paraHoy = false;
            }

            const weekday = ["domingo", "lunes", "martes", "miercoles", "jueves", "viernes", "sabado"];

            //consultamos si el cliente tiene alguna llamada fija.
            var parametros = {
                "idDireccionHabitual": id,
                "dia": weekday[fechaEnvioRecogia.getDay()]
            }
            $.ajax({
                data: parametros,
                url: 'config_ecommerce.php?tipo=consulta_rec_fija',
                type: 'post',
                dataType: 'json',
                success: function (responseHorarios) {

                    //no hay llamada fija, no hacemos nada.
                    //dejaremos que le ponga la fecha el cliente.
                    //blanqueamos el campo


                    //hay llamada, comprobamos horas, si coincide con las disponibles y no ha pasado la hora, las pinto.
                    //cogemos la hora actual
                    var today;
                    $.ajax({
                        'async': false,
                        'type': "POST",
                        'global': false,
                        'dataType': 'html',
                        'url': "config_ecommerce.php?tipo=getHora",
                        'success': function (data) {
                            today = new Date(data);
                        }
                    });

                    var hora = parseInt(today.getHours());

                    if (genera_recogida != 0 && responseHorarios.length == 0) {
                        $("#nuevo_envio_formulario_fecha").val("");
                        $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                        $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                        $(".avisoCargo").hide();
                        responseHorarios.horaDesde = "-1:";
                        responseHorarios.horaLimite = "-1:";
                    }

                    var horaBD = parseInt(responseHorarios.horaDesde.split(":")[0]);
                    var horaBD2 = parseInt(responseHorarios.horaLimite.split(":")[0]);
                    if (paraHoy) {
                        if (tieneKMS > 0) {
                            //horarios limitados
                            var entra = false;
                            if (hora < horaBD) {
                                if (month.toString().length == 1) {
                                    month = "0" + month;
                                }
                                if (day.toString().length == 1) {
                                    day = "0" + day;
                                }
                                if (horaBD == 9 && horaBD2 == 13) {
                                    $("#nuevo_envio_formulario_fecha").val(day + "/" + month + "/" + year + " 9:00 a 13:00");
                                    entra = true;
                                } else if (horaBD == 14 && horaBD2 == 18) {
                                    $("#nuevo_envio_formulario_fecha").val(day + "/" + month + "/" + year + " 14:00 a 18:00");
                                    entra = true;
                                }

                                if (entra) {
                                    desdeRecogidaEcommerce = responseHorarios.horaDesde;
                                    hastaRecogidaEcommerce = responseHorarios.horaLimite;
                                    //si hay que avisar de los kilometros lo hacemos
                                    if (avisoCargoKmRecogidaEcommerce) {
                                        $("#div_avisos_ecommerce_recogida_formulario").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo dia tienen costes adicionales por kilometraje (" + tieneKMS + "kms.)");
                                    } else {
                                        $("#div_avisos_ecommerce_recogida_formulario").hide();
                                    }
                                } else {
                                    if (genera_recogida != 0) {
                                        $("#nuevo_envio_formulario_fecha").val("");
                                        $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                                        $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                                        $(".avisoCargo").hide();
                                    }
                                }
                            } else {
                                if (genera_recogida != 0) {
                                    $("#nuevo_envio_formulario_fecha").val("");
                                    $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                                    $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                                    $(".avisoCargo").hide();
                                }
                            }
                        } else {
                            //todos los horarios, mayores a ahora.
                            //me aseguro que sea antes de la hora en cuestion
                            var entra = false;
                            var horario = "";
                            if (hora < horaBD) {
                                if (horaBD == 9 && horaBD2 == 11) {
                                    entra = true;
                                    horario = " 9:00 a 11:00";
                                } else if (horaBD == 11 && horaBD2 == 13) {
                                    entra = true;
                                    horario = " 11:00 a 13:00";
                                } else if (horaBD == 13 && horaBD2 == 15) {
                                    entra = true;
                                    horario = " 13:00 a 15:00";
                                } else if (horaBD == 15 && horaBD2 == 17) {
                                    entra = true;
                                    horario = " 15:00 a 17:00";
                                } else if (horaBD == 17 && horaBD2 == 19) {
                                    entra = true;
                                    horario = " 17:00 a 19:00";
                                }

                                if (entra) {
                                    if (month.toString().length == 1) {
                                        month = "0" + month;
                                    }
                                    if (day.toString().length == 1) {
                                        day = "0" + day;
                                    }
                                    $("#nuevo_envio_formulario_fecha").val(day + "/" + month + "/" + year + horario);
                                    desdeRecogidaEcommerce = responseHorarios.horaDesde;
                                    hastaRecogidaEcommerce = responseHorarios.horaLimite;
                                } else {
                                    if (genera_recogida != 0) {
                                        $("#nuevo_envio_formulario_fecha").val("");
                                        $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                                        $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                                        $(".avisoCargo").hide();
                                    }
                                }
                            } else {
                                if (genera_recogida != 0) {
                                    $("#nuevo_envio_formulario_fecha").val("");
                                    $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                                    $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                                    $(".avisoCargo").hide();
                                }
                            }
                        }

                        if (parseInt(horaBD) == -1) {
                            $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                            $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                            if ((hour > 12) || (hour == 12 && minutes > 30)) {
                                $(".avisoCargo").show();
                            } else {
                                $(".avisoCargo").hide();
                            }
                        } else if (((hour > 12) || (hour == 12 && minutes > 30)) && paraHoy && parseInt(genera_recogida) == 1) {
                            $("#div_avisos_cargos_ecommerce_recogida_formulario").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo día solicitadas después de las 12:30 tienen un coste adicional.");
                            $(".avisoCargo").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo día solicitadas después de las 12:30 tienen un coste adicional.");
                        } else {
                            $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                            $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                            $(".avisoCargo").hide();
                        }
                    } else {
                        $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                        $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                        $(".avisoCargo").hide();
                        if (tieneKMS > 0) {
                            //horarios limitados
                            var entra = false;
                            if (month.toString().length == 1) {
                                month = "0" + month;
                            }
                            if (day.toString().length == 1) {
                                day = "0" + day;
                            }
                            if (horaBD == 9 && horaBD2 == 13) {
                                $("#nuevo_envio_formulario_fecha").val(day + "/" + month + "/" + year + " 9:00 a 13:00");
                                entra = true;
                            } else if (horaBD == 14 && horaBD2 == 18) {
                                $("#nuevo_envio_formulario_fecha").val(day + "/" + month + "/" + year + " 14:00 a 18:00");
                                entra = true;
                            }

                            if (entra) {
                                desdeRecogidaEcommerce = responseHorarios.horaDesde;
                                hastaRecogidaEcommerce = responseHorarios.horaLimite;
                            } else {
                                if (genera_recogida != 0) {
                                    $("#nuevo_envio_formulario_fecha").val("");
                                    $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                                    $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                                    $(".avisoCargo").hide();
                                }
                            }
                        } else {
                            //todos los horarios
                            var entra = false;
                            if (month.toString().length == 1) {
                                month = "0" + month;
                            }
                            if (day.toString().length == 1) {
                                day = "0" + day;
                            }
                            if (horaBD == 9 && horaBD2 == 11) {
                                $("#nuevo_envio_formulario_fecha").val(day + "/" + month + "/" + year + " 9:00 a 11:00");
                                entra = true;
                            } else if (horaBD == 11 && horaBD2 == 13) {
                                $("#nuevo_envio_formulario_fecha").val(day + "/" + month + "/" + year + " 11:00 a 13:00");
                                entra = true;
                            } else if (horaBD == 13 && horaBD2 == 15) {
                                $("#nuevo_envio_formulario_fecha").val(day + "/" + month + "/" + year + " 13:00 a 15:00");
                                entra = true;
                            } else if (horaBD == 15 && horaBD2 == 17) {
                                $("#nuevo_envio_formulario_fecha").val(day + "/" + month + "/" + year + " 15:00 a 17:00");
                                entra = true;
                            } else if (horaBD == 17 && horaBD2 == 19) {
                                $("#nuevo_envio_formulario_fecha").val(day + "/" + month + "/" + year + " 17:00 a 19:00");
                                entra = true;
                            }

                            if (entra) {
                                desdeRecogidaEcommerce = responseHorarios.horaDesde;
                                hastaRecogidaEcommerce = responseHorarios.horaLimite;
                                //si hay que avisar de los kilometros lo hacemos
                                if (avisoCargoKmRecogidaEcommerce) {
                                    $("#div_avisos_ecommerce_recogida_formulario").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo dia tienen costes adicionales por kilometraje (" + tieneKMS + "kms.)");
                                } else {
                                    $("#div_avisos_ecommerce_recogida_formulario").hide();
                                }
                            } else {
                                if (genera_recogida != 0) {
                                    $("#nuevo_envio_formulario_fecha").val("");
                                    $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                                    $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                                    $(".avisoCargo").hide();
                                }
                            }
                        }
                    }

                }
            });
        }




        function abrir_grabar_salida(id, tienda) {
            id_order = id;

            $('#sombra').fadeIn(100);


            //capturo los datos del envio en ecommerce
            var parametros = {
                "id": id,
                "idTienda": tienda
            };

            $.ajax({
                data: parametros,
                url: 'config_ecommerce.php?tipo=json_pedido',
                type: 'post',
                success: function (response) {

                    //console.log(response);

                    if (response.length == 0) {
                        $('#sombra').fadeOut(100);
                        Swal.fire({
                            text: 'Error capturando datos pedido'
                        });
                    } else {
                        referencia = response[0];
                        destinatario = response[1];
                        direccion = response[2];
                        cp = response[3];
                        poblacion = response[4];
                        telefono = response[5];
                        movil = response[6];
                        email = response[7];
                        pais = response[8];
                        importe = response[9];
                        tipo_pago = response[10];
                        servicio = response[11];
                        tipo_tienda = response[17];
                        idTienda = response[18];
                        var pedido = response[30];


                        //SI EL PEDIDO VIENE VACIO PONGO UNO ALEATORIO PARA QUE LA BASE DE DATOS INDIQUE QUE EL PRODUCTO NO EXISTE EN BBDD
                        if (pedido.length == 0) {
                            var a = new Array('12345abcimpackta@#€', 999999999);
                            pedido.push(a);

                        }

                        var contrareembolso = response[26];

                        document.getElementById('nueva_salida_reembolso').checked = false;
                        document.getElementById('nueva_salida_observaciones').value = response[27];

                        if (pais.toUpperCase() == "ES" && tipo_tienda != 'amazon' && tipo_tienda != 'aliexpress') {
                            document.getElementById('div_retorno').style.display = 'block';
                            document.getElementById('div_reembolso').style.display = 'block';

                            if (contrareembolso == true) {
                                document.getElementById('nueva_salida_reembolso').checked = true;
                            }

                        } else {
                            document.getElementById('div_retorno').style.display = 'none';
                            document.getElementById('div_reembolso').style.display = 'none';
                        }



                        document.getElementById('nueva_salida_reembolso_importe').value = importe;

                        document.getElementById('nueva_salida_retorno').checked = false;
                        document.getElementById('nueva_salida_forma_pago').innerHTML = tipo_pago;


                        if (response[14] == 0) {
                            document.getElementById("nueva_salida_followup_email").checked = false;
                        } else {
                            document.getElementById("nueva_salida_followup_email").checked = true;
                        }


                        if (response[15] == 0) {
                            document.getElementById("nueva_salida_followup_sms").checked = false;
                        } else {
                            document.getElementById("nueva_salida_followup_sms").checked = true;
                        }


                        var parametros = {
                            "pedido": pedido,
                            "tipo_tienda": tipo_tienda
                        };

                        $.ajax({
                            data: parametros,
                            url: 'config_ecommerce.php?tipo=detalle_pedido',
                            type: 'post',
                            success: function (response) {

                                //console.log(response);
                                var html = '';
                                var permitir = true;

                                if (response.length != pedido.length) {
                                    html = '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; width:100%; margin-top:20px; text-align:center;">Hay artículos que no existen en la logística de impackta</div>';
                                    permitir = false;
                                } else {

                                    salida_logistica = response;

                                    for (i = 0; i < response.length; i++) {
                                        html += '<div style="float:left; width:100%; margin-top:15px;">';
                                        html += '<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%;   background-image:url(https://www.impackta.com/myImpackta/img/producto/' + response[i][3] + ') "></div>';
                                        html += '<div style="float:left; margin-left:20px; width:calc(100% - 160px); margin-top:9px;">';
                                        html += '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; width:100%;">' + response[i][2] + '</div>';
                                        html += '<div style="float:left; width:100%;">Ref. ' + response[i][1] + '</div>';
                                        html += '</div>';
                                        html += '<div style="float:right; margin-top:9px; text-align:right;">x ' + response[i][6] + '</div>';
                                        html += '</div>';

                                        if (parseInt(response[i][6]) > parseInt(response[i][4])) {
                                            html += '<div style="width:80px; height:19px; float:left;"></div>';
                                            html += '<div style="float:left; margin-left:20px; width:calc(100% - 100px); color:#d41c28;">Solo quedan ' + response[i][4] + ' unidades en stock</div>';
                                            permitir = false;
                                        }
                                    }
                                }

                                if (permitir == true) {
                                    document.getElementById('boton_grabar_salida').style.display = 'block';
                                } else {
                                    document.getElementById('boton_grabar_salida').style.display = 'none';
                                }

                                document.getElementById('div_contenido_pedido').innerHTML = html;

                                $('#ventana_grabar_salida').delay(100);
                                $('#ventana_grabar_salida').fadeIn(300);
                            },
                            dataType: "json"
                        });




                    }
                },
                dataType: "json"
            });


        }





        function abrir_detalle_pedido(id, id_order, id_tienda) {
            $('#sombra').fadeIn(100);

            var fechaPedido;
            var estadoPedido; // = response2[10];
            //AC-119/AC-134
            var servicioGlobal = "";

            //AC-22/AC-46
            var parametros = {
                "id": id_order,
                "idTienda": id_tienda
            };

            $.ajax({
                data: parametros,
                url: 'config_ecommerce.php?tipo=json_pedido',
                type: 'post',
                async: false,
                success: function (response2) {
                    //console.log(response2);
                    var numeroPedido = response2[0];
                    var estadoPagoPedido = response2[19];
                    var nombreTienda = response2[21];
                    var tipoTienda = response2[17];
                    var destinatarioEnvio = response2[1];
                    var direccionEnvio = response2[2];
                    var cpEnvio = response2[3];
                    var poblacionEnvio = response2[4];
                    var paisEnvio = response2[8];
                    var telefonoEnvio = response2[5];
                    var movilEnvio = response2[6];
                    var emailEnvio = response2[7];
                    var servicioEnvio = response2[11];
                    servicioGlobal = response2[11];
                    var albEnvio = response2[16];
                    var seguimientoEnvio = response2[20];
                    var ocultar = false;
                    if (albEnvio == undefined || albEnvio == "") {
                        ocultar = true;
                    }

                    var parametro = {
                        "serviciocompleto": albEnvio
                    }
                    $.ajax({
                        data: parametro,
                        url: 'config_ecommerce.php?tipo=datos_extra_detalle_pedido',
                        type: 'post',
                        success: function (response1) {
                            //console.log(response1);
                            var fechaEnvio = response1[0].fechaEnvio;
                            var reembolsoEnvio = response1[0].reembolsoEnvio;
                            var referenciaEnvio = response1[0].referenciaEnvio;
                            var fechaPrevistaEnvio = response1[0].fechaPrevistaEnvio;
                            var expedicionEnvio = response1[0].expedicionEnvio;
                            var parcelNumberEnvio = response1[0].parcelNumberEnvio;
                            servicioEnvio = response1[0].servicioEnvio;
                            var parametros = {
                                "idLogisticaSalida": id
                            };

                            $.ajax({
                                data: parametros,
                                url: 'config_ecommerce.php?tipo=detalle_pedido_logistica',
                                type: 'post',
                                success: function (response) {
                                    //console.log(response);
                                    var cont = 1;
                                    if (response1[0].done == -1) {
                                        cont = -1;
                                    }
                                    var html = '';
                                    html += "<table id='tableOrdersLogistic' style='width: 100%'>";
                                    html += "<thead>";
                                    html += "<tr><th>Codigo</th><th>SKU</th><th>Nombre</th><th>Tags</th><th>Cantidad</th></tr>";
                                    html += "</thead><tbody>";
                                    for (i = 0; i < response.length; i++) {
                                        var htmlTag = "";
                                        if (response[i][4] != null) {
                                            htmlTag += "<div>";
                                            var tags = response[i][4].split(",");
                                            for (let index = 0; index < tags.length; index++) {
                                                const element = tags[index];
                                                htmlTag += "<div style='background: #" + element.split("|")[1] + "'>";
                                                htmlTag += element.split("|")[0];
                                                htmlTag += "</div>";

                                            }
                                            htmlTag += "</div>";
                                        }
                                        html += "<tr>";
                                        html += "<td>" + response[i][2] + "</td>";
                                        html += "<td>" + response[i][0] + "</td>";
                                        html += "<td>" + response[i][1] + "</td>";
                                        html += "<td>" + htmlTag + "</td>";
                                        html += "<td>" + response[i][3] + "</td>";
                                        html += "</tr>";
                                    }
                                    html += "</tbody>";
                                    html += "</table>";


                                    $("#logo_tienda_detalle").attr("src", "img/" + tipoTienda + "_mini.png");
                                    $("#nombre_tienda_detalle").html(nombreTienda);
                                    let indice = 0;
                                    let found = false;
                                    let maxIndice = datosPrecargados.length;
                                    while (!found && indice < maxIndice) {
                                        if (datosPrecargados[indice][20] == id_order) {
                                            fechaPedido = datosPrecargados[indice][3];
                                            estadoPedido = datosPrecargados[indice][13];
                                            found = true;
                                        }
                                        indice++;
                                    }

                                    //conversiones
                                    if (paisEnvio.toUpperCase() == "ES") {
                                        paisEnvio = "ESPAÑA";
                                    }

                                    //AC-119/AC-134
                                    if (cont == 1) {
                                        var arrayFechas = fechaEnvio.split("-");
                                        fechaEnvio = arrayFechas[2] + "-" + arrayFechas[1] + "-" + arrayFechas[0];
                                        if (fechaPrevistaEnvio != null) {
                                            arrayFechas = fechaPrevistaEnvio.split("-");
                                            fechaPrevistaEnvio = arrayFechas[2] + "-" + arrayFechas[1] + "-" + arrayFechas[0];
                                        } else {
                                            fechaPrevistaEnvio = "No definida";
                                        }

                                    }

                                    if (parseInt(reembolsoEnvio) == 0) {
                                        reembolsoEnvio = "No";
                                    }

                                    if (referenciaEnvio == undefined) {
                                        referenciaEnvio = "";
                                    }

                                    if (expedicionEnvio == null) {
                                        expedicionEnvio = "";
                                    }


                                    $("#estado_tienda_detalle").html(estadoPedido);
                                    $("#numero_pedido_detalle").html(numeroPedido);
                                    $("#fecha_pedido_detalle").html(fechaPedido);
                                    $("#pago_pedido_detalle").html(estadoPagoPedido);
                                    if (response[0] != -1) {
                                        document.getElementById('div_contenido_detalle_pedido').innerHTML = html;
                                        $("#titulo_before").remove();
                                        var texto = '<div id="titulo_before" style="margin-top: 170px"><div  style="float:left; margin-right: 5px"><img src="img/picking_list.png" height="20px"/></div><div><b>Picking list</b></div></div>';
                                        $("#div_contenido_detalle_pedido").before(texto);
                                        $("#tableOrdersLogistic").DataTable({
                                            "bPaginate": false,
                                            "bLengthChange": false,
                                            "bFilter": false,
                                            "bInfo": false,
                                            "bAutoWidth": false,
                                        });
                                    } else {
                                        $("#titulo_before").remove();
                                        $("#div_contenido_detalle_pedido").html("");
                                    }

                                    let htmlTemp = "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Destinatario:</b>";
                                    htmlTemp += destinatarioEnvio;
                                    htmlTemp += "</div>"

                                    htmlTemp += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'>";
                                    htmlTemp += direccionEnvio;
                                    htmlTemp += "</div>"

                                    htmlTemp += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'>";
                                    htmlTemp += cpEnvio + ", " + poblacionEnvio;
                                    htmlTemp += "</div>"

                                    htmlTemp += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Pais:</b>";
                                    htmlTemp += paisEnvio;
                                    htmlTemp += "</div>"

                                    htmlTemp += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Teléfono:</b>";
                                    htmlTemp += telefonoEnvio;
                                    htmlTemp += "</div>"

                                    htmlTemp += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Móvil:</b>";
                                    htmlTemp += movilEnvio;
                                    htmlTemp += "</div>"

                                    htmlTemp += "<div style=' font-size: 12px;float: left; width: 95%;margin-top: 5px;text-overflow: ellipsis;white-space: nowrap;overflow: hidden;'><b>Email:</b>";
                                    htmlTemp += emailEnvio;
                                    htmlTemp += "</div>"



                                    let htmlTemp2 = "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'>";
                                    if (servicioEnvio != undefined) {
                                        htmlTemp2 += servicioEnvio;
                                    } else {
                                        htmlTemp2 += servicioGlobal;
                                    }
                                    htmlTemp2 += "</div>"

                                    //AC-119/AC-134
                                    if (!ocultar) {
                                        htmlTemp2 += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Fecha salida:</b>";
                                        htmlTemp2 += fechaEnvio;
                                        htmlTemp2 += "</div>"
                                    }
                                    //AC-119/AC-134
                                    if (!ocultar) {
                                        htmlTemp2 += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Fecha prevista entrega:</b>";
                                        htmlTemp2 += fechaPrevistaEnvio;
                                        htmlTemp2 += "</div>"
                                    }

                                    //AC-119/AC-134
                                    if (!ocultar) {
                                        htmlTemp2 += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Reembolso:</b>";
                                        htmlTemp2 += reembolsoEnvio;
                                        htmlTemp2 += "</div>"
                                    }

                                    htmlTemp2 += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Referencia:</b>";
                                    htmlTemp2 += referenciaEnvio;
                                    htmlTemp2 += "</div>"

                                    //AC-119/AC-134
                                    if (!ocultar) {
                                        htmlTemp2 += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Alb. Impackta:</b>";
                                        htmlTemp2 += albEnvio;
                                        htmlTemp2 += "</div>"
                                    }

                                    //AC-119/AC-134
                                    if (!ocultar) {
                                        htmlTemp2 += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Expedición:</b>";
                                        htmlTemp2 += expedicionEnvio;
                                        htmlTemp2 += "</div>"
                                    }

                                    //AC-119/AC-134
                                    if (!ocultar) {
                                        htmlTemp2 += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Parcel number:</b>";
                                        htmlTemp2 += parcelNumberEnvio;
                                        htmlTemp2 += "</div>"
                                    }

                                    //AC-119/AC-134
                                    if (!ocultar) {
                                        htmlTemp2 += "<div style='float: left; width: 95%;margin-top: 5px; font-size: 12px'><b>Seguimiento:</b>";
                                        htmlTemp2 += seguimientoEnvio;
                                        htmlTemp2 += "</div>"
                                    }

                                    $("#datos_destino_detalle").html(htmlTemp);
                                    $("#datos_servicio_detalle").html(htmlTemp2);

                                    $('#ventana_detalle_pedido').delay(100);
                                    $('#ventana_detalle_pedido').fadeIn(300);

                                },
                                dataType: "json"
                            });
                        },
                        dataType: "json"
                    });
                },
                dataType: "json"
            });
        }





        function grabar_salida() {
            $('#cargando').fadeIn(100);

            var retorno = document.getElementById('nueva_salida_retorno').checked;
            var reembolso = document.getElementById('nueva_salida_reembolso').checked;
            var importe_reembolso = document.getElementById('nueva_salida_reembolso_importe').value;
            var observaciones = document.getElementById('nueva_salida_observaciones').value;
            var followup_email = document.getElementById("nueva_salida_followup_email").checked;
            var followup_sms = document.getElementById("nueva_salida_followup_sms").checked;


            if (reembolso == false) {
                importe_reembolso = 0;
            }


            var parametros = {
                "uid": "<?php echo $uid; ?>",
                "id_order": id_order,
                "referencia": referencia,
                "destinatario": destinatario,
                "direccion": direccion,
                "cp": cp,
                "poblacion": poblacion,
                "telefono": telefono,
                "movil": movil,
                "email": email,
                "pais": pais,
                "retorno": retorno,
                "reembolso": importe_reembolso,
                "servicio": servicio,
                "observaciones": observaciones,
                "followup_email": followup_email,
                "followup_sms": followup_sms,
                "idTienda": idTienda,
                "pedido": JSON.stringify(salida_logistica)
            };

            $.ajax({
                data: parametros,
                url: 'controller/grabar_salida.php',
                type: 'post',
                success: function (response) {

                    //console.log(response);

                    if (response[0] == false) {
                        $('#cargando').fadeOut(100);
                        Swal.fire({
                            text: response[1]
                        });
                    } else {
                        //ACTUALIZO EL ESTADO Y EL NUMERO DE ALBARAN                            
                        cargar_pedidos();

                        $('#ventana_grabar_salida').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);
                    }

                },
                dataType: "json"
            });
        }






        function mostrar_menu_pedido(i, top, left) {
            var html = '';
            //debugger;
            var albaran = pedidos[i]['albaran'];
            var albruta = pedidos[i]['albruta'];
            var fecha = pedidos[i]['fecha'];
            var id = pedidos[i]['id'];
            var estado = pedidos[i]['estado'];
            var tipo = pedidos[i]['tipo'];
            var tienda = pedidos[i]['idTienda'];
            var url_tienda = pedidos[i]['url_tienda'];
            var idLogisticaSalida = pedidos[i]['idLogisticaSalida'];
            //PRFP-27
            //cargamos la idRecogida, puede venir en blanco.
            var idRecogida = pedidos[i]['idRecogida'];

            if (tipo == 'shopify') {
                html += '<div onclick="window.open(\'https://' + url_tienda + '/admin/orders/' + id + '\');" id="menu_individual_pedido_shopify" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/pedido.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver pedido</div></div>';
            }



            //PRFP-27
            //Si no tenemos albaran ni recogida, damos la opcion de enviarlo.
            if (albaran == '' && idRecogida == undefined) {
                html += '<div onclick="abrir_detalle_pedido(\'' + idLogisticaSalida + '\', \'' + id + '\', \'' + tienda + '\')" id="menu_individual_pedido_logistica" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/ver.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver</div></div>';

                if (((tipo == 'shopify') || (tipo == 'prestashop') || (tipo == 'woocommerce') || (tipo == 'amazon') || (tipo == 'aliexpress') || (tipo == 'ebay')) && idLogisticaSalida == '') {
                    html += '<div onclick="abrir_grabar_envio(\'' + id + '\', \'' + tienda + '\')" id="menu_individual_pedido_enviar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/enviar.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Enviar</div></div>';
                }

                if ((logistica == "true" && idLogisticaSalida == '') && ((estado == 'Preparado' && tipo == 'shopify') || (tipo == 'prestashop') || (tipo == 'woocommerce') || (tipo == 'amazon') || (tipo == 'aliexpress') || (tipo == 'ebay'))) {
                    html += '<div onclick="abrir_grabar_salida(\'' + id + '\', \'' + tienda + '\')" id="menu_individual_pedido_salida" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/salida_logistica.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Salida almacén</div></div>';
                } else if (logistica == "true" && idLogisticaSalida != '') {
                    // AC-45/AC-22 y AC-46 
                    //AC-119/AC-134
                    //html += '<div onclick="abrir_detalle_pedido(\'' + idLogisticaSalida + '\', \'' + id + '\', \'' + tienda + '\')" id="menu_individual_pedido_logistica" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/ver.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver</div></div>';
                }
            } else {
                //PRFP-27
                //Tenemos que diferenciar si se trata de un albaran o de una recogida.
                if (albaran != '') {
                    /*INICIO: ESTE BLOQUE NO SE HA MODIFICADO, SOLO MOVIDO*/
                    //AC-119/AC-134
                    //if(logistica == "true" && idLogisticaSalida != '')
                    //{
                    // AC-45/AC-22 y AC-46
                    html += '<div onclick="abrir_detalle_pedido(\'' + idLogisticaSalida + '\', \'' + id + '\', \'' + tienda + '\')" id="menu_individual_pedido_logistica" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/ver.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver</div></div>';
                    //}

                    html += '<div onclick="imprimir_etiqueta(\'' + id + '\')" id="menu_individual_pedido_etiqueta" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/etiqueta.png" width="17" height="18"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Etiqueta</div></div>';
                    html += '<div onclick="cargar_pod(\'' + id + '\')" id="menu_individual_pedido_pod" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/pod.png" width="16" height="21"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver POD</div></div>';


                    if (demo == "true") {
                        html += '<div onclick="window.open(\'https://seguimiento.impackta.com/?albaran=1234567890\');" id="menu_individual_pedido_seguimiento" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/ubicacion.png" width="12" height="17"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Seguimiento</div></div>';


                        var fecha_devolucion = new Date();
                        fecha_devolucion.setDate(fecha_devolucion.getDate() - 7);

                        let day = fecha_devolucion.getDate();
                        let month = fecha_devolucion.getMonth();
                        month = month + 1
                        let year = fecha_devolucion.getFullYear();

                        if (day < 10) {
                            day = '0' + day;
                        }

                        if (month < 10) {
                            month = '0' + month;
                        }

                        fecha_devolucion = day + "/" + month + "/" + year;


                        html += '<div onclick="window.open(\'https://demodevoluciones.impackta.com?albaran=0123456789&fecha=' + fecha_devolucion + '\');" id="menu_individual_pedido_devolucion" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/devolucion.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Devolución</div></div>';
                    } else {
                        html += '<div onclick="window.open(\'https://seguimiento.impackta.com/?albaran=' + albaran + '\');" id="menu_individual_pedido_seguimiento" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/ubicacion.png" width="12" height="17"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Seguimiento</div></div>';
                        html += '<div onclick="window.open(\'https://devoluciones.impackta.com?albaran=' + albruta + '&fecha=' + fecha + '\');" id="menu_individual_pedido_devolucion" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/devolucion.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Devolución</div></div>';
                    }

                    html += '<div onclick="borrar_envio(\'' + id + '\', \'' + tienda + '\')" id="menu_individual_pedido_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/eliminar.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Eliminar</div></div>';
                    /*FIN: ESTE BLOQUE NO SE HA MODIFICADO, SOLO MOVIDO*/
                } else {
                    //PRFP-27
                    //Es recogida, no puede hacer nada hasta tener el numero de albaran del envio generado por la recogida.
                    html += '<div onclick="imprimir_etiqueta_con_recogida(\'' + id + '\')" id="menu_individual_pedido_etiqueta" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/etiqueta.png" width="17" height="18"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Etiqueta</div></div>';
                    html += '<div onclick="borrar_envio(\'' + id + '\', \'' + tienda + '\')" id="menu_individual_pedido_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/eliminar.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Eliminar</div></div>';
                    html += '<div onclick="cargar_pod(\'' + id + '\')" id="menu_individual_pedido_pod" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/pod.png" width="16" height="21"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver POD</div></div>';
                    html += '<div onclick="window.open(\'https://seguimiento.impackta.com/?albaran=' + albaran + '\');" id="menu_individual_pedido_seguimiento" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/ubicacion.png" width="12" height="17"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Seguimiento</div></div>';
                    html += '<div onclick="window.open(\'https://devoluciones.impackta.com?albaran=' + albruta + '&fecha=' + fecha + '\');" id="menu_individual_pedido_devolucion" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/devolucion.png" width="20" height="20"></div><div style="float:left; margin-top: 11px; margin-left:5px;">Devolución</div></div>';
                }
            }

            left = left - 190;
            top = top + 20;

            document.getElementById('menu_individual_pedidos').innerHTML = html;
            document.getElementById('menu_individual_pedidos').style.top = top + "px";
            document.getElementById('menu_individual_pedidos').style.left = left + "px";

            $('#menu_individual_pedidos').fadeOut(0);
            $('#menu_individual_pedidos').fadeIn();
        }






        function cargar_pod(id) {
            var parametros = {
                "id_order": id,
                "uid": "<?php echo $uid; ?>"
            };

            $.ajax({
                data: parametros,
                url: 'controller/cargar_pod.php',
                type: 'post',
                success: function (response) {

                    if (response.length > 0) {
                        for (i = 0; i < response.length; i++) {
                            window.open(response[i]);
                        }
                    } else {
                        Swal.fire({
                            text: "Aun no hay ningún POD para este pedido"
                        });
                    }

                },
                dataType: "json"
            });
        }



        function seleccionar_pedido(id, estado, tienda, tipo) {

            if (estado == true) {
                var p = new Array();

                p.push(id);
                p.push(tienda);
                p.push(tipo);

                pedidos_seleccionados.push(p);

                document.getElementById('boton_enviar_masivo').disabled = false;
                document.getElementById('boton_etiqueta_masiva').disabled = false;
            } else {
                var i = 0;
                var encontrado = false;

                while (i < pedidos_seleccionados.length && encontrado == false) {
                    if (pedidos_seleccionados[i][0] == id && pedidos_seleccionados[i][1] == tienda) {
                        pedidos_seleccionados.splice(i, 1);
                        encontrado = true;
                    }

                    i = i + 1;
                }


                if (pedidos_seleccionados.length == 0) {
                    document.getElementById('boton_enviar_masivo').disabled = true;
                    document.getElementById('boton_etiqueta_masiva').disabled = true;
                }
            }
            //AC-22/AC-49
            if (pedidos_seleccionados.length > 0) {
                var texto = "s";

                if (pedidos_seleccionados.length == 1) {
                    texto = "";
                }
                if ($("#info_adicional").length == 0) {
                    $("#tabla_pedidos_info").append("<span id='info_adicional' style='margin-left: 40px'>Seleccionado" + texto + " " + pedidos_seleccionados.length + " registro" + texto + ".</span>");
                } else {
                    $("#info_adicional").html("Seleccionado" + texto + " " + pedidos_seleccionados.length + " registro" + texto + ".");
                }
            } else {
                $("#info_adicional").html("");
            }
        }

        function grabar_envios_masivos() {
            //AC-22/AC-47
            //AC-119/AC-143 Ortografia + X
            if (pedidos_seleccionados.length == 0) {
                Swal.fire({
                    title: 'Atención',
                    text: 'No ha seleccionado ningún pedido.'
                });
                $('#cargando').fadeOut(100);
                $('#sombra').fadeOut(100);
                return false;
            }


            $('#cargando').fadeIn(100, function () {

                //COMPRUEBO SI TODOS LOS ENVIOS SELECCIONADOS TIENEN ALBARAN CON LO QUE SE PUEDE IMPRIMIR LA ETIQUETA.
                var save = true;
                var i = 0;
                let datosEnviosGenerar = [];

                while (i < pedidos_seleccionados.length && save == true) {
                    $('#cargando').fadeIn(0);
                    var parametros = {
                        "id": pedidos_seleccionados[i][0],
                        "idTienda": pedidos_seleccionados[i][1]
                    };


                    $.ajax({
                        data: parametros,
                        url: 'config_ecommerce.php?tipo=json_pedido',
                        type: 'post',
                        async: false,
                        success: function (response) {

                            if (response[16] != '' || response[29] != '') {
                                save = false;
                            }


                            let datosEnvio = {
                                "id_order": pedidos_seleccionados[i][0],
                                "idTienda": pedidos_seleccionados[i][1],
                                "referencia": response[0],
                                "destinatario": response[1],
                                "direccion": response[2],
                                "cp": response[3],
                                "poblacion": response[4],
                                "telefono": response[5],
                                "movil": response[6],
                                "email": response[7],
                                "pais": response[8],
                                "servicio": response[11],
                                "tipo_tienda": response[17],
                                "peso": response[12],
                                "bultos": response[13],
                                "followup_email": response[14],
                                "followup_sms": response[15],
                                "retorno": false,
                                "importe_reembolso": 0,
                                "observaciones": response[27],
                                "contrareembolso": response[26],
                                "aDestino": response[31],
                                "kmsDestino": response[32]
                            };


                            if (datosEnvio.followup_email == 1) {
                                datosEnvio.followup_email = true;
                            } else {
                                datosEnvio.followup_email = false;
                            }

                            if (datosEnvio.followup_sms == 1) {
                                datosEnvio.followup_sms = true;
                            } else {
                                datosEnvio.followup_sms = false;
                            }


                            if (datosEnvio.pais.toUpperCase() == "ES" && datosEnvio.contrareembolso == true) {
                                datosEnvio.importe_reembolso = response[9];
                            }

                            datosEnviosGenerar.push(datosEnvio);
                        },
                        dataType: "json"
                    });
                    i = i + 1;
                }


                if (save == false) {

                    Swal.fire({
                        text: "Tiene pedidos seleccionados donde ya ha generado el envío o la salida de almacén"
                    });
                    $('#cargando').fadeOut(100);
                    $('#sombra').fadeOut(100);
                    return false;

                } else {

                    $('#cargando').fadeOut(100);
                    if (confirm("¿Seguro que desea generar el envío de todos los pedidos seleccionados?")) {

                        $('#cargando').fadeIn(100);

                        //comprobamos si puede grabar en finde.
                        var f = $("#nuevo_envio_formulario_fecha_masivo").val().split(" ")[0].split("/");
                        var diaSemana = new Date(f[2] + '/' + f[1] + '/' + f[0]);
                        diaSemana = diaSemana.getUTCDay();
                        diaSemana = diaSemana + 1;

                        //hacemos este if para evitar codigo innecesareamente.
                        if (diaSemana == 6 || diaSemana == 7) {
                            var grabarSabado = "<?php echo $_SESSION['grabarSabado']; ?>";
                            var grabarDomingo = "<?php echo $_SESSION['grabarDomingo']; ?>";

                            if (diaSemana == 6 && grabarSabado == "N") {
                                $("#cargando").fadeOut(250);
                                Swal.fire({
                                    html: "No puede grabar envíos con salida en Sábado."
                                });
                                return false;
                            }

                            if (diaSemana == 7 && grabarDomingo == "N") {
                                $("#cargando").fadeOut(250);
                                Swal.fire({
                                    html: "No puede grabar envíos con salida en Domingo."
                                });
                                return false;
                            }
                        }

                        //CAPTURO LOS ORIGENES
                        var parametros = {
                            "uid": "<?php echo $uid; ?>"
                        };

                        if (id_origen != undefined) {
                            //el origen genera recogida!
                            if (parseInt(genera_recogida) == 1) {
                                //Nos aseguramos que tiene fecha y hora, sino, volvemos a sacar el popup.
                                if ($("#nuevo_envio_formulario_fecha_masivo").val() == "" || $("#nuevo_envio_formulario_fecha_masivo").val() == undefined) {
                                    setTimeout(() => {
                                        $("#cargando").hide();
                                    }, 150);
                                    Swal.fire({
                                        text: "Es obligatorio indicar fecha y hora.",
                                        onClose: verHorarioRecogida_masivo
                                    });
                                } else {
                                    //si hay fecha hora, continuamos.
                                    //PRFP-25
                                    //hacemos split por que viene fecha hora.
                                    fecha = $("#nuevo_envio_formulario_fecha_masivo").val().split(" ")[0];
                                    var pedidos_imprimir = new Array();
                                    var errores = "";
                                    var idRecogidaGLS = [];

                                    //para quitar caracteres extraños que vienen en el telefono (caracteres no visibles)
                                    var re = /[\0-\x1F\x7F-\x9F\xAD\u0378\u0379\u037F-\u0383\u038B\u038D\u03A2\u0528-\u0530\u0557\u0558\u0560\u0588\u058B-\u058E\u0590\u05C8-\u05CF\u05EB-\u05EF\u05F5-\u0605\u061C\u061D\u06DD\u070E\u070F\u074B\u074C\u07B2-\u07BF\u07FB-\u07FF\u082E\u082F\u083F\u085C\u085D\u085F-\u089F\u08A1\u08AD-\u08E3\u08FF\u0978\u0980\u0984\u098D\u098E\u0991\u0992\u09A9\u09B1\u09B3-\u09B5\u09BA\u09BB\u09C5\u09C6\u09C9\u09CA\u09CF-\u09D6\u09D8-\u09DB\u09DE\u09E4\u09E5\u09FC-\u0A00\u0A04\u0A0B-\u0A0E\u0A11\u0A12\u0A29\u0A31\u0A34\u0A37\u0A3A\u0A3B\u0A3D\u0A43-\u0A46\u0A49\u0A4A\u0A4E-\u0A50\u0A52-\u0A58\u0A5D\u0A5F-\u0A65\u0A76-\u0A80\u0A84\u0A8E\u0A92\u0AA9\u0AB1\u0AB4\u0ABA\u0ABB\u0AC6\u0ACA\u0ACE\u0ACF\u0AD1-\u0ADF\u0AE4\u0AE5\u0AF2-\u0B00\u0B04\u0B0D\u0B0E\u0B11\u0B12\u0B29\u0B31\u0B34\u0B3A\u0B3B\u0B45\u0B46\u0B49\u0B4A\u0B4E-\u0B55\u0B58-\u0B5B\u0B5E\u0B64\u0B65\u0B78-\u0B81\u0B84\u0B8B-\u0B8D\u0B91\u0B96-\u0B98\u0B9B\u0B9D\u0BA0-\u0BA2\u0BA5-\u0BA7\u0BAB-\u0BAD\u0BBA-\u0BBD\u0BC3-\u0BC5\u0BC9\u0BCE\u0BCF\u0BD1-\u0BD6\u0BD8-\u0BE5\u0BFB-\u0C00\u0C04\u0C0D\u0C11\u0C29\u0C34\u0C3A-\u0C3C\u0C45\u0C49\u0C4E-\u0C54\u0C57\u0C5A-\u0C5F\u0C64\u0C65\u0C70-\u0C77\u0C80\u0C81\u0C84\u0C8D\u0C91\u0CA9\u0CB4\u0CBA\u0CBB\u0CC5\u0CC9\u0CCE-\u0CD4\u0CD7-\u0CDD\u0CDF\u0CE4\u0CE5\u0CF0\u0CF3-\u0D01\u0D04\u0D0D\u0D11\u0D3B\u0D3C\u0D45\u0D49\u0D4F-\u0D56\u0D58-\u0D5F\u0D64\u0D65\u0D76-\u0D78\u0D80\u0D81\u0D84\u0D97-\u0D99\u0DB2\u0DBC\u0DBE\u0DBF\u0DC7-\u0DC9\u0DCB-\u0DCE\u0DD5\u0DD7\u0DE0-\u0DF1\u0DF5-\u0E00\u0E3B-\u0E3E\u0E5C-\u0E80\u0E83\u0E85\u0E86\u0E89\u0E8B\u0E8C\u0E8E-\u0E93\u0E98\u0EA0\u0EA4\u0EA6\u0EA8\u0EA9\u0EAC\u0EBA\u0EBE\u0EBF\u0EC5\u0EC7\u0ECE\u0ECF\u0EDA\u0EDB\u0EE0-\u0EFF\u0F48\u0F6D-\u0F70\u0F98\u0FBD\u0FCD\u0FDB-\u0FFF\u10C6\u10C8-\u10CC\u10CE\u10CF\u1249\u124E\u124F\u1257\u1259\u125E\u125F\u1289\u128E\u128F\u12B1\u12B6\u12B7\u12BF\u12C1\u12C6\u12C7\u12D7\u1311\u1316\u1317\u135B\u135C\u137D-\u137F\u139A-\u139F\u13F5-\u13FF\u169D-\u169F\u16F1-\u16FF\u170D\u1715-\u171F\u1737-\u173F\u1754-\u175F\u176D\u1771\u1774-\u177F\u17DE\u17DF\u17EA-\u17EF\u17FA-\u17FF\u180F\u181A-\u181F\u1878-\u187F\u18AB-\u18AF\u18F6-\u18FF\u191D-\u191F\u192C-\u192F\u193C-\u193F\u1941-\u1943\u196E\u196F\u1975-\u197F\u19AC-\u19AF\u19CA-\u19CF\u19DB-\u19DD\u1A1C\u1A1D\u1A5F\u1A7D\u1A7E\u1A8A-\u1A8F\u1A9A-\u1A9F\u1AAE-\u1AFF\u1B4C-\u1B4F\u1B7D-\u1B7F\u1BF4-\u1BFB\u1C38-\u1C3A\u1C4A-\u1C4C\u1C80-\u1CBF\u1CC8-\u1CCF\u1CF7-\u1CFF\u1DE7-\u1DFB\u1F16\u1F17\u1F1E\u1F1F\u1F46\u1F47\u1F4E\u1F4F\u1F58\u1F5A\u1F5C\u1F5E\u1F7E\u1F7F\u1FB5\u1FC5\u1FD4\u1FD5\u1FDC\u1FF0\u1FF1\u1FF5\u1FFF\u200B-\u200F\u202A-\u202E\u2060-\u206F\u2072\u2073\u208F\u209D-\u209F\u20BB-\u20CF\u20F1-\u20FF\u218A-\u218F\u23F4-\u23FF\u2427-\u243F\u244B-\u245F\u2700\u2B4D-\u2B4F\u2B5A-\u2BFF\u2C2F\u2C5F\u2CF4-\u2CF8\u2D26\u2D28-\u2D2C\u2D2E\u2D2F\u2D68-\u2D6E\u2D71-\u2D7E\u2D97-\u2D9F\u2DA7\u2DAF\u2DB7\u2DBF\u2DC7\u2DCF\u2DD7\u2DDF\u2E3C-\u2E7F\u2E9A\u2EF4-\u2EFF\u2FD6-\u2FEF\u2FFC-\u2FFF\u3040\u3097\u3098\u3100-\u3104\u312E-\u3130\u318F\u31BB-\u31BF\u31E4-\u31EF\u321F\u32FF\u4DB6-\u4DBF\u9FCD-\u9FFF\uA48D-\uA48F\uA4C7-\uA4CF\uA62C-\uA63F\uA698-\uA69E\uA6F8-\uA6FF\uA78F\uA794-\uA79F\uA7AB-\uA7F7\uA82C-\uA82F\uA83A-\uA83F\uA878-\uA87F\uA8C5-\uA8CD\uA8DA-\uA8DF\uA8FC-\uA8FF\uA954-\uA95E\uA97D-\uA97F\uA9CE\uA9DA-\uA9DD\uA9E0-\uA9FF\uAA37-\uAA3F\uAA4E\uAA4F\uAA5A\uAA5B\uAA7C-\uAA7F\uAAC3-\uAADA\uAAF7-\uAB00\uAB07\uAB08\uAB0F\uAB10\uAB17-\uAB1F\uAB27\uAB2F-\uABBF\uABEE\uABEF\uABFA-\uABFF\uD7A4-\uD7AF\uD7C7-\uD7CA\uD7FC-\uF8FF\uFA6E\uFA6F\uFADA-\uFAFF\uFB07-\uFB12\uFB18-\uFB1C\uFB37\uFB3D\uFB3F\uFB42\uFB45\uFBC2-\uFBD2\uFD40-\uFD4F\uFD90\uFD91\uFDC8-\uFDEF\uFDFE\uFDFF\uFE1A-\uFE1F\uFE27-\uFE2F\uFE53\uFE67\uFE6C-\uFE6F\uFE75\uFEFD-\uFF00\uFFBF-\uFFC1\uFFC8\uFFC9\uFFD0\uFFD1\uFFD8\uFFD9\uFFDD-\uFFDF\uFFE7\uFFEF-\uFFFB\uFFFE\uFFFF]/g;

                                    //recorremos el array de pedidos seleccionados
                                    for (i = 0; i < pedidos_seleccionados.length; i++) {
                                        id_order = pedidos_seleccionados[i][0];
                                        idTienda = pedidos_seleccionados[i][1];

                                        var parametros = {
                                            "id": id_order,
                                            "idTienda": idTienda
                                        };

                                        $.ajax({
                                            data: parametros,
                                            url: 'config_ecommerce.php?tipo=json_pedido',
                                            type: 'post',
                                            dataType: 'json',
                                            async: false,
                                            success: function (response) {
                                                referencia = response[0];
                                                destinatario = response[1];
                                                direccion = response[2];
                                                cp = response[3];
                                                poblacion = response[4];
                                                telefono = response[5];
                                                movil = response[6];
                                                email = response[7];
                                                pais = response[8];
                                                servicio = response[11];
                                                tipo_tienda = response[17];

                                                var peso = response[12];
                                                var bultos = response[13];
                                                var followup_email = response[14];
                                                var followup_sms = response[15];

                                                if (followup_email == 1) {
                                                    followup_email = true;
                                                } else {
                                                    followup_email = false;
                                                }

                                                if (followup_sms == 1) {
                                                    followup_sms = true;
                                                } else {
                                                    followup_sms = false;
                                                }

                                                var retorno = false
                                                var importe_reembolso = 0;
                                                var observaciones = response[27];
                                                var contrareembolso = response[26];
                                                //PRFP-25
                                                //asignamos valor a la variable de la agencia
                                                aDestino = response[31];
                                                //asignamos valor a la variable de los kms
                                                kmsDestino = response[32];

                                                if (pais.toUpperCase() == "ES" && contrareembolso == true) {
                                                    importe_reembolso = response[9];
                                                }

                                                //conversiones para la grabacion de la recogida
                                                if (pais.toUpperCase() == "ES") {
                                                    pais = "ESPAÑA";
                                                } else if (pais.toUpperCase() == "PT") {
                                                    pais = "PORTUGAL";
                                                }


                                                //Primero se intenta grabar en GLS
                                                //despues se graba en Impackta
                                                var params = {
                                                    "remitente": datosDireccionOrigenSeleccionada.nombre,
                                                    "cpOrigen": datosDireccionOrigenSeleccionada.cp,
                                                    "poblacionOrigen": datosDireccionOrigenSeleccionada.poblacion,
                                                    "direccionOrigen": datosDireccionOrigenSeleccionada.direccion,
                                                    "telefonoOrigen": datosDireccionOrigenSeleccionada.telefono.replace(re, ""),
                                                    "emailOrigen": datosDireccionOrigenSeleccionada.email,
                                                    "personaContacto": datosDireccionOrigenSeleccionada.nombre,
                                                    "observacionesRecogida": "",

                                                    "destinatario": destinatario,
                                                    "cpDestino": cp,
                                                    "poblacionDestino": poblacion,
                                                    "direccionDestino": direccion,
                                                    "telefonoDestino": telefono.replace(re, ""),
                                                    "movilDestino": telefono,
                                                    "emailDestino": email,
                                                    "observacionesEnvio": observaciones,

                                                    "servicio": servicio,
                                                    "departamento": nuevoEnvioDepartamento,
                                                    "referencia": referencia,
                                                    "reembolso": importe_reembolso,
                                                    "retorno": retorno,
                                                    "sabado": false,
                                                    "albaran_cliente": false,
                                                    "aviso_sms": false,
                                                    "email_destino": false,
                                                    "email_origen": false,
                                                    "vehiculo": 3,
                                                    "bultos": bultos,
                                                    "peso": peso,

                                                    "desde11": desdeRecogidaEcommerce.split(":")[0],
                                                    "desde12": desdeRecogidaEcommerce.split(":")[1],
                                                    "hasta11": hastaRecogidaEcommerce.split(":")[0],
                                                    "hasta12": hastaRecogidaEcommerce.split(":")[1],
                                                    "desde21": "",
                                                    "desde22": "",
                                                    "hasta21": "",
                                                    "hasta22": "",
                                                    "dia": fecha.split("/")[0],
                                                    "mes": fecha.split("/")[1],
                                                    "ano": fecha.split("/")[2],

                                                    "aOrigen": datosDireccionOrigenSeleccionada.agenciaOrigen,
                                                    "kmsOrigen": tieneKMS,
                                                    "aDestino": aDestino,
                                                    "kmsDestino": kmsDestino,
                                                    "ruta": "6",
                                                    "paisOrigen": pais,
                                                    "paisDestino": datosDireccionOrigenSeleccionada.pais,

                                                    "etiquetas": JSON.stringify(nuevoEnvioEtiquetas),
                                                    "kmsrecogida": avisoCargoKmRecogidaEcommerce
                                                };

                                                //envio masivo, comprobamos la hora por cada grabacion.
                                                var date;
                                                $.ajax({
                                                    'async': false,
                                                    'type': "POST",
                                                    'global': false,
                                                    'dataType': 'html',
                                                    'url': "config_ecommerce.php?tipo=getHora",
                                                    'success': function (data) {
                                                        date = new Date(data);
                                                    }
                                                });

                                                let day = date.getDate();
                                                let month = parseInt(date.getMonth()) + 1;
                                                let year = date.getFullYear();
                                                var hour = parseInt(date.getHours()); //0-23
                                                var minutes = parseInt(date.getMinutes()); //0-59

                                                if (((hour > 12) || (hour == 12 && minutes > 30)) && esParaHoy(day, month - 1, year)) {
                                                    params["AdeudoFueraZona"] = 1;
                                                }

                                                $.ajax({
                                                    data: params,
                                                    url: 'nueva_recogida.php',
                                                    type: 'post',
                                                    async: false,
                                                    dataType: 'json',
                                                    success: function (response) {
                                                        //console.log("recogida guardada", response[0]);
                                                        var seguir = false;
                                                        var idRecogida = response[0];
                                                        if (response[1] != "") {
                                                            idRecogidaGLS.push(response[1]);
                                                        }

                                                        if (idRecogida != "") {
                                                            var t = [];
                                                            t.push(idRecogida);
                                                            t.push(idTienda);
                                                            t.push(pedidos_seleccionados[i][2]);
                                                            pedidos_imprimir.push(t);
                                                            seguir = true;
                                                        } else {
                                                            errores += "<br>El pedido con referencia " + referencia + " no se ha podido enviar."
                                                        }
                                                        if (seguir) {
                                                            //PRFP-25
                                                            //llamamos al metodo de actulizacion la informacion del ecommerce
                                                            var datos = {
                                                                "tipo_tienda": pedidos_seleccionados[i][2],
                                                                "id_order": id_order,
                                                                "id_tienda": idTienda
                                                            }
                                                            $.ajax({
                                                                data: datos,
                                                                async: false,
                                                                dataType: 'json',
                                                                url: 'config_ecommerce.php?tipo=actualizar_tracking_en_ecommerce',
                                                                type: 'post',
                                                                success: function (response) {
                                                                    //console.log("informacion actualizada");
                                                                    //guardamos datos en la tabla de ecommerce.
                                                                    var data = {
                                                                        "idRecogida": idRecogida,
                                                                        "idEcommerce": id_order,
                                                                        "idTienda": idTienda,
                                                                        "etiquetas": JSON.stringify(nuevoEnvioEtiquetas),
                                                                    }
                                                                    $.ajax({
                                                                        data: data,
                                                                        async: false,
                                                                        dataType: 'json',
                                                                        url: 'controller/grabar_recogida.php',
                                                                        type: 'post',
                                                                        success: function (response) {
                                                                            //console.log("registro insertado recogidas ecommerce.");
                                                                            nuevoEnvioEtiquetas = [];
                                                                        }
                                                                    });
                                                                }
                                                            });
                                                        }
                                                    }
                                                });
                                            }
                                        });
                                    }
                                    if (errores != '') {
                                        Swal.fire({
                                            text: errores
                                        });
                                    }
                                    pedidos_seleccionados = new Array();
                                    for (i = 0; i < pedidos_imprimir.length; i++) {
                                        pedidos_seleccionados.push(pedidos_imprimir[i]);
                                    }

                                    if (ecommerce[tipo_tienda][idTienda].imprimir = 1) {
                                        if (idRecogidaGLS.length > 0) {
                                            imprimir_etiquetas_masivas_con_recogida(idRecogidaGLS);
                                        }
                                    }

                                    $("#nuevo_envio_formulario_fecha_masivo").val("");
                                    $('#ventana_grabar_envio_masivo').fadeOut(300);
                                    $('#sombra').fadeOut(100);
                                    $('#cargando').fadeOut(100);
                                    cargar_pedidos(true);
                                }
                            } else {
                                //envio normal
                                var errores = '';
                                var pedidos_imprimir = new Array();

                                for (i = 0; i < datosEnviosGenerar.length; i++) {
                                    let idLlamada = 0;
                                    var params = {
                                        "servicio": datosEnviosGenerar[i].servicio,
                                        "fecha": $("#nuevo_envio_formulario_fecha_masivo").val(),
                                        "idOrigen": id_origen
                                    };
                                    $.ajax({
                                        data: params,
                                        url: 'comprobar_llamada.php',
                                        type: 'post',
                                        success: function (response) {
                                            if (response[0] == true) {
                                                idLlamada = response[1];
                                            }
                                        },
                                        dataType: 'json'
                                    })
                                    var parametros = {
                                        "uid": "<?php echo $uid; ?>",
                                        "id_order": datosEnviosGenerar[i].id_order,
                                        "referencia": datosEnviosGenerar[i].referencia,
                                        "destinatario": datosEnviosGenerar[i].destinatario,
                                        "direccion": datosEnviosGenerar[i].direccion,
                                        "cp": datosEnviosGenerar[i].cp,
                                        "poblacion": datosEnviosGenerar[i].poblacion,
                                        "telefono": datosEnviosGenerar[i].telefono,
                                        "movil": datosEnviosGenerar[i].movil,
                                        "email": datosEnviosGenerar[i].email,
                                        "pais": datosEnviosGenerar[i].pais,
                                        "retorno": datosEnviosGenerar[i].retorno,
                                        "reembolso": datosEnviosGenerar[i].importe_reembolso,
                                        "peso": datosEnviosGenerar[i].peso,
                                        "bultos": datosEnviosGenerar[i].bultos,
                                        "servicio": datosEnviosGenerar[i].servicio,
                                        "observaciones": datosEnviosGenerar[i].observaciones,
                                        "id_origen": id_origen,
                                        "followup_email": datosEnviosGenerar[i].followup_email,
                                        "followup_sms": datosEnviosGenerar[i].followup_sms,
                                        "idTienda": datosEnviosGenerar[i].idTienda,
                                        "fechaEnvio": $("#nuevo_envio_formulario_fecha_masivo").val()
                                    };



                                    $.ajax({
                                        data: parametros,
                                        url: 'controller/grabar_envio.php',
                                        type: 'post',
                                        async: false,
                                        success: function (response) {
                                            //console.log(response);

                                            if (response[0] == false) {
                                                errores += response[1] + "<br/>";
                                            } else {

                                                //AÑADO EN EL ARRAY DE ETIQUETAS A IMPRIMIR
                                                var p = new Array();

                                                p.push(datosEnviosGenerar[i].id_order);
                                                p.push(datosEnviosGenerar[i].idTienda);
                                                p.push(datosEnviosGenerar[i].tipo_tienda);

                                                pedidos_imprimir.push(p);


                                                //ACTUALIZO EL ESTADO Y EL NUMERO DE ALBARAN                            
                                                var serviciocompleto = response[2];

                                                var parametros = {
                                                    "id": datosEnviosGenerar[i].id_order,
                                                    "serviciocompleto": serviciocompleto,
                                                    "idTienda": datosEnviosGenerar[i].idTienda
                                                };

                                                $.ajax({
                                                    data: parametros,
                                                    url: 'config_ecommerce.php?tipo=actualizar_tracking',
                                                    type: 'post',
                                                    async: false,
                                                    success: function (response) {
                                                        console.log("viene response", response);
                                                    }
                                                });
                                            }

                                        },
                                        dataType: "json"
                                    });
                                    console.log(i, "/", datosEnviosGenerar.length);
                                }

                                if (errores != '') {
                                    $("#cargando").hide();
                                    Swal.fire({
                                        html: errores
                                    });
                                } else {
                                    pedidos_seleccionados = new Array();
                                    for (i = 0; i < pedidos_imprimir.length; i++) {
                                        pedidos_seleccionados.push(pedidos_imprimir[i]);
                                    }

                                    if (ecommerce[pedidos_imprimir[0][2]][pedidos_imprimir[0][1]].imprimir = 1) {
                                        imprimir_etiquetas_masivas(true);
                                    }

                                    $("#ventana_grabar_envio_masivo").hide();
                                    cargar_pedidos(true);
                                    $('#sombra').fadeOut(100);
                                    $('#cargando').fadeOut(100);
                                }
                            }
                        } else {
                            $('#cargando').fadeOut(100);
                            $('#sombra').fadeOut(100);
                            Swal.fire({
                                text: "No tiene direccines de origen configuradas"
                            });
                        }
                    }
                }
            });
        }





        function marcar_todos(estado) {

            pedidos_seleccionados = new Array();

            $('.checkbox_pedido').each(function () {
                this.checked = estado;

                if (estado == true) {
                    p = new Array();

                    p.push($(this).attr('id_order'));
                    p.push($(this).attr('id_ecommerce'));
                    p.push($(this).attr('tipo_tienda'));

                    var hash = {};
                    for (var i = 0; i < pedidos_seleccionados.length; i += 1) {
                        hash[pedidos_seleccionados[i]] = i;
                    }

                    var val = p;
                    var duplicado;
                    if (hash.hasOwnProperty(val)) {
                        duplicado = (hash[val]);
                    }
                    if (duplicado == undefined) {
                        pedidos_seleccionados.push(p);
                    }
                }
            });

            if (estado == true) {
                document.getElementById('boton_enviar_masivo').disabled = false;
                document.getElementById('boton_etiqueta_masiva').disabled = false;
            } else {
                document.getElementById('boton_enviar_masivo').disabled = true;
                document.getElementById('boton_etiqueta_masiva').disabled = true;
            }
        }
    </script>

</head>

<body>

    <!-- APLI MASIVO-->
    <!-- PRFP-14 -->
    <div class="ventana" id="ventana_apli_masivo"
        style="width:300px; height:450px; margin-left:-150px; margin-top:-225px; padding:15px;">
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

    <!-- PRFP-12 -> PRFP-26 -->
    <!-- mostrar horario de recogida -->
    <!-- SELECCIONAR HORARIO RECOGIDA -->
    <div class="ventana" id="ventana_seleccion_horario"
        style="width:400px; margin-left:-200px; margin-top:-275px; padding:15px; ">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">¿Cuando recogemos?</div>
            <div class="ventana_close" onClick="$('#ventana_seleccion_horario').fadeOut(300);
    $('#sombra2').delay(300);
    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>

        </div>
        <input type="hidden" name="nueva_recogida_origen" id="nueva_recogida_origen" />
        <div style="float:left; width:100%; margin-bottom:35px;">Indícanos fecha y franja horaria para recoger la
            mercancía</div>
        <div id="mostrar_calendario" style="float:left; width:100%; height: 280px;"></div>
        <div style="float:left; width:100%; margin-top:-25px;font-weight: 900;">
            <!-- <span id="avisoTextoKM" style="float:left; margin-top: 7px;">Indica un margen mínimo de 2 horas entre las 09:00 y las 19:00</span> -->
        </div>
        <div style="float:left; margin-left:10px; width:100%; margin-top:30px;">
            <div style="float:left; margin-top: 7px;">Horario</div>
            <!-- PRFP-26 -->
            <div style="float: right;">
                <select id="selectSeleccionHorario" class="select"
                    style="width: 150px;margin-right: 150px;border: 1px solid #00C0F3;">

                </select>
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
        <div style="float:left;width: 100%;">
            <div id="div_avisos_ecommerce_recogida"
                style="background-color: #FFC900; color: white; display:none;float: left;padding: 10px;margin-top: 15px;">

            </div>
        </div>
        <div style="float:left;width: 100%;">
            <div id="div_avisos_cargos_ecommerce_recogida" class="avisoCargo"
                style="background-color: #FFC900; color: white; display:none;float: left;padding: 10px;margin-top: 15px;">

            </div>
        </div>
        <button id="boton_confirmar_recogida" class="boton" style="float:right; margin-top: 30px; margin-right:1px;"
            onClick="guardaFechaHora(1);">Confirmar</button>
        <button id="boton_confirmar_recogida_formulario" class="boton"
            style="float:right; margin-top: 30px; margin-right:1px;" onClick="guardaFechaHora(2);">Confirmar</button>
    </div>

    <!-- AC-22/AC-71 -->
    <div class="ventana" id="ventana_nueva_llamada"
        style="width:400px; height:310px; margin-left:-200px; margin-top:-165px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">¿Cuando recogemos?</div>
            <div class="ventana_close"
                onClick="$('#ventana_nueva_llamada').fadeOut(300);$('#ventana_grabar_envio').css('z-index', '9999');$('#cargando').hide();nuevoEnvioEtiquetas = [];$('#nueva_direccion_etiquetas_listado3').html('');">
                <img src="img/close.png" width="20" height="20" />
            </div>
        </div>

        <div style="float:left">Elige una franja horaria, pasaremos a buscar tus envíos durante la hora que selecciones
        </div>
        <div id="nueva_llamada_horarios" style="float:left; width:100%; margin-top:20px;"></div>
        <textarea style="width:377px; margin-top:20px" name="nueva_llamada_observaciones"
            id="nueva_llamada_observaciones" cols="45" rows="5" placeholder="Observaciones"></textarea>

        <button id="botonConfirmarHorario" class="boton" style="float:right; margin-top: 20px; margin-right:1px;"
            onClick="grabar_envio_paso_3()">Confirmar</button>
    </div>

    <!-- AC-22/AC-68 -->
    <div class="ventana" id="ventana_departamentos"
        style="width:600px; height:350px; margin-left:-300px; margin-top:-175px; padding:15px; ">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Departamentos</div>
            <div class="ventana_close" onClick="
                $('#ventana_departamentos').fadeOut(300);
                $('#sombra').css('z-index', '3');">
                <img src="img/close.png" width="20" height="20" />
            </div>
        </div>
        <div id="mostrar_departamentos" style="float:left; width:100%"></div>
    </div>


    <!-- PRFP-26 -->
    <!-- GRABAR ENVIO MASIVO -->
    <div class="ventana" id="ventana_grabar_envio_masivo"
        style="width:500px; margin-left:-250px; top:120px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Grabar envío</div>
            <div class="ventana_close"
                onclick="$('#ventana_grabar_envio_masivo').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);nuevoEnvioEtiquetas = [];$('#nueva_direccion_etiquetas_listado3').html('');"><img
                    src="img/close.png" width="20" height="20" /></div>
        </div>
        <div id="direcciones_origen_masivo"
            style="float:left; width: calc(100% + 15px); max-height: 248px; overflow-y: auto;"></div>
        <div style="float: left; width: 100%;">
            <div id="labelFechaMasivo" style="float: left;margin-top: 6px;">Fecha y hora</div><input class="input_fecha"
                type="text" placeholder="Seleccione fecha y hora" name="nuevo_envio_formulario_fecha_masivo"
                id="nuevo_envio_formulario_fecha_masivo" style="width:250px; float:left; margin-left: 27px;"
                readonly="readonly" style="cursor: pointer" onclick="verHorarioRecogida_masivo();" />
        </div>
        <div id="div_avisos_ecommerce_recogida_formulario_masivo"
            style="float: left; width: 96%;background-color: rgb(255, 201, 0);color: white;float: left;padding: 10px;margin-top: 15px; display: none;">
        </div>
        <div id="div_avisos_cargos_ecommerce_recogida_formulario_masivo"
            style="float: left; width: 96%;background-color: rgb(255, 201, 0);color: white;float: left;padding: 10px;margin-top: 15px; display: none;">
        </div>
        <button class="boton" style="float: right; margin-top: 20px;"
            onclick="grabar_envios_masivos();">Aceptar</button>
    </div>

    <!-- GRABAR ENVIO -->
    <div class="ventana" id="ventana_grabar_envio" style="width:500px; margin-left:-250px; top:120px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Grabar envío</div>
            <div class="ventana_close"
                onclick="$('#ventana_grabar_envio').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);nuevoEnvioEtiquetas = [];$('#nueva_direccion_etiquetas_listado3').html('');"><img
                    src="img/close.png" width="20" height="20" /></div>
        </div>


        <div id="direcciones_origen" style="float:left; width: calc(100% + 15px);max-height: 248px;overflow: auto;">
        </div>



        <div style="float:left; width: 100%;">
            <div style="float:left; margin-top: 7px;">Número de bultos</div>
            <input class="input solo_numeros" type="number" name="nuevo_envio_bultos" id="nuevo_envio_bultos" min="1"
                style="width:70px; float:left; margin-left: 15px;" value="1" autocomplete="nope" />

            <div style="float:left; margin-top: 7px; margin-left: 20px;">Peso total</div>
            <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_peso" id="nuevo_envio_peso"
                min="1" step="any" style="width:70px; float:left; margin-left: 10px;" value="1" autocomplete="nope" />
        </div>

        <!-- AC-22/AC-68 -->
        <div style="float:left; width: 100%; margin-top: 10px;">
            <div style="float:left; margin-top: 7px;">Departamento</div>

            <input class="input_buscar" style="width: 130px; margin-left: 37px; float: left;font-size: 12px;"
                type="text" name="nuevo_envio_formulario_departamento_nombre"
                id="nuevo_envio_formulario_departamento_nombre" <?php if ($_SESSION["idDepartamento"] != '') { ?>
                    disabled="disabled" <?php } ?> onKeyDown="
                if (event.keyCode == 9) {
                    document.getElementById('listado_formulario_buscar_departamento').style.display = 'none';
                }" onKeyup="
                if (event.keyCode == 13) {
                    document.getElementById('nuevo_envio_formulario_referencia').focus();
                } else if (event.keyCode == 8) {
                    nuevoEnvioDepartamento = '';
                    buscar_departamento(this.value, 'listado_formulario_buscar_departamento');
                } else {
                    buscar_departamento(this.value, 'listado_formulario_buscar_departamento')
                }" onBlur="
                if (nuevoEnvioDepartamento == '') {
                    document.getElementById('nuevo_envio_formulario_departamento_nombre').value = '';
                }" />

            <div onMouseMove="mostrar_title('Departamentos', event.pageY, event.pageX)" onMouseOut="ocultar_title();"
                style="float:left; margin-top:7px; margin-left:10px; cursor:pointer;" onClick="
            if (departamentoLigado == '') {
                abrir_departamentos('listado_formulario_buscar_departamento');
            }">
                <img src="img/listado.png" width="15" height="13" />
            </div>
            <div id="listado_formulario_buscar_departamento" class="listado_busquedas"
                style="float:left; width: 150px; margin-top: 50px; max-height: 366px; overflow: auto;margin-left: 20px;">
            </div>

            <input class="input_fecha" type="text" name="nuevo_envio_formulario_fecha" id="nuevo_envio_formulario_fecha"
                style="width:145px; float:left; margin-left: 27px;" value="<?php echo $hoy; ?>"
                onChange="document.getElementById('nuevo_envio_observaciones').focus();" readonly="readonly"
                style="cursor: pointer" />
        </div>

        <div style="float:left; width: 100%; margin-top: 10px;">
            <div style="float:left; margin-top: 7px;">Observaciones</div>
            <input class="input" type="text" name="nuevo_envio_observaciones" id="nuevo_envio_observaciones"
                maxlength="100" style="width:350px; float:left; margin-left: 34px;" />
        </div>

        <div style="float:left; width: 100%; margin-top: 10px;">
            <div style="float:left; margin-top: 7px;">Tags</div>
            <input autocomplete="nope" class="input_nuevo" type="text" name="nueva_direccion_etiquetas3"
                id="nueva_direccion_etiquetas3" placeholder="Tags" style="width:70px; float:left; margin-left: 97px;"
                onKeyUp="
                if (event.keyCode == 13) {
                    nueva_etiqueta(this.value, 'listado_nueva_direccion_etiqueta3');
                } else {
                    buscar_etiqueta(this.value, 'listado_nueva_direccion_etiqueta3');
                }" onKeyDown="
                if (event.keyCode == 13) {
                    seleccionarEtiqueta('listado_nueva_direccion_etiqueta3');
                }" />
            <div id="listado_nueva_direccion_etiqueta3" class="listado_busquedas"
                style="float:left; width: 210px; margin-top: 30px; max-height: 160px; overflow: auto; margin-left: 124px;">
            </div>
            <div id="nueva_direccion_etiquetas_listado3"
                style="float:left; width:53%; height:30px; overflow:auto; margin-top:5px;margin-left:5px;"></div>
        </div>


        <div style="float:left; width: 100%; margin-top: 10px;">
            <div id="div_retorno" style="float:left; margin-right: 50px;">
                <div style="float:left; margin-top: 7px;">Retorno</div>
                <input type="checkbox" name="nuevo_envio_retorno" id="nuevo_envio_retorno"
                    style="float:left; margin-left: 78px; width: 20px;" />
            </div>



            <div style="float:left;">
                <div style="float:left; margin-top: 7px;">Followup email</div>
                <input type="checkbox" name="followup_email" id="followup_email"
                    style="width:20px; float: left; margin-left: 14px;" />

                <div style="float:left; margin-top: 7px; margin-left: 50px;">Followup SMS</div>
                <input type="checkbox" name="followup_sms" id="followup_sms"
                    style="width:20px; float: left; margin-left: 14px;" />
            </div>
        </div>



        <div id="div_reembolso" style="float:left; width: 100%; margin-top: 10px;">
            <div style="float:left; margin-top: 8px;">Reembolso</div>
            <input type="checkbox" name="nuevo_envio_reembolso" id="nuevo_envio_reembolso"
                style="float:left; margin-left: 57px; width: 20px;" onchange="if (this.checked) {
                            document.getElementById('nuevo_envio_reembolso_importe').disabled = false;
                        } else {
                            document.getElementById('nuevo_envio_reembolso_importe').disabled = true;
                        }" />
            <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_reembolso_importe"
                id="nuevo_envio_reembolso_importe" min="0" step="any" style="width:70px; float:left; margin-left: 10px;"
                autocomplete="nope" disabled />
            <div id="nuevo_envio_forma_pago" style="float:left; margin-top: 7px; width: 240px;    margin-left: 10px;">
            </div>
        </div>

        <div>
            <div id="div_avisos_ecommerce_recogida_formulario"
                style="background-color: #FFC900; color: white; display:none;float: left;padding: 10px;margin-top: 15px;">
            </div>
            <div id="div_avisos_cargos_ecommerce_recogida_formulario"
                style="background-color: #FFC900; color: white; display:none;float: left;padding: 10px;margin-top: 15px;">
            </div>
        </div>
        <button class="boton" style="float: right; margin-top: 20px;" onclick="grabar_envio();">Aceptar</button>
    </div>




    <!-- GRABAR SALIDA -->
    <div class="ventana" id="ventana_grabar_salida" style="width:500px; margin-left:-250px; top:120px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Grabar salida</div>
            <div class="ventana_close" onclick="$('#ventana_grabar_salida').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>


        <div style="float:left; width: 100%; margin-top: 10px;">
            <div style="float:left; margin-top: 7px;">Observaciones</div>
            <input class="input" type="text" name="nueva_salida_observaciones" id="nueva_salida_observaciones"
                maxlength="100" style="width:350px; float:left; margin-left: 34px;" />
        </div>


        <div style="float:left; width: 100%; margin-top: 10px;">
            <div id="div_retorno" style="float:left; margin-right: 50px;">
                <div style="float:left; margin-top: 7px;">Retorno</div>
                <input type="checkbox" name="nueva_salida_retorno" id="nueva_salida_retorno"
                    style="float:left; margin-left: 78px; width: 20px;" />
            </div>



            <div style="float:left;">
                <div style="float:left; margin-top: 7px;">Followup email</div>
                <input type="checkbox" name="nueva_salida_followup_email" id="nueva_salida_followup_email"
                    style="width:20px; float: left; margin-left: 14px;" />

                <div style="float:left; margin-top: 7px; margin-left: 50px;">Followup SMS</div>
                <input type="checkbox" name="nueva_salida_followup_sms" id="nueva_salida_followup_sms"
                    style="width:20px; float: left; margin-left: 14px;" />
            </div>
        </div>



        <div id="div_reembolso" style="float:left; width: 100%; margin-top: 10px;">
            <div style="float:left; margin-top: 8px;">Reembolso</div>
            <input type="checkbox" name="nueva_salida_reembolso" id="nueva_salida_reembolso"
                style="float:left; margin-left: 57px; width: 20px;" onchange="if (this.checked) {
                            document.getElementById('nueva_salida_reembolso_importe').disabled = false;
                        } else {
                            document.getElementById('nueva_salida_reembolso_importe').disabled = true;
                        }" />
            <input class="input solo_numeros_decimales" type="number" name="nueva_salida_reembolso_importe"
                id="nueva_salida_reembolso_importe" min="0" step="any"
                style="width:70px; float:left; margin-left: 10px;" autocomplete="nope" disabled />
            <div id="nueva_salida_forma_pago" style="float:left; margin-top: 7px; width: 240px;    margin-left: 10px;">
            </div>
        </div>


        <div style="float:left; width:100%; height:1px; background:#c8c9cb; margin-bottom:9px;  margin-top:9px;"></div>
        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:10px; margin-bottom:5px;">
            <div style="float:left">Contenido</div>
        </div>

        <div id="div_contenido_pedido" style="float:left; width: 100%; max-height: 300px; overflow: auto;"></div>



        <button id="boton_grabar_salida" class="boton" style="float: right; margin-top: 20px;"
            onclick="grabar_salida();">Aceptar</button>
    </div>




    <!-- AC-22/AC-46 -->
    <!-- DETALLE PEDIDO -->
    <div class="ventana" id="ventana_detalle_pedido" style="width:500px; margin-left:-250px; top:120px; padding:15px;">
        <div style="float:left; width:100%">
            <!-- AC-22/AC-45 -->
            <!-- AC-119/AC-134 -->
            <div class="ventana_titulo">Detalle pedido</div>
            <div class="ventana_close" onclick="$('#ventana_detalle_pedido').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" />
            </div>
        </div>
        <div style="width:100%; float: left;">
            <div style="width: 30%;float: left;">
                <div style="width: 50%;float: left;margin-left: 25%;">
                    <img id="logo_tienda_detalle" style="width: 100%;" src="" alt="logo_tienda">
                </div>
                <div>
                    <div style="width: 100%;float: left;margin-top: 5px; text-align: center;"
                        id="nombre_tienda_detalle"></div>
                </div>
            </div>
            <div style="width: 20%;float: left;padding-left: 5%;padding-right: 5%;">
                <div style="width: 100%;float: left;" id="estado_tienda_detalle">

                </div>
            </div>
            <div style="width: 40%;float: right;">
                <div style="width: 100%;float: left;margin-bottom: 3px;" id="numero_pedido_detalle"></div>
                <div style="width: 100%;float: left;margin-bottom: 3px;" id="fecha_pedido_detalle"></div>
                <div style="width: 100%;float: left;margin-bottom: 3px;" id="pago_pedido_detalle"></div>
            </div>
        </div>
        <div id="div_contenido_detalle_pedido"
            style="float:left; width: 100%; max-height: 400px; overflow: auto; margin-bottom: 40px;"></div>
        <div style="width: 100%;float: left;">
            <div style="width: 50%;float: left;">
                <div style="width: 100%; float: left;">
                    <img src="img/resumen_destino.png" alt="img_destino">
                    <b style="font-size: 1.3em;">Destino</b>
                </div>
                <div style="width: 100%; float: left;" id="datos_destino_detalle"></div>
            </div>
            <div style="width: 45%;float: left;margin-left: 5%;">
                <div style="width: 100%; float: left;">
                    <img src="img/resumen_servicio.png" alt="img_destino">
                    <b style="font-size: 1.3em;">Servicio</b>
                </div>
                <div style="width: 100%; float: left;" id="datos_servicio_detalle"></div>
            </div>
        </div>
    </div>




    <!-- APLI -->
    <div class="ventana" id="ventana_apli"
        style="width:300px; height:450px; margin-left:-150px; margin-top:-225px; padding:15px;">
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

    <!-- APLI RECOGIDA-->
    <div class="ventana" id="ventana_apli_recogida"
        style="width:300px; height:450px; margin-left:-150px; margin-top:-225px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Etiqueta A4 (4etiq)</div>
            <div class="ventana_close" onclick="$('#ventana_apli_recogida').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>


        <div style="float: left; width: 100%">Selecciona donde empezará a imprimir las etiquetas</div>

        <div style="float: left; width: 100%; height: 355px; background: #FFF; margin-top: 20px;">
            <div class="etiqueta_apli" onclick="etiqueta_apli_recogida(1);">1</div>
            <div class="etiqueta_apli" onclick="etiqueta_apli_recogida(2);">2</div>
            <div class="etiqueta_apli" onclick="etiqueta_apli_recogida(3);">3</div>
            <div class="etiqueta_apli" onclick="etiqueta_apli_recogida(4);">4</div>
        </div>
    </div>





    <!-- ECOMMERCE -->
    <div class="ventana" id="ventana_ecommerce"
        style="width:400px; height:560px; margin-left:-200px; margin-top:-280px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Empieza ahora</div>
            <div class="ventana_close" onclick="$('#ventana_ecommerce').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div style="float:left; width:100%; font-weight: bold;">¿Qué tipos de tiendas o marketplace desea integrar?
        </div>


        <div style="float:left; width:100%; margin-top: 10px;">

            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_shopify" id="contacto_shopify" style="float: left;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Shopify</div>
            </div>


            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_prestashop" id="contacto_prestashop" style="float: left;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Prestashop</div>
            </div>


            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_woocommerce" id="contacto_woocommerce" style="float: left;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Woocommerce</div>
            </div>

        </div>


        <div style="float:left; width:100%;">

            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_amazon" id="contacto_amazon" style="float: left;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Amazon</div>
            </div>


            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_aliexpress" id="contacto_aliexpress" style="float: left;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Aliexpress</div>
            </div>


            <div style="float: left; width: 33%;">
                <input type="checkbox" name="contacto_ebay" id="contacto_ebay" style="float: left;" />
                <div style="float: left; margin-left: 10px; margin-top: 8px;">Ebay</div>
            </div>

        </div>


        <div style="float:left; font-weight: bold; width:100%; margin-top: 10px;">Versión</div>
        <input class="input" type="text" name="contacto_version" id="contacto_version"
            style="width:calc(100% - 22px); float:left; margin-top:5px;" />


        <div style="float:left; font-weight: bold; width:100%; margin-top: 10px;">Nombre</div>
        <input class="input" type="text" name="contacto_nombre" id="contacto_nombre"
            style="width:calc(100% - 22px); float:left; margin-top:5px;" />

        <div style="float:left; font-weight: bold; width:100%; margin-top: 10px;">Teléfono</div>
        <input class="input" type="text" name="contacto_telefono" id="contacto_telefono"
            style="width:calc(100% - 22px); float:left; margin-top:5px;" />

        <div style="float:left; font-weight: bold; width:100%; margin-top: 10px;">Email</div>
        <input class="input" type="text" name="contacto_email" id="contacto_email"
            style="width:calc(100% - 22px); float:left; margin-top:5px;" />


        <div style="float:left; font-weight: bold; width:100%; margin-top: 10px;">Email informático</div>
        <input class="input" type="text" name="contacto_informatico" id="contacto_informatico"
            style="width:calc(100% - 22px); float:left; margin-top:5px;" />



        <div style="float:left; width:100%; margin-top: 10px;">
            <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 20px;">¿Sabes realizar copias de
                seguridad?</div>
            <div class="onoffswitch">
                <input type="checkbox" style="display: none;" name="onoffswitch" class="onoffswitch-checkbox"
                    id="contacto_backup" />
                <label class="onoffswitch-label" for="contacto_backup">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>


        <div style="float:left; width:100%; margin-top: 10px;">
            <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 20px;">¿Sabes restaurar copias de
                seguridad?</div>
            <div class="onoffswitch">
                <input type="checkbox" style="display: none;" name="onoffswitch" class="onoffswitch-checkbox"
                    id="contacto_restore" />
                <label class="onoffswitch-label" for="contacto_restore">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>


        <button class="boton" style="float: right; margin-top: 20px;"
            onclick="enviar_contacto_ecommerce();">Enviar</button>
    </div>



    <div class="contenido">
        <div class="titulo_menu">Ecommerce</div>

        <div id="contratar_logistica"></div>


        <div class="xl" id="div_pedidos" style="min-height: calc(100vh - 286px);">
            <div class="titulo">
                <div style="float:left;">Pedidos</div>
                <div style="float:right; display:none">
                    <div style="float:left; cursor:pointer"><img src="img/info.png" width="20" height="20" /></div>
                </div>
            </div>

            <div class="subrayado_titulo"></div>



            <div id="div_filtros_botones" style="float: right;margin-left: 10px;">
                <!-- AC-22/AC-69 -->
                <!-- se oculta con CSS, por si alguna funcion llamara al boton. -->
                <button class="boton" style="float: right; margin-left: 10px; display: none;"
                    onclick="cargar_pedidos();">Buscar</button>
                <!-- AC-22/AC-47 -->
                <div onmousemove="mostrar_title('Enviar', event.pageY, event.pageX)" onmouseout="ocultar_title();"
                    id="boton_enviar_masivo" style="float: left; margin-left: 10px;cursor: pointer;margin-top:12px;"
                    onclick="abrir_grabar_envio_masivos();">
                    <img src="img/enviar2.png" alt="envios masivos">
                </div>
                <div onmousemove="mostrar_title('Imprimir etiquetas', event.pageY, event.pageX)"
                    onmouseout="ocultar_title();" id="boton_etiqueta_masiva"
                    style="float: left; margin-left: 10px;cursor: pointer;margin-top:12px;"
                    onclick="imprimir_etiquetas_masivas(false);">
                    <img src="img/etiquetas2.png" alt="etiquetas masivos">
                </div>
                <div onmousemove="mostrar_title('Exportar pdf', event.pageY, event.pageX)" onmouseout="ocultar_title();"
                    id="boton_exportar_pdf_masiva"
                    style="float: left; margin-left: 10px;cursor: pointer;margin-top:12px;"
                    onclick="exportar_pdf_masivas();">
                    <img src="img/manifiesto2.png" alt="pdf masivos">
                </div>
                <div onmousemove="mostrar_title('Exportar Excel', event.pageY, event.pageX)"
                    onmouseout="ocultar_title();" id="boton_excel_masiva"
                    style="float: left; margin-left: 10px;cursor: pointer;margin-top:12px;" onclick="excel_masivas();">
                    <img src="img/exportar.png" alt="excel masivos">
                </div>
                <div onmousemove="mostrar_title('Mas filtros', event.pageY, event.pageX)" onmouseout="ocultar_title();"
                    id="boton_filtros_masiva" style="float: left; margin-left: 10px;cursor: pointer;margin-top:12px;">
                    <img onclick="$('#albaranes_filtros').toggle();" src="img/filtros.png" alt="filtros">
                </div>
                <div id="albaranes_filtros"
                    style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; width:540px; height:325px; margin-left: -375px; margin-top: 30px; display:none">
                    <div style="float:left; width:255px; margin-top:28px; margin-left:9px;">

                        <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:8px;">
                            Situación:</div>
                        <div style="float:left; width:50%; margin-bottom:20px;">
                            <input style="display: none;" type="checkbox" name="checkbox_pedido_pendiente"
                                id="checkbox_pedido_pendiente" checked="checked" />
                            <label class="label_oscuro" style="width:95px;"
                                for="checkbox_pedido_pendiente">Pendiente</label>
                        </div>
                        <div style="float:left; width:50%; margin-bottom:20px;">
                            <input style="display: none;" type="checkbox" name="checkbox_pedido_enviado"
                                id="checkbox_pedido_enviado" checked="checked" />
                            <label class="label_oscuro" style="width:80px;"
                                for="checkbox_pedido_enviado">Enviado</label>
                        </div>

                        <div
                            style="float:left; font-family:'negrita', 'negritaIE';width:100%;margin-bottom:8px; margin-top: 10px;">
                            Tienda:</div>
                        <select class="select" name="selectTiendasCliente" id="selectTiendasCliente"
                            style="float:left; width:254px; color:#f0f1f1;">
                            <option style="background:#1ac1f0; color:#FFF" selected="selected" value="all">Todas
                            </option>
                        </select>

                        <div
                            style="float:left; font-family:'negrita','negritaIE';width:100%;margin-bottom:8px; margin-top: 10px;">
                            Estado Tienda:</div>
                        <select class="select" name="selectEstadoTienda" id="selectEstadoTienda"
                            style="float:left; width:254px; color:#f0f1f1;">
                            <option style="background:#1ac1f0; color:#FFF" selected="selected" value="all">Cualquiera
                            </option>
                            <option style="background:#1ac1f0; color:#FFF" value="Pendiente">Pendiente</option>
                            <option style="background:#1ac1f0; color:#FFF" value="Preparado">Preparado</option>
                            <option style="background:#1ac1f0; color:#FFF" value="Preparado parcialmente">Preparado
                                parcialmente</option>
                            <option style="background:#1ac1f0; color:#FFF" value="Enviado">Enviado</option>
                            <option style="background:#1ac1f0; color:#FFF" value="Cancelado">Cancelado</option>
                        </select>

                        <div
                            style="float:left; font-family:'negrita','negritaIE';width:100%;margin-bottom:8px; margin-top: 10px;">
                            Pago:</div>
                        <select class="select" name="selectPagoPedido" id="selectPagoPedido"
                            style="float:left; width:254px; color:#f0f1f1;">
                            <option style="background:#1ac1f0; color:#FFF" selected="selected" value="all">Todas
                            </option>
                            <option style="background:#1ac1f0; color:#FFF" value="Pagado">Pagado</option>
                            <option style="background:#1ac1f0; color:#FFF" value="Pendiente">Pendiente</option>
                        </select>
                    </div>

                    <div style="float:left; width:255px; margin-top:28px; margin-left:12px;">
                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-bottom:8px;">Servicio:</div>
                        <select class="select" name="albaranes_servicio" id="albaranes_servicio"
                            style="float:left; width:254px; color:#f0f1f1">
                            <option style="background:#1ac1f0; color:#FFF" value="0">Todos los servicios</option>
                            <option style="background:#1ac1f0; color:#FFF" tipo="internacional" subtipo="paqueteria"
                                value="010">10 HORAS</option>
                            <option style="background:#1ac1f0; color:#FFF" tipo="internacional" subtipo="paqueteria"
                                value="019">24 HORAS</option>
                            <option style="background:#1ac1f0; color:#FFF" tipo="internacional" subtipo="paqueteria"
                                value="48C">ECONOMY (24-72H)</option>
                            <option style="background:#1ac1f0; color:#FFF" tipo="internacional" subtipo="paqueteria"
                                value="3400">EURO PARCEL EXPORT</option>
                            <option style="background:#1ac1f0; color:#FFF" tipo="internacional" subtipo="paqueteria"
                                value="3300">EURO SMALL PARCEL</option>
                            <option style="background:#1ac1f0; color:#FFF" tipo="internacional" subtipo="paqueteria"
                                value="024">24/48 HORAS</option>
                        </select>

                        <!-- AC-119/AC-122 -->
                        <div
                            style="float:left; font-family:'negrita', 'negritaIE'; margin-bottom:8px; width:100%; margin-top: 10px;">
                            Código postal:</div>
                        <input class="input_oscuro" type="number" name="pedidos_cp" id="pedidos_cp" placeholder="C.P."
                            style="width:232px; float:left;" />

                        <!-- AC-119/AC-122 -->
                        <div
                            style="float:left; font-family:'negrita', 'negritaIE'; margin-bottom:8px; width:100%; margin-top:10px;">
                            País:</div>
                        <input class="input_oscuro" type="text" name="pedidos_pais" id="pedidos_pais"
                            placeholder="España" style="width:232px; float:left;" />

                        <div
                            style="float:left; font-family:'negrita','negritaIE';width:100%;margin-bottom:8px; margin-top: 10px;">
                            Seguimiento:</div>
                        <select class="select" name="selectSeguimientoPedido" id="selectSeguimientoPedido"
                            style="float:left; width:254px; color:#f0f1f1;">
                            <option style="background:#1ac1f0; color:#FFF" selected="selected" value="all">Todos
                            </option>
                            <option style="background:#1ac1f0; color:#FFF" value="7">Devolución</option>
                            <option style="background:#1ac1f0; color:#FFF" value="5">En agencia</option>
                            <option style="background:#1ac1f0; color:#FFF" value="11">En reparto</option>
                            <option style="background:#1ac1f0; color:#FFF" value="2">En tránsito</option>
                            <option style="background:#1ac1f0; color:#FFF" value="71">Entrega Parcial</option>
                            <option style="background:#1ac1f0; color:#FFF" value="1">Entregado</option>
                            <option style="background:#1ac1f0; color:#FFF" value="12">Grabado</option>
                            <option style="background:#1ac1f0; color:#FFF" value="3">Parcel Shop</option>
                            <option style="background:#1ac1f0; color:#FFF" value="100">Recanalizado</option>
                            <option style="background:#1ac1f0; color:#FFF" value="13">Retornado</option>
                        </select>

                        <button class="input_oscuro solo_numeros"
                            style="float:left; padding: 5px;width: 115px;background: transparent;margin-top: 16px;margin-left: 137px;"
                            onclick="cargar_pedidos();">Aplicar</button>
                    </div>
                </div>

                <!-- AC-22/AC-69 -->
                <div onmousemove="mostrar_title('Ajustes de tabla', event.pageY, event.pageX)"
                    onmouseout="ocultar_title();" id="boton_filtros_masiva"
                    style="float: left; margin-left: 10px;cursor: pointer;margin-top:12px;">
                    <img onclick="$('#pedidos_ajustes').toggle();" src="img/ajustes.png" alt="ajustes">
                </div>
                <div id="pedidos_ajustes"
                    style="position:absolute; z-index:1; background:#F0F0F1; color:#4F5053; width:600px; height:290px; margin-left: -430px; margin-top: 30px; display:none">
                    <div style="float:left; width:185px; margin-top:15px; margin-left:9px;">
                        <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:8px;">
                            Visualización de la tabla:</div>
                        <ul id="dragga1" style="padding-inline-start: 0px">
                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px; width: 20px;">
                                        1.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_1" />
                                        <label class="onoffswitch-label" for="columna_1">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_1">
                                        Tienda</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        2.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_2" />
                                        <label class="onoffswitch-label" for="columna_2">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_2">
                                        Pedido</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        3.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_3" />
                                        <label class="onoffswitch-label" for="columna_3">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_3">Fecha
                                        y hora</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        4.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_4" />
                                        <label class="onoffswitch-label" for="columna_4">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_4">
                                        Destinatario</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        5.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_5" />
                                        <label class="onoffswitch-label" for="columna_5">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_5">
                                        Dirección</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        6.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_6" />
                                        <label class="onoffswitch-label" for="columna_6">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_6">Cod.
                                        Postal</div>
                                </div>
                            </li>
                        </ul>
                        <!-- <div style="float:left; width:307px;">
                            <input type="checkbox" name="guardarBBDD" id="guardarBBDD" autocomplete="nope" style="display: none;">
                            <label class="label" style="width: 100%; margin-top: 19px; color: rgb(99, 99, 101); display: block;" for="guardarBBDD">Aplicar por defecto la visualización actual</label>
                        </div> -->
                    </div>

                    <div style="float:left; width:185px; margin-top:28px; margin-left:12px;">
                        <ul id="dragga2" style="padding-inline-start: 0px">
                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 7px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        7.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_7" />
                                        <label class="onoffswitch-label" for="columna_7">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_7">
                                        Población</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        8.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_8" />
                                        <label class="onoffswitch-label" for="columna_8">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_8">
                                        Teléfono</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        9.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_9" />
                                        <label class="onoffswitch-label" for="columna_9">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_9">Email
                                    </div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        10.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_10" />
                                        <label class="onoffswitch-label" for="columna_10">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_10">País
                                    </div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        11.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_11" />
                                        <label class="onoffswitch-label" for="columna_11">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_11">
                                        Servicio</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        12.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_12" />
                                        <label class="onoffswitch-label" for="columna_12">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_12">Pago
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div style="float:left; width:185px; margin-top:28px; margin-left:12px;">
                        <ul id="dragga3" style="padding-inline-start: 0px">
                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 7px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        13.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_13" />
                                        <label class="onoffswitch-label" for="columna_13">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_13">
                                        Estado</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        14.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_14" />
                                        <label class="onoffswitch-label" for="columna_14">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_14">Alb.
                                        Impackta</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        15.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_15" />
                                        <label class="onoffswitch-label" for="columna_15">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_15">Exp.
                                        GLS</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        16.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_16" />
                                        <label class="onoffswitch-label" for="columna_16">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_16">
                                        Parcel number</div>
                                </div>
                            </li>

                            <li style="list-style-type: none;">
                                <div style="float:left; width:100%; margin-top: 10px;" class="dragga">
                                    <div
                                        style="float:left; font-weight: bold; margin-top: 8px; margin-right: 5px;width: 20px;">
                                        17.</div>
                                    <div style="float:left; font-weight: bold; margin-top: 3px; margin-right: 3px;cursor: grab"
                                        class="movedor"><img src="img/menu5.png" /></div>
                                    <div class="onoffswitch">
                                        <input type="checkbox" style="display: none;" name="onoffswitch"
                                            class="onoffswitch-checkbox" id="columna_17" />
                                        <label class="onoffswitch-label" for="columna_17">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div style="float:left; margin-top: 3px; margin-left: 5px;" id="columnaname_17">
                                        Seguimiento</div>
                                </div>
                            </li>
                        </ul>
                        <button class="boton" style="float:right; margin-top: 23px;"
                            onclick="guardarConfiguracionTablaEcommerce();">Aceptar</button>
                    </div>
                    </ul>
                </div>

            </div>





            <div id="div_filtros_fecha" style="float: right;">
                <div style="float: left; margin-top: 5px;">
                    <div style="float:left; margin-top: 6px;">Fecha: </div>

                    <!-- IACI-33 -->
                    <input type="text" class="input_fecha rangePicker" name="fecha" id="rangePicker"
                        style="width:200px; float:left; margin-left:9px;"
                        value="<?php echo $hoy; ?> - <?php echo $hoy; ?>" />

                    <!-- AC-22/AC-69 -->
                    <input type="text" class="input_fecha" readonly name="fecha_desde" id="fecha_desde"
                        style="float:left; width: 100px; margin-left:10px;" value="<?php echo $hoy; ?>" hidden />
                    <input type="text" class="input_fecha" readonly name="fecha_hasta" id="fecha_hasta"
                        style="float:left; width: 100px; margin-left:10px;" value="<?php echo $hoy; ?>" hidden />
                    <!-- AC-22/AC-69 -->
                    <input type="time" class="input" name="hora_desde" id="hora_desde"
                        style="float:left; width: 67px; margin-left:10px;height: 28px;" value="00:00"
                        placeholder="HH:MM" />
                    <input type="time" class="input" name="hora_hasta" id="hora_hasta"
                        style="float:left; width: 67px; margin-left:10px;height: 28px;" value="23:59"
                        placeholder="HH:MM" />
                </div>
                <!-- IACI-29 selector fechas -->
                <div style="float: left;margin-left: 25px;">
                    <button type="" class="boton" onClick="cargar_pedidos();" style="float: left;">Buscar</button>
                </div>


                <!-- AC-22/AC-47 -->
                <!-- <select class="select" name="filtro_estado" id="filtro_estado" style="float:left; width:110px; margin-top: 5px; margin-left: 10px;">
                    <option style="background:#1ac1f0; color:#FFF" value="0" selected>Ver todos</option>
                    <option style="background:#1ac1f0; color:#FFF" value="pendientes">Pendientes</option>
                    <option style="background:#1ac1f0; color:#FFF" value="enviados">Enviados</option>
                </select> -->
            </div>


            <div style="width:100%; float:left; margin-top: 0px;">
                <table id="tabla_pedidos" cellspacing="2" cellpadding="2" width="100%"></table>
            </div>

        </div>
    </div>

    <div id="menu_individual_pedidos"
        style="float:left; position:absolute; z-index:1; width:200px; color:#FFF; display:none;"></div>

    <?php include 'footer.php'; ?>
</body>

</html>
<script>
    var debuger = false;
    if ("<?php echo $_SESSION["permisoEcommerce"]; ?>" == "1") {
        cargar_pedidos();
    } else {
        var html = '<div style="float:left; width:100%; text-align:center"><img src="img/banner_ecommerce.png"></div>';
        html += '<div style="float:left; width:100%; text-align:center; margin-top:30px;"><button class="boton" onclick="abrir_ecommerce();">Empieza ahora</button></div>';

        document.getElementById('div_pedidos').innerHTML = html;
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
                    success: function (response) {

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





    /***********************************************************************
     *      ZEBRA - MAC 2020/12/15                                         *
     **********************************************************************/


    var selected_device;
    var devices = [];

    var errorCallback = function (errorMessage) {
        //console.log("Error: " + errorMessage);
    };

    function setup() {
        BrowserPrint.getDefaultDevice("printer", function (device) {
            selected_device = device;
            //console.log(device);
        }, function (error) {
            //console.log(error);
        });
    }

    function writeToSelectedPrinter(dataToWrite) {
        selected_device.send(dataToWrite, undefined, errorCallback);
    }
    //Cargamos la impresora 
    setup();
    /***********************************************************************
     *      FIN ZEBRA - MAC 2020/12/15                                     *
     **********************************************************************/

    //AC-22/AC-68
    var departamentoLigado = "<?php echo $_SESSION["idDepartamento"]; ?>";
    var departamentos = <?php echo json_encode($_SESSION['departamentos']); ?>;
    var nuevoEnvioDepartamento = "";
    var etiquetas = new Array();
    var etiquetasFiltros = new Array();
    var nuevoEnvioEtiquetas = new Array();


    //AC-22/AC-68
    cargar_etiquetas();

    //AC-22/AC-68
    function cargar_etiquetas() {
        $.ajax({
            url: 'cargar_etiquetas.php',
            success: function (response) {
                etiquetas = response;
                //console.log(etiquetas);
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
                        eti.push(false);
                        etiquetasFiltros.push(eti);
                    }
                }
            },
            dataType: "json"
        });
    }

    //AC-22/AC-68
    function seleccionar_etiqueta(buscar, origen) {
        var idEtiqueta = etiquetas[buscar][0];
        var nombre = etiquetas[buscar][1];
        var color = etiquetas[buscar][2];
        var existe = false;

        for (i = 0; i < nuevoEnvioEtiquetas.length; i++) {
            if (nuevoEnvioEtiquetas[i][0] == idEtiqueta) {
                existe = true;
            }
        }

        if (existe == false) {
            var etiqueta = new Array();
            etiqueta.push(idEtiqueta);
            etiqueta.push(nombre);
            etiqueta.push(color);
            document.getElementById('listado_nueva_direccion_etiqueta3').value = '';
            nuevoEnvioEtiquetas.push(etiqueta);
            $("#nueva_direccion_etiquetas3").val("");
        }
        buscar_etiqueta("", origen);
        dibujar_etiqueta(origen);
    }

    //AC-22/AC-68
    function buscar_etiqueta(buscar, origen) {
        var n = buscar.trim().length;
        var html = "";
        if (etiquetas.length > 0) {
            if (n > 0) {
                for (i = 0; i < etiquetas.length; i++) {
                    if (etiquetas[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                        var nombre = etiquetas[i][1];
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

    //AC-22/AC-68
    function dibujar_etiqueta(origen) {
        var html = '';
        for (i = nuevoEnvioEtiquetas.length - 1; i >= 0; i--) {
            html = html + '<div class="etiqueta" style="background:#' + nuevoEnvioEtiquetas[i][2] + ';">';
            html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;" onclick="menu_colores_etiqueta(' + i + ', event.pageY, event.pageX, \'' + origen + '\');">' + nuevoEnvioEtiquetas[i][1] + '</div>';
            html = html + '<div style="float:left; margin-top:6px; margin-left:13px;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
            html = html + '</div>';
        }
        document.getElementById('nueva_direccion_etiquetas_listado3').innerHTML = html;
    }

    //AC-22/AC-68
    function borrar_etiqueta(num, origen) {
        nuevoEnvioEtiquetas.splice(num, 1);
        dibujar_etiqueta(origen);
    }

    //AC-22/AC-68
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

    //AC-22/AC-68
    function abrir_departamentos(origen) {
        $('#sombra').fadeIn(100);
        var parametros = {
            "origen": origen,
            "mode": 1
        }

        $.ajax({
            data: parametros,
            url: 'cargar_departamentos.php',
            type: 'post',
            success: function (response) {
                $("#mostrar_departamentos").html(response);
                $('#ventana_departamentos').delay(100);
                $('#ventana_departamentos').fadeIn(300);
                $('#ventana_departamentos').css("z-index", "5");
                $('#sombra').css("z-index", "5");
                $("#input_tabla_departamentos_filter").hide();
            }
        });
    }

    //AC-22/AC-68
    function seleccionar_departamento(num, origen) {
        var codigo = departamentos[num][1];
        var nombre = departamentos[num][2];
        document.getElementById('nuevo_envio_formulario_departamento_nombre').value = nombre;
        nuevoEnvioDepartamento = codigo;
        buscar_departamento("", origen);
        $("#nuevo_envio_formulario_fecha").focus();
        $('#sombra').css("z-index", "3");
    }

    //AC-22/AC-68
    function buscar_etiqueta(buscar, origen) {
        var n = buscar.trim().length;
        var html = "";
        if (etiquetas.length > 0) {
            if (n > 0) {
                for (i = 0; i < etiquetas.length; i++) {
                    if (etiquetas[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                        var nombre = etiquetas[i][1];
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

    //AC-22/AC-68
    $(function () {
        $("#nuevo_envio_formulario_fecha").datepicker({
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
            minDate: 0,
            isRTL: false,
            showMonthAfterYear: false,
            yearSuffix: ''
        });

        $("#nuevo_envio_formulario_fecha_masivo").datepicker({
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
            minDate: 0,
            isRTL: false,
            showMonthAfterYear: false,
            yearSuffix: ''
        });
    });

    //AC-22/AC-47
    var datosPrecargados;

    function excel_masivas(aviso) {
        $("#cargando").show();
        //comprobamos que tenemos cosas en datosPrecargados, sino lo llenamos
        if (datosPrecargados == "" || datosPrecargados.length == 0) {
            var desde = document.getElementById("fecha_desde").value;
            var hasta = document.getElementById("fecha_hasta").value;
            var filtro_estado;
            var pendiente = $("#checkbox_pedido_pendiente").is(":checked");
            var enviado = $("#checkbox_pedido_enviado").is(":checked");
            if (pendiente && enviado) {
                filtro_estado = "todos";
            } else if (!pendiente && !enviado) {
                filtro_estado = "todos";
            } else if (pendiente && !enviado) {
                filtro_estado = "pendientes";
            } else if (!pendiente && enviado) {
                filtro_estado = "enviados";
            }

            //primero obtenemos los datos de los pedidos
            var parametros = {
                "datos": desde,
                "hasta": hasta,
                "filtro_estado": filtro_estado
            };

            $.ajax({
                data: parametros,
                url: 'config_ecommerce.php?tipo=get_data_download_excel',
                type: 'post',
                success: function (response) {
                    datosPrecargados = response;
                    //volvemos a la carga
                    excel_masivas(false);
                    return false;
                },
                dataType: "json"
            }).always(function (dataOrjqXHR, textStatus, jqXHRorErrorThrown) {
                $('#cargando').fadeOut(100);
            });
        } else {
            //array donde se almacenaran los resultados de cada pedido.
            var pedidos_excel = {};
            var contador = 0;
            var maximo = datosPrecargados.length - 1;
            var finalizado = 0;
            var iterador = setInterval(function () {
                if (datosPrecargados[contador][21] == "amazon" || datosPrecargados[contador][21] == "aliexpress") {
                    var pedido = new Object();
                    pedido.idOrder = datosPrecargados[contador][2];
                    pedido.movil = datosPrecargados[contador][8];
                    pedido.importe = "";
                    pedidos_excel[pedido.idOrder] = pedido;
                    finalizado++;
                } else {
                    var parametros = {
                        "id": datosPrecargados[contador][20],
                        "idTienda": datosPrecargados[contador][23]
                    };
                    $.ajax({
                        data: parametros,
                        url: 'config_ecommerce.php?tipo=json_pedido',
                        type: 'post',
                        success: function (response) {
                            var tipoTienda = response[17];
                            //objeto donde se almacenara cada datos de pedido.    
                            var pedido = new Object();
                            pedido.idOrder = response[0];
                            //prestashop trata los id diferentes al resto.
                            if (tipoTienda.toUpperCase() == "PRESTASHOP") {
                                pedido.idOrder = response[23];
                            }
                            pedido.movil = response[6];
                            pedido.importe = response[9];
                            pedidos_excel[pedido.idOrder] = pedido;
                            finalizado++;
                        },
                        dataType: "json"
                    });
                }

                contador++;
                if (contador > maximo) {
                    clearInterval(iterador);
                }
            }, 250);

            var comprobador = setInterval(function () {
                if (finalizado == (maximo + 1)) {
                    clearInterval(comprobador);
                    var parametros = {
                        "datos": datosPrecargados,
                        "datos_pedido": pedidos_excel
                    };
                    $.ajax({
                        data: parametros,
                        url: 'excel_albaranes_ecommerce.php',
                        type: 'post',
                        success: function (response) {
                            var a = document.createElement("a");
                            document.body.appendChild(a);
                            let date = new Date();
                            var name =
                                a.setAttribute('download', "Pedidos-" + date.toISOString().split(".")[0]);
                            a.style = "display: none";
                            a.href = response.dato;
                            a.click();
                            window.URL.revokeObjectURL(response.dato);
                            $("#cargando").hide();
                        },
                        dataType: 'json'
                    }).always(function (dataOrjqXHR, textStatus, jqXHRorErrorThrown) {
                        $('#cargando').fadeOut(100);
                    });
                }
            }, 1250);
        }
    }

    //AC-22/AC-47
    //AC-119/AC-122
    var a;

    function cargarTiendasCliente() {
        $.ajax({
            url: 'config_ecommerce.php?tipo=info_tiendas',
            type: 'post',
            success: function (response) {
                var html = "<option selected='selected' style='background:#1ac1f0; color:#FFF;' value='all'><div style='margin-top:5px;'>Todas</div></option>";
                for (let index = 0; index < response.length; index++) {
                    const element = response[index];
                    html += "<option value='" + element.tipoTienda + "' idTienda='" + element.idEcommerce + "' style='background:#1ac1f0; color:#FFF;' data-icon='img/" + element.tipoTienda + "_mini.png'>"
                    html += element.nombre;
                    html += "</option>"
                }

                $("#selectTiendasCliente").html(html);
                $("#selectTiendasCliente").IconSelectBox(true);
                $('#albaranes_filtros').show();
                $('#albaranes_filtros').hide();
                a = $(".containerImageFrame > img");

                $(".selectTiendasCliente-a > li > .containerSpanFrame").css({
                    "position": "relative",
                    "top": "5px"
                });

                //console.log(a);
            },
            dataType: 'json'
        })
    }


    function exportar_pdf_masivas() {
        var parametros = {
            "datos": JSON.stringify(datosPrecargados)
        };
        $.ajax({
            data: parametros,
            url: 'listado_ecommerce.php',
            type: 'post',
            success: function (response) {
                var a = document.createElement("a");
                document.body.appendChild(a);
                let date = new Date();
                var name =
                    a.setAttribute('download', "pdfPedidos-" + date.toISOString().split(".")[0]);
                a.style = "display: none";
                a.href = response.dato;
                a.click();
                window.URL.revokeObjectURL(response.dato, '_blank');
                $("#cargando").hide();
            },
            dataType: 'json'
        }).always(function (dataOrjqXHR, textStatus, jqXHRorErrorThrown) {
            $('#cargando').fadeOut(100);
        });
    }

    var posicionColumnas;
    var nnn = 0;

    function cargarDatosColumnas() {
        //console.log(22);
        $.ajax({
            url: 'ecommerce_ordenColumnas.php',
            type: 'post',
            success: function (response) {
                var datos = JSON.parse(response.datos);
                let elementoEncontrado = datos.columnas.find(elemento => elemento.nombre === "Fecha y hora");
                nnn = elementoEncontrado.orden - 1;
                for (var x = 1; x < Object.keys(datos.columnas).length; x++) {
                    let element = datos.columnas[x];
                    if (element.visible) {
                        $("#columna_" + x).attr("checked", "checked");
                    }
                    $("#columnaname_" + x).html(element.nombre);
                }

                $("#pedidos_ajustes").sortable({
                    //revert: true,
                    handle: '.movedor',
                    cancel: '',
                    items: ".dragga",
                    classes: {
                        "ui-sortable-helper": "marcado"
                    },
                    containment: "#pedidos_ajustes",
                    sort: function (event, ui) {
                        $(".dragga").css({
                            "margin-top": "5px",
                            "margin-bottom": "5px"
                        });
                    },
                    change: function (event, ui) {
                        //console.log("c-e", event);
                        //console.log("c-u", ui);

                    },
                    stop: function (event, ui) {
                        $(".movible").css({
                            "margin-top": "0px",
                            "margin-bottom": "0px"
                        });

                        // AC-119/AC-131
                        var iddd = $(ui.item).parent().parent().attr("id");
                        var n = $("#" + iddd).find(".dragga").length;
                        var max = 7;
                        if (iddd == "dragga3") {
                            max = 5;
                        }
                        if (n > max) {
                            $(this).sortable('cancel');
                        }
                    }
                }).disableSelection();
            },
            dataType: 'json'
        }).always(function (dataOrjqXHR, textStatus, jqXHRorErrorThrown) {
            $('#cargando').fadeOut(100);
        });
    }

    var configLocalColumnas;

    function guardarConfiguracionTablaEcommerce() {
        var t = {};
        var array = [];
        array.push(t);
        var arrayTemporal = $("input:checkbox[id^=columna_]");
        for (var a = 0; a < arrayTemporal.length; a++) {
            var order = parseInt($(arrayTemporal[a]).attr("id").split("columna_")[1]);
            var nombre = $("#columna_" + order).closest("div").next().html();
            var orden;
            switch (nombre) {
                case "Tienda":
                    orden = 1;
                    break;
                case "Pedido":
                    orden = 2;
                    break;
                case "Fecha y hora":
                    orden = 3;
                    break;
                case "Destinatario":
                    orden = 4;
                    break;
                case "Dirección":
                    orden = 5;
                    break;
                case "Cod. Postal":
                    orden = 6;
                    break;
                case "Población":
                    orden = 7;
                    break;
                case "Teléfono":
                    orden = 8;
                    break;
                case "Email":
                    orden = 9;
                    break;
                case "País":
                    orden = 10;
                    break;
                case "Servicio":
                    orden = 11;
                    break;
                case "Pago":
                    orden = 12;
                    break;
                case "Estado":
                    orden = 13;
                    break;
                case "Alb. Impackta":
                    orden = 14;
                    break;
                case "Exp. GLS":
                    orden = 15;
                    break;
                case "Parcel number":
                    orden = 16;
                    break;
                case "Seguimiento":
                    orden = 17;
                    break;
            }
            t = {
                "orden": orden,
                "nombre": $("#columna_" + order).closest("div").next().html(),
                "visible": $("#columna_" + order).is(":checked")
            };
            array.push(t);
        }
        var json = {
            "columnas": array
        };
        var dato = {
            "dato": JSON.stringify(json)
        }
        configLocalColumnas = json;
        $.ajax({
            url: 'ecommerce_guardar_ordenColumnas.php',
            type: 'post',
            data: dato,
            success: function (response) {
                location.reload();
            }
        }).always(function (dataOrjqXHR, textStatus, jqXHRorErrorThrown) {
            $('#cargando').fadeOut(100);
        });
    }

    //PRFP-25
    //esta funcion quitara opciones no concedibles para una recogida.
    function quitaOpciones_masivo() {
        //le metemos un delay, para que carge la pantalla primero.
        setTimeout(() => {
            //el click del boton
            var today;
            $.ajax({
                'async': false,
                'type': "POST",
                'global': false,
                'dataType': 'html',
                'url': "config_ecommerce.php?tipo=getHora",
                'success': function (data) {
                    today = new Date(data);
                }
            });
            var day = today.getDate();
            if (day.toString().length == 1) {
                day = "0" + day;
            }
            var month = today.getMonth() + 1;
            if (month.toString().length == 1) {
                month = "0" + month;
            }
            var year = today.getFullYear();

            $("#nuevo_envio_formulario_fecha_masivo").val(`${day}/${month}/${year}`);
            $("#labelFechaMasivo").html("Fecha");
        }, 350);
    }

    //PRFP-25
    //esta funcion quitara opciones no concedibles para una recogida.
    function quitaOpciones() {
        //le metemos un delay, para que carge la pantalla primero.
        setTimeout(() => {
            //para evitar errores
            $("#nuevotagFecha").remove();
            //ocultamos el primer div
            $("#div_retorno").parent("div").hide();
            $("#div_retorno").hide();
            //ocultamos el segundo div
            $("#div_reembolso").hide();
            //cambiamos la funcion del campo fecha
            $("#nuevo_envio_formulario_fecha").click(function () {
                verHorarioRecogida("guiado");
            });
            //bajamos un poco los campos, para subir el campo fecha
            $("#direcciones_origen").next("div").css("margin-top", "42px");
            //subimos el campo fecha
            $("#nuevo_envio_formulario_fecha").css({
                "position": "relative",
                "margin-top": "-22px",
                "margin-left": "125px",
                "float": "none",
                "width": "250px"
            });
            $("#nuevo_envio_formulario_fecha").attr("placeholder", "Seleccione fecha y hora");
            //$("#nuevo_envio_formulario_fecha").val('');
            //agregamos el label
            $("#nuevo_envio_formulario_fecha").before("<div id='nuevotagFecha' style='position: relative;margin-top: -74px;margin-left: 0px;width: 100px'>Fecha y hora</div>");
            //cambiamos el ancho del campo departamento para que quede bien
            $("#nuevo_envio_formulario_departamento_nombre").css("width", "320px");
        }, 250);
    }

    //PRFP-25
    //esta funcion mostrara opciones no concedibles para una recogida.
    function muestraOpciones_masivo() {
        //le metemos un delay, para que carge la pantalla primero.
        //setTimeout(() => {
        $("#nuevo_envio_formulario_fecha_masivo").show();
        var today;
        $.ajax({
            'async': false,
            'type': "POST",
            'global': false,
            'dataType': 'html',
            'url': "config_ecommerce.php?tipo=getHora",
            'success': function (data) {
                today = new Date(data);
            }
        });
        var day = today.getDate();
        if (day.toString().length == 1) {
            day = "0" + day;
        }
        var month = today.getMonth() + 1;
        if (month.toString().length == 1) {
            month = "0" + month;
        }
        var year = today.getFullYear();

        $("#nuevo_envio_formulario_fecha_masivo").val(`${day}/${month}/${year}`);
        $("#labelFechaMasivo").html("Fecha y hora");
        //}, 250);
    }

    //PRFP-25
    //esta funcion mostrara opciones no concedibles para una recogida.
    function muestraOpciones() {
        //le metemos un delay, para que carge la pantalla primero.
        setTimeout(() => {
            //mostramos el primer div
            $("#div_retorno").parent("div").show();
            $("#div_retorno").show();
            //mostramos el segundo div
            $("#div_reembolso").show();
            //cambiamos la funcion del campo fecha
            $("#nuevo_envio_formulario_fecha").attr("onclick", "return false").unbind("click");
            //subimos un poco los campos, para subir el campo fecha
            $("#direcciones_origen").next("div").css("margin-top", "0px");
            //subimos el campo fecha
            $("#nuevo_envio_formulario_fecha").css({
                "position": "relative",
                "margin-top": "0px",
                "margin-left": "27px",
                "float": "left",
                "width": "145px"
            });
            $("#nuevo_envio_formulario_fecha").removeAttr("placeholder");
            var today;
            $.ajax({
                'async': false,
                'type': "POST",
                'global': false,
                'dataType': 'html',
                'url': "config_ecommerce.php?tipo=getHora",
                'success': function (data) {
                    today = new Date(data);
                }
            });
            var day = today.getDate();
            if (day.toString().length == 1) {
                day = "0" + day;
            }
            var month = today.getMonth() + 1;
            if (month.toString().length == 1) {
                month = "0" + month;
            }
            var year = today.getFullYear();

            $("#nuevo_envio_formulario_fecha").val(`${day}/${month}/${year}`);
            //agregamos el label
            $("#nuevotagFecha").remove();
            //cambiamos el ancho del campo departamento para que quede bien
            $("#nuevo_envio_formulario_departamento_nombre").css("width", "130px");
            $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
            $(".avisoCargo").hide();
        }, 250);
    }

    //PRFP-26
    //funcion prepara el calendario y los posibles horarios a escoger.
    //SIN KM: horarios con intervalos de 2 horas, no se muestran horar anteriores
    //CON KM: solo dos franjas horarias, se muestra un dialogo con la advertencia de km, si los hubiera. solo pedidos para hoy antes de las 12.
    var contador = 0;

    function verHorarioRecogida(origen) {
        //quitamos el mini calendario que sale alhacer click.
        $("#ui-datepicker-div").hide();
        var f;

        if (contador == 0) {
            contador = 1;
            $.ajax({
                'async': false,
                'type': "POST",
                'global': false,
                'dataType': 'html',
                'url': "config_ecommerce.php?tipo=getHora",
                'success': function (data) {
                    f = new Date(data);
                    //hago esto para impedir que se llame varias veces al gethora
                    setTimeout(() => {
                        contador = 0;
                    }, 1000);
                }
            });
        }

        var diaActual = f.getDate();
        var mesActual = f.getMonth() + 1;
        var anoActual = f.getFullYear();
        //$("#ventana_seleccion_horario").css("height", "500px");
        $('#sombra').fadeIn(100);
        $('#ventana_seleccion_horario').delay(100);
        $('#ventana_seleccion_horario').fadeIn(300);
        //ponemos el formulario delante del todo.
        $('#ventana_seleccion_horario').css("z-index", "5");
        //mostramos la segunda sombra, para el formulario que se queda en el fondo.
        $("#sombra2").show();
        crear_calendario(nuevaRecogidaMes, nuevaRecogidaAno);
        var clicked = false;
        if (paraManana && !clicked) {
            //console.log("entro");
            $("div.redonda").parent("div").next("div").children("div").click();
            clicked = true;
        }
        $("#boton_confirmar_recogida").click(function () {
            guardaFechaHora();
        });
    }

    //PRFP-26
    //funcion prepara el calendario y los posibles horarios a escoger.
    //SIN KM: horarios con intervalos de 2 horas, no se muestran horar anteriores
    //CON KM: solo dos franjas horarias, se muestra un dialogo con la advertencia de km, si los hubiera. solo pedidos para hoy antes de las 12.
    function verHorarioRecogida_masivo() {
        if (parseInt(genera_recogida) != 0) {
            //quitamos el mini calendario que sale alhacer click.
            $("#ui-datepicker-div").hide();
            var f;

            if (contador == 0) {
                contador = 1;
                $.ajax({
                    'async': false,
                    'type': "POST",
                    'global': false,
                    'dataType': 'html',
                    'url': "config_ecommerce.php?tipo=getHora",
                    'success': function (data) {
                        f = new Date(data);
                        setTimeout(() => {
                            contador = 0;
                        }, 1000);
                    }
                });
            }

            var diaActual = f.getDate();
            var mesActual = f.getMonth() + 1;
            var anoActual = f.getFullYear();
            //$("#ventana_seleccion_horario").css("height", "500px");
            $('#sombra').fadeIn(100);
            $('#ventana_seleccion_horario').delay(100);
            $('#ventana_seleccion_horario').fadeIn(300);
            //ponemos el formulario delante del todo.
            $('#ventana_seleccion_horario').css("z-index", "5");
            //mostramos la segunda sombra, para el formulario que se queda en el fondo.
            $("#sombra2").show();
            crear_calendario(nuevaRecogidaMes, nuevaRecogidaAno);
            var clicked = false;
            if (paraManana && !clicked) {
                //console.log("entro");
                $("div.redonda").parent("div").next("div").children("div").click();
                clicked = true;
            }
        }
        $("#boton_confirmar_recogida").click(function () {
            guardaFechaHora("masivo");
        });
    }

    //PRFP-26
    //funcion que carga los options del select horario.
    //DHO. SIN KM: horarios con intervalos de 2 horas, no se muestran horar anteriores si es para HOY
    //DHO. CON KM: solo dos franjas horarias, se muestra un dialogo con la advertencia de km, si los hubiera. solo pedidos para hoy antes de las 12.

    //varibles que nos dira si tenemos que poner disclaimer en la pantalla de seleccion de direcciones.
    var avisoCargoKmRecogidaEcommerce = false;

    function getHorasDisponibles(anoActual, anoClickado, mesActual, mesClickado, diaActual, diaClickado) {
        //debugger;
        if (parseInt(tieneKMS) > 0) {
            // aqui pongo horario de kms (son fijos)
            $("#selectSeleccionHorario").html("<option id='9_13' selected>9:00 a 13:00</option><option id='14_18'>14:00 a 18:00</option>");
            //si lo pide para hoy
            if (parseInt(anoActual) == parseInt(anoClickado) && parseInt(mesActual) == parseInt(mesClickado) && parseInt(diaActual) == parseInt(diaClickado)) {
                //y son las 12 o mas
                var today;
                $.ajax({
                    'async': false,
                    'type': "POST",
                    'global': false,
                    'dataType': 'html',
                    'url': "config_ecommerce.php?tipo=getHora",
                    'success': function (data) {
                        today = new Date(data);
                    }
                });
                var hora = today.getHours();
                var day = today.getDate();
                var month = parseInt(today.getMonth());
                var year = today.getFullYear();
                if (esParaHoy(day, month, year) && parseInt(hora) >= 12) {
                    //no dejamos grabar.
                    //QUESTION FM #001 -> Tiene que salir un pop up informando?
                    //alert("son mas de las 12");
                    $("#boton_confirmar_recogida").attr("disabled", "disabled");
                    //$("#ventana_seleccion_horario").css("height", "500px");
                    avisoCargoKmRecogidaEcommerce = false;
                } else {
                    //ponemos el boton como enabled, dejamos grabar.
                    $("#boton_confirmar_recogida").removeAttr("disabled");
                    //printamos advertencia de kms.
                    avisoCargoKmRecogidaEcommerce = true;
                    $("#div_avisos_ecommerce_recogida").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo dia tienen costes adicionales por kilometraje (" + tieneKMS + "kms.)");
                    //$("#ventana_seleccion_horario").css("height", "570px");
                }
            } else {
                //ponemos el boton como enabled, dejamos grabar.
                $("#boton_confirmar_recogida").removeAttr("disabled");
                avisoCargoKmRecogidaEcommerce = false;
                $("#div_avisos_ecommerce_recogida").hide()
                //$("#ventana_seleccion_horario").css("height", "500px");
            }
        } else {
            //aqui pongo horario de NO kms
            //corregimos altura del formulario.
            //$("#ventana_seleccion_horario").css("height", "500px");
            $("#div_avisos_ecommerce_recogida").hide();
            $("#boton_confirmar_recogida").removeAttr("disabled");
            avisoCargoKmRecogidaEcommerce = false;
            //verificamos si es para hoy
            //para hoy
            if (parseInt(anoActual) == parseInt(anoClickado) && parseInt(mesActual) == parseInt(mesClickado) && parseInt(diaActual) == parseInt(diaClickado)) {
                //primer saber que hora es para no cargar los que sean menores.
                var today;
                $.ajax({
                    'async': false,
                    'type': "POST",
                    'global': false,
                    'dataType': 'html',
                    'url': "config_ecommerce.php?tipo=getHora",
                    'success': function (data) {
                        today = new Date(data);
                    }
                });
                var hora = today.getHours()
                //pongo todos los option, despues quito los que no me interesan
                var htmlOptions = "";
                var hide = [];
                if (parseInt(hora) < 9) {
                    htmlOptions += "<option id='9_11' selected>9:00 a 11:00</option>";
                }

                if (parseInt(hora) < 11) {
                    htmlOptions += "<option id='11_13'>11:00 a 13:00</option>";
                }

                if (parseInt(hora) < 13) {
                    htmlOptions += "<option id='13_15'>13:00 a 15:00</option>";
                }

                if (parseInt(hora) < 15) {
                    htmlOptions += "<option id='15_17'>15:00 a 17:00</option>";
                }

                if (parseInt(hora) < 17) {
                    htmlOptions += "<option id='17_19'>17:00 a 19:00</option>";
                }

                $("#selectSeleccionHorario").html(htmlOptions);

                //No hay horarios disponibles (son mas de las 17.00), cambiamos a mañana!
                if (htmlOptions == "") {
                    var fechaManana = new Date(today.setDate(today.getDate() + 1));
                    nuevaRecogidaDia = fechaManana.getDate();
                    crear_calendario(fechaManana.getMonth() + 1, fechaManana.getFullYear());
                }
            } else {
                //para otro dia
                //los cargamos todos
                htmlOptions += "<option id='9_11' selected>9:00 a 11:00</option>";
                htmlOptions += "<option id='11_13'>11:00 a 13:00</option>";
                htmlOptions += "<option id='13_15'>13:00 a 15:00</option>";
                htmlOptions += "<option id='15_17'>15:00 a 17:00</option>";
                htmlOptions += "<option id='17_19'>17:00 a 19:00</option>";
                $("#selectSeleccionHorario").html(htmlOptions);
            }
        }
    }

    //PRFP-26
    //variables auxialiares para crear calendario (como el de recogidas), para fijar fecha y hora.
    var modificar = false;
    var fechaInicial;
    $.ajax({
        'async': false,
        'type': "POST",
        'global': false,
        'dataType': 'html',
        'url': "config_ecommerce.php?tipo=getHora",
        'success': function (data) {
            fechaInicial = new Date(data);
        }
    });
    var diaSemanaActual = fechaInicial.getDay();

    if (diaSemanaActual == 0) {
        diaSemanaActual = 7;
    }
    var nuevaRecogidaDia = <?php echo date("d") ?>;
    var nuevaRecogidaMes = <?php echo date("m") ?>;
    var nuevaRecogidaAno = <?php echo date("Y") ?>;
    var diaActual = <?php echo date("d") ?>;
    var mesActual = <?php echo date("m") ?>;
    var anoActual = <?php echo date("Y") ?>;
    var paraManana = false;

    //PRFP-26
    //funcion que crea un calendario (como el de recogidas), para fijar fecha y hora.
    function crear_calendario(mes, ano) {
        mes = parseInt(mes);
        var diaClickado = nuevaRecogidaDia;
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
                    } else if (anoActual == ano && mesActual == mes && diaActual == d) {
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
        $("#boton_confirmar_recogida_formulario").hide();
        getHorasDisponibles(anoActual, ano, mesActual, mes, diaActual, diaClickado);
        seleccionar_direccion_origen(id_origen);
    }


    //PRFP-26
    //Variables para guardar el horario escogido.
    var desdeRecogidaEcommerce;
    var hastaRecogidaEcommerce;

    //PRFP-26
    //funcion que selecciona el horario del cliente, y lo plasma en el formulario principal.
    function guardaFechaHora(origen) {
        var date;
        $.ajax({
            'async': false,
            'type': "POST",
            'global': false,
            'dataType': 'html',
            'url': "config_ecommerce.php?tipo=getHora",
            'success': function (data) {
                date = new Date(data);
            }
        });

        let day = date.getDate();
        let month = parseInt(date.getMonth()) + 1;
        let year = date.getFullYear();
        var hour = parseInt(date.getHours()); //0-23
        var minutes = parseInt(date.getMinutes()); //0-59

        if (origen == "masivo") {
            //prinmtamos la seleccion en el formulario.
            var horario = $("#selectSeleccionHorario option:selected").html();
            desdeRecogidaEcommerce = $("#selectSeleccionHorario option:selected").html().split("a")[0].trim();
            hastaRecogidaEcommerce = $("#selectSeleccionHorario option:selected").html().split("a")[1].trim();
            if (nuevaRecogidaMes.toString().length == 1) {
                nuevaRecogidaMes = "0" + nuevaRecogidaMes;
            }
            if (nuevaRecogidaDia.toString().length == 1) {
                nuevaRecogidaDia = "0" + nuevaRecogidaDia;
            }
            $("#nuevo_envio_formulario_fecha_masivo").val(nuevaRecogidaDia + "/" + nuevaRecogidaMes + "/" + nuevaRecogidaAno + " " + horario);

            //ocultamos el formulario y su sombra.
            $("#ventana_seleccion_horario").hide();
            $("#sombra2").hide();

            //si hay que avisar de los kilometros lo hacemos
            if (avisoCargoKmRecogidaEcommerce) {
                $("#div_avisos_ecommerce_recogida_formulario_masivo").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo dia tienen costes adicionales por kilometraje (" + tieneKMS + "kms.)");
            } else {
                $("#div_avisos_ecommerce_recogida_formulario_masivo").hide();
            }

            if (((hour > 12) || (hour == 12 && minutes > 30)) && esParaHoy(day, month - 1, year)) {
                $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo día solicitadas después de las 12:30 tienen un coste adicional.");
                $(".avisoCargo").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo día solicitadas después de las 12:30 tienen un coste adicional.");
            } else {
                $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                $(".avisoCargo").hide();
            }
        } else {
            //prinmtamos la seleccion en el formulario.
            var horario = $("#selectSeleccionHorario option:selected").html();
            desdeRecogidaEcommerce = $("#selectSeleccionHorario option:selected").html().split("a")[0].trim();
            hastaRecogidaEcommerce = $("#selectSeleccionHorario option:selected").html().split("a")[1].trim();
            if (nuevaRecogidaMes.toString().length == 1) {
                nuevaRecogidaMes = "0" + nuevaRecogidaMes;
            }
            if (nuevaRecogidaDia.toString().length == 1) {
                nuevaRecogidaDia = "0" + nuevaRecogidaDia;
            }
            $("#nuevo_envio_formulario_fecha").val(nuevaRecogidaDia + "/" + nuevaRecogidaMes + "/" + nuevaRecogidaAno + " " + horario);

            //ocultamos el formulario y su sombra.
            $("#ventana_seleccion_horario").hide();
            $("#sombra2").hide();

            //si hay que avisar de los kilometros lo hacemos
            if (avisoCargoKmRecogidaEcommerce) {
                $("#div_avisos_ecommerce_recogida_formulario").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo dia tienen costes adicionales por kilometraje (" + tieneKMS + "kms.)");
            } else {
                $("#div_avisos_ecommerce_recogida_formulario").hide();
            }

            if (((hour > 12) || (hour == 12 && minutes > 30)) && esParaHoy(day, month - 1, year)) {
                $("#div_avisos_cargos_ecommerce_recogida_formulario").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo día solicitadas después de las 12:30 tienen un coste adicional.");
                $(".avisoCargo").show().html("<img src='img/alerta.png' height='20px' style='float: left;margin-right: 5px;margin-top: 7px;'>Las recogidas para el mismo día solicitadas después de las 12:30 tienen un coste adicional.");
            } else {
                $("#div_avisos_cargos_ecommerce_recogida_formulario").hide();
                $("#div_avisos_cargos_ecommerce_recogida_formulario_masivo").hide();
                $(".avisoCargo").hide();
            }
        }
    }

    //PRFP-25
    //funcion auxiliar para el calculo de fechas.
    Date.prototype.addDays = function (days) {
        var date = new Date(this.valueOf());
        date.setDate(date.getDate() + days);
        return date;
    }

    //PRFP-14
    //aplicacion que lleva a cabo la impresion en formato APLI.
    function inicioApliMasivo(n) {
        $('#cargando').fadeIn(100);

        window.open("etiqueta_recogida_apli.php?masivo=recogida&inicio=" + n + "&albaranes=" + JSON.stringify(idRecogidasApli));
        setTimeout(() => {
            $('#cargando').fadeOut(100);
            $('#sombra').fadeOut(100);
            $('#ventana_apli_masivo').delay(100);
            $('#ventana_apli_masivo').fadeOut(300);
            idRecogidasApli = undefined;
        }, albaranes.length * 1250);

    }

    //PRFP-14
    //permite descargar las etiquetas.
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

    //PRFP-14
    //funcion auxiliar.
    //funcion que genera un numero GUID
    function generateGuid() {
        return ([1e7] + -1e3 + -4e3 + -8e3 + -1e11).replace(/[018]/g, c =>
            (c ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> c / 4).toString(16)
        );
    }

    //funcion que nos devuleve si la fecha seleccionada es hoy o no.
    function esParaHoy(d, m, a) {
        var hoyBBDD = new Date(a, m, d);
        var fechaCalendario = new Date(nuevaRecogidaAno, nuevaRecogidaMes - 1, nuevaRecogidaDia);
        return hoyBBDD.toISOString() == fechaCalendario.toISOString();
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

            $("#fecha_desde").attr("value", start.format('DD/MM/YYYY'));
            $("#fecha_hasta").attr("value", end.format('DD/MM/YYYY'));
        });
    });
</script>