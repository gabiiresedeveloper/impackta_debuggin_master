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
		if(document.getElementById('menu_individual_follow').style.display == "none")
		{
		}
		else
		{
			if(e.target.id != 'boton_mostrar_menu_individual_follow' && e.target.id != 'menu_individual_follow' && e.target.id != 'menu_individual_follow_opciones' && e.target.id != 'menu_individual_follow_editar' && e.target.id != 'menu_individual_follow_eliminar' && e.target.id != 'menu_individual_follow_enviar')
			{
				$('#menu_individual_follow').fadeOut();
				followOld = 0;
			}
		}
	});
});

/**************************************************************
*							MENU followS
***************************************************************/

var followOld = 0

function mostrar_menu_follow(follow, top, left){	
	if(follow!=followOld)
	{
		var html = '';
		html = html +'<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
		html = html +'<div id="menu_individual_follow_opciones" style="float:left; width:100%; background:#FFF">';	
		html = html +'<div onclick="window.location.href = \'editar_followup.php?idFollowUp='+follow+'\'" id="menu_individual_follow_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px;">Editar</div></div>';
		html = html +'<div onclick="borrar_follow(\''+ follow +'\')" id="menu_individual_follow_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px;">Eliminar</div></div>';
		html = html +'<div onclick="abrir_enviar_followup(\''+ follow +'\')" id="menu_individual_follow_enviar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 13px; width:30px;"><img src="img/email.png" width="20" height="12" /></div><div style="float:left; margin-top: 11px;">Enviar</div></div>';
		html = html +'<div onclick="duplicar_follow_up(\''+ follow +'\')" id="menu_individual_follow_enviar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/nuevo_3.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px;">Duplicar</div></div>';
		html = html +'</div>';
	
		
		top = top + 15;
		left = left - 165;
		
		
		document.getElementById('menu_individual_follow').innerHTML = html;
		document.getElementById('menu_individual_follow').style.top = top+"px";
		document.getElementById('menu_individual_follow').style.left = left+"px";
		
		$('#menu_individual_follow').fadeOut(0);
		$('#menu_individual_follow').fadeIn();
		
		followOld = follow;
	}
	else
	{
		$('#menu_individual_follow').fadeOut();
		followOld = 0;
	}
}




/**************************************************************
*							BORRAR FOLLOW
***************************************************************/

function borrar_follow(follow){
	$('#menu_individual_follow').fadeOut(0);
	
	if (confirm("¿Seguro que desea eliminar el followup seleccionado?"))
    {
		var parametros = {"idFollowUp": follow};
		
		$.ajax({
			data:  parametros,
			url:   'borrar_followup.php',
			type:  'post',
			success:  function (response) {		
				cargar_followups();				
			}
		});
	}
}



/**************************************************************
*							ACTIVAR FOLLOW
***************************************************************/

function desactivar_follow(follow){
	$('#menu_individual_follow').fadeOut(0);
	
	if (confirm("¿Seguro que desea desactivar el followup seleccionado?"))
    {
		var parametros = {"idFollowUp": follow};
		
		$.ajax({
			data:  parametros,
			url:   'desactivar_followup.php',
			type:  'post',
			success:  function (response) {		
				cargar_followups_inactivos();	
				cargar_followups();				
			}
		});
	}
	else
	{
		document.getElementById('followup_follow_' + follow).checked = true;
	}
}




function cargar_preview(follow){	
	$('#sombra').fadeIn(100);
	
	var parametros = {"idFollowUp": follow};
	
	$.ajax({
		data:  parametros,
		url:   'cargar_followup.php',
		type:  'post',
		success:  function (response) {		
			$("#mostrar_preview_followup").html(response);
			
			$('#ventana_preview').delay(100);
			$('#ventana_preview').fadeIn(300);
			
		}
	});
}


function mover_followup(follow, direccion, posicion){
	var parametros = {"idFollowUp": follow, "direccion": direccion, "posicion": posicion};
	
	$.ajax({
		data:  parametros,
		url:   'followup_mover.php',
		type:  'post',
		success:  function (response) {		
			cargar_followups();	
		}
	});
}
</script>


<!-- PREVIEW -->
<div class="ventana" id="ventana_preview" style="width:750px; height:600px; margin-left:-375px; margin-top:-300px; padding:15px;">
	<div style="float:left; width:100%"><div class="ventana_titulo">Preview</div><div class="ventana_close" onclick="$('#ventana_preview').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
        
    <div id="mostrar_preview_followup" style="float:left; width:100%; height:560px; overflow:auto; background:#FFF;"></div>
</div>


<?php
$idCliente = $_SESSION["idCliente"];

