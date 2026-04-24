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
        <title>Impackta - Salidas</title>
        <style>



            #tabla_historial_salidas_filter{
                width:474px;
                margin-top:-45px;
            }

            #mostrar_historial_salidas_fechas{
                float:left;
                width:500px;
                margin-left: 515px;
                margin-bottom:15px;
                height: 35px;
            }

            #historial_salidas_fecha_desde, #historial_salidas_fecha_hasta, #historial_articulos_fecha_desde, #historial_articulos_fecha_hasta{
	            margin-top: 5px;
            }
            
            #tabla_historial_articulos_filter{
                width:474px;
                margin-top:-45px;
            }

            #mostrar_historial_articulos_fechas{
                float:left;
                width:500px;
                margin-left: 515px;
                margin-bottom:15px;
                height: 35px;
            }

            #tabla_pendientes_aprobacion_length{
                display:none;
            }

            #tabla_pendientes_aprobacion_filter{
                width:474px;
                margin-bottom:20px;
            }

            #contratar_logistica{
                width:1548px;
                float:left;
                height:925px;
                margin-left:40px;
                background-image:url(img/logistica-1548.jpg);
                background-repeat: no-repeat;
                background-position: center;
                display:none;
            }

            @media screen and (max-width: 1615px){
                #div_pendientes_aprobacion{
                    width:1151px;
                }           

                #div_pedidos{
                    width:1151px;
                }

                #contratar_logistica{
                    width:1151px;
                    height:688px;
                    background-image:url(img/logistica-1151.jpg);
                    display:none;
                }

                #tabla_historial_salidas_filter{
		            width: 385px;
	            }

                #mostrar_historial_salidas_fechas{
                    margin-left: 425px;
                }

                #tabla_historial_articulos_filter{
		            width: 385px;
	            }

                #mostrar_historial_articulos_fechas{
                    margin-left: 425px;
                }
            }


            @media screen and (max-width: 1210px){
                #div_pendientes_aprobacion{
                    width:754px;
                }
           

                #div_pedidos{
                    width:754px;
                }


                #tabla_historial_salidas_filter{
                    width:653px;
                    margin-top:-95px;
                }

                #mostrar_historial_salidas_fechas{
                    margin-left: 0px;
                    margin-top:45px;
                    margin-bottom:20px;
                }
                
                
                #tabla_historial_articulos_filter{
                    width:653px;
                    margin-top:-95px;
                }

                #mostrar_historial_articulos_fechas{
                    margin-left: 0px;
                    margin-top:45px;
                    margin-bottom:20px;
                }


                #contratar_logistica{
                    width:754px;
                    height:451px;
                    background-image:url(img/logistica-754.jpg);
                    display:none;
                }

                #divNuevoSelectorFechas{
                    margin-top: 45px;
                }

                #divNuevoSelectorFechasArticulos{
                    margin-top: 45px;
                }
            }

        </style>
        <script>

            function cargar_pendientes_aprobacion() {

                $.ajax({
                    url: 'cargar_pedidos_pendientes_aprobacion.php',
                    success: function (response) {
                        $("#mostrar_pendientes_aprobacion").html(response);
                    }
                });
            }

            //IACI-16 limite fecha consulta
            var desdeAntes;
            var hastaAntes;
            function cargar_salidas() {
                $('#cargando').fadeIn(100); 
                var desde = document.getElementById('historial_salidas_fecha_desde').value;
                var hasta = document.getElementById('historial_salidas_fecha_hasta').value;

                //IACI -16 limite fecha consultas
                if(!compruebaIntervaloFechas(desde, hasta, false)){
                    $('#cargando').fadeOut(100); 
                    Swal.fire({
                        html: "Sólo es posible consultar un rango de 31 días."
                    });
                    $("#historial_salidas_fecha_desde").val(desdeAntes);
		            $("#historial_salidas_fecha_hasta").val(hastaAntes);
                    return false;
                }

                var parametros = {"desde": desde, "hasta": hasta}
                $.ajax({
                    data: parametros,
                    url: 'cargar_historial_salidas.php',
                    type: 'post',
                    success: function (response) {
                        desdeAntes = desde;
                        hastaAntes = hasta;
                        $("#mostrar_pedidos").html(response);
                        $('#cargando').fadeOut(100); 
                    }
                });
            }




            /**************************************************************
             *				HISTORIAL ARTICULOS
             ***************************************************************/
            //IACI-16 limite fecha consulta
            var desdeAntes2;
            var hastaAntes2;
            function cargar_historial_articulos() {
                $('#cargando').fadeIn(100); 
                var desde = document.getElementById('historial_articulos_fecha_desde').value;
                var hasta = document.getElementById('historial_articulos_fecha_hasta').value;

                //IACI -16 limite fecha consultas
                if(!compruebaIntervaloFechas(desde, hasta, false)){
                    $('#cargando').fadeOut(100); 
                    Swal.fire({
                        html: "Sólo es posible consultar un rango de 31 días."
                    });
                    $("#historial_articulos_fecha_desde").val(desdeAntes2);
		            $("#historial_articulos_fecha_hasta").val(hastaAntes2);
                    return false;
                }

                var parametros = {"desde": desde, "hasta": hasta}

                $.ajax({
                    data: parametros,
                    url: 'cargar_historial_salidas_articulos.php',
                    type: 'post',
                    success: function (response) {
                        desdeAntes2 = desde;
                        hastaAntes2 = hasta;
                        $("#mostrar_articulos").html(response);
                        $('#cargando').fadeOut(100); 
                    }
                });
            }





            function historial_salidas_scroll(margen) {
                if (margen == 0)
                {
                    document.getElementById('boton_historial_salidas_si').style.display = "block";
                    document.getElementById('boton_historial_salidas_no').style.display = "none";

                    document.getElementById('boton_historial_articulos_si').style.display = "none";
                    document.getElementById('boton_historial_articulos_no').style.display = "block";
                }
                else if (margen == -100)
                {
                    document.getElementById('boton_historial_salidas_si').style.display = "none";
                    document.getElementById('boton_historial_salidas_no').style.display = "block";

                    document.getElementById('boton_historial_articulos_si').style.display = "block";
                    document.getElementById('boton_historial_articulos_no').style.display = "none";
                }


                $("#historial_salidas_scroll").animate({
                    marginLeft: margen + "%"
                }, 500);
            }

        </script>
    </head>

    <body>



        <!-- REPETIR PEDIDO -->
        <div class="ventana" id="ventana_repetir_pedido" style="width:600px; height:620px; margin-left:-300px; margin-top:-310px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Repetir pedido</div><div class="ventana_close" onclick="$('#ventana_repetir_pedido').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <div id="mostrar_repetir_pedido" style="float:left; width:100%; height:580px; overflow:auto"></div>
        </div>






        <!-- POBLACIONES -->
        <div class="ventana" id="ventana_poblaciones" style="width:600px; height:450px; margin-left:-300px; margin-top:-225px; padding:15px; z-index:5">
            <div style="float:left; width:100%"><div class="ventana_titulo">Poblaciones</div><div class="ventana_close" onClick="$('#ventana_poblaciones').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <input class="input_buscar" type="text" name="buscar_poblacion_listado" id="buscar_poblacion_listado" placeholder="Población o código postal" style="width:580px; float:left; margin-bottom:20px;" onKeyUp="if (event.keyCode == 13) {
                        buscar_poblaciones_listado(document.getElementById('buscar_poblacion_listado_origen').value, this.value);
                    }"/>
            <input type="hidden" name="buscar_poblacion_listado_origen" id="buscar_poblacion_listado_origen"/>

            <div id="mostrar_poblaciones" style="float:left; width:100%"></div>
        </div>






        <!-- DEPARTAMENTOS -->
        <div class="ventana" id="ventana_departamentos" style="width:600px; height:350px; margin-left:-300px; margin-top:-175px; padding:15px; z-index:5">
            <div style="float:left; width:100%"><div class="ventana_titulo">Departamentos</div><div class="ventana_close" onClick="$('#ventana_departamentos').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <div id="mostrar_departamentos" style="float:left; width:100%"></div>
        </div>





        <div class="contenido">
            <div class="titulo_menu">Salidas</div>



            <div id="contratar_logistica"></div>



            <div class="xl" id="div_pendientes_aprobacion">
                <div class="titulo">
                    <div style="float:left">Pedidos pendientes de aprobación</div>        	
                    <div style="float:right; display:none">
                        <div style="float:left; cursor:pointer;"><img src="img/info.png" width="20" height="20" /></div>
                    </div>


                </div>


                <div class="subrayado_titulo"></div>

                <div id="mostrar_pendientes_aprobacion" style="float:left; width:100%;"></div>
            </div>



            <div class="xl" id="div_pedidos">
                <div class="titulo">
                    <div style="float:left">Historial de salidas</div>        	
                    <div style="float:right; display:none">
                        <div style="float:left; cursor:pointer;"><img src="img/info.png" width="20" height="20" /></div>
                    </div>


                </div>


                <div class="subrayado_titulo"></div>


                <div style="float:left; width:100%; margin-bottom:20px;">
                    <div id="boton_historial_salidas_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Salidas</div>
                    <div id="boton_historial_salidas_no" onClick="historial_salidas_scroll(0);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px; display:none">Salidas</div>

                    <div id="boton_historial_articulos_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; margin-left:30px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Artículos</div>
                    <div id="boton_historial_articulos_no" onClick="historial_salidas_scroll(-100);" style="float:left; font-family:'negrita', 'negritaIE'; margin-left:30px; cursor:pointer; padding:13px;">Artículos</div>            
                </div>


                <div style="width:100%; overflow:hidden; float:left">
                    <div id="historial_salidas_scroll" style="float:left; width:200%">
                        <div style="float:left; width:50%;">
                            <div id="mostrar_historial_salidas_fechas">
                                <!-- IACI-33 -->

                                <input type="text" class="input_fecha rangePicker" name="fechaSalidas" id="rangePicker" style="width:200px; float:left; margin-top: 5px;" value="<?php echo $fechaActual; ?> - <?php echo $fechaActual; ?>" />               

                                <input class="input_fecha" type="text" name="historial_salidas_fecha_desde" id="historial_salidas_fecha_desde" margin-bottom: 20px; style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" hidden/>
                                <input class="input_fecha" type="text" name="historial_salidas_fecha_hasta" id="historial_salidas_fecha_hasta" style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" hidden/>
                            
                            </div>
                            
                            <!-- IACI-29 selector fecha -->
                            <div id="divNuevoSelectorFechas" style="float: left;margin-left: 25px;">
                                <button type="" class="boton" onClick="cargar_salidas();" style="float: left;">Buscar</button>    
                            </div>
                            
                            <div style="float:right; margin-top: 7px; cursor:pointer;" onClick="window.open('excel_salidas.php?desde=' + document.getElementById('historial_salidas_fecha_desde').value + '&hasta='+ document.getElementById('historial_salidas_fecha_hasta').value);" onMouseMove="mostrar_title('Exportar a excel', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/exportar.png" width="15" height="15" /></div>

                            <div id="mostrar_pedidos" style="float:left; width:100%;"></div>
                        </div>


                        <div style="float:left; width:50%;">
                            <div id="mostrar_historial_articulos_fechas">

                                <!-- IACI-33 -->
                                <input type="text" class="input_fecha rangePicker" name="fechaArticulos" id="rangePicker" style="width:200px; float:left; margin-top: 5px;" value="<?php echo $fechaActual; ?> - <?php echo $fechaActual; ?>" />
                                
                                <input class="input_fecha" type="text" name="historial_articulos_fecha_desde" id="historial_articulos_fecha_desde" margin-bottom: 20px; style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" onChange="cargar_historial_articulos();" hidden/>
                                <input class="input_fecha" type="text" name="historial_articulos_fecha_hasta" id="historial_articulos_fecha_hasta" style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" onChange="cargar_historial_articulos();" hidden />
                            
                            </div>

                            <!-- IACI-29 selector fecha -->
                            <div id="divNuevoSelectorFechasArticulos" style="float: left;margin-left: 25px;">
                                <button type="" class="boton" onClick="cargar_historial_articulos();" style="float: left;">Buscar</button>    
                            </div>
                            
                            <div style="float:right; margin-top: 7px; cursor:pointer;" onClick="window.open('excel_salidas_articulos.php?desde=' + document.getElementById('historial_articulos_fecha_desde').value + '&hasta='+ document.getElementById('historial_articulos_fecha_hasta').value);" onMouseMove="mostrar_title('Exportar a excel', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/exportar.png" width="15" height="15" /></div>

                            <div id="mostrar_articulos" style="float:left; width:100%;"></div>

                        </div>
                    </div>
                </div>

            </div>





        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>
