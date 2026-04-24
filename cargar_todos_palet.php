<?php
include('connect.php');
	
$age = array();

$consulta="SELECT idruta, alto, ancho, largo, peso, nombre, siglas, internacional FROM palets";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($age, $pos);
}

echo json_encode($age);
?>