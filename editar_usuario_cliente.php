<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$idUsuario = $_POST["idUsuario"];

$permisoEnvios = $_POST["permisoEnvios"];
$permisoRecogidas = $_POST["permisoRecogidas"];

$tipoUsuario = $_POST["tipoUsuario"];

$etiquetas = json_decode($_POST["etiquetas"], true);
$direccioneshabituales = json_decode($_POST["direccioneshabituales"], true);




if($permisoEnvios=="true")
	$permisoEnvios="S";
else
	$permisoEnvios="N";
	

if($permisoRecogidas=="true")
	$permisoRecogidas="S";
else
	$permisoRecogidas="N";



$actualizarWidget="UPDATE clientesusuarios SET permisoConsultarAlbaran='$permisoEnvios', permisoRecogidas='$permisoRecogidas', tipo='$tipoUsuario' WHERE idUsuario='$idUsuario'";
$result = mysqli_query($link,$actualizarWidget);




$actualizarWidget="DELETE FROM direccioneshabitualesusuarios WHERE idUsuario='$idUsuario'";
$result = mysqli_query($link,$actualizarWidget);


$actualizarWidget="DELETE FROM logisticausuarioetiquetas WHERE idUsuario='$idUsuario'";
$result = mysqli_query($link,$actualizarWidget);


for($i=0; $i < count($direccioneshabituales); $i++)
{
	$idDireccion = $direccioneshabituales[$i][0];
	
	$consulta="INSERT INTO direccioneshabitualesusuarios(idDireccionHabitual, idUsuario) VALUES ('$idDireccion', '$idUsuario')";
	$result = mysqli_query($link,$consulta);
}



for($i=0; $i < count($etiquetas); $i++)
{
	$idEtiqueta = $etiquetas[$i][0];
	
	$consulta="INSERT INTO logisticausuarioetiquetas(idUsuario, idEtiqueta) VALUES ('$idUsuario', '$idEtiqueta')";
	$result = mysqli_query($link,$consulta);
}
?>