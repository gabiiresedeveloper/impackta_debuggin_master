<?php include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idCliente=$_SESSION["idCliente"];
$nombreCliente=$_SESSION["nombreCliente"];
	
$desde = $_GET["desde"];
$hasta = $_GET["hasta"];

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
$max=45;

$totalAlb=0;
$totalReemb=0;
$totalBul=0;
$totalPeso=0;


//CAPTURO TODAS LAS RECOGIDAS QUE TIENE EL CLIENTE
$consulta="SELECT idRecogida, fecha, horaMinima, horaMaxima, fechaSolicitud, remitente, poblacionOrigen, destinatario, poblacionDestino, referencia, codigoDepartamento FROM recogidas WHERE idCliente='$idCliente'";


$consulta = $consulta." AND fechaSolicitud>='$desdeBuscar' AND fechaSolicitud<='$hastaBuscar'";

$numAlb = 0;

$contador="SELECT COUNT(*) FROM recogidas WHERE idCliente='$idCliente'".$consulta;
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
  text: "No tiene recogidas para crear un listado"});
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
		$idRecogida = $pos['idRecogida'];
		
		$fecha = $pos['fecha'];
		$horaMinima = $pos['horaMinima'];
		$horaMaxima = $pos['horaMaxima'];
		$fechaSolicitud = $pos['fechaSolicitud'];
		
		$remitente = $pos['remitente'];
		$poblacionOrigen = $pos['poblacionOrigen'];
		
		$destinatario=$pos['destinatario'];
		$poblacionDestino=$pos['poblacionDestino'];
		
		$referencia=$pos['referencia'];
		$codigoDepartamento=$pos['codigoDepartamento'];
	
		$remitente=substr($remitente, 0, 20);
		$poblacionOrigen=substr($poblacionOrigen, 0, 20);	
		
		$destinatario=substr($destinatario, 0, 20);
		$poblacionDestino=substr($poblacionDestino, 0, 20);	
		
		
		$dia = substr($fecha, 8, 2);
		$mes = substr($fecha, 5, 2);
		$ano = substr($fecha, 2, 2);
		$fecha = $dia."/".$mes."/".$ano." de ".$horaMinima." a ".$horaMaxima;
		
		$dia = substr($fechaSolicitud, 8, 2);
		$mes = substr($fechaSolicitud, 5, 2);
		$ano = substr($fechaSolicitud, 2, 2);
		$fechaSolicitud = $dia."/".$mes."/".$ano;
		
		
		
		if($alb==1 || $alb==$max)
		{
			$alb=1;
			$pdf->AddPage(); 
			$pdf->SetFont('Courier','',25); 
			$pdf->Text(120,12,'LISTADO RECOGIDAS');
			
			$pdf->SetFont('Courier','',9); 
			$pdf->Text(10,10,'Cliente: '.$idCliente." - ".utf8_decode($nombreCliente));
			
			$pdf->Rect(10,17,23,4);
			$pdf->Text(11,20,' RECOGIDA');
			$pdf->Rect(33,17,50,4);
			$pdf->Text(34,20,'           FECHA');
			$pdf->Rect(83,17,20,4);
			$pdf->Text(84,20,'PEDIDA EL');
			$pdf->Rect(103,17,40,4);
			$pdf->Text(104,20,'     RECOGER EN');
			$pdf->Rect(143,17,40,4);
			$pdf->Text(144,20,' POBLACION RECOGIDA');
			$pdf->Rect(183,17,40,4);
			$pdf->Text(184,20,'    ENTREGAR EN');
			$pdf->Rect(223,17,40,4);
			$pdf->Text(224,20,' POBLACION ENTREGA');
			$pdf->Rect(263,17,24,4);
			$pdf->Text(264,20,'    DPT.');
			
			
			$altura=21;
		}
		
		$pdf->Rect(10,$altura,23,4);
		$pdf->Rect(33,$altura,50,4);
		$pdf->Rect(83,$altura,20,4);
		$pdf->Rect(103,$altura,40,4);
		$pdf->Rect(143,$altura,40,4);
		$pdf->Rect(183,$altura,40,4);
		$pdf->Rect(223,$altura,40,4);
		$pdf->Rect(263,$altura,24,4);

		
		
		$pdf->Text(11,$altura+3,$idRecogida);
		$pdf->Text(34,$altura+3,$fecha);
		$pdf->Text(84,$altura+3,$fechaSolicitud);
		$pdf->Text(104,$altura+3,utf8_decode($remitente));
		$pdf->Text(144,$altura+3,utf8_decode($poblacionOrigen));
		$pdf->Text(184,$altura+3,utf8_decode($destinatario));
		$pdf->Text(224,$altura+3,utf8_decode($poblacionDestino));
		$pdf->Text(264,$altura+3,$codigoDepartamento);
		
			
		$altura=$altura+4;
	
		$alb=$alb+1;
	}
		
	$pdf->Output();
}
?> 