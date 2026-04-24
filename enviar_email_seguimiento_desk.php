<?php
require_once 'global.php';
$link = new mysqli($ip, "web", "Bezoya2016", "modulocliente");
$link->set_charset("utf8");

require('mailing/MailinV3.php');


$albaran = $_GET["albaran"];

$remitente = $_GET["remitente"];

$destinatario = $_GET["destinatario"];
$emailDestintario = $_GET["emailDestintario"];

$idCliente = $_GET["idCliente"];

$alb = substr($albaran, 0, 7);
$subalb = substr($albaran, 7, 3);

$respuesta = array();

$consulta = "SELECT email FROM unsuscribe WHERE email='$emailDestintario'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result))
{
	array_push($respuesta, false);
	array_push($respuesta, "El destinatario no desea recibir emails");
}
else
{
	$consulta = "SELECT a.direccionDestino, c.nombre, c.direccion, c.codigoPostal, c.poblacion, c.nifcif FROM albaranes a JOIN clientes c ON c.idCliente=a.idCliente WHERE a.albaran='$alb' AND a.subAlbaran='$subalb' AND a.idCliente='$idCliente'";
	$result = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($result)) {
		$direccionDestino = $pos[0];
		$rsnombre = $pos[1];
		$rscif = $pos[5];
		$rsdireccion = $pos[2];
		$rscp = $pos[3];
		$rspoblacion = $pos[4];
		$rspais = 'ESPAÑA';
		
		
		$link = "https://seguimiento.impackta.com/index.php?albaran=".$albaran;
		$titulo = 'Seguimiento Envio Impackta';
	
	
		$mensaje = '
		<html>
		<head>
			<title>Seguimiento  de su envío</title>
		</head>
		<body>';
	
	
		$mensaje .='
		<div style="float:left; width:100%">
			<p style="font-family:Arial, Helvetica, sans-serif;">Su envío de ' . $remitente . '. Se lo entregaremos en ' . $direccionDestino . '.</p>
			<p style="font-family:Arial, Helvetica, sans-serif;">Podrá hacer el seguimiento de su envío <a href="' . $link . '" style="font-size:22px">AQUÍ</a></p>
					
			<div style="float:left; width:100%; text-align:center; margin-top:20px;">Este mensaje ha sido enviado por '.$rsnombre.' | '.$rscif.' | '.$rsdireccion.' | '.$rscp.', '.$rspoblacion.'. '.$rspais.'</div>
			
			<div style="float:Left; width:100%; text-align:center; margin-top:20px;">¿No te interesa seguir recibiendo estos mails?</div>
			<div style="float:Left; width:100%; text-align:center; margin-top:5px;"> Puedes darte de baja en este <a href="https://impackta.com/unsuscribe/index.php?email='.$emailDestintario.'">enlace</a></div>
		</div>	
		</body>
		</html>';
	
	
		$textoPlano = str_replace("\n", "<br />", $mensaje);
		$textoPlano = strip_tags($textoPlano);
		$textoPlano = utf8_encode($textoPlano);
	
		$mailin = new Mailin();
	
		$data = array("to" => array($emailDestintario => $destinatario),
			"from" => array("informacion@impackta.net", $remitente),
			"subject" => $titulo,
			"text" => $textoPlano,
			"html" => $mensaje,
			"headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "seguimiento_impackta"),
		);
		$respuestaEnvio = $mailin->send_email($data);
		
		if($respuestaEnvio['code']=="success")
		{
			array_push($respuesta, true);
		}
		else
		{
			array_push($respuesta, false);
			array_push($respuesta, "Error enviando el email");
		}
	}
	else
	{
		array_push($respuesta, false);
		array_push($respuesta, "No tiene permisos para enviar este email");
	}
}


echo json_encode($respuesta);
?>