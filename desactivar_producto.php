<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$id = $_POST["id"];


$respuesta = array();
$borrar = false;


$consulta="SELECT COUNT(*) FROM logisticaentradaslineas WHERE fechaEntrada is not NULL AND idLogisticaSalida is NULL AND identificadorBulto='$id' GROUP BY identificadorBulto";
$resultDir = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($resultDir))
{
	if($pos[0]==0)
	{
		$desactivar="UPDATE logisticamateriales SET estado='I' WHERE identificadorBulto='$id'";
		$result = mysqli_query($link,$desactivar);
		
		$borrar = true;
	}
}
else
{
	$desactivar="UPDATE logisticamateriales SET estado='I' WHERE identificadorBulto='$id'";
	$result = mysqli_query($link,$desactivar);
		
	$borrar = true;
}

array_push($respuesta, $borrar);


echo json_encode($respuesta);
?>