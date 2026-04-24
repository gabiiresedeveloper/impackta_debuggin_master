<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}



$id = $_GET["id"];

$imagen = $_FILES['file_imagen_producto']['name'];
$adjunto = $_FILES['file_adjunto_producto']['name'];

if(!empty($imagen) || !empty($adjunto))
{
	$consulta="UPDATE logisticamateriales SET ";
	
	
	if(!empty($imagen))
	{
		$imagentmp = $_FILES['file_imagen_producto']['tmp_name'];
	
		$extension = explode(".", $imagen);
		$imagenext = $extension[count($extension)-1];		
	
		$consulta=$consulta." imagen='$id.$imagenext' ";
		copy($imagentmp, "../myImpackta/img/producto/".$id.".".$imagenext);
	}	
	
	
	
	if(!empty($adjunto))
	{
		$adjuntotmp = $_FILES['file_adjunto_producto']['tmp_name'];
	
		$extension = explode(".", $adjunto);
		$adjuntoext = $extension[count($extension)-1];	
		
		if(!empty($imagen))	
			$consulta=$consulta.",";
	
		$consulta=$consulta." adjunto='$id.$adjuntoext' ";
		copy($adjuntotmp, "../myImpackta/adjunto/producto/".$id.".".$adjuntoext);
	}	
	
	$consulta=$consulta." WHERE identificadorBulto='$id'";
	
	$result = mysqli_query($link,$consulta);
}
?>