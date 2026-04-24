<?php

include('connect.php');


$idCliente = $_SESSION["idCliente"];

$temp = [];

if($idCliente == "50047" || $idCliente == "50051" || $idCliente == "50048" || $idCliente == "50041")
{
	$temp2 = [];
	array_push($temp2, "ESPAÑA");
	
	$temp3 = [];
	array_push($temp3, "PORTUGAL");
	
	$temp4 = [];
	array_push($temp4, "ANDORRA");
	
	array_push($temp, $temp2);
	array_push($temp, $temp3);
	array_push($temp, $temp4);
}
else
{
	$consulta = "select distinct (upper( pai.`nombre`))
	from `paisesinternacional` pai";	
	$resultDir = mysqli_query($link, $consulta);
	while ($pos = mysqli_fetch_row($resultDir)) {
		array_push($temp, $pos);
	}
}


echo json_encode($temp);
