<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idUsuario = $_SESSION["idUsuario"];
	
$adjunto = $_FILES['imagen_cabecera']['name'];
$adjuntotmp = $_FILES['imagen_cabecera']['tmp_name'];


$extension = explode(".", $adjunto);
$ext = $extension[count($extension)-1];
	
$respuesta = array();					

if (!copy($adjuntotmp, "../myImpackta/img/imagenPerfil/".$idUsuario.".".$ext)) {
	array_push($respuesta, false);
}
else
{
	$actualizarWidget="UPDATE clientesusuarios SET imagenPerfil='".$idUsuario.".".$ext."' WHERE idUsuario='$idUsuario'";
	$result = mysqli_query($link,$actualizarWidget);
	array_push($respuesta, true);
}

$_SESSION["imagenPerfil"] = $idUsuario.".".$ext;

echo json_encode($respuesta);
?>