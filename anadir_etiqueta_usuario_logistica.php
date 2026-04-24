<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idEtiqueta = $_POST["idEtiqueta"];
$idUsuario = $_POST["idUsuario"];

$consulta="INSERT INTO logisticausuarioetiquetas(idUsuario, idEtiqueta) VALUES('$idUsuario', '$idEtiqueta')";
$result = mysqli_query($link,$consulta);
?>