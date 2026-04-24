<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$estado = $_POST["estado"];

$texto = array();


//ALERTAS
$consulta="SELECT texto FROM estados WHERE idEstado='".$estado."'";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{	
	array_push($texto, $pos[0]);
}


echo json_encode($texto);
?>
