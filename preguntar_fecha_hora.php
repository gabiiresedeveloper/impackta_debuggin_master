<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
    exit();
}

$fecha = array();

$consulta="SELECT now()";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{	
	$dia = substr($pos[0],8,2);
	$mes = substr($pos[0],5,2);
	$ano = substr($pos[0],0,4);
	$hora = substr($pos[0],11,2);
	$minuto = substr($pos[0],14,2);
	
	
	array_push($fecha, $dia);
	array_push($fecha, $mes);
	array_push($fecha, $ano);
	array_push($fecha, $hora);
	array_push($fecha, $minuto);
}

echo json_encode($fecha);
?>
