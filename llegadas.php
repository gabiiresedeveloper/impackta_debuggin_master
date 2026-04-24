<?php
include 'menu_izquierda.php';
include 'menu_superior.php';


if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I")
{
    if ($_SESSION["calificacionCliente"] == "M")
    {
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
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Llegadas</title>
        <style>



            #tabla_llegadas_filter{
                width:474px;
                margin-bottom: 10px;
                margin-top: -35px;
            }


            #albaranes_filtros_fecha_albaran{
                float:left;
                margin-left: 516px;
                width: 1030px;
            }


            .redonda {
                border:1px solid #00C0F3;
                -moz-border-radius:25px;
                -webkit-border-radius:25px;
                border-radius:25px;
                width:20px;
                height:20px;
                float:left;
            }
            .linea {
                margin-top: 10px;
                border-bottom: 1px solid #00C0F3;
                width: 113px;
                float: left;
                height: 0px;
            }


            @media screen and (max-width: 1615px){	    
                #div_llegadas{
                    width:1151px;
                }
                
                
                #albaranes_filtros_fecha_albaran{
                    width: 630px;
                }

                #tabla_llegadas_filter{
                    width:307px;
                   
                }

                #albaranes_filtros_fecha_albaran{
                    margin-left: 347px;
                    margin-top: 5px;
                    width: 800px;
                }
            }


            @media screen and (max-width: 1210px){	    
                #div_llegadas{
                    width:754px;
                }


                #tabla_llegadas_filter{
                    margin-top: -75px;
                    margin-bottom: 60px;
                    width: 650px;
                }


                #albaranes_filtros_fecha_albaran{
                    margin-left: 0px;
                    margin-top:40px;
                    width: 750px;
                }

                #icon1, #icon2{
                    margin-top: -40px !important;
                }

                #icon2{
                    margin-right: 30px !important;
                }
            }
        </style>
        <script>

            /**************************************************************
             *				DIRECCIONES HABITUALES
             ***************************************************************/
            //IACI-16 (limite fecha consultas)
            var desdeAntes;
            var hastaAntes;
            function cargar_llegadas() {
                //IACI-27 (gif carga)
                $("#cargando").show();
                var desde = document.getElementById('albaranes_fecha_desde').value;
                var hasta = document.getElementById('albaranes_fecha_hasta').value;

                //IACI-16 (limites fecha seleccion)
                if(!compruebaIntervaloFechas(desde, hasta, false)){
                    $('#cargando').fadeOut(100); 
                    Swal.fire({
                        html: "Sólo es posible consultar un rango de 31 días."
                    });
                    $("#albaranes_fecha_desde").val(desdeAntes);
                    $("#albaranes_fecha_hasta").val(hastaAntes);
                    return false;
                }else{
                    var parametros = {"desde": desde, "hasta": hasta};

                    $.ajax({
                        data: parametros,
                        url: 'cargar_llegadas.php',
                        type: 'post',
                        success: function (response) {
                            desdeAntes = desde;
                            hastaAntes = hasta;
                            $("#mostrar_llegadas").html(response);
                            //IACI-27 (gif carga)
                            $("#cargando").hide();
                        }
                    });
                }
            }

        </script>
    </head>

    <body>


        <div class="contenido">
            <div class="titulo_menu">Llegadas</div>



            <div class="xl" id="div_llegadas">
                <div class="titulo">
                    <div style="float:left">Llegadas</div>        	
                </div>
                <div class="subrayado_titulo"></div>


                <div id="albaranes_filtros_fecha_albaran">

                    <!-- IACI-33 -->

                    <input type="text" class="input_fecha rangePicker" name="fecha" id="rangePicker" style="width:200px; float:left; margin-left:9px;" value="<?php echo $fechaActual; ?> - <?php echo $fechaActual; ?>" />               

                    <input class="input_fecha" type="text" name="albaranes_fecha_desde" id="albaranes_fecha_desde" style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" hidden/>
                    <input class="input_fecha" type="text" name="albaranes_fecha_hasta" id="albaranes_fecha_hasta" style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" hidden/>
                    
                    
                    <!-- IACI-29 selector de fechas -->
                    <div style="float: left;margin-left: 25px;">
                        <button type="" class="boton" onClick="cargar_llegadas();" style="float: left;margin-top: -5px;">Buscar</button>    
                    </div>
                    <div id="icon1" style="float:right; margin-top: 7px; cursor:pointer;" onclick="window.open('excel_llegadas.php?desde=' + document.getElementById('albaranes_fecha_desde').value + '&amp;hasta=' + document.getElementById('albaranes_fecha_hasta').value);" onmousemove="mostrar_title('Exportar a excel', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/exportar.png" width="15" height="15"></div>
                    <div id="icon2" style="float:right; margin-top: 5px; cursor:pointer; margin-right: 20px;" onclick="window.open('pdf_llegadas.php?desde=' + document.getElementById('albaranes_fecha_desde').value + '&amp;hasta=' + document.getElementById('albaranes_fecha_hasta').value);" onmousemove="mostrar_title('Exportar a pdf', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/manifiesto2.png" width="15" height="19"></div>
                </div>           


                <div id="mostrar_llegadas" style="float:left; width:100%;"></div>   
            </div>
        </div>



        <?php include 'footer.php'; ?>
    </body>
</html>

<script>
    cargar_llegadas();
</script>


<script>
    $(function() {
        $('input[name="fecha"]').daterangepicker({
            opens: 'center',
            "autoApply": true,
            "maxSpan": {
                "days": 31
            },
            locale:{
                "format" : "DD/MM/YYYY",
                "applyLabel" : "Seleccionar",
                "cancelLabel" : "Cancelar",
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
        }, function(start, end, label) {

            $("#albaranes_fecha_desde").attr("value", start.format('DD/MM/YYYY'));
            $("#albaranes_fecha_hasta").attr("value", end.format('DD/MM/YYYY'));
        });
    });
</script>