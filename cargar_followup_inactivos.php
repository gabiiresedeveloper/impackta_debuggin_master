<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="text/javascript" charset="utf-8">

$(document).ready(function() {	
	$(document).click(function (e) {		
		if(document.getElementById('menu_individual_inactivo').style.display == "none")
		{
		}
		else
		{
			if(e.target.id != 'boton_mostrar_menu_individual_inactivo' && e.target.id != 'menu_individual_inactivo' && e.target.id != 'menu_individual_inactivo_opciones' && e.target.id != 'menu_individual_inactivo_editar' && e.target.id != 'menu_individual_inactivo_eliminar' && e.target.id != 'menu_individual_inactivo_estadisticas' && e.target.id != 'menu_individual_inactivo_previsualizar' && e.target.id != 'menu_individual_inactivo_enviar')
			{
				$('#menu_individual_inactivo').fadeOut();
				inactivoOld = 0;
			}
		}
	});
});

/**************************************************************
*							MENU INACTIVOS
***************************************************************/

var inactivoOld = 0

function mostrar_menu_inactivo(inactivo, top, left){	
	if(inactivo!=inactivoOld)
	{
		var html = '';
		html = html +'<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
		html = html +'<div id="menu_individual_inactivo_opciones" style="float:left; width:100%; background:#FFF">';	
		html = html +'<div onclick="window.location.href = \'editar_followup.php?idFollowUp='+inactivo+'\'" id="menu_individual_inactivo_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px;">Editar</div></div>';
		html = html +'<div onclick="borrar_inactivo(\''+ inactivo +'\')" id="menu_individual_inactivo_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px;">Eliminar</div></div>';
		html = html +'<div onclick="window.location.href = \'followup_estadisticas.php?idFollowUp='+inactivo+'\';" id="menu_individual_inactivo_estadisticas"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 11px; width:30px;"><img src="img/estadisticas.png" width="17" height="17" /></div><div style="float:left; margin-top: 11px;">Resultados</div></div>';
		html = html +'<div onclick="cargar_preview('+inactivo+')" id="menu_individual_inactivo_enviar_previsualizar"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/ver.png" width="21" height="21" /></div><div style="float:left; margin-top: 11px;">Previsualizar</div></div>';		
		html = html +'<div onclick="abrir_enviar_followup(\''+ inactivo +'\')" id="menu_individual_inactivo_enviar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 13px; width:30px;"><img src="img/email.png" width="20" height="12" /></div><div style="float:left; margin-top: 11px;">Enviar</div></div>';
		html = html +'<div onclick="duplicar_follow_up(\''+ inactivo +'\')" id="menu_individual_follow_enviar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/nuevo_3.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px;">Duplicar</div></div>';		
		html = html +'</div>';
	
		
		top = top + 15;
		left = left - 165;
		
		
		document.getElementById('menu_individual_inactivo').innerHTML = html;
		document.getElementById('menu_individual_inactivo').style.top = top+"px";
		document.getElementById('menu_individual_inactivo').style.left = left+"px";
		
		$('#menu_individual_inactivo').fadeOut(0);
		$('#menu_individual_inactivo').fadeIn();
		
		inactivoOld = inactivo;
	}
	else
	{
		$('#menu_individual_inactivo').fadeOut();
		inactivoOld = 0;
	}
}




/**************************************************************
*							BORRAR INACTIVO
***************************************************************/

function borrar_inactivo(inactivo){
	$('#menu_individual_inactivo').fadeOut(0);
	
	if (confirm("¿Seguro que desea eliminar el followup seleccionado?"))
    {
		var parametros = {"idFollowUp": inactivo};
		
		$.ajax({
			data:  parametros,
			url:   'borrar_followup.php',
			type:  'post',
			success:  function (response) {		
				cargar_followups_inactivos();				
			}
		});
	}
}



/**************************************************************
*							ACTIVAR INACTIVO
***************************************************************/


