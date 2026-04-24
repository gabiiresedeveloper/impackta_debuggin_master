<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$id = $_POST["id"];
$motivo = trim($_POST["motivo"]);
$desde = $_POST["desde"];
$hasta = $_POST["hasta"];
$unidades = $_POST["unidades"];


$dia = substr($desde, 0, 2);
$mes = substr($desde, 3, 2);
$ano = substr($desde, 6, 4);


$desde = $ano."/".$mes."/".$dia;


$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);


$hasta = $ano."/".$mes."/".$dia;


$motivo = str_replace("'", "''", $motivo);




$consulta = 'SELECT DATE_FORMAT(NOW(), "%Y/%m/%d")';
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result))
{
	$fechaActual = $pos[0];
	$bloqueado = "0";
	
	if($fechaActual==$desde)
	{
		$bloqueado = "1";
	}
	
	
	$consulta="UPDATE logisticamateriales SET bloqueado='$bloqueado', motivoBloqueo='$motivo', fechaBloqueo='$desde', fechaDesbloqueo='$hasta', unidadesBloqueo='$unidades' WHERE identificadorBulto='$id' ";
	$result = mysqli_query($link,$consulta);
}
?>