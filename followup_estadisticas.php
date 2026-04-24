<?php
include('connect.php');

include 'menu_izquierda.php';
include 'menu_superior.php';

$fechaActual = date("d/m/Y");

$idFollowUp = $_GET["idFollowUp"];
$idCliente = $_SESSION["idCliente"];


$consulta="SELECT nombre FROM followup WHERE idCliente='$idCliente' AND idFollowUp='$idFollowUp'";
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

		#div_tasa_apertura{
			width:555px;
		}

		#div_tasa_click{
			width:555px;
		}

		#div_grafica_entregados{
			margin-left:40px;
		}
	}


	@media screen and (max-width: 1210px){	
		#div_estadisticas_followup{
			width:754px;
		}

		#div_grafica_followup{
			width:754px;
		}

		#div_tasa_apertura{
			width:357px;
		}

		#div_tasa_click{
			width:357px;
		}

		#div_grafica_entregados{
			width:754px;
		}

		#div_grafica_reactividad{
			width:754px;
		}

		#div_grafica_clicks{
			width:754px;
		}
	}
</style>
<script>
var idFollowUp = "<?php echo $idFollowUp;?>";

$(document).ready(function () {	
	$(document).click(function (e) {		
		if(document.getElementById('ayuda_estadisticas_followup').style.display == "none")
		{
		}
		else
		{					
			if(e.target.id != 'ayuda_estadisticas_followup_i' && e.target.id != 'ayuda_estadisticas_followup_cuadrado')
				$('#ayuda_estadisticas_followup').fadeToggle();
		}
	});
});


/**************************************************************
*				CARGAR ESTADISTICAS
***************************************************************/

