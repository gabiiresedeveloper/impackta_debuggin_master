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
		if(document.getElementById('menu_individual_followsms').style.display == "none")
		{
		}
		else
		{
			if(e.target.id != 'boton_mostrar_menu_individual_followsms' && e.target.id != 'menu_individual_followsms' && e.target.id != 'menu_individual_followsms_opciones' && e.target.id != 'menu_individual_followsms_editar' && e.target.id != 'menu_individual_followsms_eliminar' && e.target.id != 'menu_individual_followsms_enviar')
			{
				$('#menu_individual_followsms').fadeOut();
				followSmsOld = 0;
			}
		}
	});
});

/**************************************************************
*							MENU followS
***************************************************************/

var followSmsOld = 0

function mostrar_menu_followsms(follow, top, left){	
	if(follow!=followSmsOld)
	{
		var html = '';
		html = html +'<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
		html = html +'<div id="menu_individual_followsms_opciones" style="float:left; width:100%; background:#FFF">';	
		html = html +'<div onclick="window.location.href = \'editar_followupsms.php?idFollowUp='+follow+'\'" id="menu_individual_followsms_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px;">Editar</div></div>';
		html = html +'<div onclick="borrar_followsms(\''+ follow +'\')" id="menu_individual_followsms_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px;">Eliminar</div></div>';
                html = html +'<div onclick="cargar_previewsms('+follow+')" id="menu_individual_inactivo_sms_enviar_previsualizar"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/ver.png" width="21" height="21" /></div><div style="float:left; margin-top: 11px;">Previsualizar</div></div>';		
		//html = html +'<div onclick="abrir_enviar_followup(\''+ follow +'\')" id="menu_individual_followsms_enviar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 13px; width:30px;"><img src="img/email.png" width="20" height="12" /></div><div style="float:left; margin-top: 11px;">Enviar</div></div>';
		html = html +'<div onclick="duplicar_followsms_up(\''+ follow +'\')" id="menu_individual_followsms_enviar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/nuevo_3.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px;">Duplicar</div></div>';
		html = html +'</div>';
	
		
		top = top + 15;
		left = left - 165;
		
		
		document.getElementById('menu_individual_followsms').innerHTML = html;
		document.getElementById('menu_individual_followsms').style.top = top+"px";
		document.getElementById('menu_individual_followsms').style.left = left+"px";
		
		$('#menu_individual_followsms').fadeOut(0);
		$('#menu_individual_followsms').fadeIn();
		
		followSmsOld = follow;
	}
	else
	{
		$('#menu_individual_followsms').fadeOut();
		followSmsOld = 0;
	}
}




/**************************************************************
*							BORRAR FOLLOW
***************************************************************/

function borrar_followsms(follow){
	$('#menu_individual_followsms').fadeOut(0);
	
	if (confirm("¿Seguro que desea eliminar el followup seleccionado?"))
    {
		var parametros = {"idFollowUp": follow};
		
		$.ajax({
			data:  parametros,
			url:   'borrar_followupsms.php',
			type:  'post',
			success:  function (response) {		
				cargar_followupsms();				
			}
		});
	}
}



/**************************************************************
*							ACTIVAR FOLLOW
***************************************************************/

function desactivar_followsms(follow){
	$('#menu_individual_followsms').fadeOut(0);
	
	if (confirm("¿Seguro que desea desactivar el followup seleccionado?"))
    {
		var parametros = {"idFollowUp": follow};
		
		$.ajax({
			data:  parametros,
			url:   'desactivar_followupsms.php',
			type:  'post',
			success:  function (response) {		
				cargar_followupsms_inactivos();	
				cargar_followupsms();				
			}
		});
	}
	else
	{
		document.getElementById('followup_followsms_' + follow).checked = true;
	}
}




function cargar_previewsms(follow){	
	$('#sombra').fadeIn(100);
	
	var parametros = {"idFollowUp": follow};
	
	$.ajax({
		data:  parametros,
		url:   'cargar_followsms.php',
		type:  'post',
		success:  function (response) {		
			$("#mostrar_preview_followupsms").html(response);
			
			$('#ventana_previewsms').delay(100);
			$('#ventana_previewsms').fadeIn(300);
			
		}
	});
}


