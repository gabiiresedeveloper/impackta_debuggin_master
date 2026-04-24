<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idNota = $_POST["idNota"];

$actualizarWidget="DELETE FROM logisticamaterialesnotas WHERE idNota='$idNota'";
$result = mysqli_query($link,$actualizarWidget);
?>