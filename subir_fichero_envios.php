<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$tipoPlantilla = $_SESSION["tipoPlantilla"];

$respuesta = array();

$ficherotmp = $_FILES['importar_envio_fichero']['tmp_name'];


if($tipoPlantilla=="Texto" || $tipoPlantilla == "tabulador")
	$ext = "txt";
else if($tipoPlantilla=="Excel")
	$ext = "xls";
else if($tipoPlantilla=="CSV")
	$ext = "csv";


//../myImpackta/ficherosImportacion/
if(copy($ficherotmp, "../myImpackta/ficherosImportacion/".$idCliente.".".$ext))
{
	array_push($respuesta, true);
	array_push($respuesta, $idCliente.".".$ext);
}
else
{
	array_push($respuesta, false);
}


echo json_encode($respuesta);
?>