function mover_followupsms(follow, direccion, posicion){
	var parametros = {"idFollowUp": follow, "direccion": direccion, "posicion": posicion};
	
	$.ajax({
		data:  parametros,
		url:   'followupsms_mover.php',
		type:  'post',
		success:  function (response) {		
			cargar_followupsms();	
		}
	});
}
</script>


<!-- PREVIEW -->
<div class="ventana" id="ventana_previewsms" style="width:322px; height:683px; margin-left:-160px; margin-top:-340px; padding:15px;">
	<div style="float:left; width:100%"><div class="ventana_titulo">Preview</div><div class="ventana_close" onclick="$('#ventana_previewsms').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
        
    <div id="mostrar_preview_followupsms" style="float:left; background:#FFF;"></div>
</div>


<?php
$idCliente = $_SESSION["idCliente"];

$estado_envio_follow = $_POST["estado_envio_follow"];
$buscar = $_POST["buscar"];
$estado_follow = json_decode($_POST["estado_follow"], true);
$etiquetas = json_decode($_POST["etiquetas"], true);

$num = 0;


//CUENTO CUENTOS FOLLOWUPS TIENE ACTIVOS
$consulta="SELECT COUNT(*) FROM followupsms WHERE idCliente='$idCliente' AND activo='1' ";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	$num = $pos[0];
}




