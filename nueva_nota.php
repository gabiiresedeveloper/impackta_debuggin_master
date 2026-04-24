<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];

$id = $_POST["id"];
$nota = $_POST["nota"];
$idUsuario = $_SESSION["idUsuario"];

$nota = str_replace("'", "''", $nota);

$consulta="INSERT INTO logisticamaterialesnotas(identificadorBulto, nota, idUsuario) VALUES('$id', '$nota', '$idUsuario')";
$result = mysqli_query($link,$consulta);
?>