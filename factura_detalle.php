<?php
include 'menu_izquierda.php';
include 'menu_superior.php';

include('connect.php');

$factura = $_GET["factura"];

$consulta = "SELECT factura FROM facturas WHERE codigo_cli='" . $_SESSION["idCliente"] . "' AND factura='$factura'";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir)) {
} else {
?>
    <script>
        window.location.href = 'perfil.php';
    </script>
<?php
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Impackta - Detalle factura</title>
    <style>
        #tabla_detalle_factura_length {
            display: none;
        }

        #tabla_detalle_factura_filter {
            width: 474px;
            margin-bottom: 15px;
            margin-top: -23px;
        }

        @media screen and (max-width: 1615px) {
            #div_detalle_factura {
                width: 1151px;
            }
        }


        @media screen and (max-width: 1210px) {
            #div_detalle_factura {
                width: 754px;
            }
        }
    </style>
    <script>
        function cargar_detalle() {

            $('#cargando').fadeIn(100);
            var parametros = {
                "factura": "<?php echo $factura; ?>"
            };

            $.ajax({
                data: parametros,
                url: 'cargar_factura_detalle.php',
                type: 'post',
                success: function(response) {

                    var table = $('#tabla_detalle_factura').DataTable({
                        destroy: true,
                        colReorder: false,
                        scrollX: true,
                        paging: true,
                        scrollY: "calc(100vh - 400px)",
                        "lengthMenu": [
                            [50, 100, 500],
                            [50, 100, 500]
                        ],
                        "order": [
                            [2, "asc"]
                        ],
                        data: response,
                        columns: [{
                                title: "Albarán"
                            },
                            {
                                title: "Referencia"
                            },
                            {
                                title: "Fecha"
                            },
                            {
                                title: "Dpt."
                            },
                            {
                                title: "Población origen"
                            },
                            {
                                title: "Destinatario"
                            },
                            {
                                title: "Dirección destino"
                            },
                            {
                                title: "Población destino"
                            },
                            {
                                title: "Servicio"
                            },
                            {
                                title: "Bultos"
                            },
                            {
                                title: "Peso"
                            },
                            {
                                title: "Cantidad"
                            },
                            {
                                title: "Precio unidad"
                            },
                            {
                                title: "Base imponible"
                            },
                            {
                                title: "Total"
                            }
                        ],
                        columnDefs: [{
                            type: 'dd-mm-yyyy',
                            targets: 2
                        }]
                    });


                    $('#cargando').fadeOut(100);

                },
                dataType: "json"

            });
        }
    </script>
</head>

<body>
    <div class="contenido">
        <div class="titulo_menu">Factura</div>



        <div class="xl" id="div_detalle_factura">
            <div class="titulo">
                <div style="float:left">Detalle factura <?php echo $factura; ?></div>
            </div>
            <div class="subrayado_titulo"></div>

            <div onMouseMove="mostrar_title('Exportar excel', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right; margin-top: 8px; cursor:pointer;" onClick="window.open('excel_factura_detalle.php?factura=<?php echo $factura; ?>');"><img src="img/exportar.png" width="15" height="15" /></div>

            <div style="float:left; width:100%;">
                <table id="tabla_detalle_factura" cellspacing="2" cellpadding="2" width="100%"></table>
            </div>
        </div>

    </div>

    <?php include 'footer.php'; ?>
</body>

</html>

<script>
    cargar_detalle();
</script>