<script>
    cargar_pendientes_aprobacion();
    cargar_salidas();
    cargar_historial_articulos();


    cargar_direcciones_habituales();






    var direccionesHabituales = new Array();
    var poblaciones = new Array();



    var departamentos = <?php echo json_encode($_SESSION['departamentos']); ?>;
    var departamentoObligatorio = <?php echo $_SESSION['departamentoObligatorio']; ?>;
    var departamentoLigado = "<?php echo $_SESSION["idDepartamento"]; ?>";



    /**************************************************************
     *				DIRECCIONES DESTINO
     ***************************************************************/


    function cargar_direcciones_habituales() {
        $('#cargando').fadeIn(100);

        $.ajax({
            url: 'cargar_direcciones_habituales.php',
            success: function (response) {
                direccionesHabituales = response;
                cargarTodasPoblaciones();
            }, dataType: "json"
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

                $('#cargando').fadeOut(100);
            }, dataType: "json"
        });
    }

    //AC-25/AC-103
    //editar un pedido, unicamente si esta en estado pendiente.
    function abrir_editar_pedido(pedido, tipo){
        //debugger;
        //compruebo si se puede editar (su estado)
        var param = {"id": pedido};
        $.ajax({
            url: 'salidas_controller.php?funcion=getUltimoEstado',
            type: 'POST',
            data: param,
            success: function (response) {
               console.log(response);
                //comprobamos si se puede editar o no.
                if(response.status == 1){
                    if(response.data.estado.toUpperCase() == "PENDIENTE"){
                        //cambiar por url de produccion!
                        if(tipo == "administrador"){
                            window.open("control_stock.php?edicion=" + pedido, "_self");
                        }else{
                            window.open("control_stock_usuario.php?edicion=" + pedido, "_self");
                        }
                    }else{
                        Swal.fire({
                            icon: "warning",
                            html: "El pedido se encuentra en un estado no editable."
                        });    
                    }
                }else{
                    Swal.fire({
                        icon: "error",
                        html: "No se puede determinar el estado del pedido.<br>Intentelo mas tarde o pongase en contacto con su gestor."
                    });
                }
            }, dataType: "json"
        });
    }
</script>

<script>
    $(function() {
        $('input[name="fechaSalidas"]').daterangepicker({
            opens: 'center',
            "autoApply": true,
            "maxSpan": {
                "days": 30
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

            $("#historial_salidas_fecha_desde").attr("value", start.format('DD/MM/YYYY'));
            $("#historial_salidas_fecha_hasta").attr("value", end.format('DD/MM/YYYY'));
        });
    });

	$(function() {
        $('input[name="fechaArticulos"]').daterangepicker({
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

            $("#historial_articulos_fecha_desde").attr("value", start.format('DD/MM/YYYY'));
            $("#historial_articulos_fecha_hasta").attr("value", end.format('DD/MM/YYYY'));
        });
    });
</script>