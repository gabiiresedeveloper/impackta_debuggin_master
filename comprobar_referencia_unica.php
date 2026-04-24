<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$referencia = $_POST["referencia"];

$respuesta = array();


$consulta="SELECT referencia, albaran, subAlbaran FROM albaranes WHERE referencia='$referencia' AND anulado='0' AND idCliente='$idCliente'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{		
	array_push($respuesta, true);
	array_push($respuesta, $pos[1]);
	array_push($respuesta, $pos[2]);
}
else
{
	array_push($respuesta, false);
	array_push($respuesta, "");
	array_push($respuesta, "");
}


echo json_encode($respuesta);
?>