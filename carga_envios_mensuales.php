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
$fechaStr = strtotime($fecha);
//- 1 MES FORMATO STR
$dias = date('d');
$dias--;
$fechaIniStr = strtotime('-'. $dias .'day', strtotime($fecha));
$fechaCurrentStr = $fechaIniStr;

//EN FORMATO FECHA
$fechaIni = date('Y-m-d', $fechaIniStr);
$fechaCurrent = $fechaIni;

$totalEnvios = 0;
$consulta = "SELECT COUNT(*)
FROM `albaranes` a
WHERE a.idCliente = '" . $idCliente . "' AND
      a.fecha >= '" . $fechaIni . "' AND a.anulado='0' AND a.inactivo='0' AND  tipo in('E','Y','P')";



if ($_SESSION["enviosGrupo"] == "1")
    $consulta = $consulta . " AND a.idUsuario IN(SELECT idUsuario FROM clientesusuariosgrupos WHERE idGrupo='" . $_SESSION["idGrupo"] . "') ";
else if ($_SESSION["enviosUsuario"] == 1)
    $consulta = $consulta . " AND a.idUsuario='" . $_SESSION["idUsuario"] . "'";

$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $totalEnvios = $pos[0];
}




echo json_encode($totalEnvios);
?>