<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idEtiqueta = $_POST["idEtiqueta"];

$actualizarWidget="DELETE FROM clientesetiquetas WHERE idEtiqueta='$idEtiqueta'";
$result = mysqli_query($link,$actualizarWidget);
?>