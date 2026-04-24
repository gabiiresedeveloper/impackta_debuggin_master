<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];
$idDireccion = $_POST["idDireccion"];

if($_SESSION["contactosUsuarios"]=="1")
	$actualizarWidget="DELETE FROM direccioneshabitualesusuarios WHERE idDireccionHabitual='$idDireccion' AND idUsuario='$idUsuario'";
else
	$actualizarWidget="DELETE FROM direccioneshabituales WHERE idDireccionHabitual='$idDireccion'";
	
	
$result = mysqli_query($link,$actualizarWidget);
?>