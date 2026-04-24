<?php include('connect.php');


if (!isset($_SESSION["idUsuario"]))
{
	header("Location: index.php");
	exit();
}


$idCliente=$_SESSION["idCliente"];
$nombreCliente=$_SESSION["nombreCliente"];
	
$desde = $_GET["desde"];
$hasta = $_GET["hasta"];

$albaranDesde= $_GET["albaranDesde"];
$albaranHasta = $_GET["albaranHasta"];

$pagados = $_GET["portesPagados"];
$debidos = $_GET["portesDebidos"];

$retorno = $_GET["retorno"];
$sabado = $_GET["sabado"];
$albaranCliente = $_GET["albaranCliente"];

$avisoSmsDestino = $_GET["avisoSMS"];
$avisoEmailDestino = $_GET["avisoEmailDestino"];
$avisoEmailOrigen = $_GET["avisoEmailOrigen"];

$reembolso = $_GET["reembolso"];

$servicio = $_GET["servicio"];

$pesoDesde = $_GET["pesoDesde"];
$pesoHasta = $_GET["pesoHasta"];

$bultosDesde = $_GET["bultosDesde"];
$bultosHasta = $_GET["bultosHasta"];


$dia = substr($desde, 0, 2);
$mes = substr($desde, 3, 2);
$ano = substr($desde, 6, 4);
$desdeBuscar = $ano."/".$mes."/".$dia;

$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);
$hastaBuscar = $ano."/".$mes."/".$dia;

$alb=1;
$altura=21;
$max=43;

$totalAlb=0;
$totalReemb=0;
$totalBul=0;
$totalPeso=0;

$consulta="SELECT nombre FROM clientes WHERE idCliente='$idCliente'";
$resultMani = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($resultMani))
{
	$nombreCliente=$pos['nombre'];
}




//CAPTURO TODOS LOS ALBARANES QUE TIENE EL CLIENTE HOY
//GI-147 quitamos albaranes que no toca ver.
$consulta="SELECT a.albaran, a.subAlbaran, a.servicio, a.destinatario, a.direccionDestino, a.poblacionDestino, a.codigoPostalDestino, a.rembolso, a.bultos, a.peso, a.codigoDepartamento, a.retorno, a.referencia, a.portes FROM albaranes a WHERE a.anulado='0' AND a.idCliente='$idCliente' and (a.`tipo` = 'E' or a.tipo = 'Y') 
	AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_abonados) 
	AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_refactura) 
	AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_siniestros)";


if(!empty($albaranDesde))
{
	if(!empty($albaranHasta))
	{
		$consulta = $consulta." AND CONCAT(a.albaran,'',a.subAlbaran)>='$albaranDesde' AND CONCAT(a.albaran,'',a.subAlbaran)<='$albaranHasta'";
	}
	else
	{
		$consulta = $consulta." AND CONCAT(a.albaran,'',a.subAlbaran)='$albaranDesde'";
	}
}
else
{
	$consulta = $consulta." AND a.fecha>='$desdeBuscar' AND a.fecha<='$hastaBuscar'";
		
	if($pagados=="true" && $debidos=="false")
	{
		$consulta = $consulta." AND a.portes='P'";
	}
	else if($pagados=="false" && $debidos=="true")
	{
		$consulta = $consulta." AND a.portes='D'";
	}
	
	if($retorno=="true")
	{
		$consulta = $consulta." AND a.retorno='S'";
	}
	
	if($sabado=="true")
	{
		$consulta = $consulta." AND a.sabado='S'";
	}
	
	if($albaranCliente=="true")
	{
		$consulta = $consulta." AND a.albaranCliente='S'";
	}
	
	if($avisoSmsDestino=="true")
	{
		$consulta = $consulta." AND a.avisoSMS='S'";
	}
	
	if($avisoEmailDestino=="true")
	{
		$consulta = $consulta." AND a.avisoEmailDestino='S'";
	}
	
	if($avisoEmailOrigen=="true")
	{
		$consulta = $consulta." AND a.avisoEmailOrigen='S'";
	}
	
	if($reembolso=="true")
	{
		$consulta = $consulta." AND a.rembolso>'0'";
	}
	
	if($servicio!="0")
	{
		$consulta = $consulta." AND a.servicio='$servicio'";
	}
	
	if(!empty($pesoDesde))
	{
		$consulta = $consulta." AND a.peso>='$pesoDesde'";
	}
	
	if(!empty($pesoHasta))
	{
		$consulta = $consulta." AND a.peso<='$pesoHasta'";
	}
	
	if(!empty($bultosDesde))
	{
		$consulta = $consulta." AND a.bultos>='$bultosDesde'";
	}
	
	if(!empty($bultosHasta))
	{
		$consulta = $consulta." AND a.bultos<='$bultosHasta'";
	}
}


$numAlb = 0;

$contador="SELECT COUNT(*) FROM albaranes a WHERE a.anulado='0' AND a.idCliente='$idCliente' ".$consulta;
$resultMani = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($resultMani))
{
	$numAlb = $pos[0];
}

