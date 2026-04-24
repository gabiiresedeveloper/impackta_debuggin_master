<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idUsuario = $_POST["idUsuario"];

$etiquetas = array();

$consulta="SELECT ce.idEtiqueta, ce.nombre, ce.color FROM clientesetiquetas ce JOIN logisticausuarioetiquetas lue ON ce.idEtiqueta=lue.idEtiqueta WHERE lue.idUsuario='".$idUsuario."'";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($etiquetas, $pos);
}

echo json_encode($etiquetas);
?>