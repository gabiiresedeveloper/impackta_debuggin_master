<?php
include('connect.php');

$selec = $_POST["selec"];

$respuesta = array();
$correcto = false;


$email = $_SESSION["codigo"];

$consulta = "SELECT codigo, password FROM clientesusuarios WHERE idCliente='$selec' AND codigo='$email'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
	$codigo = $pos[0];
	$password = $pos[1];
	
	$correcto = true;
	
	array_push($respuesta, $correcto);
	array_push($respuesta, $codigo);
	array_push($respuesta, $password);
}
else
{
	array_push($respuesta, $correcto);
}



echo json_encode($respuesta);
?>