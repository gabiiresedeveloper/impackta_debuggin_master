<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$nombreUsuario = $_SESSION["nombreUsuario"];

$idFollowUp = $_POST["idFollowUp"];



$consulta="SELECT idCliente, idEstado, nombre, remitente, asunto, fechaDesde, fechaHasta, verFondo, verLogo, verTitular, verApertura, verBoton, verBanner, verRedes, colorCabecera, cabecera, logo, linkTipoLogo, linkLogo, destinatarioLogo, asuntoLogo, mensajeLogo, titular, apertura, linkTipoApertura, linkApertura, destinatarioApertura, asuntoApertura, mensajeApertura, texto, textoBoton, linkTipoBoton, linkBoton, destinatarioBoton, asuntoBoton, mensajeBoton, estiloBoton, colorBoton, colorTextoBoton, altoBoton, anchoBoton, alineacionBoton, banner, linkTipoBanner, linkBanner, destinatarioBanner, asuntoBanner, mensajeBanner, colorRedes, colorIconoRedes, textoFooter, telefonoFooter, telefono2Footer, webFooter, colorFooter, colorTextoFooter FROM followup WHERE idFollowUp='$idFollowUp'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{			
	$idCliente = $pos[0];
	$idEstado = $pos[1];
	$nombre = $pos[2];
	$remitente = $pos[3];
	$asunto = $pos[4];
	$fechaDesde = $pos[5];
	$fechaHasta = $pos[6];
	$verFondo = $pos[7];
	$verLogo = $pos[8];
	$verTitular = $pos[9];
	$verApertura = $pos[10];
	$verBoton = $pos[11];
	$verBanner = $pos[12];
	$verRedes = $pos[13];
	$colorCabecera = $pos[14];
	$cabecera = $pos[15];
	$logo = $pos[16];
	$linkTipoLogo = $pos[17];
	$linkLogo = $pos[18];
	$destinatarioLogo = $pos[19];
	$asuntoLogo = $pos[20];
	$mensajeLogo = $pos[21];
	$titular = $pos[22];
	$apertura = $pos[23];
	$linkTipoApertura = $pos[24];
	$linkApertura = $pos[25];
	$destinatarioApertura = $pos[26];
	$asuntoApertura = $pos[27];
	$mensajeApertura = $pos[28];
	$texto = $pos[29];
	$textoBoton = $pos[30];
	$linkTipoBoton = $pos[31];
	$linkBoton = $pos[32];
	$destinatarioBoton = $pos[33];
	$asuntoBoton = $pos[34];
	$mensajeBoton = $pos[35];
	$estiloBoton = $pos[36];
	$colorBoton = $pos[37];
	$colorTextoBoton = $pos[38];
	$altoBoton = $pos[39];
	$anchoBoton = $pos[40];
	$alineacionBoton = $pos[41];
	$banner = $pos[42];
	$linkTipoBanner = $pos[43];
	$linkBanner = $pos[44];
	$destinatarioBanner = $pos[45];
	$asuntoBanner = $pos[46];
	$mensajeBanner = $pos[47];
	$colorRedes = $pos[48];
	$colorIconoRedes = $pos[49];
	$textoFooter = $pos[50];
	$telefonoFooter = $pos[51];
	$telefono2Footer = $pos[52];
	$webFooter = $pos[53];
	$colorFooter = $pos[54];
	$colorTextoFooter = $pos[55];
	
	
	if(!empty($fechaDesde))
	{
		$dia = substr($fechaDesde,0,2);
		$mes = substr($fechaDesde,3,2);
		$ano = substr($fechaDesde,6,4);
	
		$fechaDesde=$ano."/".$mes."/".$dia;
	}
	
	
	if(!empty($fechaHasta))
	{
		$dia = substr($fechaHasta,0,2);
		$mes = substr($fechaHasta,3,2);
		$ano = substr($fechaHasta,6,4);
	
		$fechaHasta=$ano."/".$mes."/".$dia;
	}

	$posicion = 0;
	
	$consulta2="SELECT MAX(posicion) FROM followup WHERE idCliente='$idCliente'";
	$result2 = mysqli_query($link,$consulta2);
	if ($pos2 = mysqli_fetch_array($result2))
	{
		$posicion = $pos2[0] + 1;
	}
	
	
	$nombre = str_replace("'", "''", $nombre);
	$remitente = str_replace("'", "''", $remitente);
	$asunto = str_replace("'", "''", $asunto);
	
	$destinatarioLogo = str_replace("'", "''", $destinatarioLogo);
	$asuntoLogo = str_replace("'", "''", $asuntoLogo);
	$mensajeLogo = str_replace("'", "''", $mensajeLogo);
	
	$titular = str_replace("'", "''", $titular);
	
	$destinatarioApertura = str_replace("'", "''", $destinatarioApertura);
	$asuntoApertura = str_replace("'", "''", $asuntoApertura);
	$mensajeApertura = str_replace("'", "''", $mensajeApertura);
	
	$texto = str_replace("'", "''", $texto);
	
	$textoBoton = str_replace("'", "''", $textoBoton);
	$destinatarioBoton = str_replace("'", "''", $destinatarioBoton);
	$asuntoBoton = str_replace("'", "''", $asuntoBoton);
	$mensajeBoton = str_replace("'", "''", $mensajeBoton);
	
	$destinatarioBanner = str_replace("'", "''", $destinatarioBanner);
	$asuntoBanner = str_replace("'", "''", $asuntoBanner);
	$mensajeBanner = str_replace("'", "''", $mensajeBanner);
	
	$textoFooter = str_replace("'", "''", $textoFooter);
	$telefonoFooter = str_replace("'", "''", $telefonoFooter);
	$telefono2Footer = str_replace("'", "''", $telefono2Footer);
	$webFooter = str_replace("'", "''", $webFooter);
	
	$nombreUsuario = str_replace("'", "''", $nombreUsuario);

	
	
	$consulta="INSERT INTO followup(idCliente, idEstado, nombre, remitente, asunto, verFondo, verLogo, verTitular, verApertura, verBoton, verBanner, verRedes, colorCabecera, linkTipoLogo, linkLogo, destinatarioLogo, asuntoLogo, mensajeLogo, titular, linkTipoApertura, linkApertura, destinatarioApertura, asuntoApertura, mensajeApertura, texto, textoBoton, linkTipoBoton, linkBoton, destinatarioBoton, asuntoBoton, mensajeBoton, estiloBoton, colorBoton, colorTextoBoton, altoBoton, anchoBoton, alineacionBoton, linkTipoBanner, linkBanner, destinatarioBanner, asuntoBanner, mensajeBanner, colorRedes, colorIconoRedes, textoFooter, telefonoFooter, telefono2Footer, webFooter, colorFooter, colorTextoFooter, posicion, activo, intentoSpam, usuarioRegistro, fechaDesde, fechaHasta) VALUE ('$idCliente', '$idEstado', 'Copy-".$nombre."', '$remitente', '$asunto', '$verFondo', '$verLogo', '$verTitular', '$verApertura', '$verBoton', '$verBanner', '$verRedes', '$colorCabecera', '$linkTipoLogo', '$linkLogo', '$destinatarioLogo', '$asuntoLogo', '$mensajeLogo', '$titular', '$linkTipoApertura', '$linkApertura', '$destinatarioApertura', '$asuntoApertura', '$mensajeApertura', '$texto', '$textoBoton', '$linkTipoBoton', '$linkBoton', '$destinatarioBoton', '$asuntoBoton', '$mensajeBoton', '$estiloBoton', '$colorBoton', '$colorTextoBoton', '$altoBoton', '$anchoBoton', '$alineacionBoton', '$linkTipoBanner', '$linkBanner', '$destinatarioBanner', '$asuntoBanner', '$mensajeBanner', '$colorRedes', '$colorIconoRedes', '$textoFooter', '$telefonoFooter', '$telefono2Footer', '$webFooter', '$colorFooter', '$colorTextoFooter', '$posicion', '0', '0', '$nombreUsuario'";	
	
	
	if(!empty($fechaDesde))
	{
		$consulta=$consulta.", '$fechaDesde'";
	}
	else
	{
		$consulta=$consulta.", NULL";
	}
	
	
	
	if(!empty($fechaHasta))
	{
		$consulta=$consulta.", '$fechaHasta')";
	}
	else
	{
		$consulta=$consulta.", NULL)";
	}
	
	
	$result = mysqli_query($link,$consulta);
		
	
	
	$consulta3="SELECT idFollowUp FROM followup WHERE idCliente = '$idCliente' ORDER by idFollowUp DESC LIMIT 1";
	$result3 = mysqli_query($link,$consulta3);
	if ($pos3 = mysqli_fetch_array($result3))
	{
		$idNuevo = $pos3[0];
		
		
		if(!empty($cabecera) || !empty($logo) || !empty($apertura) || !empty($banner))
		{
			$consulta="UPDATE followup SET ";
			
			if(!empty($cabecera))
			{
				$extension = explode(".", $cabecera);
				$cabeceraext = $extension[count($extension)-1];	
				
				$consulta=$consulta." cabecera='$idNuevo.$cabeceraext'";
				copy("../myImpackta/img/cabeceraEmail/".$cabecera, "../myImpackta/img/cabeceraEmail/".$idNuevo.".".$cabeceraext);	
			}
			
			
			if(!empty($logo))
			{			
				$extension2 = explode(".", $logo);
				$logoext = $extension2[count($extension2)-1];		
				
				if(!empty($cabecera))
				{
					$consulta=$consulta.", ";
				}
				
				$consulta=$consulta." logo='$idNuevo.$logoext'";
				copy("../myImpackta/img/logoEmail/".$logo, "../myImpackta/img/logoEmail/".$idNuevo.".".$logoext);
			}
			
			
			if(!empty($apertura))
			{		
				$extension3 = explode(".", $apertura);
				$aperturaext = $extension3[count($extension3)-1];	
				
				if(!empty($cabecera) || !empty($logo))
				{
					$consulta=$consulta.", ";
				}
			
				$consulta=$consulta." apertura='$idNuevo.$aperturaext'";
				copy("../myImpackta/img/aperturaEmail/".$apertura, "../myImpackta/img/aperturaEmail/".$idNuevo.".".$aperturaext);
			}
			
			
			
			
			if(!empty($banner))
			{		
				$extension4 = explode(".", $banner);
				$bannerext = $extension4[count($extension4)-1];	
				
				if(!empty($cabecera) || !empty($logo) || !empty($apertura))
				{
					$consulta=$consulta.", ";
				}
			
				$consulta=$consulta." banner='$idNuevo.$bannerext'";
				copy("../myImpackta/img/bannerEmail/".$banner, "../myImpackta/img/bannerEmail/".$idNuevo.".".$bannerext);
			}
			
			
			$consulta=$consulta." WHERE idFollowUp='$idNuevo'";	
								
			$result = mysqli_query($link,$consulta);
		}
		
		
		
		$consulta4="SELECT redSocial, link, orden FROM followupsocial WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$redSocial = $pos4[0];
			$link = $pos4[1];
			$orden = $pos4[2];
			
			$consulta="INSERT INTO followupsocial(idFollowUp, redSocial, link, orden) VALUES ('$idNuevo', '$redSocial', '$link', '$orden')";
			$result = mysqli_query($link,$consulta);
		}
		
		
		
		
		$consulta4="SELECT idEtiqueta FROM followupetiquetas WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$idEtiqueta = $pos4[0];
			
			$consulta="INSERT INTO followupetiquetas(idFollowUp, idEtiqueta) VALUES ('$idNuevo', '$idEtiqueta')";
			$result = mysqli_query($link,$consulta);
		}
		
		
		
		$consulta4="SELECT idProvincia FROM followupmapa WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$idProvincia = $pos4[0];
			
			$consulta="INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$idNuevo', '$idProvincia')";
			$result = mysqli_query($link,$consulta);
		}
                
                
                
                
                $consulta4="SELECT departamento FROM followupdepartamento WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$departamento = $pos4[0];
			
			$consulta="INSERT INTO followupdepartamento(idFollowUp, departamento) VALUES ('$idNuevo', '$departamento')";
			$result = mysqli_query($link,$consulta);
		}
                
                
                
                $consulta4="SELECT idEtiqueta FROM followupetiquetasenvio WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$idEtiqueta = $pos4[0];
			
			$consulta="INSERT INTO followupetiquetasenvio(idFollowUp, idEtiqueta) VALUES ('$idNuevo', '$idEtiqueta')";
			$result = mysqli_query($link,$consulta);
		}
                
                
                $consulta4="SELECT pais FROM followuppaises WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$pais = $pos4[0];
			
			$consulta="INSERT INTO followuppaises(idFollowUp, pais) VALUES ('$idNuevo', '$pais')";
			$result = mysqli_query($link,$consulta);
		}
                
                
                
                $consulta4="SELECT referencia FROM followupreferencia WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$referencia = $pos4[0];
			
			$consulta="INSERT INTO followupreferencia(idFollowUp, referencia) VALUES ('$idNuevo', '$referencia')";
			$result = mysqli_query($link,$consulta);
		}
                
                
                
                $consulta4="SELECT idServicio FROM followupservicios WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$idServicio = $pos4[0];
			
			$consulta="INSERT INTO followupservicios(idFollowUp, idServicio) VALUES ('$idNuevo', '$idServicio')";
			$result = mysqli_query($link,$consulta);
		}
	}
}
?>