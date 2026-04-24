<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idEtiqueta = $_POST["idEtiqueta"];
$idUsuario = $_POST["idUsuario"];

$consulta="DELETE FROM logisticausuarioetiquetas WHERE idUsuario='$idUsuario' AND idEtiqueta='$idEtiqueta'";
$result = mysqli_query($link,$consulta);
?>