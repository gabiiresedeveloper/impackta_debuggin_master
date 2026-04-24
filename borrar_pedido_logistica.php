<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idLogisticaSalida = $_POST["salida"];

$respuesta = array();


$consulta="SELECT estado FROM logisticasalidas WHERE idLogisticaSalida='$idLogisticaSalida' AND estado='PENDIENTE'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{	
	array_push($respuesta, true);
	
	$actualizarWidget="DELETE FROM logisticasalidas WHERE idLogisticaSalida='$idLogisticaSalida'";
	$result = mysqli_query($link,$actualizarWidget);
}
else
{
	array_push($respuesta, false);
}


echo json_encode($respuesta);
?>