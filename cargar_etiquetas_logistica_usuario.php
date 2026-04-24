<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];

$etiquetas = array();


$consulta="SELECT lue.idEtiqueta, ce.nombre, ce.color FROM logisticausuarioetiquetas lue JOIN clientesetiquetas ce ON ce.idEtiqueta=lue.idEtiqueta WHERE lue.idUsuario='$idUsuario'";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{	
	array_push($etiquetas, $pos);
}



if(count($etiquetas)==0)
{
	$consulta="SELECT idEtiqueta, nombre, color FROM clientesetiquetas WHERE idCliente='".$idCliente."'";
	$resultDir = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_row($resultDir))
	{
		array_push($etiquetas, $pos);
	}
}

echo json_encode($etiquetas);
?>