function cargar_estadisticas(){
	$('#cargando').fadeIn(100);
	
	var parametros = {"idFollowUp": idFollowUp};
	
	$.ajax({
		data: parametros,
		url:   'cargar_estadisticas_followup.php',
		type: 'post',
		success:  function (response) {
			$("#mostrar_estadisticas_followup").html(response);	
			//cargarGraficoEntregados();	
                        
                        
                        
                        
                        cargarGraficoAperturas();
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
<!--				<div style="float:right; display:none;">
					<div style="float:left; cursor:pointer;" onClick="$('#ayuda_estadisticas_followup').fadeToggle(200);"><img id="ayuda_estadisticas_followup_i" src="img/info.png" width="20" height="20" /></div>

					<div class="ayuda_videos" id="ayuda_estadisticas_followup" style="display:none">
						<div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
						<div id="ayuda_estadisticas_followup_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
							<div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
							<iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
						</div>
					</div>

				</div>-->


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
						<input class="input_fecha" type="text" id="rangoDesde" style="width:215px; float:left; margin-left:20px;" onChange="cambiarGraficaRango()" />
						<div style="float:left; width:20px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>
						<input class="input_fecha" type="text" id="rangoHasta" style="width:215px; float:left;" onChange="cambiarGraficaRango()" />

					</div>
				</div>
			</div>
		</div>




<!--
		<div class="m" id="div_tasa_apertura">        
			<div id="mostrar_tasa_apertura" style="float:left; width:100%; background:#000">TASA DE APERTURA</div>
		</div>




		<div class="m" id="div_tasa_click">        
			<div id="mostrar_tasa_click" style="float:left; width:100%; background:#000">TASA DE CLICK</div>
		</div>-->


                <!--
		<div class="s" id="div_grafica_entregados">        
			<div id="mostrar_grafica_entregados" style="float:left; width:100%;">
				<div style="float:left; width:100%;margin-bottom: 25px;">				
					<canvas id="graficoEntregados" style="float:left; width:250px; height:250px; margin-left:calc(50% - 125px);" ></canvas>
                    <div id="infoPlus1" style="float: left; margin-top:-155px; text-align: center; width:100%"></div>
					<div id="legendGraficoEntrgados" style="float: left; width: 100%; margin-top: 40px; text-align:center; margin-left:0px;" class="legend"></div>
				</div>
			</div>
		</div>


		<div class="s" id="div_grafica_reactividad">        
			<div id="mostrar_grafica_reactividad" style="float:left; width:100%;">
				<div style="float:left; width:100%;margin-bottom: 25px;">
					<canvas id="graficoReactividad" style="float:left; width:250px; height:250px; margin-left:calc(50% - 125px);" ></canvas>
   					<div id="infoPlus2" style="float: left; margin-top:-155px; text-align: center; width:100%"></div>
					<div id="legendGraficoReactividad" style="float: left; width: 100%; margin-top: 40px; text-align:center; margin-left:0px;" class="legend"></div>
				</div>
			</div>
		</div>

                
		<div class="s" id="div_grafica_clicks">        
			<div id="mostrar_grafica_clicks" style="float:left; width:100%;">
				<div style="float:left; width:100%;margin-bottom: 25px;">					
					<canvas id="graficoLinks" style="float:left; width:250px; height:250px; margin-left:calc(50% - 125px);" ></canvas>
                    <div id="infoPlus3" style="float: left; margin-top:-155px; text-align: center; width:100%"></div>
					<div id="legendGraficoLinks" style="float: left; width: 100%; margin-top: 40px; text-align:center; margin-left:0px;" class="legend"></div>
				</div>
			</div>
		</div>
                
                -->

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
	
	
	
	//variables globales
	var arrayAbiertos = [];
	var arrayClicks = [];
	var arrayAbiertosTemp = [];
	var arrayClicksTemp = [];
	var arrayAbiertosCurrent = [];
	var arrayClicksCurrent = [];
	var FechaMaxAbsoluta ="";
	var FechaMinAbsoluta ="";
	var myChart;
	var abiertos = 0;
	var clicks = 0;
	var COLORES = ["#FFD32E","#EA7777","#784A9A","#0D7491","#1AC1F0","#B4D143"];




	/*
	@Nombre: cargarGraficoAperturas()
	@Param: - 
	@Descripcion: funcion que cargara informacion y pintara el grafico.
	@Return: -
	@Fecha: 18/10/2017
	*/
	function cargarGraficoAperturas() {
		
		var ctx = document.getElementById('graficoAperturas').getContext('2d');
		var data = [];
		var data1 = [];
		var labels = [];
		var datasets = [];
		var config = {
			type: 'line',
			data: {
				datasets:[{
					data: data,
					backgroundColor: "rgb(20, 138, 173)",
					borderColor: "rgb(20, 138, 173)",
					fill: false,
					label: "Aperturas",
					pointRadius: '0',
				},
				{
					data: data1,
					backgroundColor: "rgb(26, 193, 240)",
					borderColor: "rgb(26, 193, 240)",
					fill: false,
					pointRadius: '0',
					label: "Clicks",
				}],
				labels: labels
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
		};
    	//creamos el grafico vacio.
    	myChart = new Chart(ctx,config);
    	myChart.update();
    	var fechaMax = "";
    	var fechaMin = "";
		
		var parametros = {"idFollowUp": idFollowUp};
		
    	$.ajax({
			data:  parametros,
    		url: 'dame_estadisticas_apertura.php',
			type:  'post',
    		success: function (response) {
				$('#cargando').fadeOut(100);
				
        		//separamos en dos arrays
        		for (var i = 0; i < response.length; i++) {
        			fechaMax = Date.parse(response[response.length-1]);
        			FechaMaxAbsoluta = fechaMax;
        			FechaMinAbsoluta = Date.parse(response[response.length-2]);
        			if (response[i][0] == "Abierto") {
        				var temp = [];
        				temp.push(response[i][0]);
        				temp.push(response[i][1]);
        				temp.push(response[i][2]);
        				arrayAbiertos.push(temp);
        			}else if (response[i][0] == "Click") {
        				var temp = [];
        				temp.push(response[i][0]);
        				temp.push(response[i][1]);
        				temp.push(response[i][2]);
        				arrayClicks.push(temp);
        			}
        		} 

        		//HACEMOS LOS ABIERTOS
        		arrayAbiertos.reverse();
        		//             D  H  M  S   mS
        		var mesEnMs = 7*24*60*60*1000;
        		fechaMin = fechaMax - mesEnMs;
        		var indice = 0;
        		//cojo 7 ultimos dias
        		while(Date.parse(arrayAbiertos[indice][2]) > fechaMin){
        			var temp = [];
        			temp.push(arrayAbiertos[indice][1]);
        			temp.push(arrayAbiertos[indice][2]);
        			arrayAbiertosTemp.push(temp);
        			indice++;
        		}
        		//relleno los agujeros temporales (de tiempo)
        		var indice2 = 0;
        		var indiceFecha = 0;
        		var minCurrent = fechaMax - diasEnMs(7)

        		while(minCurrent < fechaMax){
        			//definimos que dia toca buscar
        			var currentDia = fechaMax - diasEnMs(indiceFecha);
        			//comprobamos
        			if (Date.parse(arrayAbiertosTemp[indice2][1]) == currentDia) {
        				//cambio el formato de fecha
        				//grabamos
        				var fechaFormatoBueno = String(arrayAbiertosTemp[indice2][1].split("-")[2])+"/"+String(arrayAbiertosTemp[indice2][1].split("-")[1])+"/"+arrayAbiertosTemp[indice2][1].split("-")[0];
        				arrayAbiertosTemp[indice2][1] = fechaFormatoBueno;
        				var temp = [];
        				temp.push(arrayAbiertosTemp[indice2][0]);
        				temp.push(arrayAbiertosTemp[indice2][1]);
        				arrayAbiertosCurrent.push(temp);
        				indiceFecha++;
        				if(indice2 < arrayAbiertosTemp.length-1)
        				{
        					indice2++;
        				}
        			}else{
        				var temp = [];
        				var fechaTemp = new Date(currentDia);
        				var fechaFormatoBueno = String(fechaTemp.getDate())+"/"+String((fechaTemp.getMonth()+1))+"/"+String(fechaTemp.getFullYear());
        				temp.push(0);
        				temp.push(fechaFormatoBueno);
        				arrayAbiertosCurrent.push(temp);
        				indiceFecha++;
        			}

        			minCurrent = fechaMax - diasEnMs(7 - indiceFecha);
        		}
        		arrayAbiertosCurrent.reverse();
        		for (var j = 0; j < arrayAbiertosCurrent.length; j++) {
        			v = arrayAbiertosCurrent[j][0];
        			f = arrayAbiertosCurrent[j][1];
        			data.push(v);
        			labels.push(f);
        		}
        		myChart.update();
        		$("#legendGraficoAperturas").html(myChart.generateLegend());

        		//HACEMOS LOS CLICKS
        		arrayClicks.reverse();
        		//             D  H  M  S   mS
        		var mesEnMs = 7*24*60*60*1000;
        		fechaMin = fechaMax - mesEnMs;
        		var indice = 0;
        		//cojo 30 ultimos dias
        		while(Date.parse(arrayClicks[indice][2]) > fechaMin){
        			var temp = [];
        			temp.push(arrayClicks[indice][1]);
        			temp.push(arrayClicks[indice][2]);
        			arrayClicksTemp.push(temp);
        			indice++;
        		}

        		//relleno los agujeros temporales (de tiempo)
        		var indice2 = 0;
        		var indiceFecha = 0;
        		var minCurrent = fechaMax - diasEnMs(7)

        		while(minCurrent < fechaMax){
        			//definimos que dia toca buscar
        			var currentDia = fechaMax - diasEnMs(indiceFecha);
        			//comprobamos
        			if (Date.parse(arrayClicksTemp[indice2][1]) == currentDia) {
        				//cambio el formato de fecha
        				//grabamos
        				var fechaFormatoBueno = String(arrayClicksTemp[indice2][1].split("-")[2])+"/"+String(arrayClicksTemp[indice2][1].split("-")[1])+"/"+arrayClicksTemp[indice2][1].split("-")[0];
        				arrayClicksTemp[indice2][1] = fechaFormatoBueno;
        				var temp = [];
        				temp.push(arrayClicksTemp[indice2][0]);
        				temp.push(arrayClicksTemp[indice2][1]);
        				arrayClicksCurrent.push(temp);
        				if(indice2 < arrayAbiertosTemp.length-1)
        				{
        					indice2++;
        				}
        				indiceFecha++;
        			}else{
        				var temp = [];
        				var fechaTemp = new Date(currentDia);
        				var fechaFormatoBueno = String(fechaTemp.getDate())+"/"+String((fechaTemp.getMonth()+1))+"/"+String(fechaTemp.getFullYear());
        				temp.push(0);
        				temp.push(fechaFormatoBueno);
        				arrayClicksCurrent.push(temp);
        				indiceFecha++;
        			}
        			minCurrent = fechaMax - diasEnMs(7 - indiceFecha);
        		}
        		arrayClicksCurrent.reverse();
        		for (var j = 0; j < arrayClicksCurrent.length; j++) {
        			v = arrayClicksCurrent[j][0];
        			f = arrayClicksCurrent[j][1];
        			data1.push(v);
        		}
        		myChart.update();
        		$("#legendGraficoAperturas").html(myChart.generateLegend());
        		$("#rangoDesde").val(arrayClicksCurrent[0][1]);
        		$("#rangoHasta").val(arrayClicksCurrent[arrayClicksCurrent.length-1][1]);
        		var t = new Date(FechaMinAbsoluta);
        		var tt = new Date(FechaMaxAbsoluta);
				//actualizamos el valor maxdate y mindate de los datepicker        		
				$("#rangoDesde").datepicker("option", "minDate", new Date(t.getFullYear(), t.getMonth(), t.getDate()));
				$("#rangoDesde").datepicker("option", "maxDate", new Date(tt.getFullYear(), tt.getMonth(), tt.getDate()));
				var fechaTemporal = $("#rangoDesde").val().split("/")[2]+"-"+$("#rangoDesde").val().split("/")[1]+"-"+$("#rangoDesde").val().split("/")[0];
				var fechaIntTemporal = new Date(fechaTemporal);
				$("#rangoHasta").datepicker("option", "minDate", new Date(fechaIntTemporal.getFullYear(), fechaIntTemporal.getMonth(), fechaIntTemporal.getDate()));
				$("#rangoHasta").datepicker("option", "maxDate", new Date(tt.getFullYear(), tt.getMonth(), tt.getDate()));
								
			}, dataType: "json"
		});
}

	/*
	@Nombre: diasEnMs( dia )
	@Param: dia (int)
	@Descripcion: funcion que devuelve dia en milisengundos.
	@Return: int
	@Fecha: 19/10/2017
	*/
	function diasEnMs(dia){
		return dia*24*60*60*1000;
	}


	/*
	@Nombre: cambioSelectRango( )
	@Param: none
	@Descripcion: funcion que cambiara el grafico en funcion del elemento seleccionado.
	@Return: none
	@Fecha: 19/10/2017
	*/
	function cambioSelectRango(){
		var valor = $("#seletorFechas option:selected").val();
		if (valor == 0) {
			$("#seccionRangos").hide();
			cambiarGrafica(7);
		}else if(valor == 1){
			$("#seccionRangos").hide();
			cambiarGrafica(30);
		}else if(valor == 2){
			$("#seccionRangos").show();
		}
	}

	/*
	@Nombre: cambiarGrafica( dias )
	@Param: int
	@Descripcion: funcion que cambiara el grafico X dias
	@Return: none
	@Fecha: 19/10/2017
	*/
	function cambiarGrafica(dias){
		var data = [];
		var data1 = [];
		var labels = [];

		var mesEnMs = dias*24*60*60*1000;
		var fechaMax = FechaMaxAbsoluta;
		fechaMin = fechaMax - mesEnMs;
		arrayAbiertosTemp = [];
		var indice = 0;
		while(Date.parse(arrayAbiertos[indice][2]) > fechaMin){
			var temp = [];
			temp.push(arrayAbiertos[indice][1]);
			temp.push(arrayAbiertos[indice][2]);
			arrayAbiertosTemp.push(temp);
			indice++;
		}
		var indice2 = 0;
		var indiceFecha = 0;
		var minCurrent = fechaMax - diasEnMs(dias);

		arrayAbiertosCurrent = [];
		while(minCurrent < fechaMax){

			var currentDia = fechaMax - diasEnMs(indiceFecha);

			if (Date.parse(arrayAbiertosTemp[indice2][1]) == currentDia) {
				var fechaFormatoBueno = String(arrayAbiertosTemp[indice2][1].split("-")[2])+"/"+String(arrayAbiertosTemp[indice2][1].split("-")[1])+"/"+String(arrayAbiertosTemp[indice2][1].split("-")[0]);
				arrayAbiertosTemp[indice2][1] = fechaFormatoBueno;
				var temp = [];
				temp.push(arrayAbiertosTemp[indice2][0]);
				temp.push(arrayAbiertosTemp[indice2][1]);
				arrayAbiertosCurrent.push(temp);
				indiceFecha++;
				if(indice2 < arrayAbiertosTemp.length-1)
				{
					indice2++;
				}
			}else{
				var temp = [];
				var fechaTemp = new Date(currentDia);
				var fechaFormatoBueno = String(fechaTemp.getDate())+"/"+String((fechaTemp.getMonth()+1))+"/"+String(fechaTemp.getFullYear());
				temp.push(0);
				temp.push(fechaFormatoBueno);
				arrayAbiertosCurrent.push(temp);
				indiceFecha++;
			}

			minCurrent = fechaMax - diasEnMs(dias - indiceFecha);
		}
		
		arrayAbiertosCurrent.reverse();
		for (var j = 0; j < arrayAbiertosCurrent.length; j++) {
			v = arrayAbiertosCurrent[j][0];
			f = arrayAbiertosCurrent[j][1];
			data.push(v);
			labels.push(f);
		}
		myChart.config.data.datasets["0"].data = data;
		myChart.config.data.labels = labels;
		myChart.update();

		var mesEnMs = dias*24*60*60*1000;
		fechaMin = fechaMax - mesEnMs;
		arrayClicksTemp = [];
		var indice = 0;
		while(Date.parse(arrayClicks[indice][2]) > fechaMin){
			var temp = [];
			temp.push(arrayClicks[indice][1]);
			temp.push(arrayClicks[indice][2]);
			arrayClicksTemp.push(temp);
			indice++;
		}
		var indice2 = 0;
		var indiceFecha = 0;
		var minCurrent = fechaMax - diasEnMs(dias)
		arrayClicksCurrent = [];
		while(minCurrent < fechaMax){
			var currentDia = fechaMax - diasEnMs(indiceFecha);
			if (Date.parse(arrayClicksTemp[indice2][1]) == currentDia) {
				var fechaFormatoBueno = String(arrayClicksTemp[indice2][1].split("-")[2])+"/"+String(arrayClicksTemp[indice2][1].split("-")[1])+"/"+String(arrayClicksTemp[indice2][1].split("-")[0]);
				arrayClicksTemp[indice2][1] = fechaFormatoBueno;
				var temp = [];
				temp.push(arrayClicksTemp[indice2][0]);
				temp.push(arrayClicksTemp[indice2][1]);
				arrayClicksCurrent.push(temp);
				if(indice2 < arrayAbiertosTemp.length-1)
				{
					indice2++;
				}
				indiceFecha++;
			}else{
				var temp = [];
				var fechaTemp = new Date(currentDia);
				var fechaFormatoBueno = String(fechaTemp.getDate())+"/"+String((fechaTemp.getMonth()+1))+"/"+String(fechaTemp.getFullYear());
				temp.push(0);
				temp.push(fechaFormatoBueno);
				arrayClicksCurrent.push(temp);
				indiceFecha++;
			}
			minCurrent = fechaMax - diasEnMs(dias - indiceFecha);
		}
		arrayClicksCurrent.reverse();
		for (var j = 0; j < arrayClicksCurrent.length; j++) {
			v = arrayClicksCurrent[j][0];
			data1.push(v);
		}
		myChart.config.data.datasets["1"].data = data1;
		myChart.update();
		$("#rangoDesde").val(arrayClicksCurrent[0][1]);
		$("#rangoHasta").val(arrayClicksCurrent[arrayClicksCurrent.length-1][1]);	
	}


	/*
	@Nombre: cambiarGraficaRango()
	@Param: none
	@Descripcion: funcion que cambiara el grafico en funcion del rango de fechas.
	@Return: none
	@Fecha: 20/10/2017
	*/
	function cambiarGraficaRango(){
		var data = [];
		var data1 = [];
		var labels = [];
		var t = new Date($("#rangoHasta").val().split("/")[2]+"-"+$("#rangoHasta").val().split("/")[1]+"-"+$("#rangoHasta").val().split("/")[0]);
		var Max = t.getTime();
		
		var tt = new Date($("#rangoDesde").val().split("/")[2]+"-"+$("#rangoDesde").val().split("/")[1]+"-"+$("#rangoDesde").val().split("/")[0]);
		var ttt= tt.getTime();
		
		var dias = (Max-ttt)/(1000*60*60*24);
		var mesEnMs = dias*24*60*60*1000;
		var fechaMax = Max;
		fechaMin = fechaMax - mesEnMs;
		arrayAbiertosTemp = [];
		var indice = 0;
		var indiceTemp = 0;
		var found = false
		//tengo que averiguar el indice, por si el dia final no es el actual
		try{
			while(!found){
				if ( Date.parse(arrayAbiertos[indiceTemp][2]) <= fechaMax) {
					found = true;
					indice = indiceTemp;
				}else{
					indiceTemp++;
				}	
			}
		}
		catch (err){
			Swal.fire({
  text: "No se contienen datos con los dias seleccionados."});
		}

		while(Date.parse(arrayAbiertos[indice][2]) > fechaMin){
			var temp = [];
			temp.push(arrayAbiertos[indice][1]);
			temp.push(arrayAbiertos[indice][2]);
			arrayAbiertosTemp.push(temp);
			indice++;
		}
		var indice2 = 0;
		var indiceFecha = 0;
		var minCurrent = fechaMax - diasEnMs(dias);
		arrayAbiertosCurrent = [];
		while(minCurrent <= fechaMax){

			var currentDia = fechaMax - diasEnMs(indiceFecha);

			try{
				if (Date.parse(arrayAbiertosTemp[indice2][1]) == currentDia) {
					var fechaFormatoBueno = String(arrayAbiertosTemp[indice2][1].split("-")[2])+"/"+String(arrayAbiertosTemp[indice2][1].split("-")[1])+"/"+String(arrayAbiertosTemp[indice2][1].split("-")[0]);
					arrayAbiertosTemp[indice2][1] = fechaFormatoBueno;
					var temp = [];
					temp.push(arrayAbiertosTemp[indice2][0]);
					temp.push(arrayAbiertosTemp[indice2][1]);
					arrayAbiertosCurrent.push(temp);
					indiceFecha++;
					if(indice2 < arrayAbiertosTemp.length-1)
					{
						indice2++;
					}
				}else{
					var temp = [];
					var fechaTemp = new Date(currentDia);
					var fechaFormatoBueno = String(fechaTemp.getDate())+"/"+String((fechaTemp.getMonth()+1))+"/"+String(fechaTemp.getFullYear());
					temp.push(0);
					temp.push(fechaFormatoBueno);
					arrayAbiertosCurrent.push(temp);
					indiceFecha++;
				}

				minCurrent = fechaMax - diasEnMs(dias - indiceFecha);
			}
			catch(err){
				Swal.fire({
  text: "No se contienen datos con los dias seleccionados."});
				break;
			}
			
		}

		arrayAbiertosCurrent.reverse();
		for (var j = 0; j < arrayAbiertosCurrent.length; j++) {
			v = arrayAbiertosCurrent[j][0];
			f = arrayAbiertosCurrent[j][1];
			data.push(v);
			labels.push(f);
		}
		myChart.config.data.datasets["0"].data = data;
		myChart.config.data.labels = labels;
		myChart.update();



		var mesEnMs = dias*24*60*60*1000;
		fechaMin = fechaMax - mesEnMs;
		arrayClicksTemp = [];
		var indice = 0;
		var indiceTemp = 0;
		var found = false

		//tengo que averiguar el indice, por si el dia final no es el actual
		while(!found){
			if ( Date.parse(arrayAbiertos[indiceTemp][2]) <= fechaMax) {
				found = true;
				indice = indiceTemp;
			}else{
				indiceTemp++;
			}
			
		}
		while(Date.parse(arrayClicks[indice][2]) > fechaMin){
			var temp = [];
			temp.push(arrayClicks[indice][1]);
			temp.push(arrayClicks[indice][2]);
			arrayClicksTemp.push(temp);
			indice++;
		}

		var indice2 = 0;
		var indiceFecha = 0;
		var minCurrent = fechaMax - diasEnMs(dias)
		arrayClicksCurrent = [];
		while(minCurrent <= fechaMax){
			var currentDia = fechaMax - diasEnMs(indiceFecha);
			try{
				if (Date.parse(arrayClicksTemp[indice2][1]) == currentDia) {
					var fechaFormatoBueno = String(arrayClicksTemp[indice2][1].split("-")[2])+"/"+String(arrayClicksTemp[indice2][1].split("-")[1])+"/"+String(arrayClicksTemp[indice2][1].split("-")[0]);
					arrayClicksTemp[indice2][1] = fechaFormatoBueno;
					var temp = [];
					temp.push(arrayClicksTemp[indice2][0]);
					temp.push(arrayClicksTemp[indice2][1]);
					arrayClicksCurrent.push(temp);
					if(indice2 < arrayAbiertosTemp.length-1)
					{
						indice2++;
					}
					indiceFecha++;
				}else{
					var temp = [];
					var fechaTemp = new Date(currentDia);
					var fechaFormatoBueno = String(fechaTemp.getDate())+"/"+String((fechaTemp.getMonth()+1))+"/"+String(fechaTemp.getFullYear());
					temp.push(0);
					temp.push(fechaFormatoBueno);
					arrayClicksCurrent.push(temp);
					indiceFecha++;
				}
				minCurrent = fechaMax - diasEnMs(dias - indiceFecha);
			}
			catch(err){
				
				break;
			}
			
		}
		arrayClicksCurrent.reverse();
		for (var j = 0; j < arrayClicksCurrent.length; j++) {
			v = arrayClicksCurrent[j][0];
			data1.push(v);
		}
		myChart.config.data.datasets["1"].data = data1;
		myChart.update();
		var fechaTemporal = $("#rangoDesde").val().split("/")[2]+"-"+$("#rangoDesde").val().split("/")[1]+"-"+$("#rangoDesde").val().split("/")[0];
		var fechaIntTemporal = new Date(fechaTemporal);
		$("#rangoHasta").datepicker("option", "minDate", new Date(fechaIntTemporal.getFullYear(), fechaIntTemporal.getMonth(), fechaIntTemporal.getDate()));

		$("#rangoDesde").datepicker("option", "maxDate", new Date($("#rangoHasta").val().split("/")[2]+"-"+$("#rangoHasta").val().split("/")[1]+"-"+$("#rangoHasta").val().split("/")[0]));

	}


	/*
	@Nombre: cargarGraficoEntregados()
	@Param: - 
	@Descripcion: funcion que cargara informacion y pintara el grafico.
	@Return: -
	@Fecha: 23/10/2017
	*/	
	function cargarGraficoEntregados(){
		var data = [];
		var colors = [];
		var labels = [];
		var config = {
			type: 'doughnut',
			data: {
				datasets: [{
					data: data,
					backgroundColor: ["#1ac1f0", "#c8c9cb"],
				}],
				labels: ["Notificaciones Abiertas","Notificaciones NO abiertas"]
			},
			options: {
				legend:{
					display: false
				},
				maintainAspectRatio: false,
				responsive: false,
				cutoutPercentage: 80,
				tooltips: {
					callbacks: {
						label: function(tooltipItem, data) {
							var value = data.datasets[0].data[tooltipItem.index];
							var label = data.labels[tooltipItem.index];
							return  [value + '%', label];
						}
					}
				},
			}
		};

		var ctx = document.getElementById('graficoEntregados').getContext('2d');
		var myChart = new Chart(ctx,config);
		
		var parametros = {"idFollowUp": idFollowUp};
		
		$.ajax({
			data:  parametros,
			url: 'carga_grafica_entregados.php',
			type:  'post',
			success: function (response) {  
				cargarGraficoClicks();
				
				if(response[0]==0)
				{
					data.push(0);
					data.push(0);
					abiertos = 0;
					total = 0;
				}
				else
				{
					var total = 0;
					v = (response[1]/response[0]*100).toFixed(2);
					abiertos = response[0];
					data.push(v);
					total = v;
					v =  (((response[0]-response[1])/response[0])*100).toFixed(2);
					data.push(v);
				}

				$("#legendGraficoEntrgados").html(myChart.generateLegend());
				$("#infoPlus1").html("<span style='font-weight:900; font-size:30pt;'>" + total + "%</span><br/>ABIERTOS");
				myChart.update();
			}, dataType: "json"
		});
	}

	/*
	@Nombre: cargarGraficoClicks()
	@Param: - 
	@Descripcion: funcion que cargara informacion y pintara el grafico.
	@Return: -
	@Fecha: 24/10/2017
	*/	
	function cargarGraficoClicks(){
		var data = [];
		var colors = [];
		var labels = [];
		var config = {
			type: 'doughnut',
			data: {
				datasets: [{
					data: data,
					backgroundColor: ["#1ac1f0", "#c8c9cb"],
				}],
				labels: ["Click en link de notificacion","Notificaciones Abiertas"]
			},
			options: {
				legend:{
					display: false
				},
				maintainAspectRatio: false,
				responsive: false,
				cutoutPercentage: 80,
				tooltips: {
					callbacks: {
						label: function(tooltipItem, data) {
							var value = data.datasets[0].data[tooltipItem.index];
							var label = data.labels[tooltipItem.index];
							return  [value + '%', label];
						}
					}
				},
			}
		};

		var ctx = document.getElementById('graficoReactividad').getContext('2d');
		var myChart = new Chart(ctx,config);
		
		var parametros = {"idFollowUp": idFollowUp};
		
		$.ajax({
			data:  parametros,
			url: 'carga_grafica_clicks.php',
			type:  'post',
			success: function (response) {  
				cargarGraficoLinks();
				
				if(response[0]==0)
				{
					data.push(0);
					data.push(0);
					abiertos = 0;
					clicks = 0;
					total = 0;
				}
				else
				{

					var total = 0;
					
					abiertos = response[1];
					
					v = ((response[0]/abiertos)*100).toFixed(2);
					clicks = response[0];
					data.push(v);
					total = v;
					v =  (((abiertos-response[0])/abiertos)*100).toFixed(2);
					data.push(v);
				}

				$("#legendGraficoReactividad").html(myChart.generateLegend());
				$("#infoPlus2").html("<span style='font-weight:900; font-size:30pt;'>" + total + "%</span><br/>ACTIVIDAD");
				myChart.update();
			}, dataType: "json"
		});
	}


	/*
	@Nombre: cargarGraficoLinks()
	@Param: - 
	@Descripcion: funcion que cargara informacion y pintara el grafico.
	@Return: -
	@Fecha: 24/10/2017
	*/	
	function cargarGraficoLinks(){
		var data = [];
		var colors = [];
		var labels = [];
		var totalP = 100;
		var config = {
			type: 'doughnut',
			data: {
				datasets: [{
					data: data,
					backgroundColor: colors,
				}],
				labels: labels
			},
			options: {
				legend:{
					display: false
				},
				maintainAspectRatio: false,
				responsive: false,
				cutoutPercentage: 80,
				tooltips: {
					callbacks: {
						label: function(tooltipItem, data) {
							var value = data.datasets[0].data[tooltipItem.index];
							var label = data.labels[tooltipItem.index];
							var percentage = Math.round(value / totalP * 100);
							return percentage + '%';
						}
					}
				},
			}
		};

		var ctx = document.getElementById('graficoLinks').getContext('2d');
		var myChart = new Chart(ctx,config);
		
		var parametros = {"idFollowUp": idFollowUp};
		
		$.ajax({
			data:  parametros,
			url: 'carga_grafica_links.php',
			type:  'post',
			success: function (response) {  
				cargarGraficoAperturas();
				
				var total = 0;
				for (var i = 0; i < response.length; i++) {
					v = response[i][0];
					c = COLORES[i];
					data.push(v);
					total += parseInt(v);
					colors.push(c);
					labels.push(decodeURIComponent(response[i][1]));
				};

				$("#legendGraficoLinks").html(myChart.generateLegend());
				$("#infoPlus3").html("<span style='font-weight:900; font-size:30pt;'>" + total + "</span><br/>CLICKS");
				totalP = total;
				myChart.update();
			}, dataType: "json"
		});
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
			minDate: 0,
			maxDate: 0,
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