if($num>0)
{
	?>
	<script>
	document.getElementById('div_busqueda_followupsms').style.display="block";
	</script>
	<?php
	
	
	
	$filtroEtiquetas = false;
		
	for($i=0;$i<count($etiquetas);$i++)
	{
		if($etiquetas[$i][3]==false)
			$filtroEtiquetas = true;
	}
	
	$numero = 1;
	//AC-24/AC-29
	//No estaba en la inci, cambio el nombre del estado por el nombre del cliente. Pone posicionado en PER. 
	$consulta="SELECT f.idFollowup, f.nombre, UPPER(e.nombreParaCliente), f.fechaDesde, f.fechaHasta, f.texto, f.posicion FROM followupsms f JOIN estados e ON f.idEstado=e.idEstado ";	
	
	
	if($filtroEtiquetas == true)
	{
		$consulta = $consulta." JOIN followupsmsetiquetas fe ON fe.idFollowUp=f.idFollowUp ";
		$consulta = $consulta." WHERE f.idCliente='$idCliente' AND f.activo='1' AND fe.idEtiqueta IN (";
		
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
		$consulta = $consulta." WHERE f.idCliente='$idCliente' AND f.activo='1' ";
	}
	
	
	if(!empty($buscar))
	{
		$consulta = $consulta." AND f.nombre LIKE '%$buscar%' ";
	}
	
	
	if($estado_envio_follow!=0)
		$consulta = $consulta." AND f.idEstado='$estado_envio_follow'";
	
	
	$consulta = $consulta." ORDER BY posicion";

	
	$result = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($result))
	{			
		$idFollowup = $pos[0];
		
		$color = "b4d143";
		$estado="Activa";
                
                $texto = $pos[5];
                $texto = str_replace("%linkSeguimiento%", '<span onclick="window.open(\'http://impackta.com/sms/?id=1234567890\')" style="text-decoration:underline; color:#0D7491; cursor:pointer; ">http://impackta.com/sms/?id=1234567890</span>', $texto);
                $texto = str_replace("%linkDevolucion%", '<span onclick="window.open(\'http://impackta.com/dev/?id=123456789012345\')" style="text-decoration:underline; color:#0D7491; cursor:pointer; ">http://impackta.com/dev/?id=123456789012345</span>', $texto);
                
                
                $texto = $texto.' BAJA: <span onclick="window.open(\'http://impackta.com/unsuscribe\')" style="text-decoration:underline; color:#0D7491; cursor:pointer; ">http://impackta.com/unsuscribe</span>';
                
			
		if($pos[3]!="")
		{
			$diaDesde = substr($pos[3],8,2);
			$mesDesde = substr($pos[3],5,2);
			$anoDesde = substr($pos[3],0,4);
			
			
			$diaHasta = substr($pos[4],8,2);
			$mesHasta = substr($pos[4],5,2);
			$anoHasta = substr($pos[4],0,4);
			
			
			$diaActual = date("d");
			$mesActual = date("m");
			$anoActual = date("Y");
			
			
			if(($anoActual>$anoHasta) || ($anoActual==$anoHasta && $mesActual>$mesHasta) || ($anoActual==$anoHasta && $mesActual==$mesHasta && $diaActual>$diaHasta))
			{
				$color = "784a9a";
				$estado="Finalizado";
			}
			else if(($anoActual<$anoDesde) || ($anoActual==$anoDesde && $mesActual<$mesDesde) || ($anoActual==$anoDesde && $mesActual==$mesDesde && $diaActual<$diaDesde))
			{
				$color = "ffd32e";
				$estado="Programada";
			}
		}

		
		if(($estado=="Activa" && $estado_follow[0]=='true') || ($estado=="Programada" && $estado_follow[1]=='true') || ($estado=="Finalizado" && $estado_follow[2]=='true'))
		{
			?>
			<div style="float:left; width:100%; margin-bottom:30px;">            	            
		  		<div style="float:left; width:100%; background:#<?php echo $color;?>; color:#FFF">
                	<div style="float:left; width:50px; margin-left:10px; margin-top: 10px;">
						<?php
                        if($numero<$num)
                        {
                            ?><img onclick="mover_followupsms('<?php echo $pos[0];?>', 'bajar', '<?php echo $pos[6];?>');" style="cursor:pointer;" src="img/flecha_abajo3.png" width="16" height="20" /><?php
                        }
                        else
                        {
                            ?><img src="img/flecha_abajo.png" width="16" height="20" /><?php
                        }
                        ?>
                        
                        <?php
                        if($numero>1)
                        {
                            ?><img onclick="mover_followupsms('<?php echo $pos[0];?>', 'subir', '<?php echo $pos[6];?>');" style="cursor:pointer;" src="img/flecha_arriba3.png" width="16" height="20" /><?php
                        }
                        else
                        {
                            ?><img src="img/flecha_arriba.png" width="16" height="20" /><?php
                        }
                        ?>
                    </div>
                
					<div style="float:left; width:calc(100% - 75px); overflow:hidden">
						<div style="float:left; margin-left:9px; margin-top:13px; font-family:'negrita', 'negritaIE';"><?php echo $pos[1];?></div>
						<div style="float:left; border: 1px solid #FFF; color:#FFF; padding:7px 10px; text-align:center; width:75px; margin-top:5px; margin-left:40px; font-size:12px;"><?php echo $estado;?></div>
					</div>
					<div style="float:left; cursor:pointer; margin-top:10px; margin-bottom:10px;" onclick="mostrar_menu_followsms(<?php echo $idFollowup;?>, event.pageY, event.pageX);"><img id="boton_mostrar_menu_individual_followsms" src="img/menu3.png" width="5" height="20" /></div>
				</div>
				<div style="float:left; width:100%; background:#f0f0f1;">
					<div style="float:left; width:20px">&nbsp;</div>
					
					<div id="div_preview_follow_<?php echo $idFollowup;?>" style="float: left; background: rgba(26, 193, 239, 0.6); position: absolute; margin-left: 20px; margin-top: 24px; width: 190px; height: 136px; display:none; cursor:pointer;" onmouseover="document.getElementById('div_preview_follow_<?php echo $idFollowup;?>').style.display='block'" onmouseout="document.getElementById('div_preview_follow_<?php echo $idFollowup;?>').style.display='none'" onclick="cargar_preview(<?php echo $idFollowup;?>);">
						<div style="float:left; width:100%; text-align:center; margin-top: 35px;"><img src="img/preview.png" width="80" height="58" /></div>
					</div>
					
										
					
					<div style="float:left; width:calc(100% - 250px);  margin-top:23px;">
						<div style="float:left;">Estado asociado: </div>
						<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:5px; width:calc(100% - 170px); overflow:hidden;"><?php echo $pos[2];?></div>                                
						
                                                
                                                
                                                <div style="float:left; width:100%; margin-top:20px;">
							<div style="float:left;"><img src="img/mensaje_sms.png" width="20" height="20" /></div>
							<div style="float:left; margin-left:15px;"><?php echo $texto;?></div>
						</div>
                                                
                                                
						<?php
						if($pos[3]=="")
						{
							?>
							<div style="float:left; width:100%; margin-top:20px;">
								<div style="float:left;"><img src="img/fecha3.png" width="19" height="19" /></div>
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
								<div style="float:left;"><img src="img/fecha3.png" width="19" height="19" /></div>
								<div style="float:left; margin-left:15px;"><?php echo $desde;?></div>
								<div style="float:left; margin-left:15px;"><img src="img/flecha.png" width="20" height="16" /></div>
								<div style="float:left; margin-left:15px;"><?php echo $hasta;?></div>
							</div>
							<?php
						}
						?>
						
						<div style="float:left; width:100%; margin-top:20px;">
							<div style="float:left;"><img src="img/mundo.png" width="20" height="20" /></div>
							<div style="float:left; text-decoration:underline; margin-left:15px; cursor:pointer;" onclick="previsualizar_mapa_sms(<?php echo $idFollowup;?>);">Ver mapa</div>
						</div>	
						
						
						<div style="float:left; width:100%; margin-bottom:10px; margin-top:20px;">
						<?php
						$consulta2="SELECT ce.nombre, ce.color FROM followupsmsetiquetas fe JOIN clientesetiquetas ce ON fe.idEtiqueta=ce.idEtiqueta WHERE fe.idFollowUp='$idFollowup'";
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
					
					
					<div style="float:right; width:210px; margin-right: 20px">
						<div style="float:left; width:100%; margin-bottom:25px;">
							<div class="onoffswitch" style="margin-top:19px; float:right;">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="followup_followsms_<?php echo $idFollowup;?>" checked="checked" onchange="desactivar_followsms(<?php echo $idFollowup;?>);">
								<label class="onoffswitch-label" for="followup_followsms_<?php echo $idFollowup;?>">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>
						</div>
						
						<div style="float:right; width:90px; height:90px; margin-left:10px; border: 2px solid #1ac1f0; color:#1ac1f0; cursor:pointer; margin-bottom: 20px;" onclick="window.location.href = 'followupsms_estadisticas.php?idFollowUp=<?php echo $idFollowup;?>'">
							<div style="float:left; width:100%; text-align:center; margin-top:25px;"><img src="img/estadisticas2.png" width="17" height="17" /></div>
							<div style="float:left; width:100%; text-align:center; text-decoration:underline; margin-top:8px;">Ver más</div>
						</div>
						<div style="float:right; width:90px; height:90px; border: 2px solid #1ac1f0; color:#1ac1f0; margin-bottom: 20px;">
							<?php
							$consulta2="SELECT COUNT(*) FROM followupsms_registro WHERE idFollowUp='$idFollowup'";
							$result2 = mysqli_query($link,$consulta2);
							if ($pos2 = mysqli_fetch_array($result2))
							{
								?>
								<div style="float:left; width:100%; text-align:center; margin-top:25px; font-family:'negrita', 'negritaIE'; font-size:21px;"><?php echo $pos2[0];?></div>
								<div style="float:left; width:100%; text-align:center; margin-top:1px;">Enviados</div>
								<?php
							}
							?>
					  </div>
					</div>
					
				</div>
			</div>
			<?php			
		}
		
		$numero = $numero + 1;
		
	}
}
else
{
	?>
    <script>
	document.getElementById('div_busqueda_followupsms').style.display="none";
	</script>
    <div style="width:100%; float:left; text-align:center; margin-top:45px;"><img src="img/followup.png" width="676" height="194" /></div>
    <div style="float:left; width:100%; text-align:center; font-family:'negrita', 'negritaIE'; font-size:18px; margin-top:70px;">Aún no tienes ningún follow-up</div>
    <div style="float:left; width:100%; text-align:center; margin-top:12px;">Follow-up es una herramienta de personalización de notificaciones con la<br />que podrás mejorar la experiencia de usuario de tus clientes.<br />¡Crea tu primer Follow-up, es gratis!</div>
	<button id="boton_nuevo_contacto_guardar" class="boton" style="float:left; margin-top: 30px; margin-left:calc(50% - 75px);" onclick="window.location.href = 'nuevo_followupsms.php'">Let's go!</button>
    <?php
}

?>


<div id="menu_individual_followsms" style="float:left; position:absolute; z-index:1; width:180px; color:#FFF; display:none;"></div>
