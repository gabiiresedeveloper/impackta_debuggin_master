<?php
include('connect.php');

include 'menu_izquierda.php';
include 'menu_superior.php';


$fechaActual = date("d/m/Y");

$id = $_GET["id"];
$idCliente = $_SESSION["idCliente"];

$consulta = "SELECT codigo, nombre, descripcion, imagen FROM logisticamateriales WHERE idCliente='$idCliente' AND identificadorBulto='$id'";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir))
{
    $codigo = $pos[0];
    $nombre = $pos[1];
    $descripcion = $pos[2];
    $imagen = $pos[3];



    $consulta = "SELECT DATE_FORMAT(le.fecha, '%d/%m/%Y') FROM logisticaentradas le JOIN logisticaentradaslineas lel ON lel.idLogisticaEntrada=le.idLogisticaEntrada WHERE le.idCliente='$idCliente' AND lel.identificadorBulto='$id' ORDER BY le.fecha LIMIT 1";
    $resultDir = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_row($resultDir))
    {
        $fechaDesdeEntrada = $pos[0];
    } else
    {
        $fechaDesdeEntrada = $fechaActual;
    }



    $consulta = "SELECT DATE_FORMAT(ls.fecha, '%d/%m/%Y') FROM logisticasalidas ls JOIN logisticaentradaslineas lel ON lel.idLogisticaSalida=ls.idLogisticaSalida WHERE ls.idCliente='$idCliente' AND lel.identificadorBulto='$id' ORDER BY ls.fecha LIMIT 1";
    $resultDir = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_row($resultDir))
    {
        $fechaDesdeSalida = $pos[0];
    } else
    {
        $fechaDesdeSalida = $fechaActual;
    }
} else
{
    ?>
    <script>
        window.location.href = 'control_stock.php';
    </script>
    <?php
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

    <head>

        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <title>Impackta - Historial producto</title>

        <style>

            #tabla_historial_entradas_length{
                display:none;
            }


            #tabla_historial_entradas_filter{
                width:474px;	
                margin-top:-45px;	
            }


            #mostrar_historial_entradas_fechas{	
                float:left;	
                width:500px;	
                margin-left: 515px;	
                margin-bottom:15px;	
            }


            #tabla_historial_salidas_length{
                display:none;
            }


            #tabla_historial_salidas_filter{
                width:474px;	
                margin-top:-45px;	
            }


            #mostrar_historial_salidas_fechas{	
                float:left;	
                width:500px;	
                margin-left: 515px;	
                margin-bottom:15px;	
            }



            @media screen and (max-width: 1615px){	
                #div_informacion_producto{
                    width:1151px;
                }


                #div_entradas{
                    width:1151px;
                }

                #mostrar_historial_entradas_fechas{
                    margin-left: 0px;	
                    margin-top:45px;	
                    margin-bottom:20px;	
                }	

                #tabla_historial_entradas_filter{
                    width:474px;	
                    margin-top:-95px;	
                }


                #div_salidas{
                    width:1151px;
                }

                #mostrar_historial_salidas_fechas{
                    margin-left: 0px;	
                    margin-top:45px;	
                    margin-bottom:20px;	
                }	

                #tabla_historial_salidas_filter{
                    width:474px;	
                    margin-top:-95px;	
                }
            }



            @media screen and (max-width: 1210px){	
                #div_informacion_producto{
                    width:754px;
                }

                #div_entradas{
                    width:754px;
                }

                #div_salidas{
                    width:754px;
                }
            }

        </style>

        <script>

            $(function () {
                $("#historial_entradas_fecha_desde").datepicker({
                    closeText: 'Cerrar',
                    prevText: '&#x3c;Ant',
                    nextText: 'Sig&#x3e;',
                    currentText: 'Hoy',
                    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                        'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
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
            });




            $(function () {
                $("#historial_entradas_fecha_hasta").datepicker({
                    closeText: 'Cerrar',
                    prevText: '&#x3c;Ant',
                    nextText: 'Sig&#x3e;',
                    currentText: 'Hoy',
                    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                        'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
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
            });




            $(function () {
                $("#historial_salidas_fecha_desde").datepicker({
                    closeText: 'Cerrar',
                    prevText: '&#x3c;Ant',
                    nextText: 'Sig&#x3e;',
                    currentText: 'Hoy',
                    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                        'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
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
            });




            $(function () {
                $("#historial_salidas_fecha_hasta").datepicker({
                    closeText: 'Cerrar',
                    prevText: '&#x3c;Ant',
                    nextText: 'Sig&#x3e;',
                    currentText: 'Hoy',
                    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                        'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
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
            });


            var identificadorBulto = "<?php echo $id; ?>";


            function cargar_entradas() {

                var desde = document.getElementById('historial_entradas_fecha_desde').value;
                var hasta = document.getElementById('historial_entradas_fecha_hasta').value;


                var parametros = {"id": identificadorBulto, "desde": desde, "hasta": hasta}

                $.ajax({
                    data: parametros,
                    url: 'cargar_historial_entradas_producto.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_entradas").html(response);
                    }
                });
            }




            function cargar_salidas() {

                var desde = document.getElementById('historial_salidas_fecha_desde').value;
                var hasta = document.getElementById('historial_salidas_fecha_hasta').value;


                var parametros = {"id": identificadorBulto, "desde": desde, "hasta": hasta}

                $.ajax({
                    data: parametros,
                    url: 'cargar_historial_salidas_producto.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_salidas").html(response);
                    }
                });
            }
        </script>

    </head>

    <body>

        <div class="contenido">
            <div class="titulo_menu">Historial producto</div>


            <div class="xl" id="div_informacion_producto">
                <div class="titulo">
                    <div style="float:left">Información producto</div>        	
                </div>
                <div class="subrayado_titulo"></div>


                <div style="background:#FFF; float:left; width:250px; height:250px; background-repeat: no-repeat; background-size: contain; background-position: 50%; <?php if (!empty($imagen))
{
    ?> background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $imagen; ?>); <?php } else
                 {
                     ?> background-image:url(img/sin_imagen.png) <?php } ?>"></div>

                <div style="float:left; width:calc(100% - 270px); font-family:'negrita', 'negritaIE'; font-size: 18px; margin-left:20px;"><?php echo $nombre; ?></div>
                <div style="float:left; width:calc(100% - 270px); font-size: 18px; margin-left:20px; margin-top:20px;"><?php echo $codigo; ?></div>


                <div style="float:left; width:calc(100% - 270px); font-family:'negrita', 'negritaIE'; margin-left:20px; margin-top:20px;">Descripción</div>

                <div style="float:left; width:calc(100% - 270px); height:65px; overflow:auto; margin-top:10px; margin-left:20px;">			
                    <div style="float:left; width:100%;"><?php echo $descripcion; ?></div>
                </div>

                <div style="float:left; width:calc(100% - 270px); margin-top:10px; margin-left:20px;">		
                    <?php
                    $consulta2 = "SELECT ce.nombre, ce.color FROM logisticamaterialesetiquetas lme JOIN clientesetiquetas ce ON ce.idEtiqueta=lme.idEtiqueta WHERE lme.identificadorBulto='$id'";
                    $result2 = mysqli_query($link, $consulta2);
                    while ($pos2 = mysqli_fetch_array($result2))
                    {
                        ?><div class="etiqueta_grande" style="background:#<?php echo $pos2[1]; ?>; cursor:default"><div style="float:left; margin-top:3px; white-space: nowrap;"><?php echo $pos2[0]; ?></div></div><?php
                }
                    ?>
                </div>
            </div>     




            <div class="xl" id="div_entradas">
                <div class="titulo">
                    <div style="float:left">Entradas</div>        	
                </div>
                <div class="subrayado_titulo"></div>
                <div id="mostrar_historial_entradas_fechas">

                    <input class="input_fecha" type="text" name="historial_entradas_fecha_desde" id="historial_entradas_fecha_desde" margin-bottom: 20px; style="width:216px; float:left;" value="<?php echo $fechaDesdeEntrada; ?>" onChange="cargar_entradas();"/>

                           <div style="float:left; width:20px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>

                        <input class="input_fecha" type="text" name="historial_entradas_fecha_hasta" id="historial_entradas_fecha_hasta" style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" onChange="cargar_entradas();"/>

                </div>

                <div style="float:right; margin-top: 7px; cursor:pointer;" onClick="window.open('excel_entradas_productos.php?desde=' + document.getElementById('historial_entradas_fecha_desde').value + '&hasta=' + document.getElementById('historial_entradas_fecha_hasta').value + '&id=' + identificadorBulto);" onMouseMove="mostrar_title('Exportar a excel', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/exportar.png" width="15" height="15" /></div>

                <div id="mostrar_entradas" style="float:left; width:100%;"></div>  
            </div>   



            <div class="xl" id="div_salidas">
                <div class="titulo">
                    <div style="float:left">Salidas</div>        	
                </div>
                <div class="subrayado_titulo"></div>
                <div id="mostrar_historial_salidas_fechas">

                    <input class="input_fecha" type="text" name="historial_salidas_fecha_desde" id="historial_salidas_fecha_desde" margin-bottom: 20px; style="width:216px; float:left;" value="<?php echo $fechaDesdeSalida; ?>" onChange="cargar_salidas();"/>

                           <div style="float:left; width:20px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>

                        <input class="input_fecha" type="text" name="historial_salidas_fecha_hasta" id="historial_salidas_fecha_hasta" style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" onChange="cargar_salidas();"/>

                </div>

                <div style="float:right; margin-top: 7px; cursor:pointer;" onClick="window.open('excel_salidas_productos.php?desde=' + document.getElementById('historial_salidas_fecha_desde').value + '&hasta=' + document.getElementById('historial_salidas_fecha_hasta').value + '&id=' + identificadorBulto);" onMouseMove="mostrar_title('Exportar a excel', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/exportar.png" width="15" height="15" /></div>

                <div id="mostrar_salidas" style="float:left; width:100%;"></div>  
            </div>     

        </div>




<?php include 'footer.php'; ?>

    </body>

</html>

<script>
    cargar_entradas();
    cargar_salidas();
</script>