<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idSalida = $_POST["file_nueva_salida_id"];


$salidas = explode(";", $idSalida);


$adjunto = $_FILES['file_nueva_salida']['name'];
$adjuntotmp = $_FILES['file_nueva_salida']['tmp_name'];


$extension = explode(".", $adjunto);
$ext = $extension[count($extension)-1];


for($i=0;$i<count($salidas);$i++)
{
	$id = $salidas[$i];
		
	copy($adjuntotmp, "../myImpackta/salidas/".$id.".".$ext);
		
	$actualizarWidget="UPDATE logisticasalidas SET adjunto='$id.$ext' WHERE idLogisticaSalida='$id'";
	$result = mysqli_query($link,$actualizarWidget);	
}
?>