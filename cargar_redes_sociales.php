<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$redes = array();

$consulta="SELECT idRedSocial, nombre, icono, iconoBlanco, iconoNegro FROM followupredessociales";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($redes, $pos);
}

echo json_encode($redes);
?>