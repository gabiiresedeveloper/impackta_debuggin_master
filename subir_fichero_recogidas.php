<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$tipoPlantilla = $_SESSION["tipoPlantillaRecogida"];

$respuesta = array();

$ficherotmp = $_FILES['importar_recogida_fichero']['tmp_name'];


if($tipoPlantilla=="Texto")
	$ext = "txt";
else if($tipoPlantilla="Excel")
	$ext = "xls";



if(copy($ficherotmp, "../myImpackta/ficherosImportacion/R".$idCliente.".".$ext))
	array_push($respuesta, true);
else
	array_push($respuesta, false);



echo json_encode($respuesta);
?>