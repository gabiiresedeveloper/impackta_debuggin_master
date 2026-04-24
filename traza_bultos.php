<?php
error_reporting(0);
include 'menu_izquierda.php';
include 'menu_superior.php';
$idTrafico = $_POST['idTrafico'];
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
        window.location = "envios.php";
    </script>
<?php
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/locale/es.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Impackta - Trazar bultos</title>
    <style>
        table.dataTable th,
        table.dataTable td {
            white-space: nowrap;
        }

        table.dataTable tbody tr {
            height: 40px;
        }

        .checkbox-column {
            width: 20px;
        }

        .large-column {
            width: 200px;
        }

        #tabla_albaranes_filter {
            width: 275px;
            /*margin-top:-63px;*/
            margin-top: -43px;
        }

        .input_scaner {
            background: url("../img/scaner_b.png") no-repeat 98% center;
        }

        #inputCodigoBarras {
            width: 575px;
            margin-top: 4px;
            float: right;
        }

        #selectTraza {
            margin-top: 4px;
            float: right;
            width: 140px;
        }

        #albaranes_filtros_fecha_albaran {
            width: 100%;
            float: left;
        }

        @media screen and (max-width: 1615px) {
            #inputCodigoBarras {
                width: 400px;
            }

            .xl {
                width: 1165px;
            }
        }

        @media screen and (max-width: 1210px) {
            .xl {
                width: 762px;
            }

            #inputCodigoBarras {
                width: 200px;
            }
        }

        @media screen and (max-width: 1210px) {

            #tabla_albaranes_filter {
                width: 140px;
            }
        }
    </style>
    <script>
        //Variable global, en ella guardaremos el dataSet que nos devuelva el servidor.
        let dataSet;

        //Variables globales para la geolocalizacion.
        let lat = -1;
        let lon = -1;

        //variable para gestionar la tabla.
        let tabla_albaranes;

        $(document).ready(function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition, showError);
            } else {
                console.log("Geolocalización no es soportada por este navegador.");
            }

            function showPosition(position) {
                lat = position.coords.latitude;
                lon = position.coords.longitude;
                console.log("Latitud: " + lat + ", Longitud: " + lon);
            }

            function showError(error) {
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        console.log("El usuario negó la solicitud de geolocalización.");
                        break;
                    case error.POSITION_UNAVAILABLE:
                        console.log("La información de la ubicación no está disponible.");
                        break;
                    case error.TIMEOUT:
                        console.log("La solicitud de ubicación ha caducado.");
                        break;
                    case error.UNKNOWN_ERROR:
                        console.log("Se ha producido un error desconocido.");
                        break;
                }
            }

            $("#cargando").show();
            //funcion que coge el parametro de la url y muestra los bultos que tiene esa llamada de trafico. 
            cargar_bultos();
        });

        //funcion que coge el parametro de la url y lo devuelve.
        function getParameterByName(param) {
            var url = window.location.href;
            var url = new URL(url);
            var parameter = url.searchParams.get(param);
            return parameter;
        }

        //funcion que espera a insertar el intro. Si lo hacen envia el codigo de barras al servidor.
        function trazaBulto(event) {
            let codigoBarras = $("#inputCodigoBarras").val();

            //si presiona intro y el input tiene 18 digitos.
            if (event.keyCode == 13) {
                if (codigoBarras.length != 18) {
                    Swal.fire({
                        text: "El código de barras debe tener 18 dígitos"
                    });
                    return;
                }

                $("#cargando").show();

                //antes de hacer la llamada ajax miramos si existe el codigo de barras en la tabla.
                let existe = false;
                let indice = -1;
                for (let i = 0; i < dataSet.length; i++) {
                    if (dataSet[i].codigo_barras == codigoBarras) {
                        indice = i;
                        existe = true;
                        break;
                    }
                }

                if (existe) {
                    //comprobamos que el bulto no haya sido trazado ya.
                    if (dataSet[indice].fecha_traza) {
                        Swal.fire({
                            text: "El bulto ya ha sido trazado anteriormente"
                        });
                        $("#cargando").hide();
                        return;
                    }

                    let idTrafico = <?= $idTrafico ?>; //getParameterByName('idTrafico');
                    let cmd = "trazaBulto";
                    let datos = JSON.stringify(dataSet[indice]);

                    $.ajax({
                        type: "POST",
                        url: "config_trazas.php",
                        dataType: "json",
                        data: {
                            idTrafico,
                            datos,
                            cmd,
                            lat,
                            lon
                        },
                        success: function(response) {
                            if (response[0].status === 'OK') {
                                tabla_albaranes.destroy();
                                cargar_bultos();
                                $("#inputCodigoBarras").val("").focus();
                            } else {
                                Swal.fire({
                                    text: "Error al trazar el bulto"
                                });
                                $("#cargando").hide();
                                $("#inputCodigoBarras").val("").focus();
                            }
                        }
                    });
                } else {
                    Swal.fire({
                        text: "El código de barras no existe en la tabla"
                    });
                    $("#cargando").hide();
                    $("#inputCodigoBarras").val("").focus();
                    return;
                }
            }
        }

        //Onchange del select que filtra las trazas.
        function filtraSeleccion() {
            console.log("Cambiado");
            var value = $("#selectTraza option:selected").val();
            if (value == "0") {
                //esto es todas la columnas.
                tabla_albaranes.columns().search('').draw();
            } else if (value == "1") {
                //Buscamos en la segunda columna (la primera es el check) un caracter vacio (regular expresion)
                tabla_albaranes.columns(1).search('^$', true, false).draw();
            } else if (value == "2") {
                //Buscamos en la segunda columna (la primera es el check) un caracter que no sea vacio (regular expresion)
                tabla_albaranes.columns(1).search('^(?!\s*$).+', true, false).draw();
            }
        };

        //funcion que carga los bultos de la llamada de trafico.
        function cargar_bultos() {
            $("#cargando").show();
            let idTrafico = <?= $idTrafico ?>; //getParameterByName('idTrafico');
            let cmd = "load"

            $.ajax({
                type: "POST",
                url: "config_trazas.php",
                data: {
                    idTrafico,
                    cmd
                },
                success: function(data) {
                    dataSet = JSON.parse(data);

                    jQuery.extend(jQuery.fn.dataTableExt.oSort, {
                        "datetime-es-pre": function(a) {
                            return moment(a, 'DD-MM-YYYY HH:mm').toDate();
                        },
                        "datetime-es-asc": function(a, b) {
                            return a - b;
                        },
                        "datetime-es-desc": function(a, b) {
                            return b - a;
                        }
                    });

                    tabla_albaranes = $('#tabla_albaranes').DataTable({
                        paging: false,
                        scrollX: true,
                        //scrollCollapse: true,
                        data: dataSet,
                        columns: [{
                                data: 'fecha_traza',
                                render: function(data, type, row) {
                                    return '<img class="select-checkbox"' + (data ? 'src= "./img/activado_finalizado.png"' : '') + '>';
                                },
                                orderable: false,
                                className: 'checkbox-column'
                            },
                            {
                                data: 'fecha_traza',
                                render: function(data, type, row) {
                                    return data ? moment(data).locale('es').format('DD-MM-YYYY HH:mm') : '';

                                },
                                type: 'datetime-es',
                                className: 'large-column'
                            },
                            {
                                data: 'fecha_envio',
                                render: function(data, type, row) {
                                    return moment(data).locale('es').format('DD-MM-YYYY');
                                },
                                type: 'datetime-es'
                            },
                            {
                                data: 'referencia'
                            },
                            {
                                data: 'serviciocompleto'
                            },
                            {
                                data: 'codigo_barras'
                            },
                            {
                                data: 'nombre_servicio'
                            },
                            {
                                data: 'bulto'
                            },
                            {
                                data: 'destinatario'
                            },
                            {
                                data: 'poblacion'
                            },
                            {
                                data: 'cp'
                            }
                        ],
                        columnDefs: [{
                            orderable: false,
                            className: 'select-checkbox',
                            targets: 0
                        }, {
                            type: 'dd-mm-yyyy',
                            targets: 1
                        }, ],
                        select: {
                            style: 'multi',
                            selector: 'td:first-child'
                        },
                        order: [
                            [1, 'asc']
                        ]
                    });

                    $("#input_tabla_albaranes_filter").css("margin-top", "-27px").attr("placeholder", "Buscar por albaran, codigo de barras...");
                    $("#cargando").hide();
                }
            });
        }
    </script>
