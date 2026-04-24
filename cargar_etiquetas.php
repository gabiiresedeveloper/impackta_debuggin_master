<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
    exit();
}


$idCliente = $_SESSION["idCliente"];

$etiquetas = array();

$consulta="SELECT idEtiqueta, nombre, color FROM clientesetiquetas WHERE idCliente='".$idCliente."'";

if(isset($_POST["orden"]))
	$consulta = $consulta." ORDER BY ".$_POST["orden"];

$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($etiquetas, $pos);
}

echo json_encode($etiquetas);
?>