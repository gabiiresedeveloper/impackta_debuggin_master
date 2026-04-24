<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}


$idMensaje = $_POST["idMensaje"];
$idUsuario = $_SESSION["idUsuario"];

$num = array();

$actualizarWidget="DELETE FROM mensajes WHERE idMensaje='$idMensaje'";
$result = mysqli_query($link,$actualizarWidget);

$consulta="SELECT COUNT(*) FROM mensajes WHERE idUsuario='".$idUsuario."'";
$resultDir = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_row($resultDir))
{
	array_push($num, $pos[0]);
}

echo json_encode($num);
?>