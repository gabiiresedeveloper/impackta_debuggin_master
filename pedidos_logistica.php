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
<title>Impackta - Recogidas</title>
<style>

#tabla_pedidos_filter{
	width:474px;
	margin-top:-45px;
}

#albaranes_filtros_fecha_pedido{
	float:left;
	width:756px;
	margin-left: 515px;
	margin-bottom:15px;
	height: 35px;
}

#pedidos_fecha_desde, #pedidos_fecha_hasta{
	margin-top: 5px;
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
	#div_pedidos{
		width:1151px;
	}
	
	
	#tabla_pedidos_filter{
		width: 385px;
		margin-top:-50px;
	}
	
	#albaranes_filtros_fecha_pedido{
		margin-left: 425px;
		margin-bottom:20px;
	}

	#contratar_logistica{
		width:1151px;
		height:688px;
		background-image:url(img/logistica-1151.jpg);
		display:none;
	}
}

@media screen and (max-width: 1210px){	
	#div_pedidos{
		width:754px;
	}
	
	#tabla_pedidos_filter{
		width:730px;
		margin-top:-95px;
	}


	#contratar_logistica{
		width:754px;
		height:451px;
		background-image:url(img/logistica-754.jpg);
		display:none;
	}
	
	#albaranes_filtros_fecha_pedido{
		margin-left: 0px;
		margin-top: 45px;
	}

}

</style>

<script>

/**************************************************************
*				INPUTS FECHAS
***************************************************************/


$(function() {
	$("#pedidos_fecha_desde").datepicker({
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



$(function() {
	$("#pedidos_fecha_hasta").datepicker({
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




/**************************************************************
*							PEDIDOS
***************************************************************/
//IACI-16 limite fecha consulta
var desdeAntes;
var hastaAntes;
function cargar_salidas(){
	$('#cargando').fadeIn(100);
	var desde = document.getElementById('pedidos_fecha_desde').value;
	var hasta = document.getElementById('pedidos_fecha_hasta').value;

	//IACI -16 limite fecha consultas
	if(!compruebaIntervaloFechas(desde, hasta, false)){
		$('#cargando').fadeOut(100); 
		Swal.fire({
			html: "Sólo es posible consultar un rango de 31 días."
		});
		$("#pedidos_fecha_desde").val(desdeAntes);
		$("#pedidos_fecha_hasta").val(hastaAntes);
		return false;
	}
	 
	var parametros = {"desde": desde, "hasta": hasta}
	
	$.ajax({
		data:  parametros,
		url:   'cargar_pedidos_logistica.php',
		type:  'post',
		success:  function (response) {
			$("#mostrar_pedidos").html(response);
			desdeAntes = desde;
            hastaAntes = hasta;
			$('#cargando').fadeOut(100);
		}
	});
}
</script>

</head>



<body>



<!-- REPETIR PEDIDO -->
<div class="ventana" id="ventana_repetir_pedido" style="width:600px; height:620px; margin-left:-300px; margin-top:-310px; padding:15px;">
    <div style="float:left; width:100%"><div class="ventana_titulo">Repetir pedido</div><div class="ventana_close" onClick="$('#ventana_repetir_pedido').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
    
    <div id="mostrar_repetir_pedido" style="float:left; width:100%; height:580px; overflow:auto"></div>
</div>



<div class="contenido">
<div class="titulo_menu">Pedidos</div>
    
    <div id="contratar_logistica"></div>
   
    <div class="xl" id="div_pedidos">
    	<div class="titulo">
        	<div style="float:left;">Mis pedidos</div>
        </div>
        <div class="subrayado_titulo"></div>
        
        <div style="float:left; width:100%;">
                
        	<div id="albaranes_filtros_fecha_pedido">
				<!-- IACI-33 -->

				<input type="text" class="input_fecha rangePicker" name="fecha" id="rangePicker" style="width:250px; float:left; margin-top: 5px;" value="<?php echo $fechaActual; ?> - <?php echo $fechaActual; ?>" />

                <input class="input_fecha" type="text" name="pedidos_fecha_desde" id="pedidos_fecha_desde" margin-bottom: 20px; style="width:216px; float:left;" value="<?php echo $fechaActual;?>" hidden/>
                <input class="input_fecha" type="text" name="pedidos_fecha_hasta" id="pedidos_fecha_hasta" style="width:216px; float:left;" value="<?php echo $fechaActual;?>" hidden/>
				
				<!-- IACI-29 selector fecha -->
				<div id="divNuevoSelectorFechas" style="float: left;margin-left: 25px;">
					<button type="" class="boton" onClick="cargar_salidas();" style="float: left;">Buscar</button>    
				</div>
            </div>
			
        </div>
        
        <div id="mostrar_pedidos" style="float:left; width:100%;"></div>
    </div>
</div>


<?php include 'footer.php';?>
</body>
</html>

<script>  
cargar_salidas();
cargar_direcciones_habituales();

var direccionesHabituales = new Array();
var poblaciones = new Array();
var departamentos = <?php echo json_encode($_SESSION['departamentos']);?>;
var departamentoObligatorio = <?php echo $_SESSION['departamentoObligatorio'];?>;
var departamentoLigado = "<?php echo $_SESSION["idDepartamento"];?>";



/**************************************************************
*				DIRECCIONES DESTINO
***************************************************************/


function cargar_direcciones_habituales(){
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

            $("#pedidos_fecha_desde").attr("value", start.format('DD/MM/YYYY'));
            $("#pedidos_fecha_hasta").attr("value", end.format('DD/MM/YYYY'));
        });
    });

</script>