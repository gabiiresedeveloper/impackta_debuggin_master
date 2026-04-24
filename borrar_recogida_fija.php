<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}



$tipo = $_POST["tipo"];
$idTrafico = $_POST["idTrafico"];


if($tipo=="true")
{
	$actualizarWidget="DELETE FROM traficofijos WHERE idTraficoFijo='$idTrafico'";
	$result = mysqli_query($link,$actualizarWidget);
}
else
{
	$actualizarWidget="DELETE FROM traficofijostmp WHERE idTraficoFijo='$idTrafico'";
	$result = mysqli_query($link,$actualizarWidget);
}
?>