function puntuar_followup_activar(idFollow){	
	console.log("inicio puntuacion followup...");
	
	$('#sombra').fadeIn(100);
	
	document.getElementById("ventana_evaluacion_spam").style.marginTop="-100px";
	document.getElementById("ventana_evaluacion_spam").style.height="200px";
	
	document.getElementById("mensaje_spam").style.display='none';
	document.getElementById("mensaje_spam_comprobando").style.display='block';

	
	$('#ventana_evaluacion_spam').fadeIn(300);
	
	var parametros = {"idFollow": idFollow};

	$.ajax({
		data: parametros,
		url: 'followup_puntuar_activar.php',
		type: 'post',
		success: function (response) {
			$("#result").html(response);
		}
	});
}
</script>




<!-- ANALIZANDO SPAM-->
<div class="ventana" id="ventana_evaluacion_spam" style="width:310px; height:200px; margin-left:-155px; margin-top:-100px; padding:15px;">
    <div style="float:left; width:100%"><div class="ventana_titulo">Evaluación antispam</div></div>
	
	<div id="mensaje_spam_comprobando" style="float:left;">
    	<div style="float:left; text-align:center; width:100%; margin-bottom:20px;"><img src="img/loading.gif" width="54" height="55" /></div>
    	<div style="float:left;">¡Gracias!<br/>Estamos revisando que tu Follow Up cumpla con la normativa sobre política anti-spam establecida.<br/>Este proceso puede durar entre 15-20 segundos.<br/>Por favor, espera.</div>
    </div>
    
    <div id="mensaje_spam" style="float:left; display:none"></div>
</div>




<?php
$idCliente = $_SESSION["idCliente"];

$estado_envio_inactivo = $_POST["estado_envio_inactivo"];
$buscar = $_POST["buscar"];
$etiquetas = json_decode($_POST["etiquetas"], true);

$num = 0;


//CUENTO CUENTOS FOLLOWUPS TIENE ACTIVOS
$consulta="SELECT COUNT(*) FROM followup WHERE idCliente='$idCliente' AND activo='0' ";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	$num = $pos[0];
}



