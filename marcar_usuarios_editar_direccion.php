<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idDireccion = $_POST["idDireccion"];
$respuesta = array();
	
$consulta="SELECT idUsuario FROM direccioneshabitualesusuarios WHERE idDireccionHabitual='$idDireccion'";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{
	array_push($respuesta, $pos[0]);
}

echo json_encode($respuesta);
?>