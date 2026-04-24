<?php
//ini_set('max_execution_time', 10000); //3000 seconds = 5 minutes

include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
	exit();
}


$idFollowUp = $_POST["idFollowUp"];

$total = 0;


$consulta="SELECT COUNT(*), 'Enviado' FROM seguimientonotificaciones WHERE idFollowup='$idFollowUp' AND evento='Enviado'
UNION
SELECT COUNT(*), 'Entregado' FROM seguimientonotificaciones WHERE idFollowup='$idFollowUp' AND evento='Entregado'
UNION
SELECT COUNT(*), 'Abierto' FROM seguimientonotificaciones WHERE idFollowup='$idFollowUp' AND evento='Abierto'
UNION
SELECT COUNT(*), 'Con Error' FROM seguimientonotificaciones WHERE idFollowup='$idFollowUp' AND evento='Con Error'";
	 
$totalEnviados = 0;
$totalEntregados = 0;
$totalAbiertos = 0;
$totalError = 0;
  
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{			
	if($pos[1]=="Enviado")
		$totalEnviados = $pos[0];
	elseif($pos[1]=="Entregado")
		$totalEntregados = $pos[0];
	elseif($pos[1]=="Abierto")
		$totalAbiertos = $pos[0];
	elseif($pos[1]=="Con Error")
		$totalError = $pos[0];
}

$porcentajeEntregados = 0;
$porcentajeAbiertos = 0;
$porcentajeError = 0;

if($totalEnviados != 0)
{
	$porcentajeEntregados = $totalEntregados * 100 / $totalEnviados;
	$porcentajeError = $totalError * 100 / $totalEnviados;
}
	
if($totalEntregados != 0)
	$porcentajeAbiertos = $totalAbiertos * 100 / $totalEntregados;
	

?>
<script>

var idFollowUp = "<?php echo $idFollowUp;?>"

function cargar_detalle_destinatarios(){
	$('#sombra').fadeIn(100);
	
	document.getElementById('estadisticas_detalle_titulo').innerHTML = "Destinatarios"
	
	var parametros = {"idFollowUp": idFollowUp};
		
	
	$.ajax({
		data:  parametros,
		url:   'cargar_estadisticas_followup_destinatarios.php',
		type:  'post',
		success:  function (response) {
			$("#mostrar_estadisticas_detalle").html(response);
			
			$('#ventana_estadisticas_detalle').fadeIn(300);
		}
	});
}



function cargar_detalle_entregados(){
	$('#sombra').fadeIn(100);
	
	document.getElementById('estadisticas_detalle_titulo').innerHTML = "Entregados"
	
	var parametros = {"idFollowUp": idFollowUp};
		
	
	$.ajax({
		data:  parametros,
		url:   'cargar_estadisticas_followup_entregados.php',
		type:  'post',
		success:  function (response) {
			$("#mostrar_estadisticas_detalle").html(response);
			
			$('#ventana_estadisticas_detalle').fadeIn(300);
		}
	});
}



function cargar_detalle_abiertos(){
	$('#sombra').fadeIn(100);
	
	document.getElementById('estadisticas_detalle_titulo').innerHTML = "Abiertos"
	
	var parametros = {"idFollowUp": idFollowUp};
		
	
	$.ajax({
		data:  parametros,
		url:   'cargar_estadisticas_followup_abiertos.php',
		type:  'post',
		success:  function (response) {
			$("#mostrar_estadisticas_detalle").html(response);
			
			$('#ventana_estadisticas_detalle').fadeIn(300);
		}
	});
}



function cargar_detalle_rebotes(){
	$('#sombra').fadeIn(100);
	
	document.getElementById('estadisticas_detalle_titulo').innerHTML = "Rebotes"
	
	var parametros = {"idFollowUp": idFollowUp};
		
	
	$.ajax({
		data:  parametros,
		url:   'cargar_estadisticas_followup_rebotes.php',
		type:  'post',
		success:  function (response) {
			$("#mostrar_estadisticas_detalle").html(response);
			
			$('#ventana_estadisticas_detalle').fadeIn(300);
		}
	});
}
</script>
<!-- ESTADISTICAS DETALLADAS -->
<div class="ventana" id="ventana_estadisticas_detalle" style="width:800px; height:620px; margin-left:-400px; margin-top:-310px; padding:15px;">
	<div style="float:left; width:100%"><div id="estadisticas_detalle_titulo" class="ventana_titulo">Destinatarios</div><div class="ventana_close" onclick="$('#ventana_estadisticas_detalle').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
    
    <div id="mostrar_estadisticas_detalle" style="float:left; width:100%; height:585px; overflow:hidden;"></div>	
</div>


<div style="float:left; width:calc(25% - 15px); height:150px; background:#1AC1F0; color:#FFF; cursor:pointer;" onclick="cargar_detalle_destinatarios();">
    <div style="float:left; font-family:'negrita', 'negritaIE'; font-size:40px; width:100%; text-align:center; margin-top: 25px;"><?php echo $totalEnviados;?></div>
    <div style="float:left; width:100%; text-align:center; margin-top:5px; font-size:18px;">DESTINATARIOS</div>
</div>

<div style="float:left; width:calc(25% - 15px); height:150px; background:#b4d143; color:#FFF; margin-left:20px; cursor:pointer" onclick="cargar_detalle_entregados();">
    <div style="float:left; font-family:'negrita', 'negritaIE'; font-size:40px; width:100%; text-align:center; margin-top: 25px;"><?php echo $totalEntregados;?></div>
    <div style="float:left; width:100%; text-align:center; margin-top:5px; font-size:18px;">ENTREGADOS</div>
    <div style="float:left; width:100%; text-align:center; margin-top:10px;"><?php echo round($porcentajeEntregados, 2);?> %</div>
</div>

<div style="float:left; width:calc(25% - 15px); height:150px; background:#ffd32e; color:#FFF; margin-left:20px; cursor:pointer;" onclick="cargar_detalle_abiertos();">
    <div style="float:left; font-family:'negrita', 'negritaIE'; font-size:40px; width:100%; text-align:center; margin-top: 25px;"><?php echo $totalAbiertos;?></div>
    <div style="float:left; width:100%; text-align:center; margin-top:5px; font-size:18px;">ABIERTOS</div>
    <div style="float:left; width:100%; text-align:center; margin-top:10px;"><?php echo round($porcentajeAbiertos, 2);?> %</div>
</div>

<div style="float:left; width:calc(25% - 15px); height:150px; background:#ea7777; color:#FFF; margin-left:20px; cursor:pointer;" onclick="cargar_detalle_rebotes();">
    <div style="float:left; font-family:'negrita', 'negritaIE'; font-size:40px; width:100%; text-align:center; margin-top: 25px;"><?php echo $totalError;?></div>
    <div style="float:left; width:100%; text-align:center; margin-top:5px; font-size:18px;">REBOTES</div>
    <div style="float:left; width:100%; text-align:center; margin-top:10px;"><?php echo round($porcentajeError, 2);?> %</div>
</div>