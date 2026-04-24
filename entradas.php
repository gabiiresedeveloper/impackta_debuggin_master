<?php
include 'menu_izquierda.php';
include 'menu_superior.php';



if($_SESSION["calificacionCliente"]=="M" || $_SESSION["calificacionCliente"]=="I")
{
	if($_SESSION["calificacionCliente"]=="M")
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
	window.location="administracion.php";	
	</script>
    <?php
}


$fechaActual = date("d/m/Y");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Impackta - Entradas</title>
<style>


#tabla_historial_entradas_filter{
	width:474px;
	margin-top:-45px;
}

#mostrar_historial_entradas_fechas{
	float:left;
	width:500px;
	margin-left: 515px;
	margin-bottom:15px;
	height: 35px;
}

#historial_entradas_fecha_desde, #historial_entradas_fecha_hasta, #historial_articulos_fecha_desde, #historial_articulos_fecha_hasta{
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
	#div_entradas{
		width:1151px;
	}
	
	#contratar_logistica{
		width:1151px;
		height:688px;
		background-image:url(img/logistica-1151.jpg);
		display:none;
	}

	#tabla_historial_entradas_filter{
		width: 385px;
	}

	#mostrar_historial_entradas_fechas{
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
	#div_entradas{
		width:754px;
	}
	
	#contratar_logistica{
		width:754px;
		height:451px;
		background-image:url(img/logistica-754.jpg);
		display:none;
	}
            
	#tabla_historial_entradas_filter{
		width:653px;
		margin-top:-95px;
	}
	
	#mostrar_historial_entradas_fechas{
		margin-left: 0px;
		margin-top:45px;
		margin-bottom:20px;
	}
	
	#tabla_historial_articulos_filter{
		width: 653px;
		margin-top:-95px;
	}
	
	#mostrar_historial_articulos_fechas{
		margin-left: 0px;
		margin-top:45px;
		margin-bottom:20px;
	}

	#divNuevoSelectorFechas,#divNuevoSelectorFechasArticulos{
		margin-top: 45px;
	}
	

}

</style>
<script>

/**************************************************************
*				SCROLL
***************************************************************/


function historial_entradas_scroll(margen){
	if(margen==0)
	{
		document.getElementById('boton_historial_entradas_si').style.display= "block";		
		document.getElementById('boton_historial_entradas_no').style.display= "none";		
			
		document.getElementById('boton_historial_articulos_si').style.display= "none";		
		document.getElementById('boton_historial_articulos_no').style.display= "block";					
	}
	else if(margen==-100)
	{
		document.getElementById('boton_historial_entradas_si').style.display= "none";		
		document.getElementById('boton_historial_entradas_no').style.display= "block";		
			
		document.getElementById('boton_historial_articulos_si').style.display= "block";		
		document.getElementById('boton_historial_articulos_no').style.display= "none";	
	}
	
	
	$("#historial_entradas_scroll").animate({
		marginLeft: margen + "%"
	}, 500);
}


/**************************************************************
*				HISTORIAL ENTRADAS
***************************************************************/
//IACI-16 limite fecha consulta
var desdeAntes2;
var hastaAntes2;
function cargar_historial_entradas(){
	$('#cargando').fadeIn(100); 
	var desde = document.getElementById('historial_entradas_fecha_desde').value;
	var hasta = document.getElementById('historial_entradas_fecha_hasta').value;

	//IACI -16 limite fecha consultas
	if(!compruebaIntervaloFechas(desde, hasta, false)){
		$('#cargando').fadeOut(100); 
		Swal.fire({
			html: "Sólo es posible consultar un rango de 31 días."
		});
		$("#historial_entradas_fecha_desde").val(desdeAntes2);
		$("#historial_entradas_fecha_hasta").val(hastaAntes2);
		return false;
	}

	var parametros = {"desde": desde, "hasta": hasta}
	
	$.ajax({
		data:  parametros,
		url:   'cargar_historial_entradas.php',
		type:  'post',
		success:  function (response) {
			desdeAntes2 = desde;
            hastaAntes2 = hasta;
			$("#mostrar_historial_entradas").html(response);
			$('#cargando').fadeOut(100);
		}
	});
}


/**************************************************************
*				HISTORIAL ARTICULOS
***************************************************************/
//IACI-16 limite fecha consulta
var desdeAntes;
var hastaAntes;
function cargar_historial_articulos(){
	$('#cargando').fadeIn(100); 
	var desde = document.getElementById('historial_articulos_fecha_desde').value;
	var hasta = document.getElementById('historial_articulos_fecha_hasta').value;

	//IACI -16 limite fecha consultas
	if(!compruebaIntervaloFechas(desde, hasta, false)){
		$('#cargando').fadeOut(100); 
		Swal.fire({
			html: "Sólo es posible consultar un rango de 31 días."
		});
		$("#historial_articulos_fecha_desde").val(desdeAntes);
		$("#historial_articulos_fecha_hasta").val(hastaAntes);
		return false;
	}
	
	var parametros = {"desde": desde, "hasta": hasta}
	
	$.ajax({
		data:  parametros,
		url:   'cargar_historial_entradas_articulos.php',
		type:  'post',
		success:  function (response) {
			desdeAntes = desde;
            hastaAntes = hasta;
			$("#mostrar_historial_articulos").html(response);
			$('#cargando').fadeOut(100); 
		}
	});
}



/**************************************************************
*				DETALLE ENTRADA
***************************************************************/

function abrir_detalle_entrada(entrada){
	$('#sombra').fadeIn(100);
	
	var parametros = {"entrada": entrada};
	
	$.ajax({
		data:  parametros,
		url:   'cargar_detalle_entrada.php',
		type:  'post',
		success:  function (response) {		
			
			$("#mostar_detalle_entrada").html(response);
			
			$('#ventana_detalle_entrada').delay(100);
			$('#ventana_detalle_entrada').fadeIn(300);
		}
	});
}
</script>

