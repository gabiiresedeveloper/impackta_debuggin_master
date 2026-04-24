<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"])) {
	exit();
}


$idCliente = $_SESSION["idCliente"];

$albaran = $_POST["albaran"];
$alb = substr($albaran, 0, 7);
$subalb = substr($albaran, 7, 3);


$respuesta = array();


$consulta = "SELECT a.transmitido, a.factura, a.codigoPostalDestino, a.fecha, a.rembolso, a.remitente, a.emailOrigen, a.destinatario, a.emailDestino, a.remitente, a.codigoPostalOrigen, 
a.poblacionOrigen, a.direccionOrigen, a.poblacionDestino, a.direccionDestino, a.grabacion, 
IFNULL((SELECT mp.idMaterialPedido FROM materialpedidos mp WHERE mp.albaran=a.albaran AND mp.subAlbaran=a.subAlbaran), IFNULL((SELECT ls.idLogisticaSalida FROM logisticasalidas ls WHERE ls.albaran=a.albaran AND ls.subAlbaran=a.subAlbaran), ''))
, a.ruta
FROM albaranes a
WHERE a.albaran='$alb' AND a.subAlbaran='$subalb' AND a.idCliente='$idCliente'";

$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
	$dia =  date("d");
	$mes =  date("m");
	$ano =  date("Y");

	$hoy = $dia + (($mes * 30) + ($ano * 365));

	$dia = substr($pos[3], 8, 2);
	$mes = substr($pos[3], 5, 2);
	$ano = substr($pos[3], 0, 4);

	$hoy = ($dia + (($mes * 30) + ($ano * 365))) - $hoy;

	if ($hoy < 0)
		$hoy = false;
	else
		$hoy = true;


	$transmitido = $pos[0];

	if (strlen($pos[2]) == 4)
		//$transmitido="N";



		if ($pos[16] != '') {
			$transmitido = "S";
		}



	array_push($respuesta, $transmitido);
	array_push($respuesta, $pos[1]);
	array_push($respuesta, $pos[2]);
	array_push($respuesta, $pos[3]);
	array_push($respuesta, $pos[4]);
	array_push($respuesta, $hoy);
	array_push($respuesta, $pos[5]);
	array_push($respuesta, $pos[6]);
	array_push($respuesta, $pos[7]);
	array_push($respuesta, $pos[8]);
	array_push($respuesta, $pos[9]);
	array_push($respuesta, $pos[10]);
	array_push($respuesta, $pos[11]);
	array_push($respuesta, $pos[12]);
	array_push($respuesta, $pos[13]);
	array_push($respuesta, $pos[14]);
	//CODIGO FRANCISCO
	//array_push($respuesta, $pos[15]); lo quito por que altera el resultado de las otras consultas.



	$consulta2 = "SELECT t.idOrigen, dho.remitente, dho.codigoPostal, dho.poblacion, dho.direccion FROM trafico t JOIN traficolineas tl ON t.idTrafico=tl.idTrafico JOIN direccioneshabitualesorigen dho ON t.idOrigen=dho.idDireccionHabitual WHERE tl.albaran='$alb' AND tl.subAlbaran='$subalb'";
	$result2 = mysqli_query($link, $consulta2);
	if ($pos2 = mysqli_fetch_array($result2)) {
		array_push($respuesta, $pos2[0]);
		array_push($respuesta, $pos2[1]);
		array_push($respuesta, $pos2[2]);
		array_push($respuesta, $pos2[3]);
		array_push($respuesta, $pos2[4]);
	} else {
		array_push($respuesta, 0);
		array_push($respuesta, "");
		array_push($respuesta, "");
		array_push($respuesta, "");
		array_push($respuesta, "");
	}
	array_push($respuesta, $pos[15]);
	array_push($respuesta, $pos[17]);
}


echo json_encode($respuesta);
