<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}



$id = $_GET["id"];

$imagen = $_FILES['file_imagen_nuevo_pack']['name'];

if(!empty($imagen))
{
	$consulta="UPDATE logisticapacks SET ";
	
	
	if(!empty($imagen))
	{
		$imagentmp = $_FILES['file_imagen_nuevo_pack']['tmp_name'];
	
		$extension = explode(".", $cabecera);
		$imagenext = $extension[count($extension)-1];		
	
		$consulta=$consulta." imagen='$id.$imagenext' ";
		copy($imagentmp, "../myImpackta/img/packs/".$id.".".$imagenext);
	}	
	
	$consulta=$consulta." WHERE idPack='$id'";
	
	$result = mysqli_query($link,$consulta);
}
?>