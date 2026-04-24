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
<title>Impackta - Devoluciones</title>
<style>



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



#tabla_devoluciones_filter{
    width:474px;
	margin-bottom: 10px;
    margin-top: -35px;
}


#albaranes_filtros_fecha_albaran{
	float:left;
	margin-left: 516px;
}


@media screen and (max-width: 1615px){	    
    #div_devoluciones{
        width:1151px;
    }
	
	#albaranes_filtros_fecha_albaran{
		margin-left: 309px;
	}
	
	#tabla_devoluciones_filter{
	    margin-bottom: 60px;
		width: 268px;
	}
}



@media screen and (max-width: 1210px){	    
    #div_devoluciones{
        width:754px;
    }

	#tabla_devoluciones_filter{
		margin-top: -78px;
		width: 732px;
	}

	#albaranes_filtros_fecha_albaran{
		margin-left: 0px;
		margin-top:45px;
	}

	#albaranes_fecha_desde, #albaranes_fecha_hasta{
		width: 172px !important;
	}
}
</style>
<script>

//IACI-16 limite fecha consulta
var desdeAntes;
var hastaAntes;
function cargar_devoluciones(){	
	//IACI-27 (gif carga)
	$("#cargando").show();
	var tipo = document.getElementById('fecha_tipo').value;
	var desde = document.getElementById('albaranes_fecha_desde').value;
    var hasta = document.getElementById('albaranes_fecha_hasta').value;

	if(!compruebaIntervaloFechas(desde, hasta, false)){
		$('#cargando').fadeOut(100); 
		Swal.fire({
			html: "Sólo es posible consultar un rango de 31 días."
		});
		$("#albaranes_fecha_desde").val(desdeAntes);
		$("#albaranes_fecha_hasta").val(hastaAntes);
		return false;
	}else{
		var parametros = {"desde": desde, "hasta": hasta, "tipo": tipo};

		$.ajax({
			data: parametros,
			url:   'cargar_devoluciones.php',
			type: 'post',
			success:  function (response) {
				desdeAntes = desde;
            	hastaAntes = hasta;
				$("#mostrar_devoluciones").html(response);	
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
		<div class="titulo_menu">Devoluciones</div>

	

		<div class="xl" id="div_devoluciones">
			<div class="titulo">
				<div style="float:left">Devoluciones</div>        	
			</div>
			<div class="subrayado_titulo"></div>
			
            
             <div id="albaranes_filtros_fecha_albaran">
                 <select class="select" name="fecha_tipo" id="fecha_tipo" style="float:left; width:150px;" onChange="cargar_devoluciones();">
                    <option style="background:#1ac1f0; color:#FFF" value="r.fechaSolicitud">Fecha solicitud</option>
                    <option style="background:#1ac1f0; color:#FFF" value="r.fecha">Fecha recogida</option>
                </select>

				<!-- IACI-33 -->

				<input type="text" class="input_fecha rangePicker" name="fecha" id="rangePicker" style="width:200px; float:left; margin-left:9px;" value="<?php echo $fechaActual; ?> - <?php echo $fechaActual; ?>" />               

                <input class="input_fecha" type="text" name="albaranes_fecha_desde" id="albaranes_fecha_desde" margin-bottom: 20px; style="width:216px; float:left; margin-left:20px;" value="<?php echo $fechaActual; ?>" hidden/>
	            <input class="input_fecha" type="text" name="albaranes_fecha_hasta" id="albaranes_fecha_hasta" style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" hidden/>
				
				<!-- IACI-29 selector de fecha -->
				<div style="float: left;margin-left: 25px;">
					<button type="" class="boton" onClick="cargar_devoluciones();" style="float: left;margin-top:-5px">Buscar</button>    
				</div>
			</div>           
            
			
			<div id="mostrar_devoluciones" style="float:left; width:100%;"></div>   
		</div>
	</div>



	<?php include 'footer.php';?>
</body>
</html>

<script>
cargar_devoluciones();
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