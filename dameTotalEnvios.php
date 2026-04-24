<?php
include('connect.php');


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


$consulta = "
SELECT 
a.fecha, count(*)
FROM albaranes a
WHERE a.fecha BETWEEN '".$fechaIni."' AND
'".$fecha."' AND
a.idCliente = '".$idCliente."'  AND a.tipo='E' AND a.anulado='0' AND a.inactivo='0'
GROUP by 
a.fecha";

$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{
	$arr = [];
	array_push($arr, $pos[0]);
	array_push($arr, $pos[1]);

	array_push($array, $arr);
}

$indice = 0;
$newArray = [];
$num = 0;
while ($fechaCurrentStr <= $fechaStr){
	if ($indice > count($array)-1) {
		$fechaDo = 0;
		$totalDo = 0;
	}else{
		$fechaDo = $array[$indice][0];
		$totalDo = $array[$indice][1];
	}
	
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


// $idCliente = $_SESSION["idCliente"]; 

// $array_meses = ["","Ene", "Feb", "Mar", "Abr","May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];

// $array = [];

// //HOY
// $fecha = date('Y-m-j');
// //HOY FORMATO STR
// $fechaStr = strtotime ($fecha);
// //- 1 MES FORMATO STR
// $fechaIniStr = strtotime ('-1 month' ,strtotime ($fecha));
// $fechaCurrentStr = $fechaIniStr;
// //EN FORMATO FECHA
// $fechaIni = date ( 'Y/m/d' , $fechaIniStr);
// $fechaCurrent = $fechaIni;
// $indice = 1;

// do {
// 	$consulta = "SELECT 
// 	COUNT(*)
// 	FROM albaranes a 
// 	WHERE a.fecha ='".$fechaCurrent."' and
// 	a.idCliente = '".$idCliente."'";

// 	$result = mysqli_query($link,$consulta);
// 	while ($pos = mysqli_fetch_array($result))
// 	{
// 		$total = $pos[0];
// 	}
// 	if ($indice == 1) {
// 		$arr = [];
// 		array_push($arr, $total);
// 		$fechatemp1 = date('m',$fechaCurrentStr);
// 		$fechatemp11 = date('d',$fechaCurrentStr);
// 		array_push($arr, $fechatemp11. " ".$array_meses[intval($fechatemp1)]);

// 		array_push($array, $arr);
// 	}else{
// 		// if ($indice%7 == 0) {
// 			$arr = [];
// 			array_push($arr, $total);
// 			$fechatemp1 = date('m',$fechaCurrentStr);
// 			$fechatemp11 = date('d',$fechaCurrentStr);
// 			array_push($arr, $fechatemp11. " ".$array_meses[intval($fechatemp1)]);

// 			array_push($array, $arr);
// 		// }else{
// 		// 	$arr = [];
// 		// 	array_push($arr, $total);
// 		// 	array_push($arr, "");

// 		// 	array_push($array, $arr);
// 		// }
// 	}		

// 	$indice++;

// 	$fechaCurrentStr = strtotime ('+1 day' ,strtotime ($fechaCurrent));
// 	$fechaCurrent = date ( 'Y/m/d' , $fechaCurrentStr);	

// } while ($fechaCurrentStr < $fechaStr);

// $fechatemp1 = date('m',$fechaStr);
// $fechatemp11 = date('d',$fechaStr);
// $array[count($array)-1][1] = $fechatemp11." ".$array_meses[intval($fechatemp1)];

echo json_encode($newArray);
?>