<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idUsuario = $_SESSION["idUsuario"];
	
$adjunto = $_FILES['imagen_avatar']['name'];
$adjuntotmp = $_FILES['imagen_avatar']['tmp_name'];


$extension = explode(".", $adjunto);
$ext = $extension[count($extension)-1];
	
$respuesta = array();					

if (!copy($adjuntotmp, "../myImpackta/img/fotoPerfil/".$idUsuario.".".$ext)) {
	array_push($respuesta, false);
}
else
{
	$actualizarWidget="UPDATE clientesusuarios SET fotoPerfil='".$idUsuario.".".$ext."' WHERE idUsuario='$idUsuario'";
	$result = mysqli_query($link,$actualizarWidget);
	array_push($respuesta, true);
}

$_SESSION["fotoPerfil"] = "https://www.impackta.com/myImpackta/img/fotoPerfil/".$idUsuario.".".$ext."?ver=".rand();

echo json_encode($respuesta);
?>