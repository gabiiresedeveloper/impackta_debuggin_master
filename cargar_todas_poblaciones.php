<?php
include('connect.php');
	
$pob = array();

$consulta="SELECT idPoblacion, nombre, codigoPostal, idProvincia FROM poblaciones WHERE codigoPostal<>'00000'";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($pob, $pos);
}

echo json_encode($pob);
?>