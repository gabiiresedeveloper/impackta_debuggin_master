<?php
include('connect.php');

$idCliente = $_SESSION["idCliente"];

$facturas = array();


$consulta = "SELECT fecha, factura, total FROM facturas WHERE CODIGO_CLI='$idCliente' AND visiblecliweb='1'";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
	$dia = substr($pos[0], 8, 2);
	$mes = substr($pos[0], 5, 2);
	$ano = substr($pos[0], 0, 4);

	$fecha = $dia . "-" . $mes . "-" . $ano;

	$factura = array();

	array_push($factura, $fecha);
	array_push($factura, $pos[1]);
	array_push($factura, '<span style="float:right">'.round($pos[2], 2) . "€</span>");
	array_push($factura, '<img id="boton_mostrar_menu_individual_factura" style="cursor:pointer; float:right" onclick="mostrar_menu_factura(\'' . $pos[1] . '\', \'' . md5($pos[1]) . '\', ' . $mes . ', ' . $ano . ', event.pageY, event.pageX);" src="img/menu2.png" width="5" height="20" />');


	array_push($facturas, $factura);
}


echo json_encode($facturas);
