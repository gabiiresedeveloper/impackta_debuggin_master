<?php

include('connect.php');


if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}


require('mailing/MailinV3.php');


$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];

$albaran = $_POST["albaran"];

$remitente = $_POST["remitente"];

$destinatario = $_POST["destinatario"];
$emailDestintario = $_POST["emailDestintario"];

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
		//$textoPlano = utf8_encode($textoPlano);
	
		$mailin = new Mailin();
		
		//TICKET-8457
		//agregamos un nuevo parametro "verbose", para obtener info del framework.
		$data = array("to" => array($emailDestintario => $destinatario),
			"from" => array("informacion@impackta.net", $remitente),
			"subject" => $titulo,
			"text" => $textoPlano,
			"html" => $mensaje,
			"headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "seguimiento_impackta"),
			"verbose" => true
		);
		$respuestaEnvio = $mailin->send_email($data);
		
		//TICKET-8457
		//dedodificamos el response, para saber si se envio o no.
		$respuestaEnvio = json_decode($respuestaEnvio);
		if($respuestaEnvio->messageId != "")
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