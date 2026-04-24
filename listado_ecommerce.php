<?php include('connect.php');
if ($_SESSION["idUsuario"] == false) {
	header("Location: index.php");
}

include('pdf/fpdf.php');

$idCliente = $_SESSION["idCliente"];
$nombreCliente = $_SESSION["nombreCliente"];
$datos = json_decode($_POST["datos"], true);


$alb = 1;
$altura = 21;
$max = 18;
$totalAlb = 0;

$pdf = new FPDF('L', 'mm', 'A4');

for ($x = 0; $x < count($datos); $x++) {
	if ($alb == 1 || $alb == $max) {
		$alb = 1;
		$pdf->AddPage();
		$pdf->SetFont('Courier', '', 25);
		$pdf->Text(120, 12, 'LISTADO');

		$pdf->SetFont('Courier', '', 8);
		$pdf->Text(10, 10, 'Cliente: ' . $idCliente . " - " . utf8_decode($nombreCliente));

		$pdf->Rect(11, 17, 44, 4);
		$pdf->Text(12, 20, 'Tienda');
		$pdf->Rect(55, 17, 20, 4);
		$pdf->Text(56, 20, 'Pedido');
		$pdf->Rect(75, 17, 20, 4);
		$pdf->Text(76, 20, 'Fecha');
		$pdf->Rect(95, 17, 50, 4);
		$pdf->Text(96, 20, 'Destinatario');
		$pdf->Rect(145, 17, 16, 4);
		$pdf->Text(146, 20, 'Pais');
		$pdf->Rect(161, 17, 14, 4);
		$pdf->Text(162, 20, 'Pago');
		$pdf->Rect(175, 17, 20, 4);
		$pdf->Text(176, 20, 'Estado');
		$pdf->Rect(195, 17, 25, 4);
		$pdf->Text(196, 20, 'Alb.Impackta');
		$pdf->Rect(220, 17, 25, 4);
		$pdf->Text(221, 20, 'Alb.GLS');
		$pdf->Rect(245, 17, 20, 4);
		$pdf->Text(246, 20, 'Parcel N');
		$pdf->Rect(265, 17, 25, 4);
		$pdf->Text(266, 20, 'Seguimiento');

		$altura = 21;
	}

	$pdf->Rect(11, $altura, 44, 10);
	$pdf->Rect(55, $altura, 20, 10);
	$pdf->Rect(75, $altura, 20, 10);
	$pdf->Rect(95, $altura, 50, 10);
	$pdf->Rect(145, $altura, 16, 10);
	$pdf->Rect(161, $altura, 14, 10);
	$pdf->Rect(175, $altura, 20, 10);
	$pdf->Rect(195, $altura, 25, 10);
	$pdf->Rect(220, $altura, 25, 10);
	$pdf->Rect(245, $altura, 20, 10);
	$pdf->Rect(265, $altura, 25, 10);

	$nomTienda = partirFrase(utf8_decode($datos[$x][24]), 21);
	$pedidoTienda = partirPorChar(utf8_decode($datos[$x][20]), 11);
	$pdf->Image('img/' . $datos[$x][21] . "_mini.png", 12, $altura + 2, 7, 7);
	$pdf->Text(12, $altura + 3, "    " . $nomTienda[0]);
	$pdf->Text(12, $altura + 6, "    " . $nomTienda[1]);
	$pdf->Text(56, $altura + 3, $pedidoTienda[0]);
	if (isset($pedidoTienda[1])) {
		$pdf->Text(56, $altura + 6, $pedidoTienda[1]);
	}
	$pdf->Text(76, $altura + 3, utf8_decode(explode(" ", $datos[$x][3])[0]));
	$pdf->Text(96, $altura + 3, utf8_decode($datos[$x][4]));
	$pdf->Text(146, $altura + 3, utf8_decode($datos[$x][10]));
	$pdf->Text(162, $altura + 3, utf8_decode($datos[$x][12]));
	$estado = explode("</div>", $datos[$x][13])[0];
	$estado = explode(">", $estado)[1];
	$tiendaEstado = partirPorChar($estado, 11);
	for ($xx = 0; $xx < count($tiendaEstado); $xx++) {
		$pdf->Text(176, $altura + 3 + ($xx*2), utf8_decode($tiendaEstado[$xx]));
	}
	$pdf->Text(196, $altura + 3, utf8_decode($datos[$x][14]));
	$pdf->Text(221, $altura + 3, utf8_decode($datos[$x][15]));
	$pdf->Text(246, $altura + 3, utf8_decode($datos[$x][16]));
	$pdf->Text(266, $altura + 3, utf8_decode($datos[$x][17]));

	$altura = $altura + 10;
	$alb = $alb + 1;
	$totalAlb = $totalAlb + 1;
}
$pdf->Rect(227, $altura, 60, 4);
$pdf->Text(228, $altura + 3, 'Total Albaranes: ' . $totalAlb);

$nomm = rand(1000, 999999);
ob_start();
$pdf->Output($idCliente . $nomm . ".pdf", 'I');
$pdfData = ob_get_contents();
ob_end_clean();

$data = "data: application/pdf;base64," . base64_encode($pdfData);
$opResult = array("dato" => $data);

header("Content-type: application/json; charset=utf-8");
echo json_encode($opResult);

function partirFrase($str, $maxLength, $separador = " ")
{
	$array = [];
	//1 trozo
	$trozo = substr($str, 0, $maxLength);
	$trozo2 = "";
	if (substr($trozo, -1) == $separador) {
		array_push($array, $trozo);
	} else {
		$index = -1;
		$char = "";
		while ($char != $separador || strlen($str) - $index < 0) {
			$index--;
			$char = substr($trozo, $index, 1);
		}
		$trozo = substr($trozo, 0, $index);
		$trozo2 = substr($str, strlen($trozo) + 1);
		array_push($array, $trozo);
	}

	//2 trozo
	if (strlen($trozo2) >= $maxLength) {
		$trozo2 = substr($trozo2, 0, $maxLength);
		array_push($array, $trozo2);

		// if (substr($trozo2, -1) == " ") {
		// 	array_push($array, $trozo2);
		// } else {
		// 	$index = -1;
		// 	$char = "";
		// 	while ($char != " " || strlen($str) - $index < 0) {
		// 		$index--;
		// 		$char = substr($trozo, $index, 1);
		// 	}
		// 	$trozo = substr($str, 0, $index);
		// 	array_push($array, $trozo);
		// }
	} else {
		array_push($array, $trozo2);
	}

	return $array;
}

function partirPorChar($str, $maxLength)
{
	$array = [];
	//1 trozo
	$max = strlen($str);
	$contador = 0;
	while ($contador < $max) {
		$trozo = substr($str, $contador, $maxLength);
		array_push($array, $trozo);
		$contador += strlen($trozo);
	}
	return $array;
}
