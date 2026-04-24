<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<body>
<script>
function consultarPuntuacion(id, rand){
	console.log("consulta numero de comprobaciones spam...");
	//COMPRUEBO CUENTAS PUNTUACIONES HA REALIZADO DE ANTISPAM SOBRE ESE FOLLOWUP, COMO MAXIMO LE PERMITO 3 COMPROBACIONES POR DIA
	var parametros = {"idFollow": id};

	$.ajax({
		data: parametros,
		url: 'followup_comprobaciones_spam.php',
		type: 'post',
		success: function (response) {
			console.log("comprobado: " +response+" veces");
			
			if(response==3)
			{							
				document.getElementById("ventana_evaluacion_spam").style.marginTop="-120px";
				document.getElementById("ventana_evaluacion_spam").style.height="245px";
				
				var mensajeError = '<div style="float:left; width:100%; text-align:center; margin-bottom:30px;"><img src="img/spam_si.png" width="71" height="65" /></div>';
				mensajeError = mensajeError + '<div style="float:left; width:100%;">Parece que necesitas ayuda. Ponte en contacto con el departamento de ATC en el + 34 93 689 84 70 para que podamos guiarte.</div>';
				mensajeError = mensajeError + '<button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onclick="window.location.href = \'followup.php\';">Aceptar</button>';
				
				document.getElementById("mensaje_spam").innerHTML=mensajeError;

				document.getElementById("mensaje_spam_comprobando").style.display='none';
				document.getElementById("mensaje_spam").style.display='block';
			}
			else
			{			
				$.getJSON('https://www.mail-tester.com/impackta-'+ id + rand + '&format=json', {format: "json"}, function(data)
				{ 
					if(data.title != "Mail not found. Please wait a few seconds and try again.")
					{					
						var res  = data.displayedMark;
						var pun = res.split("/");
						var puntuacion = pun[0];
						
						console.log("puntuacion spam: " +puntuacion);
						
						if(puntuacion < 7.5)
						{							
							var parametros = {"idFollow": id};
			
							$.ajax({
								data: parametros,
								url: 'followup_spam_error.php',
								type: 'post',
								success: function (response) {		
									console.log("spam ERROR");
								
																																													
									var mensajeError = "Hemos detectado algunos errores que pueden clasificar tu Follow Up como SPAM y provocar que los destinatarios no lo reciban.";
									mensajeError = mensajeError + "<br/><br/>Aquí tienes algunos consejos para corregirlo:<br/><br/>";
									mensajeError = mensajeError + "<li>Evita usar más imágenes que texto.</li>";
									mensajeError = mensajeError + "<li>No utilices palabras como gratis, free, sex, etc.</li>";
									mensajeError = mensajeError + "<li>Reduce al mínimo el uso de mayúsculas, signos de exclamación e interrogación.</li>";
									mensajeError = mensajeError + "<li>Evita usar un tamaño de letra excesivamente pequeño o grande.</li>";
									
									mensajeError = mensajeError + "<br/><br/>Como tu Follow Up no ha pasado el filtro SPAM lo podras ver en el apartado de inactivos";
									
									mensajeError = mensajeError + '<button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onclick="window.location.href = \'followup.php\';">Aceptar</button>';
	
									document.getElementById("ventana_evaluacion_spam").style.marginTop="-180px";
									document.getElementById("ventana_evaluacion_spam").style.height="365px";
									document.getElementById("mensaje_spam").innerHTML=mensajeError;
										
									document.getElementById("mensaje_spam_comprobando").style.display='none';
									document.getElementById("mensaje_spam").style.display='block';
								}
							});
						}
						else
						{						
							var parametros = {"idFollow": id};
			
							$.ajax({
								data: parametros,
								url: 'followup_spam_correcto.php',
								type: 'post',
								success: function (response) {
									console.log("spam OK");
									
									document.getElementById("ventana_evaluacion_spam").style.marginTop="-115px";
									document.getElementById("ventana_evaluacion_spam").style.height="230px";
									
									var mensajeError = '<div style="float:left; width:100%; text-align:center; margin-bottom:20px;"><img src="img/spam_no.png" width="71" height="66" /></div>';
									mensajeError = mensajeError + '<div style="float:left; width:100%;">¡Enhorabuena!. Ya tienes tu Follow Up listo para enviar.</div>';
									mensajeError = mensajeError + '<button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onclick="window.location.href = \'followup.php\';">Aceptar</button>';
									
									document.getElementById("mensaje_spam").innerHTML=mensajeError;
									
									document.getElementById("mensaje_spam_comprobando").style.display='none';
									document.getElementById("mensaje_spam").style.display='block';
																																									
									setTimeout(function(){
										window.location.href = 'followup.php';
									}, 3000); 
								}
							});
						}
					}
					else
					{
						setTimeout(function(){
							consultarPuntuacion(id, rand);
						}, 3000); 
					}
				});
			}
		}
	});
}

