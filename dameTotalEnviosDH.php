<?php
include('connect.php');
error_reporting(0);

$total = 0;

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"]; 

$array_meses = ["","Ene", "Feb", "Mar", "Abr","May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];

$array = [];

//HOY
$fecha = date('Y-m-d');
//HOY FORMATO STR
$fechaStr = strtotime ($fecha);
//- 1 MES FORMATO STR
$fechaIniStr = strtotime ('-1 month' ,strtotime ($fecha));
$fechaCurrentStr = $fechaIniStr;
//EN FORMATO FECHA
$fechaIni = date ( 'Y-m-d' , $fechaIniStr);
$fechaCurrent = $fechaIni;
$indice = 1;


$consulta = "SELECT  count(*),
a.fecha       
FROM albaranes a
WHERE a.fecha BETWEEN '".$fechaIni."' AND
'".$fecha."' AND
a.idCliente = '".$idCliente."' AND
a.idDireccionHabitual IS NOT NULL 
group by a.fecha";
//var_dump($consulta);

$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{
	array_push($array, $pos);
}

//var_dump($array);
$indice = 0;
$newArray = [];
$num = 0;
while ($fechaCurrentStr <= $fechaStr){
	$fechaDo = $array[$indice][1];
	$totalDo = $array[$indice][0];
	//var_dump($fechaDo);
	if ($fechaDo == $fechaCurrent) {
		$indice++;
		$tempArray = [];
		$fechatemp1 = date('m',$fechaCurrentStr);
		$fechatemp11 = date('d',$fechaCurrentStr);
		$fechaCurrentStr = strtotime ('+1 day' ,strtotime ($fechaCurrent));
		array_push($tempArray, $fechatemp11." ".$array_meses[intval($fechatemp1)]);
		array_push($tempArray, $totalDo);
		array_push($newArray, $tempArray);
	}
	else{
		$tempArray = [];
		$fechatemp1 = date('m',$fechaCurrentStr);
		$fechatemp11 = date('d',$fechaCurrentStr);
		array_push($tempArray, $fechatemp11." ".$array_meses[intval($fechatemp1)]);
		array_push($tempArray, "0");
		array_push($newArray, $tempArray);
		$fechaCurrentStr = strtotime ('+1 day' ,strtotime ($fechaCurrent));
	}
	$fechaCurrent = date ( 'Y-m-d' , $fechaCurrentStr);
	
}

echo json_encode($newArray);
?>