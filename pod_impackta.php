<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];

$albaran = $_GET["albaran"];
$id = $_GET["id"];



if($id == md5($idCliente))
{
	require('code128.php');
	$pdf = new PDF_Code128('L', 'mm', 'A5');
	
	
	
	$consulta = "SELECT a.remitente, a.direccionOrigen, a.poblacionOrigen, a.codigoPostalOrigen, a.destinatario, a.direccionDestino, a.poblacionDestino, a.codigoPostalDestino, a.telefonoDestino,
	DATE_FORMAT(a.fecha, '%d/%m/%Y'), s.nombre, a.referencia, a.bultos, a.peso, a.anticipo, a.rembolso, a.importePortes, a.observaciones,
	(SELECT DATE_FORMAT(fecha, '%d/%m/%Y %H:%i:%s') FROM traficorepartoseguimiento WHERE serviciocompleto='$albaran' AND estado = 'ENTREGADO' LIMIT 1),
	(SELECT firma FROM traficoreparto WHERE serviciocompleto='$albaran'),
	(SELECT sello FROM traficoreparto WHERE serviciocompleto='$albaran')	
	FROM albaranes a LEFT JOIN servicios s ON s.idServicio=a.servicio WHERE a.serviciocompleto='$albaran'";
	$resultMani = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($resultMani))
	{
		$remitente = $pos[0];
		$direccionOrigen = $pos[1];
		$poblacionOrigen = $pos[2];
		$codigoPostalOrigen = $pos[3];
		
		
		$destinatario = $pos[4];
		$direccionDestino = $pos[5];
		$poblacionDestino = $pos[6];
		$codigoPostalDestino = $pos[7];
		$telefonoDestino = $pos[8];
		
		
		$fecha = $pos[9];
		$servicio = $pos[10];
		$referencia = $pos[11];
		$bultos = $pos[12];
		$peso = $pos[13];
		
		
		$anticipo = $pos[14];
		$rembolso = $pos[15];
		$importePortes = $pos[16];
		$observaciones = $pos[17];
		
		
		$fechaEntrega = $pos[18];
		
		$firma = $pos[19];
		$sello = $pos[20];
		
	
		$pdf->AddPage();
		$pdf->SetFont('Arial', 'B', 12);
		$pdf->Text(75, 20, 'JUSTIFICANTE DE ENTREGA');
		
		$pdf->Code128(15, 30, $albaran, 85, 10);
	
		
		$pdf->SetFillColor(159, 221, 248);
		$pdf->Rect(110, 35, 85, 10, 'F');
		$pdf->Rect(110, 57, 85, 14, 'F');
		$pdf->Rect(15, 52, 85, 26, 'F');
		$pdf->Rect(15, 92, 85, 18, 'F');
		$pdf->Rect(110, 82, 85, 28, 'F');
		
		
		
		$pdf->SetFont('Arial', 'B', 11);
		$pdf->Text(112, 33, 'Remitente');
		$pdf->Text(112, 55, 'Destinatario');
		$pdf->Text(17, 50, utf8_decode('Datos del envío'));
		$pdf->Text(17, 90, utf8_decode('Detalles'));
		$pdf->Text(112, 80, utf8_decode('Conforme'));
		
		
		
		$pdf->SetFont('Arial', '', 8);
		$pdf->Text(112, 39, utf8_decode($remitente));
		$pdf->Text(112, 43, utf8_decode($direccionOrigen).". ".utf8_decode($poblacionOrigen).", ".$codigoPostalOrigen);
		
		
		$pdf->Text(112, 61, utf8_decode($destinatario));
		$pdf->Text(112, 65, utf8_decode($direccionDestino).". ".utf8_decode($poblacionDestino).", ".$codigoPostalDestino);
		$pdf->Text(112, 69, $telefonoDestino);
		
		
		$pdf->Text(17, 56, utf8_decode("Albarán: ".$albaran));
		$pdf->Text(17, 60, "Fecha salida: ".$fecha);
		$pdf->Text(17, 64, utf8_decode("Servicio: ".$servicio));
		$pdf->Text(17, 68, utf8_decode("Referencia: ".$referencia));
		$pdf->Text(17, 72, utf8_decode("Bultos: ".$bultos));
		$pdf->Text(17, 76, utf8_decode("Kilos: ".$peso));
		
		
		
		$pdf->Text(17, 96, utf8_decode("Anticipo: ".$anticipo));
		$pdf->Text(17, 100, utf8_decode("Reembolso: ".$rembolso));
		$pdf->Text(17, 104, utf8_decode("Portes debidos: ".$importePortes));
		$pdf->Text(17, 108, utf8_decode("Observaciones: ".$observaciones));
		
		
		$pdf->Text(112, 86, utf8_decode("Fecha de entrega y hora: ".$fechaEntrega));
		
		
		$pdf->SetFont('Arial', '', 7);
		$pdf->Text(50, 140, utf8_decode("Este albarán es una imagen simulada cuya firma ha sido recogida en dispositivo electrónico"));
		
		
		if($firma == 1)
			$pdf->Image('https://area.impackta.com/POD/'.$albaran.".png",110,92,0,40,'PNG');
		else if($sello == 1)
			$pdf->Image('https://area.impackta.com/POD/'.$albaran.".jpg",110,92,0,40,'JPG');
		
		$pdf->Image('https://impackta.com/myImpackta/pod/logo_pod.png',15,15,30,0,'PNG');
	
	
		$pdf->Output();
	}
}
?> 