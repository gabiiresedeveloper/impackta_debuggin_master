<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idFollow=$_POST['idFollow'];

$fecha = date("Y/m/d");

$actualizarWidget="UPDATE followup SET intentoSpam='0', fechaIntentoSpam=NULL, activo='1' WHERE idFollowUp='$idFollow'";
$result = mysqli_query($link,$actualizarWidget);
?>