</script>
<?php
require('mailing/MailinV3.php');
include('connect.php');

	
$idFollow=$_POST['idFollow'];


$consulta="SELECT f.idFollowup, f.nombre, e.nombre, f.fechaDesde, f.fechaHasta, f.verLogo, f.verFondo, f.verTitular, f.verApertura, f.verBoton, f.verBanner, f.verRedes, f.cabecera, f.colorCabecera, f.logo, f.titular, f.apertura, f.texto, f.textoBoton, f.estiloBoton, f.colorBoton, f.colorTextoBoton, f.altoBoton, f.anchoBoton, f.alineacionBoton, f.banner, f.colorRedes, f.colorIconoRedes, f.colorFooter, f.colorTextoFooter, f.textoFooter, f.telefonoFooter, f.telefono2Footer, f.webFooter, f.remitente, f.asunto, f.linkTipoLogo, f.linkLogo, f.destinatarioLogo, f.asuntoLogo, f.mensajeLogo, f.linkTipoApertura, f.linkApertura, f.destinatarioApertura, f.asuntoApertura, f.mensajeApertura, f.linkTipoBoton, f.linkBoton, f.destinatarioBoton, f.asuntoBoton, f.mensajeBoton, f.linkTipoBanner, f.linkBanner, f.destinatarioBanner, f.asuntoBanner, f.mensajeBanner, f.razonsocial, f.cif, f.codigoPostal, f.poblacion, f.direccion FROM followup f JOIN estados e ON f.idEstado=e.idEstado WHERE f.idFollowUp='$idFollow'";
//						0			1			2			3			4			5			6			7				8			9			10				11			12			13			14		15			16			17			18				19			20					21			22				23				24			25			26				27					28				29				30				31					32				33				34		35				36			37				38				39				40				41					42					43					44					45				46				47				48					49				50				51				52				53					54				55				56			57		58				59			60
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{			
	$mensaje = "";
	
	
	//CABECERA
	if($pos[6]==1)
	{
		//NO TIENE IMAGEN DE CABECERA
		if(empty($pos[12]))
		{
			$mensaje .='<div style="float:left; width:100%; margin-bottom:20px; background:#'.$pos[13].'; height:180px;">';
			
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
				
			
				$mensaje .='<div style="float:left; width:100%; text-align:center; height:100px; '.$margenLogoTop.'">';
				
				
				if($pos[36]=='web' && !empty($pos[37]))
				{
					$mensaje .='<a href="'.$pos[37].'">';
				}
				elseif($pos[36]=='email' && !empty($pos[38]))
				{
					$mensaje .=' <a href="mailto:'.$pos[38].'&subject='.$pos[39].'&body='.$pos[40].'">';
				}
				
				$mensaje .='<img src="https://impackta.com/myImpackta/img/logoEmail/'.$pos[14].'" width="'.$anchura.'" height="'.$altura.'"/>';
				
				
				if(($pos[36]=='web' && !empty($pos[37])) || ($pos[36]=='email' && !empty($pos[38])))
				{
					$mensaje .='</a>';
				}
								
				$mensaje .='</div>';
			}
			else
				$mensaje .='&nbsp;';
			
			
            $mensaje .='</div>';
		}
		else
		{
			//TIENE UNA IMAGEN DE CABECERA
			$imagenCabecera = getimagesize("https://impackta.com/myImpackta/img/cabeceraEmail/".$pos[12]);
			$alturaCabecera = $imagenCabecera[1];
			$anchuraCabecera = $imagenCabecera[0];						
			
			$alturaDivCabecera = ($alturaCabecera * 733) / $anchuraCabecera;
			
			
			$mensaje .='<div style="float:left; width:100%; height:'.$alturaDivCabecera.'px; margin-bottom:20px; background-image:url(https://impackta.com/myImpackta/img/cabeceraEmail/'.$pos[12].'); background-repeat: no-repeat; background-size: 100% auto;">';
			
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
				
			
				$mensaje .='<div style="float:left; width:100%; text-align:center; '.$margenLogoTop.'">';
				
				
				if($pos[36]=='web' && !empty($pos[37]))
				{
					$mensaje .='<a href="'.$pos[37].'">';
				}
				elseif($pos[36]=='email' && !empty($pos[38]))
				{
					$mensaje .=' <a href="mailto:'.$pos[38].'&subject='.$pos[39].'&body='.$pos[40].'">';
				}
				
				$mensaje .='<img src="https://impackta.com/myImpackta/img/logoEmail/'.$pos[14].'" width="'.$anchura.'" height="'.$altura.'"/>';
				
				
				if(($pos[36]=='web' && !empty($pos[37])) || ($pos[36]=='email' && !empty($pos[38])))
				{
					$mensaje .='</a>';
				}
								
				$mensaje .='</div>';
			}
			else
				$mensaje .='&nbsp;';
			
			
            $mensaje .='</div>';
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
			
			$mensaje .='<div style="float:left; width:100%; text-align:center; margin-bottom:20px;">';				
				
			if($pos[36]=='web' && !empty($pos[37]))
			{
				$mensaje .='<a href="'.$pos[37].'">';
			}
			elseif($pos[36]=='email' && !empty($pos[38]))
			{
				$mensaje .=' <a href="mailto:'.$pos[38].'&subject='.$pos[39].'&body='.$pos[40].'">';
			}
			
			$mensaje .='<img src="https://impackta.com/myImpackta/img/logoEmail/'.$pos[14].'" width="'.$anchura.'" height="'.$altura.'"/>';
			
			
			if(($pos[36]=='web' && !empty($pos[37])) || ($pos[36]=='email' && !empty($pos[38])))
			{
				$mensaje .='</a>';
			}
							
			$mensaje .='</div>';
		}
	}
	
	
	
	
	//SI TIENE TITULAR
	if($pos[7]==1)
		$mensaje .='<div style="width:100%; float:left; margin-bottom:20px;"><div style="width:680px; margin:0 auto;">'.$pos[15].'</div></div>';
	
	
	
	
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
		
		$mensaje .='<div style="float:left; width:100%; margin-bottom:20px; text-align:center;">';
		
		
		if($pos[41]=='web' && !empty($pos[42]))
		{
			$mensaje .='<a href="'.$pos[42].'">';
		}
		elseif($pos[41]=='email' && !empty($pos[43]))
		{
			$mensaje .='<a href="mailto:'.$pos[43].'&subject='.$pos[44].'&body='.$pos[45].'">';
		}
		
		
		$mensaje .='<img src="https://impackta.com/myImpackta/img/aperturaEmail/'.$pos[16].'" width="'.$anchura.'" height="'.$altura.'"/>';
		
		
		if(($pos[41]=='web' && !empty($pos[42])) || ($pos[41]=='email' && !empty($pos[43])))
		{
			$mensaje .='</a>';
		}
		
		
		$mensaje .='</div>';
	}
	
	
	
	
	//TEXTO MENSAJE
	$mensaje .='<div style="width:100%; float:left; margin-bottom:20px;"><div style="width:680px; margin:0 auto;">'.$pos[17].'</div></div>';
	
		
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
		
		
		$mensaje .='<div style="float:left; width:100%; margin-bottom:20px;">';
		
		if($pos[46]=='web' && !empty($pos[47]))
		{
			$mensaje .='<a href="'.$pos[47].'">';
		}
		elseif($pos[46]=='email' && !empty($pos[48]))
		{
			$mensaje .=' <a href="\'mailto:'.$pos[48].'&subject='.$pos[49].'&body='.$pos[50].'\';">';
		}
		
        $mensaje .='<div style="text-align:center; padding-left:15px; padding-right:15px; background:#'.$pos[20].'; color:#'.$pos[21].'; '.$floatBoton.'; '.$widthBoton.'; '.$margenBoton.'; '.$paddingTopBoton.'; '.$paddingBottomBoton.'; '.$estiloBoton.';"';
				
		$mensaje .='>'.$pos[18].'</div>';
		
		if(($pos[46]=='web' && !empty($pos[47])) || ($pos[46]=='email' && !empty($pos[48])))
		{
			$mensaje .='</a>';
		}
		
        $mensaje .='</div>';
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
		
		$mensaje .='<div style="float:left; width:100%; text-align:center;">';
		
		
		if($pos[51]=='web' && !empty($pos[52]))
		{
			$mensaje .='<a href="'.$pos[52].'">';
		}
		elseif($pos[51]=='email' && !empty($pos[53]))
		{
			$mensaje .=' <a href="mailto:'.$pos[53].'&subject='.$pos[54].'&body='.$pos[55].'">';
		}
		
		$mensaje .='<img src="https://impackta.com/myImpackta/img/bannerEmail/'.$pos[25].'" width="'.$anchura.'" height="'.$altura.'"/>';
		
		
		if(($pos[51]=='web' && !empty($pos[52])) || ($pos[51]=='email' && !empty($pos[53])))
		{
			$mensaje .='</a>';
		}
		
		$mensaje .='</div>';
	}
	
	
	
	
	//REDES SOCIALES
	if($pos[11]==1)
	{
		$mensaje .='<div style="float:left; width:100%; text-align:center; padding-top:20px; padding-bottom:10px; background:#'.$pos[26].'">';
        
		$colorIconos = "iconoBlanco";
		
		if($pos[27]=="000")
			$colorIconos = "iconoNegro";
		
		$consulta2="SELECT frs.".$colorIconos.", fs.link FROM followupredessociales frs JOIN followupsocial fs ON frs.idRedSocial=fs.redSocial WHERE fs.idFollowUp='$idFollow' ORDER BY fs.orden";
		$result2 = mysqli_query($link,$consulta2);
		while ($pos2 = mysqli_fetch_array($result2))
		{	
			$mensaje .='<a href="'.$pos2[1].'"><img src="https://impackta.com/version3/img/'.$pos2[0].'"/></a>&nbsp;&nbsp;';
		}
        
        $mensaje .='</div>';
	}
	
	
	
	//FOOTER
	$mensaje .='<div style="float:left; width:100%; text-align:center; padding-top:20px; padding-bottom:20px; background:#'.$pos[28].'; color:#'.$pos[29].';">';

		if(!empty($pos[30]))
			$mensaje .='<div style="float:left; width:100%; text-align:center; margin-bottom:5px;">'.$pos[30].'</div>';
        
		if(!empty($pos[31]) || !empty($pos[32]))
		{
			if(!empty($pos[31]) && !empty($pos[32]))
				$mensaje .='<div style="float:left; width:100%; text-align:center; margin-bottom:5px;">'.$pos[31]." | ".$pos[32].'</div>';
			else
				$mensaje .='<div style="float:left; width:100%; text-align:center; margin-bottom:5px;">'.$pos[31].$pos[32].'</div>';
		}


		if(!empty($pos[33]))
			$mensaje .='<div style="float:left; width:100%; text-align:center;">'.$pos[33].'</div>';
			
			
			
		$mensaje .='<div style="width:100%; float:left; text-align: center; cursor:pointer; margin-top:20px; margin-bottom:20px;">';
            //Significa que tiene texto personalizado.
			if($pos[56] != ""){
				$rsnombre = $pos[56];
				$rscp = $pos[58];
				$rspoblacion = $pos[59];
				$rsdireccion = $pos[60];
				$rscif = $pos[57];
			}else{
				$rsnombre = $_SESSION["nombreCliente"];
				$rscp = $_SESSION["codigoPostal"];
				$rspoblacion = $_SESSION["poblacion"];
				$rsdireccion = $_SESSION["direccion"];
				$rscif = $_SESSION["nifCif"];
					
			}
            $rspais = "ESPAÑA";           
            
            $mensaje .='<div style="float:left; width:100%;">Este mensaje ha sido enviado por '.$rsnombre.' | '.$rscif.' | '.$rsdireccion.' | '.$rscp.', '.$rspoblacion.'. '.$rspais.'</div>';
            
            $mensaje .='<div style="float:left; width:100%; margin-top:20px;">¿No te interesa seguir recibiendo estos mails?</div>';
            $mensaje .='<div style="float:left; width:100%; margin-top:5px;">Puedes darte de baja en este enlace</div>';
        $mensaje .='</div>';
			
    $mensaje .='</div>';
	
	
	
	$textoPlano = str_replace("\n", "<br />", $pos[17]);		
	$textoPlano=strip_tags($textoPlano);
	$textoPlano=utf8_encode($textoPlano);
		
	$fechaPuntuacion = date("dmYHis");
	$random = rand();
		
	$mailin = new Mailin();												
	
	$data = array( "to" => array("impackta-".$idFollow.$fechaPuntuacion.$random."@mail-tester.com"=>"TestFollowUp"),
		"from" => array("informacion@impackta.net", $pos[34]),
		"subject" => $pos[35],
		"text" => $textoPlano,
		"html" => $mensaje,
		"headers" => array("Content-Type"=> "text/html; charset=iso-8859-1", "X-Mailin-custom"=>"my custom value", "X-Mailin-IP"=> "153.92.228.10", "X-Mailin-Tag" => "prueba1"),
	);
	
	
	$mailin->send_email($data);
	
	sleep(15);
	
	?>
    <script>
    	consultarPuntuacion('<?php echo $idFollow;?>','<?php echo $fechaPuntuacion.$random;?>');
	</script>
    <?php
}
?>
</body>
</html>