if($numAlb==0)
{
	?>
    <script>
		Swal.fire({
  text: "No tiene albaranes para crear un listado"});
		window.close();
	</script>
    <?php
}
else
{
	include('pdf/fpdf.php');

	$pdf = new FPDF('L','mm','A4'); 
	
	$resultMani = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($resultMani))
	{
		$destinatario=$pos['destinatario'];
		$direccion=$pos['direccionDestino'];
		$poblacion=$pos['poblacionDestino'];
	
		$destinatario=substr($destinatario, 0, 22);
		$direccion=substr($direccion, 0, 31);
		$poblacion=substr($poblacion, 0, 18);	
		
		if($alb==1 || $alb==$max)
		{
			$alb=1;
			$pdf->AddPage(); 
			$pdf->SetFont('Courier','',25); 
			$pdf->Text(120,12,'LISTADO');
			
			$pdf->SetFont('Courier','',9); 
			$pdf->Text(10,10,'Cliente: '.$idCliente." - ".utf8_decode($nombreCliente));
			
			$pdf->Rect(10,17,23,4);
			$pdf->Text(11,20,'  ALBARAN');
			$pdf->Rect(33,17,8,4);
			$pdf->Text(34,20,'SER');
			$pdf->Rect(41,17,44,4);
			$pdf->Text(42,20,'     DESTINATARIO');
			$pdf->Rect(85,17,61,4);
			$pdf->Text(86,20,'           DIRECCION');
			$pdf->Rect(146,17,36,4);
			$pdf->Text(147,20,'    POBLACION');
			$pdf->Rect(182,17,11,4);
			$pdf->Text(183,20,' CP');
			$pdf->Rect(193,17,13,4);
			$pdf->Text(194,20,'REEMB');
			$pdf->Rect(206,17,8,4);
			$pdf->Text(207,20,'BUL');
			$pdf->Rect(214,17,13,4);
			$pdf->Text(215,20,' PESO');
			$pdf->Rect(227,17,8,4);
			$pdf->Text(228,20,'DEP');
			$pdf->Rect(235,17,8,4);
			$pdf->Text(236,20,'RET');
			$pdf->Rect(243,17,36,4);
			$pdf->Text(244,20,'    REFERENCIA');
			$pdf->Rect(279,17,8,4);
			$pdf->Text(280,20,'POR');
			
			$altura=21;
		}
		
		$pdf->Rect(10,$altura,23,4);
		$pdf->Rect(33,$altura,8,4);
		$pdf->Rect(41,$altura,44,4);
		$pdf->Rect(85,$altura,61,4);
		$pdf->Rect(146,$altura,36,4);
		$pdf->Rect(182,$altura,11,4);
		$pdf->Rect(193,$altura,13,4);
		$pdf->Rect(206,$altura,8,4);
		$pdf->Rect(214,$altura,13,4);
		$pdf->Rect(227,$altura,8,4);
		$pdf->Rect(235,$altura,8,4);
		$pdf->Rect(243,$altura,36,4);
		$pdf->Rect(279,$altura,8,4);
		
		
		$pdf->Text(11,$altura+3,$pos['albaran']."/".$pos['subAlbaran']);
		$pdf->Text(34,$altura+3,$pos['servicio']);
		$pdf->Text(42,$altura+3,utf8_decode($destinatario));
		$pdf->Text(86,$altura+3,utf8_decode($direccion));
		$pdf->Text(147,$altura+3,utf8_decode($poblacion));
		$pdf->Text(183,$altura+3,$pos['codigoPostalDestino']);
		$pdf->Text(194,$altura+3,$pos['rembolso']);
		$pdf->Text(207,$altura+3,$pos['bultos']);
		$pdf->Text(215,$altura+3,$pos['peso']);
		$pdf->Text(228,$altura+3,$pos['codigoDepartamento']);
		$pdf->Text(236,$altura+3,$pos['retorno']);
		$pdf->Text(244,$altura+3,$pos['referencia']);
		$pdf->Text(280,$altura+3,$pos['portes']);
		
			
		$altura=$altura+4;
	
		$alb=$alb+1;
		
		$totalAlb=$totalAlb+1;
		$totalReemb=$totalReemb+$pos['rembolso'];
		$totalBul=$totalBul+$pos['bultos'];
		$totalPeso=$totalPeso+$pos['peso'];
	}
	
	$pdf->Rect(193,$altura,13,4);
	$pdf->Rect(206,$altura,8,4);
	$pdf->Rect(214,$altura,13,4);
	$pdf->Rect(227,$altura,60,4);
	
	$pdf->Text(194,$altura+3,$totalReemb);
	$pdf->Text(207,$altura+3,$totalBul);
	$pdf->Text(215,$altura+3,$totalPeso);
	$pdf->Text(228,$altura+3,'Total Albaranes: '.$totalAlb);
	
	$pdf->Output();
}
?> 