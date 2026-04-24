<?php
include('connect.php');

include 'menu_izquierda.php';
include 'menu_superior.php';

$fechaActual = date("d/m/Y");

$idFollowUp = $_GET["idFollowUp"];
$idCliente = $_SESSION["idCliente"];


$consulta="SELECT nombre FROM followupsms WHERE idCliente='$idCliente' AND idFollowUp='$idFollowUp'";
$resultDir = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_row($resultDir))
{
	$nombreFollowUp = $pos[0];
}
else
{
	?>
    <script>
	window.location.href = 'followup.php';
	</script>
    <?php
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Impackta - Follow-up</title>
	<style>
	
	#tabla_estadisticas_length{
    	display:none;
	}
	
	
	#tabla_estadisticas_filter{
		width:777px;
	}



	#div_grafica_entregados{
		margin-left:240px;
	}

	@media screen and (max-width: 1615px){	
		#div_estadisticas_followup{
			width:1151px;
		}

		#div_grafica_followup{
			width:1151px;
		}		
	}


	@media screen and (max-width: 1210px){	
		#div_estadisticas_followup{
			width:754px;
		}

		#div_grafica_followup{
			width:754px;
		}


		#div_grafica_entregados{
			width:754px;
		}

		#div_grafica_reactividad{
			width:754px;
		}
	}
</style>
<script>
var idFollowUp = "<?php echo $idFollowUp;?>";


/**************************************************************
*				CARGAR ESTADISTICAS
***************************************************************/

function cargar_estadisticas(){
	//$('#cargando').fadeIn(100);
	
	var parametros = {"idFollowUp": idFollowUp};
	
	$.ajax({
		data: parametros,
		url:   'cargar_estadisticas_followupsms.php',
		type: 'post',
		success:  function (response) {
			$("#mostrar_estadisticas_followup").html(response);	
                        
                        cargarGrafico();
		}
	});
}


</script>
</head>

<body>


	<div class="contenido">
		<div class="titulo_menu">Follow up</div>



		<div class="xl" id="div_estadisticas_followup">
			<div class="titulo">
				<div style="float:left">Resultados de campaña</div>        	
			</div>
			<div class="subrayado_titulo"></div>
            
            <div style="float:left; width:50%; font-family:'negrita', 'negritaIE';"><?php echo $nombreFollowUp;?></div>

			<div id="mostrar_estadisticas_followup" style="float:left; width:100%; margin-top:40px;"></div>
		</div>




		<div class="xl" id="div_grafica_followup">                
			<div id="mostrar_grafica_followup" style="float:left; width:100%;">
				<div style="float:left; width:100%;margin-bottom: 25px;"">
					<canvas id="graficoAperturas" style="height: 340px;" ></canvas>
				</div>
				<div id="legendGraficoAperturas" style="float: left; width: 20%;margin-top: -6px;" class="legend2"></div>
				<div id="selectorRangos" style="float: left; width: 80%;">

					<select id="seletorFechas" class="select" style="float:left;width: 280px;" onChange="cambioSelectRango();">
						<option value="0" selected="selected">Ultimos 7 dias</option>
						<option value="1">Ultimos 30 dias</option>
						<option value="2">Periodo determinado</option>
					</select>
					<div id="seccionRangos" style="float: left; display: none;">
						<input class="input_fecha" type="text" id="rangoDesde" style="width:100px; float:left; margin-left:20px;" onChange="cargarGrafico()" />
						<div style="float:left; width:20px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>
						<input class="input_fecha" type="text" id="rangoHasta" style="width:100px; float:left;" onChange="cargarGrafico()" />

					</div>
				</div>
			</div>
		</div>


	</div>

	<?php include 'footer.php';?>
</body>
</html>
<script>
cargar_estadisticas();
</script>


<!-- CODIGO FRANCISCO -->
<script type="text/javascript" src="js/Chart.js"></script>



