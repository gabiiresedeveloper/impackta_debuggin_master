<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$albaran = $_POST["albaran"];

$alb = substr($albaran,0,7);
$subalb = substr($albaran,7,3);
		
		
$borrarAlbaran="DELETE FROM albaraneserror WHERE albaran='$alb' AND subAlbaran='$subalb'";
$resultBorAlb = mysqli_query($link,$borrarAlbaran);
		
?>