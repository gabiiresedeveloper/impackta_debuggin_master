<?php
include('connect.php');


if (!isset($_SESSION["idUsuario"]))
{
	exit();
}

$idCliente = $_SESSION["idCliente"]; 

$array = [];

//HOY
$fecha = date('Y-m-d');
//HOY FORMATO STR
$fechaStr = strtotime ($fecha);
//- 1 MES FORMATO STR
$dias = date('d');
$dias--;
$fechaIniStr = strtotime('-'. $dias .'day', strtotime($fecha));
//$fechaIniStr = strtotime ('-1 month' ,strtotime ($fecha));
$fechaCurrentStr = $fechaIniStr;

//EN FORMATO FECHA
$fechaIni = date ( 'Y-m-d' , $fechaIniStr);
$fechaCurrent = $fechaIni;

$totalEnvios = "0";
$consulta = "SELECT COUNT(*)
FROM `recogidas` r
WHERE r.idCliente = '".$idCliente."' AND
      r.fecha >= '".$fechaIni."' AND r.anulado='0'";
	  
	  
if($_SESSION["enviosGrupo"]=="1")
	$consulta = $consulta." AND r.idUsuario IN(SELECT idUsuario FROM clientesusuariosgrupos WHERE idGrupo='".$_SESSION["idGrupo"]."') ";
else if($_SESSION["enviosUsuario"]==1)
	$consulta = $consulta." AND r.idUsuario='".$_SESSION["idUsuario"]."'";
	
	
    
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{
	$totalEnvios = $pos[0];
}

echo json_encode($totalEnvios);
?>