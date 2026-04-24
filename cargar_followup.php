<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idFollowUp = $_POST["idFollowUp"];

$consulta="SELECT f.idFollowup, f.nombre, e.nombre, f.fechaDesde, f.fechaHasta, f.verLogo, f.verFondo, f.verTitular, f.verApertura, f.verBoton, f.verBanner, f.verRedes, f.cabecera, f.colorCabecera, f.logo, f.titular, f.apertura, f.texto, f.textoBoton, f.estiloBoton, f.colorBoton, f.colorTextoBoton, f.altoBoton, f.anchoBoton, f.alineacionBoton, f.banner, f.colorRedes, f.colorIconoRedes, f.colorFooter, f.colorTextoFooter, f.textoFooter, f.telefonoFooter, f.telefono2Footer, f.webFooter FROM followup f JOIN estados e ON f.idEstado=e.idEstado WHERE f.idFollowUp='$idFollowUp'";
//						0			1			2			3			4			5			6			7				8			9			10				11			12			13			14		15			16			17			18				19			20					21			22				23				24			25			26				27					28				29				30				31					32				33
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{			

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
				
				?><div style="float:left; width:100%; text-align:center; height:100px; <?php echo $margenLogoTop;?>"><img src="https://impackta.com/myImpackta/img/logoEmail/<?php echo $pos[14]?>?ver=<?php echo rand()?>" width="<?php echo $anchura;?>" height="<?php echo $altura;?>"/></div><?php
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
				$alturaCabecera = $alturaCabecera / 2;
				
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
        	<div style="text-align:center; padding-left:15px; padding-right:15px; background:#<?php echo $pos[20];?>; color:#<?php echo $pos[21];?>; <?php echo $floatBoton?>; <?php echo $widthBoton?>; <?php echo $margenBoton;?>; <?php echo $paddingTopBoton;?>; <?php echo $paddingBottomBoton;?>; <?php echo $estiloBoton;?>;"><?php echo $pos[18]?></div>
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
		
		$consulta2="SELECT frs.".$colorIconos." FROM followupredessociales frs JOIN followupsocial fs ON frs.idRedSocial=fs.redSocial WHERE fs.idFollowUp='$idFollowUp' ORDER BY fs.orden";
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
	<?php    
}
?>