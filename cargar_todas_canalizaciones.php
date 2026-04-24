<?php
include('connect.php');

//ini_set('memory_limit', '-1');

$can = array();

$consulta="SELECT idPoblacion, idRuta, idAgencia, idZona, kms, admite830 FROM canalizaciones where idruta in('4','6','7')";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($can, $pos);
}

echo json_encode($can);
?>