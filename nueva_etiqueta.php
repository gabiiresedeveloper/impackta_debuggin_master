<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$nombre = $_POST["nombre"];
$color = $_POST["color"];

$nombre = str_replace("'", "''", $nombre);

$consulta="INSERT INTO clientesetiquetas(idCliente, nombre, color) VALUES('$idCliente', '$nombre', '$color')";
$result = mysqli_query($link,$consulta);
?>