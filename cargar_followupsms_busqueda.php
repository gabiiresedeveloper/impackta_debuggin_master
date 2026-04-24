<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$respuesta = array();

$consulta="SELECT f.nombre FROM followupsms f WHERE f.idCliente='$idCliente' AND f.activo='1'";	
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{	
	array_push($respuesta, $pos[0]);		
}

echo json_encode($respuesta);
?>