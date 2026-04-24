<?php
include('connect.php');

$idCliente = $_SESSION["idCliente"];

$desde = $_POST["desde"];
$hasta = $_POST["hasta"];



$dia = substr($desde,0,2);
$mes = substr($desde,3,2);
$ano = substr($desde,6,4);

$desde=$ano."/".$mes."/".$dia;

$dia = substr($hasta,0,2);
$mes = substr($hasta,3,2);
$ano = substr($hasta,6,4);

$hasta=$ano."/".$mes."/".$dia;

$albaranes = array();
$total = 0;

$consulta="SELECT a.fecha, a.albaran, a.subalbaran, a.referencia, l.descripcion, l.total 
FROM albaranes a 
LEFT JOIN lineas_albaran l ON a.serviciocompleto=l.serviciocompleto 
WHERE a.anulado='0' AND a.inactivo='0' AND a.fecha between '".$desde."' AND '".$hasta."' AND a.idCliente='".$idCliente."' ORDER BY a.fecha";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		
	$dia = substr($pos[0],8,2);
	$mes = substr($pos[0],5,2);
	$ano = substr($pos[0],0,4);
	
	$fecha= $dia."-".$mes."-".$ano;

	$albaran = array();

	array_push($albaran, $fecha);
	array_push($albaran, $pos[1].$pos[2]);
	array_push($albaran, '<div style="float:left; max-width:130px; overflow:hidden; text-overflow: ellipsis;">'.$pos[3].'</div>');
	array_push($albaran, $pos[4]);
	array_push($albaran, '<span style="float:right">'.round($pos[5], 2) . '€</span>');
	$total += round($pos[5], 2);


	array_push($albaranes, $albaran);	
}

array_push($albaranes, $total);

echo json_encode($albaranes);