</head>

<body>


<!-- DETALLE PEDIDO -->
<div class="ventana" id="ventana_detalle_entrada" style="width:500px; height:540px; margin-left:-250px; margin-top:-270px; padding:15px;"> 
    
	<div id="mostar_detalle_entrada" style="float:left; width:100%; height:458px;"></div>
</div>


<div class="contenido">
	<div class="titulo_menu">Entradas</div>
           
	<div id="contratar_logistica"></div>
    

    <div class="xl" id="div_entradas" style="min-height: calc(100vh - 286px);">
        <div class="titulo">
        	<div style="float:left;">Historial de entradas</div>
            <div style="float:right; display:none">
            	<div style="float:left; cursor:pointer"><img src="img/info.png" width="20" height="20" /></div>                              
            </div>
        </div>
        
        <div class="subrayado_titulo"></div>
        
        <div style="float:left; width:100%; margin-bottom:20px;">
            <div id="boton_historial_entradas_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Entradas</div>
            <div id="boton_historial_entradas_no" onClick="historial_entradas_scroll(0);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px; display:none">Entradas</div>
            
            <div id="boton_historial_articulos_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; margin-left:30px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Artículos</div>
            <div id="boton_historial_articulos_no" onClick="historial_entradas_scroll(-100);" style="float:left; font-family:'negrita', 'negritaIE'; margin-left:30px; cursor:pointer; padding:13px;">Artículos</div>            
        </div>
        
        <div style="width:100%; overflow:hidden; float:left">
	        <div id="historial_entradas_scroll" style="float:left; width:200%">
            	<div style="float:left; width:50%;">

                    <div id="mostrar_historial_entradas_fechas">

						<!-- IACI-33 -->
						<input type="text" class="input_fecha rangePicker" name="fechaEntradas" id="rangePicker" style="width:200px; float:left; margin-top:5px; " value="<?php echo $fechaActual; ?> - <?php echo $fechaActual; ?>" />

                    	<input class="input_fecha" type="text" name="historial_entradas_fecha_desde" id="historial_entradas_fecha_desde" margin-bottom: 20px; style="width:216px; float:left;" value="<?php echo $fechaActual;?>" hidden/>
						<input class="input_fecha" type="text" name="historial_entradas_fecha_hasta" id="historial_entradas_fecha_hasta" style="width:216px; float:left;" value="<?php echo $fechaActual;?>" hidden />

                    </div>

					<!-- IACI-29 selector fecha -->
					<div id="divNuevoSelectorFechas" style="float: left;margin-left: 25px;">
						<button type="" class="boton" onClick="cargar_historial_entradas();" style="float: left;">Buscar</button>    
					</div>
					
                    
                        <div style="float:right; margin-top: 7px; cursor:pointer;" onClick="window.open('excel_entradas.php?desde=' + document.getElementById('historial_entradas_fecha_desde').value + '&hasta='+ document.getElementById('historial_entradas_fecha_hasta').value);" onMouseMove="mostrar_title('Exportar a excel', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/exportar.png" width="15" height="15" /></div>
                                    
                	<div id="mostrar_historial_entradas" style="float:left; width:100%;"></div>
                </div>
                
                
                
                <div style="float:left; width:50%;">
                    <div id="mostrar_historial_articulos_fechas">
						<!-- IACI-33 -->
						<input type="text" class="input_fecha rangePicker" name="fechaArticulos" id="rangePicker" style="width:200px; float:left; margin-top: 5px;" value="<?php echo $fechaActual; ?> - <?php echo $fechaActual; ?>" />               

                    	<input class="input_fecha" type="text" name="historial_articulos_fecha_desde" id="historial_articulos_fecha_desde" margin-bottom: 20px; style="width:216px; float:left;" value="<?php echo $fechaActual;?>" hidden/>
                    	<input class="input_fecha" type="text" name="historial_articulos_fecha_hasta" id="historial_articulos_fecha_hasta" style="width:216px; float:left;" value="<?php echo $fechaActual;?>" hidden/>
                    </div>
					<!-- IACI-29 selector fecha -->
					<div id="divNuevoSelectorFechasArticulos" style="float: left;margin-left: 25px;">
						<button type="" class="boton" onClick="cargar_historial_articulos();" style="float: left;">Buscar</button>    
					</div>
                    
                    <div style="float:right; margin-top: 7px; cursor:pointer;" onClick="window.open('excel_entradas_articulos.php?desde=' + document.getElementById('historial_articulos_fecha_desde').value + '&hasta='+ document.getElementById('historial_articulos_fecha_hasta').value);" onMouseMove="mostrar_title('Exportar a excel', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/exportar.png" width="15" height="15" /></div>
                                    
                	<div id="mostrar_historial_articulos" style="float:left; width:100%;"></div>                
                </div>
            </div>
        </div>
          
    </div>	
</div>

<?php include 'footer.php';?>
</body>
</html>
<script>
cargar_historial_entradas();
cargar_historial_articulos();

</script>

<script>
    $(function() {
        $('input[name="fechaEntradas"]').daterangepicker({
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

            $("#historial_entradas_fecha_desde").attr("value", start.format('DD/MM/YYYY'));
            $("#historial_entradas_fecha_hasta").attr("value", end.format('DD/MM/YYYY'));
        });
    });

	$(function() {
        $('input[name="fechaArticulos"]').daterangepicker({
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

            $("#historial_articulos_fecha_desde").attr("value", start.format('DD/MM/YYYY'));
            $("#historial_articulos_fecha_hasta").attr("value", end.format('DD/MM/YYYY'));
        });
    });
</script>