<?php
include('connect.php');
	
$age = array();

$consulta="SELECT idAgencia, idRuta, nombre, direccion, poblacion, codigoPostal, telefono, email, longitud, latitud FROM agencias";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($age, $pos);
}

echo json_encode($age);
?>