$estado_envio_follow = $_POST["estado_envio_follow"];
$buscar = $_POST["buscar"];
$estado_follow = json_decode($_POST["estado_follow"], true);
$etiquetas = json_decode($_POST["etiquetas"], true);

$num = 0;


//CUENTO CUENTOS FOLLOWUPS TIENE ACTIVOS
$consulta="SELECT COUNT(*) FROM followup WHERE idCliente='$idCliente' AND activo='1' ";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	$num = $pos[0];
}




if($num>0)
{
	?>
	<script>
	document.getElementById('div_busqueda_followup').style.display="block";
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
	$consulta="SELECT f.idFollowup, f.nombre, UPPER(e.nombreParaCliente), f.fechaDesde, f.fechaHasta, f.verLogo, f.verFondo, f.verTitular, f.verApertura, f.verBoton, f.verBanner, f.verRedes, f.cabecera, f.colorCabecera, f.logo, f.titular, f.apertura, f.texto, f.textoBoton, f.estiloBoton, f.colorBoton, f.colorTextoBoton, f.altoBoton, f.anchoBoton, f.alineacionBoton, f.banner, f.colorRedes, f.colorIconoRedes, f.colorFooter, f.colorTextoFooter, f.textoFooter, f.telefonoFooter, f.telefono2Footer, f.webFooter, f.posicion FROM followup f JOIN estados e ON f.idEstado=e.idEstado ";
	//						0			1			2			               3			4			5			6			7				8			9			10				11			12			13			14		15			16			17			18				19			20					21			22				23				24			25			26				27					28				29				30				31					32				33			34
	
	
	if($filtroEtiquetas == true)
	{
		$consulta = $consulta." JOIN followupetiquetas fe ON fe.idFollowUp=f.idFollowUp ";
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
                            ?><img onclick="mover_followup('<?php echo $pos[0];?>', 'bajar', '<?php echo $pos[34];?>');" style="cursor:pointer;" src="img/flecha_abajo3.png" width="16" height="20" /><?php
                        }
                        else
                        {
                            ?><img src="img/flecha_abajo.png" width="16" height="20" /><?php
                        }
                        ?>
                        
                        <?php
                        if($numero>1)
                        {
                            ?><img onclick="mover_followup('<?php echo $pos[0];?>', 'subir', '<?php echo $pos[34];?>');" style="cursor:pointer;" src="img/flecha_arriba3.png" width="16" height="20" /><?php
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
					<div style="float:left; cursor:pointer; margin-top:10px; margin-bottom:10px;" onclick="mostrar_menu_follow(<?php echo $idFollowup;?>, event.pageY, event.pageX);"><img id="boton_mostrar_menu_individual_follow" src="img/menu3.png" width="5" height="20" /></div>
				</div>
				<div style="float:left; width:100%; background:#f0f0f1;">
					<div style="float:left; width:20px">&nbsp;</div>
					
					<div id="div_preview_follow_<?php echo $idFollowup;?>" style="float: left; background: rgba(26, 193, 239, 0.6); position: absolute; margin-left: 20px; margin-top: 24px; width: 190px; height: 136px; display:none; cursor:pointer;" onmouseover="document.getElementById('div_preview_follow_<?php echo $idFollowup;?>').style.display='block'" onmouseout="document.getElementById('div_preview_follow_<?php echo $idFollowup;?>').style.display='none'" onclick="cargar_preview(<?php echo $idFollowup;?>);">
						<div style="float:left; width:100%; text-align:center; margin-top: 35px;"><img src="img/preview.png" width="80" height="58" /></div>
					</div>
					
					<div style="float:left; width:680px; height:485px; margin-top:85px; zoom:0.28; overflow:hidden; background:#FFF;" onmouseover="document.getElementById('div_preview_follow_<?php echo $idFollowup;?>').style.display='block'">
						<?php
						//CABECERA
						if($pos[6]==1)
						{
							//NO TIENE IMAGEN DE CABECERA
							if(empty($pos[12]))
							{
								?>
								<div style="float:left; width:100%; margin-bottom:20px; background:#<?php echo $pos[13];?>; height:180px;">
								<?php
								
								//TIENE LOGO EN LA CABECERA
								if($pos[5]==1 && !empty($pos[14]))
								{
									$imagen = getimagesize("https://impackta.com/myImpackta/img/logoEmail/".$pos[14]);
									$altura = $imagen[1];
									$anchura = $imagen[0];
									
									$proporcion = $anchura - $altura;
									$proporcionMaxima = 280 - 100;
									
									if ($altura > 100 || $anchura > 280)
									{
										if ($proporcion < $proporcionMaxima)
										{
											$anchura = $anchura * 100 / $altura;
											$altura = 100;
										}
										else
										{
											$altura = $altura * 280 / $anchura;
											$anchura = 280;
										}
										
									}
									
									$margenLogoTop = 90 - ($altura/2);
									$margenLogoTop=" margin-top:".$margenLogoTop."px;";
						
									?><div style="float:left; width:100%; text-align:center; height:100px; <?php echo $margenLogoTop;?>"><img src="https://impackta.com/myImpackta/img/logoEmail/<?php echo $pos[14]?>?ver=<?php echo rand()?>"  width="<?php echo $anchura;?>" height="<?php echo $altura;?>"/></div><?php
								}
								else
								{
									?>&nbsp;<?php
								}
								
								?>  
								</div>
								<?php
							}
							else
							{
								//TIENE UNA IMAGEN DE CABECERA
								$imagenCabecera = getimagesize("https://impackta.com/myImpackta/img/cabeceraEmail/".$pos[12]);
								$alturaCabecera = $imagenCabecera[1];
								$anchuraCabecera = $imagenCabecera[0];						
								
								$alturaDivCabecera = ($alturaCabecera * 733) / $anchuraCabecera;
								?>
								<div style="float:left; width:100%; height:<?php echo $alturaDivCabecera;?>px; margin-bottom:20px; background-image:url(https://impackta.com/myImpackta/img/cabeceraEmail/<?php echo $pos[12]?>?ver=<?php echo rand()?>); background-repeat: no-repeat; background-size: 100% auto;">
								<?php
								
								//TIENE LOGO EN LA CABECERA
								if($pos[5]==1 && !empty($pos[14]))
								{
									$imagen = getimagesize("https://impackta.com/myImpackta/img/logoEmail/".$pos[14]);
									$altura = $imagen[1];
									$anchura = $imagen[0];
									
									$proporcion = $anchura - $altura;
									$proporcionMaxima = 280 - 100;
									
									if ($altura > 100 || $anchura > 280)
									{
										if ($proporcion < $proporcionMaxima)
										{
											$anchura = $anchura * 100 / $altura;
											$altura = 100;
										}
										else
										{
											$altura = $altura * 280 / $anchura;
											$anchura = 280;
										}
										
									}
									
									$margenLogoTop = ($alturaDivCabecera/2) - ($altura/2);
									$margenLogoTop=" margin-top:".$margenLogoTop."px;";
									
									?><div style="float:left; width:100%; text-align:center; <?php echo $margenLogoTop;?>"><img src="https://impackta.com/myImpackta/img/logoEmail/<?php echo $pos[14]?>?ver=<?php echo rand()?>" width="<?php echo $anchura;?>" height="<?php echo $altura;?>"/></div><?php
								}
								else
								{
									?>&nbsp;<?php
								}
								
								?>   
								</div>
								<?php
							}
						}
						else
						{
							//NO TIENE CABECERA PERO SI LOGO
							if($pos[5]==1 && !empty($pos[14]))
							{
								$imagen = getimagesize("https://impackta.com/myImpackta/img/logoEmail/".$pos[14]);
								$altura = $imagen[1];
								$anchura = $imagen[0];
								
								$proporcion = $anchura - $altura;
								$proporcionMaxima = 280 - 100;
								
								if ($altura > 100 || $anchura > 280)
								{
									if ($proporcion < $proporcionMaxima)
									{
										$anchura = $anchura * 100 / $altura;
										$altura = 100;
									}
									else
									{
										$altura = $altura * 280 / $anchura;
										$anchura = 280;
									}
									
								}
									
								?><div style="float:left; width:100%; text-align:center; margin-bottom:20px;"><img src="https://impackta.com/myImpackta/img/logoEmail/<?php echo $pos[14]?>?ver=<?php echo rand()?>" width="<?php echo $anchura;?>" height="<?php echo $altura;?>"/></div><?php
							}
						}
						
						
						//SI TIENE TITULAR
						if($pos[7]==1)
						{
							?><div style="width:100%; float:left; margin-bottom:20px;"><div style="width:680px; margin:0 auto;"><?php echo $pos[15];?></div></div><?php
						}
						
						//SI TIENE IMAGEN DE APERTURA
						if($pos[8]==1 && !empty($pos[16]))
						{
							$imagen = getimagesize("https://impackta.com/myImpackta/img/aperturaEmail/".$pos[16]);
							$altura = $imagen[1];
							$anchura = $imagen[0];
							
							$proporcion = $anchura - $altura;
							$proporcionMaxima = 680 - 280;
							
							if ($altura > 280 || $anchura > 680)
							{
								if ($proporcion < $proporcionMaxima)
								{
									$anchura = $anchura * 280 / $altura;
									$altura = 280;
								}
								else
								{
									$altura = $altura * 680 / $anchura;
									$anchura = 680;
								}
							}
							
							?><div style="float:left; width:100%; margin-bottom:20px; text-align:center;"><img src="https://impackta.com/myImpackta/img/aperturaEmail/<?php echo $pos[16]?>?ver=<?php echo rand()?>" width="<?php echo $anchura;?>" height="<?php echo $altura;?>"/></div><?php
						}
						
						
						?><div style="width:100%; float:left; margin-bottom:20px;"><div style="width:680px; margin:0 auto;"><?php echo $pos[17];?></div></div><?php
						
						
						//SI TIENE CALL TO ACTION
						if($pos[9]==1)
						{
							$widthBoton = "";
							$floatBoton = "";
							$margenBoton = "";
							
							//BOTON PANTALLA COMPLETA
							if($pos[23]=="pantalla")
							{
								$floatBoton = "float:left";
								$widthBoton = "width:100%";
							}
							else
							{
								$widthBoton = strlen($pos[18])* 8;			
								$widthBoton = "width:".$widthBoton."px";	
									
								if($pos[24]=="izquierda")
									$floatBoton = "float:left";
								elseif($pos[24]=="centrado")
									$margenBoton = "margin:0 auto;";
								elseif($pos[24]=="derecha")
									$floatBoton = "float:right";
							}
									
							
							$paddingBoton = $pos[22] * 12 / 18;
							$paddingTopBoton = "padding-top:".$paddingBoton."px";
							$paddingBottomBoton = "padding-bottom:".$paddingBoton."px";
							
							$estiloBoton = "";
		
							if($pos[19]=="redondeado")
								$estiloBoton = "border-radius: 25px";
							?>
							<div style="float:left; width:100%; margin-bottom:20px;">
								<div style="text-align:center; padding-left:15px; padding-right:15px; background:#<?php echo $pos[20];?>; color:#<?php echo $pos[21];?>; <?php echo $floatBoton?>; <?php echo $widthBoton?>; <?php echo $margenBoton;?>; <?php echo $paddingTopBoton;?>; <?php echo $paddingBottomBoton;?>; <?php echo $estiloBoton;?>; <?php echo $estiloBoton;?>;"><?php echo $pos[18]?></div>
							</div>
							<?php
						}
						
						
						
						//SI TIENE BANNER
						if($pos[10]==1 && !empty($pos[25]))
						{
							$imagen = getimagesize("https://impackta.com/myImpackta/img/bannerEmail/".$pos[25]);
							$altura = $imagen[1];
							$anchura = $imagen[0];
							
							$proporcion = $anchura - $altura;
							$proporcionMaxima = 680 - 180;
							
							if ($altura > 180 || $anchura > 680)
							{
								if ($proporcion < $proporcionMaxima)
								{
									$anchura = $anchura * 180 / $altura;
									$altura = 180;
								}
								else
								{
									$altura = $altura * 680 / $anchura;
									$anchura = 680;
								}
							}			
							
							?><div style="float:left; width:100%; text-align:center;"><img src="https://impackta.com/myImpackta/img/bannerEmail/<?php echo $pos[25]?>?ver=<?php echo rand()?>" width="<?php echo $anchura;?>" height="<?php echo $altura;?>"/></div><?php
						}
						
						
						
						//REDES SOCIALES
						if($pos[11]==1)
						{
							?>
							<div style="float:left; width:100%; text-align:center; padding-top:20px; padding-bottom:10px; background:#<?php echo $pos[26];?>">
							
							<?php
							$colorIconos = "iconoBlanco";
							
							if($pos[27]=="000")
								$colorIconos = "iconoNegro";
							
							$consulta2="SELECT frs.".$colorIconos." FROM followupredessociales frs JOIN followupsocial fs ON frs.idRedSocial=fs.redSocial WHERE fs.idFollowUp='$idFollowup' ORDER BY fs.orden";
							$result2 = mysqli_query($link,$consulta2);
							while ($pos2 = mysqli_fetch_array($result2))
							{	
								?><img src="img/<?php echo $pos2[0]?>"/>&nbsp;&nbsp;<?php
							}
							?>
							
							</div>
							<?php
						}
						?>
						
						<div style="float:left; width:100%; text-align:center; padding-top:20px; padding-bottom:20px; background:#<?php echo $pos[28];?>; color:#<?php echo $pos[29];?>;">
							
							<?php
							if(!empty($pos[30]))
							{
								?><div style="float:left; width:100%; text-align:center; margin-bottom:5px;"><?php echo $pos[30];?></div><?php
							}
							?>
							
							<?php
							if(!empty($pos[31]) || !empty($pos[32]))
							{
								if(!empty($pos[31]) && !empty($pos[32]))
								{
									?><div style="float:left; width:100%; text-align:center; margin-bottom:5px;"><?php echo $pos[31]." | ".$pos[32];?></div><?php
								}
								else
								{
									?><div style="float:left; width:100%; text-align:center; margin-bottom:5px;"><?php echo $pos[31].$pos[32];?></div><?php
								}
							}
							?>
							
							<?php
							if(!empty($pos[33]))
							{
								?><div style="float:left; width:100%; text-align:center;"><?php echo $pos[33];?></div><?php
							}
							?>
                            
                            
                            
                            <div style="width:100%; float:left; text-align: center; cursor:pointer; margin-top:20px; margin-bottom:20px;">
								<?php
                                
                                $rsnombre = $_SESSION["nombreCliente"];
                                $rscp = $_SESSION["codigoPostal"];
                                $rspoblacion = $_SESSION["poblacion"];
                                $rsdireccion = $_SESSION["direccion"];
                                $rscif = $_SESSION["nifCif"];
                                $rspais = "ESPAÑA";
                                ?> 
                                
                                <div style="float:left; width:100%;"><?php echo "Este mensaje ha sido enviado por ".$rsnombre." | ".$rscif." | ".$rsdireccion." | ".$rscp.", ".$rspoblacion.". ".$rspais; ?></div>   
                                
                                <div style="float:left; width:100%; margin-top:20px;">¿No te interesa seguir recibiendo estos mails?</div>
                                <div style="float:left; width:100%; margin-top:5px;">Puedes darte de baja en este enlace</div>                       
                            </div>
						</div>                                                                     
					</div>
					
					
					<div style="float:left; width:270px; margin-left:30px;  margin-top:23px;">
						<div style="float:left;">Estado asociado: </div>
						<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:5px; width:calc(100% - 170px); overflow:hidden;"><?php echo $pos[2];?></div>                                
						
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
					
					
					<div style="float:left; width:calc(100% - 550px); margin-left:20px;">
						<div style="float:left; width:100%; margin-bottom:25px;">
							<div class="onoffswitch" style="margin-top:19px; float:right;">
								<input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="followup_follow_<?php echo $idFollowup;?>" checked="checked" onchange="desactivar_follow(<?php echo $idFollowup;?>);">
								<label class="onoffswitch-label" for="followup_follow_<?php echo $idFollowup;?>">
									<span class="onoffswitch-inner"></span>
									<span class="onoffswitch-switch"></span>
								</label>
							</div>
						</div>
						
						<div style="float:right; width:90px; height:90px; margin-left:10px; border: 2px solid #1ac1f0; color:#1ac1f0; cursor:pointer; margin-bottom: 20px;" onclick="window.location.href = 'followup_estadisticas.php?idFollowUp=<?php echo $idFollowup;?>'">
							<div style="float:left; width:100%; text-align:center; margin-top:25px;"><img src="img/estadisticas2.png" width="17" height="17" /></div>
							<div style="float:left; width:100%; text-align:center; text-decoration:underline; margin-top:8px;">Ver más</div>
						</div>
						<div style="float:right; width:90px; height:90px; border: 2px solid #1ac1f0; color:#1ac1f0; margin-bottom: 20px;">
							<?php
							$consulta2="SELECT COUNT(*) FROM seguimientonotificaciones WHERE idFollowup='$idFollowup' AND evento='Enviado'";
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
	document.getElementById('div_busqueda_followup').style.display="none";
	</script>
    <div style="width:100%; float:left; text-align:center; margin-top:45px;"><img src="img/followup.png" width="676" height="194" /></div>
    <div style="float:left; width:100%; text-align:center; font-family:'negrita', 'negritaIE'; font-size:18px; margin-top:70px;">Aún no tienes ningún follow-up</div>
    <div style="float:left; width:100%; text-align:center; margin-top:12px;">Follow-up es una herramienta de personalización de notificaciones con la<br />que podrás mejorar la experiencia de usuario de tus clientes.<br />¡Crea tu primer Follow-up, es gratis!</div>
	<button id="boton_nuevo_contacto_guardar" class="boton" style="float:left; margin-top: 30px; margin-left:calc(50% - 75px);" onclick="window.location.href = 'nuevo_followup.php'">Let's go!</button>
    <?php
}

?>


<div id="menu_individual_follow" style="float:left; position:absolute; z-index:1; width:180px; color:#FFF; display:none;"></div>
