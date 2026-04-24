<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$web = $_POST["web"];
$idSector = $_POST["sector"];


$consulta="UPDATE clientes SET web='$web', fechaModificacion=CURRENT_TIMESTAMP(), ";

if($idSector==0)
	$consulta = $consulta." idSector=NULL";
else
	$consulta = $consulta." idSector='$idSector'";


$consulta = $consulta." WHERE idCliente='$idCliente'";
$result = mysqli_query($link,$consulta);

$_SESSION["web"] = $web;
$_SESSION["sector"] = $idSector;
?>