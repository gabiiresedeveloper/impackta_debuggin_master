<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"]; 

$array = [];

$indice = 1;

$consulta = "SELECT ce.nombre,
       COUNT(dhe.idEtiqueta)
FROM `clientesetiquetas` ce
     LEFT JOIN `direccioneshabitualesetiquetas` dhe on ce.idEtiqueta =
      dhe.idEtiqueta
WHERE ce.`idCliente` = '".$idCliente."'
GROUP BY 1";



$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{
	$arr = [];
	$total = $pos[1];
	$nombre = $pos[0];
	array_push($arr, $nombre);
	array_push($arr, $total);
	array_push($array, $arr);	
}



echo json_encode($array);
?>