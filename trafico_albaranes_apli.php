<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idTrafico = $_POST["idTrafico"];

$albaranes = array();

$consulta="SELECT a.serviciocompleto FROM traficolineas tl JOIN albaranes a ON tl.albaran=a.albaran AND tl.subAlbaran=a.subAlbaran AND tl.idTrafico='$idTrafico'";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($albaranes, $pos[0]);
}

echo json_encode($albaranes);
?>