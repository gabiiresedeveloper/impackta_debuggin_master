<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$id = $_POST["id"];


$borrarAlbaran="UPDATE logisticapacks SET anulado='1' WHERE idPack='$id'";
$resultBorAlb = mysqli_query($link,$borrarAlbaran);

?>