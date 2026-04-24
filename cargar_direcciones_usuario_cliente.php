<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idUsuario = $_POST["idUsuario"];

$direcciones = array();

$consulta="SELECT idDireccionHabitual FROM direccioneshabitualesusuarios WHERE idUsuario='".$idUsuario."'";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($direcciones, $pos[0]);
}

echo json_encode($direcciones);
?>