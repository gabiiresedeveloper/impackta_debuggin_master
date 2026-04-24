<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$nombreUsuario = $_SESSION["nombreUsuario"];

$nombre = $_POST["nombre"];

$nombre = str_replace("'", "''", $nombre);
$nombreUsuario = str_replace("'", "''", $nombreUsuario);


$respuesta = array();
$idGrupo = 0;

$consulta="INSERT INTO clientesgrupos(idCliente, nombre, usuarioRegistro) VALUES('$idCliente', '$nombre', '$nombreUsuario')";
$result = mysqli_query($link,$consulta);


$consulta="SELECT idGrupo FROM clientesgrupos WHERE idCliente='$idCliente' ORDER BY idGrupo DESC LIMIT 1";
$resultDir = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($resultDir))
{
	$idGrupo=$pos[0];
}


array_push($respuesta, $idGrupo);


echo json_encode($respuesta);
?>