</head>

<body>
    <div class="contenido">
        <div class="titulo_menu">Traza de bultos</div>
        <div class="xl" id="div_albaranes">
            <div class="titulo">
                <div style="float:left;">Bultos</div>
            </div>
            <div class="subrayado_titulo"></div>
            <div id="albaranes_filtros_fecha_albaran">
                <div id="divSelectTrazas" style="float: right;margin-left: 25px;">
                    <select id="selectTraza" class="select" Onchange="filtraSeleccion()">
                        <option value="0">Todas las trazas</option>
                        <option value="1">Bultos NO leidos</option>
                        <option value="2">Bultos leidos</option>
                    </select>
                </div>
                <div id="divInputCodigoBarras" style="float: right;margin-left: 25px;">
                    <input id="inputCodigoBarras" type="text" class="input_scaner" placeholder="Código de barras..." onkeyup="trazaBulto(event)"></input>
                </div>
            </div>
        </div>

        <div id="mostrar_albaranes" style="float:left; width:98%; margin-left: 2%;">
            <table id="tabla_albaranes" cellspacing="0" cellpadding="0" width="100%">
                <thead>
                    <tr>
                        <th class="checkbox-column">&nbsp;</th>
                        <th class="large-column">Fecha traza</th>
                        <th>Fecha envío</th>
                        <th>Referencia</th>
                        <th>Albaran</th>
                        <th>Código de barras</th>
                        <th>Servicio</th>
                        <th>Bulto</th>
                        <th>Destinatario</th>
                        <th>Población</th>
                        <th>Código postal</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>