<script type="text/javascript">
	
        
        var num = 0;
        var myChart;
        
        function cambioSelectRango(){
		var valor = $("#seletorFechas option:selected").val();
		if (valor == 0 || valor == 1) {
                     $("#seccionRangos").hide();
                    cargarGrafico();
		}else if(valor == 2){
                    $("#seccionRangos").show();
		}
	}
        
	
	
	function cargarGrafico(){                                                           
            
            var valor = $("#seletorFechas option:selected").val();
            var fechas = new Array();
            
            
            f = new Date();
            
            var diferencia = 0;
            
            if (valor == 0) {
                
                f.setDate(f.getDate() - 6);
                
                for(i=6;i>=0;i--)
                {
                   var m = f.getMonth() + 1
                   var fecha = f.getFullYear() + "/" + m + "/" + f.getDate(); 
                   fechas.push(fecha);                                                       
                   f.setDate(f.getDate() + 1);
                }
                
                
                
                var desde = fechas[0].split("/");
                var hasta = fechas[6].split("/");
                
                
                document.getElementById('rangoDesde').value = desde[2] + "/" + desde[1] + "/" + desde[0];
                document.getElementById('rangoHasta').value = hasta[2] + "/" + hasta[1] + "/" + hasta[0];
                                                
                
            }else if(valor == 1){
                
                f.setDate(f.getDate() - 29);
                
                for(i=29;i>=0;i--)
                {
                   var m = f.getMonth() + 1
                   var fecha = f.getFullYear() + "/" + m + "/" + f.getDate(); 
                   fechas.push(fecha);                                         
                   f.setDate(f.getDate() + 1);
                }
                
                
                var desde = fechas[0].split("/");
                var hasta = fechas[29].split("/");
                
                
                document.getElementById('rangoDesde').value = desde[2] + "/" + desde[1] + "/" + desde[0];
                document.getElementById('rangoHasta').value = hasta[2] + "/" + hasta[1] + "/" + hasta[0];
                
                
            }else if(valor == 2){
                var res = document.getElementById("rangoDesde").value.split("/");
                var fecha1 = new Date(res[2] + "/" + res[1] + "/" + res[0]);
                var res = document.getElementById("rangoHasta").value.split("/");
                var fecha2 = new Date(res[2] + "/" + res[1] + "/" + res[0]);
                var resta = fecha2.getTime() - fecha1.getTime();
                diferencia = Math.round(resta / (1000 * 60 * 60 * 24));
                
                
                
                for(i=diferencia;i>=0;i--)
                {
                   var m = fecha1.getMonth() + 1
                   var fecha = fecha1.getFullYear() + "/" + m + "/" + fecha1.getDate(); 
                   fechas.push(fecha);                                         
                   fecha1.setDate(fecha1.getDate() + 1);
                }
                

            }
            
            
            if (diferencia < 62 && fechas.length > 0)
            {                                
                console.log(fechas);
            
            
                var parametros = {"idFollowUp": idFollowUp, "fechas": JSON.stringify(fechas)};

                $.ajax({
                        data:  parametros,
                        url: 'dame_estadisticas_apertura_sms.php',
                        type:  'post',
                        success: function (response) {  

                        if(num > 0)
                        {
                            myChart.destroy();
                        }
                        
                        var ctx = document.getElementById('graficoAperturas').getContext('2d');                        
                        myChart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: response[0],
                                datasets: [{
                                    label: 'SMS',
                                    data: response[1],
                                    backgroundColor: 'rgba(13, 116, 145, 1)',
                                    borderColor: 'rgba(13, 116, 145, 1)',
                                    pointRadius: '0',
                                    fill: false
                                }]
                            },
                            options: {
                                maintainAspectRatio: false,				
                                legend:{
                                        display: false
                                },
                                scales: {
                                        xAxes: [{
                                                stacked: false,
                                                beginAtZero: true,
                                                gridLines: {
                                                        display:false
                                                }   
                                        }]
                                }
                            }
                        });
                        
                        
                       
                       num = num + 1; 

                    }, dataType: "json"
                });
            }
            else
            {
                alert("Solo puede seleccionar un rango de 2 meses");
            }
                        
        }


	


	//datapicker

	$(function() {
		$("#rangoDesde").datepicker({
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
			//minDate: 0,
			//maxDate: 0,
			isRTL: false,
			showMonthAfterYear: false,
			yearSuffix: ''
		});
	});



	$(function() {
		$("#rangoHasta").datepicker({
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
			//minDate: 0,
			isRTL: false,
			showMonthAfterYear: false,
			yearSuffix: ''
		});
	});

</script>

<style type="text/css">

.legend {
	list-style:none;
	font-size: 10pt;
	margin-left: 25px;
	cursor: default;
}
.legend ul li{
	list-style:none;
	margin-bottom: 20px;
	text-indent: -25px;
}
.legend ul li span{ 
	width:20px; 
	height:8px;
	display:inline-block; 
	margin-right:5px; 
	border-radius: 15px;

}


.legend2 {
	list-style:none;
	font-size: 10pt;
	margin-left: -40px;
	cursor: default;
}
.legend2 ul li{
	list-style:none;
	margin-bottom: 20px;
	display: inline;
	margin-left: 15px;
}
.legend2 ul li span{ 
	width:20px; 
	height:8px;
	display:inline-block; 
	margin-right:5px; 
	border-radius: 15px;

}
</style>
