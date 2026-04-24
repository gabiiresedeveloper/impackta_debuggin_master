<?php
include('connect.php');


if (!isset($_SESSION["idUsuario"]))
{
    exit();
}


$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];

	
$respuesta = array();

if($idCliente=='17170' && $idUsuario!='24')
{
	$fechaRecogida = date("Y/m/d");
	
	$consulta = "SELECT COUNT(*) FROM recogidas WHERE idUsuario='$idUsuario' AND fechaSolicitud='$fechaRecogida' AND anulado='0'";
	$resultDir = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_row($resultDir))
	{
		array_push($respuesta, $pos[0]);
	}
	else
	{
		array_push($respuesta, 0);
	}
	
	array_push($respuesta, $consulta);
}
else
{
	array_push($respuesta, 0);
}

echo json_encode($respuesta);
?>