<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idEtiqueta = $_POST["idEtiqueta"];
$color = $_POST["color"];
$nombre = $_POST["nombre"];

$nombre = str_replace("'", "''", $nombre);

$consulta="UPDATE clientesetiquetas SET nombre='$nombre', color='$color' WHERE idEtiqueta='$idEtiqueta'";
$result = mysqli_query($link,$consulta);
?>