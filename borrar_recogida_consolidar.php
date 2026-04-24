<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$recogida = $_POST["recogida"];
	
		
$borrarAlbaran="DELETE FROM recogidaserror WHERE idRecogida='$recogida'";
$resultBorAlb = mysqli_query($link,$borrarAlbaran);
		
?>