if($num>0)
{
	?>
    <script>
	document.getElementById('div_busqueda_inactivos').style.display="block";
	</script>
    <?php
	
	$filtroEtiquetas = false;
		
	for($i=0;$i<count($etiquetas);$i++)
	{
		if($etiquetas[$i][3]==false)
			$filtroEtiquetas = true;
	}
	
	//AC-24/AC-29
	//No estaba en la inci, cambio el nombre del estado por el nombre del cliente. Pone posicionado en PER.                                   
	$consulta="SELECT f.idFollowup, f.nombre, UPPER(e.nombreParaCliente), f.fechaDesde, f.fechaHasta FROM followup f JOIN estados e ON f.idEstado=e.idEstado ";
	
	
	if($filtroEtiquetas == true)
	{
		$consulta = $consulta." JOIN followupetiquetas fe ON fe.idFollowUp=f.idFollowUp ";
		$consulta = $consulta." WHERE f.idCliente='$idCliente' AND f.activo='0' AND fe.idEtiqueta IN (";
		
		$x = false;
		
		for($i=0;$i<count($etiquetas);$i++)
		{
			if($etiquetas[$i][3]==true)
			{
				if($x == true)
				{
					$consulta = $consulta.", '".$etiquetas[$i][0]."'";
				}
				else
				{
					$consulta = $consulta."'".$etiquetas[$i][0]."'";
					$x=true;
				}
			}
		}
		
		$consulta = $consulta.")";
	}
	else
	{
		$consulta = $consulta." WHERE f.idCliente='$idCliente' AND f.activo='0' ";
	}
	
	
	
	if($estado_envio_inactivo!=0)
		$consulta = $consulta." AND f.idEstado='$estado_envio_inactivo'";
		
	
	if(!empty($buscar))
	{
		$consulta = $consulta." AND f.nombre LIKE '%$buscar%' ";
	}
	
	
	$consulta = $consulta." ORDER BY posicion";
	
	$result = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($result))
	{			
		$idFollowup = $pos[0];
		
		?>
		<div style="float:left; width:100%; margin-bottom:30px;">
			<div style="float:left; width:100%; background:#ea7777; color:#FFF">
				<div style="float:left; margin-left:9px; margin-top:13px; font-family:'negrita', 'negritaIE'; width:calc(100% - 25px); overflow:hidden"><?php echo $pos[1];?></div>
				<div style="float:left; cursor:pointer; margin-top:10px; margin-bottom:10px;" onclick="mostrar_menu_inactivo(<?php echo $idFollowup;?>, event.pageY, event.pageX);"><img id="boton_mostrar_menu_individual_inactivo" src="img/menu3.png" width="5" height="20" /></div>
			</div>
			<div style="float:left; width:100%; background:#f0f0f1;">
				<div style="float:left; margin-top:23px; margin-left:10px;">Estado asociado: </div>
				<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:5px; margin-top:23px; width:calc(100% - 170px); overflow:hidden;"><?php echo $pos[2];?></div>
				
				<div class="onoffswitch" style="margin-top:19px;">
					<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="followup_inactivo_<?php echo $idFollowup;?>" onchange="puntuar_followup_activar(<?php echo $idFollowup;?>);">
					<label class="onoffswitch-label" for="followup_inactivo_<?php echo $idFollowup;?>">
						<span class="onoffswitch-inner"></span>
						<span class="onoffswitch-switch"></span>
					</label>
				</div>
				
				<?php
				if($pos[3]=="")
				{
					?>
					<div style="float:left; width:100%; margin-top:20px;">
						<div style="float:left; margin-left:10px;"><img src="img/fecha3.png" width="19" height="19" /></div>
						<div style="float:left; margin-left:15px;">Indefinido</div>
					</div>
					<?php
				}
				else
				{
					$dia = substr($pos[3],8,2);
					$mes = substr($pos[3],5,2);
					$ano = substr($pos[3],0,4);
					
					$desde = $dia."-".$mes."-".$ano;
					
					$dia = substr($pos[4],8,2);
					$mes = substr($pos[4],5,2);
					$ano = substr($pos[4],0,4);
					
					$hasta = $dia."-".$mes."-".$ano;
					?>
					<div style="float:left; width:100%; margin-top:20px;">
						<div style="float:left; margin-left:10px;"><img src="img/fecha3.png" width="19" height="19" /></div>
						<div style="float:left; margin-left:15px;"><?php echo $desde;?></div>
						<div style="float:left; margin-left:15px;"><img src="img/flecha.png" width="20" height="16" /></div>
						<div style="float:left; margin-left:15px;"><?php echo $hasta;?></div>
					</div>
					<?php
				}
				?>
				
				<div style="float:left; width:100%; margin-top:20px;">
					<div style="float:left; margin-left:10px;"><img src="img/mundo.png" width="20" height="20" /></div>
					<div style="float:left; text-decoration:underline; margin-left:15px; cursor:pointer;" onclick="previsualizar_mapa(<?php echo $idFollowup;?>);">Ver mapa</div>
				</div>
				
				
				<div style="float:left; width:100%; margin-bottom:10px; margin-top:20px;">
				<?php
				$consulta2="SELECT ce.nombre, ce.color FROM followupetiquetas fe JOIN clientesetiquetas ce ON fe.idEtiqueta=ce.idEtiqueta WHERE fe.idFollowUp='$idFollowup'";
				$result2 = mysqli_query($link,$consulta2);
				while ($pos2 = mysqli_fetch_array($result2))
				{
					?>
					<div class="etiqueta" style="cursor:default; background:#<?php echo $pos2[1];?>; margin-right:0px; margin-left:10px;">
						<div style="float:left; margin-top:3px; white-space: nowrap;"><?php echo $pos2[0];?></div>
					</div>
					<?php
				}
				?>
				</div>
			</div>
		</div>
		<?php
	}
}
else
{
	?>
    <script>
	document.getElementById('div_busqueda_inactivos').style.display="none";
	</script>
    
    <div style="width:100%; float:left; text-align:center; margin-top:100px;"><img src="img/followup_inactivos.png" width="249" height="144" /></div>
    <div style="float:left; width:100%; text-align:center; font-family:'negrita', 'negritaIE'; font-size:18px; margin-top:70px;">No tienes follow-ups inactivos</div>
    <div style="float:left; width:100%; text-align:center; margin-top:12px;">Aquí se almacenan los Follow-ups que no<br />necesitas en este momento.</div>
    <?php
}
?>


<div id="menu_individual_inactivo" style="float:left; position:absolute; z-index:1; width:180px; color:#FFF; display:none;"></div>
