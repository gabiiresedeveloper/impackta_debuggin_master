<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];

$idFollow=$_POST['idFollowUp'];
$direccion=$_POST['direccion'];
$posicion=$_POST['posicion'];
$newPosicion = $posicion;

if($direccion=="subir")
	$newPosicion = $newPosicion - 1;
	
if($direccion=="bajar")
	$newPosicion = $newPosicion + 1;


$consulta="UPDATE followupsms SET posicion='$posicion' WHERE idCliente='$idCliente' AND posicion='$newPosicion'";

echo $consulta."\n";

$result = mysqli_query($link,$consulta);

$consulta="UPDATE followupsms SET posicion='$newPosicion' WHERE idFollowUp='$idFollow'";

echo $consulta;

$result = mysqli_query($link,$consulta);
?>